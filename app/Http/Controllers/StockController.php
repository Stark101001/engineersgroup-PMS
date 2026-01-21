<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\StockBalance;
use App\Models\StockLedger;
use App\Models\Grn;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StockController extends Controller
{
    public function index()
    {
        $materials = Material::with(['stockBalance'])->active()->get()
            ->map(function ($m) {
                $currentStock = $m->stockBalance->sum('quantity');
                return [
                    'id' => $m->id,
                    'code' => $m->code,
                    'name' => $m->name,
                    'category' => $m->category,
                    'unit' => $m->unit,
                    'current_stock' => $currentStock,
                    'reorder_level' => $m->reorder_level,
                    'is_low_stock' => $currentStock <= $m->reorder_level,
                ];
            });

        $stats = [
            'totalMaterials' => $materials->count(),
            'lowStockItems' => $materials->filter(fn($m) => $m['is_low_stock'])->count(),
            'outOfStock' => $materials->filter(fn($m) => $m['current_stock'] <= 0)->count(),
            'pendingGrn' => Grn::where('status', 'pending_qc')->count(),
        ];

        return Inertia::render('Stock/Index', [
            'materials' => $materials,
            'stats' => $stats,
        ]);
    }

    public function issue()
    {
        $materials = Material::with(['stockBalance'])->active()->get();
        
        return Inertia::render('Stock/Issue', ['materials' => $materials]);
    }

    public function storeIssue(Request $request)
    {
        $validated = $request->validate([
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|numeric|min:0.001',
            'purpose' => 'required|string|max:100',
            'remarks' => 'nullable|string',
        ]);

        $material = Material::findOrFail($validated['material_id']);
        $currentStock = $material->stockBalance->sum('quantity');

        if ($validated['quantity'] > $currentStock) {
            return back()->withErrors(['quantity' => 'Insufficient stock']);
        }

        $newBalance = StockBalance::updateBalance($material->id, -$validated['quantity']);

        StockLedger::create([
            'material_id' => $material->id,
            'transaction_type' => 'issue',
            'quantity' => -$validated['quantity'],
            'balance_after' => $newBalance->quantity,
            'reference_type' => 'manual',
            'reference_id' => null,
            'created_by' => $request->user()->id,
            'remarks' => $validated['purpose'] . ($validated['remarks'] ? ': ' . $validated['remarks'] : ''),
        ]);

        return redirect()->route('stock.index')->with('success', 'Stock issued successfully');
    }

    public function ledger(Material $material)
    {
        $ledger = StockLedger::where('material_id', $material->id)
            ->with(['createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return Inertia::render('Stock/Ledger', [
            'material' => $material,
            'ledger' => $ledger,
        ]);
    }
}

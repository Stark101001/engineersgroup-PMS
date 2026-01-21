<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\StockBalance;
use App\Models\StockLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StockController extends Controller
{
    public function index()
    {
        $stats = [
            'totalItems' => Material::active()->count(),
            'lowStock' => StockBalance::whereRaw('quantity <= 
                (SELECT reorder_level FROM materials WHERE materials.id = stock_balance.material_id)')
                ->count(),
            'outOfStock' => StockBalance::where('quantity', '<=', 0)->count(),
        ];

        $recentTransactions = StockLedger::with(['material', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Stock/Index', [
            'stats' => $stats,
            'recentTransactions' => $recentTransactions,
        ]);
    }

    public function materials()
    {
        $materials = Material::with(['stockBalance'])
            ->active()
            ->get()
            ->map(function ($material) {
                $balance = $material->stockBalance->sum('quantity');
                return [
                    'id' => $material->id,
                    'code' => $material->code,
                    'name' => $material->name,
                    'category' => $material->category,
                    'unit' => $material->unit,
                    'reorder_level' => $material->reorder_level,
                    'current_stock' => $balance,
                    'is_low_stock' => $balance <= $material->reorder_level,
                    'location' => $material->location,
                ];
            });

        return Inertia::render('Stock/Materials', [
            'materials' => $materials,
        ]);
    }

    public function issueForm()
    {
        $materials = Material::with(['stockBalance'])
            ->active()
            ->get()
            ->filter(fn($m) => $m->stockBalance->sum('quantity') > 0);

        return Inertia::render('Stock/Issue', [
            'materials' => $materials,
        ]);
    }

    public function issue(Request $request)
    {
        $validated = $request->validate([
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|numeric|min:0.001',
            'purpose' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:1000',
        ]);

        // Check available stock
        $currentStock = StockBalance::where('material_id', $validated['material_id'])
            ->sum('quantity');

        if ($currentStock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Insufficient stock. Available: ' . $currentStock]);
        }

        DB::transaction(function () use ($validated, $currentStock) {
            // Update stock balance
            $newBalance = $currentStock - $validated['quantity'];
            StockBalance::updateOrCreate(
                ['material_id' => $validated['material_id'], 'location' => 'main'],
                ['quantity' => $newBalance, 'last_updated' => now()]
            );

            // Create ledger entry
            StockLedger::create([
                'material_id' => $validated['material_id'],
                'transaction_type' => 'issue',
                'quantity' => -$validated['quantity'],
                'balance_after' => $newBalance,
                'created_by' => auth()->id(),
                'remarks' => $validated['purpose'] . ($validated['remarks'] ? "\n" . $validated['remarks'] : ''),
            ]);
        });

        return redirect()->route('stock.index')
            ->with('success', 'Stock issued successfully');
    }

    public function receiveForm()
    {
        $materials = Material::active()->get();

        return Inertia::render('Stock/Receive', [
            'materials' => $materials,
        ]);
    }

    public function receive(Request $request)
    {
        $validated = $request->validate([
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|numeric|min:0.001',
            'reason' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {
            // Update stock balance
            $balance = StockBalance::updateBalance($validated['material_id'], $validated['quantity']);

            // Create ledger entry
            StockLedger::create([
                'material_id' => $validated['material_id'],
                'transaction_type' => 'return',
                'quantity' => $validated['quantity'],
                'balance_after' => $balance->quantity,
                'created_by' => auth()->id(),
                'remarks' => $validated['reason'] . ($validated['remarks'] ? "\n" . $validated['remarks'] : ''),
            ]);
        });

        return redirect()->route('stock.index')
            ->with('success', 'Stock received successfully');
    }

    public function ledger(Material $material)
    {
        $ledger = StockLedger::where('material_id', $material->id)
            ->with('createdBy')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Stock/Ledger', [
            'material' => $material,
            'ledger' => $ledger,
        ]);
    }

    public function alerts()
    {
        $lowStockItems = Material::with(['stockBalance'])
            ->active()
            ->get()
            ->filter(function ($material) {
                $balance = $material->stockBalance->sum('quantity');
                return $balance <= $material->reorder_level;
            })
            ->map(function ($material) {
                $balance = $material->stockBalance->sum('quantity');
                return [
                    'id' => $material->id,
                    'code' => $material->code,
                    'name' => $material->name,
                    'unit' => $material->unit,
                    'current_stock' => $balance,
                    'reorder_level' => $material->reorder_level,
                    'shortage' => $material->reorder_level - $balance,
                ];
            });

        return Inertia::render('Stock/Alerts', [
            'lowStockItems' => $lowStockItems->values(),
        ]);
    }
}

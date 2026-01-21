<?php

namespace App\Http\Controllers;

use App\Models\Grn;
use App\Models\GrnItem;
use App\Models\Supplier;
use App\Models\Material;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InwardController extends Controller
{
    public function index()
    {
        $grns = Grn::with(['supplier', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Inward/Index', ['grns' => $grns]);
    }

    public function create()
    {
        return Inertia::render('Inward/Create', [
            'suppliers' => Supplier::active()->get(['id', 'name', 'code']),
            'materials' => Material::active()->get(['id', 'code', 'name', 'unit']),
            'grnNumber' => Grn::generateGrnNumber(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'receipt_date' => 'required|date',
            'po_reference' => 'nullable|string|max:100',
            'challan_number' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.expected_qty' => 'nullable|numeric|min:0',
            'items.*.received_qty' => 'required|numeric|min:0.001',
        ]);

        $grn = Grn::create([
            'grn_number' => Grn::generateGrnNumber(),
            'supplier_id' => $validated['supplier_id'],
            'created_by' => $request->user()->id,
            'receipt_date' => $validated['receipt_date'],
            'po_reference' => $validated['po_reference'],
            'challan_number' => $validated['challan_number'],
            'vehicle_number' => $validated['vehicle_number'],
            'status' => 'pending_qc',
            'remarks' => $validated['remarks'],
        ]);

        foreach ($validated['items'] as $item) {
            GrnItem::create([
                'grn_id' => $grn->id,
                'material_id' => $item['material_id'],
                'expected_qty' => $item['expected_qty'] ?? $item['received_qty'],
                'received_qty' => $item['received_qty'],
                'status' => 'pending',
            ]);
        }

        return redirect()->route('inward.index')->with('success', 'GRN created successfully');
    }

    public function show(Grn $grn)
    {
        $grn->load(['supplier', 'createdBy', 'items.material', 'items.inwardQc']);
        return Inertia::render('Inward/Show', ['grn' => $grn]);
    }
}

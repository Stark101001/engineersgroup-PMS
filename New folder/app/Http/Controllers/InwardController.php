<?php

namespace App\Http\Controllers;

use App\Models\Grn;
use App\Models\GrnItem;
use App\Models\InwardQc;
use App\Models\InwardQcParameter;
use App\Models\Material;
use App\Models\Supplier;
use App\Models\StockBalance;
use App\Models\StockLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class InwardController extends Controller
{
    public function index()
    {
        $grns = Grn::with(['supplier', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Inward/Index', [
            'grns' => $grns,
        ]);
    }

    public function create()
    {
        $suppliers = Supplier::active()->get();
        $materials = Material::active()->get();

        return Inertia::render('Inward/Create', [
            'suppliers' => $suppliers,
            'materials' => $materials,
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
            'remarks' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.expected_qty' => 'required|numeric|min:0',
            'items.*.received_qty' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $grn = Grn::create([
                'grn_number' => Grn::generateGrnNumber(),
                'supplier_id' => $validated['supplier_id'],
                'created_by' => auth()->id(),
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
                    'expected_qty' => $item['expected_qty'],
                    'received_qty' => $item['received_qty'],
                    'status' => 'pending',
                ]);
            }
        });

        return redirect()->route('inward.index')
            ->with('success', 'GRN created successfully');
    }

    public function show(Grn $grn)
    {
        $grn->load(['supplier', 'createdBy', 'items.material', 'items.inwardQc']);

        return Inertia::render('Inward/Show', [
            'grn' => $grn,
        ]);
    }

    public function qcCheck(GrnItem $grnItem)
    {
        $grnItem->load(['grn.supplier', 'material', 'inwardQc.parameters']);

        return Inertia::render('Inward/QcCheck', [
            'grnItem' => $grnItem,
        ]);
    }

    public function storeQc(Request $request, GrnItem $grnItem)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,conditional',
            'accepted_qty' => 'required|numeric|min:0|max:' . $grnItem->received_qty,
            'rejected_qty' => 'required|numeric|min:0',
            'remarks' => 'nullable|string|max:1000',
            'parameters' => 'required|array|min:1',
            'parameters.*.name' => 'required|string|max:255',
            'parameters.*.expected_value' => 'nullable|string|max:255',
            'parameters.*.actual_value' => 'nullable|string|max:255',
            'parameters.*.status' => 'required|in:pass,fail,conditional',
            'parameters.*.image' => 'nullable|string',
            'parameters.*.remarks' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated, $grnItem) {
            // Create inward QC record
            $inwardQc = InwardQc::create([
                'grn_item_id' => $grnItem->id,
                'inspector_id' => auth()->id(),
                'inspection_date' => now(),
                'status' => $validated['status'],
                'remarks' => $validated['remarks'],
            ]);

            // Save parameters
            foreach ($validated['parameters'] as $param) {
                $imageUrl = null;
                if (!empty($param['image'])) {
                    $imageUrl = $this->saveBase64Image($param['image'], $inwardQc->id);
                }

                InwardQcParameter::create([
                    'inward_qc_id' => $inwardQc->id,
                    'parameter_name' => $param['name'],
                    'expected_value' => $param['expected_value'],
                    'actual_value' => $param['actual_value'],
                    'status' => $param['status'],
                    'image_url' => $imageUrl,
                    'remarks' => $param['remarks'] ?? null,
                ]);
            }

            // Update GRN item
            $grnItem->update([
                'accepted_qty' => $validated['accepted_qty'],
                'rejected_qty' => $validated['rejected_qty'],
                'status' => $validated['status'] === 'approved' ? 'approved' : 
                           ($validated['accepted_qty'] > 0 ? 'partial' : 'rejected'),
            ]);

            // If approved, add to stock
            if ($validated['accepted_qty'] > 0) {
                $this->addToStock($grnItem, $validated['accepted_qty']);
            }

            // Update GRN status
            $this->updateGrnStatus($grnItem->grn);
        });

        return redirect()->route('inward.show', $grnItem->grn_id)
            ->with('success', 'QC completed');
    }

    private function addToStock(GrnItem $grnItem, float $quantity): void
    {
        // Update stock balance
        $balance = StockBalance::updateBalance($grnItem->material_id, $quantity);

        // Create ledger entry
        StockLedger::create([
            'material_id' => $grnItem->material_id,
            'transaction_type' => 'inward',
            'quantity' => $quantity,
            'balance_after' => $balance->quantity,
            'reference_type' => 'grn_item',
            'reference_id' => $grnItem->id,
            'created_by' => auth()->id(),
            'remarks' => "GRN: {$grnItem->grn->grn_number}",
        ]);
    }

    private function updateGrnStatus(Grn $grn): void
    {
        $grn->load('items');
        
        $allApproved = $grn->items->every(fn($item) => $item->status === 'approved');
        $allRejected = $grn->items->every(fn($item) => $item->status === 'rejected');
        $allProcessed = $grn->items->every(fn($item) => $item->status !== 'pending');

        if ($allApproved) {
            $grn->update(['status' => 'qc_approved']);
        } elseif ($allRejected) {
            $grn->update(['status' => 'qc_rejected']);
        } elseif ($allProcessed) {
            $grn->update(['status' => 'partial_approved']);
        }
    }

    private function saveBase64Image(string $base64, int $qcId): string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
            $extension = $matches[1];
            $base64 = substr($base64, strpos($base64, ',') + 1);
        } else {
            $extension = 'jpg';
        }

        $imageData = base64_decode($base64);
        $fileName = "inward-qc/{$qcId}/" . uniqid() . ".{$extension}";
        
        Storage::disk('public')->put($fileName, $imageData);
        
        return Storage::url($fileName);
    }
}

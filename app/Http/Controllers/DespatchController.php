<?php

namespace App\Http\Controllers;

use App\Models\DespatchRecord;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DespatchController extends Controller
{
    public function index()
    {
        // Get work orders that are QC Approved but NOT yet Dispatched
        $readyForDespatch = WorkOrder::where('status', WorkOrder::STATUS_QC_APPROVED)
            ->with(['brand', 'category', 'product'])
            ->latest()
            ->get();

        $completedDespatches = DespatchRecord::with(['workOrder.brand', 'workOrder.category', 'dispatcher'])
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('Despatch/Index', [
            'readyForDespatch' => $readyForDespatch,
            'completedDespatches' => $completedDespatches,
        ]);
    }

    public function create(WorkOrder $workOrder)
    {
        if ($workOrder->status !== WorkOrder::STATUS_QC_APPROVED) {
            return redirect()->route('despatch.index')->with('error', 'Invoice is not ready for despatch');
        }

        return Inertia::render('Despatch/Create', [
            'workOrder' => $workOrder->load(['brand', 'category', 'product']),
        ]);
    }

    public function store(Request $request, WorkOrder $workOrder)
    {
        $validated = $request->validate([
            'packet_count' => 'required|integer|min:1',
            'vehicle_number' => 'required|string|max:20',
            'loading_image' => 'required|string', // Base64 or uploaded file logic needed
            'remarks' => 'nullable|string',
        ]);

        // Handle Image Upload (Base64)
        $imagePath = null;
        if (!empty($validated['loading_image']) && str_starts_with($validated['loading_image'], 'data:image')) {
            $data = explode(',', $validated['loading_image'])[1] ?? null;
            if ($data) {
                $filename = 'despatch/' . $workOrder->id . '/' . uniqid() . '.jpg';
                Storage::disk('public')->put($filename, base64_decode($data));
                $imagePath = '/storage/' . $filename;
            }
        }

        DespatchRecord::create([
            'work_order_id' => $workOrder->id,
            'packet_count' => $validated['packet_count'],
            'vehicle_number' => $validated['vehicle_number'],
            'loading_image_path' => $imagePath,
            'remarks' => $validated['remarks'],
            'dispatched_by' => $request->user()->id,
            'dispatch_date' => now(),
        ]);

        $workOrder->update(['status' => WorkOrder::STATUS_IN_DESPATCH]);

        return redirect()->route('despatch.index')->with('success', 'Despatch recorded successfully');
    }
}

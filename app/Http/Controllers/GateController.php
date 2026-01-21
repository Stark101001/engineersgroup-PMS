<?php

namespace App\Http\Controllers;

use App\Models\GateVerification;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GateController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkOrder::with(['brand', 'plant', 'gateVerification']);

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('wo_number', 'like', "%{$search}%");
        } else {
            // NEW LOGIC: Show ALL active/recent work orders so Gate can track status
            // Filter out draft if needed, but keeping it broad for visibility
             $query->orderBy('created_at', 'desc');
        }

        $workOrders = $query->latest()->take(20)->get();

        return Inertia::render('Gate/Index', [
            'workOrders' => $workOrders,
            'filters' => $request->only(['search'])
        ]);
    }

    public function verify(WorkOrder $workOrder)
    {
        $workOrder->load(['brand', 'plant', 'category', 'qcChecks', 'despatchRecord', 'gateVerification']);

        // check Status
        $qcStatus = $workOrder->status === WorkOrder::STATUS_QC_APPROVED || $workOrder->status === WorkOrder::STATUS_IN_DESPATCH;
        $dispatchStatus = $workOrder->status === WorkOrder::STATUS_IN_DESPATCH;

        return Inertia::render('Gate/Verify', [
            'workOrder' => $workOrder,
            'checks' => [
                'qc_approved' => $qcStatus,
                'dispatch_recorded' => $dispatchStatus,
            ]
        ]);
    }

    public function store(Request $request, WorkOrder $workOrder)
    {
        $validated = $request->validate([
            'status' => 'required|in:verified,rejected,hold',
            'remarks' => 'nullable|string',
            'vehicle_number_plate' => 'required_if:status,verified|string|nullable',
            'gate_pass_image' => 'nullable|string', // Base64 expected
        ]);

        $imageUrl = null;
        if (!empty($validated['gate_pass_image']) && str_starts_with($validated['gate_pass_image'], 'data:image')) {
            $data = explode(',', $validated['gate_pass_image'])[1] ?? null;
            if ($data) {
                $filename = 'gate/' . $workOrder->id . '/' . uniqid() . '.jpg';
                \Illuminate\Support\Facades\Storage::disk('public')->put($filename, base64_decode($data));
                $imageUrl = '/storage/' . $filename;
            }
        }

        GateVerification::create([
            'work_order_id' => $workOrder->id,
            'security_id' => $request->user()->id,
            'verification_status' => $validated['status'],
            'verification_date' => now(),
            'remarks' => $validated['remarks'],
            'vehicle_number_plate' => $validated['vehicle_number_plate'] ?? null,
            'gate_pass_image_url' => $imageUrl,
        ]);

        if ($validated['status'] === 'verified') {
            $workOrder->update(['status' => WorkOrder::STATUS_DISPATCHED]);
        }

        return redirect()->route('gate.index')->with('success', 'Gate Verification Recorded');
    }
}

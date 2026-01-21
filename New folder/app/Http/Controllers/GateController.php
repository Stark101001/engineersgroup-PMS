<?php

namespace App\Http\Controllers;

use App\Models\DespatchApproval;
use App\Models\GateVerification;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GateController extends Controller
{
    public function index()
    {
        $verifications = GateVerification::with(['despatchApproval.qcCheck.product', 'security'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Gate/Index', [
            'verifications' => $verifications,
        ]);
    }

    public function pending()
    {
        // Get despatch-approved items pending gate verification
        $approvals = DespatchApproval::with(['qcCheck.product', 'manager'])
            ->where('approval_status', 'approved')
            ->whereDoesntHave('gateVerification')
            ->orderBy('approval_date', 'desc')
            ->get();

        return Inertia::render('Gate/Pending', [
            'approvals' => $approvals,
        ]);
    }

    public function verify(DespatchApproval $despatchApproval)
    {
        $despatchApproval->load(['qcCheck.product', 'qcCheck.supervisor', 'qcCheck.parameters', 'manager']);

        return Inertia::render('Gate/Verify', [
            'despatchApproval' => $despatchApproval,
        ]);
    }

    public function storeVerification(Request $request, DespatchApproval $despatchApproval)
    {
        $validated = $request->validate([
            'status' => 'required|in:verified,rejected,hold',
            'vehicle_number' => 'nullable|string|max:50',
            'driver_name' => 'nullable|string|max:255',
            'driver_phone' => 'nullable|string|max:20',
            'remarks' => 'nullable|string|max:1000',
        ]);

        GateVerification::create([
            'despatch_approval_id' => $despatchApproval->id,
            'security_id' => auth()->id(),
            'verification_status' => $validated['status'],
            'verification_date' => now(),
            'vehicle_number' => $validated['vehicle_number'],
            'driver_name' => $validated['driver_name'],
            'driver_phone' => $validated['driver_phone'],
            'remarks' => $validated['remarks'],
        ]);

        // Update product status
        $product = $despatchApproval->qcCheck->product;
        if ($validated['status'] === 'verified') {
            $product->update(['status' => Product::STATUS_GATE_VERIFIED]);
        }

        return redirect()->route('gate.pending')
            ->with('success', 'Verification recorded');
    }

    public function scan()
    {
        return Inertia::render('Gate/Scan');
    }
}

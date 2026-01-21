<?php

namespace App\Http\Controllers;

use App\Models\QcCheck;
use App\Models\DespatchApproval;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DespatchController extends Controller
{
    public function index()
    {
        $approvals = DespatchApproval::with(['qcCheck.product', 'qcCheck.supervisor', 'manager'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Despatch/Index', [
            'approvals' => $approvals,
        ]);
    }

    public function pending()
    {
        // Get QC-approved products that need despatch approval
        $qcChecks = QcCheck::with(['product', 'supervisor', 'parameters'])
            ->where('overall_status', 'approved')
            ->whereDoesntHave('despatchApproval')
            ->orderBy('check_date', 'desc')
            ->get();

        return Inertia::render('Despatch/Pending', [
            'qcChecks' => $qcChecks,
        ]);
    }

    public function review(QcCheck $qcCheck)
    {
        $qcCheck->load(['product', 'supervisor', 'parameters']);

        return Inertia::render('Despatch/Review', [
            'qcCheck' => $qcCheck,
        ]);
    }

    public function approve(Request $request, QcCheck $qcCheck)
    {
        $validated = $request->validate([
            'destination' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:1000',
        ]);

        DespatchApproval::create([
            'qc_check_id' => $qcCheck->id,
            'manager_id' => auth()->id(),
            'approval_status' => 'approved',
            'approval_date' => now(),
            'destination' => $validated['destination'],
            'remarks' => $validated['remarks'],
        ]);

        // Update product status
        $qcCheck->product->update(['status' => Product::STATUS_DESPATCH_APPROVED]);

        return redirect()->route('despatch.pending')
            ->with('success', 'Product approved for despatch');
    }

    public function reject(Request $request, QcCheck $qcCheck)
    {
        $validated = $request->validate([
            'remarks' => 'required|string|max:1000',
        ]);

        DespatchApproval::create([
            'qc_check_id' => $qcCheck->id,
            'manager_id' => auth()->id(),
            'approval_status' => 'rejected',
            'approval_date' => now(),
            'remarks' => $validated['remarks'],
        ]);

        // Update product status
        $qcCheck->product->update(['status' => Product::STATUS_DESPATCH_REJECTED]);

        return redirect()->route('despatch.pending')
            ->with('success', 'Product rejected');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QcCheck;
use App\Models\QcParameter;
use App\Models\QcParameterMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class QcController extends Controller
{
    public function index()
    {
        $products = Product::with(['latestQcCheck.supervisor'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Qc/Index', [
            'products' => $products,
        ]);
    }

    public function pending()
    {
        $products = Product::pendingQc()
            ->orderBy('production_date', 'desc')
            ->get();

        return Inertia::render('Qc/Pending', [
            'products' => $products,
        ]);
    }

    public function check(Product $product)
    {
        // Load or create QC check
        $qcCheck = $product->latestQcCheck ?? new QcCheck();
        
        // Get parameters for this product's category
        $parameterMasters = QcParameterMaster::active()
            ->forCategory($product->category)
            ->orderBy('order')
            ->get();

        return Inertia::render('Qc/Check', [
            'product' => $product,
            'qcCheck' => $qcCheck->load('parameters'),
            'parameterMasters' => $parameterMasters,
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'remarks' => 'nullable|string|max:1000',
        ]);

        $qcCheck = QcCheck::create([
            'product_id' => $product->id,
            'supervisor_id' => auth()->id(),
            'check_date' => now(),
            'overall_status' => 'pending',
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('qc.check', $product)
            ->with('success', 'QC check started');
    }

    public function storeParameter(Request $request, QcCheck $qcCheck)
    {
        $validated = $request->validate([
            'parameter_master_id' => 'nullable|exists:qc_parameters_master,id',
            'parameter_name' => 'required|string|max:255',
            'expected_value' => 'nullable|string|max:255',
            'actual_value' => 'nullable|string|max:255',
            'status' => 'required|in:pass,fail,conditional,pending',
            'image' => 'required|string', // Base64 image from camera
            'remarks' => 'nullable|string|max:1000',
        ]);

        // Save base64 image to storage
        $imageUrl = null;
        if (!empty($validated['image'])) {
            $imageUrl = $this->saveBase64Image($validated['image'], $qcCheck->id);
        }

        QcParameter::create([
            'qc_check_id' => $qcCheck->id,
            'parameter_master_id' => $validated['parameter_master_id'],
            'parameter_name' => $validated['parameter_name'],
            'expected_value' => $validated['expected_value'],
            'actual_value' => $validated['actual_value'],
            'status' => $validated['status'],
            'image_url' => $imageUrl,
            'remarks' => $validated['remarks'],
        ]);

        return back()->with('success', 'Parameter saved');
    }

    public function complete(Request $request, QcCheck $qcCheck)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,conditional',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $qcCheck->update([
            'overall_status' => $validated['status'],
            'remarks' => $validated['remarks'],
        ]);

        // Update product status
        $product = $qcCheck->product;
        $product->status = $validated['status'] === 'approved' 
            ? Product::STATUS_QC_APPROVED 
            : Product::STATUS_QC_REJECTED;
        $product->save();

        return redirect()->route('qc.index')
            ->with('success', 'QC check completed');
    }

    private function saveBase64Image(string $base64, int $qcCheckId): string
    {
        // Extract base64 data
        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
            $extension = $matches[1];
            $base64 = substr($base64, strpos($base64, ',') + 1);
        } else {
            $extension = 'jpg';
        }

        $imageData = base64_decode($base64);
        $fileName = "qc/{$qcCheckId}/" . uniqid() . ".{$extension}";
        
        Storage::disk('public')->put($fileName, $imageData);
        
        return Storage::url($fileName);
    }
}

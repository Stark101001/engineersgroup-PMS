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
        $products = Product::where('status', 'pending_qc')
            ->orderBy('production_date', 'desc')
            ->get();

        return Inertia::render('Qc/Index', ['products' => $products]);
    }

    public function scan()
    {
        // Get data for new QC Entry form
        $brands = \App\Models\Brand::active()->select('id', 'name')->orderBy('name')->get();
        $categories = \App\Models\ProductCategory::active()->select('id', 'name', 'brand_id')->orderBy('name')->get();

        return Inertia::render('Qc/ScanWorkOrder', [
            'brands' => $brands,
            'categories' => $categories
        ]);
    }

    public function storeScan(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|unique:work_orders,invoice_number',
            'po_number' => 'nullable|string',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:product_categories,id',
            'customer_name' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'unit' => 'nullable|string',
            'order_date' => 'nullable|date',
            'ocr_image' => 'nullable|string',
            'ocr_raw_text' => 'nullable|string',
        ]);

         // Handle OCR image upload
         if (!empty($validated['ocr_image']) && str_starts_with($validated['ocr_image'], 'data:image')) {
            $imageData = explode(',', $validated['ocr_image'])[1] ?? null;
            if ($imageData) {
                $filename = 'work_orders/' . uniqid() . '.jpg';
                Storage::disk('public')->put($filename, base64_decode($imageData));
                $validated['ocr_image'] = '/storage/' . $filename;
            }
        }

        $validated['wo_number'] = 'WO-' . strtoupper(uniqid()); // Generate dummy/internal WO number
        $validated['created_by'] = $request->user()->id;
        $validated['plant_id'] = \App\Models\Plant::where('brand_id', $validated['brand_id'])->first()->id ?? 1; // Fallback or logic needed
        $validated['status'] = \App\Models\WorkOrder::STATUS_PENDING_QC;

        $workOrder = \App\Models\WorkOrder::create($validated);

        return redirect()->route('qc.checkWorkOrder', $workOrder);
    }

    public function check(Product $product)
    {
        $parameterMasters = QcParameterMaster::active()
            ->forCategory($product->category)
            ->orderBy('order')
            ->get();

        $existingCheck = $product->latestQcCheck;

        return Inertia::render('Qc/Check', [
            'product' => $product,
            'parameterMasters' => $parameterMasters,
            'qcCheck' => $existingCheck,
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'overall_status' => 'required|in:approved,rejected,conditional',
            'remarks' => 'nullable|string',
            'parameters' => 'required|array',
            'parameters.*.parameter_master_id' => 'nullable|integer',
            'parameters.*.parameter_name' => 'required|string',
            'parameters.*.expected_value' => 'nullable|string',
            'parameters.*.actual_value' => 'nullable|string',
            'parameters.*.status' => 'required|in:pass,fail,conditional,pending',
            'parameters.*.image' => 'nullable|string',
            'parameters.*.remarks' => 'nullable|string',
        ]);

        $qcCheck = QcCheck::create([
            'product_id' => $product->id,
            'supervisor_id' => $request->user()->id,
            'check_date' => now(),
            'overall_status' => $validated['overall_status'],
            'remarks' => $validated['remarks'],
        ]);

        foreach ($validated['parameters'] as $param) {
            $imageUrl = null;
            if (!empty($param['image']) && str_starts_with($param['image'], 'data:image')) {
                $imageData = explode(',', $param['image'])[1] ?? null;
                if ($imageData) {
                    $filename = 'qc/' . $qcCheck->id . '/' . uniqid() . '.jpg';
                    Storage::disk('public')->put($filename, base64_decode($imageData));
                    $imageUrl = '/storage/' . $filename;
                }
            }

            QcParameter::create([
                'qc_check_id' => $qcCheck->id,
                'parameter_master_id' => $param['parameter_master_id'],
                'parameter_name' => $param['parameter_name'],
                'expected_value' => $param['expected_value'],
                'actual_value' => $param['actual_value'],
                'status' => $param['status'],
                'image_url' => $imageUrl,
                'remarks' => $param['remarks'],
            ]);
        }

        $product->update([
            'status' => $validated['overall_status'] === 'approved' ? 'qc_approved' : 'qc_rejected',
        ]);

        return redirect()->route('qc.index')->with('success', 'QC Check completed');
    }

    // Work Order based QC Check
    public function checkWorkOrder(\App\Models\WorkOrder $workOrder)
    {
        // Get category-specific QC parameter templates
        $parameterTemplates = \App\Models\QcParameterTemplate::where('category_id', $workOrder->category_id)
            ->active()
            ->orderBy('sort_order')
            ->get();

        $existingCheck = $workOrder->latestQcCheck;

        return Inertia::render('Qc/CheckWorkOrder', [
            'workOrder' => $workOrder->load(['brand', 'plant', 'category']),
            'parameterTemplates' => $parameterTemplates,
            'qcCheck' => $existingCheck,
        ]);
    }

    public function storeWorkOrder(Request $request, \App\Models\WorkOrder $workOrder)
    {
        $validated = $request->validate([
            'overall_status' => 'required|in:approved,rejected,conditional',
            'remarks' => 'nullable|string',
            'parameters' => 'nullable|array',
            'parameters.*.template_id' => 'nullable|integer',
            'parameters.*.parameter_name' => 'required|string',
            'parameters.*.expected_value' => 'nullable',
            'parameters.*.actual_value' => 'nullable',
            'parameters.*.status' => 'required|in:pass,fail,conditional,pending',
            'parameters.*.image' => 'nullable|string',
            'parameters.*.remarks' => 'nullable|string',
        ]);

        $qcCheck = QcCheck::create([
            'work_order_id' => $workOrder->id,
            'supervisor_id' => $request->user()->id,
            'check_date' => now(),
            'overall_status' => $validated['overall_status'],
            'remarks' => $validated['remarks'],
        ]);

        foreach ($validated['parameters'] ?? [] as $param) {
            $imageUrl = null;
            if (!empty($param['image']) && str_starts_with($param['image'], 'data:image')) {
                $imageData = explode(',', $param['image'])[1] ?? null;
                if ($imageData) {
                    $filename = 'qc/' . $qcCheck->id . '/' . uniqid() . '.jpg';
                    Storage::disk('public')->put($filename, base64_decode($imageData));
                    $imageUrl = '/storage/' . $filename;
                }
            }

            QcParameter::create([
                'qc_check_id' => $qcCheck->id,
                'parameter_master_id' => null, // Template IDs are from different table, set to null
                'parameter_name' => $param['parameter_name'],
                'expected_value' => isset($param['expected_value']) ? (string)$param['expected_value'] : null,
                'actual_value' => isset($param['actual_value']) ? (string)$param['actual_value'] : null,
                'status' => $param['status'],
                'image_url' => $imageUrl,
                'remarks' => $param['remarks'] ?? null,
            ]);
        }

        // Update work order status
        $newStatus = $validated['overall_status'] === 'approved' 
            ? \App\Models\WorkOrder::STATUS_QC_APPROVED 
            : \App\Models\WorkOrder::STATUS_QC_REJECTED;
        
        $workOrder->update(['status' => $newStatus]);

        return redirect()->route('workorders.index')->with('success', 'QC Check completed for Work Order');
    }

    /**
     * View QC Report for a Work Order
     */
    public function report(\App\Models\WorkOrder $workOrder)
    {
        // Get the latest QC check with parameters
        $qcCheck = QcCheck::with(['parameters', 'supervisor'])
            ->where('work_order_id', $workOrder->id)
            ->latest()
            ->first();

        return Inertia::render('Qc/Report', [
            'workOrder' => $workOrder->load(['brand', 'plant', 'category']),
            'qcCheck' => $qcCheck,
            'parameters' => $qcCheck ? $qcCheck->parameters : [],
        ]);
    }
}

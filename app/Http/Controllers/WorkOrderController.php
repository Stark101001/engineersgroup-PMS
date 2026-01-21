<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Plant;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class WorkOrderController extends Controller
{
    public function index()
    {
        $workOrders = WorkOrder::with(['brand', 'plant', 'category', 'product', 'createdBy', 'latestQcCheck.supervisor'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total' => WorkOrder::count(),
            'pending' => WorkOrder::where('status', 'pending_qc')->count(),
            'approved' => WorkOrder::where('status', 'qc_approved')->count(),
            'rejected' => WorkOrder::where('status', 'qc_rejected')->count(),
        ];

        return Inertia::render('WorkOrder/Index', [
            'workOrders' => $workOrders,
            'stats' => $stats,
        ]);
    }

    public function create()
    {
        return Inertia::render('WorkOrder/Create', [
            'brands' => Brand::active()->get(),
            'plants' => Plant::active()->orderBy('name')->get(), // Global plants
            'categories' => ProductCategory::active()->with('brand')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'wo_number' => 'required|string', // Removed unique constraint
            'po_number' => 'nullable|string',
            'invoice_number' => 'required|string|unique:work_orders', // Added unique constraint and made required
            'brand_id' => 'required|exists:brands,id',
            'plant_id' => 'required|exists:plants,id', // Decoupled from brand
            'category_id' => 'required|exists:product_categories,id',
            'customer_name' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'unit' => 'nullable|string',
            'order_date' => 'nullable|date',
            'delivery_date' => 'nullable|date',
            'remarks' => 'nullable|string',
            'ocr_image' => 'nullable|string', // Base64 image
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

        $validated['created_by'] = $request->user()->id;
        $validated['status'] = WorkOrder::STATUS_PENDING_QC;

        $workOrder = WorkOrder::create($validated);

        return redirect()->route('workorders.index')->with('success', 'Work Order created successfully');
    }

    public function show(WorkOrder $workOrder)
    {
        $workOrder->load(['brand', 'plant', 'category', 'product', 'createdBy', 'qcChecks']);
        
        return Inertia::render('WorkOrder/Show', [
            'workOrder' => $workOrder,
        ]);
    }

    public function pendingQc()
    {
        $workOrders = WorkOrder::with(['brand', 'plant', 'category'])
            ->where('status', WorkOrder::STATUS_PENDING_QC)
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Qc/PendingWorkOrders', [
            'workOrders' => $workOrders,
        ]);
    }

    // API endpoint to get categories by brand
    public function categoriesByBrand(Brand $brand)
    {
        return response()->json(
            ProductCategory::where('brand_id', $brand->id)->active()->get()
        );
    }

    // API endpoint to get plants by brand
    public function plantsByBrand(Brand $brand)
    {
        return response()->json(
            Plant::where('brand_id', $brand->id)->active()->get()
        );
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Plant;
use App\Models\ProductCategory;
use App\Models\QcParameterTemplate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QcSetupController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/QcSetup/Index', [
            'brands' => Brand::withCount(['categories'])->get(),
            'stats' => [
                'brands' => Brand::count(),
                'plants' => Plant::count(),
                'categories' => ProductCategory::count(),
                'parameters' => QcParameterTemplate::count(),
            ],
        ]);
    }

    // --- Brands ---
    public function brands()
    {
        return Inertia::render('Admin/QcSetup/Brands', [
            'brands' => Brand::withCount(['categories'])->orderBy('name')->get()
        ]);
    }

    public function storeBrand(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:brands',
            'code' => 'required|string|unique:brands',
            'is_active' => 'boolean'
        ]);

        Brand::create($validated);
        return back()->with('success', 'Brand created successfully');
    }

    public function updateBrand(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:brands,name,' . $brand->id,
            'code' => 'required|string|unique:brands,code,' . $brand->id,
            'is_active' => 'boolean'
        ]);

        $brand->update($validated);
        return back()->with('success', 'Brand updated successfully');
    }

    public function deleteBrand(Brand $brand)
    {
        $brand->delete();
        return back()->with('success', 'Brand deleted successfully');
    }

    // --- Plants ---
    public function plants()
    {
        return Inertia::render('Admin/QcSetup/Plants', [
            'plants' => Plant::orderBy('name')->get(),
            // 'brands' => Brand::active()->orderBy('name')->get() // No longer needed for creating plants
        ]);
    }

    public function storePlant(Request $request)
    {
        $validated = $request->validate([
            // 'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string',
            'code' => 'required|string',
            'location' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        Plant::create($validated);
        return back()->with('success', 'Plant created successfully');
    }

    public function updatePlant(Request $request, Plant $plant)
    {
        $validated = $request->validate([
            // 'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string',
            'code' => 'required|string',
            'location' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $plant->update($validated);
        return back()->with('success', 'Plant updated successfully');
    }

    public function deletePlant(Plant $plant)
    {
        $plant->delete();
        return back()->with('success', 'Plant deleted successfully');
    }

    // --- Categories ---
    public function categories()
    {
        return Inertia::render('Admin/QcSetup/Categories', [
            'categories' => ProductCategory::with('brand')->orderBy('brand_id')->orderBy('sort_order')->get(),
            'brands' => Brand::active()->orderBy('name')->get()
        ]);
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string',
            'code' => 'required|string',
            'description' => 'nullable|string',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);

        ProductCategory::create($validated);
        return back()->with('success', 'Category created successfully');
    }

    public function updateCategory(Request $request, ProductCategory $category)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string',
            'code' => 'required|string',
            'description' => 'nullable|string',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);

        $category->update($validated);
        return back()->with('success', 'Category updated successfully');
    }

    public function deleteCategory(ProductCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted successfully');
    }

    // --- QC Parameters ---
    public function parameters(ProductCategory $category)
    {
        return Inertia::render('Admin/QcSetup/Parameters', [
            'category' => $category->load('brand'),
            'parameters' => $category->parameterTemplates()->orderBy('sort_order')->get()
        ]);
    }

    public function storeParameter(Request $request, ProductCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'code' => 'required|string',
            'type' => 'required|in:text,number,boolean,select,image',
            'unit' => 'nullable|string',
            'expected_value' => 'nullable|string',
            'min_value' => 'nullable|string',
            'max_value' => 'nullable|string',
            'options' => 'nullable|array',
            'is_mandatory' => 'boolean',
            'requires_image' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean'
        ]);

        $validated['category_id'] = $category->id;
        QcParameterTemplate::create($validated);

        return back()->with('success', 'Parameter created successfully');
    }

    public function updateParameter(Request $request, QcParameterTemplate $parameter)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'code' => 'required|string',
            'type' => 'required|in:text,number,boolean,select,image',
            'unit' => 'nullable|string',
            'expected_value' => 'nullable|string',
            'min_value' => 'nullable|string',
            'max_value' => 'nullable|string',
            'options' => 'nullable|array',
            'is_mandatory' => 'boolean',
            'requires_image' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean'
        ]);

        $parameter->update($validated);
        return back()->with('success', 'Parameter updated successfully');
    }

    public function deleteParameter(QcParameterTemplate $parameter)
    {
        $parameter->delete();
        return back()->with('success', 'Parameter deleted successfully');
    }
}

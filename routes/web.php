<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QcController;
use App\Http\Controllers\InwardController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\GateController;
use App\Http\Controllers\DespatchController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/', '/login');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // QC Module
    Route::middleware('role:supervisor,admin')->group(function () {
        Route::get('/qc', [QcController::class, 'index'])->name('qc.index');
        Route::get('/qc/scan', [QcController::class, 'scan'])->name('qc.scan');
        Route::post('/qc/scan/store', [QcController::class, 'storeScan'])->name('qc.storeScan'); // New Route
        Route::get('/qc/check/{product}', [QcController::class, 'check'])->name('qc.check');
        Route::post('/qc/check/{product}', [QcController::class, 'store'])->name('qc.store');

        // Work Order QC Flow
        Route::get('/qc/pending', [\App\Http\Controllers\WorkOrderController::class, 'pendingQc'])->name('qc.pending');
        Route::get('/qc/workorder/{workOrder}', [QcController::class, 'checkWorkOrder'])->name('qc.checkWorkOrder');
        Route::post('/qc/workorder/{workOrder}', [QcController::class, 'storeWorkOrder'])->name('qc.storeWorkOrder');
        Route::get('/qc/report/{workOrder}', [QcController::class, 'report'])->name('qc.report');
    });

    // Work Order Module
    Route::middleware('role:supervisor,admin')->group(function () {
        Route::get('/workorders', [\App\Http\Controllers\WorkOrderController::class, 'index'])->name('workorders.index');
        Route::get('/workorders/create', [\App\Http\Controllers\WorkOrderController::class, 'create'])->name('workorders.create');
        Route::post('/workorders', [\App\Http\Controllers\WorkOrderController::class, 'store'])->name('workorders.store');
        Route::get('/workorders/{workOrder}', [\App\Http\Controllers\WorkOrderController::class, 'show'])->name('workorders.show');

        // API endpoints for dynamic dropdowns
        Route::get('/api/brands/{brand}/categories', [\App\Http\Controllers\WorkOrderController::class, 'categoriesByBrand']);
        Route::get('/api/brands/{brand}/plants', [\App\Http\Controllers\WorkOrderController::class, 'plantsByBrand']);
    });

    // Inward Materials Module
    Route::middleware('role:supervisor,store_manager,admin')->group(function () {
        Route::get('/inward', [InwardController::class, 'index'])->name('inward.index');
        Route::get('/inward/create', [InwardController::class, 'create'])->name('inward.create');
        Route::post('/inward', [InwardController::class, 'store'])->name('inward.store');
        Route::get('/inward/grn/{grn}', [InwardController::class, 'show'])->name('inward.show');
    });

    // Stock Module
    Route::middleware('role:store_manager,admin')->group(function () {
        Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
        Route::get('/stock/issue', [StockController::class, 'issue'])->name('stock.issue');
        Route::post('/stock/issue', [StockController::class, 'storeIssue'])->name('stock.storeIssue');
        Route::get('/stock/ledger/{material}', [StockController::class, 'ledger'])->name('stock.ledger');
    });

    // Gate Verification Module
    Route::middleware('role:gate_security,admin')->group(function () {
        Route::get('/gate', [GateController::class, 'index'])->name('gate.index');
        Route::get('/gate/verify/{workOrder}', [GateController::class, 'verify'])->name('gate.verify');
        Route::post('/gate/verify/{workOrder}', [GateController::class, 'store'])->name('gate.store');
    });

    // Admin QC Setup Module
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/qc-setup', [\App\Http\Controllers\Admin\QcSetupController::class, 'index'])->name('qc-setup.index');

        // Brands
        Route::get('/brands', [\App\Http\Controllers\Admin\QcSetupController::class, 'brands'])->name('brands.index');
        Route::post('/brands', [\App\Http\Controllers\Admin\QcSetupController::class, 'storeBrand'])->name('brands.store');
        Route::put('/brands/{brand}', [\App\Http\Controllers\Admin\QcSetupController::class, 'updateBrand'])->name('brands.update');
        Route::delete('/brands/{brand}', [\App\Http\Controllers\Admin\QcSetupController::class, 'deleteBrand'])->name('brands.destroy');

        // Plants
        Route::get('/plants', [\App\Http\Controllers\Admin\QcSetupController::class, 'plants'])->name('plants.index');
        Route::post('/plants', [\App\Http\Controllers\Admin\QcSetupController::class, 'storePlant'])->name('plants.store');
        Route::put('/plants/{plant}', [\App\Http\Controllers\Admin\QcSetupController::class, 'updatePlant'])->name('plants.update');
        Route::delete('/plants/{plant}', [\App\Http\Controllers\Admin\QcSetupController::class, 'deletePlant'])->name('plants.destroy');

        // Categories
        Route::get('/categories', [\App\Http\Controllers\Admin\QcSetupController::class, 'categories'])->name('categories.index');
        Route::post('/categories', [\App\Http\Controllers\Admin\QcSetupController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{category}', [\App\Http\Controllers\Admin\QcSetupController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [\App\Http\Controllers\Admin\QcSetupController::class, 'deleteCategory'])->name('categories.destroy');

        // Parameters
        Route::get('/categories/{category}/parameters', [\App\Http\Controllers\Admin\QcSetupController::class, 'parameters'])->name('parameters.index');
        Route::post('/categories/{category}/parameters', [\App\Http\Controllers\Admin\QcSetupController::class, 'storeParameter'])->name('parameters.store');
        Route::put('/parameters/{parameter}', [\App\Http\Controllers\Admin\QcSetupController::class, 'updateParameter'])->name('parameters.update');
        Route::delete('/parameters/{parameter}', [\App\Http\Controllers\Admin\QcSetupController::class, 'deleteParameter'])->name('parameters.destroy');
        Route::post('/categories/{category}/parameters/reorder', [\App\Http\Controllers\Admin\QcSetupController::class, 'reorderParameters'])->name('parameters.reorder');

        // Bulk Import/Export
        Route::get('/bulk', [\App\Http\Controllers\Admin\BulkDataController::class, 'index'])->name('bulk.index');
        Route::get('/bulk/template/{type}', [\App\Http\Controllers\Admin\BulkDataController::class, 'template'])->name('bulk.template');
        Route::get('/bulk/export/{type}', [\App\Http\Controllers\Admin\BulkDataController::class, 'export'])->name('bulk.export');
        Route::post('/bulk/import', [\App\Http\Controllers\Admin\BulkDataController::class, 'import'])->name('bulk.import');

        // User Management
        Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/toggle', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle');
        Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    });

    // Despatch Module
    Route::middleware('role:despatch_manager,admin')->group(function () {
        Route::get('/despatch', [DespatchController::class, 'index'])->name('despatch.index');
        Route::get('/despatch/{workOrder}/create', [DespatchController::class, 'create'])->name('despatch.create');
        Route::post('/despatch/{workOrder}', [DespatchController::class, 'store'])->name('despatch.store');
    });
});

require __DIR__ . '/auth.php';

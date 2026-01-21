<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QcController;
use App\Http\Controllers\DespatchController;
use App\Http\Controllers\GateController;
use App\Http\Controllers\InwardController;
use App\Http\Controllers\StockController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Dashboard - accessible by all authenticated users
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Quality Control Module - Supervisors & Admin
    Route::middleware('role:supervisor,admin')->prefix('qc')->name('qc.')->group(function () {
        Route::get('/', [QcController::class, 'index'])->name('index');
        Route::get('/pending', [QcController::class, 'pending'])->name('pending');
        Route::get('/check/{product}', [QcController::class, 'check'])->name('check');
        Route::post('/check/{product}', [QcController::class, 'store'])->name('store');
        Route::post('/parameter/{qcCheck}', [QcController::class, 'storeParameter'])->name('parameter.store');
        Route::post('/complete/{qcCheck}', [QcController::class, 'complete'])->name('complete');
    });
    
    // Despatch Module - Despatch Manager & Admin
    Route::middleware('role:despatch_manager,admin')->prefix('despatch')->name('despatch.')->group(function () {
        Route::get('/', [DespatchController::class, 'index'])->name('index');
        Route::get('/pending', [DespatchController::class, 'pending'])->name('pending');
        Route::get('/review/{qcCheck}', [DespatchController::class, 'review'])->name('review');
        Route::post('/approve/{qcCheck}', [DespatchController::class, 'approve'])->name('approve');
        Route::post('/reject/{qcCheck}', [DespatchController::class, 'reject'])->name('reject');
    });
    
    // Gate Verification Module - Gate Security & Admin
    Route::middleware('role:gate_security,admin')->prefix('gate')->name('gate.')->group(function () {
        Route::get('/', [GateController::class, 'index'])->name('index');
        Route::get('/pending', [GateController::class, 'pending'])->name('pending');
        Route::get('/verify/{despatchApproval}', [GateController::class, 'verify'])->name('verify');
        Route::post('/verify/{despatchApproval}', [GateController::class, 'storeVerification'])->name('store');
        Route::get('/scan', [GateController::class, 'scan'])->name('scan');
    });
    
    // Inward Materials Module - Supervisor, Store Manager & Admin
    Route::middleware('role:supervisor,store_manager,admin')->prefix('inward')->name('inward.')->group(function () {
        Route::get('/', [InwardController::class, 'index'])->name('index');
        Route::get('/create', [InwardController::class, 'create'])->name('create');
        Route::post('/', [InwardController::class, 'store'])->name('store');
        Route::get('/grn/{grn}', [InwardController::class, 'show'])->name('show');
        Route::get('/qc/{grnItem}', [InwardController::class, 'qcCheck'])->name('qc');
        Route::post('/qc/{grnItem}', [InwardController::class, 'storeQc'])->name('qc.store');
    });
    
    // Stock Management Module - Store Manager & Admin
    Route::middleware('role:store_manager,admin')->prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/materials', [StockController::class, 'materials'])->name('materials');
        Route::get('/issue', [StockController::class, 'issueForm'])->name('issue.form');
        Route::post('/issue', [StockController::class, 'issue'])->name('issue');
        Route::get('/receive', [StockController::class, 'receiveForm'])->name('receive.form');
        Route::post('/receive', [StockController::class, 'receive'])->name('receive');
        Route::get('/ledger/{material}', [StockController::class, 'ledger'])->name('ledger');
        Route::get('/alerts', [StockController::class, 'alerts'])->name('alerts');
    });
});

require __DIR__.'/auth.php';

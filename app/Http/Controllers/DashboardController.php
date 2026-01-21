<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QcCheck;
use App\Models\DespatchApproval;
use App\Models\GateVerification;
use App\Models\StockBalance;
use App\Models\Material;
use App\Models\Grn;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Role-specific dashboards
        return match($user->role) {
            'super_admin' => $this->superAdminDashboard($request, $user),
            'admin' => $this->adminDashboard($user),
            'unit_admin' => $this->unitAdminDashboard($user),
            'supervisor' => $this->supervisorDashboard($user),
            'despatch_manager' => $this->despatchDashboard($user),
            'gate_security' => $this->gateDashboard($user),
            'store_manager' => $this->storeDashboard($user),
            default => $this->supervisorDashboard($user),
        };
    }
    
    private function adminDashboard($user)
    {
        // Use WorkOrder model for accurate counts
        $workOrderStats = \App\Models\WorkOrder::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending_qc' THEN 1 ELSE 0 END) as pending_qc,
            SUM(CASE WHEN status = 'qc_approved' THEN 1 ELSE 0 END) as qc_approved,
            SUM(CASE WHEN status = 'in_despatch' THEN 1 ELSE 0 END) as in_despatch,
            SUM(CASE WHEN status = 'dispatched' THEN 1 ELSE 0 END) as dispatched
        ")->first();

        $stats = [
            'totalUsers' => User::where('is_active', true)->count(),
            'pendingQc' => $workOrderStats->pending_qc ?? 0,
            'approvedToday' => QcCheck::whereDate('check_date', today())->where('overall_status', 'approved')->count(),
            'pendingDespatch' => $workOrderStats->qc_approved ?? 0,
            'pendingGate' => $workOrderStats->in_despatch ?? 0,
            'lowStockItems' => 0,
            'pendingGrn' => Grn::where('status', 'pending_qc')->count(),
            'totalProducts' => $workOrderStats->total ?? 0,
        ];
        
        $recentQc = QcCheck::with(['workOrder', 'product', 'supervisor'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $usersByRole = User::where('is_active', true)
            ->selectRaw('role, COUNT(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role');

        return Inertia::render('Dashboard/AdminDashboard', [
            'user' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'stats' => $stats,
            'recentQc' => $recentQc,
            'usersByRole' => $usersByRole,
        ]);
    }
    
    private function supervisorDashboard($user)
    {
        $stats = [
            'pendingQc' => Product::where('status', 'pending_qc')->count(),
            'myApprovedToday' => QcCheck::where('supervisor_id', $user->id)
                ->whereDate('check_date', today())
                ->where('overall_status', 'approved')
                ->count(),
            'myRejectedToday' => QcCheck::where('supervisor_id', $user->id)
                ->whereDate('check_date', today())
                ->where('overall_status', 'rejected')
                ->count(),
            'totalChecksToday' => QcCheck::where('supervisor_id', $user->id)
                ->whereDate('check_date', today())
                ->count(),
            'pendingInwardQc' => Grn::where('status', 'pending_qc')->count(),
        ];
        
        $pendingProducts = Product::where('status', 'pending_qc')
            ->orderBy('production_date', 'desc')
            ->limit(10)
            ->get();
            
        $myRecentQc = QcCheck::with(['product'])
            ->where('supervisor_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return Inertia::render('Dashboard/SupervisorDashboard', [
            'user' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'stats' => $stats,
            'pendingProducts' => $pendingProducts,
            'myRecentQc' => $myRecentQc,
        ]);
    }
    
    private function despatchDashboard($user)
    {
        $stats = [
            'pendingApproval' => QcCheck::where('overall_status', 'approved')
                ->whereDoesntHave('despatchApproval')
                ->count(),
            'myApprovedToday' => DespatchApproval::where('manager_id', $user->id)
                ->whereDate('approval_date', today())
                ->where('approval_status', 'approved')
                ->count(),
            'myRejectedToday' => DespatchApproval::where('manager_id', $user->id)
                ->whereDate('approval_date', today())
                ->where('approval_status', 'rejected')
                ->count(),
            'readyForGate' => DespatchApproval::where('approval_status', 'approved')
                ->whereDoesntHave('gateVerification')
                ->count(),
        ];
        
        $pendingItems = QcCheck::with(['product', 'supervisor', 'parameters'])
            ->where('overall_status', 'approved')
            ->whereDoesntHave('despatchApproval')
            ->orderBy('check_date', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Dashboard/DespatchDashboard', [
            'user' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'stats' => $stats,
            'pendingItems' => $pendingItems,
        ]);
    }
    
    private function gateDashboard($user)
    {
        $stats = [
            'pendingVerification' => DespatchApproval::where('approval_status', 'approved')
                ->whereDoesntHave('gateVerification')
                ->count(),
            'verifiedToday' => GateVerification::where('security_id', $user->id)
                ->whereDate('verification_date', today())
                ->where('verification_status', 'verified')
                ->count(),
            'holdToday' => GateVerification::where('security_id', $user->id)
                ->whereDate('verification_date', today())
                ->where('verification_status', 'hold')
                ->count(),
            'totalToday' => GateVerification::where('security_id', $user->id)
                ->whereDate('verification_date', today())
                ->count(),
        ];
        
        $pendingItems = DespatchApproval::with(['qcCheck.product', 'manager'])
            ->where('approval_status', 'approved')
            ->whereDoesntHave('gateVerification')
            ->orderBy('approval_date', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Dashboard/GateDashboard', [
            'user' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'stats' => $stats,
            'pendingItems' => $pendingItems,
        ]);
    }
    
    private function storeDashboard($user)
    {
        $materials = Material::with(['stockBalance'])->active()->get();
        
        $stats = [
            'totalMaterials' => $materials->count(),
            'lowStockItems' => $materials->filter(fn($m) => $m->isLowStock())->count(),
            'outOfStock' => $materials->filter(fn($m) => $m->getCurrentStock() <= 0)->count(),
            'pendingGrn' => Grn::where('status', 'pending_qc')->count(),
            'grnToday' => Grn::whereDate('receipt_date', today())->count(),
        ];
        
        $lowStockItems = $materials->filter(fn($m) => $m->isLowStock())
            ->map(fn($m) => [
                'id' => $m->id,
                'code' => $m->code,
                'name' => $m->name,
                'unit' => $m->unit,
                'current_stock' => $m->getCurrentStock(),
                'reorder_level' => $m->reorder_level,
            ])
            ->take(10)
            ->values();
            
        $recentGrn = Grn::with(['supplier', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return Inertia::render('Dashboard/StoreDashboard', [
            'user' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'stats' => $stats,
            'lowStockItems' => $lowStockItems,
            'recentGrn' => $recentGrn,
        ]);
    }

    private function superAdminDashboard(Request $request, $user)
    {
        $plants = \App\Models\Plant::orderBy('name')->get(['id', 'name', 'code']);
        $selectedPlantId = $request->query('plant_id');

        // Build stats for all or filtered plant
        $workOrderQuery = \App\Models\WorkOrder::query();
        if ($selectedPlantId) {
            $workOrderQuery->where('plant_id', $selectedPlantId);
        }

        $workOrderStats = (clone $workOrderQuery)->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending_qc' THEN 1 ELSE 0 END) as pending_qc,
            SUM(CASE WHEN status = 'qc_approved' THEN 1 ELSE 0 END) as qc_approved,
            SUM(CASE WHEN status = 'in_despatch' THEN 1 ELSE 0 END) as in_despatch,
            SUM(CASE WHEN status = 'dispatched' THEN 1 ELSE 0 END) as dispatched
        ")->first();

        $grnQuery = Grn::query();
        if ($selectedPlantId) {
            $grnQuery->where('plant_id', $selectedPlantId);
        }

        $stats = [
            'totalWorkOrders' => $workOrderStats->total ?? 0,
            'pendingQc' => $workOrderStats->pending_qc ?? 0,
            'qcApproved' => $workOrderStats->qc_approved ?? 0,
            'inDespatch' => $workOrderStats->in_despatch ?? 0,
            'dispatched' => $workOrderStats->dispatched ?? 0,
            'pendingGrn' => $grnQuery->where('status', 'pending_qc')->count(),
            'totalPlants' => $plants->count(),
            'activeUsers' => User::where('is_active', true)->count(),
        ];

        // Stats per plant for overview
        $plantStats = $plants->map(function($plant) {
            $wo = \App\Models\WorkOrder::where('plant_id', $plant->id)->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending_qc' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'dispatched' THEN 1 ELSE 0 END) as dispatched
            ")->first();
            return [
                'id' => $plant->id,
                'name' => $plant->name,
                'code' => $plant->code,
                'total' => $wo->total ?? 0,
                'pending' => $wo->pending ?? 0,
                'dispatched' => $wo->dispatched ?? 0,
            ];
        });

        return Inertia::render('Dashboard/SuperAdminDashboard', [
            'user' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'plants' => $plants,
            'selectedPlantId' => $selectedPlantId ? (int) $selectedPlantId : null,
            'stats' => $stats,
            'plantStats' => $plantStats,
        ]);
    }

    private function unitAdminDashboard($user)
    {
        $plant = $user->plant;

        // WorkOrder stats for this unit
        $workOrderStats = \App\Models\WorkOrder::where('plant_id', $user->plant_id)->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending_qc' THEN 1 ELSE 0 END) as pending_qc,
            SUM(CASE WHEN status = 'qc_approved' THEN 1 ELSE 0 END) as qc_approved,
            SUM(CASE WHEN status = 'in_despatch' THEN 1 ELSE 0 END) as in_despatch,
            SUM(CASE WHEN status = 'dispatched' THEN 1 ELSE 0 END) as dispatched
        ")->first();

        $stats = [
            'totalWorkOrders' => $workOrderStats->total ?? 0,
            'pendingQc' => $workOrderStats->pending_qc ?? 0,
            'qcApproved' => $workOrderStats->qc_approved ?? 0,
            'inDespatch' => $workOrderStats->in_despatch ?? 0,
            'dispatched' => $workOrderStats->dispatched ?? 0,
            'pendingGrn' => Grn::where('plant_id', $user->plant_id)->where('status', 'pending_qc')->count(),
            'grnToday' => Grn::where('plant_id', $user->plant_id)->whereDate('receipt_date', today())->count(),
            'unitUsers' => User::where('plant_id', $user->plant_id)->where('is_active', true)->count(),
        ];

        $recentWorkOrders = \App\Models\WorkOrder::where('plant_id', $user->plant_id)
            ->with(['brand', 'product'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Dashboard/UnitAdminDashboard', [
            'user' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'plant' => $plant ? ['id' => $plant->id, 'name' => $plant->name, 'code' => $plant->code] : null,
            'stats' => $stats,
            'recentWorkOrders' => $recentWorkOrders,
        ]);
    }
}

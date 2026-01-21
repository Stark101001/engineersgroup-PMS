<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QcCheck;
use App\Models\DespatchApproval;
use App\Models\GateVerification;
use App\Models\StockBalance;
use App\Models\Grn;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Get stats based on user role
        $stats = $this->getStats($user);
        
        return Inertia::render('Dashboard', [
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'stats' => $stats,
        ]);
    }
    
    private function getStats($user): array
    {
        return [
            'pendingQc' => Product::where('status', 'pending_qc')->count(),
            'approvedToday' => QcCheck::whereDate('check_date', today())
                ->where('overall_status', 'approved')
                ->count(),
            'pendingDespatch' => DespatchApproval::where('approval_status', 'pending')->count(),
            'pendingGate' => GateVerification::where('verification_status', 'pending')->count(),
            'lowStockItems' => StockBalance::whereRaw('quantity <= 
                (SELECT reorder_level FROM materials WHERE materials.id = stock_balance.material_id)')
                ->count(),
            'pendingGrn' => Grn::where('status', 'pending_qc')->count(),
        ];
    }
}

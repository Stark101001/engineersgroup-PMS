<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

echo "\n=== Current Users ===\n\n";

$users = User::all();
foreach ($users as $u) {
    $active = $u->is_active ? 'Active' : 'INACTIVE';
    echo "ID: {$u->id} | {$u->email} | Role: {$u->role} | Status: {$active}\n";
}

// Find admin user to reassign records
$adminUser = User::where('role', 'admin')->where('is_active', true)->first();
if (!$adminUser) {
    echo "\nNo active admin found. Creating one first.\n";
    $adminUser = User::create([
        'name' => 'System Admin',
        'email' => 'admin@engineersgroup.com',
        'password' => Hash::make('12345'),
        'role' => 'admin',
        'is_active' => true,
        'email_verified_at' => now(),
    ]);
}
echo "\nUsing Admin User ID: {$adminUser->id} ({$adminUser->email}) for reassignment\n";

echo "\n=== Deleting Inactive Users ===\n";

$inactiveUsers = User::where('is_active', false)->get();
foreach ($inactiveUsers as $user) {
    echo "\nProcessing: {$user->name} ({$user->email}, ID: {$user->id})\n";
    
    // Reassign QC checks to admin
    $qcCount = DB::table('qc_checks')->where('supervisor_id', $user->id)->count();
    if ($qcCount > 0) {
        DB::table('qc_checks')->where('supervisor_id', $user->id)->update(['supervisor_id' => $adminUser->id]);
        echo "  - Reassigned {$qcCount} QC checks to admin\n";
    }
    
    // Reassign work orders to admin
    $woCount = DB::table('work_orders')->where('created_by', $user->id)->count();
    if ($woCount > 0) {
        DB::table('work_orders')->where('created_by', $user->id)->update(['created_by' => $adminUser->id]);
        echo "  - Reassigned {$woCount} work orders to admin\n";
    }
    
    // Check for any other foreign keys
    $tables = ['despatch_approvals' => 'manager_id', 'gate_verifications' => 'security_id'];
    foreach ($tables as $table => $col) {
        try {
            $count = DB::table($table)->where($col, $user->id)->count();
            if ($count > 0) {
                DB::table($table)->where($col, $user->id)->update([$col => $adminUser->id]);
                echo "  - Reassigned {$count} {$table} to admin\n";
            }
        } catch (Exception $e) {
            // Table might not exist
        }
    }
    
    // Now delete
    try {
        $user->delete();
        echo "  - DELETED successfully\n";
    } catch (Exception $e) {
        echo "  - ERROR: " . $e->getMessage() . "\n";
    }
}

echo "\n=== Creating New Users with @engineersgroup.com ===\n";

$newUsers = [
    ['name' => 'System Admin', 'email' => 'admin@engineersgroup.com', 'role' => 'admin'],
    ['name' => 'QC Supervisor', 'email' => 'qc@engineersgroup.com', 'role' => 'supervisor'],
    ['name' => 'Despatch Manager', 'email' => 'despatch@engineersgroup.com', 'role' => 'despatch_manager'],
    ['name' => 'Gate Security', 'email' => 'gate@engineersgroup.com', 'role' => 'gate_security'],
    ['name' => 'Store Manager', 'email' => 'store@engineersgroup.com', 'role' => 'store_manager'],
];

foreach ($newUsers as $userData) {
    $user = User::updateOrCreate(
        ['email' => $userData['email']],
        [
            'name' => $userData['name'],
            'password' => Hash::make('12345'),
            'role' => $userData['role'],
            'is_active' => true,
            'email_verified_at' => now(),
        ]
    );
    echo "Created/Updated: {$user->email} | Role: {$user->role}\n";
}

echo "\n=== Final User List ===\n\n";

$users = User::orderBy('id')->get();
foreach ($users as $u) {
    $active = $u->is_active ? 'Active' : 'Inactive';
    echo "ID: {$u->id} | {$u->email} | Role: {$u->role} | Status: {$active}\n";
}

echo "\n=== Done ===\n";
echo "\nAll users can login with password: 12345\n";

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QcParameterMaster;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HitechSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin User', 'email' => 'admin@hitechgroup.com', 'password' => Hash::make('admin123'), 'role' => 'admin', 'employee_id' => 'HT-ADM-001'],
            ['name' => 'QC Supervisor', 'email' => 'supervisor@hitechgroup.com', 'password' => Hash::make('super123'), 'role' => 'supervisor', 'employee_id' => 'HT-SUP-001'],
            ['name' => 'Despatch Manager', 'email' => 'despatch@hitechgroup.com', 'password' => Hash::make('desp123'), 'role' => 'despatch_manager', 'employee_id' => 'HT-DSP-001'],
            ['name' => 'Gate Security', 'email' => 'security@hitechgroup.com', 'password' => Hash::make('gate123'), 'role' => 'gate_security', 'employee_id' => 'HT-SEC-001'],
            ['name' => 'Store Manager', 'email' => 'store@hitechgroup.com', 'password' => Hash::make('store123'), 'role' => 'store_manager', 'employee_id' => 'HT-STR-001'],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(['email' => $user['email']], $user + ['is_active' => true]);
        }

        $params = [
            ['name' => 'Visual Inspection', 'check_type' => 'pass_fail', 'expected_value' => 'No visible defects', 'order' => 1],
            ['name' => 'Dimensional Accuracy', 'check_type' => 'numeric', 'expected_value' => 'Within ±0.5mm', 'unit' => 'mm', 'order' => 2],
            ['name' => 'Surface Finish', 'check_type' => 'grade', 'expected_value' => 'Grade A or B', 'order' => 3],
            ['name' => 'Functional Test', 'check_type' => 'pass_fail', 'expected_value' => 'All functions working', 'order' => 4],
            ['name' => 'Packaging Quality', 'check_type' => 'pass_fail', 'expected_value' => 'Proper packaging', 'order' => 5],
        ];

        foreach ($params as $param) {
            QcParameterMaster::firstOrCreate(['name' => $param['name']], $param + ['image_required' => true, 'is_active' => true]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QcParameterMaster;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HitechSeeder extends Seeder
{
    /**
     * Seed the initial data for Hi Tech PMS.
     */
    public function run(): void
    {
        // Create default users for each role
        $this->createUsers();
        
        // Create default QC parameters
        $this->createQcParameters();
    }

    private function createUsers(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@hitechgroup.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'employee_id' => 'HT-ADM-001',
                'is_active' => true,
            ],
            [
                'name' => 'QC Supervisor',
                'email' => 'supervisor@hitechgroup.com',
                'password' => Hash::make('super123'),
                'role' => 'supervisor',
                'employee_id' => 'HT-SUP-001',
                'is_active' => true,
            ],
            [
                'name' => 'Despatch Manager',
                'email' => 'despatch@hitechgroup.com',
                'password' => Hash::make('desp123'),
                'role' => 'despatch_manager',
                'employee_id' => 'HT-DSP-001',
                'is_active' => true,
            ],
            [
                'name' => 'Gate Security',
                'email' => 'security@hitechgroup.com',
                'password' => Hash::make('gate123'),
                'role' => 'gate_security',
                'employee_id' => 'HT-SEC-001',
                'is_active' => true,
            ],
            [
                'name' => 'Store Manager',
                'email' => 'store@hitechgroup.com',
                'password' => Hash::make('store123'),
                'role' => 'store_manager',
                'employee_id' => 'HT-STR-001',
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }

    private function createQcParameters(): void
    {
        $parameters = [
            [
                'name' => 'Visual Inspection',
                'category' => null, // Applies to all
                'check_type' => 'pass_fail',
                'expected_value' => 'No visible defects, scratches, or damage',
                'order' => 1,
                'image_required' => true,
            ],
            [
                'name' => 'Dimensional Accuracy',
                'category' => null,
                'check_type' => 'numeric',
                'expected_value' => 'Within ±0.5mm tolerance',
                'unit' => 'mm',
                'order' => 2,
                'image_required' => true,
            ],
            [
                'name' => 'Surface Finish',
                'category' => null,
                'check_type' => 'grade',
                'expected_value' => 'Grade A or B acceptable',
                'order' => 3,
                'image_required' => true,
            ],
            [
                'name' => 'Functional Test',
                'category' => null,
                'check_type' => 'pass_fail',
                'expected_value' => 'All functions working as specified',
                'order' => 4,
                'image_required' => true,
            ],
            [
                'name' => 'Packaging Quality',
                'category' => null,
                'check_type' => 'pass_fail',
                'expected_value' => 'Proper packaging, labels, and documentation',
                'order' => 5,
                'image_required' => true,
            ],
        ];

        foreach ($parameters as $param) {
            QcParameterMaster::firstOrCreate(
                ['name' => $param['name'], 'category' => $param['category']],
                $param
            );
        }
    }
}

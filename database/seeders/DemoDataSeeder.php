<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Plant;
use App\Models\ProductCategory;
use App\Models\WorkOrder;
use App\Models\QcCheck;
use App\Models\DespatchApproval;
use App\Models\GateVerification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Cleanup Tables to prevent duplicates on re-runs
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        WorkOrder::truncate();
        QcCheck::truncate();
        DespatchApproval::truncate(); // linking table
        GateVerification::truncate();
        \App\Models\DespatchRecord::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $faker = Faker::create('en_IN');

        // Get Dependencies
        $plants = Plant::all();
        $geoshield = Brand::where('name', 'GEO-SHIELD')->first();
        $naturepac = Brand::where('name', 'NATURE-PAC')->first();
        $categories = ProductCategory::all();

        $admin = User::where('email', 'admin@engineersgroup.com')->first() ?? User::first();
        $qcUser = User::where('email', 'qc@engineersgroup.com')->first() ?? $admin;
        $dispatchUser = User::where('email', 'despatch@engineersgroup.com')->first() ?? $admin;
        $gateUser = User::where('email', 'gate@engineersgroup.com')->first() ?? $admin;

        // Helper to create WO
        $createWo = function ($status, $brand, $prefix) use ($faker, $plants, $categories, $admin) {
            $cat = $categories->where('brand_id', $brand->id)->random();
            return WorkOrder::create([
                'invoice_number' => $prefix . '-' . strtoupper(substr(uniqid(), -6)),
                'wo_number' => 'WO-' . strtoupper(substr(uniqid(), -8)),
                'po_number' => 'PO-' . strtoupper(substr(uniqid(), -6)),
                'customer_name' => $faker->company,
                'brand_id' => $brand->id,
                'plant_id' => $plants->random()->id,
                'category_id' => $cat->id,
                'quantity' => $faker->numberBetween(100, 5000),
                'unit' => 'Nos',
                'status' => $status,
                'remarks' => $cat->name . ' - Standard Grade',
                'created_by' => $admin->id,
                'order_date' => now()->subDays(rand(5, 10)),
                'delivery_date' => now()->addDays(rand(5, 10)),
            ]);
        };

        // 1. Pending QC (5 items)
        try {
            for ($i = 0; $i < 5; $i++) {
                $wo = $createWo(WorkOrder::STATUS_PENDING_QC, $i % 2 == 0 ? $geoshield : $naturepac, 'INV-PEN');
            }
        } catch (\Exception $e) {
            echo "Step 1 Failed: " . $e->getMessage() . "\n";
        }

        // 2. QC Approved (3 items)
        try {
            for ($i = 0; $i < 3; $i++) {
                $wo = $createWo(WorkOrder::STATUS_QC_APPROVED, $geoshield, 'INV-APP');
                QcCheck::create([
                    'work_order_id' => $wo->id,
                    'supervisor_id' => $qcUser->id,
                    'check_date' => now()->subHours(rand(1, 24)),
                    'overall_status' => 'approved',
                    'remarks' => 'All checks passed.'
                ]);
            }
        } catch (\Exception $e) {
            echo "Step 2 Failed: " . $e->getMessage() . "\n";
        }

        // 3. Rejected (2 items)
        try {
            for ($i = 0; $i < 2; $i++) {
                $wo = $createWo(WorkOrder::STATUS_QC_REJECTED, $naturepac, 'INV-REJ');
                QcCheck::create([
                    'work_order_id' => $wo->id,
                    'supervisor_id' => $qcUser->id,
                    'check_date' => now()->subHours(rand(1, 48)),
                    'overall_status' => 'rejected',
                    'remarks' => 'Defects found in visual inspection.'
                ]);
            }
        } catch (\Exception $e) {
            echo "Step 3 Failed: " . $e->getMessage() . "\n";
        }

        // 4. In Dispatch (3 items)
        try {
            for ($i = 0; $i < 3; $i++) {
                $wo = $createWo(WorkOrder::STATUS_IN_DESPATCH, $geoshield, 'INV-DSP');
                $check = QcCheck::create([
                    'work_order_id' => $wo->id,
                    'supervisor_id' => $qcUser->id,
                    'check_date' => now()->subDays(rand(1, 2)),
                    'overall_status' => 'approved',
                    'remarks' => 'Ready for dispatch'
                ]);

                DespatchApproval::create([
                    'qc_check_id' => $check->id,
                    'manager_id' => $dispatchUser->id,
                    'approval_status' => 'approved',
                    'approval_date' => now()->subHours(rand(1, 5))
                ]);

                \App\Models\DespatchRecord::create([
                    'work_order_id' => $wo->id,
                    'packet_count' => rand(10, 50),
                    'vehicle_number' => 'HR-55-' . $faker->numerify('####'),
                    'dispatched_by' => $dispatchUser->id,
                    'dispatch_date' => now()->subHours(rand(1, 5)),
                    'remarks' => 'Loaded and ready.'
                ]);
            }
        } catch (\Exception $e) {
            echo "Step 4 Failed: " . $e->getMessage() . "\n";
        }

        // 5. Gate Verified (3 items)
        try {
            for ($i = 0; $i < 3; $i++) {
                $wo = $createWo(WorkOrder::STATUS_DISPATCHED, $naturepac, 'INV-DONE');

                $check = QcCheck::create([
                    'work_order_id' => $wo->id,
                    'supervisor_id' => $qcUser->id,
                    'check_date' => now()->subDays(rand(3, 5)),
                    'overall_status' => 'approved'
                ]);

                DespatchApproval::create([
                    'qc_check_id' => $check->id,
                    'manager_id' => $dispatchUser->id,
                    'approval_status' => 'approved',
                    'approval_date' => now()->subDays(rand(1, 2))
                ]);

                \App\Models\DespatchRecord::create([
                    'work_order_id' => $wo->id,
                    'packet_count' => rand(20, 100),
                    'vehicle_number' => 'DL-10-' . $faker->numerify('####'),
                    'dispatched_by' => $dispatchUser->id,
                    'dispatch_date' => now()->subDays(rand(1, 2)),
                    'remarks' => 'Dispatched successfully.'
                ]);

                /* GateVerification::create([
                    'work_order_id' => $wo->id,
                    'security_id' => $gateUser->id,
                    'verification_status' => 'verified',
                    'verification_date' => now(),
                    'remarks' => 'Vehicle verified and exited.'
                ]); */
            }
        } catch (\Exception $e) {
            echo "Step 5 Failed: " . $e->getMessage() . "\n";
        }
    }
}

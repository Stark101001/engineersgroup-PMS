<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@engineersgroup.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('12345'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. QC Inspector
        User::updateOrCreate(
            ['email' => 'qc@engineersgroup.com'],
            [
                'name' => 'QC Supervisor',
                'password' => Hash::make('12345'),
                'role' => 'supervisor',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 3. Dispatch Manager
        User::updateOrCreate(
            ['email' => 'despatch@engineersgroup.com'],
            [
                'name' => 'Despatch Manager',
                'password' => Hash::make('12345'),
                'role' => 'despatch_manager',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 4. Gate Security
        User::updateOrCreate(
            ['email' => 'gate@engineersgroup.com'],
            [
                'name' => 'Gate Security',
                'password' => Hash::make('12345'),
                'role' => 'gate_security',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 5. Store Manager
        User::updateOrCreate(
            ['email' => 'store@engineersgroup.com'],
            [
                'name' => 'Store Manager',
                'password' => Hash::make('12345'),
                'role' => 'store_manager',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 6. Super Admin (access to all plants)
        User::updateOrCreate(
            ['email' => 'superadmin@engineersgroup.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12345'),
                'role' => 'super_admin',
                'is_active' => true,
                'plant_id' => null,
                'email_verified_at' => now(),
            ]
        );

        // 7-9. Unit Admins for each plant
        $plants = \App\Models\Plant::all();
        foreach ($plants as $plant) {
            $emailSlug = strtolower(str_replace([' ', '-'], '', $plant->code));
            User::updateOrCreate(
                ['email' => "unitadmin.{$emailSlug}@engineersgroup.com"],
                [
                    'name' => "{$plant->name} Admin",
                    'password' => Hash::make('12345'),
                    'role' => 'unit_admin',
                    'plant_id' => $plant->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}

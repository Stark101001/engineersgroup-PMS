<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('gate_verifications', function (Blueprint $table) {
            $table->string('vehicle_number_plate')->nullable()->after('verification_status');
            $table->string('gate_pass_image_url')->nullable()->after('vehicle_number_plate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gate_verifications', function (Blueprint $table) {
            //
        });
    }
};

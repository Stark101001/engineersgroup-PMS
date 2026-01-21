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
        Schema::create('gate_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('despatch_approval_id')->constrained()->onDelete('cascade');
            $table->foreignId('security_id')->constrained('users')->onDelete('restrict');
            $table->enum('verification_status', ['pending', 'verified', 'rejected', 'hold'])->default('pending');
            $table->dateTime('verification_date')->nullable();
            $table->text('remarks')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->timestamps();
            
            $table->index(['despatch_approval_id', 'verification_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_verifications');
    }
};

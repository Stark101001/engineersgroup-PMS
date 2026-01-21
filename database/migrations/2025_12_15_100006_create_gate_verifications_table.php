<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gate_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('work_orders')->onDelete('cascade'); // Changed to link directly to WO
            $table->foreignId('security_id')->constrained('users')->onDelete('restrict');
            $table->enum('verification_status', ['pending', 'verified', 'rejected', 'hold'])->default('pending');
            $table->dateTime('verification_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index(['work_order_id', 'verification_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_verifications');
    }
};

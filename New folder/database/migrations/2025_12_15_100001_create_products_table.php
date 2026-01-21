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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('batch_number');
            $table->date('production_date');
            $table->enum('status', ['pending_qc', 'qc_approved', 'qc_rejected', 'despatch_approved', 'despatch_rejected', 'gate_verified', 'dispatched'])->default('pending_qc');
            $table->integer('quantity')->default(1);
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index(['batch_number', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

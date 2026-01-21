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
        Schema::create('grns', function (Blueprint $table) {
            $table->id();
            $table->string('grn_number')->unique();
            $table->foreignId('supplier_id')->constrained()->onDelete('restrict');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->date('receipt_date');
            $table->string('po_reference')->nullable();
            $table->string('challan_number')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->enum('status', ['draft', 'pending_qc', 'qc_approved', 'qc_rejected', 'partial_approved', 'stock_updated'])->default('draft');
            $table->text('remarks')->nullable();
            $table->timestamps();
            
            $table->index(['grn_number', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grns');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('wo_number')->unique();
            $table->string('po_number')->nullable();
            $table->string('invoice_number')->nullable();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('plant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name')->nullable();
            $table->integer('quantity')->default(0);
            $table->string('unit')->default('pcs');
            $table->date('order_date')->nullable();
            $table->date('delivery_date')->nullable();
            $table->text('remarks')->nullable();
            $table->string('ocr_image')->nullable(); // Original scanned image
            $table->text('ocr_raw_text')->nullable(); // Raw OCR output for reference
            $table->enum('status', ['pending', 'in_production', 'pending_qc', 'qc_approved', 'qc_rejected', 'in_despatch', 'dispatched'])->default('pending');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['wo_number', 'po_number', 'invoice_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};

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
        Schema::create('qc_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('supervisor_id')->constrained('users')->onDelete('restrict');
            $table->dateTime('check_date');
            $table->enum('overall_status', ['pending', 'approved', 'rejected', 'conditional'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
            
            $table->index(['product_id', 'overall_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_checks');
    }
};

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
        Schema::create('qc_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qc_check_id')->constrained()->onDelete('cascade');
            $table->foreignId('parameter_master_id')->nullable()->constrained('qc_parameters_master')->onDelete('set null');
            $table->string('parameter_name');
            $table->string('expected_value')->nullable();
            $table->string('actual_value')->nullable();
            $table->enum('status', ['pass', 'fail', 'conditional', 'pending'])->default('pending');
            $table->string('image_url')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_parameters');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inward_qc_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inward_qc_id')->constrained()->onDelete('cascade');
            $table->string('parameter_name');
            $table->string('expected_value')->nullable();
            $table->string('actual_value')->nullable();
            $table->enum('status', ['pass', 'fail', 'conditional', 'pending'])->default('pending');
            $table->string('image_url')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inward_qc_parameters');
    }
};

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
        Schema::create('qc_parameters_master', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable(); // Product category this applies to
            $table->string('check_type')->default('pass_fail'); // pass_fail, numeric, grade
            $table->string('expected_value')->nullable();
            $table->string('unit')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('image_required')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_parameters_master');
    }
};

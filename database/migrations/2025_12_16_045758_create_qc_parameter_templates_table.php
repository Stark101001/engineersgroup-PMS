<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qc_parameter_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('product_categories')->onDelete('cascade');
            $table->string('name'); // Parameter name (e.g., Weight, Thickness, Color, etc.)
            $table->string('code', 50); // Machine-readable code
            $table->enum('type', ['text', 'number', 'boolean', 'select', 'image'])->default('text');
            $table->string('unit')->nullable(); // kg, mm, gsm, etc.
            $table->string('expected_value')->nullable(); // Expected/standard value
            $table->string('min_value')->nullable(); // For number types
            $table->string('max_value')->nullable(); // For number types
            $table->text('options')->nullable(); // JSON array for select type
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('requires_image')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['category_id', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qc_parameter_templates');
    }
};

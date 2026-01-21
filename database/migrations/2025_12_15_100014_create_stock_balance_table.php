<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_balance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->onDelete('cascade');
            $table->string('location')->default('main');
            $table->decimal('quantity', 12, 3)->default(0);
            $table->timestamp('last_updated')->useCurrent();
            $table->timestamps();
            $table->unique(['material_id', 'location']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_balance');
    }
};

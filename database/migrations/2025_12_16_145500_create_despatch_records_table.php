<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('despatch_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained()->onDelete('cascade');
            $table->integer('packet_count');
            $table->string('vehicle_number');
            $table->string('loading_image_path')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('dispatched_by')->constrained('users')->onDelete('restrict');
            $table->dateTime('dispatch_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('despatch_records');
    }
};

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
        Schema::create('despatch_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qc_check_id')->constrained()->onDelete('cascade');
            $table->foreignId('manager_id')->constrained('users')->onDelete('restrict');
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->dateTime('approval_date')->nullable();
            $table->text('remarks')->nullable();
            $table->string('destination')->nullable();
            $table->timestamps();
            
            $table->index(['qc_check_id', 'approval_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('despatch_approvals');
    }
};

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
        Schema::table('gate_verifications', function (Blueprint $table) {
            // Just add the missing column, ignore dropping for now to avoid FK constraint errors
            if (!Schema::hasColumn('gate_verifications', 'work_order_id')) {
                 $table->foreignId('work_order_id')->nullable()->constrained('work_orders')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gate_verifications', function (Blueprint $table) {
            //
        });
    }
};

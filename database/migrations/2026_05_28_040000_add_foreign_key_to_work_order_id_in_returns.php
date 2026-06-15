<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Delete orphaned records from returns table that don't have matching work_orders
        DB::table('returns')
            ->whereNotIn('work_order_id', DB::table('work_orders')->select('id'))
            ->delete();

        // Add foreign key constraint to work_order_id
        Schema::table('returns', function (Blueprint $table) {
            try {
                $table->foreign('work_order_id')->references('id')->on('work_orders')->onDelete('cascade');
            } catch (Exception $e) {
                // Foreign key might already exist, skip
            }
        });
    }

    public function down(): void
    {
        Schema::table('returns', function (Blueprint $table) {
            try {
                $table->dropForeign(['work_order_id']);
            } catch (Exception $e) {
                // Foreign key might not exist, skip
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('returns', function (Blueprint $table) {
            // Add work_order_id as nullable column (without constraint - will be added in next migration)
            $table->unsignedBigInteger('work_order_id')->nullable()->after('stock_out_id');
        });
    }

    public function down(): void
    {
        Schema::table('returns', function (Blueprint $table) {
            try {
                $table->dropForeign(['work_order_id']);
            } catch (Exception $e) {
                // Foreign key might not exist, continue anyway
            }
            $table->dropColumn('work_order_id');
        });
    }
};

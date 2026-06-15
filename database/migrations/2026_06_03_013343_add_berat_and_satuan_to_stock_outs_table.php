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
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->decimal('berat_keluar', 10, 2)->nullable()->comment('Berat barang yang dikeluarkan');
            $table->string('satuan_berat')->nullable()->comment('Satuan berat (kg, g, mg, ton, oz, lb)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropColumn(['berat_keluar', 'satuan_berat']);
        });
    }
};

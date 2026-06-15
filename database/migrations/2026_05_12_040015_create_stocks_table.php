<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique()->comment('Kode unik barang');
            $table->string('nama_barang');
            $table->decimal('stok_saat_ini', 10, 2)->default(0)->comment('Jumlah stok terkini (otomatis dihitung)');
            $table->decimal('berat_total', 10, 2)->default(0)->comment('Total berat stok tersisa (kg)');
            $table->string('satuan')->default('pcs')->comment('Satuan barang: pcs, liter, kg, dll');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};

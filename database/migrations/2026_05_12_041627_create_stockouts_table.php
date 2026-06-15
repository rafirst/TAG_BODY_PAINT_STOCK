<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_outs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_keperluan')->comment('Keperluan atau keterangan barang keluar');
            $table->foreignId('stock_id')->constrained('stocks')->onDelete('cascade');
            $table->integer('jumlah_keluar')->comment('Jumlah barang yang dikeluarkan');
            $table->timestamp('tanggal_keluar')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_outs');
    }
};

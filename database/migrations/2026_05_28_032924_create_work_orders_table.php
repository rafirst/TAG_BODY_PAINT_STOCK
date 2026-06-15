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
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('no_work_order')->unique()->comment('Nomor Work Order unik');
            $table->string('nama_konsumen');
            $table->string('jenis_kendaraan');
            $table->text('keterangan_kerusakan');
            $table->foreignId('stock_id')->constrained('stocks')->onDelete('cascade');
            $table->integer('jumlah_keluar')->comment('Jumlah barang yang diambil');
            $table->string('status')->default('on_progress')->comment('Status: on_progress, selesai, batal');
            $table->string('foto')->nullable();
            $table->timestamp('tanggal_keluar')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};

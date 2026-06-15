<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_ins', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice')->unique()->comment('Nomor invoice unik');
            $table->foreignId('stock_id')->constrained('stocks')->onDelete('cascade');
            $table->integer('jumlah')->comment('Jumlah barang masuk');
            $table->decimal('berat', 10, 2)->comment('Berat barang masuk (kg)');
            $table->string('foto')->nullable()->comment('Path foto barang');
            $table->timestamp('tanggal_masuk')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_ins');
    }
};

<?php

// CONTOH MIGRATION: Tambahkan kolom untuk menyimpan path PDF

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
            // Tambahkan kolom untuk menyimpan path dokumen PDF
            $table->string('dokumen_pendukung')->nullable()->after('foto');
            $table->timestamp('dokumen_uploaded_at')->nullable()->after('dokumen_pendukung');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropColumn(['dokumen_pendukung', 'dokumen_uploaded_at']);
        });
    }
};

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
            // Check if columns don't exist before adding
            if (! Schema::hasColumn('stock_outs', 'no_work_order')) {
                $table->string('no_work_order')->nullable()->unique()->after('stock_id')->comment('Nomor Work Order');
            }
            if (! Schema::hasColumn('stock_outs', 'nama_konsumen')) {
                $table->string('nama_konsumen')->nullable()->after('no_work_order')->comment('Nama konsumen/penerima');
            }
            if (! Schema::hasColumn('stock_outs', 'jenis_kendaraan')) {
                $table->string('jenis_kendaraan')->nullable()->after('nama_konsumen')->comment('Jenis kendaraan');
            }
            if (! Schema::hasColumn('stock_outs', 'plat_nomor')) {
                $table->string('plat_nomor')->nullable()->after('jenis_kendaraan')->comment('Nomor polisi kendaraan');
            }
            if (! Schema::hasColumn('stock_outs', 'keterangan_kerusakan')) {
                $table->text('keterangan_kerusakan')->nullable()->after('plat_nomor')->comment('Keterangan kerusakan/keperluan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            if (Schema::hasColumn('stock_outs', 'no_work_order')) {
                $table->dropColumn('no_work_order');
            }
            if (Schema::hasColumn('stock_outs', 'nama_konsumen')) {
                $table->dropColumn('nama_konsumen');
            }
            if (Schema::hasColumn('stock_outs', 'jenis_kendaraan')) {
                $table->dropColumn('jenis_kendaraan');
            }
            if (Schema::hasColumn('stock_outs', 'plat_nomor')) {
                $table->dropColumn('plat_nomor');
            }
            if (Schema::hasColumn('stock_outs', 'keterangan_kerusakan')) {
                $table->dropColumn('keterangan_kerusakan');
            }
        });
    }
};

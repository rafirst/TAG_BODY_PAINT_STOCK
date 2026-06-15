<?php

use App\Models\Stock;
use App\Models\StockOut;
use App\Models\StockReturn;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Database is refreshed automatically
});

it('increments stock weight when return is created', function () {
    // Create stock with satuan_berat = 'g' and initial weight 8000g
    $stock = Stock::create([
        'kode_barang' => 'TEST-001',
        'nama_barang' => 'Test Item',
        'satuan' => 'botol',
        'stok_saat_ini' => 8,
        'berat_total' => 8000,
        'satuan_berat' => 'g',
    ]);

    // Create stock out for reference
    $stockOut = StockOut::create([
        'no_work_order' => 'WO-TEST-001',
        'nama_konsumen' => 'Test',
        'jenis_kendaraan' => 'Mobil',
        'keterangan_kerusakan' => 'Test',
        'stock_id' => $stock->id,
        'jumlah_keluar' => 0,
    ]);

    $initialBerat = $stock->berat_total; // 8000g
    $initialStok = $stock->stok_saat_ini; // 8

    // Create return with 300g
    $return = StockReturn::create([
        'stock_out_id' => $stockOut->id,
        'stock_id' => $stock->id,
        'nama_kendaraan' => 'Test Vehicle',
        'sisa_berat' => 300,
        'satuan_berat' => 'g',
        'foto' => null,
    ]);

    // Refresh stock from database
    $stock->refresh();

    // Verify stock was incremented correctly
    expect((float) $stock->berat_total)->toBe(8300.0) // 8000g + 300g
        ->and((float) $stock->stok_saat_ini)->toBe(9.0); // 8 + 1
});

it('converts gram to kg when stock is stored in kg', function () {
    // Create stock with satuan_berat = 'kg' and initial weight 8kg
    $stock = Stock::create([
        'kode_barang' => 'TEST-002',
        'nama_barang' => 'Test Item 2',
        'satuan' => 'botol',
        'stok_saat_ini' => 8,
        'berat_total' => 8.0,
        'satuan_berat' => 'kg',
    ]);

    // Create stock out
    $stockOut = StockOut::create([
        'no_work_order' => 'WO-TEST-002',
        'nama_konsumen' => 'Test',
        'jenis_kendaraan' => 'Mobil',
        'keterangan_kerusakan' => 'Test',
        'stock_id' => $stock->id,
        'jumlah_keluar' => 0,
    ]);

    // Create return with 300g (should be converted to 0.3kg)
    $return = StockReturn::create([
        'stock_out_id' => $stockOut->id,
        'stock_id' => $stock->id,
        'nama_kendaraan' => 'Test Vehicle',
        'sisa_berat' => 300,
        'satuan_berat' => 'g',
        'foto' => null,
    ]);

    // Refresh stock
    $stock->refresh();

    // Verify: 8kg + 0.3kg = 8.3kg
    expect((float) $stock->berat_total)->toBe(8.3)
        ->and((float) $stock->stok_saat_ini)->toBe(9.0);
});

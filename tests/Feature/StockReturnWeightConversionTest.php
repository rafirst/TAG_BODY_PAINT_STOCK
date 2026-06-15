<?php

use App\Models\Stock;
use App\Models\StockOut;
use App\Models\StockReturn;

beforeEach(function () {
    // Clear previous test data
    Stock::whereIn('kode_barang', [
        'TEST-001',
        'TEST-002',
        'TEST-003',
        'TEST-004',
    ])->delete();
});

it('converts gram to kg when adding return to stock', function () {
    // Create stock without factory (to avoid boot events)
    $stock = Stock::create([
        'kode_barang' => 'TEST-001-'.time(),
        'nama_barang' => 'Test Item',
        'satuan' => 'botol',
        'stok_saat_ini' => 8,
        'berat_total' => 8.0,
    ]);

    // Create stock out without factory
    $stockOut = StockOut::create([
        'no_work_order' => 'WO-TEST-001-'.time(),
        'nama_konsumen' => 'Test',
        'jenis_kendaraan' => 'Mobil',
        'keterangan_kerusakan' => 'Test',
        'stock_id' => $stock->id,
        'jumlah_keluar' => 0,
    ]);

    $initialWeight = $stock->berat_total;
    $initialStock = $stock->stok_saat_ini;

    // Create return dengan 500 gram
    $return = StockReturn::create([
        'stock_out_id' => $stockOut->id,
        'stock_id' => $stock->id,
        'nama_kendaraan' => 'Test Vehicle',
        'sisa_berat' => 500,
        'satuan_berat' => 'g', // gram!
        'foto' => null,
    ]);

    // Refresh stock dari database
    $stock->refresh();

    // Berat seharusnya naik 0.5 kg (500g), bukan 500 kg
    expect((float) $stock->berat_total)->toEqual($initialWeight + 0.5);
    expect($stock->stok_saat_ini)->toEqual($initialStock + 1);
});

it('converts milligram to kg correctly', function () {
    $stock = Stock::create([
        'kode_barang' => 'TEST-002-'.time(),
        'nama_barang' => 'Test Item 2',
        'satuan' => 'botol',
        'stok_saat_ini' => 10,
        'berat_total' => 10.0,
    ]);

    $stockOut = StockOut::create([
        'no_work_order' => 'WO-TEST-002-'.time(),
        'nama_konsumen' => 'Test',
        'jenis_kendaraan' => 'Mobil',
        'keterangan_kerusakan' => 'Test',
        'stock_id' => $stock->id,
        'jumlah_keluar' => 0,
    ]);

    $initialWeight = $stock->berat_total;

    // Create return dengan 10000 milligram (10 gram)
    $return = StockReturn::create([
        'stock_out_id' => $stockOut->id,
        'stock_id' => $stock->id,
        'nama_kendaraan' => 'Test Vehicle',
        'sisa_berat' => 10000,
        'satuan_berat' => 'mg',
        'foto' => null,
    ]);

    $stock->refresh();

    // 10000 mg = 10 gram = 0.01 kg
    expect((float) $stock->berat_total)->toEqual($initialWeight + 0.01);
});

it('keeps kg as-is when adding return to stock', function () {
    $stock = Stock::create([
        'kode_barang' => 'TEST-003-'.time(),
        'nama_barang' => 'Test Item 3',
        'satuan' => 'botol',
        'stok_saat_ini' => 8,
        'berat_total' => 8.0,
    ]);

    $stockOut = StockOut::create([
        'no_work_order' => 'WO-TEST-003-'.time(),
        'nama_konsumen' => 'Test',
        'jenis_kendaraan' => 'Mobil',
        'keterangan_kerusakan' => 'Test',
        'stock_id' => $stock->id,
        'jumlah_keluar' => 0,
    ]);

    $initialWeight = $stock->berat_total;

    // Create return dengan 0.5 kg
    $return = StockReturn::create([
        'stock_out_id' => $stockOut->id,
        'stock_id' => $stock->id,
        'nama_kendaraan' => 'Test Vehicle',
        'sisa_berat' => 0.5,
        'satuan_berat' => 'kg',
        'foto' => null,
    ]);

    $stock->refresh();

    // 0.5 kg tetap 0.5 kg
    expect((float) $stock->berat_total)->toEqual($initialWeight + 0.5);
});

it('removes return correctly with unit conversion', function () {
    $stock = Stock::create([
        'kode_barang' => 'TEST-004-'.time(),
        'nama_barang' => 'Test Item 4',
        'satuan' => 'botol',
        'stok_saat_ini' => 8,
        'berat_total' => 8.5,
    ]);

    $stockOut = StockOut::create([
        'no_work_order' => 'WO-TEST-004-'.time(),
        'nama_konsumen' => 'Test',
        'jenis_kendaraan' => 'Mobil',
        'keterangan_kerusakan' => 'Test',
        'stock_id' => $stock->id,
        'jumlah_keluar' => 0,
    ]);

    // Create dan delete return dengan 500g
    $return = StockReturn::create([
        'stock_out_id' => $stockOut->id,
        'stock_id' => $stock->id,
        'nama_kendaraan' => 'Test Vehicle',
        'sisa_berat' => 500,
        'satuan_berat' => 'g',
        'foto' => null,
    ]);

    $stock->refresh();
    expect((float) $stock->berat_total)->toEqual(9.0); // 8.5 + 0.5

    // Delete return
    $return->delete();

    $stock->refresh();
    expect((float) $stock->berat_total)->toEqual(8.5); // Back to original
});

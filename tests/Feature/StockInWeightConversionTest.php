<?php

use App\Models\Stock;
use App\Models\StockIn;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('stock in with different unit updates stock with proper conversion', function () {
    // Create stock dengan satuan_berat kg
    $stock = Stock::create([
        'kode_barang' => 'TEST-001',
        'nama_barang' => 'Test Product',
        'stok_saat_ini' => 0,
        'berat_total' => 0,
        'satuan' => 'pcs',
        'satuan_berat' => 'kg',
    ]);

    // Buat stock in dengan satuan berat gram
    $stockIn = StockIn::create([
        'no_invoice' => 'INV-001',
        'stock_id' => $stock->id,
        'jumlah' => 10,
        'berat' => 1000, // 1000 gram
        'satuan_berat' => 'g',
    ]);

    // Refresh stock untuk mendapat nilai terbaru
    $stock->refresh();

    // 1000g = 1kg, jadi berat_total harus 1
    expect($stock->berat_total)->toEqual(1.0);
    expect($stock->stok_saat_ini)->toEqual(10.0);
});

test('stock in with mg unit updates stock with proper conversion', function () {
    $stock = Stock::create([
        'kode_barang' => 'TEST-002',
        'nama_barang' => 'Test Product 2',
        'stok_saat_ini' => 0,
        'berat_total' => 0,
        'satuan' => 'pcs',
        'satuan_berat' => 'kg',
    ]);

    $stockIn = StockIn::create([
        'no_invoice' => 'INV-002',
        'stock_id' => $stock->id,
        'jumlah' => 5,
        'berat' => 500000, // 500000 mg = 0.5 kg
        'satuan_berat' => 'mg',
    ]);

    $stock->refresh();

    // 500000mg = 0.5kg
    expect($stock->berat_total)->toEqual(0.5);
});

test('deleting stock in reduces stock weight with proper conversion', function () {
    $stock = Stock::create([
        'kode_barang' => 'TEST-003',
        'nama_barang' => 'Test Product 3',
        'stok_saat_ini' => 0,
        'berat_total' => 0,
        'satuan' => 'pcs',
        'satuan_berat' => 'kg',
    ]);

    $stockIn1 = StockIn::create([
        'no_invoice' => 'INV-003',
        'stock_id' => $stock->id,
        'jumlah' => 20,
        'berat' => 2000, // 2000g = 2kg
        'satuan_berat' => 'g',
    ]);

    $stockIn2 = StockIn::create([
        'no_invoice' => 'INV-003-B',
        'stock_id' => $stock->id,
        'jumlah' => 10,
        'berat' => 1000, // 1000g = 1kg
        'satuan_berat' => 'g',
    ]);

    $stock->refresh();
    expect($stock->berat_total)->toEqual(3.0);

    // Delete first stock in
    $stockIn1->delete();

    $stock->refresh();
    expect($stock->berat_total)->toEqual(1.0);
    expect($stock->stok_saat_ini)->toEqual(10.0);
});

test('updating stock in quantity updates stock', function () {
    $stock = Stock::create([
        'kode_barang' => 'TEST-004',
        'nama_barang' => 'Test Product 4',
        'stok_saat_ini' => 0,
        'berat_total' => 0,
        'satuan' => 'pcs',
        'satuan_berat' => 'kg',
    ]);

    $stockIn = StockIn::create([
        'no_invoice' => 'INV-004',
        'stock_id' => $stock->id,
        'jumlah' => 10,
        'berat' => 1000, // 1000g = 1kg
        'satuan_berat' => 'g',
    ]);

    $stock->refresh();
    expect($stock->stok_saat_ini)->toEqual(10.0);

    // Update jumlah
    $stockIn->update(['jumlah' => 15]);

    $stock->refresh();
    expect($stock->stok_saat_ini)->toEqual(15.0);
    expect($stock->berat_total)->toEqual(1.0); // Weight should remain same
});


<?php

use App\Models\Stock;
use App\Models\StockIn;
use App\Models\User;

test('keterangan field can be saved and displayed in stock show page', function () {
    // Create user
    $user = User::factory()->create();

    // Create stock
    $stock = Stock::factory()->create();

    // Create stock in with keterangan
    $keterangan = 'Barang dari supplier lokal, berkualitas premium';
    $stockIn = StockIn::create([
        'no_invoice' => 'INV-'.date('YmdHis').mt_rand(1000, 9999),
        'stock_id' => $stock->id,
        'jumlah' => 10,
        'berat' => 5.5,
        'tanggal_masuk' => now(),
        'keterangan' => $keterangan,
    ]);

    // Verify keterangan is saved in database
    expect($stockIn->keterangan)->toBe($keterangan);

    // Verify keterangan displays in stocks.show page
    $response = $this->actingAs($user)->get(route('stocks.show', $stock));

    $response->assertSuccessful();
    $response->assertSee($keterangan);
});

test('keterangan field is optional', function () {
    // Create stock
    $stock = Stock::factory()->create();

    // Create stock in without keterangan
    $stockIn = StockIn::create([
        'no_invoice' => 'INV-'.date('YmdHis').mt_rand(1000, 9999),
        'stock_id' => $stock->id,
        'jumlah' => 5,
        'berat' => 2.5,
        'tanggal_masuk' => now(),
    ]);

    // Verify keterangan is null
    expect($stockIn->keterangan)->toBeNull();
});

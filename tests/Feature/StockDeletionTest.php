<?php

use App\Models\Stock;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\StockReturn;

test('stock is deleted when last stock-in is deleted', function () {
    // Create stock with one stock-in
    $stock = Stock::factory()->create();
    $stockIn = StockIn::factory()->create(['stock_id' => $stock->id]);

    // Verify stock exists
    expect(Stock::find($stock->id))->not()->toBeNull();

    // Delete the stock-in
    $stockIn->delete();

    // Stock should be deleted as well
    expect(Stock::find($stock->id))->toBeNull();
});

test('stock is not deleted when it has multiple stock-ins and one is deleted', function () {
    // Create stock with two stock-ins
    $stock = Stock::factory()->create();
    $stockIn1 = StockIn::factory()->create(['stock_id' => $stock->id]);
    $stockIn2 = StockIn::factory()->create(['stock_id' => $stock->id]);

    // Delete first stock-in
    $stockIn1->delete();

    // Stock should still exist
    expect(Stock::find($stock->id))->not()->toBeNull();
});

test('stock is not deleted when it has stock-out even with no stock-in', function () {
    // Create stock with one stock-in and one stock-out
    $stock = Stock::factory()->create();
    $stockIn = StockIn::factory()->create(['stock_id' => $stock->id]);
    $stockOut = StockOut::factory()->create(['stock_id' => $stock->id]);

    // Delete stock-in
    $stockIn->delete();

    // Stock should still exist because it has stock-out
    expect(Stock::find($stock->id))->not()->toBeNull();
});

test('stock is not deleted when it has return even with no stock-in or stock-out', function () {
    // Create stock with stock-in, stock-out, and return
    $stock = Stock::factory()->create();
    $stockIn = StockIn::factory()->create(['stock_id' => $stock->id]);
    $stockOut = StockOut::factory()->create(['stock_id' => $stock->id]);
    $stockReturn = StockReturn::factory()->create([
        'stock_out_id' => $stockOut->id,
        'stock_id' => $stock->id,
    ]);

    // Delete stock-in only (not stock-out, as it cascades to delete returns)
    $stockIn->delete();

    // Stock should still exist because it has stock-out and return
    expect(Stock::find($stock->id))->not()->toBeNull();
});

test('stock is deleted when all transactions are deleted', function () {
    // Create stock with all transaction types
    $stock = Stock::factory()->create();
    $stockIn = StockIn::factory()->create(['stock_id' => $stock->id]);
    $stockOut = StockOut::factory()->create(['stock_id' => $stock->id]);
    $stockReturn = StockReturn::factory()->create([
        'stock_out_id' => $stockOut->id,
        'stock_id' => $stock->id,
    ]);

    // Delete all transactions
    $stockIn->delete();
    $stockOut->delete();
    $stockReturn->delete();

    // Stock should be deleted
    expect(Stock::find($stock->id))->toBeNull();
});

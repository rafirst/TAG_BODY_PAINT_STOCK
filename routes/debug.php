Route::get('/check-returns', function () {
    $returns = \App\Models\StockReturn::with('stock')
        ->orderBy('id', 'desc')
        ->limit(3)
        ->get(['id', 'stock_id', 'sisa_berat', 'satuan_berat', 'created_at']);

    $stock17 = \App\Models\Stock::find(17);

    return [
        'recent_returns' => $returns,
        'stock_17_berat_total' => $stock17?->berat_total,
    ];
});

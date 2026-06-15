<?php

namespace App\Console\Commands;

use App\Models\Stock;
use App\Models\StockIn;
use Illuminate\Console\Command;

class RecalculateStockWeight extends Command
{
    protected $signature = 'stock:recalculate-weight {--stock-id=}';

    protected $description = 'Recalculate stock weight from returns and stock ins';

    public function handle(): int
    {
        $stockId = $this->option('stock-id');

        if ($stockId) {
            $stocks = Stock::where('id', $stockId)->get();
        } else {
            $stocks = Stock::all();
        }

        foreach ($stocks as $stock) {
            $totalMasuk = StockIn::where('stock_id', $stock->id)->sum('berat');
            $totalKembali = $stock->returns()->sum('sisa_berat');

            $newBerat = $totalMasuk + $totalKembali;

            $this->info("Stock {$stock->id} ({$stock->nama_barang}): {$stock->berat_total} → {$newBerat}");
            $stock->update(['berat_total' => $newBerat]);
        }

        $this->info('Stock weight recalculated successfully!');
        return self::SUCCESS;
    }
}

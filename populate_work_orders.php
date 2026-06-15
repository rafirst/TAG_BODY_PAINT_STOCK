<?php

// Simple script to populate work_orders from existing stock_outs data
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$stockOuts = \App\Models\StockOut::whereNotNull('no_work_order')
    ->orderBy('no_work_order')
    ->get();

$grouped = $stockOuts->groupBy('no_work_order');
$count = 0;

foreach ($grouped as $items) {
    $first = $items->first();
    
    \App\Models\WorkOrder::updateOrCreate(
        ['no_work_order' => $first->no_work_order],
        [
            'nama_konsumen' => $first->nama_konsumen,
            'jenis_kendaraan' => $first->jenis_kendaraan,
            'plat_nomor' => $first->plat_nomor,
            'keterangan_kerusakan' => $first->keterangan_kerusakan,
            'stock_id' => $first->stock_id,
            'jumlah_keluar' => $first->jumlah_keluar,
            'status' => $first->status,
            'foto' => $first->foto,
            'tanggal_keluar' => $first->tanggal_keluar,
        ]
    );
    $count++;
}

// Update stock_outs with work_order_id FK
foreach ($grouped as $items) {
    $workOrder = \App\Models\WorkOrder::where('no_work_order', $items->first()->no_work_order)->first();
    if ($workOrder) {
        $items->each(fn ($item) => $item->update(['work_order_id' => $workOrder->id]));
    }
}

echo "✓ Populated $count WorkOrders and linked StockOuts\n";

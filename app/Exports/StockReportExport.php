<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class StockReportExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Barang Masuk' => new StockInSheet,
            'Barang Keluar' => new StockOutSheet,
            'Work Order' => new WorkOrderSheet,
            'Pengembalian' => new ReturnSheet,
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Exports\StockReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    /**
     * Export semua laporan stok ke file Excel (.xlsx)
     * Berisi 3 sheet: Barang Masuk, Barang Keluar, Pengembalian
     *
     * Route: GET /export/excel
     * Name:  export.excel
     */
    public function exportExcel()
    {
        $namaFile = 'laporan-stok-'.now()->format('d-m-Y').'.xlsx';

        return Excel::download(new StockReportExport, $namaFile);
    }
}

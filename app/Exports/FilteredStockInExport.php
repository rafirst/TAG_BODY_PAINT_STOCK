<?php

namespace App\Exports;

use App\Models\StockIn;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FilteredStockInExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function collection()
    {
        $query = StockIn::with('stock');

        // Filter by search
        if (request('search')) {
            $search = request('search');
            $query->whereHas('stock', function ($q) use ($search) {
                $q->where('nama_barang', 'like', '%'.$search.'%')
                    ->orWhere('kode_barang', 'like', '%'.$search.'%');
            })->orWhere('no_invoice', 'like', '%'.$search.'%');
        }

        // Filter by tanggal dari
        if (request('tanggal_dari')) {
            $query->whereDate('tanggal_masuk', '>=', request('tanggal_dari'));
        }

        // Filter by tanggal sampai
        if (request('tanggal_sampai')) {
            $query->whereDate('tanggal_masuk', '<=', request('tanggal_sampai'));
        }

        return $query->latest()
            ->get()
            ->map(fn ($item) => [
                'No Invoice' => $item->no_invoice,
                'Kode Barang' => $item->stock->kode_barang ?? '-',
                'Nama Barang' => $item->stock->nama_barang ?? '-',
                'Jumlah' => $item->jumlah,
                'Satuan' => $item->stock->satuan ?? '-',
                'Berat' => $item->stock ? number_format(($item->stock->berat_total / $item->stock->stok_saat_ini) * $item->jumlah, 2) : number_format($item->berat, 2),
                'Satuan Berat' => $item->satuan_berat ?? '-',
                'Tanggal Masuk' => $item->tanggal_masuk->format('d/m/Y H:i'),
            ]);
    }

    public function headings(): array
    {
        return [
            'No Invoice',
            'Kode Barang',
            'Nama Barang',
            'Jumlah',
            'Satuan',
            'Berat',
            'Satuan Berat',
            'Tanggal Masuk',
        ];
    }

    public function title(): string
    {
        return 'Barang Masuk';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Baris 1 = header: background merah, teks putih, tebal
            1 => [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FF0000'],
                ],
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
            ],
        ];
    }
}

<?php

namespace App\Exports;

use App\Models\StockIn;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockInSheet implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function collection()
    {
        return StockIn::with('stock')
            ->latest()
            ->get()
            ->map(fn ($item) => [
                'No Invoice' => $item->no_invoice,
                'Kode Barang' => $item->stock->kode_barang ?? '-',
                'Nama Barang' => $item->stock->nama_barang ?? '-',
                'Jumlah' => $item->jumlah,
                'Satuan' => $item->stock->satuan ?? '-',
                'Berat' => $item->berat ? number_format($item->berat, 2) : '-',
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
            // Baris 1 = header: background biru, teks putih, tebal
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4472C4']],
            ],
        ];
    }
}

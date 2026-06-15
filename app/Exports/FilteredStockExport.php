<?php

namespace App\Exports;

use App\Models\Stock;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FilteredStockExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function collection()
    {
        $query = Stock::query();

        // Filter by search (kode barang atau nama barang)
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', '%'.$search.'%')
                    ->orWhere('nama_barang', 'like', '%'.$search.'%');
            });
        }

        // Filter by status stok
        if (request('status_stok')) {
            if (request('status_stok') === 'aman') {
                $query->where('stok_saat_ini', '>', 5);
            } elseif (request('status_stok') === 'kritis') {
                $query->whereBetween('stok_saat_ini', [1, 5]);
            } elseif (request('status_stok') === 'habis') {
                $query->where('stok_saat_ini', '<=', 0);
            }
        }

        return $query->orderBy('nama_barang')
            ->get()
            ->map(fn ($item) => [
                'Kode Barang' => $item->kode_barang,
                'Nama Barang' => $item->nama_barang,
                'Satuan' => $item->satuan,
                'Stok Saat Ini' => $item->stok_saat_ini,
                'Berat Total' => number_format($item->berat_total, 2),
                'Satuan Berat' => $item->satuan_berat ?? '-',
                'Status' => $item->stok_saat_ini <= 0 ? 'HABIS' : ($item->stok_saat_ini <= 5 ? 'KRITIS' : 'AMAN'),
            ]);
    }

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Satuan',
            'Stok Saat Ini',
            'Berat Total',
            'Satuan Berat',
            'Status',
        ];
    }

    public function title(): string
    {
        return 'Master Stock';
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

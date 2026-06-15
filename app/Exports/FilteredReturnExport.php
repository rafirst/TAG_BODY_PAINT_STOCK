<?php

namespace App\Exports;

use App\Models\StockReturn;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FilteredReturnExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function collection()
    {
        $query = StockReturn::with(['stockOut', 'stock']);

        // Search by no work order or nama kendaraan
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('stockOut', function ($subQ) use ($search) {
                    $subQ->where('no_work_order', 'like', "%{$search}%");
                })->orWhere('nama_kendaraan', 'like', "%{$search}%");
            });
        }

        // Filter by tanggal dari
        if (request('tanggal_dari')) {
            $query->whereDate('tanggal_kembali', '>=', request('tanggal_dari'));
        }

        // Filter by tanggal sampai
        if (request('tanggal_sampai')) {
            $query->whereDate('tanggal_kembali', '<=', request('tanggal_sampai'));
        }

        return $query->latest()
            ->get()
            ->map(fn ($item) => [
                'No WO Referensi' => $item->stockOut->no_work_order ?? '-',
                'Nama Kendaraan' => $item->nama_kendaraan,
                'Kode Barang' => $item->stock->kode_barang ?? '-',
                'Nama Barang' => $item->stock->nama_barang ?? '-',
                'Sisa Berat' => number_format($item->sisa_berat, 2),
                'Satuan Berat' => $item->satuan_berat ?? '-',
                'Tanggal Kembali' => $item->tanggal_kembali->format('d/m/Y H:i'),
            ]);
    }

    public function headings(): array
    {
        return [
            'No WO Referensi',
            'Nama Kendaraan',
            'Kode Barang',
            'Nama Barang',
            'Sisa Berat',
            'Satuan Berat',
            'Tanggal Kembali',
        ];
    }

    public function title(): string
    {
        return 'Pengembalian';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Baris 1 = header: background hijau, teks putih, tebal
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '22c55e']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }
}

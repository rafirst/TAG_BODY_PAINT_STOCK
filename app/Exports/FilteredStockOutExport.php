<?php

namespace App\Exports;

use App\Models\StockOut;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FilteredStockOutExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function collection()
    {
        $query = StockOut::with('stock')
            ->whereNotNull('no_work_order');

        // Filter by search
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_konsumen', 'like', '%'.$search.'%')
                    ->orWhere('no_work_order', 'like', '%'.$search.'%')
                    ->orWhere('jenis_kendaraan', 'like', '%'.$search.'%')
                    ->orWhereHas('stock', function ($q) use ($search) {
                        $q->where('nama_barang', 'like', '%'.$search.'%')
                            ->orWhere('kode_barang', 'like', '%'.$search.'%');
                    });
            });
        }

        // Filter by tanggal dari
        if (request('tanggal_dari')) {
            $query->whereDate('tanggal_keluar', '>=', request('tanggal_dari'));
        }

        // Filter by tanggal sampai
        if (request('tanggal_sampai')) {
            $query->whereDate('tanggal_keluar', '<=', request('tanggal_sampai'));
        }

        return $query->latest()
            ->get()
            ->map(fn ($item) => [
                'No Work Order' => $item->no_work_order,
                'Nama Konsumen' => $item->nama_konsumen,
                'Jenis Kendaraan' => $item->jenis_kendaraan,
                'No Polisi' => $item->plat_nomor ?? '-',
                'Kode Barang' => $item->stock->kode_barang ?? '-',
                'Nama Barang' => $item->stock->nama_barang ?? '-',
                'Jumlah Keluar' => $item->jumlah_keluar,
                'Satuan' => $item->stock->satuan ?? '-',
                'Type Material' => $item->stock->type ?? '-',
                'Tanggal Keluar' => $item->tanggal_keluar->format('d/m/Y H:i'),
            ]);
    }

    public function headings(): array
    {
        return [
            'No Work Order',
            'Nama Konsumen',
            'Jenis Kendaraan',
            'No Polisi',
            'Kode Barang',
            'Nama Barang',
            'Jumlah Keluar',
            'Satuan',
            'Type Material',
            'Tanggal Keluar',
        ];
    }

    public function title(): string
    {
        return 'Barang Keluar';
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

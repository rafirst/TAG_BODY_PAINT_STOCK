<?php

namespace App\Exports;

use App\Models\StockOut;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FilteredWorkOrderExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function collection()
    {
        $query = StockOut::with('stock')
            ->whereNotNull('no_work_order');

        // Filter by status
        if (request('status')) {
            $query->where('status', request('status'));
        }

        // Filter by nama konsumen
        if (request('nama_konsumen')) {
            $query->where('nama_konsumen', 'like', '%'.request('nama_konsumen').'%');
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
                'No WO' => $item->no_work_order ?? '-',
                'Nama Konsumen' => $item->nama_konsumen,
                'Jenis Kendaraan' => $item->jenis_kendaraan,
                'Plat Nomor' => $item->plat_nomor ?? '-',
                'Kode Barang' => $item->stock->kode_barang ?? '-',
                'Nama Barang' => $item->stock->nama_barang ?? '-',
                'Jumlah Keluar' => $item->jumlah_keluar,
                'Satuan' => $item->stock->satuan ?? '-',
                'Tanggal Keluar' => $item->tanggal_keluar->format('d/m/Y H:i'),
                'Status' => $item->status?->label() ?? '-',
            ]);
    }

    public function headings(): array
    {
        return [
            'No WO',
            'Nama Konsumen',
            'Jenis Kendaraan',
            'Plat Nomor',
            'Kode Barang',
            'Nama Barang',
            'Jumlah Keluar',
            'Satuan',
            'Tanggal Keluar',
            'Status',
        ];
    }

    public function title(): string
    {
        return 'Work Order';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Baris 1 = header: background merah, teks putih, tebal
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DC2626']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }
}

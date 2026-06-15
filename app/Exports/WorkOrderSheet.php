<?php

namespace App\Exports;

use App\Models\WorkOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WorkOrderSheet implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function collection()
    {
        return WorkOrder::with('stock')
            ->latest('tanggal_keluar')
            ->get()
            ->map(fn ($item) => [
                'No Work Order' => $item->no_work_order ?? '-',
                'Nama Konsumen' => $item->nama_konsumen ?? '-',
                'No Polisi' => $item->plat_nomor ?? '-',
                'Kode Barang' => $item->stock?->kode_barang ?? '-',
                'Nama Barang' => $item->stock?->nama_barang ?? '-',
                'Jumlah Keluar' => $item->jumlah_keluar ?? '-',
                'Satuan' => $item->stock?->satuan ?? '-',
                'Keterangan Kerusakan' => $item->keterangan_kerusakan ?? '-',
                'Status' => $item->status instanceof \BackedEnum ? $item->status->value : ($item->status ?? '-'),
                'Tanggal Keluar' => $item->tanggal_keluar ? $item->tanggal_keluar->format('d/m/Y H:i') : '-',
            ]);
    }

    public function headings(): array
    {
        return [
            'No Work Order',
            'Nama Konsumen',
            'No Polisi',
            'Kode Barang',
            'Nama Barang',
            'Jumlah Keluar',
            'Satuan',
            'Keterangan Kerusakan',
            'Status',
            'Tanggal Keluar',
        ];
    }

    public function title(): string
    {
        return 'Work Order';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Baris 1 = header: background orange, teks putih, tebal
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'F39C12']],
            ],
        ];
    }
}

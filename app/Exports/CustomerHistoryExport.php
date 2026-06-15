<?php

namespace App\Exports;

use App\Models\StockOut;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CustomerHistoryExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $namaKonsumen;

    public function __construct($namaKonsumen)
    {
        $this->namaKonsumen = $namaKonsumen;
    }

    public function collection()
    {
        return StockOut::where('nama_konsumen', $this->namaKonsumen)
            ->with('stock')
            ->whereNotNull('no_work_order')
            ->latest('tanggal_keluar')
            ->get()
            ->map(fn ($item) => [
                'No Work Order' => $item->no_work_order ?? '-',
                'Nama Konsumen' => $item->nama_konsumen,
                'Jenis Kendaraan' => $item->jenis_kendaraan,
                'No Polisi' => $item->plat_nomor ?? '-',
                'Tanggal Keluar' => $item->tanggal_keluar->format('d/m/Y H:i'),
                'Kode Barang' => $item->stock->kode_barang ?? '-',
                'Nama Barang' => $item->stock->nama_barang ?? '-',
                'Jumlah' => $item->jumlah_keluar,
                'Satuan' => $item->stock->satuan ?? '-',
                'Type Material' => $item->stock->type ?? '-',
                'Status' => $item->status->value,
            ]);
    }

    public function headings(): array
    {
        return [
            'No Work Order',
            'Nama Konsumen',
            'Jenis Kendaraan',
            'No Polisi',
            'Tanggal Keluar',
            'Kode Barang',
            'Nama Barang',
            'Jumlah',
            'Satuan',
            'Type Material',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1F2937']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }

    public function title(): string
    {
        return 'Riwayat '.substr($this->namaKonsumen, 0, 20);
    }
}

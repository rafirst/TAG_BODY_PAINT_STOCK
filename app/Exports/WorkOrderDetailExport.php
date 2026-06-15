<?php

namespace App\Exports;

use App\Models\StockOut;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WorkOrderDetailExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $stockOut;

    public function __construct(StockOut $stockOut)
    {
        $this->stockOut = $stockOut;
    }

    public function collection()
    {
        // Ambil semua items untuk work order ini
        $items = StockOut::where('no_work_order', $this->stockOut->no_work_order)
            ->with('stock')
            ->get();

        // Map ke format Excel dengan detail konsumen
        return $items->map(fn ($item) => [
            'No Work Order' => $item->no_work_order,
            'Nama Konsumen' => $item->nama_konsumen,
            'Jenis Kendaraan' => $item->jenis_kendaraan,
            'No Polisi / Plat Nomor' => $item->plat_nomor ?? '-',
            'Keterangan Kerusakan' => $item->keterangan_kerusakan,
            'Kode Barang' => $item->stock->kode_barang ?? '-',
            'Nama Barang' => $item->stock->nama_barang ?? '-',
            'Satuan' => $item->stock->satuan ?? '-',
            'Jumlah Keluar' => $item->jumlah_keluar,
            'Kategori Pengerjaan' => ucfirst($item->kategori_pengerjaan ?? '-'),
            'Berat Dipakai' => $item->berat_keluar ? number_format($item->berat_keluar, 2) : '0.00',
            'Satuan Berat' => $item->satuan_berat ?? 'kg',
            'Type Material' => $item->stock->type ?? '-',
        ]);
    }

    public function headings(): array
    {
        return [
            'No Work Order',
            'Nama Konsumen',
            'Jenis Kendaraan',
            'No Polisi / Plat Nomor',
            'Keterangan Kerusakan',
            'Kode Barang',
            'Nama Barang',
            'Satuan',
            'Jumlah Keluar',
            'Kategori Pengerjaan',
            'Berat Dipakai',
            'Satuan Berat',
            'Type Material',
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
        return $this->stockOut->no_work_order;
    }
}

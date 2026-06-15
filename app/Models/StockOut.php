<?php

namespace App\Models;

use App\Enums\StockOutStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOut extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_order_id',
        'nama_keperluan',
        'no_work_order',
        'nama_konsumen',
        'jenis_kendaraan',
        'plat_nomor',
        'keterangan_kerusakan',
        'stock_id',
        'jumlah_keluar',
        'berat_keluar',
        'satuan_berat',
        'tanggal_keluar',
        'keterangan',
        'foto',
        'status',
        'kategori_pengerjaan',
    ];

    protected $casts = [
        'tanggal_keluar' => 'datetime',
        'status' => StockOutStatus::class,
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /** Barang yang dikeluarkan */
    public function stock(): BelongsTo
    {
        return $this->belongsTo(Stock::class);
    }

    /** Work Order yang terkait (jika dari WO) */
    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    // ============================================================
    // BOOT: Update stok otomatis
    // ============================================================

    protected static function booted(): void
    {
        // Setelah barang keluar dicatat, kurangi stok dan berat
        static::created(function (StockOut $stockOut) {
            $stock = $stockOut->stock;

            // Hitung berat per unit
            if ($stock->stok_saat_ini > 0) {
                $beratPerUnit = $stock->berat_total / $stock->stok_saat_ini;
                $beratBerkurang = $beratPerUnit * $stockOut->jumlah_keluar;
            } else {
                $beratBerkurang = 0;
            }

            // Kurangi jumlah stok
            $stock->decrement('stok_saat_ini', $stockOut->jumlah_keluar);

            // Kurangi berat total
            if ($beratBerkurang > 0) {
                $stock->decrement('berat_total', $beratBerkurang);
            }
        });

        // Jika entri dihapus, kembalikan stok
        static::deleted(function (StockOut $stockOut) {
            $stock = $stockOut->stock;

            // Kembalikan jumlah stok
            $stock->increment('stok_saat_ini', $stockOut->jumlah_keluar);

            // Jika tidak ada lagi barang masuk, keluar, atau pengembalian untuk stock ini, hapus stock
            if (
                $stock->stockIns()->count() === 0
                && $stock->stockOuts()->count() === 0
                && $stock->workOrders()->count() === 0
                && $stock->returns()->count() === 0
            ) {
                $stock->delete();
            }
        });
    }
}

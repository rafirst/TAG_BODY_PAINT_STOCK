<?php

namespace App\Models;

use App\Enums\StockOutStatus;
use App\Enums\VehicleType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_work_order',
        'nama_konsumen',
        'jenis_kendaraan',
        'plat_nomor',
        'keterangan_kerusakan',
        'keterangan',
        'stock_id',
        'jumlah_keluar',
        'tanggal_keluar',
        'foto',
        'status',
        'kategori_pengerjaan',
    ];

    protected $casts = [
        'tanggal_keluar' => 'datetime',
        'status' => StockOutStatus::class,
        'jenis_kendaraan' => VehicleType::class,
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /** Barang yang digunakan dalam WO ini */
    public function stock(): BelongsTo
    {
        return $this->belongsTo(Stock::class);
    }

    /** Pengembalian yang terkait dengan WO ini */
    public function returns(): HasMany
    {
        return $this->hasMany(StockReturn::class, 'work_order_id');
    }

    /** Detail barang yang dipakai dalam WO ini */
    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'work_order_id');
    }

    // ============================================================
    // BOOT: Update stok otomatis
    // ============================================================

    protected static function booted(): void
    {
        // Setelah barang keluar dicatat, kurangi stok dan berat
        static::created(function (WorkOrder $workOrder) {
            $stock = $workOrder->stock;

            // Hitung berat per unit
            if ($stock->stok_saat_ini > 0) {
                $beratPerUnit = $stock->berat_total / $stock->stok_saat_ini;
                $beratBerkurang = $beratPerUnit * $workOrder->jumlah_keluar;
            } else {
                $beratBerkurang = 0;
            }

            // Kurangi jumlah stok
            $stock->decrement('stok_saat_ini', $workOrder->jumlah_keluar);

            // Kurangi berat total
            if ($beratBerkurang > 0) {
                $stock->decrement('berat_total', $beratBerkurang);
            }
        });

        // Jika entri dihapus, kembalikan stok
        static::deleted(function (WorkOrder $workOrder) {
            $stock = $workOrder->stock;

            // Kembalikan jumlah stok
            $stock->increment('stok_saat_ini', $workOrder->jumlah_keluar);

            // Jika tidak ada lagi barang masuk, keluar, atau pengembalian untuk stock ini, hapus stock
            if (
                $stock->stockIns()->count() === 0
                && $stock->workOrders()->count() === 0
                && $stock->stockOuts()->count() === 0
                && $stock->returns()->count() === 0
            ) {
                $stock->delete();
            }
        });
    }
}

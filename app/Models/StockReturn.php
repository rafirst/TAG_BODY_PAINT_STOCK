<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockReturn extends Model
{
    use HasFactory;

    // Nama tabel eksplisit karena nama modelnya 'StockReturn' bukan 'Return'
    protected $table = 'returns';

    protected $fillable = [
        'stock_out_id',
        'work_order_id',
        'stock_id',
        'nama_kendaraan',
        'sisa_berat',
        'satuan_berat',
        'foto',
        'tanggal_kembali',
    ];

    protected $casts = [
        'sisa_berat' => 'decimal:2',
        'tanggal_kembali' => 'datetime',
    ];

    protected $appends = [
        'formatted_sisa_berat',
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /** Stock Out yang menjadi referensi pengembalian ini (untuk compatibility) */
    public function stockOut(): BelongsTo
    {
        return $this->belongsTo(StockOut::class, 'stock_out_id');
    }

    /** Work Order yang menjadi referensi pengembalian ini */
    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    /** Barang yang dikembalikan */
    public function stock(): BelongsTo
    {
        return $this->belongsTo(Stock::class);
    }

    // ============================================================
    // HELPERS: Konversi satuan berat
    // ============================================================

    /**
     * Konversi sisa_berat dari satuan_berat ke target_unit
     */
    public function convertBeratTo(string $targetUnit): float
    {
        // Base unit conversion ke milligram (mg)
        $toMg = [
            'mg' => 1,
            'g' => 1000,
            'kg' => 1000000,
        ];

        // Convert sisa_berat ke mg terlebih dahulu
        $beratMg = (float) $this->sisa_berat * ($toMg[$this->satuan_berat] ?? 1);

        // Convert dari mg ke target unit
        $hasil = $beratMg / ($toMg[$targetUnit] ?? 1);

        return $hasil;
    }

    // ============================================================
    // BOOT: Update stok dan berat saat pengembalian
    // ============================================================

    protected static function booted(): void
    {
        // Setelah pengembalian dicatat, tambah jumlah dan berat stok
        static::created(function (StockReturn $return) {
            // Force load relasi stock
            if (! $return->relationLoaded('stock')) {
                $return->load('stock');
            }
            $stock = $return->stock;

            if (! $stock) {
                return;
            }

            // Tambah jumlah stok (1 unit diasumsikan dikembalikan)
            $stock->increment('stok_saat_ini', 1);

            // Tambah berat total dengan konversi ke satuan stock
            $beratDalamSatuanStock = $return->convertBeratTo($stock->satuan_berat ?? 'kg');
            $stock->increment('berat_total', $beratDalamSatuanStock);
        });

        // Jika pengembalian dihapus, kurangi jumlah dan berat stok
        static::deleted(function (StockReturn $return) {
            // Force load relasi stock
            if (! $return->relationLoaded('stock')) {
                $return->load('stock');
            }
            $stock = $return->stock;

            // Kurangi jumlah stok
            $stock->decrement('stok_saat_ini', 1);

            // Kurangi berat total dengan konversi ke satuan stock
            $beratDalamSatuanStock = $return->convertBeratTo($stock->satuan_berat ?? 'kg');
            $stock->decrement('berat_total', $beratDalamSatuanStock);

            // Jika tidak ada lagi barang masuk, keluar, atau pengembalian untuk stock ini, hapus stock
            if (
                $stock->stockIns()->count() === 0
                && $stock->stockOuts()->count() === 0
                && $stock->returns()->count() === 0
            ) {
                $stock->delete();
            }
        });
    }

    /**
     * Format sisa_berat untuk display sesuai satuan berat
     * Contoh: 300 g -> "300.00 g" atau 8300 g -> "8.30 kg"
     */
    public function getFormattedSisaBeratAttribute(): string
    {
        $berat = (float) $this->sisa_berat;
        $satuan = $this->satuan_berat ?? 'g';

        // Jika satuan adalah kg atau g, otomatis pilih satuan terbaik
        if (in_array($satuan, ['kg', 'g', 'mg'])) {
            // Jika berat > 1000 dan satuan g, tampilkan dalam kg
            if ($satuan === 'g' && $berat >= 1000) {
                return number_format($berat / 1000, 2).' kg';
            }
            // Jika berat < 1 dan satuan kg, tampilkan dalam g
            if ($satuan === 'kg' && $berat < 1) {
                return number_format($berat * 1000, 2).' g';
            }
            return number_format($berat, 2).' '.$satuan;
        }

        return number_format($berat, 2).' '.$satuan;
    }
}

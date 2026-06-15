<?php

namespace App\Models;

use App\Support\WeightConverter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_invoice',
        'stock_id',
        'jumlah',
        'berat',
        'satuan_berat',
        'foto',
        'tanggal_masuk',
        'keterangan',
    ];

    protected $casts = [
        'berat' => 'decimal:2',
        'tanggal_masuk' => 'datetime',
    ];

    protected $appends = [
        'formatted_berat',
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /** Barang yang masuk ini milik stok mana */
    public function stock(): BelongsTo
    {
        return $this->belongsTo(Stock::class);
    }

    // ============================================================
    // HELPERS: Format berat untuk display
    // ============================================================

    /**
     * Format berat untuk display sesuai satuan berat
     * Contoh: 500 g -> "500.00 g", 1.5 kg -> "1.50 kg", null -> "—"
     */
    public function getFormattedBeratAttribute(): string
    {
        // Jika berat NULL, return dash
        if ($this->berat === null) {
            return '—';
        }

        $berat = (float) $this->berat;
        $satuan = $this->satuan_berat ?? 'kg';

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

    // ============================================================
    // BOOT: Update stok otomatis setelah save/delete
    // ============================================================

    protected static function booted(): void
    {
        // Setelah barang masuk disimpan, tambah stok dengan konversi unit
        static::created(function (StockIn $stockIn) {
            $stock = $stockIn->stock;
            $stock->increment('stok_saat_ini', $stockIn->jumlah);

            // Konversi berat ke satuan Stock jika berbeda (hanya jika berat tidak null)
            if ($stockIn->berat !== null && $stockIn->satuan_berat !== null) {
                $beratTambah = WeightConverter::convert(
                    $stockIn->berat,
                    $stockIn->satuan_berat,
                    $stock->satuan_berat ?? 'kg'
                );
                $stock->increment('berat_total', $beratTambah);
            }
        });

        // Saat barang masuk diupdate, sesuaikan stok dan berat
        static::updating(function (StockIn $stockIn) {
            $originalBerat = $stockIn->getOriginal('berat');
            $originalSatuan = $stockIn->getOriginal('satuan_berat');
            $originalJumlah = $stockIn->getOriginal('jumlah');

            // Jika tidak ada perubahan, skip
            if ($stockIn->berat === $originalBerat && $stockIn->satuan_berat === $originalSatuan && $stockIn->jumlah === $originalJumlah) {
                return;
            }

            $stock = $stockIn->stock;

            // Jika jumlah berubah, sesuaikan stok
            if ($stockIn->jumlah !== $originalJumlah) {
                $selisihJumlah = $stockIn->jumlah - $originalJumlah;
                $stock->increment('stok_saat_ini', $selisihJumlah);
            }

            // Jika berat atau satuan_berat berubah, sesuaikan berat_total
            if ($stockIn->berat !== $originalBerat || $stockIn->satuan_berat !== $originalSatuan) {
                // Kurangi berat lama (hanya jika tidak null)
                if ($originalBerat !== null && $originalSatuan !== null) {
                    $beratLama = WeightConverter::convert(
                        $originalBerat,
                        $originalSatuan,
                        $stock->satuan_berat ?? 'kg'
                    );
                    $stock->decrement('berat_total', $beratLama);
                }

                // Tambah berat baru (hanya jika tidak null)
                if ($stockIn->berat !== null && $stockIn->satuan_berat !== null) {
                    $beratBaru = WeightConverter::convert(
                        $stockIn->berat,
                        $stockIn->satuan_berat,
                        $stock->satuan_berat ?? 'kg'
                    );
                    $stock->increment('berat_total', $beratBaru);
                }
            }
        });

        // Setelah barang masuk dihapus, kurangi stok kembali
        static::deleted(function (StockIn $stockIn) {
            $stock = $stockIn->stock;
            $stock->decrement('stok_saat_ini', $stockIn->jumlah);

            // Konversi berat yang dikurangi (hanya jika tidak null)
            if ($stockIn->berat !== null && $stockIn->satuan_berat !== null) {
                $beratKurang = WeightConverter::convert(
                    $stockIn->berat,
                    $stockIn->satuan_berat,
                    $stock->satuan_berat ?? 'kg'
                );
                $stock->decrement('berat_total', $beratKurang);
            }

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
}

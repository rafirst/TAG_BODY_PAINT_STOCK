<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'stok_saat_ini',
        'berat_total',
        'satuan_berat',
        'satuan',
        'type',
        'foto',
    ];

    protected $casts = [
        'stok_saat_ini' => 'decimal:2',
        'berat_total' => 'decimal:2',
    ];

    protected $appends = [
        'formatted_berat_total',
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /** Semua transaksi barang masuk untuk barang ini */
    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class);
    }

    /** Semua transaksi barang keluar untuk barang ini */
    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class);
    }

    /** Semua work order untuk barang ini */
    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    /** Semua pengembalian barang untuk barang ini */
    public function returns(): HasMany
    {
        return $this->hasMany(StockReturn::class);
    }

    // ============================================================
    // HELPER: Hitung ulang stok dari semua transaksi
    // Rumus: total masuk - total keluar + total kembali
    // ============================================================

    public function hitungUlangStok(): void
    {
        $totalMasuk = $this->stockIns()->sum('jumlah');
        $totalKeluar = $this->stockOuts()->sum('jumlah_keluar');
        $totalKembali = 0; // Pengembalian dalam satuan berat, bukan jumlah

        $totalBeratMasuk = $this->stockIns()->sum('berat');
        $totalBeratKeluar = 0; // Berat keluar tidak dicatat langsung di stock_outs
        $totalBeratKembali = $this->returns()->sum('sisa_berat');

        $this->update([
            'stok_saat_ini' => max(0, $totalMasuk - $totalKeluar),
            'berat_total' => max(0, $totalBeratMasuk + $totalBeratKembali),
        ]);
    }

    /**
     * Format berat total untuk display sesuai satuan berat
     * Contoh: 8300 g -> "8.30 kg" atau 300 g -> "300.00 g"
     */
    public function getFormattedBeratTotalAttribute(): string
    {
        $berat = (float) $this->berat_total;
        $satuan = $this->satuan_berat ?? 'kg';

        // Jika satuan adalah kg atau g, otomatis pilih satuan terbaik
        if (in_array($satuan, ['kg', 'g', 'mg'])) {
            // Asumsikan berat_total disimpan dalam satuan_berat asli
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

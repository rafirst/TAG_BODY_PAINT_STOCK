<?php

// CONTOH INTEGRASI: Bagaimana cara implement di StockOutController yang sudah ada

namespace App\Http\Controllers;

use App\Exports\FilteredStockOutExport;
use App\Http\Requests\StoreStockOutRequest;
use App\Models\Stock;
use App\Models\StockOut;
use App\Traits\HandlesPdfUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class StockOutControllerWithPdfExample extends Controller
{
    use HandlesPdfUpload; // ← Tambahkan trait ini

    public function index()
    {
        $query = StockOut::with('stock')
            ->whereNotNull('no_work_order');

        // Global search across multiple fields
        if (request('search')) {
            $search = '%'.request('search').'%';
            $query->where(function ($q) use ($search) {
                $q->where('nama_konsumen', 'like', $search)
                    ->orWhere('jenis_kendaraan', 'like', $search)
                    ->orWhere('no_work_order', 'like', $search)
                    ->orWhereHas('stock', function ($q) use ($search) {
                        $q->where('kode_barang', 'like', $search)
                            ->orWhere('nama_barang', 'like', $search);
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

        $stockOuts = $query->latest()->paginate(15);

        return view('stocks-outs.index', compact('stockOuts'));
    }

    public function create()
    {
        $stocks = Stock::where('stok_saat_ini', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        return view('stocks-outs.create', compact('stocks'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_keperluan' => 'required|string',
                'stock_id' => 'required|exists:stocks,id',
                'jumlah_keluar' => 'required|integer|min:1',
                'keterangan' => 'nullable|string',
                'dokumen_pendukung' => 'nullable|file|mimes:pdf|max:10240', // ← PDF upload
            ]);

            // Cek kecukupan stok
            $stock = Stock::findOrFail($validated['stock_id']);
            if ($stock->stok_saat_ini < $validated['jumlah_keluar']) {
                return back()
                    ->withInput()
                    ->withErrors(['jumlah_keluar' => "Stok [{$stock->kode_barang}] tidak mencukupi. Tersedia: {$stock->stok_saat_ini} {$stock->satuan}"]);
            }

            // Upload PDF jika ada
            if ($request->hasFile('dokumen_pendukung')) {
                try {
                    $validated['dokumen_pendukung'] = $this->uploadPdf(
                        file: $request->file('dokumen_pendukung'),
                        prefix: 'stock-out'
                    );
                } catch (\Exception $e) {
                    return back()
                        ->withInput()
                        ->withErrors(['dokumen_pendukung' => $e->getMessage()]);
                }
            }

            // Simpan StockOut (stok otomatis berkurang via Model Boot)
            StockOut::create($validated);

            return redirect()->route('stock-outs.index')
                ->with('success', 'Stock Out berhasil dicatat!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(StockOut $stockOut)
    {
        $stockOut->load('stock');

        return view('stocks-outs.show', compact('stockOut'));
    }

    public function edit(StockOut $stockOut)
    {
        $stocks = Stock::orderBy('nama_barang')->get();

        return view('stocks-outs.edit', compact('stockOut', 'stocks'));
    }

    public function update(Request $request, StockOut $stockOut)
    {
        try {
            $validated = $request->validate([
                'no_work_order' => 'required|string',
                'nama_konsumen' => 'required|string',
                'jenis_kendaraan' => 'required|string',
                'plat_nomor' => 'nullable|string',
                'keterangan_kerusakan' => 'required|string',
                'keterangan' => 'nullable|string',
                'stock_id' => 'required|exists:stocks,id',
                'jumlah_keluar' => 'required|integer|min:1',
                'berat_keluar' => 'nullable|numeric|min:0',
                'satuan_berat' => 'nullable|string',
                'kategori_pengerjaan' => 'nullable|string',
                'foto' => 'nullable|image|max:5120',
                'dokumen_pendukung' => 'nullable|file|mimes:pdf|max:10240', // ← PDF upload
            ]);

            // Handle foto upload (gambar)
            if ($request->hasFile('foto')) {
                if ($stockOut->foto && Storage::disk('public')->exists($stockOut->foto)) {
                    Storage::disk('public')->delete($stockOut->foto);
                }
                $validated['foto'] = $request->file('foto')->store('stock-out-photos', 'public');
            }

            // Handle PDF upload dengan cleanup file lama
            if ($request->hasFile('dokumen_pendukung')) {
                try {
                    $validated['dokumen_pendukung'] = $this->uploadPdf(
                        file: $request->file('dokumen_pendukung'),
                        prefix: 'stock-out',
                        oldFilePath: $stockOut->dokumen_pendukung // ← Hapus file lama
                    );
                } catch (\Exception $e) {
                    return back()
                        ->withInput()
                        ->withErrors(['dokumen_pendukung' => $e->getMessage()]);
                }
            }

            // Load stock relationship
            $stockOut->load('stock');

            if (! $stockOut->stock) {
                return back()->withErrors(['error' => 'Barang tidak ditemukan']);
            }

            $oldStock = $stockOut->stock;
            $oldJumlah = $stockOut->jumlah_keluar;

            // Hitung berat per unit
            if ($oldStock->stok_saat_ini > 0) {
                $beratPerUnit = $oldStock->berat_total / $oldStock->stok_saat_ini;
                $beratLama = $beratPerUnit * $oldJumlah;
            } else {
                $beratLama = 0;
            }

            // Kembalikan stok dan berat lama
            $oldStock->increment('stok_saat_ini', $oldJumlah);
            if ($beratLama > 0) {
                $oldStock->increment('berat_total', $beratLama);
            }

            // Cek stok dengan nilai baru
            $newStock = Stock::findOrFail($validated['stock_id']);
            if ($newStock->stok_saat_ini < $validated['jumlah_keluar']) {
                // Batalkan pengembalian stok lama
                $oldStock->decrement('stok_saat_ini', $oldJumlah);
                if ($beratLama > 0) {
                    $oldStock->decrement('berat_total', $beratLama);
                }

                return back()
                    ->withInput()
                    ->withErrors(['jumlah_keluar' => "Stok tidak mencukupi. Tersedia: {$newStock->stok_saat_ini} {$newStock->satuan}"]);
            }

            $stockOut->update($validated);

            // Kurangi stok dan berat dengan yang baru
            if ($newStock->stok_saat_ini > 0) {
                $beratPerUnitBaru = $newStock->berat_total / $newStock->stok_saat_ini;
                $beratBaru = $beratPerUnitBaru * $validated['jumlah_keluar'];
            } else {
                $beratBaru = 0;
            }

            $newStock->decrement('stok_saat_ini', $validated['jumlah_keluar']);
            if ($beratBaru > 0) {
                $newStock->decrement('berat_total', $beratBaru);
            }

            return redirect()->route('stock-outs.index')
                ->with('success', 'Stock Out berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(StockOut $stockOut)
    {
        // Hapus PDF jika ada
        $this->deletePdf($stockOut->dokumen_pendukung);

        // Stok otomatis kembali via Model Boot
        $stockOut->delete();

        return redirect()->route('stock-outs.index')
            ->with('success', 'Stock Out berhasil dihapus.');
    }

    public function updateStatus(StockOut $stockOut)
    {
        $status = request('status');

        $stockOut->update(['status' => $status]);

        return back()->with('success', 'Status berhasil diperbarui!');
    }

    public function downloadDocument(StockOut $stockOut)
    {
        if (! $stockOut->dokumen_pendukung) {
            return back()->withErrors(['error' => 'Dokumen tidak ditemukan']);
        }

        $secureUrl = $this->getPdfSecureUrl($stockOut->dokumen_pendukung);
        return redirect($secureUrl);
    }

    public function export()
    {
        $namaFile = 'barang-keluar-'.now()->format('d-m-Y-H-i-s').'.xlsx';

        return Excel::download(new FilteredStockOutExport, $namaFile);
    }
}

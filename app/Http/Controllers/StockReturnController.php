<?php

namespace App\Http\Controllers;

use App\Exports\FilteredReturnExport;
use App\Http\Requests\StoreStockReturnRequest;
use App\Http\Requests\UpdateStockReturnRequest;
use App\Models\StockOut;
use App\Models\StockReturn;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class StockReturnController extends Controller
{
    /**
     * Konversi berat ke kg berdasarkan satuan
     */
    private function convertToKg(float $weight, string $unit): float
    {
        $conversion = [
            'kg' => 1,
            'g' => 0.001,
            'mg' => 0.000001,
        ];

        return $weight * ($conversion[$unit] ?? 1);
    }

    public function index()
    {
        $query = StockReturn::with(['stockOut', 'stock']);

        // Search by no work order or nama kendaraan
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('stockOut', function ($subQ) use ($search) {
                    $subQ->where('no_work_order', 'like', "%{$search}%");
                })->orWhere('nama_kendaraan', 'like', "%{$search}%");
            });
        }

        // Filter by tanggal dari
        if (request('tanggal_dari')) {
            $query->whereDate('tanggal_kembali', '>=', request('tanggal_dari'));
        }

        // Filter by tanggal sampai
        if (request('tanggal_sampai')) {
            $query->whereDate('tanggal_kembali', '<=', request('tanggal_sampai'));
        }

        $returns = $query->latest()->paginate(15);

        return view('returns.index', compact('returns'));
    }

    public function create()
    {
        // Exclude work orders that already have a return
        $stockOuts = StockOut::with('stock')
            ->where('status', 'selesai')
            ->whereNotIn('id', function ($query) {
                $query->select('stock_out_id')->from('returns');
            })
            ->orderBy('no_work_order')
            ->get();

        return view('returns.create', compact('stockOuts'));
    }

    public function store(StoreStockReturnRequest $request)
    {
        $validated = $request->validated();

        // Ambil stock_id dan info kendaraan dari WO yang dipilih
        $stockOut = StockOut::findOrFail($validated['stock_out_id']);
        $validated['stock_id'] = $stockOut->stock_id;

        // Auto-fill nama_kendaraan dari jenis + plat nomor WO
        $validated['nama_kendaraan'] = $stockOut->jenis_kendaraan.' ('.$stockOut->plat_nomor.')';

        // Hubungkan ke work_order dari stock_out
        $validated['work_order_id'] = $stockOut->work_order_id;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('returns', 'public');
        }

        // Simpan (berat stok otomatis bertambah via Model Boot)
        StockReturn::create($validated);

        return redirect()->route('returns.index')
            ->with('success', 'Pengembalian barang berhasil dicatat!');
    }

    public function show(StockReturn $return)
    {
        $return->load(['stockOut.stock', 'stock']);

        return view('returns.show', compact('return'));
    }

    public function edit(StockReturn $return)
    {
        $return->load(['stockOut.stock', 'stock']);
        $stockOuts = StockOut::with('stock')
            ->where('status', 'selesai')
            ->orderBy('no_work_order')
            ->get();

        return view('returns.edit', compact('return', 'stockOuts'));
    }

    public function update(UpdateStockReturnRequest $request, StockReturn $return)
    {
        $validated = $request->validated();

        // Kembalikan jumlah dan berat lama ke stok (dengan konversi satuan)
        $return->stock->decrement('stok_saat_ini', 1);
        $beratLamaKg = $this->convertToKg($return->sisa_berat, $return->satuan_berat);
        $return->stock->decrement('berat_total', $beratLamaKg);

        // Ambil stock_id dan work_order_id dari StockOut yang dipilih
        $stockOut = StockOut::findOrFail($validated['stock_out_id']);
        $validated['stock_id'] = $stockOut->stock_id;
        $validated['work_order_id'] = $stockOut->work_order_id;

        if ($request->hasFile('foto')) {
            if ($return->foto) {
                Storage::disk('public')->delete($return->foto);
            }
            $validated['foto'] = $request->file('foto')->store('returns', 'public');
        }

        $return->update($validated);

        // Tambah jumlah dan berat baru ke stok (dengan konversi satuan)
        $return->fresh()->stock->increment('stok_saat_ini', 1);
        $beratBaruKg = $this->convertToKg($validated['sisa_berat'], $validated['satuan_berat']);
        $return->fresh()->stock->increment('berat_total', $beratBaruKg);

        return redirect()->route('returns.index')
            ->with('success', 'Data pengembalian berhasil diperbarui!');
    }

    public function destroy(StockReturn $return)
    {
        if ($return->foto) {
            Storage::disk('public')->delete($return->foto);
        }

        // Berat stok otomatis berkurang via Model Boot
        $return->delete();

        return redirect()->route('returns.index')
            ->with('success', 'Data pengembalian berhasil dihapus.');
    }

    public function export()
    {
        $namaFile = 'pengembalian-barang-'.now()->format('d-m-Y-H-i-s').'.xlsx';

        return Excel::download(new FilteredReturnExport, $namaFile);
    }
}

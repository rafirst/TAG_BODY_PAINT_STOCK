<?php

namespace App\Http\Controllers;

use App\Exports\FilteredStockInExport;
use App\Http\Requests\StoreStockInRequest;
use App\Http\Requests\UpdateStockInRequest;
use App\Models\Stock;
use App\Models\StockIn;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class StockInController extends Controller
{
    public function index()
    {
        $query = StockIn::with('stock');

        // Unified search across no_invoice, kode_barang, and nama_barang
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('no_invoice', 'like', '%'.$search.'%')
                    ->orWhereHas('stock', function ($q) use ($search) {
                        $q->where('kode_barang', 'like', '%'.$search.'%')
                            ->orWhere('nama_barang', 'like', '%'.$search.'%');
                    });
            });
        }

        // Filter by tanggal dari
        if (request('tanggal_dari')) {
            $query->whereDate('tanggal_masuk', '>=', request('tanggal_dari'));
        }

        // Filter by tanggal sampai
        if (request('tanggal_sampai')) {
            $query->whereDate('tanggal_masuk', '<=', request('tanggal_sampai'));
        }

        $stockIns = $query->latest()->paginate(15);

        return view('stocks-ins.index', compact('stockIns'));
    }

    public function create()
    {
        $stocks = Stock::orderBy('nama_barang')->get();

        return view('stocks-ins.create', compact('stocks'));
    }

    public function store(StoreStockInRequest $request)
    {
        $validated = $request->validated();

        // Jika barang baru, buat stock terlebih dahulu
        if ($request->input('is_new_stock') === '1') {
            $stock = Stock::create([
                'kode_barang' => $validated['kode_barang'],
                'nama_barang' => $validated['nama_barang'],
                'satuan' => $validated['satuan'],
                'type' => $validated['type'],
                'satuan_berat' => $validated['satuan_berat'] ?? null,
                'stok_saat_ini' => 0,
                'berat_total' => 0,
            ]);
            $validated['stock_id'] = $stock->id;

            // Hapus field yang tidak perlu di stock_ins
            unset($validated['kode_barang'], $validated['nama_barang'], $validated['satuan'], $validated['type']);
        } else {
            // Jangan ubah satuan_berat jika sudah ada (untuk konsistensi berat_total)
            // WeightConverter akan otomatis convert berat yang masuk ke satuan yang ada di Stock
            $stock = Stock::find($validated['stock_id']);
        }

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('stock-in', 'public');
        }

        // Simpan ke database (stok otomatis bertambah via Model Boot)
        StockIn::create($validated);

        return redirect()->route('stock-ins.index')
            ->with('success', 'Barang masuk berhasil dicatat!');
    }

    public function show(StockIn $stockIn)
    {
        $stockIn->load('stock');

        return redirect()->route('stocks.show', $stockIn->stock);
    }

    public function edit(StockIn $stockIn)
    {
        $stocks = Stock::orderBy('nama_barang')->get();

        return view('stocks-ins.edit', compact('stockIn', 'stocks'));
    }

    public function update(UpdateStockInRequest $request, StockIn $stockIn)
    {
        $validated = $request->validated();

        // Kembalikan stok lama sebelum update
        $stockIn->stock->decrement('stok_saat_ini', $stockIn->jumlah);
        if ($stockIn->berat !== null) {
            $stockIn->stock->decrement('berat_total', $stockIn->berat);
        }

        // Upload foto baru jika ada
        if ($request->hasFile('foto')) {
            if ($stockIn->foto) {
                Storage::disk('public')->delete($stockIn->foto);
            }
            $validated['foto'] = $request->file('foto')->store('stock-in', 'public');
        }

        $stockIn->update($validated);

        // Tambah stok dengan nilai baru
        $stockIn->fresh()->stock->increment('stok_saat_ini', $validated['jumlah']);
        if ($validated['berat'] !== null) {
            $stockIn->fresh()->stock->increment('berat_total', $validated['berat']);
        }

        // Satuan berat tetap konsisten (tidak diubah setelah pertama kali didefinisikan)
        // WeightConverter otomatis convert berat yang masuk ke satuan existing

        return redirect()->route('stock-ins.index')
            ->with('success', 'Data barang masuk berhasil diperbarui!');
    }

    public function destroy(StockIn $stockIn)
    {
        if ($stockIn->foto) {
            Storage::disk('public')->delete($stockIn->foto);
        }

        // Stok otomatis berkurang via Model Boot
        $stockIn->delete();

        return redirect()->route('stock-ins.index')
            ->with('success', 'Data barang masuk berhasil dihapus.');
    }

    public function export()
    {
        $namaFile = 'barang-masuk-'.now()->format('d-m-Y-H-i-s').'.xlsx';

        return Excel::download(new FilteredStockInExport, $namaFile);
    }
}

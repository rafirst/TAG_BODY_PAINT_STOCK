<?php

namespace App\Http\Controllers;

use App\Exports\FilteredStockExport;
use App\Http\Requests\StoreStockRequest;
use App\Http\Requests\UpdateStockRequest;
use App\Models\Stock;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class StockController extends Controller
{
    public function index()
    {
        $query = Stock::withCount(['stockIns', 'stockOuts', 'returns']);

        // Search by kode barang or nama barang
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        // Filter by status stok
        if (request('status_stok')) {
            if (request('status_stok') === 'aman') {
                $query->where('stok_saat_ini', '>', 5);
            } elseif (request('status_stok') === 'kritis') {
                $query->whereBetween('stok_saat_ini', [1, 5]);
            } elseif (request('status_stok') === 'habis') {
                $query->where('stok_saat_ini', '<=', 0);
            }
        }

        $stocks = $query->orderBy('nama_barang')->limit(10)->get();

        return view('stocks.index', compact('stocks'));
    }

    public function master()
    {
        $query = Stock::query();

        // Filter by search (kode barang atau nama barang)
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', '%'.$search.'%')
                    ->orWhere('nama_barang', 'like', '%'.$search.'%');
            });
        }

        // Filter by status stok
        if (request('status_stok')) {
            if (request('status_stok') === 'aman') {
                $query->where('stok_saat_ini', '>', 5);
            } elseif (request('status_stok') === 'kritis') {
                $query->whereBetween('stok_saat_ini', [1, 5]);
            } elseif (request('status_stok') === 'habis') {
                $query->where('stok_saat_ini', '<=', 0);
            }
        }

        $stocks = $query->orderBy('nama_barang')->paginate(15);

        return view('stocks.master', compact('stocks'));
    }

    public function create()
    {
        return view('stocks.create');
    }

    public function store(StoreStockRequest $request)
    {
        $validated = $request->validated();

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('stocks', 'public');
        }

        Stock::create($validated);

        return redirect()->route('stocks.index')
            ->with('success', 'Barang baru berhasil ditambahkan!');
    }

    public function show(Stock $stock)
    {
        $stock->load([
            'stockIns' => fn ($q) => $q->latest()->take(10),
            'stockOuts' => fn ($q) => $q->latest()->take(10),
            'returns' => fn ($q) => $q->latest()->take(10),
        ]);

        return view('stocks.show', compact('stock'));
    }

    public function edit(Stock $stock)
    {
        return view('stocks.edit', compact('stock'));
    }

    public function update(UpdateStockRequest $request, Stock $stock)
    {
        $validated = $request->validated();

        // Upload foto baru jika ada
        if ($request->hasFile('foto')) {
            if ($stock->foto) {
                Storage::disk('public')->delete($stock->foto);
            }
            $validated['foto'] = $request->file('foto')->store('stocks', 'public');
        }

        $stock->update($validated);

        return redirect()->route('stocks.index')
            ->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy(Stock $stock)
    {
        if ($stock->stockIns()->exists() || $stock->stockOuts()->exists()) {
            return back()->withErrors(['error' => 'Barang tidak dapat dihapus karena sudah memiliki transaksi.']);
        }

        // Hapus foto jika ada
        if ($stock->foto) {
            Storage::disk('public')->delete($stock->foto);
        }

        $stock->delete();

        return redirect()->route('stocks.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    public function export()
    {
        $namaFile = 'master-stock-'.now()->format('d-m-Y-H-i-s').'.xlsx';

        return Excel::download(new FilteredStockExport, $namaFile);
    }
}

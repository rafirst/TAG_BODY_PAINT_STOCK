<?php

namespace App\Http\Controllers;

use App\Enums\VehicleType;
use App\Exports\FilteredWorkOrderExport;
use App\Exports\WorkOrderDetailExport;
use App\Http\Requests\StoreStockOutRequest;
use App\Http\Requests\UpdateStockOutRequest;
use App\Models\Stock;
use App\Models\StockOut;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class WorkOrderController extends Controller
{
    public function index()
    {
        $query = \App\Models\WorkOrder::with('stock');

        // Filter by status
        if (request('status')) {
            $query->where('status', request('status'));
        }

        // Filter by nama konsumen
        if (request('nama_konsumen')) {
            $query->where('nama_konsumen', 'like', '%'.request('nama_konsumen').'%');
        }

        // Filter by tanggal dari
        if (request('tanggal_dari')) {
            $query->whereDate('tanggal_keluar', '>=', request('tanggal_dari'));
        }

        // Filter by tanggal sampai
        if (request('tanggal_sampai')) {
            $query->whereDate('tanggal_keluar', '<=', request('tanggal_sampai'));
        }

        // Get all records
        $allRecords = $query->latest('tanggal_keluar')->get();

        // Map to display format dengan load relasi stock_outs
        $grouped = $allRecords->map(function ($workOrder) {
            // Load semua stock_outs untuk WO ini
            $stockOuts = StockOut::where('work_order_id', $workOrder->id)->with('stock')->get();

            return [
                'id' => $workOrder->id,
                'no_work_order' => $workOrder->no_work_order,
                'nama_konsumen' => $workOrder->nama_konsumen,
                'jenis_kendaraan' => $workOrder->jenis_kendaraan,
                'plat_nomor' => $workOrder->plat_nomor,
                'status' => $workOrder->status,
                'tanggal_keluar' => $workOrder->tanggal_keluar,
                'first_item' => $stockOuts->first() ?? $workOrder,
                'total_items' => $stockOuts->count(),
                'items' => $stockOuts,
            ];
        })->values();

        // Paginate manually
        $page = request('page', 1);
        $perPage = 15;
        $total = $grouped->count();
        $items = $grouped->forPage($page, $perPage)->values();

        $workOrders = new Paginator(
            $items,
            $perPage,
            $page,
            [
                'path' => route('work-orders.index'),
                'query' => request()->query(),
            ]
        );

        return view('work-orders.index', compact('workOrders', 'total'));
    }

    public function create()
    {
        $stocks = Stock::where('stok_saat_ini', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        $vehicleTypes = VehicleType::cases();

        return view('work-orders.create', compact('stocks', 'vehicleTypes'));
    }

    public function store(StoreStockOutRequest $request)
    {
        $validated = $request->validated();
        $items = $validated['items'];

        // Cek kecukupan stok untuk semua item
        foreach ($items as $item) {
            $stock = Stock::findOrFail($item['stock_id']);
            if ($stock->stok_saat_ini < $item['jumlah_keluar']) {
                return back()
                    ->withInput()
                    ->withErrors(['jumlah_keluar' => "Stok [{$stock->kode_barang}] tidak mencukupi. Tersedia: {$stock->stok_saat_ini} {$stock->satuan}"]);
            }
        }

        // Handle foto upload
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('work-orders', 'public');
        }

        // 1. Buat master WorkOrder (menggunakan first item sebagai reference)
        $firstItem = $items[0];
        $workOrder = \App\Models\WorkOrder::create([
            'no_work_order' => $validated['no_work_order'],
            'nama_konsumen' => $validated['nama_konsumen'],
            'jenis_kendaraan' => $validated['jenis_kendaraan'],
            'plat_nomor' => $validated['plat_nomor'] ?? null,
            'keterangan_kerusakan' => $validated['keterangan_kerusakan'],
            'stock_id' => $firstItem['stock_id'],
            'jumlah_keluar' => $firstItem['jumlah_keluar'],
            'status' => 'on_progress',
            'foto' => $fotoPath,
            'kategori_pengerjaan' => $firstItem['kategori_pengerjaan'] ?? null,
        ]);

        // 2. Buat StockOut untuk setiap item dengan referensi ke WorkOrder
        foreach ($items as $item) {
            StockOut::create([
                'work_order_id' => $workOrder->id,
                'no_work_order' => $validated['no_work_order'],
                'nama_konsumen' => $validated['nama_konsumen'],
                'jenis_kendaraan' => $validated['jenis_kendaraan'],
                'plat_nomor' => $validated['plat_nomor'] ?? null,
                'keterangan_kerusakan' => $validated['keterangan_kerusakan'],
                'stock_id' => $item['stock_id'],
                'jumlah_keluar' => $item['jumlah_keluar'],
                'berat_keluar' => $item['berat_keluar'] ?? null,
                'satuan_berat' => $item['satuan_berat'] ?? null,
                'foto' => $fotoPath,
                'status' => 'on_progress',
                'kategori_pengerjaan' => $item['kategori_pengerjaan'] ?? null,
            ]);
        }

        return redirect()->route('work-orders.index')
            ->with('success', 'Work Order dengan '.count($items).' barang berhasil dicatat!');
    }

    public function show(\App\Models\WorkOrder $workOrder)
    {
        // Get first stock out untuk info (konsumen, kendaraan, etc)
        $stockOut = StockOut::where('work_order_id', $workOrder->id)
            ->with('stock')
            ->first();

        // Get all items for this work order
        $allItems = StockOut::where('work_order_id', $workOrder->id)
            ->with('stock')
            ->get();

        return view('work-orders.show', compact('stockOut', 'allItems'));
    }

    public function edit(\App\Models\WorkOrder $workOrder)
    {
        // Get first stock out untuk info master
        $stockOut = StockOut::where('work_order_id', $workOrder->id)
            ->with('stock')
            ->first();

        // Get all items untuk ditampilkan dalam tabel
        $allItems = StockOut::where('work_order_id', $workOrder->id)
            ->with('stock')
            ->get();

        $stocks = Stock::orderBy('nama_barang')->get();
        $vehicleTypes = VehicleType::cases();

        return view('work-orders.edit', compact('workOrder', 'stockOut', 'allItems', 'stocks', 'vehicleTypes'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\WorkOrder $workOrder)
    {
        $validated = $request->validate([
            'no_work_order' => 'required|string|max:50',
            'nama_konsumen' => 'required|string|max:255',
            'jenis_kendaraan' => 'required|string|max:100',
            'plat_nomor' => 'nullable|string|max:20',
            'keterangan_kerusakan' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:stock_outs,id',
            'items.*.stock_id' => 'required|exists:stocks,id',
            'items.*.jumlah_keluar' => 'required|integer|min:1',
            'items.*.berat_keluar' => 'nullable|numeric|min:0',
            'items.*.satuan_berat' => 'nullable|string',
            'items.*.kategori_pengerjaan' => 'nullable|string',
        ]);

        // Update WorkOrder master
        $workOrder->update([
            'no_work_order' => $validated['no_work_order'],
            'nama_konsumen' => $validated['nama_konsumen'],
            'jenis_kendaraan' => $validated['jenis_kendaraan'],
            'plat_nomor' => $validated['plat_nomor'] ?? null,
            'keterangan_kerusakan' => $validated['keterangan_kerusakan'],
        ]);

        // Update setiap item
        foreach ($validated['items'] as $itemData) {
            $item = StockOut::findOrFail($itemData['id']);
            
            // Pastikan item ini milik work order ini
            if ($item->work_order_id !== $workOrder->id) {
                abort(404);
            }

            $oldStock = $item->stock;
            $oldJumlah = $item->jumlah_keluar;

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
            $newStock = Stock::findOrFail($itemData['stock_id']);
            if ($newStock->stok_saat_ini < $itemData['jumlah_keluar']) {
                // Batalkan pengembalian stok lama
                $oldStock->decrement('stok_saat_ini', $oldJumlah);
                if ($beratLama > 0) {
                    $oldStock->decrement('berat_total', $beratLama);
                }

                return back()
                    ->withInput()
                    ->withErrors(['jumlah_keluar' => "Stok tidak mencukupi. Tersedia: {$newStock->stok_saat_ini} {$newStock->satuan}"]);
            }

            // Update item
            $item->update([
                'stock_id' => $itemData['stock_id'],
                'jumlah_keluar' => $itemData['jumlah_keluar'],
                'berat_keluar' => $itemData['berat_keluar'] ?? null,
                'satuan_berat' => $itemData['satuan_berat'] ?? null,
                'kategori_pengerjaan' => $itemData['kategori_pengerjaan'] ?? null,
            ]);

            // Kurangi stok dengan yang baru
            if ($newStock->stok_saat_ini > 0) {
                $beratPerUnitBaru = $newStock->berat_total / $newStock->stok_saat_ini;
                $beratBaru = $beratPerUnitBaru * $itemData['jumlah_keluar'];
            } else {
                $beratBaru = 0;
            }

            $newStock->decrement('stok_saat_ini', $itemData['jumlah_keluar']);
            if ($beratBaru > 0) {
                $newStock->decrement('berat_total', $beratBaru);
            }
        }

        // Update semua StockOut dengan info master yang baru
        StockOut::where('work_order_id', $workOrder->id)->update([
            'no_work_order' => $validated['no_work_order'],
            'nama_konsumen' => $validated['nama_konsumen'],
            'jenis_kendaraan' => $validated['jenis_kendaraan'],
            'plat_nomor' => $validated['plat_nomor'] ?? null,
            'keterangan_kerusakan' => $validated['keterangan_kerusakan'],
        ]);

        return redirect()->route('work-orders.show', $workOrder)
            ->with('success', 'Work Order berhasil diperbarui!');
    }

    public function destroy(\App\Models\WorkOrder $workOrder)
    {
        // Hapus semua StockOut untuk WorkOrder ini
        $stockOuts = StockOut::where('work_order_id', $workOrder->id)->get();
        
        foreach ($stockOuts as $stockOut) {
            // Hapus foto jika ada
            if ($stockOut->foto && Storage::disk('public')->exists($stockOut->foto)) {
                Storage::disk('public')->delete($stockOut->foto);
            }
            // Stok otomatis kembali via Model Boot
            $stockOut->delete();
        }

        // Hapus WorkOrder master
        $workOrder->delete();

        return redirect()->route('work-orders.index')
            ->with('success', 'Work Order berhasil dihapus.');
    }

    public function updateStatus(\App\Models\WorkOrder $workOrder)
    {
        $status = request('status');

        // Update WorkOrder status
        $workOrder->update(['status' => $status]);
        
        // Update semua StockOut untuk WorkOrder ini
        StockOut::where('work_order_id', $workOrder->id)->update(['status' => $status]);

        return back()->with('success', "Status Work Order berhasil diperbarui menjadi {$status}!");
    }

    public function editItem(\App\Models\WorkOrder $workOrder, StockOut $item)
    {
        // Pastikan item ini milik work order ini
        if ($item->work_order_id !== $workOrder->id) {
            abort(404);
        }

        // Redirect ke halaman edit utama
        return redirect()->route('work-orders.edit', $workOrder);
    }

    public function updateItem(\App\Models\WorkOrder $workOrder, StockOut $item)
    {
        // Method ini tidak lagi digunakan
        abort(404);
    }

    public function export()
    {
        $namaFile = 'work-order-'.now()->format('d-m-Y-H-i-s').'.xlsx';

        return Excel::download(new FilteredWorkOrderExport, $namaFile);
    }

    public function exportCustomerHistory(StockOut $workOrder)
    {
        $namaFile = $workOrder->no_work_order.'-'.now()->format('d-m-Y-H-i-s').'.xlsx';

        return Excel::download(new WorkOrderDetailExport($workOrder), $namaFile);
    }
}

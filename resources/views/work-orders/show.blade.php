@extends('layouts.app')

@section('title', $stockOut->no_work_order . ' — Detail Work Order')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">{{ $stockOut->no_work_order }}</h1>
        <p class="page-title-sub">Konsumen: <span class="text-red fw-bold">{{ $stockOut->nama_konsumen }}</span></p>
    </div>
    <div class="page-actions">
        <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('work-orders.edit', $stockOut->work_order_id) }}" class="btn btn-secondary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('work-orders.export-history', $stockOut) }}" class="btn btn-secondary">
            <i class="bi bi-download"></i> Export
        </a>
        
        <form action="{{ route('work-orders.destroy', $stockOut->work_order_id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus Work Order ini? Stok akan dikembalikan.')">
            @csrf @method('DELETE')
            <button class="btn btn-danger">
                <i class="bi bi-trash3"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="stripe-accent"></div>

{{-- Info Panel --}}
<div class="panel" style="margin-bottom: 2rem;">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-info-circle" style="color:var(--red);margin-right:.5rem"></i>Detail Work Order</span>
    </div>
    <div class="panel-body">
        <div class="form-grid cols-3">
            <div class="form-group">
                <label class="form-label">No Work Order</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    <span class="badge badge-red">{{ $stockOut->no_work_order }}</span>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Konsumen</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stockOut->nama_konsumen }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kendaraan</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stockOut->jenis_kendaraan }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">No Polisi / Plat Nomor</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stockOut->plat_nomor ?? '-' }}
                </div>
            </div>
            <div class="form-group form-full">
                <label class="form-label">Keterangan Kerusakan</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default; min-height: 100px; padding: 1rem; white-space: pre-wrap; overflow-y: auto;">
                    {{ $stockOut->keterangan_kerusakan }}
                </div>
            </div>
            <div class="form-group form-full">
                <label class="form-label">Barang Yang Dipakai <span class="badge badge-silver" style="margin-left: 0.5rem;">{{ $allItems->count() }} item{{ $allItems->count() > 1 ? 's' : '' }}</span></label>
                
                {{-- Search & Filter Section --}}
                <div style="margin-bottom: 1rem; display: flex; gap: 0.75rem;">
                    <input type="text" id="searchBarang" placeholder="🔍 Cari nama barang..." 
                        style="flex: 1; padding: 0.75rem; background: var(--black-3); border: 1px solid var(--border); border-radius: 6px; color: var(--white); font-size: 14px;">
                    <select id="filterKategori" 
                        style="padding: 0.75rem; background: var(--black-3); border: 1px solid var(--border); border-radius: 6px; color: var(--white); font-size: 14px; min-width: 180px; cursor: pointer;">
                        <option value="">-- Semua Kategori --</option>
                        <option value="ketok">Ketok</option>
                        <option value="dempul">Dempul</option>
                        <option value="cat">Cat</option>
                        <option value="poles">Poles</option>
                        <option value="b/p">B/P (Body Parts)</option>
                        <option value="finishing">Finishing</option>
                    </select>
                    <button id="resetFilter" class="btn btn-secondary" style="padding: 0.75rem 1rem;">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </button>
                </div>
                
                <div style="background: var(--black-3); border-radius: 8px;">
                    <table id="tabelBarang" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--border-2);">
                                <th style="padding: 0.75rem; text-align: left; color: var(--silver-2); font-size: 12px; font-weight: 600;">#</th>
                                <th style="padding: 0.75rem; text-align: left; color: var(--silver-2); font-size: 12px; font-weight: 600;">Kode Barang</th>
                                <th style="padding: 0.75rem; text-align: left; color: var(--silver-2); font-size: 12px; font-weight: 600;">Nama Barang</th>
                                <th style="padding: 0.75rem; text-align: left; color: var(--silver-2); font-size: 12px; font-weight: 600;">Satuan</th>
                                <th style="padding: 0.75rem; text-align: left; color: var(--silver-2); font-size: 12px; font-weight: 600;">Jumlah Keluar</th>
                                <th style="padding: 0.75rem; text-align: left; color: var(--silver-2); font-size: 12px; font-weight: 600;">Kategori Pengerjaan</th>
                                <th style="padding: 0.75rem; text-align: left; color: var(--silver-2); font-size: 12px; font-weight: 600;">Berat Dipakai</th>
                                <th style="padding: 0.75rem; text-align: left; color: var(--silver-2); font-size: 12px; font-weight: 600;">Type Material</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allItems as $idx => $item)
                            <tr class="item-row" data-nama="{{ strtolower($item->stock->nama_barang ?? '') }}" data-kategori="{{ $item->kategori_pengerjaan ?? '' }}" style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 0.75rem; color: var(--silver-3); font-size: 12px;">{{ $idx + 1 }}</td>
                                <td style="padding: 0.75rem;">
                                    <span class="badge badge-silver">{{ $item->stock->kode_barang ?? '-' }}</span>
                                </td>
                                <td style="padding: 0.75rem; color: var(--white); font-weight: 500;">{{ $item->stock->nama_barang ?? '-' }}</td>
                                <td style="padding: 0.75rem; color: var(--silver-2); font-size: 12px;">{{ $item->stock->satuan ?? '-' }}</td>
                                <td style="padding: 0.75rem;">
                                    <span class="font-display fw-bold" style="font-size:15px;color:var(--red)">{{ number_format($item->jumlah_keluar, 0) }}</span>
                                </td>
                                <td style="padding: 0.75rem;">
                                    <span class="badge" style="background-color: {{ $item->kategori_pengerjaan ? 'var(--blue)' : 'var(--silver-3)' }}; text-transform: capitalize;">
                                        {{ ucfirst($item->kategori_pengerjaan ?? '-') }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem;">
                                    <span class="font-display fw-bold" style="font-size:14px;color:#3498db">
                                        {{ number_format($item->berat_keluar ?? 0, 2) }} {{ $item->satuan_berat ?? 'kg' }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem; color: var(--silver-2); font-size: 12px;">{{ $item->stock->type ?? '-' }}</td>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Keluar</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stockOut->tanggal_keluar->format('d M Y H:i') }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <form action="{{ route('work-orders.update-status', $stockOut->work_order_id) }}" method="POST" style="display:inline">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()" style="padding:8px 12px;border-radius:4px;border:1px solid var(--border-2);background:var(--black-3);color:var(--white);font-size:14px;cursor:pointer;width:100%">
                        <option value="on_progress" @selected($stockOut->status === 'on_progress')>On Progress</option>
                        <option value="selesai" @selected($stockOut->status === 'selesai')>Selesai</option>
                        <option value="batal" @selected($stockOut->status === 'batal')>Batal</option>
                    </select>
                </form>
            </div>
            @if($stockOut->foto)
            <div class="form-group form-full">
                <label class="form-label">Foto Dokumentasi</label>
                <div style="background: var(--black-3); padding: 1rem; border-radius: 8px; display: inline-block;">
                    <img src="{{ asset('storage/' . $stockOut->foto) }}" alt="Foto Work Order"
                        style="max-width: 100%; max-height: 400px; border-radius: 8px; border: 1px solid var(--border);">
                </div>
            </div>
            @endif
        </div>
    </div>
</div>



{{-- Pengembalian Barang --}}
<div class="panel">
    <div class="panel-body">
        <div style="padding:2rem;background:var(--black-3);border-radius:8px;text-align:center;color:var(--silver-3)">
            <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:.5rem"></i>
            <span style="font-size:12px">Fitur pengembalian barang akan segera tersedia</span>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Search & Filter untuk tabel barang
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchBarang');
    const filterSelect = document.getElementById('filterKategori');
    const resetBtn = document.getElementById('resetFilter');
    const rows = document.querySelectorAll('.item-row');
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCategory = filterSelect.value.toLowerCase();
        
        let visibleCount = 0;
        
        rows.forEach(row => {
            const namaBarang = row.getAttribute('data-nama');
            const kategori = row.getAttribute('data-kategori').toLowerCase();
            
            const matchSearch = namaBarang.includes(searchTerm);
            const matchCategory = !selectedCategory || kategori === selectedCategory;
            
            if (matchSearch && matchCategory) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Tampilkan pesan jika tidak ada hasil
        const noResultMsg = document.getElementById('noResultMsg');
        if (visibleCount === 0) {
            if (!noResultMsg) {
                const table = document.getElementById('tabelBarang');
                const msg = document.createElement('div');
                msg.id = 'noResultMsg';
                msg.style.cssText = 'text-align:center;padding:2rem;color:var(--silver-3);background:var(--black-3);border-radius:8px;margin-top:0.5rem';
                msg.innerHTML = '<i class="bi bi-search" style="font-size:24px;display:block;margin-bottom:0.5rem"></i>Tidak ada barang yang cocok';
                table.parentElement.insertAdjacentElement('afterend', msg);
            }
        } else if (noResultMsg) {
            noResultMsg.remove();
        }
    }
    
    function resetFilters() {
        searchInput.value = '';
        filterSelect.value = '';
        filterTable();
        searchInput.focus();
    }
    
    searchInput.addEventListener('input', filterTable);
    filterSelect.addEventListener('change', filterTable);
    resetBtn.addEventListener('click', resetFilters);
});
</script>
@endpush

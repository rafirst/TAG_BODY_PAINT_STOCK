@extends('layouts.app')

@section('title', 'Master Stock Barang')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Master Data</div>
        <h1 class="page-title">Master Stock</h1>
        <p class="page-title-sub">Kelola dan lihat semua data barang di inventory</p>
    </div>
    <a href="{{ route('stocks.export') }}?{{ request()->getQueryString() }}" class="btn btn-secondary">
        <i class="bi bi-download"></i> Export
    </a>
</div>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-table" style="color:var(--red);margin-right:.5rem"></i>Daftar Barang
        </span>
    </div>

    {{-- Filter Form --}}
    <div style="padding: 1rem; background: var(--black-3); border-bottom: 1px solid var(--border-2);">
        <form method="GET" action="{{ route('stocks.master') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Cari Barang (Kode/Nama)</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang..."
                    style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--black-3); color: var(--white); font-size: 12px;">
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Status Stok</label>
                <select name="status_stok" style="width: 100%; padding: 10px 12px; border-radius: 4px; border: 1.2px solid #2A2A2A; background: #1a1a1a; color: var(--white); font-size: 12px; font-weight: 500; cursor: pointer;">
                    <option value="">-- Semua Status --</option>
                    <option value="aman" @selected(request('status_stok') === 'aman')>Aman</option>
                    <option value="kritis" @selected(request('status_stok') === 'kritis')>Kritis (≤5)</option>
                    <option value="habis" @selected(request('status_stok') === 'habis')>Habis</option>
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('stocks.master') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Stok Saat Ini</th>
                <th>Berat Total</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stocks as $i => $stock)
                @php
                    if ($stock->stok_saat_ini <= 0) {
                        $status     = 'HABIS';
                        $badgeClass = 'badge-red';
                        $stockClass = 'stock-habis';
                    } elseif ($stock->stok_saat_ini <= 5) {
                        $status     = 'KRITIS';
                        $badgeClass = 'badge-warn';
                        $stockClass = 'stock-kritis';
                    } else {
                        $status     = 'AMAN';
                        $badgeClass = 'badge-green';
                        $stockClass = 'stock-aman';
                    }
                @endphp
                <tr>
                    <td>{{ ($stocks->currentPage() - 1) * $stocks->perPage() + $loop->iteration }}</td>
                    <td>
                        <code style="background: var(--black-4); padding: 4px 8px; border-radius: 3px; font-size: 11px;">
                            {{ $stock->kode_barang }}
                        </code>
                    </td>
                    <td><strong>{{ $stock->nama_barang }}</strong></td>
                    <td>{{ $stock->satuan }}</td>
                    <td class="fw-bold {{ $stockClass }}">{{ $stock->stok_saat_ini }}</td>
                    <td class="text-right">
                        {{ $stock->formatted_berat_total }}
                    </td>
                    <td><span class="badge {{ $badgeClass }}">{{ $status }}</span></td>
                    <td class="text-right">
                        <a href="{{ route('stocks.show', $stock->id) }}" class="btn btn-sm btn-secondary" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 2rem; color: var(--silver-2);">
                        <i class="bi bi-inbox" style="font-size: 32px; opacity: 0.5; display: block; margin-bottom: 1rem;"></i>
                        <strong>Tidak ada data</strong><br>
                        <small>Coba ubah filter atau tambahkan barang baru</small>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($stocks->hasPages())
        <div class="pagination-wrap">
            <div style="font-size: 12px; color: var(--silver-2);">
                Menampilkan {{ $stocks->firstItem() ?? 0 }} - {{ $stocks->lastItem() ?? 0 }} dari {{ $stocks->total() }} data
            </div>
            <ul class="pagination">
                @if ($stocks->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">«</span></li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $stocks->previousPageUrl() }}">«</a>
                    </li>
                @endif

                @foreach ($stocks->getUrlRange(1, $stocks->lastPage()) as $page => $url)
                    @if ($page == $stocks->currentPage())
                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach

                @if ($stocks->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $stocks->nextPageUrl() }}">»</a>
                    </li>
                @else
                    <li class="page-item disabled"><span class="page-link">»</span></li>
                @endif
            </ul>
        </div>
    @endif
</div>

@endsection
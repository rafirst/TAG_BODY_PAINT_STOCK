@extends('layouts.app')

@section('title', 'Master Stok Barang')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Master Data</div>
        <h1 class="page-title">Stok Barang</h1>
        <p class="page-title-sub">Lihat semua barang di <a href="{{ route('stock-ins.index') }}" style="color:var(--red);text-decoration:none;font-weight:bold">Riwayat Masuk</a></p>
    </div>
    <!-- <div class="page-actions">
        <a href="{{ route('stock-ins.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Barang
        </a>
    </div> -->
</div>

{{-- Stat cards --}}
<div class="stat-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
    <div class="stat-card silver">
        <div class="stat-icon"><i class="bi bi-boxes"></i></div>
        <div class="stat-val">{{ $stocks->count() }}</div>
        <div class="stat-label">Barang (10 Terbaru)</div>
        <i class="bi bi-boxes stat-corner"></i>
    </div>
    <div class="stat-card red">
        <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
        <div class="stat-val">{{ $stocks->where('stok_saat_ini', '<=', 5)->count() }}</div>
        <div class="stat-label">Stok Kritis (≤5)</div>
        <i class="bi bi-exclamation-triangle stat-corner"></i>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
        <div class="stat-val">{{ $stocks->where('stok_saat_ini', '>', 5)->count() }}</div>
        <div class="stat-label">Stok Aman</div>
        <i class="bi bi-check-circle stat-corner"></i>
    </div>
</div>

<div class="stripe-accent"></div>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-table" style="color:var(--red);margin-right:.5rem"></i>Inventaris Barang</span>
    </div>

    {{-- Filter Form --}}
    <div style="padding: 1rem; background: var(--black-3); border-bottom: 1px solid var(--border-2);">
        <form method="GET" action="{{ route('stocks.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 250px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Cari Kode atau Nama Barang</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Status Stok</label>
                <select name="status_stok" style="width: 100%; padding: 10px 12px; border-radius: 4px; border: 1.2px solid #2A2A2A; background: #1a1a1a; color: var(--white); font-size: 12px; font-weight: 500; cursor: pointer;">
                    <option value="" style="background: #1a1a1a; color: var(--white);">-- Semua Status --</option>
                    <option value="aman" @selected(request('status_stok') === 'aman') style="background: #1a1a1a; color: #4CAF50; font-weight: bold;">Aman</option>
                    <option value="kritis" @selected(request('status_stok') === 'kritis') style="background: #1a1a1a; color: #FFA500; font-weight: bold;">Kritis (≤5)</option>
                    <option value="habis" @selected(request('status_stok') === 'habis') style="background: #1a1a1a; color: #F44336; font-weight: bold;">Habis</option>
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('stocks.index') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 12px;">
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
            <tr>
                <td class="text-dim font-display" style="font-size:11px">
                    {{ $i + 1 }}
                </td>
                <td>
                    <span class="badge badge-silver">{{ $stock->kode_barang }}</span>
                </td>
                <td class="text-white fw-bold">{{ $stock->nama_barang }}</td>
                <td class="text-dim">{{ $stock->satuan }}</td>
                <td>
                    <span class="font-display fw-bold" style="font-size:16px" :style="{ color: $stock->stok_saat_ini <= 5 ? 'var(--red)' : 'var(--white)' }">
                        {{ number_format($stock->stok_saat_ini, 0) }}
                    </span>
                </td>
                <td class="text-dim">
                    {{ $stock->formatted_berat_total }}
                </td>
                <td>
                    @if($stock->stok_saat_ini <= 0)
                        <span class="badge badge-red"><i class="bi bi-x-circle"></i> Habis</span>
                    @elseif($stock->stok_saat_ini <= 5)
                        <span class="badge badge-warn"><i class="bi bi-exclamation-triangle"></i> Kritis</span>
                    @else
                        <span class="badge badge-green"><i class="bi bi-check-circle"></i> Aman</span>
                    @endif
                </td>
                <td class="text-right">
                    <div class="d-flex gap-1" style="justify-content:flex-end">
                        <a href="{{ route('stocks.show', $stock) }}" class="btn btn-secondary btn-sm btn-icon" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        <!-- <a href="{{ route('stocks.edit', $stock) }}" class="btn btn-secondary btn-sm btn-icon" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('stocks.destroy', $stock) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form> -->
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding:3rem;color:var(--silver-3)">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:.5rem"></i>
                    Belum ada data barang.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
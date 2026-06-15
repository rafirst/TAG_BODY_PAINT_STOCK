@extends('layouts.app')

@section('title', 'Work Order — Barang Keluar')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Barang Keluar</h1>
        <p class="page-title-sub">Daftar penggunaan barang untuk servis kendaraan</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('stock-outs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Buat Transaksi Baru
        </a>
        <a href="{{ route('stock-outs.export') }}?{{ request()->getQueryString() }}" class="btn btn-secondary">
            <i class="bi bi-download"></i> Export
        </a>
    </div>
</div>

<div class="stripe-accent"></div>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-tools" style="color:var(--red);margin-right:.5rem"></i>Histori Barang Keluar
        </span>
        <span class="badge badge-red">{{ $stockOuts->total() }} Transaksi</span>
    </div>

    {{-- Filter Form --}}
    <div style="padding: 1rem; background: var(--black-3); border-bottom: 1px solid var(--border-2);">
        <form method="GET" action="{{ route('stock-outs.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama konsumen, barang, No WO..." style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
            </div>
            <div style="flex: 1; min-width: 130px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
            </div>
            <div style="flex: 1; min-width: 130px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('stock-outs.index') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Konsumen</th>
                <th>Kendaraan</th>
                <th>Barang Dipakai</th>
                <th>Jumlah Keluar</th>
                <th>Tanggal</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockOuts as $i => $item)
            <tr>
                <td class="text-dim font-display" style="font-size:11px">{{ $stockOuts->firstItem() + $i }}</td>
                <td class="text-white fw-bold">{{ $item->nama_konsumen }}</td>
                <td>
                    <span class="text-dim">{{ $item->jenis_kendaraan }}</span>
                </td>
                <td>
                    <div style="font-size:12px">
                        <span class="text-dim">{{ $item->stock->kode_barang ?? '-' }}</span><br>
                        <span class="text-white">{{ $item->stock->nama_barang ?? '-' }}</span>
                    </div>
                </td>
                <td>
                    <span class="font-display fw-bold" style="font-size:15px;color:var(--red)">
                        {{ $item->jumlah_keluar }}
                    </span>
                    <span class="text-dim" style="font-size:11px"> {{ $item->stock->satuan ?? '' }}</span>
                </td>
                <td class="text-dim" style="font-size:12px">
                    {{ $item->tanggal_keluar->format('d M Y') }}<br>
                    <span style="font-size:10px;color:var(--silver-3)">{{ $item->tanggal_keluar->format('H:i') }}</span>
                </td>
                <td class="text-right">
                    <div class="d-flex gap-1" style="justify-content:flex-end">
                        <a href="{{ route('stock-outs.show', $item) }}" class="btn btn-secondary btn-sm btn-icon">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('stock-outs.edit', $item) }}" class="btn btn-secondary btn-sm btn-icon">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('stock-outs.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus WO ini? Stok akan dikembalikan.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm btn-icon"><i class="bi bi-trash3"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding:3rem;color:var(--silver-3)">
                    <i class="bi bi-tools" style="font-size:32px;display:block;margin-bottom:.5rem"></i>
                    Belum ada Work Order.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrap">
        <span>Menampilkan {{ $stockOuts->firstItem() }}–{{ $stockOuts->lastItem() }} dari {{ $stockOuts->total() }}</span>
        {{ $stockOuts->links() }}
    </div>
</div>

@endsection
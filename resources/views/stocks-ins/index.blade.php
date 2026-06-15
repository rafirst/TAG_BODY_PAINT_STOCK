@extends('layouts.app')

@section('title', 'Barang Masuk')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Barang Masuk</h1>
        <p class="page-title-sub">Riwayat penerimaan stok barang dari supplier</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('stock-ins.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Catat Masuk
        </a>
        <a href="{{ route('stock-ins.export') }}?{{ request()->getQueryString() }}" class="btn btn-secondary">
            <i class="bi bi-download"></i> Export
        </a>
    </div>
</div>

<div class="stripe-accent"></div>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-box-arrow-in-down" style="color:var(--red);margin-right:.5rem"></i>
            Riwayat Barang Masuk
        </span>
        <span class="badge badge-silver">{{ $stockIns->total() }} transaksi</span>
    </div>

    {{-- Filter Form --}}
    <div style="padding: 1rem; background: var(--black-3); border-bottom: 1px solid var(--border-2);">
        <form method="GET" action="{{ route('stock-ins.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 300px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang, kode barang, atau no invoice..." style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="{{ route('stock-ins.index') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No Invoice</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Berat</th>
                <th>Tanggal Masuk</th>
                <th>Foto</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockIns as $i => $item)
            <tr>
                <td class="text-dim font-display" style="font-size:11px">{{ $stockIns->firstItem() + $i }}</td>
                <td><span class="badge badge-silver">{{ $item->no_invoice }}</span></td>
                <td class="text-dim" style="font-size:12px">{{ $item->stock->kode_barang ?? '-' }}</td>
                <td class="text-white fw-bold">{{ $item->stock->nama_barang ?? '-' }}</td>
                <td>
                    <span class="font-display fw-bold" style="font-size:15px;color:var(--white)">
                        {{ $item->jumlah }}
                    </span>
                </td>
                <td class="text-dim">{{ $item->formatted_berat }}</td>
                <td class="text-dim" style="font-size:12px">
                    {{ $item->tanggal_masuk->format('d M Y') }}<br>
                    <span style="font-size:10px;color:var(--silver-3)">{{ $item->tanggal_masuk->format('H:i') }}</span>
                </td>
                <td>
                    @if($item->foto)
                        <a href="{{ asset('storage/' . $item->foto) }}" target="_blank">
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="foto"
                                style="width:36px;height:36px;object-fit:cover;border-radius:4px;border:1px solid var(--border-2)">
                        </a>
                    @else
                        <span class="text-dim" style="font-size:11px">—</span>
                    @endif
                </td>
                <td class="text-right">
                    <div class="d-flex gap-1" style="justify-content:flex-end">
                        <a href="{{ route('stock-ins.show', $item) }}" class="btn btn-secondary btn-sm btn-icon">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('stock-ins.edit', $item) }}" class="btn btn-secondary btn-sm btn-icon">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('stock-ins.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data masuk ini? Stok akan berkurang.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm btn-icon"><i class="bi bi-trash3"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding:3rem;color:var(--silver-3)">
                    <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:.5rem"></i>
                    Belum ada catatan barang masuk.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrap">
        <span>Menampilkan {{ $stockIns->firstItem() }}–{{ $stockIns->lastItem() }} dari {{ $stockIns->total() }}</span>
        {{ $stockIns->links() }}
    </div>
</div>

@endsection
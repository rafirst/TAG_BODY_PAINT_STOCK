@extends('layouts.app')

@section('title', 'Pengembalian Barang')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Pengembalian Barang</h1>
        <p class="page-title-sub">Sisa barang yang dikembalikan dari Work Order</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('returns.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Return
        </a>
        <a href="{{ route('returns.export') }}?{{ request()->getQueryString() }}" class="btn btn-secondary">
            <i class="bi bi-download"></i> Export
        </a>
    </div>
</div>

<div class="stripe-accent"></div>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-arrow-counterclockwise" style="color:var(--red);margin-right:.5rem"></i>Riwayat Pengembalian
        </span>
        <span class="badge badge-silver">{{ $returns->total() }} data</span>
    </div>

    {{-- Filter Form --}}
    <div style="padding: 1rem; background: var(--black-3); border-bottom: 1px solid var(--border-2);">
        <form method="GET" action="{{ route('returns.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 250px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">No WO atau Nama Kendaraan</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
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
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('returns.index') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No WO Referensi</th>
                <th>Nama Kendaraan</th>
                <th>Barang</th>
                <th>Sisa Berat</th>
                <th>Tanggal Kembali</th>
                <th>Foto</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($returns as $i => $item)
            <tr>
                <td class="text-dim font-display" style="font-size:11px">{{ $returns->firstItem() + $i }}</td>
                <td><span class="badge badge-silver">{{ $item->stockOut->no_work_order ?? '-' }}</span></td>
                <td class="text-white fw-bold">{{ $item->nama_kendaraan }}</td>
                <td>
                    <div style="font-size:12px">
                        <span class="text-dim">{{ $item->stock->kode_barang ?? '-' }}</span><br>
                        <span class="text-white">{{ $item->stock->nama_barang ?? '-' }}</span>
                    </div>
                </td>
                <td>
                    <span class="font-display fw-bold" style="font-size:15px;color:#27ae60">
                        {{ $item->formatted_sisa_berat }}
                    </span>
                </td>
                <td class="text-dim" style="font-size:12px">
                    {{ $item->tanggal_kembali->format('d M Y') }}<br>
                    <span style="font-size:10px;color:var(--silver-3)">{{ $item->tanggal_kembali->format('H:i') }}</span>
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
                        <a href="{{ route('returns.show', $item) }}" class="btn btn-secondary btn-sm btn-icon">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('returns.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data pengembalian ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm btn-icon"><i class="bi bi-trash3"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding:3rem;color:var(--silver-3)">
                    <i class="bi bi-arrow-counterclockwise" style="font-size:32px;display:block;margin-bottom:.5rem"></i>
                    Belum ada catatan pengembalian.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrap">
        <span>Menampilkan {{ $returns->firstItem() }}–{{ $returns->lastItem() }} dari {{ $returns->total() }}</span>
        {{ $returns->links() }}
    </div>
</div>

@endsection
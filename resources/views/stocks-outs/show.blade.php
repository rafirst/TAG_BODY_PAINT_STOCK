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
        <a href="{{ route('stock-outs.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('stock-outs.edit', $stockOut) }}" class="btn btn-secondary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('stock-outs.destroy', $stockOut) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus Work Order ini? Stok akan dikembalikan.')">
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
                <label class="form-label">Keterangan Tambahan</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default; min-height: 80px; padding: 1rem; white-space: pre-wrap; overflow-y: auto;">
                    {{ $stockOut->keterangan ?? '-' }}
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
                <form action="{{ route('stock-outs.update-status', $stockOut) }}" method="POST" style="display:inline">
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

{{-- Barang Yang Dipakai --}}
<div class="panel" style="margin-bottom: 2rem;">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-box" style="color:var(--red);margin-right:.5rem"></i>Barang Yang Dipakai</span>
    </div>
    <div class="panel-body">
        <div class="form-grid cols-2">
            <div class="form-group">
                <label class="form-label">Kode Barang</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    <span class="badge badge-silver">{{ $stockOut->stock->kode_barang ?? '-' }}</span>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Barang</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stockOut->stock->nama_barang ?? '-' }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Satuan</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stockOut->stock->satuan ?? '-' }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah Keluar</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    <span class="font-display fw-bold" style="font-size:18px;color:var(--red)">
                        {{ number_format($stockOut->jumlah_keluar, 0) }}
                    </span>
                    <span class="text-dim" style="font-size:12px"> {{ $stockOut->stock->satuan ?? '' }}</span>
                </div>
            </div>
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

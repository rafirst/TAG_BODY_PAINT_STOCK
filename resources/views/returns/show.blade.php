@extends('layouts.app')

@section('title', 'Detail Pengembalian Barang')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Pengembalian Barang</h1>
        <p class="page-title-sub">No WO: <span class="text-red fw-bold">{{ $return->stockOut->no_work_order ?? '-' }}</span></p>
    </div>
    <div class="page-actions">
        <a href="{{ route('returns.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('returns.edit', $return) }}" class="btn btn-secondary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('returns.destroy', $return) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus data pengembalian ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger">
                <i class="bi bi-trash3"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="stripe-accent"></div>

{{-- Detail Panel --}}
<div class="panel">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-info-circle" style="color:var(--red);margin-right:.5rem"></i>Detail Pengembalian</span>
    </div>
    <div class="panel-body">
        <div class="form-grid cols-3">
            <div class="form-group">
                <label class="form-label">No WO Referensi</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    <span class="badge badge-silver">{{ $return->stockOut->no_work_order ?? '-' }}</span>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Kendaraan</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $return->nama_kendaraan }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Kembali</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $return->tanggal_kembali->format('d M Y H:i') }}
                </div>
            </div>
            <div class="form-group form-full">
                <label class="form-label">Barang Yang Dikembalikan</label>
                <div style="background: var(--black-3); border-radius: 8px; padding: 1.5rem;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <div>
                            <span class="text-dim" style="font-size: 12px;">Kode Barang</span>
                            <div style="margin-top: 0.25rem;">
                                <span class="badge badge-silver">{{ $return->stock->kode_barang ?? '-' }}</span>
                            </div>
                        </div>
                        <div>
                            <span class="text-dim" style="font-size: 12px;">Nama Barang</span>
                            <div style="margin-top: 0.25rem; color: var(--white); font-weight: 500;">
                                {{ $return->stock->nama_barang ?? '-' }}
                            </div>
                        </div>
                        <div>
                            <span class="text-dim" style="font-size: 12px;">Sisa Berat</span>
                            <div style="margin-top: 0.25rem;">
                                <span class="font-display fw-bold" style="font-size:16px;color:#27ae60">
                                    {{ $return->formatted_sisa_berat }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if($return->foto)
            <div class="form-group form-full">
                <label class="form-label">Foto Dokumentasi</label>
                <div style="background: var(--black-3); padding: 1rem; border-radius: 8px; display: inline-block;">
                    <img src="{{ asset('storage/' . $return->foto) }}" alt="Foto Pengembalian"
                        style="max-width: 100%; max-height: 400px; border-radius: 8px; border: 1px solid var(--border);">
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', $stock->nama_barang . ' — Detail Barang')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Master Data</div>
        <h1 class="page-title">{{ $stock->nama_barang }}</h1>
        <p class="page-title-sub">Kode: <span class="text-red fw-bold">{{ $stock->kode_barang }}</span></p>
    </div>
    <div class="page-actions">
        <a href="{{ route('stocks.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('stocks.edit', $stock) }}" class="btn btn-secondary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('stocks.destroy', $stock) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus barang ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger">
                <i class="bi bi-trash3"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="stripe-accent"></div>

{{-- Stat Cards --}}
<div class="stat-grid">
    <div class="stat-card silver">
        <div class="stat-icon"><i class="bi bi-box"></i></div>
        <div class="stat-val">{{ number_format($stock->stok_saat_ini, 0) }}</div>
        <div class="stat-label">Stok Saat Ini</div>
        <i class="bi bi-box stat-corner"></i>
    </div>
    <div class="stat-card white">
        <div class="stat-icon"><i class="bi bi-arrow-down-circle"></i></div>
        <div class="stat-val">{{ $stock->stockOuts->count() }}</div>
        <div class="stat-label">Total Keluar</div>
        <i class="bi bi-arrow-down-circle stat-corner"></i>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="bi bi-arrow-up-circle"></i></div>
        <div class="stat-val">{{ $stock->stockIns->count() }}</div>
        <div class="stat-label">Total Masuk</div>
        <i class="bi bi-arrow-up-circle stat-corner"></i>
    </div>
    <div class="stat-card red">
        <div class="stat-icon"><i class="bi bi-arrow-counterclockwise"></i></div>
        <div class="stat-val">{{ $stock->returns->count() }}</div>
        <div class="stat-label">Total Kembali</div>
        <i class="bi bi-arrow-counterclockwise stat-corner"></i>
    </div>
</div>

{{-- Detail Barang --}}
<div class="panel" style="margin-bottom: 2rem;">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-info-circle" style="color:var(--red);margin-right:.5rem"></i>Informasi Barang</span>
    </div>
    <div class="panel-body">
        <div class="form-grid cols-3">
            <div class="form-group">
                <label class="form-label">Kode Barang</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stock->kode_barang }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Barang</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stock->nama_barang }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Satuan</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stock->satuan }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Type Material</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default; padding: 0.6rem 0.85rem; display: flex; align-items: center;">
                    @if($stock->type === 'Paint')
                        <span class="badge badge-warn"><i class="bi bi-palette-fill"></i> Paint</span>
                    @else
                        <span class="badge badge-silver"><i class="bi bi-box"></i> Non Paint</span>
                    @endif
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Berat Total</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stock->formatted_berat_total }}
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status Stok</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default; padding: 0.6rem 0.85rem; display: flex; align-items: center;">
                    @if($stock->stok_saat_ini <= 0)
                        <span class="badge badge-red"><i class="bi bi-x-circle"></i> Habis</span>
                    @elseif($stock->stok_saat_ini <= 5)
                        <span class="badge badge-warn"><i class="bi bi-exclamation-triangle"></i> Kritis</span>
                    @else
                        <span class="badge badge-green"><i class="bi bi-check-circle"></i> Aman</span>
                    @endif
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Terdaftar</label>
                <div class="form-control" style="background: var(--black-3); border: none; cursor: default;">
                    {{ $stock->created_at->format('d M Y H:i') }}
                </div>
            </div>
            <div class="form-group form-full">
                <label class="form-label">Foto Barang</label>
                @php
                    $latestFoto = $stock->stockIns->first()?->foto;
                @endphp
                @if($latestFoto)
                    <div style="display:flex;gap:1rem;align-items:flex-start">
                        <a href="{{ asset('storage/' . $latestFoto) }}" target="_blank" style="display:block">
                            <img src="{{ asset('storage/' . $latestFoto) }}" alt="foto"
                                style="width:200px;height:200px;object-fit:cover;border-radius:8px;border:2px solid var(--border-2);cursor:pointer;transition:transform 0.2s"
                                onmouseover="this.style.transform='scale(1.05)'"
                                onmouseout="this.style.transform='scale(1)'">
                        </a>
                        <div style="display:flex;flex-direction:column;gap:.5rem">
                            <span class="text-dim" style="font-size:12px">Foto tersimpan sebagai bukti barang</span>
                            <a href="{{ asset('storage/' . $latestFoto) }}" target="_blank" class="btn btn-secondary btn-sm">
                                <i class="bi bi-download"></i> Download Foto
                            </a>
                        </div>
                    </div>
                @else
                    <div style="padding:2rem;background:var(--black-3);border-radius:8px;text-align:center;color:var(--silver-3)">
                        <i class="bi bi-image" style="font-size:32px;display:block;margin-bottom:.5rem"></i>
                        <span style="font-size:12px">Belum ada foto barang</span>
                    </div>
                @endif
            </div>

{{-- Riwayat Transaksi --}}
<div style="margin-bottom: 2rem;">
    <h2 class="page-title" style="font-size: 18px; margin-bottom: 1rem;">Riwayat Transaksi</h2>

    {{-- Stock In --}}
    <div class="panel" style="margin-bottom: 2rem;">
        <div class="panel-header">
            <span class="panel-title"><i class="bi bi-box-arrow-in-down" style="color:var(--red);margin-right:.5rem"></i>Barang Masuk</span>
            <span class="badge badge-green">{{ $stock->stockIns->count() }} transaksi</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Masuk</th>
                    <th>Jumlah Masuk</th>
                    <th>Total Berat</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stock->stockIns as $in)
                <tr>
                    <td class="text-dim" style="font-size:11px">{{ $loop->iteration }}</td>
                    <td class="text-dim" style="font-size:12px">
                        {{ $in->tanggal_masuk->format('d M Y H:i') }}
                    </td>
                    <td>
                        <span class="font-display fw-bold" style="font-size:15px;color:#27ae60">
                            {{ number_format($in->jumlah, 0) }}
                        </span>
                        <span class="text-dim" style="font-size:11px"> {{ $stock->satuan }}</span>
                    </td>
                    <td>
                        <span class="font-display fw-bold" style="font-size:14px;color:#3498db">
                            {{ number_format($in->berat, 2) }} {{ $in->satuan_berat }}
                        </span>
                    </td>
                    <td class="text-dim">{{ $in->keterangan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding:2rem;color:var(--silver-3)">
                        Belum ada barang masuk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Stock Out --}}
    <div class="panel" style="margin-bottom: 2rem;">
        <div class="panel-header">
            <span class="panel-title"><i class="bi bi-box-arrow-up" style="color:var(--red);margin-right:.5rem"></i>Work Order (Barang Keluar)</span>
            <span class="badge badge-red">{{ $stock->stockOuts->count() }} transaksi</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Work Order</th>
                    <th>Konsumen</th>
                    <th>Jumlah Keluar</th>
                    <th>Tanggal Keluar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stock->stockOuts as $out)
                <tr>
                    <td class="text-dim" style="font-size:11px">{{ $loop->iteration }}</td>
                    <td><span class="badge badge-red">{{ $out->no_work_order }}</span></td>
                    <td class="text-white fw-bold">{{ $out->nama_konsumen }}</td>
                    <td>
                        <span class="font-display fw-bold" style="font-size:15px;color:var(--red)">
                            {{ number_format($out->jumlah_keluar, 0) }}
                        </span>
                        <span class="text-dim" style="font-size:11px"> {{ $stock->satuan }}</span>
                    </td>
                    <td class="text-dim" style="font-size:12px">
                        {{ $out->tanggal_keluar->format('d M Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding:2rem;color:var(--silver-3)">
                        Belum ada barang keluar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Returns --}}
    <div class="panel">
        <div class="panel-header">
            <span class="panel-title"><i class="bi bi-arrow-counterclockwise" style="color:var(--red);margin-right:.5rem"></i>Pengembalian Barang</span>
            <span class="badge badge-silver">{{ $stock->returns->count() }} transaksi</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No WO Referensi</th>
                    <th>Nama Kendaraan</th>
                    <th>Sisa Berat (kg)</th>
                    <th>Tanggal Kembali</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stock->returns as $return)
                <tr>
                    <td class="text-dim" style="font-size:11px">{{ $loop->iteration }}</td>
                    <td><span class="badge badge-silver">{{ $return->stockOut->no_work_order ?? '-' }}</span></td>
                    <td class="text-white fw-bold">{{ $return->nama_kendaraan }}</td>
                    <td>
                        <span class="font-display fw-bold" style="font-size:15px;color:#27ae60">
                            {{ $return->formatted_sisa_berat }}
                        </span>
                    </td>
                    <td class="text-dim" style="font-size:12px">
                        {{ $return->tanggal_kembali->format('d M Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding:2rem;color:var(--silver-3)">
                        Belum ada pengembalian barang
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

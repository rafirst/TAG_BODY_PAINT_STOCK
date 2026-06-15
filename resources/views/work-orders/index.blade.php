@extends('layouts.app')

@section('title', 'Work Order — Barang Keluar')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Work Order</h1>
        <p class="page-title-sub">Daftar penggunaan barang untuk servis kendaraan</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('work-orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add WO
        </a>
        <a href="{{ route('work-orders.export') }}?{{ request()->getQueryString() }}" class="btn btn-secondary">
            <i class="bi bi-download"></i> Export
        </a>
    </div>
</div>

<div class="stripe-accent"></div>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-tools" style="color:var(--red);margin-right:.5rem"></i>Daftar Work Order
        </span>
        <span class="badge badge-red">{{ $total }} WO</span>
    </div>

    {{-- Filter Form --}}
    <div style="padding: 1rem; background: var(--black-3); border-bottom: 1px solid var(--border-2);">
        <form method="GET" action="{{ route('work-orders.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Status</label>
                <select name="status" style="width: 100%; padding: 10px 12px; border-radius: 4px; border: 1.2px solid #2A2A2A; background: #1a1a1a; color: var(--white); font-size: 12px; font-weight: 500; cursor: pointer;">
                    <option value="" style="background: #1a1a1a; color: var(--white);">-- Semua Status --</option>
                    <option value="on_progress" @selected(request('status') === 'on_progress') style="background: #1a1a1a; color: #FFA500; font-weight: bold;">On Progress</option>
                    <option value="selesai" @selected(request('status') === 'selesai') style="background: #1a1a1a; color: #4CAF50; font-weight: bold;">Selesai</option>
                    <option value="batal" @selected(request('status') === 'batal') style="background: #1a1a1a; color: #F44336; font-weight: bold;">Batal</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Nama Konsumen</label>
                <input type="text" name="nama_konsumen" value="{{ request('nama_konsumen') }}" placeholder="Cari nama konsumen..." style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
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
                <a href="{{ route('work-orders.index') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 12px;">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No WO</th>
                <th>Nama Konsumen</th>
                <th>Kendaraan</th>
                <th>Barang Dipakai</th>
                <th>Jumlah Keluar</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($workOrders as $i => $item)
            <tr>
                <td class="text-dim font-display" style="font-size:11px">{{ $workOrders->firstItem() + $i }}</td>
                <td><span class="badge badge-red">{{ $item['no_work_order'] }}</span></td>
                <td class="text-white fw-bold">{{ $item['nama_konsumen'] }}</td>
                <td>
                    <span class="text-dim">{{ $item['jenis_kendaraan'] }}</span>
                </td>
                <td>
                    <div style="font-size:12px">
                        <span class="text-dim">{{ $item['first_item']->stock->kode_barang ?? '-' }}</span><br>
                        <span class="text-white">{{ $item['first_item']->stock->nama_barang ?? '-' }}</span>
                        @if($item['total_items'] > 1)
                            <br><span class="text-dim" style="font-size:10px;font-style:italic">+{{ $item['total_items'] - 1 }} barang lainnya</span>
                        @endif
                    </div>
                </td>
                <td>
                    <span class="font-display fw-bold" style="font-size:15px;color:var(--red)">
                        {{ $item['first_item']->jumlah_keluar }}
                    </span>
                    <span class="text-dim" style="font-size:11px"> {{ $item['first_item']->stock->satuan ?? '' }}</span>
                </td>
                <td class="text-dim" style="font-size:12px">
                    {{ $item['tanggal_keluar']->format('d M Y') }}<br>
                    <span style="font-size:10px;color:var(--silver-3)">{{ $item['tanggal_keluar']->format('H:i') }}</span>
                </td>
                <td>
                    @if($item['status'])
                        @php
                            $statusValue = $item['status'] instanceof \BackedEnum ? $item['status']->value : $item['status'];
                            $statusColor = match($statusValue) {
                                'on_progress' => '#FFA500',
                                'selesai'     => '#4CAF50',
                                'batal'       => '#F44336',
                                default       => '#888888',
                            };
                            $statusLabel = match($statusValue) {
                                'on_progress' => 'On Progress',
                                'selesai'     => 'Selesai',
                                'batal'       => 'Batal',
                                default       => ucfirst($statusValue),
                            };
                            $badgeStyle = "background-color:{$statusColor};color:white;";
                        @endphp
                        <span class="badge" style="{{ $badgeStyle }}">{{ $statusLabel }}</span>
                    @endif
                </td>
                <td class="text-right">
                    <div class="d-flex gap-1" style="justify-content:flex-end">
                        <a href="{{ route('work-orders.show', $item['id']) }}" class="btn btn-secondary btn-sm btn-icon">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('work-orders.edit', $item['id']) }}" class="btn btn-secondary btn-sm btn-icon">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('work-orders.destroy', $item['id']) }}" method="POST" onsubmit="return confirm('Hapus WO ini? Stok akan dikembalikan.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm btn-icon"><i class="bi bi-trash3"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding:3rem;color:var(--silver-3)">
                    <i class="bi bi-tools" style="font-size:32px;display:block;margin-bottom:.5rem"></i>
                    Belum ada Work Order.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrap">
        <span>Menampilkan {{ $workOrders->firstItem() ?? 0 }}–{{ $workOrders->lastItem() ?? 0 }} dari {{ $total }} Work Order</span>
        {{ $workOrders->links() }}
    </div>
</div>

@endsection
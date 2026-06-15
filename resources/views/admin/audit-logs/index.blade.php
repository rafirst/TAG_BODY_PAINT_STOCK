@extends('layouts.app')

@section('content')
    <style>
        /* Fix pagination SVG chevron — override inline width/height */
        .pagination-wrap nav svg,
        nav[aria-label] svg {
            width: 8px !important;
            height: 8px !important;
            min-width: 8px !important;
            min-height: 8px !important;
            max-width: 8px !important;
            max-height: 8px !important;
            display: inline-block !important;
        }

        .pagination-wrap nav span,
        .pagination-wrap nav a,
        nav[aria-label] span,
        nav[aria-label] a {
            font-size: 11px !important;
            padding: 4px 8px !important;
            min-height: auto !important;
        }

        .pagination-wrap nav {
            font-size: 11px;
        }
    </style>

    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-eyebrow">ADMINISTRASI</div>
            <h1 class="page-title">Audit Log</h1>
            <p class="page-title-sub">Riwayat semua aktivitas user dan admin di sistem</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <span class="panel-title"><i class="bi bi-clock-history" style="color:var(--blue);margin-right:.5rem"></i>Riwayat Aktivitas</span>
        </div>

        {{-- Filter Form --}}
        <div style="padding: 1rem; background: var(--black-3); border-bottom: 1px solid var(--border-2);">
            <form method="GET" action="{{ route('audit-logs.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                <div style="flex: 1; min-width: 150px;">
                    <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">User</label>
                    <input type="text" name="user" value="{{ request('user') }}" placeholder="Cari nama user..." style="width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid var(--border-2); background: var(--bg-2); color: var(--white); font-size: 12px;">
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Aksi</label>
                    <select name="action" style="width: 100%; padding: 10px 12px; border-radius: 4px; border: 1.2px solid #2A2A2A; background: #1a1a1a; color: var(--white); font-size: 12px; font-weight: 500; cursor: pointer;">
                        <option value="">-- Semua Aksi --</option>
                        <option value="create" @selected(request('action') === 'create')>Create</option>
                        <option value="update" @selected(request('action') === 'update')>Update</option>
                        <option value="delete" @selected(request('action') === 'delete')>Delete</option>
                    </select>
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label class="form-label" style="font-size: 12px; margin-bottom: 0.5rem; display: block;">Menu</label>
                    <select name="model" style="width: 100%; padding: 10px 12px; border-radius: 4px; border: 1.2px solid #2A2A2A; background: #1a1a1a; color: var(--white); font-size: 12px; font-weight: 500; cursor: pointer;">
                        <option value="">-- Semua Menu --</option>
                        <option value="App\Models\StockIn" @selected(request('model') === 'App\Models\StockIn' || request('model') === 'App\Models\Stock')>Barang Masuk</option>
                        <option value="App\Models\StockOut" @selected(request('model') === 'App\Models\StockOut')>Work Order</option>
                        <option value="App\Models\StockReturn" @selected(request('model') === 'App\Models\StockReturn')>Pengembalian Barang</option>
                        <option value="App\Models\User" @selected(request('model') === 'App\Models\User')>User</option>
                    </select>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 12px;">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('audit-logs.index') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 12px;">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Stock</th>
                    <th>Menu</th>
                    <th>Jumlah</th>
                    <th>Pakai</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="text-dim font-display" style="font-size:11px">{{ $log->id }}</td>
                        <td>
                            <span class="fw-bold">{{ $log->user?->name ?? 'Deleted User' }}</span><br>
                            <span class="text-dim" style="font-size: 11px;">{{ $log->user?->username ?? '-' }}</span>
                        </td>
                        <td>
                            @if($log->action === 'create')
                                <span class="badge badge-green"><i class="bi bi-plus-circle"></i> CREATE</span>
                            @elseif($log->action === 'update')
                                <span class="badge badge-blue"><i class="bi bi-pencil-square"></i> UPDATE</span>
                            @elseif($log->action === 'delete')
                                <span class="badge badge-red"><i class="bi bi-trash"></i> DELETE</span>
                            @else
                                <span class="badge badge-silver">{{ strtoupper($log->action) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($log->stockName)
                                <span class="text-white fw-bold">{{ $log->stockName }}</span>
                            @else
                                <span class="text-dim">-</span>
                            @endif
                        </td>
                        <td>
                            @if($log->model_type)
                                <span class="text-white fw-bold">{{ $modelLabels[$log->model_type] ?? class_basename($log->model_type) }}</span>
                            @else
                                <span class="text-dim">-</span>
                            @endif
                        </td>
                        <td>
                            @if($log->model_type === 'App\Models\StockIn')
                                @if($log->changes && isset($log->changes['jumlah_masuk']))
                                    <span class="text-dim">{{ $log->changes['jumlah_masuk'] ?? '-' }} unit</span>
                                @elseif($log->changes && isset($log->changes['jumlah']))
                                    <span class="text-dim">{{ $log->changes['jumlah'] ?? '-' }} unit</span>
                                @else
                                    <span class="text-dim">-</span>
                                @endif
                            @elseif($log->model_type === 'App\Models\Stock')
                                @if($log->modelInstance?->stok_saat_ini)
                                    <span class="text-dim">{{ $log->modelInstance->stok_saat_ini }} unit</span>
                                @else
                                    <span class="text-dim">-</span>
                                @endif
                            @else
                                <span class="text-dim">-</span>
                            @endif
                        </td>
                        <td>
                            @if($log->model_type === 'App\Models\StockOut')
                                @if($log->changes && isset($log->changes['jumlah_keluar']))
                                    <span class="text-dim">{{ $log->changes['jumlah_keluar'] ?? '-' }} unit</span>
                                @elseif($log->changes && isset($log->changes['jumlah']))
                                    <span class="text-dim">{{ $log->changes['jumlah'] ?? '-' }} unit</span>
                                @else
                                    <span class="text-dim">-</span>
                                @endif
                            @elseif($log->model_type === 'App\Models\StockReturn')
                                @if($log->changes && isset($log->changes['jumlah']))
                                    <span class="text-dim">{{ $log->changes['jumlah'] ?? '-' }} unit</span>
                                @else
                                    <span class="text-dim">-</span>
                                @endif
                            @else
                                <span class="text-dim">-</span>
                            @endif
                        </td>
                        <td>
                            <span title="{{ $log->created_at->format('d M Y H:i:s') }}" style="font-size: 11px;">
                                {{ $log->created_at->diffForHumans() }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center" style="padding:3rem;color:var(--silver-3)">
                            <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:.5rem"></i>
                            Belum ada riwayat aktivitas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($logs->hasPages())
            <div class="pagination-wrap">
                <div>
                    Menampilkan {{ $logs->firstItem() }} hingga {{ $logs->lastItem() }} dari {{ $logs->total() }} data
                </div>
                <nav>
                    {{ $logs->links() }}
                </nav>
            </div>
        @endif
    </div>

    {{-- Fix SVG chevron pagination via JS (override inline attribute) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.pagination-wrap nav svg, nav[aria-label] svg').forEach(function (svg) {
                svg.setAttribute('width', '8');
                svg.setAttribute('height', '8');
                svg.style.width = '8px';
                svg.style.height = '8px';
            });
        });
    </script>

@endsection
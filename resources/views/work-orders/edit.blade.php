@extends('layouts.app')

@section('title', 'Edit Work Order')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Edit Work Order</h1>
        <p class="page-title-sub">WO: <strong style="color:var(--red)">{{ $stockOut->no_work_order }}</strong></p>
    </div>
    
    <a href="{{ route('work-orders.show', $workOrder->id) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:900px">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-pencil" style="color:var(--red);margin-right:.5rem"></i>Edit Work Order</span>
    </div>
    <div class="panel-body">
        <form action="{{ route('work-orders.update', $workOrder->id) }}" method="POST">
            @csrf @method('PUT')
            
            {{-- Master Work Order Info Section --}}
            <div style="margin-bottom:2rem;padding:1rem;background:var(--black-3);border-radius:6px;border-left:3px solid var(--blue)">
                <div style="font-size:12px;color:var(--silver-2);margin-bottom:1rem">📋 Informasi Work Order</div>
                
                <div class="form-grid cols-2">
                    <div class="form-group">
                        <label class="form-label">No Work Order <span class="req">*</span></label>
                        <input type="text" name="no_work_order" 
                            value="{{ old('no_work_order', $stockOut->no_work_order) }}"
                            class="form-control {{ $errors->has('no_work_order') ? 'is-invalid' : '' }}" required>
                        @error('no_work_order')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Konsumen <span class="req">*</span></label>
                        <input type="text" name="nama_konsumen" 
                            value="{{ old('nama_konsumen', $stockOut->nama_konsumen) }}"
                            class="form-control {{ $errors->has('nama_konsumen') ? 'is-invalid' : '' }}" required>
                        @error('nama_konsumen')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Kendaraan <span class="req">*</span></label>
                        <select name="jenis_kendaraan" class="form-control {{ $errors->has('jenis_kendaraan') ? 'is-invalid' : '' }}" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($vehicleTypes as $type)
                                <option value="{{ $type->value }}" {{ old('jenis_kendaraan', $stockOut->jenis_kendaraan) === $type->value ? 'selected' : '' }}>
                                    {{ $type->value }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_kendaraan')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">No Polisi / Plat Nomor</label>
                        <input type="text" name="plat_nomor" 
                            value="{{ old('plat_nomor', $stockOut->plat_nomor) }}"
                            class="form-control {{ $errors->has('plat_nomor') ? 'is-invalid' : '' }}" 
                            placeholder="Contoh: B 1234 CD">
                        @error('plat_nomor')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form-full">
                        <label class="form-label">Keterangan Kerusakan <span class="req">*</span></label>
                        <textarea name="keterangan_kerusakan" 
                            class="form-control {{ $errors->has('keterangan_kerusakan') ? 'is-invalid' : '' }}" 
                            rows="3" required>{{ old('keterangan_kerusakan', $stockOut->keterangan_kerusakan) }}</textarea>
                        @error('keterangan_kerusakan')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Items Section --}}
            <div style="margin-bottom:1.5rem;padding:1rem;background:var(--black-3);border-radius:6px;border-left:3px solid var(--green)">
                <div style="font-size:12px;color:var(--silver-2);margin-bottom:1.5rem">📦 Barang Yang Dipakai <span class="badge badge-silver">{{ $allItems->count() }} item{{ $allItems->count() > 1 ? 's' : '' }}</span></div>
                
                @foreach($allItems as $idx => $item)
                <div style="margin-bottom:1.5rem;padding:1rem;background:var(--black-2);border-radius:6px;border:1px solid var(--border)">
                    <div style="font-size:13px;color:var(--silver-2);font-weight:600;margin-bottom:1rem">Item {{ $idx + 1 }}</div>
                    
                    <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $item->id }}">
                    
                    <div class="form-grid cols-2">
                        <div class="form-group">
                            <label class="form-label">Pilih Barang <span class="req">*</span></label>
                            <select name="items[{{ $idx }}][stock_id]" class="form-control" onchange="updateItemInfo(this, {{ $idx }})">
                                @foreach($stocks as $stock)
                                    <option value="{{ $stock->id }}" 
                                        data-kode="{{ $stock->kode_barang }}"
                                        data-satuan="{{ $stock->satuan }}"
                                        data-type="{{ $stock->type }}"
                                        {{ $item->stock_id == $stock->id ? 'selected' : '' }}>
                                        [{{ $stock->kode_barang }}] {{ $stock->nama_barang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Jumlah Keluar <span class="req">*</span></label>
                            <input type="number" name="items[{{ $idx }}][jumlah_keluar]" 
                                value="{{ old("items.$idx.jumlah_keluar", $item->jumlah_keluar) }}"
                                class="form-control" min="1" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Berat Keluar</label>
                            <input type="number" name="items[{{ $idx }}][berat_keluar]" 
                                value="{{ old("items.$idx.berat_keluar", $item->berat_keluar) }}"
                                class="form-control" step="0.01" min="0" placeholder="0">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Satuan Berat</label>
                            <select name="items[{{ $idx }}][satuan_berat]" class="form-control">
                                <option value="">-- Pilih Satuan --</option>
                                <option value="kg" {{ old("items.$idx.satuan_berat", $item->satuan_berat) === 'kg' ? 'selected' : '' }}>Kg</option>
                                <option value="g" {{ old("items.$idx.satuan_berat", $item->satuan_berat) === 'g' ? 'selected' : '' }}>G</option>
                                <option value="mg" {{ old("items.$idx.satuan_berat", $item->satuan_berat) === 'mg' ? 'selected' : '' }}>Mg</option>
                                <option value="ton" {{ old("items.$idx.satuan_berat", $item->satuan_berat) === 'ton' ? 'selected' : '' }}>Ton</option>
                                <option value="oz" {{ old("items.$idx.satuan_berat", $item->satuan_berat) === 'oz' ? 'selected' : '' }}>Oz</option>
                                <option value="lb" {{ old("items.$idx.satuan_berat", $item->satuan_berat) === 'lb' ? 'selected' : '' }}>Lb</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kategori Pengerjaan</label>
                            <select name="items[{{ $idx }}][kategori_pengerjaan]" class="form-control">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="ketok" {{ old("items.$idx.kategori_pengerjaan", $item->kategori_pengerjaan) === 'ketok' ? 'selected' : '' }}>Ketok</option>
                                <option value="dempul" {{ old("items.$idx.kategori_pengerjaan", $item->kategori_pengerjaan) === 'dempul' ? 'selected' : '' }}>Dempul</option>
                                <option value="cat" {{ old("items.$idx.kategori_pengerjaan", $item->kategori_pengerjaan) === 'cat' ? 'selected' : '' }}>Cat</option>
                                <option value="poles" {{ old("items.$idx.kategori_pengerjaan", $item->kategori_pengerjaan) === 'poles' ? 'selected' : '' }}>Poles</option>
                                <option value="b/p" {{ old("items.$idx.kategori_pengerjaan", $item->kategori_pengerjaan) === 'b/p' ? 'selected' : '' }}>B/P</option>
                                <option value="finishing" {{ old("items.$idx.kategori_pengerjaan", $item->kategori_pengerjaan) === 'finishing' ? 'selected' : '' }}>Finishing</option>
                            </select>
                        </div>

                        <div style="font-size:11px;color:var(--silver-3);text-transform:uppercase;letter-spacing:0.5px">
                            <strong>Info Barang</strong>
                            <div id="item-info-{{ $idx }}" style="margin-top:0.5rem;font-size:12px;color:var(--silver-2)">
                                <div>Kode: <span class="item-kode">{{ $item->stock->kode_barang ?? '-' }}</span></div>
                                <div>Satuan: <span class="item-satuan">{{ $item->stock->satuan ?? '-' }}</span></div>
                                <div>Type: <span class="item-type">{{ $item->stock->type ?? '-' }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Submit Buttons --}}
            <div class="d-flex gap-1" style="justify-content:flex-end;padding-top:1.25rem;border-top:1px solid var(--border);margin-top:1.25rem">
                <a href="{{ route('work-orders.show', $workOrder->id) }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function updateItemInfo(select, idx) {
    const option = select.options[select.selectedIndex];
    const infoDiv = document.getElementById(`item-info-${idx}`);
    
    if (option.value) {
        const kode = option.getAttribute('data-kode');
        const satuan = option.getAttribute('data-satuan');
        const type = option.getAttribute('data-type');
        
        infoDiv.innerHTML = `
            <div>Kode: <span class="item-kode">${kode}</span></div>
            <div>Satuan: <span class="item-satuan">${satuan}</span></div>
            <div>Type: <span class="item-type">${type || '-'}</span></div>
        `;
    }
}
</script>
@endpush
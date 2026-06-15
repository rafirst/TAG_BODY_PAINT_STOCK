@extends('layouts.app')

@section('title', 'Edit Pengembalian Barang')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Edit Pengembalian</h1>
        <p class="page-title-sub">Update data pengembalian barang</p>
    </div>
    <a href="{{ route('returns.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:720px">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-pencil" style="color:var(--red);margin-right:.5rem"></i>Form Edit Pengembalian Barang
        </span>
    </div>
    <div class="panel-body">
        <form action="{{ route('returns.update', $return) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Global Error Display --}}
            @if ($errors->any())
                <div style="padding: 1rem; background: #8b2c2c; border: 1px solid #c41e3a; border-radius: 8px; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                        <i class="bi bi-exclamation-circle-fill" style="font-size: 18px; color: #ff4757; flex-shrink: 0; margin-top: 2px;"></i>
                        <div>
                            <strong style="color: #ff6b7a; display: block; margin-bottom: 0.5rem;">Validasi Gagal</strong>
                            <ul style="margin: 0; padding-left: 1.25rem; color: #ff9aa2; font-size: 14px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="form-grid">

                <div class="form-group form-full">
                    <label class="form-label">Pilih No Work Order <span class="req">*</span></label>
                    <select name="stock_out_id" id="wo-select"
                        class="form-control {{ $errors->has('stock_out_id') ? 'is-invalid' : '' }}"
                        onchange="updateWoInfo(this)">
                        <option value="">-- Pilih Work Order --</option>
                        @foreach($stockOuts as $wo)
                            <option value="{{ $wo->id }}"
                                data-konsumen="{{ $wo->nama_konsumen }}"
                                data-kendaraan="{{ $wo->jenis_kendaraan }}"
                                data-plat="{{ $wo->plat_nomor }}"
                                data-barang="{{ $wo->stock->nama_barang ?? '-' }}"
                                data-kode="{{ $wo->stock->kode_barang ?? '-' }}"
                                @selected(old('stock_out_id', $return->stock_out_id) == $wo->id)>
                                {{ $wo->no_work_order }} — {{ $wo->nama_konsumen }}
                            </option>
                        @endforeach
                    </select>
                    @error('stock_out_id')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror

                    {{-- WO info panel --}}
                    <div id="wo-info" style="display:none;margin-top:.75rem;padding:.75rem;background:var(--black-3);border:1px solid var(--border);border-radius:var(--radius);font-size:12px">
                        <div style="margin-bottom: 0.5rem;">
                            <span class="text-dim">Konsumen:</span>
                            <span class="text-white fw-bold" id="wo-konsumen"></span>
                        </div>
                        <div style="margin-bottom: 0.5rem;">
                            <span class="text-dim">Kendaraan:</span>
                            <span class="text-white" id="wo-kendaraan"></span>
                            <span class="text-dim" style="margin-left: 0.5rem;">(</span><span class="text-white" id="wo-plat"></span><span class="text-dim">)</span>
                        </div>
                        <div>
                            <span class="text-dim">Barang:</span>
                            <span class="text-white" id="wo-barang"></span>
                            <span class="badge badge-silver" id="wo-kode" style="margin-left:.25rem"></span>
                        </div>
                    </div>
                </div>


                <div class="form-group">
                    <label class="form-label">Sisa Berat <span class="req">*</span></label>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="number" name="sisa_berat" value="{{ old('sisa_berat', $return->sisa_berat) }}"
                            class="form-control {{ $errors->has('sisa_berat') ? 'is-invalid' : '' }}"
                            min="0.01" step="0.01" placeholder="0.00"
                            style="flex: 1;">
                        <select name="satuan_berat" 
                            class="form-control {{ $errors->has('satuan_berat') ? 'is-invalid' : '' }}"
                            style="flex: 0 0 120px;">
                            <option value="kg" @selected(old('satuan_berat', $return->satuan_berat) === 'kg')>kg</option>
                            <option value="g" @selected(old('satuan_berat', $return->satuan_berat) === 'g')>Gram</option>
                            <option value="mg" @selected(old('satuan_berat', $return->satuan_berat) === 'mg')>mg</option>
                        </select>
                    </div>
                    @error('sisa_berat')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    @error('satuan_berat')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    <span class="form-hint">Berat sisa barang yang dikembalikan ke gudang</span>
                </div>

                <div class="form-group">
                    {{-- Spacer, agar bisa ada field lain di sini nanti --}}
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Foto Bukti Pengembalian</label>
                    <label class="upload-zone" for="foto-input">
                        <input type="file" name="foto" id="foto-input" accept="image/*" onchange="previewFoto(this)">
                        <i class="bi bi-camera" id="foto-icon"></i>
                        <p id="foto-text">Klik untuk upload foto bukti<br><span style="color:var(--silver-3)">JPG, PNG — maks 5MB</span></p>
                        <img id="foto-preview" src="" style="display:none;max-height:120px;border-radius:4px;margin-top:.5rem">
                    </label>
                    @if($return->foto)
                        <small style="display: block; margin-top: 0.5rem; color: var(--silver-3);">
                            <i class="bi bi-check-circle" style="color: #27ae60;"></i> Foto tersimpan
                        </small>
                    @endif
                    @error('foto')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-1" style="justify-content:flex-end;padding-top:1.25rem;border-top:1px solid var(--border);margin-top:1.25rem">
                <a href="{{ route('returns.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Perbarui Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function updateWoInfo(select) {
    const opt  = select.options[select.selectedIndex];
    const info = document.getElementById('wo-info');
    if (opt.value) {
        document.getElementById('wo-konsumen').textContent = opt.dataset.konsumen;
        document.getElementById('wo-kendaraan').textContent = opt.dataset.kendaraan;
        document.getElementById('wo-plat').textContent = opt.dataset.plat;
        document.getElementById('wo-barang').textContent   = opt.dataset.barang;
        document.getElementById('wo-kode').textContent     = opt.dataset.kode;
        info.style.display = 'block';
    } else {
        info.style.display = 'none';
    }
}

function previewFoto(input) {
    const preview = document.getElementById('foto-preview');
    const icon    = document.getElementById('foto-icon');
    const text    = document.getElementById('foto-text');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
            icon.style.display = 'none';
            text.textContent = input.files[0].name;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('wo-select');
    if (sel.value) updateWoInfo(sel);
});
</script>
@endpush

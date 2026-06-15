@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Master Data</div>
        <h1 class="page-title">Edit Barang</h1>
        <p class="page-title-sub">Perbarui informasi barang <strong style="color:var(--red)">{{ $stock->kode_barang }}</strong></p>
    </div>
    <a href="{{ route('stocks.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:640px">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-pencil-square" style="color:var(--red);margin-right:.5rem"></i>Edit: {{ $stock->nama_barang }}</span>
    </div>
    <div class="panel-body">
        <form action="{{ route('stocks.update', $stock) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Kode Barang <span class="req">*</span></label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $stock->kode_barang) }}"
                        class="form-control {{ $errors->has('kode_barang') ? 'is-invalid' : '' }}">
                    @error('kode_barang')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Satuan <span class="req">*</span></label>
                    <select name="satuan" class="form-control {{ $errors->has('satuan') ? 'is-invalid' : '' }}">
                        @foreach(['pcs','liter','kg','set','botol','kaleng','meter','roll'] as $s)
                            <option value="{{ $s }}" {{ old('satuan', $stock->satuan) == $s ? 'selected' : '' }}>{{ strtoupper($s) }}</option>
                        @endforeach
                    </select>
                    @error('satuan')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Type Material <span class="req">*</span></label>
                    <select name="type" class="form-control {{ $errors->has('type') ? 'is-invalid' : '' }}">
                        <option value="Paint" {{ old('type', $stock->type) === 'Paint' ? 'selected' : '' }}>Paint</option>
                        <option value="Non Paint" {{ old('type', $stock->type) === 'Non Paint' ? 'selected' : '' }}>Non Paint</option>
                    </select>
                    @error('type')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Nama Barang <span class="req">*</span></label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $stock->nama_barang) }}"
                        class="form-control {{ $errors->has('nama_barang') ? 'is-invalid' : '' }}">
                    @error('nama_barang')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Berat & Satuan</label>
                    <div style="display: flex; gap: 0.75rem;">
                        <input type="number" name="berat_total" value="{{ old('berat_total', $stock->berat_total) }}"
                            class="form-control {{ $errors->has('berat_total') ? 'is-invalid' : '' }}"
                            min="0.01" step="0.01" placeholder="0.00" style="flex: 1;">
                        <select name="satuan_berat" class="form-control {{ $errors->has('satuan_berat') ? 'is-invalid' : '' }}" style="flex: 0 0 100px;">
                            <option value="kg" {{ old('satuan_berat', $stock->satuan_berat ?? 'kg') === 'kg' ? 'selected' : '' }}>kg</option>
                            <option value="g" {{ old('satuan_berat', $stock->satuan_berat ?? 'kg') === 'g' ? 'selected' : '' }}>g</option>
                            <option value="mg" {{ old('satuan_berat', $stock->satuan_berat ?? 'kg') === 'mg' ? 'selected' : '' }}>mg</option>
                            <option value="liter" {{ old('satuan_berat', $stock->satuan_berat ?? 'kg') === 'liter' ? 'selected' : '' }}>liter</option>
                            <option value="ml" {{ old('satuan_berat', $stock->satuan_berat ?? 'kg') === 'ml' ? 'selected' : '' }}>ml</option>
                            <option value="ton" {{ old('satuan_berat', $stock->satuan_berat ?? 'kg') === 'ton' ? 'selected' : '' }}>ton</option>
                            <option value="lb" {{ old('satuan_berat', $stock->satuan_berat ?? 'kg') === 'lb' ? 'selected' : '' }}>lb</option>
                            <option value="oz" {{ old('satuan_berat', $stock->satuan_berat ?? 'kg') === 'oz' ? 'selected' : '' }}>oz</option>
                        </select>
                    </div>
                    @error('berat_total')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    @error('satuan_berat')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Foto Barang</label>
                    @if($stock->foto)
                        <div style="margin-bottom:.75rem;display:flex;align-items:center;gap:.75rem">
                            <img src="{{ asset('storage/' . $stock->foto) }}" alt="foto"
                                style="width:64px;height:64px;object-fit:cover;border-radius:4px;border:1px solid var(--border-2)">
                            <span class="text-dim" style="font-size:12px">Foto saat ini. Upload baru untuk mengganti.</span>
                        </div>
                    @endif
                    <label class="upload-zone" for="foto-input">
                        <input type="file" name="foto" id="foto-input" accept="image/*" onchange="previewFoto(this)">
                        <i class="bi bi-camera" id="foto-icon"></i>
                        <p id="foto-text">Klik untuk upload foto baru (opsional)</p>
                        <img id="foto-preview" src="" style="display:none;max-height:120px;border-radius:4px;margin-top:.5rem">
                    </label>
                    @error('foto')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-1 mt-2" style="justify-content:flex-end;padding-top:1.25rem;border-top:1px solid var(--border);margin-top:1.25rem">
                <a href="{{ route('stocks.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Update Barang
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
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
</script>
@endpush
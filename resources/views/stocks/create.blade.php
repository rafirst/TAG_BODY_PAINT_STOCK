@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Master Data</div>
        <h1 class="page-title">Tambah Barang Baru</h1>
        <p class="page-title-sub">Daftarkan jenis barang baru ke sistem inventaris</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('stocks.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:640px">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-plus-square" style="color:var(--red);margin-right:.5rem"></i>Form Barang Baru</span>
    </div>
    <div class="panel-body">
        <form action="{{ route('stocks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Kode Barang <span class="req">*</span></label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang') }}"
                        class="form-control {{ $errors->has('kode_barang') ? 'is-invalid' : '' }}"
                        placeholder="Contoh: TOY-OIL-001">
                    @error('kode_barang')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    <span class="form-hint">Kode unik, tidak bisa diubah setelah ada transaksi</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Satuan <span class="req">*</span></label>
                    <select name="satuan" class="form-control {{ $errors->has('satuan') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Satuan --</option>
                        @foreach(['pcs','liter','kg','set','botol','kaleng','meter','roll'] as $s)
                            <option value="{{ $s }}" {{ old('satuan') == $s ? 'selected' : '' }}>{{ strtoupper($s) }}</option>
                        @endforeach
                    </select>
                    @error('satuan')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Nama Barang <span class="req">*</span></label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                        class="form-control {{ $errors->has('nama_barang') ? 'is-invalid' : '' }}"
                        placeholder="Contoh: Oli Mesin Toyota 10W-40">
                    @error('nama_barang')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Foto Barang</label>
                    <label class="upload-zone" for="foto-input">
                        <input type="file" name="foto" id="foto-input" accept="image/*"
                            onchange="previewFoto(this)">
                        <i class="bi bi-camera" id="foto-icon"></i>
                        <p id="foto-text">Klik untuk upload foto barang<br><span style="color:var(--silver-3)">JPG, PNG — maks 2MB</span></p>
                        <img id="foto-preview" src="" alt="" style="display:none;max-height:120px;border-radius:4px;margin-top:.5rem">
                    </label>
                    @error('foto')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-1 mt-2" style="justify-content:flex-end;padding-top:1.25rem;border-top:1px solid var(--border);margin-top:1.25rem">
                <a href="{{ route('stocks.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Barang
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
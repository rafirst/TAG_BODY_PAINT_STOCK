@extends('layouts.app')

@section('title', 'Edit Barang Masuk')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Edit Barang Masuk</h1>
        <p class="page-title-sub">Invoice: <strong style="color:var(--red)">{{ $stockIn->no_invoice }}</strong></p>
    </div>
    <a href="{{ route('stock-ins.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:720px">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-pencil" style="color:var(--red);margin-right:.5rem"></i>Edit Transaksi Masuk</span>
    </div>
    <div class="panel-body">
        <form action="{{ route('stock-ins.update', $stockIn) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">No Invoice <span class="req">*</span></label>
                    <input type="text" name="no_invoice" value="{{ old('no_invoice', $stockIn->no_invoice) }}"
                        class="form-control {{ $errors->has('no_invoice') ? 'is-invalid' : '' }}">
                    @error('no_invoice')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Pilih Barang <span class="req">*</span></label>
                    <select name="stock_id" class="form-control {{ $errors->has('stock_id') ? 'is-invalid' : '' }}">
                        @foreach($stocks as $stock)
                            <option value="{{ $stock->id }}" {{ old('stock_id', $stockIn->stock_id) == $stock->id ? 'selected' : '' }}>
                                [{{ $stock->kode_barang }}] {{ $stock->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    @error('stock_id')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Jumlah <span class="req">*</span></label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $stockIn->jumlah) }}"
                        class="form-control {{ $errors->has('jumlah') ? 'is-invalid' : '' }}" min="1">
                    @error('jumlah')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Berat</label>
                    <div style="display: flex; gap: 0.75rem;">
                        <input type="number" name="berat" value="{{ old('berat', $stockIn->berat) }}"
                            class="form-control {{ $errors->has('berat') ? 'is-invalid' : '' }}"
                            min="0.01" step="0.01" placeholder="0.00" style="flex: 1;">
                        <select name="satuan_berat" class="form-control {{ $errors->has('satuan_berat') ? 'is-invalid' : '' }}" style="flex: 0 0 100px;">
                            <option value="kg" {{ old('satuan_berat', $stockIn->satuan_berat) === 'kg' ? 'selected' : 'selected' }}>kg</option>
                            <option value="g" {{ old('satuan_berat', $stockIn->satuan_berat) === 'g' ? 'selected' : '' }}>g</option>
                            <option value="mg" {{ old('satuan_berat', $stockIn->satuan_berat) === 'mg' ? 'selected' : '' }}>mg</option>
                            <option value="liter" {{ old('satuan_berat', $stockIn->satuan_berat) === 'liter' ? 'selected' : '' }}>liter</option>
                            <option value="ml" {{ old('satuan_berat', $stockIn->satuan_berat) === 'ml' ? 'selected' : '' }}>ml</option>
                            <option value="ton" {{ old('satuan_berat', $stockIn->satuan_berat) === 'ton' ? 'selected' : '' }}>ton</option>
                            <option value="lb" {{ old('satuan_berat', $stockIn->satuan_berat) === 'lb' ? 'selected' : '' }}>lb</option>
                            <option value="oz" {{ old('satuan_berat', $stockIn->satuan_berat) === 'oz' ? 'selected' : '' }}>oz</option>
                        </select>
                    </div>
                    @error('berat')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    @error('satuan_berat')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Foto Barang</label>
                    @if($stockIn->foto)
                        <div style="margin-bottom:.75rem;display:flex;align-items:center;gap:.75rem">
                            <img src="{{ asset('storage/' . $stockIn->foto) }}" alt="foto"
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

            <div class="d-flex gap-1" style="justify-content:flex-end;padding-top:1.25rem;border-top:1px solid var(--border);margin-top:1.25rem">
                <a href="{{ route('stock-ins.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Update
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

@extends('layouts.app')

@section('title', 'Catat Barang Masuk')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Catat Barang Masuk</h1>
        <p class="page-title-sub">Input penerimaan stok baru dari supplier atau daftarkan barang baru</p>
    </div>
    <a href="{{ route('stock-ins.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:720px">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-box-arrow-in-down" style="color:var(--red);margin-right:.5rem"></i>
            Form Barang Masuk
        </span>
    </div>
    <div class="panel-body">
        <form action="{{ route('stock-ins.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- Toggle: Barang Existing atau Barang Baru --}}
            <div style="display:flex;gap:1rem;margin-bottom:1.5rem;padding-bottom:1.5rem;border-bottom:1px solid var(--border)">
                <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;flex:1">
                    <input type="radio" name="is_new_stock" value="0" checked onchange="toggleStockMode()">
                    <span>Pilih Barang Existing</span>
                </label>
                <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;flex:1">
                    <input type="radio" name="is_new_stock" value="1" onchange="toggleStockMode()">
                    <span>Daftarkan Barang Baru</span>
                </label>
            </div>

            <div class="form-grid">
                {{-- MODE: Existing Stock --}}
                <div id="existing-stock-section">
                    <div class="form-group">
                        <label class="form-label">Pilih Barang <span class="req">*</span></label>
                        <select name="stock_id" id="stock_id" class="form-control {{ $errors->has('stock_id') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($stocks as $stock)
                                <option value="{{ $stock->id }}" {{ old('stock_id') == $stock->id ? 'selected' : '' }}>
                                    [{{ $stock->kode_barang }}] {{ $stock->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                        @error('stock_id')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- MODE: New Stock --}}
                <div id="new-stock-section" style="display:none">
                    <div class="form-group">
                        <label class="form-label">Kode Barang <span class="req">*</span></label>
                        <input type="text" name="kode_barang" value="{{ old('kode_barang') }}"
                            class="form-control {{ $errors->has('kode_barang') ? 'is-invalid' : '' }}"
                            placeholder="Contoh: TOY-OIL-001">
                        @error('kode_barang')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Barang <span class="req">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                            class="form-control {{ $errors->has('nama_barang') ? 'is-invalid' : '' }}"
                            placeholder="Contoh: Oli Mesin Toyota 10W-40">
                        @error('nama_barang')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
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

                    <div class="form-group">
                        <label class="form-label">Type Material <span class="req">*</span></label>
                        <select name="type" class="form-control {{ $errors->has('type') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Type --</option>
                            <option value="Paint" {{ old('type') == 'Paint' ? 'selected' : '' }}>Paint</option>
                            <option value="Non Paint" {{ old('type') == 'Non Paint' ? 'selected' : '' }}>Non Paint</option>
                        </select>
                        @error('type')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Common fields (Invoice, Jumlah, Berat, Foto) --}}
                <div class="form-group">
                    <label class="form-label">No Invoice <span class="req">*</span></label>
                    <input type="text" name="no_invoice" value="{{ old('no_invoice') }}"
                        class="form-control {{ $errors->has('no_invoice') ? 'is-invalid' : '' }}"
                        placeholder="INV-2024-001">
                    @error('no_invoice')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Jumlah <span class="req">*</span></label>
                    <input type="number" name="jumlah" value="{{ old('jumlah') }}"
                        class="form-control {{ $errors->has('jumlah') ? 'is-invalid' : '' }}"
                        min="1" placeholder="0">
                    @error('jumlah')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
                

                <div class="form-group">
                    <label class="form-label">Berat</label>
                    <div style="display: flex; gap: 0.75rem;">
                        <input type="number" name="berat" value="{{ old('berat') }}"
                            class="form-control {{ $errors->has('berat') ? 'is-invalid' : '' }}"
                            min="0.01" step="0.01" placeholder="0.00" style="flex: 1;">
                        <select name="satuan_berat" class="form-control {{ $errors->has('satuan_berat') ? 'is-invalid' : '' }}" style="flex: 0 0 100px;">
                            <option value="kg" {{ old('satuan_berat') === 'kg' ? 'selected' : 'selected' }}>kg</option>
                            <option value="g" {{ old('satuan_berat') === 'g' ? 'selected' : '' }}>g</option>
                            <option value="mg" {{ old('satuan_berat') === 'mg' ? 'selected' : '' }}>mg</option>
                            <option value="liter" {{ old('satuan_berat') === 'liter' ? 'selected' : '' }}>liter</option>
                            <option value="ml" {{ old('satuan_berat') === 'ml' ? 'selected' : '' }}>ml</option>
                            <option value="ton" {{ old('satuan_berat') === 'ton' ? 'selected' : '' }}>ton</option>
                            <option value="lb" {{ old('satuan_berat') === 'lb' ? 'selected' : '' }}>lb</option>
                            <option value="oz" {{ old('satuan_berat') === 'oz' ? 'selected' : '' }}>oz</option>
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
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                        class="form-control {{ $errors->has('keterangan') ? 'is-invalid' : '' }}"
                        placeholder="Contoh: Barang dari supplier lokal, berkualitas premium">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    <span class="form-hint">Informasi tambahan tentang barang (opsional)</span>
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Dokumentasi (PDF)</label>
                    <input type="file" name="foto" id="foto-input"
                        class="form-control {{ $errors->has('foto') ? 'is-invalid' : '' }}"
                        accept=".pdf,application/pdf">
                    @error('foto')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    <small style="color:var(--silver-2); display:block; margin-top:0.5rem;">
                        📄 Format: PDF saja | Ukuran maks: 5MB
                    </small>
                    <div id="pdf-info" style="display:none;margin-top:1rem;padding:1rem;background:var(--black-3);border-radius:6px;border:1px solid var(--border);">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <div style="display:flex;align-items:center;gap:0.75rem;">
                                <i class="bi bi-file-pdf" style="font-size:24px;color:#e74c3c;"></i>
                                <div>
                                    <div class="fw-bold" id="pdf-name">-</div>
                                    <small style="color:var(--silver-2);" id="pdf-size">-</small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger" id="clear-pdf-btn" onclick="clearPdfInput()">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-1" style="justify-content:flex-end;padding-top:1.25rem;border-top:1px solid var(--border);margin-top:1.25rem">
                <a href="{{ route('stock-ins.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan & Update Stok
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function toggleStockMode() {
    const isNewStock = document.querySelector('input[name="is_new_stock"]:checked').value === '1';
    const existingSection = document.getElementById('existing-stock-section');
    const newSection = document.getElementById('new-stock-section');
    
    if (isNewStock) {
        existingSection.style.display = 'none';
        newSection.style.display = 'block';
        document.getElementById('stock_id').removeAttribute('required');
    } else {
        existingSection.style.display = 'block';
        newSection.style.display = 'none';
        document.getElementById('stock_id').setAttribute('required', 'required');
    }
}

// PDF upload handler
document.getElementById('foto-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const pdfInfo = document.getElementById('pdf-info');
    const pdfName = document.getElementById('pdf-name');
    const pdfSize = document.getElementById('pdf-size');
    
    if (!file) {
        pdfInfo.style.display = 'none';
        return;
    }
    
    // Validasi file type
    if (file.type !== 'application/pdf' && file.name.split('.').pop().toLowerCase() !== 'pdf') {
        alert('Hanya file PDF yang diperbolehkan!');
        e.target.value = '';
        pdfInfo.style.display = 'none';
        return;
    }
    
    // Validasi ukuran (5MB = 5242880 bytes)
    if (file.size > 5242880) {
        alert('Ukuran file maksimal 5MB!');
        e.target.value = '';
        pdfInfo.style.display = 'none';
        return;
    }
    
    // Show PDF info
    pdfInfo.style.display = 'block';
    pdfName.textContent = file.name;
    pdfSize.textContent = formatFileSize(file.size);
});

function formatFileSize(bytes) {
    const units = ['B', 'KB', 'MB'];
    let size = bytes;
    let unitIndex = 0;
    
    while (size >= 1024 && unitIndex < units.length - 1) {
        size /= 1024;
        unitIndex++;
    }
    
    return size.toFixed(2) + ' ' + units[unitIndex];
}

function clearPdfInput() {
    document.getElementById('foto-input').value = '';
    document.getElementById('pdf-info').style.display = 'none';
}
</script>
@endpush
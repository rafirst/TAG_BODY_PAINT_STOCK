@extends('layouts.app')

@section('title', 'Edit Work Order')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Edit Work Order</h1>
        <p class="page-title-sub">WO: <strong style="color:var(--red)">{{ $stockOut->no_work_order }}</strong></p>
    </div>
    <a href="{{ route('stock-outs.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:760px">
    <div class="panel-header">
        <span class="panel-title"><i class="bi bi-pencil" style="color:var(--red);margin-right:.5rem"></i>Edit WO</span>
    </div>
    <div class="panel-body">
        <form action="{{ route('stock-outs.update', $stockOut) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">No Work Order <span class="req">*</span></label>
                    <input type="text" name="no_work_order" value="{{ old('no_work_order', $stockOut->no_work_order) }}"
                        class="form-control {{ $errors->has('no_work_order') ? 'is-invalid' : '' }}">
                    @error('no_work_order')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Kendaraan <span class="req">*</span></label>
                    <input type="text" name="jenis_kendaraan" value="{{ old('jenis_kendaraan', $stockOut->jenis_kendaraan) }}"
                        class="form-control {{ $errors->has('jenis_kendaraan') ? 'is-invalid' : '' }}">
                    @error('jenis_kendaraan')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Nama Konsumen <span class="req">*</span></label>
                    <input type="text" name="nama_konsumen" value="{{ old('nama_konsumen', $stockOut->nama_konsumen) }}"
                        class="form-control {{ $errors->has('nama_konsumen') ? 'is-invalid' : '' }}">
                    @error('nama_konsumen')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Keterangan Kerusakan <span class="req">*</span></label>
                    <textarea name="keterangan_kerusakan"
                        class="form-control {{ $errors->has('keterangan_kerusakan') ? 'is-invalid' : '' }}">{{ old('keterangan_kerusakan', $stockOut->keterangan_kerusakan) }}</textarea>
                    @error('keterangan_kerusakan')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Keterangan Tambahan</label>
                    <textarea name="keterangan"
                        class="form-control {{ $errors->has('keterangan') ? 'is-invalid' : '' }}" placeholder="Catatan tambahan (opsional)">{{ old('keterangan', $stockOut->keterangan) }}</textarea>
                    @error('keterangan')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">No Polisi / Plat Nomor</label>
                    <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $stockOut->plat_nomor) }}"
                        class="form-control {{ $errors->has('plat_nomor') ? 'is-invalid' : '' }}"
                        placeholder="Contoh: B 1234 XYZ">
                    @error('plat_nomor')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Pilih Barang <span class="req">*</span></label>
                    <select name="stock_id" class="form-control {{ $errors->has('stock_id') ? 'is-invalid' : '' }}">
                        @foreach($stocks as $stock)
                            <option value="{{ $stock->id }}" {{ old('stock_id', $stockOut->stock_id) == $stock->id ? 'selected' : '' }}>
                                [{{ $stock->kode_barang }}] {{ $stock->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                    @error('stock_id')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Jumlah Keluar <span class="req">*</span></label>
                    <input type="number" name="jumlah_keluar" value="{{ old('jumlah_keluar', $stockOut->jumlah_keluar) }}"
                        class="form-control {{ $errors->has('jumlah_keluar') ? 'is-invalid' : '' }}" min="1">
                    @error('jumlah_keluar')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Berat Keluar</label>
                    <input type="number" name="berat_keluar" value="{{ old('berat_keluar', $stockOut->berat_keluar) }}"
                        class="form-control {{ $errors->has('berat_keluar') ? 'is-invalid' : '' }}" step="0.01" min="0" placeholder="0">
                    @error('berat_keluar')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Satuan Berat</label>
                    <select name="satuan_berat" class="form-control {{ $errors->has('satuan_berat') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Satuan --</option>
                        <option value="kg" {{ old('satuan_berat', $stockOut->satuan_berat) === 'kg' ? 'selected' : '' }}>Kg (Kilogram)</option>
                        <option value="g" {{ old('satuan_berat', $stockOut->satuan_berat) === 'g' ? 'selected' : '' }}>G (Gram)</option>
                        <option value="mg" {{ old('satuan_berat', $stockOut->satuan_berat) === 'mg' ? 'selected' : '' }}>Mg (Miligram)</option>
                        <option value="ton" {{ old('satuan_berat', $stockOut->satuan_berat) === 'ton' ? 'selected' : '' }}>Ton</option>
                        <option value="oz" {{ old('satuan_berat', $stockOut->satuan_berat) === 'oz' ? 'selected' : '' }}>Oz (Ounce)</option>
                        <option value="lb" {{ old('satuan_berat', $stockOut->satuan_berat) === 'lb' ? 'selected' : '' }}>Lb (Pound)</option>
                    </select>
                    @error('satuan_berat')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Kategori Pengerjaan</label>
                    <select name="kategori_pengerjaan" class="form-control {{ $errors->has('kategori_pengerjaan') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="ketok" {{ old('kategori_pengerjaan', $stockOut->kategori_pengerjaan) === 'ketok' ? 'selected' : '' }}>Ketok</option>
                        <option value="dempul" {{ old('kategori_pengerjaan', $stockOut->kategori_pengerjaan) === 'dempul' ? 'selected' : '' }}>Dempul</option>
                        <option value="cat" {{ old('kategori_pengerjaan', $stockOut->kategori_pengerjaan) === 'cat' ? 'selected' : '' }}>Cat</option>
                        <option value="poles" {{ old('kategori_pengerjaan', $stockOut->kategori_pengerjaan) === 'poles' ? 'selected' : '' }}>Poles</option>
                        <option value="b/p" {{ old('kategori_pengerjaan', $stockOut->kategori_pengerjaan) === 'b/p' ? 'selected' : '' }}>B/P (Body Parts)</option>
                        <option value="finishing" {{ old('kategori_pengerjaan', $stockOut->kategori_pengerjaan) === 'finishing' ? 'selected' : '' }}>Finishing</option>
                    </select>
                    @error('kategori_pengerjaan')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Update Dokumentasi (PDF)</label>
                    <input type="file" name="foto" id="foto-input"
                        class="form-control {{ $errors->has('foto') ? 'is-invalid' : '' }}"
                        accept=".pdf,application/pdf">
                    @error('foto')
                        <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    <small style="color:var(--silver-2); display:block; margin-top:0.5rem;">
                        📄 Format: PDF saja | Ukuran maks: 10MB
                    </small>
                    @if($stockOut->foto)
                    <div style="margin-top:.75rem;padding:.75rem;background:var(--black-3);border-radius:8px;border:1px solid var(--border)">
                        <p style="font-size:12px;color:var(--silver-3);margin:0 0 .5rem 0">Dokumen saat ini:</p>
                        <div style="display:flex;align-items:center;gap:0.75rem;">
                            <i class="bi bi-file-pdf" style="font-size:24px;color:#e74c3c;"></i>
                            <div>
                                <small style="font-weight:500;">{{ basename($stockOut->foto) }}</small><br>
                                <small style="color:var(--silver-2);">
                                    <a href="{{ asset('storage/' . $stockOut->foto) }}" target="_blank" class="link-light">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </small>
                            </div>
                        </div>
                    </div>
                    @endif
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
                <a href="{{ route('stock-outs.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Update WO
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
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
    
    // Validasi ukuran (10MB = 10485760 bytes)
    if (file.size > 10485760) {
        alert('Ukuran file maksimal 10MB!');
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
@extends('layouts.app')

@section('title', 'Catat Pengembalian')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Catat Pengembalian</h1>
        <p class="page-title-sub">Input sisa barang yang dikembalikan dari servis</p>
    </div>
    <a href="{{ route('returns.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:720px">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-arrow-counterclockwise" style="color:var(--red);margin-right:.5rem"></i>Form Pengembalian Barang
        </span>
    </div>
    <div class="panel-body">
        <form action="{{ route('returns.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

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
                    
                    {{-- Search & Select Row --}}
                    <div style="display: flex; gap: 0.5rem; align-items: flex-start;">
                        {{-- Search Bar --}}
                        <div style="position: relative; flex: 0 0 220px;">
                            <input type="text" id="wo-search" placeholder="Cari No WO, konsumen, barang..."
                                class="form-control" 
                                style="padding-left: 2.5rem;"
                                autocomplete="off">
                            <i class="bi bi-search" style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: var(--silver-2); font-size: 14px;"></i>
                        </div>

                        {{-- Select Dropdown --}}
                        <select name="stock_out_id" id="wo-select"
                            class="form-control {{ $errors->has('stock_out_id') ? 'is-invalid' : '' }}"
                            onchange="updateWoInfo(this)"
                            style="flex: 1;">
                            <option value="">-- Pilih Work Order --</option>
                            @foreach($stockOuts as $wo)
                                <option value="{{ $wo->id }}"
                                    data-konsumen="{{ $wo->nama_konsumen }}"
                                    data-kendaraan="{{ $wo->jenis_kendaraan }}"
                                    data-plat="{{ $wo->plat_nomor }}"
                                    data-barang="{{ $wo->stock->nama_barang ?? '-' }}"
                                    data-kode="{{ $wo->stock->kode_barang ?? '-' }}"
                                    data-berat-keluar="{{ number_format($wo->berat_keluar ?? 0, 2) }}"
                                    data-satuan-berat="{{ $wo->satuan_berat ?? 'kg' }}"
                                    data-search-text="{{ strtolower($wo->no_work_order.' '.$wo->nama_konsumen.' '.$wo->stock->nama_barang) }}"
                                    {{ old('stock_out_id') == $wo->id ? 'selected' : '' }}>
                                    {{ $wo->no_work_order }} — {{ $wo->nama_konsumen }} ({{ $wo->stock->nama_barang ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Result Info --}}
                    <span id="search-results" style="font-size: 12px; color: var(--silver-2); margin-top: 0.5rem; display: block;">
                        Tersedia {{ $stockOuts->count() }} work order
                    </span>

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
                        <div style="margin-bottom: 0.5rem;">
                            <span class="text-dim">Barang:</span>
                            <span class="text-white" id="wo-barang"></span>
                            <span class="badge badge-silver" id="wo-kode" style="margin-left:.25rem"></span>
                        </div>
                        <div>
                            <span class="text-dim">Berat Dipakai:</span>
                            <span class="font-display fw-bold" style="color:#3498db" id="wo-berat"></span>
                        </div>
                    </div>
                </div>


                <div class="form-group">
                    <label class="form-label">Sisa Berat <span class="req">*</span></label>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="number" name="sisa_berat" value="{{ old('sisa_berat') }}"
                            class="form-control {{ $errors->has('sisa_berat') ? 'is-invalid' : '' }}"
                            min="0.01" step="0.01" placeholder="0.00"
                            style="flex: 1;">
                        <select name="satuan_berat" 
                            class="form-control {{ $errors->has('satuan_berat') ? 'is-invalid' : '' }}"
                            style="flex: 0 0 120px;">
                            <option value="kg" @selected(old('satuan_berat', 'kg') === 'kg')>kg</option>
                            <option value="g" @selected(old('satuan_berat') === 'g')>Gram</option>
                            <option value="mg" @selected(old('satuan_berat') === 'mg')>mg</option>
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
                <a href="{{ route('returns.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Pengembalian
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
        document.getElementById('wo-berat').textContent    = opt.dataset.beratKeluar + ' ' + opt.dataset.satuanBerat;
        info.style.display = 'block';
    } else {
        info.style.display = 'none';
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

// Search functionality
function setupSearchFilter() {
    const searchInput = document.getElementById('wo-search');
    const woSelect = document.getElementById('wo-select');
    const searchResults = document.getElementById('search-results');
    const allOptions = Array.from(woSelect.options).slice(1); // Skip placeholder

    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        let visibleCount = 0;
        let hasMatch = false;

        allOptions.forEach(option => {
            const searchText = option.dataset.searchText || '';
            const matches = searchTerm === '' || searchText.includes(searchTerm);
            option.style.display = matches ? '' : 'none';
            if (matches) visibleCount++;
            if (matches && searchTerm !== '') hasMatch = true;
        });

        // Update result text
        if (searchTerm === '') {
            searchResults.textContent = `Tersedia ${allOptions.length} work order`;
            searchResults.style.color = 'var(--silver-2)';
        } else {
            searchResults.textContent = visibleCount > 0 
                ? `Ditemukan ${visibleCount} work order` 
                : 'Tidak ada work order yang cocok';
            searchResults.style.color = visibleCount > 0 ? '#10b981' : '#ef4444';
        }
    });

    // Clear search on select change
    woSelect.addEventListener('change', () => {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input'));
    });
}

document.addEventListener('DOMContentLoaded', () => {
    setupSearchFilter();
    const sel = document.getElementById('wo-select');
    if (sel.value) updateWoInfo(sel);
});
</script>
@endpush
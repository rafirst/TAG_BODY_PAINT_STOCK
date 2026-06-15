@extends('layouts.app')

@section('title', 'Buat Work Order')

@section('content')

<div class="page-header">
    <div class="page-title-wrap">
        <div class="page-eyebrow">Transaksi</div>
        <h1 class="page-title">Buat Work Order</h1>
        <p class="page-title-sub">Catat penggunaan barang untuk servis kendaraan konsumen</p>
    </div>
    <a href="{{ route('stock-outs.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="stripe-accent"></div>

<div class="panel" style="max-width:760px">
    <div class="panel-header">
        <span class="panel-title">
            <i class="bi bi-tools" style="color:var(--red);margin-right:.5rem"></i>Form Work Order
        </span>
    </div>
    <div class="panel-body">
        {{-- Display global validation errors --}}
        @if ($errors->any())
            <div style="padding: 1rem; background: rgba(244, 67, 54, 0.15); border: 1px solid #F44336; border-radius: 6px; margin-bottom: 1.5rem;">
                <div style="color: #F44336; font-weight: bold; margin-bottom: 0.5rem;">
                    <i class="bi bi-exclamation-circle"></i> Ada kesalahan dalam form:
                </div>
                <ul style="margin: 0; padding-left: 1.5rem; font-size: 12px; color: #F44336;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('work-orders.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Section: WO Info --}}
            <div style="margin-bottom:1.25rem">
                <div class="sidebar-label" style="padding:0;margin-bottom:.75rem;font-size:9px;letter-spacing:3px;color:var(--silver-3)">
                    ── INFORMASI WORK ORDER
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">No Work Order <span class="req">*</span></label>
                        <input type="text" name="no_work_order" value="{{ old('no_work_order') }}"
                            class="form-control {{ $errors->has('no_work_order') ? 'is-invalid' : '' }}"
                            placeholder="WO-2024-001">
                        @error('no_work_order')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Kendaraan <span class="req">*</span></label>
                        <select name="jenis_kendaraan"
                            class="form-control {{ $errors->has('jenis_kendaraan') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Jenis Kendaraan --</option>
                            @foreach(App\Enums\VehicleType::cases() as $vehicleType)
                                <option value="{{ $vehicleType->value }}" 
                                    {{ old('jenis_kendaraan') === $vehicleType->value ? 'selected' : '' }}>
                                    {{ $vehicleType->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_kendaraan')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">No Polisi / Plat Nomor</label>
                        <input type="text" name="plat_nomor" value="{{ old('plat_nomor') }}"
                            class="form-control {{ $errors->has('plat_nomor') ? 'is-invalid' : '' }}"
                            placeholder="Contoh: B 1234 XYZ">
                        @error('plat_nomor')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form-full">
                        <label class="form-label">Nama Konsumen <span class="req">*</span></label>
                        <input type="text" name="nama_konsumen" value="{{ old('nama_konsumen') }}"
                            class="form-control {{ $errors->has('nama_konsumen') ? 'is-invalid' : '' }}"
                            placeholder="Nama lengkap konsumen">
                        @error('nama_konsumen')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form-full">
                        <label class="form-label">Keterangan Kerusakan <span class="req">*</span></label>
                        <textarea name="keterangan_kerusakan"
                            class="form-control {{ $errors->has('keterangan_kerusakan') ? 'is-invalid' : '' }}"
                            placeholder="Jelaskan keluhan / kerusakan yang ditangani...">{{ old('keterangan_kerusakan') }}</textarea>
                        @error('keterangan_kerusakan')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form-full">
                        <label class="form-label">Keterangan Tambahan</label>
                        <textarea name="keterangan"
                            class="form-control {{ $errors->has('keterangan') ? 'is-invalid' : '' }}"
                            placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <hr style="border:none;border-top:1px solid var(--border);margin:1.25rem 0">

            {{-- Section: Barang --}}
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <div class="sidebar-label" style="padding:0;font-size:9px;letter-spacing:3px;color:var(--silver-3)">
                        ── PENGGUNAAN BARANG
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addBarangItem()" style="margin: 0;">
                        <i class="bi bi-plus-lg"></i> Tambah Barang
                    </button>
                </div>

                <div id="barang-items-container">
                    {{-- First Item (Template) --}}
                    <div class="barang-item" style="padding: 1rem; background: var(--black-2); border-radius: 6px; margin-bottom: 1rem; border: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <span class="item-number" style="font-weight: bold; color: var(--silver-2);">Item 1</span>
                            <button type="button" class="btn btn-danger btn-sm btn-icon remove-barang-btn" onclick="removeBarangItem(this)" style="display: none;">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Pilih Barang <span class="req">*</span></label>
                                <select name="items[0][stock_id]" class="form-control stock-select {{ $errors->has('items.0.stock_id') ? 'is-invalid' : '' }}" onchange="updateStokInfo(this)">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($stocks as $stock)
                                        <option value="{{ $stock->id }}"
                                            data-stok="{{ $stock->stok_saat_ini }}"
                                            data-satuan="{{ $stock->satuan }}"
                                            data-type="{{ $stock->type }}"
                                            data-berat-total="{{ $stock->formatted_berat_total }}"
                                            {{ old('items.0.stock_id') == $stock->id ? 'selected' : '' }}>
                                            [{{ $stock->kode_barang }}] {{ $stock->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('items.0.stock_id')
                                    <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                                <div class="stok-info" style="display:none;margin-top:.4rem">
                                    <span class="badge badge-green">
                                        Stok tersedia: <strong class="stok-val">0</strong> <span class="stok-satuan"></span>
                                    </span>
                                </div>
                                <div class="berat-info" style="display:none;margin-top:.4rem">
                                    <span class="badge" style="background-color:var(--orange)">
                                        Berat tersedia: <strong class="berat-val">0</strong>
                                    </span>
                                </div>
                                <div class="type-info" style="display:none;margin-top:.4rem">
                                    <span class="badge" style="background-color:var(--blue)">
                                        Type: <strong class="type-val">-</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Kategori Pengerjaan <span class="req">*</span></label>
                                <select name="items[0][kategori_pengerjaan]" class="form-control {{ $errors->has('items.0.kategori_pengerjaan') ? 'is-invalid' : '' }}">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="ketok" {{ old('items.0.kategori_pengerjaan') === 'ketok' ? 'selected' : '' }}>Ketok</option>
                                    <option value="dempul" {{ old('items.0.kategori_pengerjaan') === 'dempul' ? 'selected' : '' }}>Dempul</option>
                                    <option value="cat" {{ old('items.0.kategori_pengerjaan') === 'cat' ? 'selected' : '' }}>Cat</option>
                                    <option value="poles" {{ old('items.0.kategori_pengerjaan') === 'poles' ? 'selected' : '' }}>Poles</option>
                                    <option value="b/p" {{ old('items.0.kategori_pengerjaan') === 'b/p' ? 'selected' : '' }}>B/P (Body Parts)</option>
                                    <option value="finishing" {{ old('items.0.kategori_pengerjaan') === 'finishing' ? 'selected' : '' }}>Finishing</option>
                                </select>
                                @error('items.0.kategori_pengerjaan')
                                    <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Jumlah Keluar <span class="req">*</span></label>
                                <input type="number" name="items[0][jumlah_keluar]" class="form-control {{ $errors->has('items.0.jumlah_keluar') ? 'is-invalid' : '' }}" value="{{ old('items.0.jumlah_keluar') }}" min="1" placeholder="0">
                                @error('items.0.jumlah_keluar')
                                    <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Berat Keluar</label>
                                <input type="number" name="items[0][berat_keluar]" class="form-control" value="{{ old('items.0.berat_keluar') }}" step="0.01" min="0" placeholder="0">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Satuan Berat</label>
                                <select name="items[0][satuan_berat]" class="form-control">
                                    <option value="">-- Pilih Satuan --</option>
                                    <option value="kg" {{ old('items.0.satuan_berat') === 'kg' ? 'selected' : '' }}>Kg (Kilogram)</option>
                                    <option value="g" {{ old('items.0.satuan_berat') === 'g' ? 'selected' : '' }}>G (Gram)</option>
                                    <option value="mg" {{ old('items.0.satuan_berat') === 'mg' ? 'selected' : '' }}>Mg (Miligram)</option>
                                    <option value="ton" {{ old('items.0.satuan_berat') === 'ton' ? 'selected' : '' }}>Ton</option>
                                    <option value="oz" {{ old('items.0.satuan_berat') === 'oz' ? 'selected' : '' }}>Oz (Ounce)</option>
                                    <option value="lb" {{ old('items.0.satuan_berat') === 'lb' ? 'selected' : '' }}>Lb (Pound)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section: Foto Dokumentasi --}}
            <hr style="border:none;border-top:1px solid var(--border);margin:1.25rem 0">
            <div>
                <div class="sidebar-label" style="padding:0;margin-bottom:.75rem;font-size:9px;letter-spacing:3px;color:var(--silver-3)">
                    ── DOKUMENTASI
                </div>
                <div class="form-group form-full">
                    <label class="form-label">Upload Dokumentasi (PDF)</label>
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
                <a href="{{ route('stock-outs.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Work Order
                </button>
            </div>

            
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
let itemCount = 1;
const stockOptionsHtml = `
    @foreach($stocks as $stock)
        <option value="{{ $stock->id }}"
            data-stok="{{ $stock->stok_saat_ini }}"
            data-satuan="{{ $stock->satuan }}"
            data-type="{{ $stock->type }}"
            data-berat-total="{{ $stock->formatted_berat_total }}">
            [{{ $stock->kode_barang }}] {{ $stock->nama_barang }}
        </option>
    @endforeach
`;

function addBarangItem() {
    const container = document.getElementById('barang-items-container');
    const newIndex = itemCount;
    
    const newItem = document.createElement('div');
    newItem.className = 'barang-item';
    newItem.style.cssText = 'padding: 1rem; background: var(--black-2); border-radius: 6px; margin-bottom: 1rem; border: 1px solid var(--border);';
    newItem.innerHTML = `
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <span class="item-number" style="font-weight: bold; color: var(--silver-2);">Item ${newIndex + 1}</span>
            <button type="button" class="btn btn-danger btn-sm btn-icon remove-barang-btn" onclick="removeBarangItem(this)">
                <i class="bi bi-trash3"></i>
            </button>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Pilih Barang <span class="req">*</span></label>
                <select name="items[${newIndex}][stock_id]" class="form-control stock-select" onchange="updateStokInfo(this)">
                    <option value="">-- Pilih Barang --</option>
                    ${stockOptionsHtml}
                </select>
                <div class="stok-info" style="display:none;margin-top:.4rem">
                    <span class="badge badge-green">
                        Stok tersedia: <strong class="stok-val">0</strong> <span class="stok-satuan"></span>
                    </span>
                </div>
                <div class="berat-info" style="display:none;margin-top:.4rem">
                    <span class="badge" style="background-color:var(--orange)">
                        Berat tersedia: <strong class="berat-val">0</strong>
                    </span>
                </div>
                <div class="type-info" style="display:none;margin-top:.4rem">
                    <span class="badge" style="background-color:var(--blue)">
                        Type: <strong class="type-val">-</strong>
                    </span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Kategori Pengerjaan <span class="req">*</span></label>
                <select name="items[${newIndex}][kategori_pengerjaan]" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="ketok">Ketok</option>
                    <option value="dempul">Dempul</option>
                    <option value="cat">Cat</option>
                    <option value="poles">Poles</option>
                    <option value="b/p">B/P (Body Parts)</option>
                    <option value="finishing">Finishing</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Jumlah Keluar <span class="req">*</span></label>
                <input type="number" name="items[${newIndex}][jumlah_keluar]" class="form-control" min="1" placeholder="0">
            </div>

            <div class="form-group">
                <label class="form-label">Berat Keluar</label>
                <input type="number" name="items[${newIndex}][berat_keluar]" class="form-control" step="0.01" min="0" placeholder="0">
            </div>

            <div class="form-group">
                <label class="form-label">Satuan Berat</label>
                <select name="items[${newIndex}][satuan_berat]" class="form-control">
                    <option value="">-- Pilih Satuan --</option>
                    <option value="kg">Kg (Kilogram)</option>
                    <option value="g">G (Gram)</option>
                    <option value="mg">Mg (Miligram)</option>
                    <option value="ton">Ton</option>
                    <option value="oz">Oz (Ounce)</option>
                    <option value="lb">Lb (Pound)</option>
                </select>
            </div>
        </div>
    `;
    
    container.appendChild(newItem);
    itemCount++;
    updateRemoveButtons();
}

function removeBarangItem(btn) {
    const item = btn.closest('.barang-item');
    item.remove();
    updateRemoveButtons();
    renumberItems();
}

function updateRemoveButtons() {
    const items = document.querySelectorAll('.barang-item');
    items.forEach((item) => {
        const btn = item.querySelector('.remove-barang-btn');
        btn.style.display = items.length > 1 ? 'block' : 'none';
    });
}

function renumberItems() {
    const items = document.querySelectorAll('.barang-item');
    items.forEach((item, idx) => {
        item.querySelector('.item-number').textContent = `Item ${idx + 1}`;
    });
}

function updateStokInfo(select) {
    const opt = select.options[select.selectedIndex];
    const item = select.closest('.barang-item');
    const info = item.querySelector('.stok-info');
    const val = item.querySelector('.stok-val');
    const satuan = item.querySelector('.stok-satuan');
    const beratInfo = item.querySelector('.berat-info');
    const beratVal = item.querySelector('.berat-val');
    const typeInfo = item.querySelector('.type-info');
    const typeVal = item.querySelector('.type-val');
    
    if (opt.value) {
        info.style.display = 'block';
        val.textContent = opt.dataset.stok;
        satuan.textContent = opt.dataset.satuan;
        info.querySelector('.badge').className = 'badge ' + (parseInt(opt.dataset.stok) <= 5 ? 'badge-warn' : 'badge-green');
        
        // Show berat info
        beratInfo.style.display = 'block';
        beratVal.textContent = opt.dataset.beratTotal;
        
        // Show type info
        typeInfo.style.display = 'block';
        typeVal.textContent = opt.dataset.type;
    } else {
        info.style.display = 'none';
        beratInfo.style.display = 'none';
        typeInfo.style.display = 'none';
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

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    updateRemoveButtons();
});
</script>
@endpush
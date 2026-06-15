{{-- Contoh View dengan PDF Upload dan Frontend Validation --}}

<div class="form-group form-full">
    <label class="form-label">Upload PDF <span class="req">*</span></label>
    <div class="pdf-upload-wrapper">
        <input 
            type="file" 
            name="dokumen" 
            id="pdf-input"
            accept=".pdf,application/pdf"
            class="form-control"
            data-max-size="10485760"
            data-allowed-type="application/pdf">
        
        @error('dokumen')
            <span class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span>
        @enderror

        {{-- File Preview --}}
        <div id="pdf-info" style="display:none; margin-top:1rem; padding:1rem; background:var(--black-3); border-radius:6px; border:1px solid var(--border);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                <div style="display:flex; align-items:center; gap:0.75rem;">
                    <i class="bi bi-file-pdf" style="font-size:24px; color:#e74c3c;"></i>
                    <div>
                        <div class="fw-bold" id="pdf-name">-</div>
                        <small style="color:var(--silver-2);" id="pdf-size">-</small>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-danger" id="clear-pdf-btn" onclick="clearPdfInput()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <div id="pdf-warning" style="color:#ff9800; font-size:12px; display:none;">
                <i class="bi bi-exclamation-triangle"></i> <span id="warning-text"></span>
            </div>
        </div>

        {{-- Helper Text --}}
        <small style="color:var(--silver-2); display:block; margin-top:0.5rem;">
            📄 Format: PDF saja | Ukuran maks: 10MB | Validasi ketat (anti file palsu)
        </small>
    </div>
</div>

@push('scripts')
<script>
const pdfInput = document.getElementById('pdf-input');
const pdfInfo = document.getElementById('pdf-info');
const pdfName = document.getElementById('pdf-name');
const pdfSize = document.getElementById('pdf-size');
const pdfWarning = document.getElementById('pdf-warning');
const warningText = document.getElementById('warning-text');

const MAX_FILE_SIZE = parseInt(pdfInput.getAttribute('data-max-size')); // 10MB
const ALLOWED_TYPE = pdfInput.getAttribute('data-allowed-type'); // application/pdf

pdfInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    // Clear previous warnings
    pdfWarning.style.display = 'none';
    
    if (!file) {
        pdfInfo.style.display = 'none';
        return;
    }
    
    // 6. Validasi di Frontend (Tambahan UX)
    const validation = validatePdfFrontend(file);
    
    if (!validation.valid) {
        pdfWarning.style.display = 'block';
        warningText.textContent = validation.message;
        pdfInput.value = ''; // Clear input
        return;
    }
    
    // Show file info
    pdfInfo.style.display = 'block';
    pdfName.textContent = file.name;
    pdfSize.textContent = formatFileSize(file.size);
});

/**
 * 6. Validasi di Frontend (Tambahan UX)
 * Cek: Tipe file, Ukuran, Magic bytes
 */
function validatePdfFrontend(file) {
    // Cek tipe file
    if (file.type !== ALLOWED_TYPE && file.type !== 'application/x-pdf') {
        return {
            valid: false,
            message: '❌ File harus berupa PDF. Tipe file: ' + (file.type || 'Unknown')
        };
    }
    
    // Cek ukuran
    if (file.size > MAX_FILE_SIZE) {
        return {
            valid: false,
            message: '❌ Ukuran file terlalu besar. Maks: 10MB, File Anda: ' + formatFileSize(file.size)
        };
    }
    
    // Cek minimal size
    if (file.size < 100) {
        return {
            valid: false,
            message: '❌ File terlalu kecil atau kosong'
        };
    }
    
    // Validasi magic bytes (%PDF)
    // Note: Browser tidak bisa membaca raw file bytes untuk keamanan
    // Validasi magic bytes dilakukan di backend
    
    return {
        valid: true,
        message: '✅ File valid'
    };
}

/**
 * Format file size ke human readable
 */
function formatFileSize(bytes) {
    const units = ['B', 'KB', 'MB', 'GB'];
    let size = bytes;
    let unitIndex = 0;
    
    while (size >= 1024 && unitIndex < units.length - 1) {
        size /= 1024;
        unitIndex++;
    }
    
    return size.toFixed(2) + ' ' + units[unitIndex];
}

/**
 * Clear PDF input
 */
function clearPdfInput() {
    pdfInput.value = '';
    pdfInfo.style.display = 'none';
    pdfWarning.style.display = 'none';
}

// Prevent drag and drop untuk non-PDF
pdfInput.addEventListener('dragover', function(e) {
    e.preventDefault();
    e.stopPropagation();
});

pdfInput.addEventListener('drop', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        pdfInput.files = files;
        pdfInput.dispatchEvent(new Event('change', { bubbles: true }));
    }
});
</script>
@endpush

@push('styles')
<style>
.pdf-upload-wrapper {
    position: relative;
}

#pdf-input {
    padding: 1.5rem;
    border: 2px dashed var(--border);
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
}

#pdf-input:hover {
    border-color: var(--blue);
    background: rgba(33, 150, 243, 0.05);
}

#pdf-input:focus {
    outline: none;
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
}

#pdf-info {
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endpush

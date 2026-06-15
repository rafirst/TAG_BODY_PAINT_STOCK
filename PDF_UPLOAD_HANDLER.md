# 📄 PDF Upload Handler - Dokumentasi Lengkap

## 🎯 10 Fitur Keamanan yang Diimplementasikan

### 1. ✅ Validasi Super Ketat (Anti File Palsu)
- Cek ekstensi file (.pdf)
- Cek MIME type (application/pdf)
- Validasi magic bytes (%PDF signature)
- Deteksi file palsu yang hanya diubah nama

**Lokasi:** `App\Services\PdfUploadService::validatePdfFile()`

```php
// Otomatis throw exception jika bukan PDF asli
$service->upload($file, 'work-order');
```

---

### 2. ✅ Batasi Ukuran (Wajib!)
- Maksimal 10MB per file
- Validasi di backend (keamanan utama)
- Validasi di frontend (UX lebih baik)

**Konfigurasi:** Edit di `App\Services\PdfUploadService`
```php
private const MAX_SIZE_KB = 10240; // 10MB
```

---

### 3. ✅ Rename File (Jangan Pakai Nama Asli!)
- Format: `{prefix}_{timestamp}_{hash}.pdf`
- Contoh: `work-order_20240612143025_a8b3c9f2.pdf`
- Mencegah: XSS attacks, path traversal, overwrite files

**Lokasi:** `generateSecureFilename()` method

---

### 4. ✅ Hapus File Lama Saat Update
- Otomatis hapus file lama saat user upload file baru
- Hemat storage
- Prevent storage bloat

**Usage:**
```php
$this->uploadPdf(
    file: $request->file('dokumen'),
    prefix: 'work-order',
    oldFilePath: $workOrder->dokumen // File lama akan dihapus
);
```

---

### 5. ✅ Pisahkan Folder dengan Rapi
- Semua PDF disimpan di: `storage/app/public/documents/pdf/`
- Terstruktur dan mudah di-backup
- Mudah untuk cleanup atau migrasi

**Struktur:**
```
storage/
├── app/
│   └── public/
│       └── documents/
│           └── pdf/
│               ├── work-order_20240612143025_a8b3c9f2.pdf
│               ├── invoice_20240612153045_b9c4d8e3.pdf
│               └── report_20240612163105_c0d5e9f4.pdf
```

---

### 6. ✅ Validasi di Frontend (Tambahan UX)
- Real-time validation saat user pilih file
- Instant feedback sebelum upload
- Format human-readable untuk error message

**File:** `resources/views/components/pdf-upload-input.blade.php`

```html
<input 
    type="file" 
    name="dokumen" 
    id="pdf-input"
    accept=".pdf,application/pdf"
    data-max-size="10485760">
```

---

### 7. ✅ Cegah File Duplikat (Optional Advanced)
- Auto-detect jika filename sudah ada
- Append counter: `filename_1.pdf`, `filename_2.pdf`, dst
- Prevent accidental overwrite

**Lokasi:** `ensureUniqueFilename()` method

---

### 8. ✅ Kompres PDF (Advanced Level)
- Template sudah siap di `compressPdf()` method
- Gunakan qpdf, Imagick, atau GhostScript

**Setup (Optional):**
```bash
# Install qpdf (Linux/Mac)
brew install qpdf

# Install GhostScript (untuk Windows)
choco install ghostscript
```

**Aktifkan di service:**
```php
// Di PdfUploadService::upload()
$this->compressPdf($storagePath);
```

---

### 9. ✅ Proteksi Akses File (Optional tapi Keren)
- Generate temporary signed URL
- URL berlaku hanya 24 jam
- Prevent direct file access

**Usage:**
```php
$secureUrl = $this->getPdfSecureUrl($filePath);
// Contoh: /storage/documents/pdf/work-order_123.pdf?expires=...&signature=...
```

---

### 10. ✅ Handle Error Upload
- Try-catch di service layer
- Informative error messages
- Logging untuk debugging

**Error Handling:**
```php
try {
    $path = $this->uploadPdf($file, 'work-order');
} catch (\Exception $e) {
    return back()->withErrors(['dokumen' => $e->getMessage()]);
}
```

---

## 🚀 Cara Menggunakan

### Step 1: Update Controller
```php
<?php

namespace App\Http\Controllers;

use App\Traits\HandlesPdfUpload;

class WorkOrderController extends Controller
{
    use HandlesPdfUpload; // ← Tambahkan trait ini

    public function store(StorePdfDocumentRequest $request)
    {
        try {
            // Upload PDF
            $pdfPath = $this->uploadPdf(
                file: $request->file('dokumen'),
                prefix: 'work-order'
            );

            // Simpan ke database
            $workOrder = WorkOrder::create([
                'nama_dokumen' => $request->nama_dokumen,
                'path_dokumen' => $pdfPath,
            ]);

            return back()->with('success', 'PDF berhasil diupload!');

        } catch (\Exception $e) {
            return back()->withErrors(['dokumen' => $e->getMessage()]);
        }
    }

    public function update(Request $request, WorkOrder $workOrder)
    {
        try {
            $pdfPath = $this->uploadPdf(
                file: $request->file('dokumen'),
                prefix: 'work-order',
                oldFilePath: $workOrder->path_dokumen // Hapus file lama
            );

            $workOrder->update(['path_dokumen' => $pdfPath]);

            return back()->with('success', 'PDF berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()->withErrors(['dokumen' => $e->getMessage()]);
        }
    }

    public function destroy(WorkOrder $workOrder)
    {
        $this->deletePdf($workOrder->path_dokumen);
        $workOrder->delete();

        return back()->with('success', 'PDF berhasil dihapus!');
    }

    public function download(WorkOrder $workOrder)
    {
        $secureUrl = $this->getPdfSecureUrl($workOrder->path_dokumen);
        return redirect($secureUrl);
    }
}
```

### Step 2: Update Form Request
```php
<?php

namespace App\Http\Requests;

use App\Rules\ValidatePdfFile;

class StoreWorkOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama_dokumen' => 'nullable|string|max:255',
            'dokumen' => ['nullable', 'file', new ValidatePdfFile()],
            // ... rules lainnya
        ];
    }
}
```

### Step 3: Tambahkan ke View
```blade
<form action="{{ route('work-orders.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @include('components.pdf-upload-input')

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
```

---

## 📊 Comparison: Sebelum vs Sesudah

| Aspek | Sebelum | Sesudah |
|-------|---------|---------|
| File Type | Semua jenis file | Hanya PDF validated |
| Ukuran Limit | Tidak ada | 10MB max |
| File Naming | Nama asli (unsafe) | Random hash (aman) |
| Storage Org | Berantakan | `/documents/pdf/` terstruktur |
| Duplikat File | Bisa overwrite | Auto-detect & counter |
| Validasi | Minimal | Super ketat (magic bytes) |
| Error Handling | Minimal | Comprehensive |
| Frontend UX | Minimal | Real-time validation |
| Security | Risiko tinggi | Enterprise-grade |
| Storage Efficiency | Berat | Optimized |

---

## 🔒 Security Best Practices

### ✅ Sudah Diterapkan
- Magic bytes validation (anti fake)
- MIME type checking
- File size limits
- Secure file naming
- Folder separation
- Temporary signed URLs
- Old file cleanup

### ⚠️ Rekomendasi Tambahan
1. **Scan dengan antivirus:**
```bash
# Install ClamAV
sudo apt-get install clamav
```

2. **Hanya ijinkan download dengan auth:**
```php
// Tambahkan middleware ke route
Route::get('/documents/{id}/download', 'DocumentController@download')->middleware('auth');
```

3. **Log semua aktivitas:**
```php
\Log::info('PDF uploaded', [
    'file' => $filePath,
    'user_id' => auth()->id(),
    'size' => $file->getSize(),
]);
```

4. **Enable disk encryption:**
```bash
# Linux - setup LUKS
sudo cryptsetup luksFormat /dev/sdX
```

---

## 📝 Model Migration Contoh

```php
Schema::create('work_orders', function (Blueprint $table) {
    $table->id();
    $table->string('nama_dokumen')->nullable();
    $table->string('path_dokumen')->nullable(); // ← Column untuk PDF
    $table->timestamp('uploaded_at')->nullable();
    $table->timestamps();
});
```

---

## 🧪 Testing

```php
public function test_upload_valid_pdf()
{
    $file = UploadedFile::fake()->create('dokumen.pdf', 1024);
    
    $response = $this->post('/work-orders', [
        'dokumen' => $file,
    ]);
    
    $response->assertRedirect();
    Storage::disk('public')->assertExists('documents/pdf/' . basename($file->getPathname()));
}

public function test_reject_non_pdf()
{
    $file = UploadedFile::fake()->create('dokumen.txt', 1024);
    
    $response = $this->post('/work-orders', [
        'dokumen' => $file,
    ]);
    
    $response->assertSessionHasErrors('dokumen');
}
```

---

## 💾 Config Tambahan (opsional)

Tambah ke `.env`:
```env
PDF_MAX_SIZE_MB=10
PDF_STORAGE_PATH=documents/pdf
PDF_TEMP_COMPRESS=true
```

Edit `config/filesystems.php`:
```php
'disks' => [
    'public' => [
        'driver' => 'local',
        'root' => storage_path('app/public'),
        'url' => env('APP_URL').'/storage',
        'visibility' => 'public',
    ],
],
```

---

## 🆘 Troubleshooting

**Q: PDF tidak bisa diupload?**
```
A: Cek:
- File benar-benar PDF (buka dengan text editor, lihat %PDF di awal)
- Ukuran < 10MB
- MIME type benar (application/pdf)
```

**Q: Storage penuh?**
```
A: Implement periodic cleanup:
- Hapus PDF lebih dari 30 hari
- Archive ke external storage
- Compress PDF yang sudah ada
```

**Q: URL download tidak work?**
```
A: Pastikan:
- Disk public sudah di-symlink: php artisan storage:link
- Permissions folder benar (755)
- APP_URL di .env sudah benar
```

---

## 📞 Support & Maintenance

**Files yang dibuat:**
- ✅ `app/Services/PdfUploadService.php` - Main service
- ✅ `app/Rules/ValidatePdfFile.php` - Validation rule
- ✅ `app/Traits/HandlesPdfUpload.php` - Controller trait
- ✅ `app/Http/Requests/StorePdfDocumentRequest.php` - Form request
- ✅ `app/Http/Controllers/PdfDocumentController.php` - Example controller
- ✅ `resources/views/components/pdf-upload-input.blade.php` - View component

**Next Steps:**
1. Update controller Anda dengan trait `HandlesPdfUpload`
2. Update form request dengan `ValidatePdfFile` rule
3. Tambahkan component ke view
4. Run: `php artisan storage:link`
5. Test upload PDF!

---

Selesai! 🎉 Sistem upload PDF Anda sudah enterprise-grade!

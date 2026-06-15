# 🚀 PDF Upload Handler - QUICK START

## 3 Langkah Setup (5 menit)

### Step 1️⃣: Update Controller
```php
<?php
namespace App\Http\Controllers;

use App\Traits\HandlesPdfUpload;

class YourController extends Controller {
    use HandlesPdfUpload; // ← Tambah ini
    
    public function store(Request $request) {
        try {
            // Upload PDF
            $pdfPath = $this->uploadPdf(
                file: $request->file('dokumen'),
                prefix: 'work-order'
            );
            
            // Save ke DB
            YourModel::create(['dokumen' => $pdfPath]);
            
            return back()->with('success', 'PDF uploaded!');
        } catch (\Exception $e) {
            return back()->withErrors(['dokumen' => $e->getMessage()]);
        }
    }
}
```

### Step 2️⃣: Update Form Request
```php
<?php
namespace App\Http\Requests;

use App\Rules\ValidatePdfFile;

class YourRequest extends FormRequest {
    public function rules(): array {
        return [
            'dokumen' => ['nullable', 'file', new ValidatePdfFile()],
        ];
    }
}
```

### Step 3️⃣: Add ke View
```blade
<form action="{{ route('your.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    @include('components.pdf-upload-input')
    
    <button type="submit">Submit</button>
</form>
```

## ✅ Done! Selesai!

Files yang sudah dibuat:
- ✅ `app/Services/PdfUploadService.php`
- ✅ `app/Rules/ValidatePdfFile.php`
- ✅ `app/Traits/HandlesPdfUpload.php`
- ✅ `resources/views/components/pdf-upload-input.blade.php`

## 🎯 10 Features

| # | Feature | Status |
|---|---------|--------|
| 1 | Validasi Super Ketat | ✅ |
| 2 | Batasi Ukuran (10MB) | ✅ |
| 3 | Rename File Aman | ✅ |
| 4 | Hapus File Lama | ✅ |
| 5 | Folder Terstruktur | ✅ |
| 6 | Frontend Validation | ✅ |
| 7 | Cegah Duplikat | ✅ |
| 8 | Compress PDF (Template) | ✅ |
| 9 | Secure URL | ✅ |
| 10 | Error Handling | ✅ |

## 🛡️ Security

- Magic bytes validation (anti fake)
- MIME type checking
- Secure filename (random hash)
- Temporary signed URLs
- Auto cleanup old files

## 📚 More Info

- `PDF_UPLOAD_HANDLER.md` - Full documentation
- `EXAMPLE_IMPLEMENTATION_StockOutController.php` - Implementation example
- `tests/Feature/EXAMPLE_PdfUploadTest.php` - Unit tests

---

## ⚡ Common Usage

### Upload dengan cleanup file lama
```php
$pdfPath = $this->uploadPdf(
    file: $request->file('dokumen'),
    prefix: 'invoice',
    oldFilePath: $model->dokumen // Delete old file
);
```

### Delete PDF
```php
$this->deletePdf($model->dokumen);
```

### Get secure download URL
```php
$secureUrl = $this->getPdfSecureUrl($model->dokumen);
return redirect($secureUrl);
```

### Get file size
```php
$size = $this->getPdfFileSize($model->dokumen); // "2.45 MB"
```

---

## 🆘 Help

**PDF tidak bisa upload?**
- Cek file benar-benar PDF (buka dengan text editor, lihat `%PDF` di awal)
- Ukuran harus < 10MB
- MIME type harus `application/pdf`

**Storage penuh?**
- Implement cleanup cron job
- Compress PDFs yang sudah ada
- Archive ke external storage

**URL download tidak work?**
- Run: `php artisan storage:link`
- Cek folder permissions (755)
- Cek APP_URL di .env

---

Enjoy! 🎉

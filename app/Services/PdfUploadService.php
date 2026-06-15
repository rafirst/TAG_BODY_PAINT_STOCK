<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfUploadService
{
    /**
     * Direktori penyimpanan PDF
     */
    private const STORAGE_DISK = 'public';

    private const PDF_DIRECTORY = 'documents/pdf';

    /**
     * Ukuran maksimal file PDF dalam KB (default: 10MB)
     */
    private const MAX_SIZE_KB = 10240;

    /**
     * Mime type yang diizinkan (hanya PDF asli)
     */
    private const ALLOWED_MIMES = [
        'application/pdf',
        'application/x-pdf',
        'application/x-bzpdf',
        'application/x-gzpdf',
    ];

    /**
     * Magic bytes untuk deteksi PDF (Anti File Palsu)
     * PDF selalu dimulai dengan %PDF
     */
    private const PDF_SIGNATURE = '%PDF';

    /**
     * Upload dan validasi file PDF dengan keamanan maksimal
     *
     * @param UploadedFile $file File yang akan diupload
     * @param string $prefix Prefix untuk nama file (contoh: "work-order", "invoice")
     * @param string|null $oldFilePath Path file lama untuk dihapus (opsional)
     * @return string Path file yang sudah disimpan
     * @throws \Exception
     */
    public function upload(UploadedFile $file, string $prefix = 'document', ?string $oldFilePath = null): string
    {
        try {
            // 1. Validasi Super Ketat (Anti File Palsu)
            $this->validatePdfFile($file);

            // 2. Hapus File Lama Saat Update (jika ada)
            if ($oldFilePath) {
                $this->deleteOldFile($oldFilePath);
            }

            // 3. Rename File (Jangan Pakai Nama Asli)
            $filename = $this->generateSecureFilename($file, $prefix);

            // 4. Cegah File Duplikat (Check apakah file sudah ada)
            $filename = $this->ensureUniqueFilename($filename);

            // 5. Simpan file ke folder yang rapi
            $storagePath = $file->storeAs(
                self::PDF_DIRECTORY,
                $filename,
                self::STORAGE_DISK
            );

            // 8. Kompres PDF (Optional - Advanced Level)
            // Untuk advanced, gunakan library seperti qpdf atau Imagick
            // Untuk sekarang, log saja untuk implementasi future
            // $this->compressPdf($storagePath);

            return $storagePath;

        } catch (\Exception $e) {
            // 10. Handle Error Upload
            throw new \Exception('Gagal mengupload file PDF: '.$e->getMessage());
        }
    }

    /**
     * 1. Validasi Super Ketat (Anti File Palsu)
     * Cek: MIME type, Magic bytes, Ukuran, Ekstensi
     */
    private function validatePdfFile(UploadedFile $file): void
    {
        // Cek ekstensi file
        if ($file->getClientOriginalExtension() !== 'pdf') {
            throw new \Exception('Ekstensi file harus .pdf');
        }

        // 2. Batasi Ukuran (Wajib!)
        $fileSizeKb = $file->getSize() / 1024;
        if ($fileSizeKb > self::MAX_SIZE_KB) {
            throw new \Exception('Ukuran file maksimal '.($this->MAX_SIZE_KB / 1024).'MB. File Anda: '.round($fileSizeKb / 1024, 2).'MB');
        }

        // Cek minimal size (prevent empty file)
        if ($file->getSize() < 100) {
            throw new \Exception('File PDF terlalu kecil atau kosong');
        }

        // Cek MIME type
        $mimeType = $file->getMimeType();
        if (! in_array($mimeType, self::ALLOWED_MIMES)) {
            throw new \Exception('MIME type tidak valid. Harus application/pdf. Diterima: '.$mimeType);
        }

        // Cek magic bytes PDF (%PDF)
        $this->validatePdfSignature($file->getRealPath());
    }

    /**
     * Validasi PDF Signature (Magic Bytes)
     * PDF asli selalu dimulai dengan %PDF
     */
    private function validatePdfSignature(string $filePath): void
    {
        $file = fopen($filePath, 'rb');
        if (! $file) {
            throw new \Exception('Tidak dapat membaca file');
        }

        $header = fread($file, 4);
        fclose($file);

        if ($header !== self::PDF_SIGNATURE) {
            throw new \Exception('File bukan PDF asli (signature tidak valid)');
        }
    }

    /**
     * 3. Rename File dengan Aman (Jangan Pakai Nama Asli)
     * Format: {prefix}_{random_string}_{timestamp}.pdf
     */
    private function generateSecureFilename(UploadedFile $file, string $prefix): string
    {
        $randomString = Str::random(12);
        $timestamp = now()->format('YmdHis');
        $hash = substr(md5($file->getClientOriginalName().$randomString), 0, 8);

        return strtolower("{$prefix}_{$timestamp}_{$hash}.pdf");
    }

    /**
     * 7. Cegah File Duplikat (Check apakah file sudah ada)
     */
    private function ensureUniqueFilename(string $filename): string
    {
        $fullPath = self::PDF_DIRECTORY.'/'.$filename;

        $counter = 1;
        $originalFilename = $filename;

        while (Storage::disk(self::STORAGE_DISK)->exists($fullPath)) {
            // Tambahkan counter: filename_1.pdf, filename_2.pdf, dst
            $name = pathinfo($originalFilename, PATHINFO_FILENAME);
            $filename = $name.'_'.$counter.'.pdf';
            $fullPath = self::PDF_DIRECTORY.'/'.$filename;
            $counter++;
        }

        return $filename;
    }

    /**
     * 4. Hapus File Lama Saat Update
     */
    private function deleteOldFile(?string $filePath): void
    {
        if ($filePath && Storage::disk(self::STORAGE_DISK)->exists($filePath)) {
            Storage::disk(self::STORAGE_DISK)->delete($filePath);
        }
    }

    /**
     * 8. Kompres PDF (Advanced Level)
     * Implementasi dengan library seperti qpdf atau Imagick
     * Untuk sekarang, ini template untuk implementasi future
     */
    private function compressPdf(string $storagePath): void
    {
        // TODO: Implementasi kompresi PDF
        // Opsi 1: Gunakan qpdf command line
        // Opsi 2: Gunakan Imagick library
        // Opsi 3: Gunakan GhostScript
        /*
        $fullPath = Storage::disk(self::STORAGE_DISK)->path($storagePath);
        $tempPath = $fullPath . '.tmp.pdf';

        // Contoh dengan qpdf
        $command = "qpdf --stream-data=compress {$fullPath} {$tempPath}";
        shell_exec($command);

        if (file_exists($tempPath)) {
            rename($tempPath, $fullPath);
        }
        */
    }

    /**
     * 9. Proteksi Akses File (Generate secure download link)
     * Gunakan ini saat memberikan akses ke file
     */
    public function getSecureUrl(string $filePath): string
    {
        // Gunakan temporary signed URL untuk keamanan
        return Storage::disk(self::STORAGE_DISK)->temporaryUrl(
            $filePath,
            now()->addHours(24) // URL berlaku 24 jam
        );
    }

    /**
     * Delete file
     */
    public function delete(?string $filePath): bool
    {
        if (! $filePath) {
            return true;
        }

        if (Storage::disk(self::STORAGE_DISK)->exists($filePath)) {
            return Storage::disk(self::STORAGE_DISK)->delete($filePath);
        }

        return false;
    }

    /**
     * Get file size dalam format human readable
     */
    public function getFileSize(string $filePath): string
    {
        if (! Storage::disk(self::STORAGE_DISK)->exists($filePath)) {
            return 'N/A';
        }

        $bytes = Storage::disk(self::STORAGE_DISK)->size($filePath);
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2).' '.$units[$pow];
    }

    /**
     * Validasi apakah file masih ada dan valid
     */
    public function validateStoredFile(string $filePath): bool
    {
        return Storage::disk(self::STORAGE_DISK)->exists($filePath)
            && Storage::disk(self::STORAGE_DISK)->size($filePath) > 0;
    }
}

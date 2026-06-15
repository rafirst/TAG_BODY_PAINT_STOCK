<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidatePdfFile implements ValidationRule
{
    /**
     * Validasi file PDF dengan keamanan ketat
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Jika file tidak ada, skip
        if (! $value) {
            return;
        }

        // Cek ekstensi
        if ($value->getClientOriginalExtension() !== 'pdf') {
            $fail('File harus berupa PDF (.pdf)');
            return;
        }

        // Cek MIME type
        $mimeType = $value->getMimeType();
        $allowedMimes = ['application/pdf', 'application/x-pdf'];

        if (! in_array($mimeType, $allowedMimes)) {
            $fail('File bukan PDF asli. MIME type: '.$mimeType);
            return;
        }

        // Cek magic bytes
        $file = fopen($value->getRealPath(), 'rb');
        if (! $file) {
            $fail('Tidak dapat membaca file');
            return;
        }

        $header = fread($file, 4);
        fclose($file);

        if ($header !== '%PDF') {
            $fail('File bukan PDF asli (signature tidak valid)');
            return;
        }

        // Cek ukuran file (10MB = 10240 KB)
        $maxSizeKb = 10240;
        $fileSizeKb = $value->getSize() / 1024;

        if ($fileSizeKb > $maxSizeKb) {
            $fail('Ukuran file maksimal 10MB. Ukuran file Anda: '.round($fileSizeKb / 1024, 2).'MB');
            return;
        }

        // Cek minimal size
        if ($value->getSize() < 100) {
            $fail('File PDF terlalu kecil atau kosong');
        }
    }
}

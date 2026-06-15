<?php

namespace App\Traits;

use App\Services\PdfUploadService;
use Illuminate\Http\UploadedFile;

trait HandlesPdfUpload
{
    /**
     * Upload PDF file dengan semua validasi dan keamanan
     *
     * @param UploadedFile|null $file File yang akan diupload
     * @param string $prefix Prefix untuk nama file (contoh: "work-order", "invoice")
     * @param string|null $oldFilePath Path file lama untuk dihapus
     * @return string|null Path file yang disimpan atau null jika tidak ada file
     * @throws \Exception
     */
    protected function uploadPdf(?UploadedFile $file, string $prefix = 'document', ?string $oldFilePath = null): ?string
    {
        if (! $file) {
            return null;
        }

        $service = new PdfUploadService();
        return $service->upload($file, $prefix, $oldFilePath);
    }

    /**
     * Delete PDF file
     */
    protected function deletePdf(?string $filePath): bool
    {
        if (! $filePath) {
            return true;
        }

        $service = new PdfUploadService();
        return $service->delete($filePath);
    }

    /**
     * Get secure download URL untuk PDF
     */
    protected function getPdfSecureUrl(string $filePath): string
    {
        $service = new PdfUploadService();
        return $service->getSecureUrl($filePath);
    }

    /**
     * Get file size dalam format human readable
     */
    protected function getPdfFileSize(string $filePath): string
    {
        $service = new PdfUploadService();
        return $service->getFileSize($filePath);
    }
}

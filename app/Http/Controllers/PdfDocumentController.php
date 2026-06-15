<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePdfDocumentRequest;
use App\Traits\HandlesPdfUpload;
use Illuminate\Http\Request;

/**
 * Contoh Controller dengan PDF Upload
 * Gunakan trait HandlesPdfUpload untuk memanfaatkan fitur upload PDF
 */
class PdfDocumentController extends Controller
{
    use HandlesPdfUpload;

    /**
     * Store PDF document
     */
    public function store(StorePdfDocumentRequest $request)
    {
        try {
            $validated = $request->validated();

            // Upload PDF menggunakan trait
            $pdfPath = $this->uploadPdf(
                file: $request->file('dokumen'),
                prefix: 'work-order', // Prefix folder
                oldFilePath: null // Jika update, pass path file lama
            );

            // Simpan ke database (contoh)
            // Document::create([
            //     'nama_dokumen' => $validated['nama_dokumen'],
            //     'path_dokumen' => $pdfPath,
            //     'ukuran_file' => $this->getPdfFileSize($pdfPath),
            // ]);

            return back()->with('success', 'PDF berhasil diupload!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['dokumen' => $e->getMessage()]);
        }
    }

    /**
     * Download PDF dengan secure link
     */
    public function download($filePath)
    {
        try {
            $secureUrl = $this->getPdfSecureUrl($filePath);
            return redirect($secureUrl);

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'File tidak ditemukan']);
        }
    }

    /**
     * Delete PDF
     */
    public function destroy($filePath)
    {
        try {
            $this->deletePdf($filePath);
            return back()->with('success', 'File berhasil dihapus');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus file']);
        }
    }
}

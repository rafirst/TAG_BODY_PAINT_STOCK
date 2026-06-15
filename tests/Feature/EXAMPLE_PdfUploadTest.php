<?php

// CONTOH TEST: Unit & Feature tests untuk PDF upload

namespace Tests\Feature;

use App\Services\PdfUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PdfUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function test_upload_valid_pdf()
    {
        // Buat fake PDF file
        $file = UploadedFile::fake()->create('dokumen.pdf', 1024, 'application/pdf');

        // Upload
        $service = new PdfUploadService();
        $path = $service->upload($file, 'test-prefix');

        // Assert
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    /** @test */
    public function test_reject_non_pdf_file()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Ekstensi file harus .pdf');

        $file = UploadedFile::fake()->create('dokumen.txt', 1024);

        $service = new PdfUploadService();
        $service->upload($file, 'test-prefix');
    }

    /** @test */
    public function test_reject_oversized_file()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Ukuran file maksimal');

        // Create file larger than 10MB
        $file = UploadedFile::fake()->create('dokumen.pdf', 11240, 'application/pdf');

        $service = new PdfUploadService();
        $service->upload($file, 'test-prefix');
    }

    /** @test */
    public function test_generate_secure_filename()
    {
        $file = UploadedFile::fake()->create('dokumen.pdf', 1024, 'application/pdf');

        $service = new PdfUploadService();
        $path = $service->upload($file, 'invoice');

        // Assert filename format
        $filename = basename($path);
        $this->assertStringStartsWith('invoice_', $filename);
        $this->assertStringEndsWith('.pdf', $filename);
        $this->assertNotStringContainsString('dokumen', $filename);
    }

    /** @test */
    public function test_delete_old_file_on_update()
    {
        // Upload first file
        $file1 = UploadedFile::fake()->create('dokumen.pdf', 1024, 'application/pdf');
        $service = new PdfUploadService();
        $path1 = $service->upload($file1, 'test');

        Storage::disk('public')->assertExists($path1);

        // Upload second file and delete old one
        $file2 = UploadedFile::fake()->create('dokumen.pdf', 1024, 'application/pdf');
        $path2 = $service->upload($file2, 'test', $path1);

        Storage::disk('public')->assertMissing($path1); // Old file deleted
        Storage::disk('public')->assertExists($path2); // New file exists
    }

    /** @test */
    public function test_prevent_duplicate_filenames()
    {
        $file1 = UploadedFile::fake()->create('dokumen.pdf', 1024, 'application/pdf');
        $file2 = UploadedFile::fake()->create('dokumen.pdf', 1024, 'application/pdf');

        $service = new PdfUploadService();
        $path1 = $service->upload($file1, 'prefix');

        // Manually create a file with same name
        $filename = basename($path1);
        Storage::disk('public')->putAs('documents/pdf', $filename, 'test content');

        // Upload another file - should get unique name
        $path2 = $service->upload($file2, 'prefix');

        $this->assertNotEquals($path1, $path2);
        Storage::disk('public')->assertExists($path1);
        Storage::disk('public')->assertExists($path2);
    }

    /** @test */
    public function test_get_file_size()
    {
        $file = UploadedFile::fake()->create('dokumen.pdf', 2048, 'application/pdf');
        $service = new PdfUploadService();
        $path = $service->upload($file, 'test');

        $size = $service->getFileSize($path);
        $this->assertStringContainsString('KB', $size);
    }

    /** @test */
    public function test_validate_stored_file()
    {
        $file = UploadedFile::fake()->create('dokumen.pdf', 1024, 'application/pdf');
        $service = new PdfUploadService();
        $path = $service->upload($file, 'test');

        $this->assertTrue($service->validateStoredFile($path));
    }
}

// ===== FEATURE TEST EXAMPLE =====

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadPdfFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function test_user_can_upload_pdf_to_work_order()
    {
        $this->actingAs($this->createUser());

        $file = UploadedFile::fake()->create('dokumen.pdf', 1024, 'application/pdf');

        $response = $this->post('/work-orders', [
            'nama_konsumen' => 'John Doe',
            'jenis_kendaraan' => 'Toyota',
            'dokumen_pendukung' => $file,
        ]);

        $response->assertRedirect();
        Storage::disk('public')->assertExists('documents/pdf/*');
    }

    /** @test */
    public function test_user_cannot_upload_non_pdf()
    {
        $this->actingAs($this->createUser());

        $file = UploadedFile::fake()->create('dokumen.txt', 1024);

        $response = $this->post('/work-orders', [
            'nama_konsumen' => 'John Doe',
            'jenis_kendaraan' => 'Toyota',
            'dokumen_pendukung' => $file,
        ]);

        $response->assertSessionHasErrors('dokumen_pendukung');
    }

    private function createUser()
    {
        return \App\Models\User::factory()->create();
    }
}

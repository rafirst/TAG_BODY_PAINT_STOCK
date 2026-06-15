<?php

namespace App\Http\Requests;

use App\Rules\ValidatePdfFile;
use Illuminate\Foundation\Http\FormRequest;

class StorePdfDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dokumen' => ['nullable', 'file', new ValidatePdfFile()],
            'nama_dokumen' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'dokumen.file' => 'File harus berupa dokumen.',
            'nama_dokumen.string' => 'Nama dokumen harus berupa text.',
            'nama_dokumen.max' => 'Nama dokumen maksimal 255 karakter.',
        ];
    }
}

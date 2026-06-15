<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ubah ke false jika ingin pakai auth/policy
    }

    public function rules(): array
    {
        return [
            'kode_barang' => 'required|string|max:50|unique:stocks,kode_barang',
            'nama_barang' => 'required|string|max:200',
            'satuan' => 'required|string|max:20',
            'keterangan' => 'nullable|string|max:500',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar.',
            'kode_barang.max' => 'Kode barang maksimal 50 karakter.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max' => 'Nama barang maksimal 200 karakter.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.max' => 'Satuan maksimal 20 karakter.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus: jpeg, png, jpg, atau gif.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

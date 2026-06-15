<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // $this->route('stock') mengambil model Stock dari route model binding
        $stockId = $this->route('stock')->id;

        return [
            'kode_barang' => 'required|string|max:50|unique:stocks,kode_barang,'.$stockId,
            'nama_barang' => 'required|string|max:200',
            'satuan' => 'required|string|max:20',
            'type' => 'required|string|in:Paint,Non Paint',
            'berat_total' => 'nullable|numeric|min:0',
            'satuan_berat' => 'nullable|string|in:kg,g,mg,liter,ml,ton,lb,oz',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah dipakai barang lain.',
            'kode_barang.max' => 'Kode barang maksimal 50 karakter.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max' => 'Nama barang maksimal 200 karakter.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.max' => 'Satuan maksimal 20 karakter.',
            'type.required' => 'Type material wajib dipilih.',
            'type.in' => 'Type material tidak valid.',
            'berat_total.numeric' => 'Berat harus berupa angka.',
            'berat_total.min' => 'Berat tidak boleh negatif.',
            'satuan_berat.in' => 'Satuan berat tidak valid.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus: jpeg, png, jpg, atau gif.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

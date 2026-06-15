<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stock_out_id' => 'required|exists:stock_outs,id',
            'nama_kendaraan' => 'required|string|max:200',
            'sisa_berat' => 'required|numeric|min:0.01',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'stock_out_id.required' => 'Work Order referensi wajib dipilih.',
            'stock_out_id.exists' => 'Work Order tidak ditemukan di database.',
            'nama_kendaraan.required' => 'Nama kendaraan wajib diisi.',
            'nama_kendaraan.max' => 'Nama kendaraan maksimal 200 karakter.',
            'sisa_berat.required' => 'Sisa berat wajib diisi.',
            'sisa_berat.numeric' => 'Sisa berat harus berupa angka.',
            'sisa_berat.min' => 'Sisa berat harus lebih dari 0.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ];
    }
}

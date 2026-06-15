<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stock_out_id' => 'required|exists:stock_outs,id',
            // nama_kendaraan di-auto-fill di controller dari WO yang dipilih
            'sisa_berat' => 'required|numeric|min:0.01',
            'satuan_berat' => 'required|in:kg,g,mg',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'stock_out_id.required' => 'Work Order referensi wajib dipilih.',
            'stock_out_id.exists' => 'Work Order tidak ditemukan di database.',
            'sisa_berat.required' => 'Sisa berat wajib diisi.',
            'sisa_berat.numeric' => 'Sisa berat harus berupa angka.',
            'sisa_berat.min' => 'Sisa berat harus lebih dari 0.',
            'satuan_berat.required' => 'Satuan berat wajib dipilih.',
            'satuan_berat.in' => 'Satuan berat hanya boleh kg, g, atau mg.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ];
    }
}

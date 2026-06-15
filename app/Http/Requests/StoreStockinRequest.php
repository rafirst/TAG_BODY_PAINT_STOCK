<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Jika membuat barang baru, maka gunakan rule untuk new stock
        // Jika memilih existing, gunakan rule untuk existing stock
        $createNew = $this->input('is_new_stock') === '1';
        $hasBerat = $this->input('berat');

        $rules = [
            'no_invoice' => 'required|string|max:100|unique:stock_ins,no_invoice',
            'jumlah' => 'required|integer|min:1',
            'berat' => 'nullable|numeric|min:0.01',
            'satuan_berat' => $hasBerat ? 'required|string|in:kg,g,mg,liter,ml,ton,lb,oz' : 'nullable|string|in:kg,g,mg,liter,ml,ton,lb,oz',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'keterangan' => 'nullable|string|max:500',
        ];

        if ($createNew) {
            // Jika barang baru, validasi field barang baru
            $rules['kode_barang'] = 'required|string|max:50|unique:stocks,kode_barang';
            $rules['nama_barang'] = 'required|string|max:200';
            $rules['satuan'] = 'required|string|max:20';
            $rules['type'] = 'required|string|in:Paint,Non Paint';
        } else {
            // Jika existing, validasi stock_id
            $rules['stock_id'] = 'required|exists:stocks,id';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'no_invoice.required' => 'Nomor invoice wajib diisi.',
            'no_invoice.unique' => 'Nomor invoice sudah terdaftar.',
            'no_invoice.max' => 'Nomor invoice maksimal 100 karakter.',
            'stock_id.required' => 'Barang wajib dipilih atau buat barang baru.',
            'stock_id.exists' => 'Barang tidak ditemukan di database.',
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar.',
            'kode_barang.max' => 'Kode barang maksimal 50 karakter.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max' => 'Nama barang maksimal 200 karakter.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.max' => 'Satuan maksimal 20 karakter.',
            'type.required' => 'Type material wajib dipilih.',
            'type.in' => 'Type material tidak valid.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'berat.required' => 'Berat wajib diisi.',
            'berat.numeric' => 'Berat harus berupa angka.',
            'berat.min' => 'Berat harus lebih dari 0.',
            'satuan_berat.required' => 'Satuan berat wajib dipilih.',
            'satuan_berat.in' => 'Satuan berat tidak valid.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }
}

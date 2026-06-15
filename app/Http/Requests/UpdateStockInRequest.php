<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // $this->route('stock_in') sesuai nama parameter di Route::resource('stock-ins', ...)
        // Laravel otomatis ubah 'stock-ins' -> 'stock_in' sebagai nama parameter
        $stockInId = $this->route('stock_in')->id;
        $hasBerat = $this->input('berat');

        return [
            'no_invoice' => 'required|string|max:100|unique:stock_ins,no_invoice,'.$stockInId,
            'stock_id' => 'required|exists:stocks,id',
            'jumlah' => 'required|integer|min:1',
            'berat' => 'nullable|numeric|min:0.01',
            'satuan_berat' => $hasBerat ? 'required|string|in:kg,g,mg,liter,ml,ton,lb,oz' : 'nullable|string|in:kg,g,mg,liter,ml,ton,lb,oz',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'no_invoice.required' => 'Nomor invoice wajib diisi.',
            'no_invoice.unique' => 'Nomor invoice sudah dipakai transaksi lain.',
            'no_invoice.max' => 'Nomor invoice maksimal 100 karakter.',
            'stock_id.required' => 'Barang wajib dipilih.',
            'stock_id.exists' => 'Barang tidak ditemukan di database.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'berat.required' => 'Berat wajib diisi.',
            'berat.numeric' => 'Berat harus berupa angka.',
            'berat.min' => 'Berat harus lebih dari 0.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ];
    }
}

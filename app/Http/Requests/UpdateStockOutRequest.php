<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Laravel ubah 'stock-outs' -> 'stock_out' sebagai nama parameter route
        $stockOutId = $this->route('stock_out')->id;

        return [
            'no_work_order' => 'required|string|max:100|unique:stock_outs,no_work_order,'.$stockOutId,
            'nama_konsumen' => 'required|string|max:200',
            'jenis_kendaraan' => 'required|string|max:200',
            'keterangan_kerusakan' => 'required|string',
            'keterangan' => 'nullable|string',
            'stock_id' => 'required|exists:stocks,id',
            'jumlah_keluar' => 'required|integer|min:1',
            'foto' => 'nullable|file|mimes:pdf|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'no_work_order.required' => 'Nomor Work Order wajib diisi.',
            'no_work_order.unique' => 'Nomor Work Order sudah dipakai WO lain.',
            'no_work_order.max' => 'Nomor Work Order maksimal 100 karakter.',
            'nama_konsumen.required' => 'Nama konsumen wajib diisi.',
            'nama_konsumen.max' => 'Nama konsumen maksimal 200 karakter.',
            'jenis_kendaraan.required' => 'Jenis kendaraan wajib diisi.',
            'jenis_kendaraan.max' => 'Jenis kendaraan maksimal 200 karakter.',
            'keterangan_kerusakan.required' => 'Keterangan kerusakan wajib diisi.',
            'stock_id.required' => 'Barang wajib dipilih.',
            'stock_id.exists' => 'Barang tidak ditemukan di database.',
            'jumlah_keluar.required' => 'Jumlah keluar wajib diisi.',
            'jumlah_keluar.integer' => 'Jumlah keluar harus berupa angka bulat.',
            'jumlah_keluar.min' => 'Jumlah keluar minimal 1.',
            'foto.file' => 'File harus berupa dokumen PDF.',
            'foto.mimes' => 'Format file hanya PDF yang diperbolehkan.',
            'foto.max' => 'Ukuran file maksimal 10MB.',
        ];
    }
}

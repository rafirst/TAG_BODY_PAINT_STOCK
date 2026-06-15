<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockOutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_work_order' => 'required|string|max:100',
            'nama_konsumen' => 'required|string|max:200',
            'jenis_kendaraan' => 'required|string|max:200',
            'plat_nomor' => 'nullable|string|max:20',
            'keterangan_kerusakan' => 'required|string',
            'keterangan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.stock_id' => 'required|exists:stocks,id',
            'items.*.jumlah_keluar' => 'required|integer|min:1',
            'items.*.berat_keluar' => 'nullable|numeric|min:0',
            'items.*.satuan_berat' => 'nullable|string|max:50',
            'items.*.kategori_pengerjaan' => 'required|string|in:ketok,dempul,cat,poles,b/p,finishing',
            'foto' => 'nullable|file|mimes:pdf|max:10240'
        ];
    }

    public function messages(): array
    {
        return [
            'no_work_order.required' => 'Nomor Work Order wajib diisi.',
            'no_work_order.unique' => 'Nomor Work Order sudah terdaftar.',
            'no_work_order.max' => 'Nomor Work Order maksimal 100 karakter.',
            'nama_konsumen.required' => 'Nama konsumen wajib diisi.',
            'nama_konsumen.max' => 'Nama konsumen maksimal 200 karakter.',
            'jenis_kendaraan.required' => 'Jenis kendaraan wajib diisi.',
            'jenis_kendaraan.max' => 'Jenis kendaraan maksimal 200 karakter.',
            'keterangan_kerusakan.required' => 'Keterangan kerusakan wajib diisi.',
            'items.required' => 'Minimal harus ada 1 barang yang dipilih.',
            'items.array' => 'Format barang tidak valid.',
            'items.min' => 'Minimal harus ada 1 barang yang dipilih.',
            'items.*.stock_id.required' => 'Barang wajib dipilih untuk setiap item.',
            'items.*.stock_id.exists' => 'Barang yang dipilih tidak ditemukan di database.',
            'items.*.jumlah_keluar.required' => 'Jumlah keluar wajib diisi untuk setiap item.',
            'items.*.jumlah_keluar.integer' => 'Jumlah keluar harus berupa angka bulat.',
            'items.*.jumlah_keluar.min' => 'Jumlah keluar minimal 1 untuk setiap item.',
            'items.*.kategori_pengerjaan.required' => 'Kategori pengerjaan wajib dipilih untuk setiap item.',
            'items.*.kategori_pengerjaan.in' => 'Kategori pengerjaan tidak valid.',
            'foto.file' => 'File harus berupa dokumen PDF.',
            'foto.mimes' => 'Format file hanya PDF yang diperbolehkan.',
            'foto.max' => 'Ukuran file maksimal 10MB.'
        ];
    }
}

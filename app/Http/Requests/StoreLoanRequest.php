<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'borrower_type' => ['required', 'in:mahasiswa,dosen,staf'],
            'borrower_name' => ['required', 'string', 'max:100'],
            'nim' => ['required_if:borrower_type,mahasiswa', 'nullable', 'string', 'max:20'],
            'nip' => ['required_if:borrower_type,dosen,staf', 'nullable', 'string', 'max:30'],
            'contact' => ['required', 'string', 'max:30'],
            'loan_date' => ['required', 'date', 'after_or_equal:today'],
            'expected_return_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'purpose' => ['required', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventory_id' => ['required', 'distinct', 'exists:inventories,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'borrower_type.required' => 'Jenis peminjam wajib dipilih.',
            'borrower_type.in' => 'Jenis peminjam tidak valid.',
            'borrower_name.required' => 'Nama peminjam wajib diisi.',
            'borrower_name.max' => 'Nama peminjam maksimal 100 karakter.',
            'nim.required_if' => 'NIM wajib diisi untuk peminjam mahasiswa.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nip.required_if' => 'NIP wajib diisi untuk peminjam dosen atau staf.',
            'nip.max' => 'NIP maksimal 30 karakter.',
            'contact.required' => 'Kontak peminjam wajib diisi.',
            'contact.max' => 'Kontak maksimal 30 karakter.',
            'loan_date.required' => 'Tanggal pinjam wajib diisi.',
            'loan_date.date' => 'Format tanggal pinjam tidak valid.',
            'loan_date.after_or_equal' => 'Tanggal pinjam minimal hari ini.',
            'expected_return_date.required' => 'Tanggal rencana kembali wajib diisi.',
            'expected_return_date.date' => 'Format tanggal rencana kembali tidak valid.',
            'expected_return_date.after_or_equal' => 'Tanggal rencana kembali tidak boleh lebih awal dari tanggal pinjam.',
            'purpose.required' => 'Keperluan peminjaman wajib diisi.',
            'purpose.max' => 'Keperluan peminjaman maksimal 500 karakter.',
            'items.required' => 'Minimal pilih satu alat untuk dipinjam.',
            'items.min' => 'Minimal pilih satu alat untuk dipinjam.',
            'items.*.inventory_id.required' => 'Alat wajib dipilih.',
            'items.*.inventory_id.distinct' => 'Alat yang sama tidak boleh dipilih berulang dalam satu pengajuan.',
            'items.*.inventory_id.exists' => 'Alat yang dipilih tidak ditemukan.',
            'items.*.quantity.required' => 'Jumlah alat wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah alat harus berupa angka.',
            'items.*.quantity.min' => 'Jumlah alat minimal 1.',
        ];
    }
}

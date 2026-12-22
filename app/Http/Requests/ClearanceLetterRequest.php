<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClearanceLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware auth + role pada route
    }

    public function rules(): array
    {
        return [
            'student_name' => ['required', 'string', 'max:100'],
            // Sesuaikan pola dengan format NIM yang berlaku (contoh: K3523001)
            'nim' => ['required', 'string', 'regex:/^[A-Za-z0-9]{6,20}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_name.required' => 'Nama mahasiswa wajib diisi.',
            'student_name.max' => 'Nama mahasiswa maksimal 100 karakter.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.regex' => 'Format NIM tidak valid (huruf dan angka, 6 sampai 20 karakter).',
        ];
    }
}

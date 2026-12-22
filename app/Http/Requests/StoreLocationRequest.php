<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware auth + role di route
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:locations,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lokasi wajib diisi.',
            'name.max' => 'Nama lokasi maksimal 100 karakter.',
            'name.unique' => 'Nama lokasi sudah digunakan.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
        ];
    }
}

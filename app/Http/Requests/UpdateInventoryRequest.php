<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:50',
                Rule::unique('inventories', 'code')->ignore($this->route('inventory')),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
            'qty_baik' => ['required', 'integer', 'min:0'],
            'qty_rusak_ringan' => ['required', 'integer', 'min:0'],
            'qty_rusak_berat' => ['required', 'integer', 'min:0'],
            'qty_perbaikan' => ['required', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode inventaris wajib diisi.',
            'code.unique' => 'Kode inventaris sudah digunakan.',
            'name.required' => 'Nama alat wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'location_id.required' => 'Lokasi wajib dipilih.',
            '*.integer' => 'Isian harus berupa bilangan bulat.',
            '*.min' => 'Jumlah tidak boleh negatif.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

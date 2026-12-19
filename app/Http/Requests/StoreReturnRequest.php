<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreReturnRequest extends FormRequest
{
    public const CONDITIONS = ['baik', 'rusak_ringan', 'rusak_berat'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'returns' => ['required', 'array'],
            'returns.*.baik' => ['nullable', 'integer', 'min:0'],
            'returns.*.rusak_ringan' => ['nullable', 'integer', 'min:0'],
            'returns.*.rusak_berat' => ['nullable', 'integer', 'min:0'],
            'returns.*.note' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'returns.required' => 'Isi jumlah pengembalian untuk minimal satu alat.',
            'returns.*.baik.integer' => 'Jumlah harus berupa bilangan bulat.',
            'returns.*.rusak_ringan.integer' => 'Jumlah harus berupa bilangan bulat.',
            'returns.*.rusak_berat.integer' => 'Jumlah harus berupa bilangan bulat.',
            'returns.*.baik.min' => 'Jumlah tidak boleh negatif.',
            'returns.*.rusak_ringan.min' => 'Jumlah tidak boleh negatif.',
            'returns.*.rusak_berat.min' => 'Jumlah tidak boleh negatif.',
            'returns.*.note.max' => 'Catatan maksimal 255 karakter.',
        ];
    }

    /**
     * Ubah input per-alat menjadi baris datar:
     * [['inventory_id'=>1,'quantity'=>2,'condition'=>'baik','damage_note'=>null], ...]
     * Baris berjumlah 0 dibuang.
     */
    public function rows(): array
    {
        $rows = [];

        foreach ($this->input('returns', []) as $inventoryId => $data) {
            foreach (self::CONDITIONS as $condition) {
                $qty = (int) ($data[$condition] ?? 0);

                if ($qty > 0) {
                    $rows[] = [
                        'inventory_id' => (int) $inventoryId,
                        'quantity' => $qty,
                        'condition' => $condition,
                        'damage_note' => $condition === 'baik' ? null : ($data['note'] ?? null),
                    ];
                }
            }
        }

        return $rows;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->any()) {
                return;
            }

            $loan = $this->route('loan');
            $loan->loadMissing('details.inventory');

            if (! $loan->canBeReturned()) {
                $validator->errors()->add('returns', 'Transaksi ini tidak dapat menerima pengembalian.');
                return;
            }

            $rows = $this->rows();

            if (empty($rows)) {
                $validator->errors()->add('returns', 'Isi jumlah pengembalian minimal untuk satu alat.');
                return;
            }

            $remaining = $loan->remainingQuantities();
            $perItem = collect($rows)->groupBy('inventory_id')->map(fn ($g) => $g->sum('quantity'));

            foreach ($perItem as $inventoryId => $qty) {
                if (! $remaining->has($inventoryId)) {
                    $validator->errors()->add('returns', 'Ada alat yang tidak termasuk dalam transaksi ini.');
                    continue;
                }

                if ($qty > $remaining[$inventoryId]) {
                    $name = optional($loan->details->firstWhere('inventory_id', $inventoryId)->inventory)->name;
                    $validator->errors()->add(
                        'returns',
                        "Jumlah pengembalian {$name} ({$qty}) melebihi sisa pinjaman ({$remaining[$inventoryId]})."
                    );
                }
            }
        });
    }
}

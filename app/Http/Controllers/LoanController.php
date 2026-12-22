<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Models\Inventory;
use App\Models\Loan;
use App\Models\LoanDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function create(): View
    {
        $inventories = Inventory::query()
            ->where('is_active', true)
            ->where('qty_baik', '>', 0)
            ->orderBy('name')
            ->get();

        return view('loans.create', compact('inventories'));
    }

    public function store(StoreLoanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $loan = DB::transaction(function () use ($validated) {
            $aggregatedItems = [];
            foreach ($validated['items'] as $item) {
                $inventoryId = (int) $item['inventory_id'];
                $qty = (int) $item['quantity'];
                $aggregatedItems[$inventoryId] = ($aggregatedItems[$inventoryId] ?? 0) + $qty;
            }

            $errors = [];
            $inventories = [];

            foreach ($aggregatedItems as $inventoryId => $requestedQty) {
                $inventory = Inventory::query()->lockForUpdate()->find($inventoryId);

                if (! $inventory) {
                    $errors['items'][] = 'Salah satu alat yang dipilih tidak ditemukan.';
                    continue;
                }

                // Hanya unit berkondisi baik yang boleh dipinjam
                if (! $inventory->is_active) {
                    $errors['items'][] = "{$inventory->name} sedang nonaktif dan tidak dapat dipinjam.";
                } elseif ($requestedQty > $inventory->qty_baik) {
                    $errors['items'][] = "Jumlah pinjam untuk {$inventory->name} melebihi stok tersedia ({$inventory->qty_baik}).";
                }

                $inventories[$inventoryId] = $inventory;
            }

            if (! empty($errors)) {
                throw ValidationException::withMessages($errors);
            }

            $loan = Loan::create([
                'loan_number' => Loan::generateNumber(),
                'borrower_type' => $validated['borrower_type'],
                'borrower_name' => $validated['borrower_name'],
                'nim' => $validated['borrower_type'] === 'mahasiswa' ? ($validated['nim'] ?? null) : null,
                'nip' => in_array($validated['borrower_type'], ['dosen', 'staf'], true) ? ($validated['nip'] ?? null) : null,
                'contact' => $validated['contact'],
                'loan_date' => $validated['loan_date'],
                'expected_return_date' => $validated['expected_return_date'],
                'purpose' => $validated['purpose'],
                'status' => Loan::STATUS_MENUNGGU,
            ]);

            foreach ($aggregatedItems as $inventoryId => $qty) {
                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'inventory_id' => $inventoryId,
                    'quantity' => $qty,
                ]);
            }

            return $loan;
        });

        return redirect()
            ->route('loans.done', ['loan_number' => $loan->loan_number])
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function done(string $loan_number): View
    {
        $loan = Loan::query()
            ->with(['details.inventory'])
            ->where('loan_number', $loan_number)
            ->firstOrFail();

        return view('loans.done', compact('loan'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReturnRequest;
use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnController extends Controller
{
    private const CONDITION_COLUMNS = [
        'baik' => 'qty_baik',
        'rusak_ringan' => 'qty_rusak_ringan',
        'rusak_berat' => 'qty_rusak_berat',
    ];

    /** Daftar transaksi yang masih punya alat di luar lab */
    public function index()
    {
        $loans = Loan::with('details.inventory')
            ->whereIn('status', [Loan::STATUS_DISETUJUI, Loan::STATUS_SEBAGIAN])
            ->latest()
            ->paginate(10);

        return view('returns.index', compact('loans'));
    }

    /** Detail transaksi + riwayat pengembalian */
    public function show(Loan $loan)
    {
        $loan->load(['details.inventory', 'returns.details.inventory', 'returns.receiver']);
        $remaining = $loan->remainingQuantities();
        $returned = $loan->returnedQuantities();

        return view('returns.show', compact('loan', 'remaining', 'returned'));
    }

    public function create(Loan $loan)
    {
        if (! $loan->canBeReturned()) {
            return redirect()->route('returns.index')
                ->with('error', 'Transaksi ini tidak dapat dicatat pengembaliannya.');
        }

        $loan->load('details.inventory');
        $remaining = $loan->remainingQuantities();

        return view('returns.create', compact('loan', 'remaining'));
    }

    public function store(StoreReturnRequest $request, Loan $loan)
    {
        $rows = $request->rows();

        DB::transaction(function () use ($loan, $rows, $request) {
            // kunci transaksi agar tidak diproses ganda
            $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

            if (! $loan->canBeReturned()) {
                throw ValidationException::withMessages([
                    'returns' => 'Transaksi ini tidak dapat menerima pengembalian.',
                ]);
            }

            // cek ulang sisa di dalam transaksi (menghindari balapan data)
            $remaining = $loan->remainingQuantities();
            $perItem = collect($rows)->groupBy('inventory_id')->map(fn ($g) => $g->sum('quantity'));

            foreach ($perItem as $inventoryId => $qty) {
                if ($qty > ($remaining[$inventoryId] ?? 0)) {
                    throw ValidationException::withMessages([
                        'returns' => 'Jumlah pengembalian melebihi sisa pinjaman.',
                    ]);
                }
            }

            $return = $loan->returns()->create([
                'returned_at' => now(),
                'received_by' => auth()->id(),
                'notes' => $request->input('notes'),
            ]);

            foreach ($rows as $row) {
                $inventory = Inventory::whereKey($row['inventory_id'])->lockForUpdate()->firstOrFail();

                if ($inventory->qty_dipinjam < $row['quantity']) {
                    throw ValidationException::withMessages([
                        'returns' => "Stok dipinjam {$inventory->name} tidak konsisten. Hubungi admin.",
                    ]);
                }

                // alat keluar dari 'dipinjam', lalu masuk ke kolom sesuai kondisinya.
                // Alat rusak TIDAK menambah qty_baik, jadi tidak ikut stok siap pinjam.
                $inventory->decrement('qty_dipinjam', $row['quantity']);
                $inventory->increment(self::CONDITION_COLUMNS[$row['condition']], $row['quantity']);

                $return->details()->create($row);
            }

            $loan->update([
                'status' => $loan->remainingQuantities()->sum() <= 0
                    ? Loan::STATUS_SELESAI
                    : Loan::STATUS_SEBAGIAN,
            ]);
        });

        return redirect()->route('returns.show', $loan)
            ->with('success', 'Pengembalian berhasil dicatat.');
    }
}

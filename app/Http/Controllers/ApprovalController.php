<?php

namespace App\Http\Controllers;

use App\Http\Requests\RejectLoanRequest;
use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApprovalController extends Controller
{
    /** Daftar pengajuan. Bawaan: yang menunggu persetujuan. */
    public function index(Request $request)
    {
        $status = $request->filled('status') && isset(Loan::STATUS_LABELS[$request->status])
            ? $request->status
            : Loan::STATUS_MENUNGGU;

        $loans = Loan::with('details.inventory')
            ->where('status', $status)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('approvals.index', compact('loans', 'status'));
    }

    /** Detail pengajuan beserta stok saat ini */
    public function show(Loan $loan)
    {
        $loan->load(['details.inventory', 'approver']);

        return view('approvals.show', compact('loan'));
    }

    /**
     * Setujui pengajuan.
     * Semua atau tidak sama sekali: jika satu alat saja stoknya kurang, seluruh persetujuan batal.
     */
    public function approve(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            // Kunci baris transaksi agar tidak bisa disetujui dua kali bersamaan
            $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

            if ($loan->status !== Loan::STATUS_MENUNGGU) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $loan->load('details');

            // Kunci semua baris stok dengan urutan id yang sama (mencegah deadlock)
            $inventories = Inventory::whereIn('id', $loan->details->pluck('inventory_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // 1) Periksa SEMUA alat lebih dulu, sebelum ada perubahan stok
            foreach ($loan->details as $detail) {
                $inventory = $inventories[$detail->inventory_id];

                if (! $inventory->is_active) {
                    throw ValidationException::withMessages([
                        'stock' => "{$inventory->name} sudah nonaktif dan tidak dapat dipinjam.",
                    ]);
                }

                if ($inventory->qty_baik < $detail->quantity) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok {$inventory->name} tidak cukup (tersedia {$inventory->qty_baik}, diminta {$detail->quantity}).",
                    ]);
                }
            }

            // 2) Baru ubah stok: baik berkurang, dipinjam bertambah
            foreach ($loan->details as $detail) {
                $inventory = $inventories[$detail->inventory_id];
                $inventory->decrement('qty_baik', $detail->quantity);
                $inventory->increment('qty_dipinjam', $detail->quantity);
            }

            $loan->update([
                'status' => Loan::STATUS_DISETUJUI,
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()->route('approvals.index')
            ->with('success', 'Pengajuan disetujui dan stok berhasil diperbarui.');
    }

    /** Tolak pengajuan dengan alasan. Stok tidak berubah. */
    public function reject(RejectLoanRequest $request, Loan $loan)
    {
        DB::transaction(function () use ($request, $loan) {
            $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

            if ($loan->status !== Loan::STATUS_MENUNGGU) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $loan->update([
                'status' => Loan::STATUS_DITOLAK,
                'rejection_reason' => $request->validated('rejection_reason'),
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()->route('approvals.index')
            ->with('success', 'Pengajuan ditolak.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function loans(Request $request)
    {
        $query = Loan::with(['approver', 'details.inventory', 'returns.details.inventory'])
            ->latest('loan_date')
            ->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('loan_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('loan_date', '<=', $request->to_date);
        }

        // Nama atau identitas peminjam, bisa juga nomor peminjaman
        if ($request->filled('borrower')) {
            $keyword = '%' . $request->borrower . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('borrower_name', 'like', $keyword)
                    ->orWhere('nim', 'like', $keyword)
                    ->orWhere('nip', 'like', $keyword)
                    ->orWhere('loan_number', 'like', $keyword);
            });
        }

        if ($request->filled('borrower_type')) {
            $query->where('borrower_type', $request->borrower_type);
        }

        if ($request->filled('inventory_id')) {
            $query->whereHas('details', fn ($q) => $q->where('inventory_id', $request->inventory_id));
        }

        $loans = $query->paginate($this->perPage($request, $query))->withQueryString();
        $statusLabels = Loan::STATUS_LABELS;
        $tools = Inventory::orderBy('name')->get(['id', 'name', 'code']);

        return view('reports.loans', compact('loans', 'statusLabels', 'tools'));
    }

    public function inventories(Request $request)
    {
        $query = Inventory::query()->latest('id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $inventories = $query->paginate($this->perPage($request, $query))->withQueryString();

        return view('reports.inventories', compact('inventories'));
    }

    /** Di layar 15 baris per halaman. Mode cetak (?cetak=1) menampilkan semua baris sesuai filter. */
    private function perPage(Request $request, Builder $query): int
    {
        return $request->boolean('cetak') ? max(1, $query->clone()->count()) : 15;
    }
}

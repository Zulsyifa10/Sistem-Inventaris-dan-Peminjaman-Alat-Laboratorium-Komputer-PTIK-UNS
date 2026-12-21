<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function loans(Request $request)
    {
        $query = Loan::with(['approver'])
            ->withCount('details')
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

        $loans = $query->paginate(15)->withQueryString();
        $statusLabels = Loan::STATUS_LABELS;

        return view('reports.loans', compact('loans', 'statusLabels'));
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

        $inventories = $query->paginate(15)->withQueryString();

        return view('reports.inventories', compact('inventories'));
    }
}

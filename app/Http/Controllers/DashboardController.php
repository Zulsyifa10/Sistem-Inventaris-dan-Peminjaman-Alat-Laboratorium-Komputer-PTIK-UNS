<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Nilai awal. Semua pengecekan memakai Schema::hasTable() supaya dashboard
        // tetap aman dibuka walaupun tabel inventories/loans belum dibuat (sebelum BL-04/BL-07).
        $inv = [
            'types' => 0, 'baik' => 0, 'rusak_ringan' => 0, 'rusak_berat' => 0,
            'perbaikan' => 0, 'dipinjam' => 0, 'units' => 0,
        ];
        $lowStock = collect();
        $loanStats = ['menunggu' => 0, 'aktif' => 0, 'terlambat' => 0, 'selesai_bulan_ini' => 0];
        $recentLoans = collect();

        $statusLabels = class_exists(Loan::class)
            ? Loan::STATUS_LABELS
            : ['menunggu' => 'Menunggu Persetujuan', 'disetujui' => 'Disetujui (Dipinjam)', 'ditolak' => 'Ditolak',
               'sebagian_dikembalikan' => 'Sebagian Dikembalikan', 'selesai' => 'Selesai'];

        if (Schema::hasTable('inventories')) {
            $row = DB::table('inventories')
                ->where('is_active', true)
                ->selectRaw('COUNT(*) as types,
                    COALESCE(SUM(qty_baik),0) as baik,
                    COALESCE(SUM(qty_rusak_ringan),0) as rusak_ringan,
                    COALESCE(SUM(qty_rusak_berat),0) as rusak_berat,
                    COALESCE(SUM(qty_perbaikan),0) as perbaikan,
                    COALESCE(SUM(qty_dipinjam),0) as dipinjam')
                ->first();

            foreach (['types', 'baik', 'rusak_ringan', 'rusak_berat', 'perbaikan', 'dipinjam'] as $key) {
                $inv[$key] = (int) $row->{$key};
            }
            $inv['units'] = $inv['baik'] + $inv['rusak_ringan'] + $inv['rusak_berat'] + $inv['perbaikan'] + $inv['dipinjam'];

            // Alat dengan stok siap pinjam menipis
            $lowStock = DB::table('inventories')
                ->where('is_active', true)
                ->where('qty_baik', '<=', 2)
                ->orderBy('qty_baik')
                ->orderBy('name')
                ->limit(5)
                ->get(['name', 'code', 'qty_baik']);
        }

        if (Schema::hasTable('loans')) {
            $active = ['disetujui', 'sebagian_dikembalikan'];

            $loanStats['menunggu'] = DB::table('loans')->where('status', 'menunggu')->count();
            $loanStats['aktif'] = DB::table('loans')->whereIn('status', $active)->count();
            $loanStats['terlambat'] = DB::table('loans')
                ->whereIn('status', $active)
                ->whereDate('expected_return_date', '<', today())
                ->count();
            $loanStats['selesai_bulan_ini'] = DB::table('loans')
                ->where('status', 'selesai')
                ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count();

            $recentLoans = DB::table('loans')
                ->latest('id')
                ->limit(5)
                ->get(['id', 'loan_number', 'borrower_name', 'borrower_type', 'status', 'loan_date', 'expected_return_date'])
                ->map(function ($loan) {
                    $loan->loan_date_fmt = Carbon::parse($loan->loan_date)->format('d/m/Y');
                    $loan->return_date_fmt = Carbon::parse($loan->expected_return_date)->format('d/m/Y');

                    return $loan;
                });
        }

        return view('dashboard', compact('inv', 'lowStock', 'loanStats', 'recentLoans', 'statusLabels'));
    }
}

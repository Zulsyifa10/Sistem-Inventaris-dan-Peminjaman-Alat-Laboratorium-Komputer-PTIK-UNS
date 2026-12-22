<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClearanceLetterRequest;
use App\Models\ClearanceLetter;
use App\Models\Loan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClearanceLetterController extends Controller
{
    /** Form input NIM dan nama */
    public function index()
    {
        $letters = ClearanceLetter::with('issuer')->latest('issued_at')->take(10)->get();

        return view('clearance.index', compact('letters'));
    }

    /** Langkah 1: periksa apakah mahasiswa masih punya tanggungan */
    public function check(ClearanceLetterRequest $request)
    {
        $student = $request->validated();
        $loans = $this->outstandingLoans($student['nim']);

        return view('clearance.check', compact('student', 'loans'));
    }

    /** Langkah 2: terbitkan surat (pemeriksaan diulang di dalam transaksi) */
    public function store(ClearanceLetterRequest $request)
    {
        $data = $request->validated();

        $letter = DB::transaction(function () use ($data) {
            // Data bisa berubah sejak langkah "periksa", jadi cek ulang di sini
            if ($this->outstandingLoans($data['nim'])->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'nim' => 'Mahasiswa ini masih memiliki tanggungan peminjaman. Surat tidak dapat diterbitkan.',
                ]);
            }

            $now = now();
            $sequence = (int) ClearanceLetter::where('year', $now->year)->max('sequence') + 1;

            return ClearanceLetter::create([
                'letter_number' => ClearanceLetter::formatNumber($sequence, $now),
                'year' => $now->year,
                'sequence' => $sequence,
                'student_name' => $data['student_name'],
                'nim' => strtoupper($data['nim']),
                'issued_by' => auth()->id(),
                'issued_at' => $now,
            ]);
        });

        $letter->load('issuer');

        return Pdf::loadView('clearance.letter', ['letter' => $letter])
            ->setPaper('a4')
            ->download('surat-bebas-lab-' . $letter->nim . '.pdf');
    }

    /**
     * Transaksi yang masih menjadi tanggungan: alat sudah disetujui tetapi belum kembali semua.
     * Cek aturan di dokumen soal/template: jika pengajuan yang masih menunggu atau
     * alat rusak berat juga dihitung tanggungan, tambahkan di sini.
     */
    private function outstandingLoans(string $nim)
    {
        return Loan::with('details.inventory')
            ->where('nim', strtoupper($nim))
            ->whereIn('status', [Loan::STATUS_DISETUJUI, Loan::STATUS_SEBAGIAN])
            ->get();
    }
}

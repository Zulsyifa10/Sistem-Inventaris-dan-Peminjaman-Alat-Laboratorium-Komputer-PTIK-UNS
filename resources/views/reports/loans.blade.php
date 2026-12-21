<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        @media print { .no-print { display: none; } }
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .filter-form { display: flex; gap: 8px; flex-wrap: wrap; align-items: end; }
    </style>
</head>
<body>
    <h1>Laporan Peminjaman</h1>

    <div class="no-print" style="margin-bottom: 12px;">
        <a href="{{ route('reports.inventories') }}">Ke Laporan Inventaris</a>
        <button type="button" onclick="window.print()">Cetak Laporan</button>
    </div>

    <form method="GET" action="{{ route('reports.loans') }}" class="filter-form no-print">
        <div>
            <label>Status</label><br>
            <select name="status">
                <option value="">Semua Status</option>
                @foreach ($statusLabels as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Dari Tanggal</label><br>
            <input type="date" name="from_date" value="{{ request('from_date') }}">
        </div>
        <div>
            <label>Sampai Tanggal</label><br>
            <input type="date" name="to_date" value="{{ request('to_date') }}">
        </div>
        <button type="submit">Filter</button>
        <a href="{{ route('reports.loans') }}">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Peminjaman</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Jumlah Item</th>
                <th>Status</th>
                <th>Disetujui Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $index => $loan)
                <tr>
                    <td>{{ $loans->firstItem() + $index }}</td>
                    <td>{{ $loan->loan_number }}</td>
                    <td>{{ $loan->borrower_identity }}</td>
                    <td>{{ optional($loan->loan_date)->format('d-m-Y') }}</td>
                    <td>{{ optional($loan->expected_return_date)->format('d-m-Y') }}</td>
                    <td>{{ $loan->details_count }}</td>
                    <td>{{ $loan->status_label }}</td>
                    <td>{{ $loan->approver?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="no-print" style="margin-top: 12px;">
        {{ $loans->links() }}
    </div>
</body>
</html>

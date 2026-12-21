<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris</title>
    <style>
        @media print { .no-print { display: none; } }
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Laporan Inventaris</h1>

    <div class="no-print" style="margin-bottom: 12px;">
        <a href="{{ route('reports.loans') }}">Ke Laporan Peminjaman</a>
        <button type="button" onclick="window.print()">Cetak Laporan</button>
    </div>

    <form method="GET" action="{{ route('reports.inventories') }}" class="no-print">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode barang">
        <button type="submit">Cari</button>
        <a href="{{ route('reports.inventories') }}">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode / ID</th>
                <th>Nama Barang</th>
                <th>Stok / Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventories as $index => $item)
                <tr>
                    <td>{{ $inventories->firstItem() + $index }}</td>
                    <td>{{ $item->code ?? $item->kode_barang ?? $item->id }}</td>
                    <td>{{ $item->name ?? $item->nama_barang ?? '-' }}</td>
                    <td>{{ $item->stock ?? $item->quantity ?? $item->jumlah ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data inventaris.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="no-print" style="margin-top: 12px;">
        {{ $inventories->links() }}
    </div>
</body>
</html>

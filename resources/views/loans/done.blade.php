<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Peminjaman Berhasil - {{ $loan->loan_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 32px auto; padding: 0 16px; color: #1f2937; }
        h1 { margin-bottom: 8px; }
        .subtitle { color: #6b7280; margin-bottom: 24px; }
        .card { border: 1px solid #d1d5db; border-radius: 8px; padding: 20px; margin-bottom: 20px; background: #fff; }
        .alert-success { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .meta-grid { display: grid; grid-template-columns: 180px 1fr; gap: 8px 12px; }
        .meta-label { font-weight: 600; color: #374151; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; background: #fef3c7; color: #92400e; font-size: 13px; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; }
        th { background: #f3f4f6; }
        .actions { margin-top: 20px; display: flex; gap: 12px; }
        .btn { display: inline-block; padding: 9px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #2563eb; color: #fff; font-weight: 600; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
    </style>
</head>
<body>
    <h1>Pengajuan Peminjaman Tercatat</h1>
    <p class="subtitle">Simpan nomor transaksi berikut untuk keperluan konfirmasi dan pengambilan alat di laboratorium.</p>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h2>Ringkasan Pengajuan</h2>
        <div class="meta-grid">
            <div class="meta-label">Nomor Peminjaman</div>
            <div><strong>{{ $loan->loan_number }}</strong></div>

            <div class="meta-label">Status</div>
            <div><span class="badge">{{ str_replace('_', ' ', ucfirst($loan->status)) }}</span></div>

            <div class="meta-label">Jenis Peminjam</div>
            <div>{{ ucfirst($loan->borrower_type) }}</div>

            <div class="meta-label">Nama Peminjam</div>
            <div>{{ $loan->borrower_name }}</div>

            @if ($loan->nim)
                <div class="meta-label">NIM</div>
                <div>{{ $loan->nim }}</div>
            @endif

            @if ($loan->nip)
                <div class="meta-label">NIP</div>
                <div>{{ $loan->nip }}</div>
            @endif

            <div class="meta-label">Kontak</div>
            <div>{{ $loan->contact }}</div>

            <div class="meta-label">Tanggal Pinjam</div>
            <div>{{ $loan->loan_date->format('d-m-Y') }}</div>

            <div class="meta-label">Rencana Kembali</div>
            <div>{{ $loan->expected_return_date->format('d-m-Y') }}</div>

            <div class="meta-label">Keperluan</div>
            <div>{{ $loan->purpose }}</div>
        </div>
    </div>

    <div class="card">
        <h2>Daftar Alat yang Diajukan</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Alat</th>
                    <th style="width: 120px;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loan->details as $i => $detail)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $detail->inventory->name ?? ('Alat #' . $detail->inventory_id) }}</td>
                        <td>{{ $detail->quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Tidak ada detail alat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="actions">
        <a href="{{ route('loans.create') }}" class="btn btn-primary">Ajukan Peminjaman Baru</a>
        <a href="{{ url('/') }}" class="btn btn-secondary">Kembali ke Beranda</a>
    </div>
</body>
</html>

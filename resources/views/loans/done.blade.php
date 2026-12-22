<x-public-layout title="Pengajuan {{ $loan->loan_number }} - Lab Komputer PTIK UNS">
    @php
        $badgeColor = [
            'menunggu' => 'amber', 'disetujui' => 'blue', 'ditolak' => 'rose',
            'sebagian_dikembalikan' => 'violet', 'selesai' => 'green',
        ];
    @endphp

    <div class="mx-auto max-w-3xl space-y-5 px-4">
        <section class="form-card text-center">
            <span class="stat-icon green mx-auto"><x-icon name="check" /></span>
            <h2 class="mt-3 text-xl font-bold">Pengajuan berhasil tercatat</h2>
            <p class="mt-1 text-sm text-gray-500">Simpan nomor ini untuk konfirmasi dan pengambilan alat di laboratorium.</p>
            <p class="loan-number">{{ $loan->loan_number }}</p>
            <span class="badge {{ $badgeColor[$loan->status] ?? 'gray' }}">{{ $loan->status_label }}</span>
        </section>

        <section class="form-card">
            <h2 class="mb-4 font-bold">Ringkasan Pengajuan</h2>
            <dl class="summary-list">
                <div><dt>Nama peminjam</dt><dd>{{ $loan->borrower_name }}</dd></div>
                <div><dt>Jenis peminjam</dt><dd>{{ ucfirst($loan->borrower_type) }}</dd></div>
                @if ($loan->nim)
                    <div><dt>NIM</dt><dd>{{ $loan->nim }}</dd></div>
                @endif
                @if ($loan->nip)
                    <div><dt>NIP</dt><dd>{{ $loan->nip }}</dd></div>
                @endif
                <div><dt>Kontak</dt><dd>{{ $loan->contact }}</dd></div>
                <div><dt>Tanggal pinjam</dt><dd>{{ $loan->loan_date->format('d/m/Y') }}</dd></div>
                <div><dt>Rencana kembali</dt><dd>{{ $loan->expected_return_date->format('d/m/Y') }}</dd></div>
                <div class="wide"><dt>Keperluan</dt><dd>{{ $loan->purpose }}</dd></div>
            </dl>

            <h2 class="mb-2 mt-6 font-bold">Alat yang Diajukan</h2>
            <table class="w-full text-left text-sm">
                <thead class="border-b">
                    <tr>
                        <th class="px-3 py-2">No</th>
                        <th class="px-3 py-2">Nama Alat</th>
                        <th class="px-3 py-2 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loan->details as $detail)
                        <tr class="border-b">
                            <td class="px-3 py-2">{{ $loop->iteration }}</td>
                            <td class="px-3 py-2">{{ $detail->inventory->name ?? ('Alat #' . $detail->inventory_id) }}</td>
                            <td class="px-3 py-2 text-right">{{ $detail->quantity }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-3 py-6 text-center text-gray-500">Tidak ada detail alat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <div class="flex flex-wrap justify-center gap-3 print:hidden">
            <a href="{{ route('loans.create') }}" class="rounded-md bg-indigo-600 px-5 py-2.5 text-sm text-white hover:bg-indigo-700">Ajukan Peminjaman Baru</a>
            <button type="button" onclick="window.print()" class="rounded-md border px-5 py-2.5 text-sm text-gray-700 hover:bg-gray-50">Cetak Bukti</button>
        </div>
    </div>
</x-public-layout>

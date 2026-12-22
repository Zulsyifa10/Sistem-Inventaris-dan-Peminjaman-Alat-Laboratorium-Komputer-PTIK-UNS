<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Laporan Peminjaman</h2>
    </x-slot>

    @php
        $badgeColor = [
            'menunggu' => 'amber', 'disetujui' => 'blue', 'ditolak' => 'rose',
            'sebagian_dikembalikan' => 'violet', 'selesai' => 'green',
        ];
        $borrowerTypes = ['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'staf' => 'Staf'];
        $isFiltered = collect(['status', 'from_date', 'to_date', 'borrower', 'borrower_type', 'inventory_id'])
            ->contains(fn ($field) => request()->filled($field));

        // Keterangan filter yang ikut tercetak di bawah judul laporan
        $formatDate = fn ($value) => rescue(fn () => \Illuminate\Support\Carbon::parse($value)->format('d/m/Y'), '-', false);
        $note = 'Status: ' . ($statusLabels[request('status')] ?? 'Semua');
        $note .= request()->filled('from_date') ? ' | Dari ' . $formatDate(request('from_date')) : '';
        $note .= request()->filled('to_date') ? ' | Sampai ' . $formatDate(request('to_date')) : '';
        $note .= request()->filled('borrower') ? ' | Peminjam: ' . request('borrower') : '';
        $note .= isset($borrowerTypes[request('borrower_type')]) ? ' | Jenis: ' . $borrowerTypes[request('borrower_type')] : '';
        $note .= request()->filled('inventory_id') ? ' | Alat: ' . ($tools->firstWhere('id', request('inventory_id'))?->name ?? '-') : '';
    @endphp

    {{-- Kolom laporan ini banyak, jadi dicetak mendatar --}}
    <style>@media print { @page { size: A4 landscape; } }</style>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @include('reports._header', ['title' => 'Laporan Peminjaman Alat', 'note' => $note])

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <form method="GET" action="{{ route('reports.loans') }}" class="report-filter">
                    <div>
                        <label for="borrower" class="field-label">Peminjam</label>
                        <input type="text" name="borrower" id="borrower" value="{{ request('borrower') }}" placeholder="Nama, NIM, atau NIP" class="field-input">
                    </div>
                    <div>
                        <label for="borrower_type" class="field-label">Jenis peminjam</label>
                        <select name="borrower_type" id="borrower_type" class="field-input">
                            <option value="">Semua jenis</option>
                            @foreach ($borrowerTypes as $key => $label)
                                <option value="{{ $key }}" @selected(request('borrower_type') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="inventory_id" class="field-label">Alat</label>
                        <select name="inventory_id" id="inventory_id" class="field-input">
                            <option value="">Semua alat</option>
                            @foreach ($tools as $tool)
                                <option value="{{ $tool->id }}" @selected(request('inventory_id') == $tool->id)>{{ $tool->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="status" class="field-label">Status</label>
                        <select name="status" id="status" class="field-input">
                            <option value="">Semua status</option>
                            @foreach ($statusLabels as $key => $label)
                                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="from_date" class="field-label">Dari tanggal</label>
                        <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" class="field-input">
                    </div>
                    <div>
                        <label for="to_date" class="field-label">Sampai tanggal</label>
                        <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" class="field-input">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Terapkan</button>
                        <a href="{{ route('reports.loans') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Reset</a>
                    </div>
                </form>

                @if ($loans->total() > 0)
                    <p class="mb-3 text-sm text-gray-500">Menampilkan {{ $loans->firstItem() ?? 0 }}-{{ $loans->lastItem() ?? 0 }} dari {{ $loans->total() }} transaksi</p>
                @endif

                <div class="overflow-x-auto">
                    <table class="report-table w-full text-left text-sm">
                        <thead class="border-b bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2">No</th>
                                <th class="px-3 py-2">No. Peminjaman</th>
                                <th class="px-3 py-2">Peminjam</th>
                                <th class="px-3 py-2">Alat Dipinjam</th>
                                <th class="px-3 py-2">Tgl Pinjam</th>
                                <th class="px-3 py-2">Rencana Kembali</th>
                                <th class="px-3 py-2">Pengembalian Aktual</th>
                                <th class="px-3 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($loans as $index => $loan)
                                <tr class="border-b align-top">
                                    <td class="px-3 py-3">{{ $loans->firstItem() + $index }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 font-mono text-xs">{{ $loan->loan_number }}</td>
                                    <td class="px-3 py-3">
                                        <span class="font-medium">{{ $loan->borrower_name }}</span>
                                        <div class="text-xs text-gray-500">{{ ucfirst($loan->borrower_type) }}{{ ($loan->nim ?: $loan->nip) ? ', ' . ($loan->nim ?: $loan->nip) : '' }}</div>
                                    </td>
                                    <td class="px-3 py-3">
                                        @foreach ($loan->details as $detail)
                                            <div>{{ $detail->inventory->name ?? '-' }} ({{ $detail->quantity }})</div>
                                        @endforeach
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3">{{ $loan->loan_date?->format('d/m/Y') }}</td>
                                    <td class="whitespace-nowrap px-3 py-3">{{ $loan->expected_return_date?->format('d/m/Y') }}</td>
                                    <td class="px-3 py-3">
                                        @forelse ($loan->returns->sortBy('returned_at') as $return)
                                            <div class="mb-1">
                                                <span class="whitespace-nowrap">{{ $return->returned_at->format('d/m/Y H:i') }}</span>
                                                @foreach ($return->details as $item)
                                                    <div class="text-xs text-gray-500">{{ $item->inventory->name ?? '-' }}: {{ $item->quantity }} {{ strtolower(\App\Models\LoanReturnDetail::CONDITION_LABELS[$item->condition] ?? $item->condition) }}</div>
                                                @endforeach
                                            </div>
                                        @empty
                                            -
                                        @endforelse
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="badge {{ $badgeColor[$loan->status] ?? 'gray' }}">{{ $loan->status_label }}</span>
                                        @if ($loan->approver)
                                            <div class="mt-1 text-xs text-gray-500">oleh {{ $loan->approver->name }}</div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-12 text-center text-gray-500">
                                        {{ $isFiltered ? 'Tidak ada peminjaman yang cocok dengan filter ini.' : 'Belum ada data peminjaman.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 print:hidden">{{ $loans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

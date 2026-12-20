<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Persetujuan Peminjaman</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash />
            <x-error-summary />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <form method="GET" action="{{ route('approvals.index') }}" class="mb-4 flex items-end gap-3">
                    <div>
                        <label class="block text-xs text-gray-500">Tampilkan status</label>
                        <select name="status" class="rounded-md border-gray-300 text-sm shadow-sm" onchange="this.form.submit()">
                            @foreach (\App\Models\Loan::STATUS_LABELS as $value => $label)
                                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2">No. Transaksi</th>
                                <th class="px-3 py-2">Peminjam</th>
                                <th class="px-3 py-2">Alat</th>
                                <th class="px-3 py-2">Tgl Pinjam</th>
                                <th class="px-3 py-2">Rencana Kembali</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($loans as $loan)
                                <tr class="border-b align-top">
                                    <td class="px-3 py-2 font-mono text-xs">{{ $loan->loan_number }}</td>
                                    <td class="px-3 py-2">
                                        {{ $loan->borrower_name }} ({{ ucfirst($loan->borrower_type) }})
                                        <div class="text-xs text-gray-500">{{ $loan->borrower_identity }}</div>
                                    </td>
                                    <td class="px-3 py-2">
                                        @foreach ($loan->details as $detail)
                                            <div>{{ $detail->inventory->name ?? '-' }} x{{ $detail->quantity }}</div>
                                        @endforeach
                                    </td>
                                    <td class="px-3 py-2">{{ $loan->loan_date->format('d/m/Y') }}</td>
                                    <td class="px-3 py-2">{{ $loan->expected_return_date->format('d/m/Y') }}</td>
                                    <td class="px-3 py-2">{{ $loan->status_label }}</td>
                                    <td class="whitespace-nowrap px-3 py-2 text-right">
                                        <a href="{{ route('approvals.show', $loan) }}" class="rounded-md bg-indigo-600 px-3 py-1 text-white hover:bg-indigo-700">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-6 text-center text-gray-500">Tidak ada pengajuan dengan status ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $loans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

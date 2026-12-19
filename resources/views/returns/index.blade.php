<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Pengembalian Alat</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-medium">Transaksi yang Masih Aktif</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2">No. Transaksi</th>
                                <th class="px-3 py-2">Peminjam</th>
                                <th class="px-3 py-2">Alat</th>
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
                                        {{ $loan->borrower_name }}
                                        <div class="text-xs text-gray-500">{{ $loan->borrower_identity }}</div>
                                    </td>
                                    <td class="px-3 py-2">
                                        @foreach ($loan->details as $detail)
                                            <div>{{ $detail->inventory->name ?? '-' }} x{{ $detail->quantity }}</div>
                                        @endforeach
                                    </td>
                                    <td class="px-3 py-2">
                                        {{ $loan->expected_return_date->format('d/m/Y') }}
                                        @if ($loan->expected_return_date->isPast())
                                            <span class="ml-1 rounded bg-red-100 px-1.5 py-0.5 text-xs text-red-700">Terlambat</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $loan->status_label }}</td>
                                    <td class="whitespace-nowrap px-3 py-2 text-right">
                                        <a href="{{ route('returns.show', $loan) }}" class="text-gray-700 hover:underline">Detail</a>
                                        <a href="{{ route('returns.create', $loan) }}" class="ml-2 rounded-md bg-indigo-600 px-3 py-1 text-white hover:bg-indigo-700">Catat Pengembalian</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-6 text-center text-gray-500">Tidak ada transaksi yang menunggu pengembalian.</td>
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

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Detail Transaksi: {{ $loan->loan_number }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            <x-flash />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <dl class="grid grid-cols-1 gap-y-2 text-sm md:grid-cols-2">
                    <div><dt class="inline text-gray-500">Peminjam: </dt><dd class="inline font-medium">{{ $loan->borrower_name }} ({{ ucfirst($loan->borrower_type) }})</dd></div>
                    <div><dt class="inline text-gray-500">Identitas: </dt><dd class="inline">{{ $loan->borrower_identity }}</dd></div>
                    <div><dt class="inline text-gray-500">Kontak: </dt><dd class="inline">{{ $loan->contact }}</dd></div>
                    <div><dt class="inline text-gray-500">Status: </dt><dd class="inline font-medium">{{ $loan->status_label }}</dd></div>
                    <div><dt class="inline text-gray-500">Tanggal pinjam: </dt><dd class="inline">{{ $loan->loan_date->format('d/m/Y') }}</dd></div>
                    <div><dt class="inline text-gray-500">Rencana kembali: </dt><dd class="inline">{{ $loan->expected_return_date->format('d/m/Y') }}</dd></div>
                    <div class="md:col-span-2"><dt class="inline text-gray-500">Tujuan: </dt><dd class="inline">{{ $loan->purpose }}</dd></div>
                </dl>

                <h3 class="mb-2 mt-6 font-medium">Alat yang Dipinjam</h3>
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-3 py-2">Alat</th>
                            <th class="px-3 py-2">Dipinjam</th>
                            <th class="px-3 py-2">Sudah Kembali</th>
                            <th class="px-3 py-2">Sisa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loan->details as $detail)
                            <tr class="border-b">
                                <td class="px-3 py-2">{{ $detail->inventory->name ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $detail->quantity }}</td>
                                <td class="px-3 py-2">{{ $returned[$detail->inventory_id] ?? 0 }}</td>
                                <td class="px-3 py-2 font-semibold">{{ $remaining[$detail->inventory_id] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-6 flex gap-3">
                    @if ($loan->canBeReturned())
                        <a href="{{ route('returns.create', $loan) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Catat Pengembalian</a>
                    @endif
                    <a href="{{ route('returns.index') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Kembali</a>
                </div>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-3 font-medium">Riwayat Pengembalian</h3>

                @forelse ($loan->returns->sortBy('returned_at') as $return)
                    <div class="mb-4 rounded-md border p-4 text-sm">
                        <p class="text-gray-600">
                            {{ $return->returned_at->format('d/m/Y H:i') }}
                            &middot; diterima oleh {{ $return->receiver->name ?? '-' }}
                        </p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($return->details as $d)
                                <li>
                                    {{ $d->inventory->name ?? '-' }}: {{ $d->quantity }}
                                    ({{ \App\Models\LoanReturnDetail::CONDITION_LABELS[$d->condition] ?? $d->condition }})
                                    @if ($d->damage_note) &mdash; {{ $d->damage_note }} @endif
                                </li>
                            @endforeach
                        </ul>
                        @if ($return->notes)
                            <p class="mt-2 text-gray-600">Catatan: {{ $return->notes }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada pengembalian tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

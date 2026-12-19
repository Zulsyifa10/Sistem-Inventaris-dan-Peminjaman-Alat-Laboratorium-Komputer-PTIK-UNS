<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Catat Pengembalian: {{ $loan->loan_number }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <x-flash />
            <x-error-summary />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <p class="mb-4 text-sm text-gray-600">
                    Peminjam: <strong>{{ $loan->borrower_name }}</strong> ({{ $loan->borrower_identity }}).
                    Isi jumlah yang dikembalikan sesuai kondisinya. Kosongkan (atau isi 0) untuk alat yang belum dikembalikan.
                </p>

                <form action="{{ route('returns.store', $loan) }}" method="POST">
                    @csrf

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-3 py-2">Alat</th>
                                    <th class="px-3 py-2">Dipinjam</th>
                                    <th class="px-3 py-2">Sisa</th>
                                    <th class="px-3 py-2">Kembali: Baik</th>
                                    <th class="px-3 py-2">Rusak Ringan</th>
                                    <th class="px-3 py-2">Rusak Berat</th>
                                    <th class="px-3 py-2">Catatan Kerusakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($loan->details as $detail)
                                    @php($sisa = $remaining[$detail->inventory_id] ?? 0)
                                    <tr class="border-b align-top">
                                        <td class="px-3 py-2 font-medium">{{ $detail->inventory->name ?? '-' }}</td>
                                        <td class="px-3 py-2">{{ $detail->quantity }}</td>
                                        <td class="px-3 py-2 font-semibold">{{ $sisa }}</td>

                                        @if ($sisa > 0)
                                            @foreach (['baik', 'rusak_ringan', 'rusak_berat'] as $cond)
                                                <td class="px-3 py-2">
                                                    <input type="number" min="0" max="{{ $sisa }}"
                                                           name="returns[{{ $detail->inventory_id }}][{{ $cond }}]"
                                                           value="{{ old('returns.' . $detail->inventory_id . '.' . $cond, 0) }}"
                                                           class="w-20 rounded-md border-gray-300 text-sm shadow-sm">
                                                </td>
                                            @endforeach
                                            <td class="px-3 py-2">
                                                <input type="text" maxlength="255" name="returns[{{ $detail->inventory_id }}][note]"
                                                       value="{{ old('returns.' . $detail->inventory_id . '.note') }}"
                                                       placeholder="Opsional"
                                                       class="w-full rounded-md border-gray-300 text-sm shadow-sm">
                                            </td>
                                        @else
                                            <td colspan="4" class="px-3 py-2 text-green-700">Sudah dikembalikan semua</td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Catatan Umum (opsional)</label>
                        <textarea id="notes" name="notes" rows="2"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('notes') }}</textarea>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Simpan Pengembalian</button>
                        <a href="{{ route('returns.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

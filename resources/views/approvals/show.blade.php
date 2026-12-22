<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Detail Pengajuan: {{ $loan->loan_number }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            <x-flash />
            <x-error-summary />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <dl class="grid grid-cols-1 gap-y-2 text-sm md:grid-cols-2">
                    <div><dt class="inline text-gray-500">Peminjam: </dt><dd class="inline font-medium">{{ $loan->borrower_name }} ({{ ucfirst($loan->borrower_type) }})</dd></div>
                    <div><dt class="inline text-gray-500">Identitas: </dt><dd class="inline">{{ $loan->borrower_identity }}</dd></div>
                    <div><dt class="inline text-gray-500">Kontak: </dt><dd class="inline">{{ $loan->contact }}</dd></div>
                    <div><dt class="inline text-gray-500">Status: </dt><dd class="inline font-medium">{{ $loan->status_label }}</dd></div>
                    <div><dt class="inline text-gray-500">Tanggal pinjam: </dt><dd class="inline">{{ $loan->loan_date->format('d/m/Y') }}</dd></div>
                    <div><dt class="inline text-gray-500">Rencana kembali: </dt><dd class="inline">{{ $loan->expected_return_date->format('d/m/Y') }}</dd></div>
                    <div class="md:col-span-2"><dt class="inline text-gray-500">Tujuan: </dt><dd class="inline">{{ $loan->purpose }}</dd></div>

                    @if ($loan->status === \App\Models\Loan::STATUS_DITOLAK)
                        <div class="md:col-span-2"><dt class="inline text-gray-500">Alasan penolakan: </dt><dd class="inline text-red-700">{{ $loan->rejection_reason }}</dd></div>
                    @endif
                    @if ($loan->approved_at)
                        <div class="md:col-span-2">
                            <dt class="inline text-gray-500">Diproses oleh: </dt>
                            <dd class="inline">{{ $loan->approver->name ?? '-' }} pada {{ $loan->approved_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    @endif
                </dl>

                <h3 class="mb-2 mt-6 font-medium">Alat yang Diminta</h3>
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-3 py-2">Alat</th>
                            <th class="px-3 py-2">Diminta</th>
                            <th class="px-3 py-2">Stok Baik Saat Ini</th>
                            <th class="px-3 py-2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loan->details as $detail)
                            @php
                                $inventory = $detail->inventory;
                                $enough = $inventory && $inventory->is_active && $inventory->qty_baik >= $detail->quantity;
                            @endphp
                            <tr class="border-b">
                                <td class="px-3 py-2">{{ $inventory->name ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $detail->quantity }}</td>
                                <td class="px-3 py-2">{{ $inventory->qty_baik ?? 0 }}</td>
                                <td class="px-3 py-2">
                                    @if ($loan->status === \App\Models\Loan::STATUS_MENUNGGU)
                                        @if ($enough)
                                            <span class="rounded bg-green-100 px-2 py-0.5 text-xs text-green-800">Stok cukup</span>
                                        @else
                                            <span class="rounded bg-red-100 px-2 py-0.5 text-xs text-red-800">Stok tidak cukup</span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($loan->status === \App\Models\Loan::STATUS_MENUNGGU)
                    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                        <form action="{{ route('approvals.approve', $loan) }}" method="POST"
                              onsubmit="return confirm('Setujui pengajuan ini? Stok akan diperbarui.')">
                            @csrf
                            <p class="mb-2 text-sm text-gray-600">Stok akan dikurangi dari kondisi baik dan dicatat sebagai dipinjam.</p>
                            <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">Setujui Pengajuan</button>
                        </form>

                        <form action="{{ route('approvals.reject', $loan) }}" method="POST">
                            @csrf
                            <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Alasan penolakan</label>
                            <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                                      class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">{{ old('rejection_reason') }}</textarea>
                            @error('rejection_reason')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <button type="submit" class="mt-2 rounded-md bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-700">Tolak Pengajuan</button>
                        </form>
                    </div>
                @endif

                <div class="mt-6">
                    <a href="{{ route('approvals.index') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

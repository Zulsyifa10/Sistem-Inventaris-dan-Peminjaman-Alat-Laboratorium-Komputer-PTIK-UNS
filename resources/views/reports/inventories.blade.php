<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Laporan Inventaris</h2>
    </x-slot>

    @php
        $columns = [
            'qty_baik' => 'Baik', 'qty_rusak_ringan' => 'Rusak Ringan', 'qty_rusak_berat' => 'Rusak Berat',
            'qty_perbaikan' => 'Perbaikan', 'qty_dipinjam' => 'Dipinjam',
        ];
        $note = request()->filled('search') ? 'Pencarian: ' . request('search') : 'Semua inventaris';
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @include('reports._header', ['title' => 'Laporan Inventaris Alat', 'note' => $note])

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <form method="GET" action="{{ route('reports.inventories') }}" class="report-filter">
                    <div class="grow">
                        <label for="search" class="field-label">Cari barang</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nama atau kode barang" class="field-input">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Cari</button>
                        <a href="{{ route('reports.inventories') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Reset</a>
                    </div>
                </form>

                @if ($inventories->total() > 0)
                    <p class="mb-3 text-sm text-gray-500">Menampilkan {{ $inventories->firstItem() ?? 0 }}-{{ $inventories->lastItem() ?? 0 }} dari {{ $inventories->total() }} barang</p>
                @endif

                <div class="overflow-x-auto">
                    <table class="report-table w-full text-left text-sm">
                        <thead class="border-b bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2">No</th>
                                <th class="px-3 py-2">Kode</th>
                                <th class="px-3 py-2">Nama Barang</th>
                                @foreach ($columns as $label)
                                    <th class="px-3 py-2 text-right">{{ $label }}</th>
                                @endforeach
                                <th class="px-3 py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inventories as $index => $item)
                                <tr class="border-b">
                                    <td class="px-3 py-3">{{ $inventories->firstItem() + $index }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 font-mono text-xs">{{ $item->code }}</td>
                                    <td class="px-3 py-3 font-medium">{{ $item->name }}</td>
                                    @foreach ($columns as $column => $label)
                                        <td @class(['px-3 py-3 text-right tabular-nums', 'is-zero' => $item->$column == 0])>{{ $item->$column }}</td>
                                    @endforeach
                                    <td class="px-3 py-3 text-right font-semibold tabular-nums">{{ $item->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-3 py-12 text-center text-gray-500">
                                        {{ request()->filled('search') ? 'Tidak ada barang yang cocok dengan pencarian ini.' : 'Belum ada data inventaris.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 print:hidden">{{ $inventories->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

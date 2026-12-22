<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Inventaris Alat Laboratorium</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                {{-- FILTER & PENCARIAN --}}
                <form method="GET" action="{{ route('inventories.index') }}" class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-6">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama..."
                           class="rounded-md border-gray-300 text-sm shadow-sm md:col-span-2">

                    <select name="category_id" class="rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>

                    <select name="location_id" class="rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="">Semua lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected(request('location_id') == $location->id)>{{ $location->name }}</option>
                        @endforeach
                    </select>

                    <select name="condition" class="rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="">Semua kondisi</option>
                        @foreach (['baik' => 'Ada yang baik', 'rusak_ringan' => 'Ada rusak ringan', 'rusak_berat' => 'Ada rusak berat', 'dalam_perbaikan' => 'Ada dalam perbaikan'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('condition') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <select name="availability" class="rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="">Semua ketersediaan</option>
                        <option value="tersedia" @selected(request('availability') === 'tersedia')>Tersedia (stok baik &gt; 0)</option>
                        <option value="habis" @selected(request('availability') === 'habis')>Habis (stok baik = 0)</option>
                    </select>

                    <div class="flex gap-2 md:col-span-6">
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Cari</button>
                        <a href="{{ route('inventories.index') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Reset</a>
                        <a href="{{ route('inventories.create') }}" class="ml-auto rounded-md bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">+ Tambah Inventaris</a>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2">Kode</th>
                                <th class="px-3 py-2">Nama</th>
                                <th class="px-3 py-2">Kategori</th>
                                <th class="px-3 py-2">Lokasi</th>
                                <th class="px-3 py-2">Stok per Kondisi</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inventories as $inventory)
                                <tr class="border-b align-top">
                                    <td class="px-3 py-2 font-mono text-xs">{{ $inventory->code }}</td>
                                    <td class="px-3 py-2 font-medium">{{ $inventory->name }}</td>
                                    <td class="px-3 py-2">{{ $inventory->category->name ?? '-' }}</td>
                                    <td class="px-3 py-2">{{ $inventory->location->name ?? '-' }}</td>
                                    <td class="px-3 py-2"><x-stock-badges :inventory="$inventory" /></td>
                                    <td class="px-3 py-2">
                                        @if ($inventory->is_active)
                                            <span class="text-green-700">Aktif</span>
                                        @else
                                            <span class="text-gray-500">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2 text-right">
                                        <a href="{{ route('inventories.show', $inventory) }}" class="text-gray-700 hover:underline">Detail</a>
                                        <a href="{{ route('inventories.edit', $inventory) }}" class="ml-2 text-indigo-600 hover:underline">Edit</a>
                                        <form action="{{ route('inventories.destroy', $inventory) }}" method="POST" class="ml-2 inline"
                                              onsubmit="return confirm('Hapus inventaris ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-6 text-center text-gray-500">Tidak ada data inventaris.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $inventories->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

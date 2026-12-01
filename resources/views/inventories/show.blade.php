<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Detail Inventaris</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 md:flex-row">
                    @if ($inventory->photo)
                        <img src="{{ asset('storage/' . $inventory->photo) }}" alt="Foto {{ $inventory->name }}"
                             class="h-40 w-40 rounded border object-cover">
                    @endif

                    <dl class="grid flex-1 grid-cols-3 gap-y-2 text-sm">
                        <dt class="text-gray-500">Kode</dt><dd class="col-span-2 font-mono">{{ $inventory->code }}</dd>
                        <dt class="text-gray-500">Nama</dt><dd class="col-span-2 font-medium">{{ $inventory->name }}</dd>
                        <dt class="text-gray-500">Kategori</dt><dd class="col-span-2">{{ $inventory->category->name ?? '-' }}</dd>
                        <dt class="text-gray-500">Lokasi</dt><dd class="col-span-2">{{ $inventory->location->name ?? '-' }}</dd>
                        <dt class="text-gray-500">Status</dt><dd class="col-span-2">{{ $inventory->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
                        <dt class="text-gray-500">Deskripsi</dt><dd class="col-span-2">{{ $inventory->description ?: '-' }}</dd>
                    </dl>
                </div>

                <h3 class="mb-2 mt-6 font-medium">Rincian Stok</h3>
                <table class="w-full text-left text-sm">
                    <tbody>
                        <tr class="border-b"><td class="py-2">Baik (siap dipinjam)</td><td class="py-2 text-right">{{ $inventory->qty_baik }}</td></tr>
                        <tr class="border-b"><td class="py-2">Rusak ringan</td><td class="py-2 text-right">{{ $inventory->qty_rusak_ringan }}</td></tr>
                        <tr class="border-b"><td class="py-2">Rusak berat</td><td class="py-2 text-right">{{ $inventory->qty_rusak_berat }}</td></tr>
                        <tr class="border-b"><td class="py-2">Dalam perbaikan</td><td class="py-2 text-right">{{ $inventory->qty_perbaikan }}</td></tr>
                        <tr class="border-b"><td class="py-2">Sedang dipinjam</td><td class="py-2 text-right">{{ $inventory->qty_dipinjam }}</td></tr>
                        <tr class="font-semibold"><td class="py-2">Total unit</td><td class="py-2 text-right">{{ $inventory->total }}</td></tr>
                    </tbody>
                </table>

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('inventories.edit', $inventory) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Edit</a>
                    <a href="{{ route('inventories.index') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

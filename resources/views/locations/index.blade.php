<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Lokasi Penyimpanan</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
            <x-flash />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-medium">Daftar Lokasi</h3>
                    <a href="{{ route('locations.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">+ Tambah Lokasi</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-3 py-2">No</th>
                                <th class="px-3 py-2">Nama</th>
                                <th class="px-3 py-2">Deskripsi</th>
                                <th class="px-3 py-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($locations as $location)
                                <tr class="border-b">
                                    <td class="px-3 py-2">{{ $locations->firstItem() + $loop->index }}</td>
                                    <td class="px-3 py-2 font-medium">{{ $location->name }}</td>
                                    <td class="px-3 py-2 text-gray-600">{{ $location->description ?: '-' }}</td>
                                    <td class="px-3 py-2 text-right">
                                        <a href="{{ route('locations.edit', $location) }}" class="text-indigo-600 hover:underline">Edit</a>
                                        <form action="{{ route('locations.destroy', $location) }}" method="POST" class="ml-3 inline"
                                              onsubmit="return confirm('Hapus lokasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-6 text-center text-gray-500">Belum ada lokasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $locations->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

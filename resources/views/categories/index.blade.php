<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-semibold">Kategori</h1>
            <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Kategori</a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <table class="w-full border text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">Nama</th>
                    <th class="p-2">Deskripsi</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-t">
                        <td class="p-2">{{ $category->name }}</td>
                        <td class="p-2">{{ $category->description }}</td>
                        <td class="p-2 flex gap-2">
                            <a href="{{ route('categories.edit', $category) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-4 text-center">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $categories->links() }}</div>
    </div>
</x-app-layout>
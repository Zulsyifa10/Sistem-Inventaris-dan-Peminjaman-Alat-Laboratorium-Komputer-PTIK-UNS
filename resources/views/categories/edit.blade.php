<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h1 class="text-xl font-semibold mb-4">Ubah Kategori</h1>
        <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full border rounded p-2">
                @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">Deskripsi</label>
                <textarea name="description" class="w-full border rounded p-2">{{ old('description', $category->description) }}</textarea>
                @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Perbarui</button>
            <a href="{{ route('categories.index') }}" class="ml-2">Batal</a>
        </form>
    </div>
</x-app-layout>
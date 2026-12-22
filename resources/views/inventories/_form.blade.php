@csrf

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label for="code" class="block text-sm font-medium text-gray-700">Kode Inventaris</label>
        <input id="code" name="code" type="text" value="{{ old('code', $inventory->code ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        @error('code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama Alat</label>
        <input id="name" name="name" type="text" value="{{ old('name', $inventory->name ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori</label>
        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $inventory->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="location_id" class="block text-sm font-medium text-gray-700">Lokasi Penyimpanan</label>
        <select id="location_id" name="location_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <option value="">-- Pilih lokasi --</option>
            @foreach ($locations as $location)
                <option value="{{ $location->id }}" @selected(old('location_id', $inventory->location_id ?? '') == $location->id)>
                    {{ $location->name }}
                </option>
            @endforeach
        </select>
        @error('location_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi (opsional)</label>
        <textarea id="description" name="description" rows="3"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $inventory->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @isset($inventory)
        {{-- MODE EDIT: stok diatur per kondisi --}}
        <div>
            <label for="qty_baik" class="block text-sm font-medium text-gray-700">Jumlah Baik (siap dipinjam)</label>
            <input id="qty_baik" name="qty_baik" type="number" min="0" value="{{ old('qty_baik', $inventory->qty_baik) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @error('qty_baik') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="qty_rusak_ringan" class="block text-sm font-medium text-gray-700">Jumlah Rusak Ringan</label>
            <input id="qty_rusak_ringan" name="qty_rusak_ringan" type="number" min="0" value="{{ old('qty_rusak_ringan', $inventory->qty_rusak_ringan) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @error('qty_rusak_ringan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="qty_rusak_berat" class="block text-sm font-medium text-gray-700">Jumlah Rusak Berat</label>
            <input id="qty_rusak_berat" name="qty_rusak_berat" type="number" min="0" value="{{ old('qty_rusak_berat', $inventory->qty_rusak_berat) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @error('qty_rusak_berat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="qty_perbaikan" class="block text-sm font-medium text-gray-700">Jumlah Dalam Perbaikan</label>
            <input id="qty_perbaikan" name="qty_perbaikan" type="number" min="0" value="{{ old('qty_perbaikan', $inventory->qty_perbaikan) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @error('qty_perbaikan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Sedang Dipinjam (otomatis)</label>
            <input type="number" value="{{ $inventory->qty_dipinjam }}" disabled
                   class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
            <p class="mt-1 text-xs text-gray-500">Nilai ini berubah otomatis oleh proses peminjaman dan pengembalian.</p>
        </div>
        <div>
            <label for="is_active" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="is_active" name="is_active" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="1" @selected((string) old('is_active', (int) $inventory->is_active) === '1')>Aktif</option>
                <option value="0" @selected((string) old('is_active', (int) $inventory->is_active) === '0')>Nonaktif</option>
            </select>
            @error('is_active') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    @else
        {{-- MODE TAMBAH: jumlah total + kondisi awal --}}
        <div>
            <label for="quantity" class="block text-sm font-medium text-gray-700">Jumlah</label>
            <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @error('quantity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="condition" class="block text-sm font-medium text-gray-700">Kondisi</label>
            <select id="condition" name="condition" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                @foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat', 'dalam_perbaikan' => 'Dalam Perbaikan'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('condition', 'baik') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('condition') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    @endisset

    <div class="md:col-span-2">
        <label for="photo" class="block text-sm font-medium text-gray-700">Foto (opsional, JPG/PNG maks 2 MB)</label>
        @isset($inventory)
            @if ($inventory->photo)
                <img src="{{ asset('storage/' . $inventory->photo) }}" alt="Foto {{ $inventory->name }}" class="mb-2 h-24 rounded border">
            @endif
        @endisset
        <input id="photo" name="photo" type="file" accept="image/png,image/jpeg" class="mt-1 block w-full text-sm">
        @error('photo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Simpan</button>
    <a href="{{ route('inventories.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
</div>

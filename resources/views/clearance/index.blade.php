<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Surat Keterangan Bebas Laboratorium</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 sm:px-6 lg:px-8">
            <x-flash />
            <x-error-summary />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <p class="mb-4 text-sm text-gray-600">
                    Masukkan data mahasiswa. Sistem akan memeriksa apakah masih ada alat yang belum dikembalikan.
                </p>

                <form action="{{ route('clearance.check') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="student_name" class="block text-sm font-medium text-gray-700">Nama Mahasiswa</label>
                        <input id="student_name" name="student_name" type="text" value="{{ old('student_name') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('student_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nim" class="block text-sm font-medium text-gray-700">NIM</label>
                        <input id="nim" name="nim" type="text" value="{{ old('nim') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('nim') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">Periksa Tanggungan</button>
                </form>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-3 font-medium">Surat yang Pernah Diterbitkan (10 terakhir)</h3>
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-3 py-2">Nomor Surat</th>
                            <th class="px-3 py-2">Nama</th>
                            <th class="px-3 py-2">NIM</th>
                            <th class="px-3 py-2">Diterbitkan</th>
                            <th class="px-3 py-2">Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($letters as $letter)
                            <tr class="border-b">
                                <td class="px-3 py-2 font-mono text-xs">{{ $letter->letter_number }}</td>
                                <td class="px-3 py-2">{{ $letter->student_name }}</td>
                                <td class="px-3 py-2">{{ $letter->nim }}</td>
                                <td class="px-3 py-2">{{ $letter->issued_at->format('d/m/Y H:i') }}</td>
                                <td class="px-3 py-2">{{ $letter->issuer->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-3 py-4 text-center text-gray-500">Belum ada surat diterbitkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

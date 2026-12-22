<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Hasil Pemeriksaan Tanggungan</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <x-error-summary />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <dl class="mb-4 grid grid-cols-3 gap-y-1 text-sm">
                    <dt class="text-gray-500">Nama</dt><dd class="col-span-2 font-medium">{{ $student['student_name'] }}</dd>
                    <dt class="text-gray-500">NIM</dt><dd class="col-span-2 font-medium">{{ strtoupper($student['nim']) }}</dd>
                </dl>

                @if ($loans->isNotEmpty())
                    <div class="rounded-md border border-red-300 bg-red-50 p-4 text-sm text-red-800">
                        <p class="font-semibold">Surat tidak dapat diterbitkan. Mahasiswa ini masih memiliki tanggungan:</p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($loans as $loan)
                                <li>
                                    {{ $loan->loan_number }} ({{ $loan->status_label }}):
                                    @foreach ($loan->details as $detail)
                                        {{ $detail->inventory->name ?? '-' }} x{{ $detail->quantity }}@if (! $loop->last), @endif
                                    @endforeach
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="rounded-md border border-green-300 bg-green-50 p-4 text-sm text-green-800">
                        Tidak ada tanggungan peminjaman. Surat dapat diterbitkan.
                    </div>

                    <form action="{{ route('clearance.store') }}" method="POST" class="mt-4"
                          onsubmit="return confirm('Terbitkan surat bebas laboratorium untuk mahasiswa ini?')">
                        @csrf
                        <input type="hidden" name="student_name" value="{{ $student['student_name'] }}">
                        <input type="hidden" name="nim" value="{{ $student['nim'] }}">
                        <button type="submit" class="rounded-md bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">Konfirmasi dan Terbitkan (PDF)</button>
                    </form>
                @endif

                <div class="mt-6">
                    <a href="{{ route('clearance.index') }}" class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

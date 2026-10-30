{{-- Pesan sukses/error dari session. Hapus pemakaiannya jika layout BL-01 sudah menampilkan pesan yang sama. --}}
@if (session('success'))
    <div class="mb-4 rounded-md border border-green-300 bg-green-100 px-4 py-3 text-sm text-green-800">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded-md border border-red-300 bg-red-100 px-4 py-3 text-sm text-red-800">
        {{ session('error') }}
    </div>
@endif

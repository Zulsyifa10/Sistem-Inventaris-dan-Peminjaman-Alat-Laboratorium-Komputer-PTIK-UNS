<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Inventaris Lab PTIK UNS') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-uns.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <div class="auth-wrap">

        {{-- Panel kiri: identitas aplikasi (tampil di layar lebar) --}}
        <section class="auth-hero">
            <div class="side-brand" style="padding:0">
                <x-brand-logo />
                <div>
                    <div class="side-brand-title">Inventaris Lab</div>
                    <div class="side-brand-sub">PTIK UNS</div>
                </div>
            </div>

            <h1>Kelola alat laboratorium dengan rapi dan transparan.</h1>
            <p>Sistem Inventaris dan Peminjaman Alat Laboratorium Komputer, Program Studi Pendidikan Teknik Informatika dan Komputer, Universitas Sebelas Maret.</p>

            <ul class="auth-points">
                <li><x-icon name="box" /> Stok alat tercatat per kondisi: baik, rusak, perbaikan, dan dipinjam.</li>
                <li><x-icon name="check" /> Persetujuan peminjaman dengan stok yang selalu konsisten.</li>
                <li><x-icon name="return" /> Pengembalian sebagian dan riwayat kondisi alat.</li>
                <li><x-icon name="doc" /> Laporan dan surat keterangan bebas laboratorium.</li>
            </ul>
        </section>

        {{-- Panel kanan: form login --}}
        <section class="auth-panel">
            <div class="auth-card">
                <div class="mobile-brand">
                    <x-brand-logo />
                    <div>
                        <div style="font-weight:700">Inventaris Lab</div>
                        <div style="font-size:.72rem;color:#64748b">PTIK UNS</div>
                    </div>
                </div>

                <h2>Masuk ke Sistem</h2>
                <p class="auth-sub">Khusus petugas laboratorium. Gunakan akun yang diberikan admin.</p>

                {{ $slot }}
            </div>

            <p class="auth-foot">
                Ingin meminjam alat? <a href="{{ Route::has('loans.create') ? route('loans.create') : url('/') }}" style="color:#4f46e5;font-weight:600">Isi formulir peminjaman</a>
            </p>
        </section>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Peminjaman Alat Laboratorium PTIK UNS' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-uns.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-body">
    <header class="public-hero">
        <div class="public-top">
            <a href="{{ route('login') }}">Login Petugas</a>
        </div>

        <div class="brand">
            <x-brand-logo />
            Laboratorium Komputer PTIK UNS
        </div>
        <h1>Peminjaman Alat Laboratorium</h1>
        <p>Ajukan peminjaman alat secara online. Pengajuan akan diperiksa petugas sebelum alat dapat diambil.</p>

        <div class="public-steps">
            <span><b>1</b> Isi formulir</span>
            <span><b>2</b> Menunggu persetujuan</span>
            <span><b>3</b> Ambil dan kembalikan alat</span>
        </div>
    </header>

    <main class="public-main">
        {{ $slot }}
    </main>

    <footer class="public-foot">
        &copy; {{ date('Y') }} Laboratorium Komputer PTIK UNS, Universitas Sebelas Maret
    </footer>
</body>
</html>

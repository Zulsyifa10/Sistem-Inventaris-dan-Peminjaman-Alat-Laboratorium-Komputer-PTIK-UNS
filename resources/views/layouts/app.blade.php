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
<body class="app-body">
    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="app-shell">

        {{-- Latar gelap saat sidebar dibuka di layar kecil --}}
        <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false" class="sidebar-overlay"></div>

        <aside class="sidebar" :class="{ 'is-open': sidebarOpen }">
            @include('layouts.sidebar')
        </aside>

        <div class="app-main">
            <header class="topbar">
                <button type="button" class="menu-btn" @click="sidebarOpen = true" aria-label="Buka menu">
                    <x-icon name="menu" />
                </button>

                <div class="topbar-title">
                    @isset($header)
                        {{ $header }}
                    @endisset
                </div>

                <div class="user-chip">
                    <span>Halo, <strong>{{ auth()->user()->name }}</strong></span>
                    <span class="avatar" style="width:2rem;height:2rem;font-size:.8rem">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
            </header>

            <main class="app-content">
                {{ $slot }}
            </main>

            <footer class="app-footer">
                &copy; {{ date('Y') }} Laboratorium Komputer PTIK UNS
            </footer>
        </div>
    </div>
</body>
</html>

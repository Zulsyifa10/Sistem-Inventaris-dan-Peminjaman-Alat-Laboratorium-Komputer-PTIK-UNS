{{--
    Sidebar utama. Menu muncul otomatis sesuai role dan route yang sudah aktif (Route::has),
    jadi file ini tidak perlu diedit lagi saat kartu baru selesai.
    Variabel $pendingLoans disuplai oleh View Composer di AppServiceProvider (lihat potongan_manual/03).
--}}
@php
    $user = auth()->user();
    $pending = $pendingLoans ?? 0;
    $canCheck = fn (array $roles) => ! method_exists($user, 'hasAnyRole') || $user->hasAnyRole($roles);

    $groups = [
        ['label' => 'Menu Utama', 'roles' => null, 'items' => [
            ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
        ]],
        ['label' => 'Data Master', 'roles' => ['admin'], 'items' => [
            ['route' => 'categories.index', 'match' => 'categories.*', 'label' => 'Kategori', 'icon' => 'tag'],
            ['route' => 'locations.index', 'match' => 'locations.*', 'label' => 'Lokasi', 'icon' => 'pin'],
            ['route' => 'inventories.index', 'match' => 'inventories.*', 'label' => 'Inventaris', 'icon' => 'box'],
        ]],
        ['label' => 'Peminjaman', 'roles' => ['admin', 'aslab'], 'items' => [
            ['route' => 'approvals.index', 'match' => 'approvals.*', 'label' => 'Persetujuan', 'icon' => 'check', 'badge' => true],
            ['route' => 'returns.index', 'match' => 'returns.*', 'label' => 'Pengembalian', 'icon' => 'return'],
        ]],
        ['label' => 'Laporan dan Surat', 'roles' => ['admin', 'aslab'], 'items' => [
            ['route' => 'reports.loans', 'match' => 'reports.*', 'label' => 'Laporan', 'icon' => 'chart'],
            ['route' => 'clearance.index', 'match' => 'clearance.*', 'label' => 'Surat Bebas Lab', 'icon' => 'doc'],
        ]],
    ];

    $roleName = method_exists($user, 'getRoleNames') ? ($user->getRoleNames()->first() ?? 'pengguna') : 'pengguna';
@endphp

<div class="side-brand">
    <x-brand-logo />
    <div>
        <div class="side-brand-title">Inventaris Lab</div>
        <div class="side-brand-sub">PTIK UNS</div>
    </div>
</div>

<nav class="side-nav">
    @foreach ($groups as $group)
        @if ($group['roles'] === null || $canCheck($group['roles']))
            @php $visible = collect($group['items'])->filter(fn ($i) => Route::has($i['route'])); @endphp

            @if ($visible->isNotEmpty())
                <p class="side-label">{{ $group['label'] }}</p>

                @foreach ($visible as $item)
                    <a href="{{ route($item['route']) }}"
                       class="side-link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}">
                        <x-icon :name="$item['icon']" />
                        <span>{{ $item['label'] }}</span>
                        @if (! empty($item['badge']) && $pending > 0)
                            <span class="side-badge">{{ $pending }}</span>
                        @endif
                    </a>
                @endforeach
            @endif
        @endif
    @endforeach
</nav>

<div class="side-user">
    <div class="side-user-row">
        <span class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        <div style="min-width:0">
            <div class="side-user-name">{{ $user->name }}</div>
            <div class="side-user-role">{{ $roleName }}</div>
        </div>
    </div>

    <div class="side-actions">
        <a href="{{ route('profile.edit') }}" class="side-btn"><x-icon name="user" /> Profil</a>
        <form method="POST" action="{{ route('logout') }}" style="flex:1;display:flex">
            @csrf
            <button type="submit" class="side-btn" style="width:100%"><x-icon name="logout" /> Keluar</button>
        </form>
    </div>
</div>

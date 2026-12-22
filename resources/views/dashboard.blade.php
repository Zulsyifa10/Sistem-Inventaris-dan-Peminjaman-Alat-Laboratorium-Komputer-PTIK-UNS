<x-app-layout>
    <x-slot name="header">
        <h2>Dashboard</h2>
    </x-slot>

    @php
        $hour = now()->hour;
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
        $total = max($inv['units'], 1);
        $segments = [
            ['label' => 'Baik (siap dipinjam)', 'key' => 'baik', 'color' => '#10b981'],
            ['label' => 'Dipinjam', 'key' => 'dipinjam', 'color' => '#3b82f6'],
            ['label' => 'Rusak ringan', 'key' => 'rusak_ringan', 'color' => '#f59e0b'],
            ['label' => 'Rusak berat', 'key' => 'rusak_berat', 'color' => '#f43f5e'],
            ['label' => 'Dalam perbaikan', 'key' => 'perbaikan', 'color' => '#a855f7'],
        ];
        $badgeColor = [
            'menunggu' => 'amber', 'disetujui' => 'blue', 'ditolak' => 'rose',
            'sebagian_dikembalikan' => 'violet', 'selesai' => 'green',
        ];
    @endphp

    <div class="page-wrap">
        <x-flash />

        {{-- Sapaan --}}
        <div class="hero-card">
            <h3>{{ $greeting }}, {{ auth()->user()->name }}!</h3>
            <p>
                @if ($loanStats['menunggu'] > 0)
                    Ada <strong>{{ $loanStats['menunggu'] }}</strong> pengajuan peminjaman yang menunggu persetujuan.
                @else
                    Tidak ada pengajuan yang menunggu. Semua sudah terproses.
                @endif
            </p>

            <div class="hero-actions">
                @if (Route::has('approvals.index'))
                    <a href="{{ route('approvals.index') }}" class="hero-btn"><x-icon name="check" /> Proses Pengajuan</a>
                @endif
                @if (Route::has('returns.index'))
                    <a href="{{ route('returns.index') }}" class="hero-btn ghost"><x-icon name="return" /> Catat Pengembalian</a>
                @endif
                @if (Route::has('loans.create'))
                    <a href="{{ route('loans.create') }}" class="hero-btn ghost" target="_blank"><x-icon name="plus" /> Formulir Publik</a>
                @endif
            </div>
        </div>

        {{-- Ringkasan inventaris --}}
        <div class="stat-grid">
            <div class="stat-card">
                <span class="stat-icon indigo"><x-icon name="box" /></span>
                <div>
                    <div class="stat-label">Jenis Alat Aktif</div>
                    <div class="stat-value">{{ number_format($inv['types']) }}</div>
                    <div class="stat-sub">{{ number_format($inv['units']) }} unit seluruhnya</div>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon green"><x-icon name="check" /></span>
                <div>
                    <div class="stat-label">Siap Dipinjam</div>
                    <div class="stat-value">{{ number_format($inv['baik']) }}</div>
                    <div class="stat-sub">unit kondisi baik</div>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon blue"><x-icon name="return" /></span>
                <div>
                    <div class="stat-label">Sedang Dipinjam</div>
                    <div class="stat-value">{{ number_format($inv['dipinjam']) }}</div>
                    <div class="stat-sub">unit di luar laboratorium</div>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon rose"><x-icon name="alert" /></span>
                <div>
                    <div class="stat-label">Rusak / Perbaikan</div>
                    <div class="stat-value">{{ number_format($inv['rusak_ringan'] + $inv['rusak_berat'] + $inv['perbaikan']) }}</div>
                    <div class="stat-sub">perlu ditangani</div>
                </div>
            </div>
        </div>

        {{-- Ringkasan peminjaman --}}
        <div class="stat-grid">
            <div class="stat-card">
                <span class="stat-icon amber"><x-icon name="clock" /></span>
                <div>
                    <div class="stat-label">Menunggu Persetujuan</div>
                    <div class="stat-value">{{ $loanStats['menunggu'] }}</div>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon violet"><x-icon name="doc" /></span>
                <div>
                    <div class="stat-label">Transaksi Aktif</div>
                    <div class="stat-value">{{ $loanStats['aktif'] }}</div>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon rose"><x-icon name="alert" /></span>
                <div>
                    <div class="stat-label">Terlambat Kembali</div>
                    <div class="stat-value">{{ $loanStats['terlambat'] }}</div>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon green"><x-icon name="chart" /></span>
                <div>
                    <div class="stat-label">Selesai Bulan Ini</div>
                    <div class="stat-value">{{ $loanStats['selesai_bulan_ini'] }}</div>
                </div>
            </div>
        </div>

        <div class="panel-grid">
            {{-- Pengajuan terbaru --}}
            <div class="panel">
                <h3 class="panel-title">
                    Transaksi Terbaru
                    @if (Route::has('reports.loans'))
                        <a href="{{ route('reports.loans') }}">Lihat semua</a>
                    @endif
                </h3>

                @forelse ($recentLoans as $loan)
                    <div class="list-row">
                        <div>
                            <strong>{{ $loan->borrower_name }}</strong>
                            <small>{{ $loan->loan_number }} &middot; kembali {{ $loan->return_date_fmt }}</small>
                        </div>
                        <span class="badge {{ $badgeColor[$loan->status] ?? 'gray' }}">{{ $statusLabels[$loan->status] ?? $loan->status }}</span>
                    </div>
                @empty
                    <div class="empty-state">Belum ada transaksi peminjaman.</div>
                @endforelse
            </div>

            {{-- Stok per kondisi dan stok menipis --}}
            <div class="panel">
                <h3 class="panel-title">Komposisi Stok</h3>

                @if ($inv['units'] > 0)
                    <div class="stock-bar">
                        @foreach ($segments as $seg)
                            <span style="width: {{ round($inv[$seg['key']] / $total * 100, 2) }}%; background: {{ $seg['color'] }}"></span>
                        @endforeach
                    </div>
                    <div class="legend">
                        @foreach ($segments as $seg)
                            <div><i style="background: {{ $seg['color'] }}"></i>{{ $seg['label'] }}: <b>{{ $inv[$seg['key']] }}</b></div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">Belum ada data inventaris.</div>
                @endif

                <h3 class="panel-title" style="margin-top:1.5rem">Stok Menipis</h3>
                @forelse ($lowStock as $item)
                    <div class="list-row">
                        <div>
                            {{ $item->name }}
                            <small>{{ $item->code }}</small>
                        </div>
                        <span class="badge {{ $item->qty_baik == 0 ? 'rose' : 'amber' }}">
                            {{ $item->qty_baik == 0 ? 'Habis' : 'Sisa ' . $item->qty_baik }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state">Tidak ada alat yang stoknya menipis.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

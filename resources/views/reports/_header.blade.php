{{-- Kop untuk hasil cetak, serta tab dan tombol cetak untuk layar. Variabel: $title, $note --}}
<div class="print-head">
    <img src="{{ asset('images/logo-uns.png') }}" alt="">
    <div>
        <strong>UNIVERSITAS SEBELAS MARET</strong>
        <span>Laboratorium Komputer, Pendidikan Teknik Informatika dan Komputer</span>
    </div>
</div>
<div class="print-title">
    <h1>{{ $title }}</h1>
    <p>{{ $note }}</p>
    <p>Dicetak {{ now()->format('d/m/Y H:i') }} WIB oleh {{ auth()->user()->name }}</p>
</div>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
    <nav class="report-tabs" aria-label="Jenis laporan">
        @foreach (['reports.loans' => 'Peminjaman', 'reports.inventories' => 'Inventaris'] as $name => $label)
            <a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    {{-- Membuka tab baru berisi semua baris sesuai filter, lalu jendela cetak muncul otomatis --}}
    <a href="{{ request()->fullUrlWithQuery(['cetak' => 1, 'page' => null]) }}" target="_blank"
       class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">
        <x-icon name="doc" class="h-4 w-4" /> Cetak Laporan
    </a>
</div>

@if (request()->boolean('cetak'))
    <script>window.addEventListener('load', () => window.print());</script>
@endif

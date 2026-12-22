@props(['inventory'])

<div class="flex flex-wrap gap-1">
    <span class="rounded bg-green-100 px-2 py-0.5 text-xs text-green-800">Baik {{ $inventory->qty_baik }}</span>
    @if ($inventory->qty_rusak_ringan > 0)
        <span class="rounded bg-yellow-100 px-2 py-0.5 text-xs text-yellow-800">Rusak ringan {{ $inventory->qty_rusak_ringan }}</span>
    @endif
    @if ($inventory->qty_rusak_berat > 0)
        <span class="rounded bg-red-100 px-2 py-0.5 text-xs text-red-800">Rusak berat {{ $inventory->qty_rusak_berat }}</span>
    @endif
    @if ($inventory->qty_perbaikan > 0)
        <span class="rounded bg-orange-100 px-2 py-0.5 text-xs text-orange-800">Perbaikan {{ $inventory->qty_perbaikan }}</span>
    @endif
    @if ($inventory->qty_dipinjam > 0)
        <span class="rounded bg-blue-100 px-2 py-0.5 text-xs text-blue-800">Dipinjam {{ $inventory->qty_dipinjam }}</span>
    @endif
</div>

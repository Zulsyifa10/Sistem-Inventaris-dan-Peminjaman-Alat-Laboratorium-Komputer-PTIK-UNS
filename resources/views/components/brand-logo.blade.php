{{-- Logo merek: memakai logo UNS bila file public/images/logo-uns.png ada, jika tidak memakai ikon labu. --}}
@php $hasLogo = file_exists(public_path('images/logo-uns.png')); @endphp
<span {{ $attributes->class(['side-brand-logo', 'has-logo' => $hasLogo]) }}>
    @if ($hasLogo)
        <img src="{{ asset('images/logo-uns.png') }}" alt="Logo UNS">
    @else
        <x-icon name="lab" class="icon" style="width:1.35rem;height:1.35rem" />
    @endif
</span>

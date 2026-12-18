{{-- =========================================================
     TAB NAVIGASI SIMULASI (guru)
     Dipakai di 4 halaman: Tambah Simulasi, Topologi, Crimping, Perakitan PC.
     Opsional: @include('guru.simulasi._tabs', ['lebar' => 'max-w-5xl'])
========================================================== --}}
@php
    $lebar = $lebar ?? 'max-w-6xl';

    $tabs = [
        ['Tambah Simulasi',  'guru.simulasi-ai.index', 'guru.simulasi-ai.*'],
        ['Topologi',     'guru.simulasi.index',    'guru.simulasi.*'],
        ['Crimping',     'guru.crimping.index',    'guru.crimping.*'],
        ['Perakitan PC', 'guru.perakitan.index',   'guru.perakitan.*'],
    ];
@endphp

<nav class="mx-auto {{ $lebar }} mb-5 flex gap-2 overflow-x-auto pb-1" aria-label="Menu simulasi">
    @foreach ($tabs as [$label, $rute, $pola])
        <a href="{{ route($rute) }}"
           class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition
           {{ request()->routeIs($pola) ? 'bg-[#16305e] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
            {{ $label }}
        </a>
    @endforeach
</nav>
{{-- Tab navigasi di dalam halaman Simulasi (dipakai hub + 3 simulasi) --}}
@php
    $tabSimulasi = [
        ['Semua',        route('siswa.pusat-simulasi.index'), 'siswa.pusat-simulasi.*', '🧪'],
        ['Topologi',     route('siswa.simulasi.index'),       'siswa.simulasi.*',       '🌐'],
        ['Crimping',     route('siswa.crimping.index'),       'siswa.crimping.*',       '🔌'],
        ['Perakitan PC', route('siswa.perakitan.index'),      'siswa.perakitan.*',      '🖥️'],
        ['Dari Guru',    route('siswa.simulasi-guru.index'),  'siswa.simulasi-guru.*',  '✨'],
    ];
@endphp
<nav class="relative z-10 {{ $lebar ?? 'max-w-7xl' }} mx-auto mb-4 flex gap-2 overflow-x-auto pb-1" aria-label="Menu simulasi">
    @foreach ($tabSimulasi as [$nama, $url, $pola, $ikon])
        <a href="{{ $url }}"
           class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border transition
           {{ request()->routeIs($pola) ? 'bg-[#16305e] border-[#16305e] text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-indigo-300 hover:text-[#16305e]' }}">
            <span>{{ $ikon }}</span>{{ $nama }}
        </a>
    @endforeach
</nav>

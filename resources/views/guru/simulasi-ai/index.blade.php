{{-- =========================================================
     DAFTAR SIMULASI BUATAN GURU (guru)
     Data dari SimulasiAiController@guruIndex: $daftar (Collection)
     Tampilan disamakan dengan halaman Topologi, Crimping, dan Perakitan PC.
========================================================== --}}
@extends('layouts.app')
@section('title', 'Simulasi Buatan Guru - Konekta')
@section('page-title', 'Simulasi Buatan Guru')

@section('content')
@include('guru.simulasi._tabs')
@php
    $total       = $daftar->count();
    $totalTerbit = $daftar->where('status', 'publish')->count();
    $totalDraft  = $total - $totalTerbit;
    $pctTerbit   = $total ? (int) round($totalTerbit / $total * 100) : 0;
    $pctDraft    = $total ? 100 - $pctTerbit : 0;

    // Kartu ringkasan: [judul, angka, ikon, gradasi, warna angka, keterangan, persen bar]
    $ringkas = [
        ['Simulasi', $total,       '🧪', 'from-sky-400 to-blue-500',     'text-blue-700',    'buatanmu lewat bantuan AI',         null],
        ['Terbit',   $totalTerbit, '🚀', 'from-emerald-400 to-teal-500', 'text-emerald-700', $pctTerbit . '% sudah diterbitkan',  $pctTerbit],
        ['Draft',    $totalDraft,  '📝', 'from-amber-400 to-orange-500', 'text-orange-700',  $pctDraft . '% belum diterbitkan',   $pctDraft],
    ];

    // Warna bergilir tiap kartu simulasi (class ditulis utuh agar terbaca Tailwind)
    $tema = [
        ['grad' => 'from-sky-400 to-blue-500',     'chip' => 'bg-sky-100 text-sky-700',         'kotak' => 'bg-sky-50 text-sky-900/70 border-sky-100',             'judul' => 'group-hover:text-blue-700',    'panah' => 'group-hover:from-sky-400 group-hover:to-blue-500'],
        ['grad' => 'from-violet-400 to-indigo-500','chip' => 'bg-violet-100 text-violet-700',   'kotak' => 'bg-violet-50 text-violet-900/70 border-violet-100',    'judul' => 'group-hover:text-indigo-700',  'panah' => 'group-hover:from-violet-400 group-hover:to-indigo-500'],
        ['grad' => 'from-pink-400 to-rose-500',    'chip' => 'bg-rose-100 text-rose-700',       'kotak' => 'bg-rose-50 text-rose-900/70 border-rose-100',          'judul' => 'group-hover:text-rose-700',    'panah' => 'group-hover:from-pink-400 group-hover:to-rose-500'],
        ['grad' => 'from-emerald-400 to-teal-500', 'chip' => 'bg-emerald-100 text-emerald-700', 'kotak' => 'bg-emerald-50 text-emerald-900/70 border-emerald-100','judul' => 'group-hover:text-emerald-700', 'panah' => 'group-hover:from-emerald-400 group-hover:to-teal-500'],
        ['grad' => 'from-amber-400 to-orange-500', 'chip' => 'bg-amber-100 text-amber-800',     'kotak' => 'bg-amber-50 text-amber-900/70 border-amber-100',       'judul' => 'group-hover:text-orange-700',  'panah' => 'group-hover:from-amber-400 group-hover:to-orange-500'],
        ['grad' => 'from-indigo-400 to-blue-600',  'chip' => 'bg-indigo-100 text-indigo-700',   'kotak' => 'bg-indigo-50 text-indigo-900/70 border-indigo-100',    'judul' => 'group-hover:text-indigo-700',  'panah' => 'group-hover:from-indigo-400 group-hover:to-blue-600'],
    ];

    // Ikon kartu dipilih dari kata di judul; kalau tidak ada yang cocok, bergilir
    $ikonKata = [
        'salju' => '❄️', 'hujan' => '🌧️', 'gunung' => '🌋', 'meletus' => '🌋', 'vulkan' => '🌋',
        'mikrotik' => '📡', 'router' => '📡', 'subnet' => '🧮', 'kabel' => '🔌', 'crimp' => '🔌',
        'topologi' => '🌐', 'jaringan' => '🌐', 'firewall' => '🛡️', 'wifi' => '📶', 'server' => '🖥️',
        'dns' => '🧭', 'planet' => '🪐', 'listrik' => '⚡', 'sel' => '🔬',
    ];
    $ikonCadangan = ['🧪', '🔬', '🚀', '🧩', '🎛️', '⚗️'];
@endphp

<style>
    @keyframes saBar   { from { width: 0; } }
    @keyframes saMasuk { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    .sa-bar   { animation: saBar 1s cubic-bezier(.2,.8,.2,1) both; }
    .sa-masuk { animation: saMasuk .5s ease both; }
    .sa-chip { border-radius: 9999px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-weight: 700; font-size: .95rem; padding: .5rem 1.05rem; transition: all .2s; cursor: pointer; }
    .sa-chip:hover { border-color: #6366f1; color: #4338ca; }
    .sa-chip[data-aktif="true"] { background: linear-gradient(135deg,#2563eb,#7c3aed); color: #fff; border-color: transparent; box-shadow: 0 8px 18px -8px rgba(79,70,229,.7); }
    .sa-chip:focus-visible, .sa-cari:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    @media (prefers-reduced-motion: reduce) { .sa-bar, .sa-masuk { animation: none; } }
</style>

<div class="relative mx-auto max-w-6xl overflow-hidden rounded-[32px] border border-white bg-gradient-to-br from-sky-50 via-blue-50 to-indigo-100/80 p-3 sm:p-5 lg:p-6 shadow-[0_30px_80px_-30px_rgba(59,130,246,.35)]">
    <div class="relative space-y-5">

        {{-- ===== Header ===== --}}
        <section class="relative isolate overflow-hidden rounded-[26px] bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-5 md:p-7 text-white shadow-xl shadow-indigo-500/30 sa-masuk">
            <span class="pointer-events-none absolute -top-20 -right-12 h-72 w-72 rounded-full bg-white/15 blur-3xl"></span>
            <span class="pointer-events-none absolute right-8 top-6 h-44 w-44 rounded-full border-[20px] border-white/10"></span>
            <span class="pointer-events-none absolute -bottom-16 left-1/3 h-40 w-40 rounded-full bg-fuchsia-400/20 blur-3xl"></span>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-start gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/20 text-3xl shadow-lg ring-1 ring-white/30 backdrop-blur" aria-hidden="true">✨</span>
                    <div>
                        <h2 class="text-3xl md:text-4xl font-black leading-tight tracking-tight">Bikin simulasi apa saja dengan bantuan AI</h2>
                        <p class="mt-2 max-w-2xl text-base md:text-lg font-medium leading-relaxed text-blue-50">
                            MikroTik, gunung berapi, subnetting, apa pun materinya.
                        </p>

                        <ol class="mt-4 flex flex-wrap gap-2 text-sm font-bold">
                            @foreach ([['📋', 'Salin prompt ke chat AI'], ['📥', 'Tempel kode hasilnya'], ['🚀', 'Terbitkan ke kelas']] as $i => $langkah)
                                <li class="inline-flex items-center gap-2 rounded-full bg-white/15 py-1.5 pl-1.5 pr-3.5 ring-1 ring-white/25 backdrop-blur">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/25 text-xs font-black tabular-nums">{{ $i + 1 }}</span>
                                    <span aria-hidden="true">{{ $langkah[0] }}</span>
                                    {{ $langkah[1] }}
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                <a href="{{ route('guru.simulasi-ai.create') }}"
                   class="group inline-flex shrink-0 items-center gap-3 self-start rounded-full bg-white py-2 pl-2 pr-6 text-base font-extrabold text-indigo-700 shadow-xl shadow-indigo-900/30 transition hover:-translate-y-0.5 hover:shadow-2xl focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-white/60 lg:self-center">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-violet-600 text-white shadow-md transition duration-300 group-hover:rotate-90">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </span>
                    Tambah simulasi
                </a>
            </div>
        </section>

        {{-- ===== Ringkasan ===== --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            @foreach ($ringkas as $k)
                <div class="sa-masuk relative overflow-hidden rounded-[22px] border border-white bg-white/90 p-5 shadow-lg shadow-blue-200/50 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <span class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full bg-gradient-to-br {{ $k[3] }} opacity-20 blur-2xl"></span>
                    <div class="relative flex items-center justify-between gap-3">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $k[3] }} text-3xl shadow-lg ring-4 ring-white/70" aria-hidden="true">{{ $k[2] }}</span>
                        <p class="text-5xl font-black leading-none tracking-tight tabular-nums {{ $k[4] }}">{{ $k[1] }}</p>
                    </div>
                    <p class="relative mt-4 text-lg font-extrabold leading-snug text-slate-800">{{ $k[0] }}</p>
                    <p class="relative mt-0.5 text-sm font-medium text-slate-500">{{ $k[5] }}</p>
                    @if ($k[6] !== null)
                        <span class="relative mt-3 block h-2.5 overflow-hidden rounded-full bg-slate-100"><span class="sa-bar block h-full rounded-full bg-gradient-to-r {{ $k[3] }}" style="width: {{ $k[6] }}%"></span></span>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($daftar->isEmpty())

            {{-- ===== Belum ada simulasi ===== --}}
            <section class="sa-masuk rounded-[24px] border-2 border-dashed border-indigo-200 bg-white/70 px-6 py-14 text-center">
                <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-sky-400 to-indigo-500 text-5xl shadow-lg ring-4 ring-white/70" aria-hidden="true">🧪</span>
                <h3 class="mt-5 text-2xl font-black text-slate-900">Belum ada simulasi</h3>
                <p class="mx-auto mt-1 max-w-md text-base font-medium text-slate-500">Buat simulasi pertamamu: salin prompt, minta AI membuatkan kodenya, lalu terbitkan ke kelas.</p>
                <a href="{{ route('guru.simulasi-ai.create') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-full bg-gradient-to-br from-blue-600 to-violet-600 px-6 py-3 text-base font-extrabold text-white shadow-lg shadow-indigo-500/30 transition hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-indigo-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah simulasi
                </a>
            </section>

        @else

            {{-- ===== Cari + filter ===== --}}
            <section class="sa-masuk rounded-[24px] border border-white bg-white/90 p-5 shadow-lg shadow-blue-200/50 md:p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <h2 class="flex items-center gap-3 text-2xl font-black text-slate-900">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-violet-400 to-indigo-500 text-xl shadow-md" aria-hidden="true">🗂️</span>
                        Daftar simulasi
                    </h2>

                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter status simulasi">
                        <button type="button" class="sa-chip" data-filter="semua" data-aktif="true">Semua · {{ $total }}</button>
                        <button type="button" class="sa-chip" data-filter="publish" data-aktif="false">🚀 Terbit · {{ $totalTerbit }}</button>
                        <button type="button" class="sa-chip" data-filter="draft" data-aktif="false">📝 Draft · {{ $totalDraft }}</button>
                    </div>
                </div>

                <div class="relative mt-4">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                    <input id="cari-sim" type="search" placeholder="Cari judul, kelas, atau mata pelajaran..." aria-label="Cari simulasi"
                           class="sa-cari w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3 pl-12 pr-4 text-base font-medium text-slate-700 placeholder:text-slate-400 focus:border-indigo-300 focus:bg-white focus:outline-none">
                </div>
            </section>

            {{-- ===== Kartu simulasi ===== --}}
            <div id="grid-sim" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($daftar as $s)
                    @php
                        $terbit = $s->status === 'publish';
                        $t      = $tema[$loop->index % count($tema)];
                        $kelas  = optional(optional($s->pengampu)->kelas)->nama_kelas ?? 'Tanpa kelas';
                        $mapel  = optional(optional($s->pengampu)->mapel)->nama_mapel ?? '-';

                        $ikon = $ikonCadangan[$loop->index % count($ikonCadangan)];
                        foreach ($ikonKata as $kata => $emoji) {
                            if (str_contains(mb_strtolower($s->judul), $kata)) { $ikon = $emoji; break; }
                        }
                    @endphp

                    <a href="{{ route('guru.simulasi-ai.show', $s) }}"
                       data-sim data-status="{{ $terbit ? 'publish' : 'draft' }}"
                       data-cari="{{ mb_strtolower($s->judul . ' ' . $kelas . ' ' . $mapel) }}"
                       class="sa-masuk group relative flex flex-col overflow-hidden rounded-[22px] border border-white bg-white/90 p-5 pt-6 shadow-lg shadow-blue-200/50 transition duration-300 hover:-translate-y-1 hover:shadow-xl focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-indigo-300"
                       style="animation-delay: {{ min($loop->index, 8) * 60 }}ms">

                        <span class="pointer-events-none absolute inset-x-0 top-0 h-2 bg-gradient-to-r {{ $t['grad'] }}"></span>
                        <span class="pointer-events-none absolute -right-8 -top-8 h-36 w-36 rounded-full bg-gradient-to-br {{ $t['grad'] }} opacity-20 blur-2xl"></span>

                        <div class="relative flex items-start justify-between gap-3">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br {{ $t['grad'] }} text-3xl shadow-lg ring-4 ring-white/70 transition duration-300 group-hover:scale-105 group-hover:-rotate-3" aria-hidden="true">{{ $ikon }}</span>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-extrabold {{ $terbit ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                <span class="h-2 w-2 rounded-full {{ $terbit ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $terbit ? 'Terbit' : 'Draft' }}
                            </span>
                        </div>

                        <h3 class="relative mt-4 text-lg font-extrabold leading-snug text-slate-900 transition {{ $t['judul'] }}">{{ $s->judul }}</h3>

                        <div class="relative mt-3 flex flex-wrap gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-sm font-bold {{ $t['chip'] }}">
                                <span aria-hidden="true">👥</span>{{ $kelas }}
                            </span>
                            <span class="inline-flex min-w-0 items-center gap-1.5 rounded-full px-3 py-1 text-sm font-bold {{ $t['chip'] }}">
                                <span aria-hidden="true">📖</span><span class="truncate">{{ $mapel }}</span>
                            </span>
                        </div>

                        @if ($s->prompt)
                            <p class="relative mt-3 line-clamp-2 rounded-xl border px-3 py-2 text-sm leading-relaxed {{ $t['kotak'] }}">{{ $s->prompt }}</p>
                        @endif

                        <div class="relative mt-auto flex items-center justify-between pt-4">
                            <p class="flex items-center gap-1.5 text-sm font-medium text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $s->updated_at->locale('id')->diffForHumans() }}
                            </p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-400 transition duration-300 group-hover:translate-x-0.5 group-hover:bg-gradient-to-br group-hover:text-white {{ $t['panah'] }}">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <section id="sim-kosong" class="hidden rounded-[24px] border border-white bg-white/90 p-10 text-center shadow-lg shadow-blue-200/50">
                <p class="text-5xl" aria-hidden="true">🔎</p>
                <p class="mt-3 text-xl font-extrabold text-slate-800">Tidak ada simulasi yang cocok</p>
                <p class="mt-1 text-base text-slate-500">Coba kata kunci lain atau ganti filter statusnya.</p>
                <button type="button" id="sim-reset" class="sa-chip mt-4">Reset pencarian</button>
            </section>

            @push('scripts')
            <script>
                (function () {
                    const kartu  = Array.prototype.slice.call(document.querySelectorAll('[data-sim]'));
                    const chips  = Array.prototype.slice.call(document.querySelectorAll('.sa-chip[data-filter]'));
                    const input  = document.getElementById('cari-sim');
                    const grid   = document.getElementById('grid-sim');
                    const kosong = document.getElementById('sim-kosong');
                    let filter = 'semua';

                    function terapkan() {
                        const q = input.value.trim().toLowerCase();
                        let tampil = 0;

                        kartu.forEach(function (k) {
                            const cocok = k.dataset.cari.indexOf(q) !== -1
                                && (filter === 'semua' || k.dataset.status === filter);
                            k.classList.toggle('hidden', !cocok);
                            if (cocok) tampil++;
                        });

                        grid.classList.toggle('hidden', tampil === 0);
                        kosong.classList.toggle('hidden', tampil !== 0);
                        chips.forEach(function (c) {
                            c.dataset.aktif = (c.dataset.filter === filter) ? 'true' : 'false';
                        });
                    }

                    input.addEventListener('input', terapkan);
                    chips.forEach(function (c) {
                        c.addEventListener('click', function () { filter = c.dataset.filter; terapkan(); });
                    });
                    document.getElementById('sim-reset').addEventListener('click', function () {
                        input.value = '';
                        filter = 'semua';
                        terapkan();
                    });
                })();
            </script>
            @endpush

        @endif
    </div>
</div>
@endsection
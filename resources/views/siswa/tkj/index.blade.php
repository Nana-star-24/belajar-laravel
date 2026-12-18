@extends('layouts.app')

@section('title', 'Jalur Belajar TKJ - Konekta')
@section('page-title', 'Jalur Belajar TKJ')

@php
    $labelTingkat = \App\Models\TkjMapel::TINGKAT;

    $totalIni   = (int) ($totalPerTingkat[$tingkat] ?? 0);
    $selesaiIni = (int) ($selesaiPerTingkat[$tingkat] ?? 0);
    $persenIni  = $totalIni > 0 ? round($selesaiIni / $totalIni * 100) : 0;

    $ico = fn (string $d, string $c = 'h-4 w-4') =>
        '<svg class="' . $c . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';
    $warnaTingkat = [10 => ['#2563EB', '#1E3A8A'], 11 => ['#059669', '#064E3B'], 12 => ['#7C3AED', '#4C1D95']];
    $cek   = 'M4.5 12.75l6 6 9-13.5';
    $kanan = 'M8.25 4.5l7.5 7.5-7.5 7.5';
@endphp

@section('content')

<style>
    .tkj-hero {
        background:
            radial-gradient(70% 90% at 88% -10%, rgba(255,255,255,.22), transparent 60%),
            radial-gradient(35% 60% at 0% 110%, rgba(251,191,36,.28), transparent 70%),
            linear-gradient(120deg, #1E3A8A 0%, #4F46E5 48%, #C026D3 100%);
    }
    .tkj-net line   { stroke: #C8D9FF; stroke-opacity: .30; stroke-width: 1.4; }
    .tkj-net circle { fill: #C8D9FF; fill-opacity: .55; }
    .tkj-net .ring  { fill: none; stroke: #C8D9FF; stroke-opacity: .35; stroke-width: 1.2; }
    .tkj-net .hub   { fill-opacity: .9; }
    .tkj-theme :focus-visible { outline: 2px solid #1F3C7A; outline-offset: 2px; border-radius: 8px; }
    @media (prefers-reduced-motion: reduce) {
        .tkj-theme * { animation: none !important; transition: none !important; }
        .tkj-theme .animate-fade-up { opacity: 1 !important; transform: none !important; }
    }
</style>

<div class="tkj-theme w-full pb-10">

    {{-- ===================== HERO ===================== --}}
    <header class="tkj-hero animate-fade-up relative mb-6 overflow-hidden rounded-[28px] px-6 py-8 text-white shadow-xl shadow-slate-900/10 sm:px-10 md:px-12 md:py-10">

        <svg class="tkj-net pointer-events-none absolute inset-y-0 right-0 hidden h-full w-[48%] sm:block"
             viewBox="0 0 400 300" preserveAspectRatio="xMaxYMid slice" aria-hidden="true"
             style="-webkit-mask-image: linear-gradient(to left, #000 30%, transparent 92%); mask-image: linear-gradient(to left, #000 30%, transparent 92%);">
            <line x1="320" y1="60"  x2="230" y2="120"/><line x1="320" y1="60"  x2="350" y2="150"/>
            <line x1="230" y1="120" x2="350" y2="150"/><line x1="230" y1="120" x2="260" y2="220"/>
            <line x1="350" y1="150" x2="370" y2="245"/><line x1="260" y1="220" x2="370" y2="245"/>
            <line x1="230" y1="120" x2="160" y2="60"/> <line x1="230" y1="120" x2="175" y2="205"/>
            <line x1="175" y1="205" x2="260" y2="220"/><line x1="260" y1="220" x2="300" y2="285"/>
            <line x1="370" y1="245" x2="300" y2="285"/><line x1="160" y1="60"  x2="320" y2="60"/>
            <line x1="175" y1="205" x2="110" y2="150"/><line x1="110" y1="150" x2="160" y2="60"/>
            <circle cx="320" cy="60"  r="5"/><circle cx="350" cy="150" r="6"/><circle cx="260" cy="220" r="5"/>
            <circle cx="370" cy="245" r="5"/><circle cx="160" cy="60"  r="4"/><circle cx="175" cy="205" r="5"/>
            <circle cx="300" cy="285" r="4"/><circle cx="110" cy="150" r="4"/>
            <circle class="ring" cx="230" cy="120" r="17"/><circle class="hub" cx="230" cy="120" r="8"/>
        </svg>

        <div class="relative z-10 max-w-3xl">
            <h1 class="text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Jalur Belajar TKJ</h1>
            <p class="mt-3 max-w-xl text-[15px] leading-7 text-white/80">
                Kurikulum Teknik Komputer dan Jaringan dari kelas X sampai XII. Baca materinya, kerjakan latihan, dan kumpulkan XP serta lencana. Ini belajar mandiri dan tidak masuk nilai kelas.
            </p>

            <div class="mt-7 max-w-md">
                <div class="mb-2 flex items-baseline justify-between text-sm">
                    <span class="font-semibold text-white">Kelas {{ $labelTingkat[$tingkat] }}</span>
                    <span class="text-white/70">{{ $selesaiIni }} dari {{ $totalIni }} materi selesai</span>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-white/20" role="progressbar" aria-valuenow="{{ $persenIni }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full bg-emerald-300" style="width: {{ $persenIni }}%"></div>
                </div>
            </div>
        </div>
    </header>



    {{-- ===================== PENCAPAIANMU ===================== --}}
    <section class="mb-6 rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm md:p-6" aria-label="Pencapaianmu">
        <div class="grid gap-6 md:grid-cols-[1.3fr_1fr] md:items-center">

            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-fuchsia-600 text-white shadow-md shadow-indigo-500/30">
                    <span class="text-[11px] font-semibold text-white/70">Level</span>
                    <span class="text-2xl font-extrabold leading-none">{{ $game['level']['level'] }}</span>
                </div>

                <div class="min-w-0 flex-1">
                    <p class="font-bold text-slate-800">{{ $game['level']['nama'] }}</p>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="{{ $game['level']['persen'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Menuju level berikutnya">
                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-fuchsia-500" style="width: {{ $game['level']['persen'] }}%"></div>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">{{ $game['level']['xp'] }} XP{{ $game['level']['namaBerikut'] ? ', ' . $game['level']['sisa'] . ' XP lagi menuju ' . $game['level']['namaBerikut'] : ', level tertinggi' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 md:justify-end">
                <div class="flex items-center gap-3 rounded-xl px-4 py-2.5 {{ $game['streak'] > 0 ? 'bg-orange-50' : 'bg-slate-50' }}">
                    <span class="{{ $game['streak'] > 0 ? 'text-orange-500' : 'text-slate-300' }}">{!! $ico('M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z', 'h-6 w-6') !!}</span>
                    <div class="leading-tight">
                        <p class="text-lg font-extrabold {{ $game['streak'] > 0 ? 'text-orange-700' : 'text-slate-400' }}">{{ $game['streak'] }} hari</p>
                        <p class="text-xs text-slate-500">belajar berturut-turut</p>
                    </div>
                </div>
            </div>
        </div>

        <details class="group mt-5 border-t border-slate-100 pt-4">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-semibold text-slate-700">
                <span class="flex items-center gap-2">
                    Lencana
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-500">{{ $game['jumlahDiraih'] }} dari {{ $game['lencana']->count() }}</span>
                </span>
                <span class="flex items-center gap-1.5">
                    @foreach ($game['lencana'] as $l)
                        <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $l['diraih'] ? $l['warna'] : 'bg-slate-100 text-slate-300' }}" title="{{ $l['nama'] }}{{ $l['diraih'] ? '' : ' (belum diraih)' }}">{!! $ico($l['path'], 'h-4 w-4') !!}</span>
                    @endforeach
                </span>
            </summary>

            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($game['lencana'] as $l)
                    <li class="flex items-start gap-3 rounded-xl border px-4 py-3 {{ $l['diraih'] ? 'border-slate-200 bg-white' : 'border-slate-100 bg-slate-50/70' }}">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $l['diraih'] ? $l['warna'] : 'bg-slate-200 text-slate-400' }}">{!! $ico($l['path'], 'h-5 w-5') !!}</span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold {{ $l['diraih'] ? 'text-slate-800' : 'text-slate-500' }}">{{ $l['nama'] }}</p>
                            <p class="text-xs leading-5 text-slate-500">{{ $l['deskripsi'] }}</p>
                            @if ($l['diraih'] && $l['tanggal'])
                                <p class="mt-0.5 text-[11px] font-medium text-emerald-600">Diraih {{ $l['tanggal']->translatedFormat('j F Y') }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </details>
    </section>

    {{-- ===================== TAB TINGKAT ===================== --}}
    <nav class="mb-8 flex flex-wrap gap-2" aria-label="Pilih tingkat kelas">
        @foreach ($labelTingkat as $t => $label)
            @php
                $aktif = $t === $tingkat;
                $tot = (int) ($totalPerTingkat[$t] ?? 0);
                $sel = (int) ($selesaiPerTingkat[$t] ?? 0);
            @endphp
            <a href="{{ route('siswa.tkj.index', ['tingkat' => $t]) }}"
               @if ($aktif) aria-current="page" @endif
               @if ($aktif) style="background: linear-gradient(135deg, {{ $warnaTingkat[$t][1] }}, {{ $warnaTingkat[$t][0] }});" @endif
               class="inline-flex items-center gap-3 rounded-2xl border px-5 py-3 text-sm font-semibold transition
                      {{ $aktif ? 'border-transparent text-white shadow-lg' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900' }}">
                <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $aktif ? '#fff' : $warnaTingkat[$t][0] }}"></span>
                <span>Kelas {{ $label }}</span>
                <span class="text-xs font-medium {{ $aktif ? 'text-white/80' : 'text-slate-400' }}">{{ $sel }}/{{ $tot }}</span>
                @if ($t === $tingkatSaya)
                    <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ $aktif ? 'bg-white/25 text-white' : 'bg-indigo-50 text-indigo-600' }}">Kelasmu</span>
                @endif
            </a>
        @endforeach
    </nav>


    {{-- ===================== MATA PELAJARAN ===================== --}}
    @forelse ($daftarMapel as $mapel)
        @php
            $semua = $mapel->materi;
            $selMapel = $semua->filter(fn ($m) => in_array($m->id, $idSelesai))->count();
            $tema = $mapel->tema();
            $persenMapel = $semua->count() > 0 ? round($selMapel / $semua->count() * 100) : 0;
        @endphp

        <section class="mb-6 overflow-hidden rounded-[20px] border border-slate-200/80 bg-white shadow-sm" style="{{ $tema['css'] }}" aria-labelledby="mapel-{{ $mapel->id }}">

            <div class="flex flex-col gap-4 px-6 py-5 text-white md:flex-row md:items-center md:justify-between md:px-8"
                 style="background: radial-gradient(60% 120% at 95% -20%, rgba(255,255,255,.25), transparent 60%), linear-gradient(120deg, var(--m-dark), var(--m-primary));">
                <div class="flex min-w-0 items-start gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/20 text-2xl ring-1 ring-white/30" aria-hidden="true">{{ $tema['ikon'] }}</span>
                    <div class="min-w-0">
                        <h2 id="mapel-{{ $mapel->id }}" class="text-lg font-bold">{{ $mapel->nama }}</h2>
                        @if ($mapel->deskripsi)
                            <p class="mt-1 max-w-2xl text-sm leading-6 text-white/80">{{ $mapel->deskripsi }}</p>
                        @endif
                    </div>
                </div>
                <div class="w-full shrink-0 md:w-44">
                    <p class="mb-1.5 text-right text-xs font-semibold text-white/90">{{ $selMapel }}/{{ $semua->count() }} selesai</p>
                    <div class="h-2 overflow-hidden rounded-full bg-white/25" role="progressbar" aria-valuenow="{{ $persenMapel }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="h-full rounded-full bg-white" style="width: {{ $persenMapel }}%"></div>
                    </div>
                </div>
            </div>

            @if ($semua->isEmpty())
                <p class="px-6 py-8 text-sm text-slate-400 md:px-8">Materi untuk mata pelajaran ini sedang disiapkan guru.</p>
            @else
                <ol class="divide-y divide-slate-100">
                    @foreach ($semua as $m)
                        @php $selesai = in_array($m->id, $idSelesai); @endphp
                        <li>
                            <a href="{{ route('siswa.tkj.materi', $m) }}"
                               class="group flex items-center gap-4 px-6 py-4 transition hover:bg-slate-50 md:px-8">

                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-bold
                                    {{ $selesai ? 'bg-emerald-100 text-emerald-700' : 'bg-[var(--m-soft)] text-[var(--m-primary)] group-hover:bg-[var(--m-primary)] group-hover:text-white' }}">
                                    @if ($selesai) {!! $ico($cek, 'h-4 w-4') !!} @else {{ $loop->iteration }} @endif
                                </span>

                                <span class="min-w-0 flex-1">
                                    <span class="block truncate font-semibold text-slate-800">{{ $m->judul }}</span>
                                    @if ($m->ringkasan)
                                        <span class="mt-0.5 block truncate text-sm text-slate-500">{{ $m->ringkasan }}</span>
                                    @endif
                                </span>


                                @if ($m->soal_count > 0)
                                    @php $skor = $skorTerbaik[$m->id] ?? null; @endphp
                                    <span class="hidden shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold sm:inline-flex
                                        {{ $skor === null ? 'bg-slate-100 text-slate-500' : ($skor >= \App\Services\TkjGame::NILAI_LULUS ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700') }}">
                                        {{ $skor === null ? 'Ada latihan' : 'Latihan ' . $skor }}
                                    </span>
                                @endif

                                <span class="text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-slate-500">{!! $ico($kanan, 'h-5 w-5') !!}</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

    @empty
        <div class="rounded-[20px] border-2 border-dashed border-slate-200 bg-white px-6 py-14 text-center">
            <p class="font-semibold text-slate-700">Belum ada mata pelajaran untuk kelas {{ $labelTingkat[$tingkat] }}</p>
            <p class="mx-auto mt-1 max-w-md text-sm text-slate-400">Guru sedang menyiapkan materinya. Coba lihat tingkat lain dulu.</p>
        </div>
    @endforelse

    {{-- ===================== UJIAN SEMESTER ===================== --}}
    @if ($ujian['totalMateri'] > 0)
        @php
            [$wUtama, $wGelap] = $warnaTingkat[$tingkat];
            $persenUjian = $ujian['totalMateri'] > 0 ? round($ujian['selesai'] / $ujian['totalMateri'] * 100) : 0;
        @endphp
        <section class="relative overflow-hidden rounded-[24px] p-6 text-white shadow-xl md:p-8" aria-label="Ujian semester kelas {{ $labelTingkat[$tingkat] }}"
                 style="background: radial-gradient(50% 80% at 90% 0%, rgba(255,255,255,.25), transparent 60%), radial-gradient(40% 60% at 0% 100%, rgba(251,191,36,.35), transparent 70%), linear-gradient(130deg, {{ $wGelap }}, {{ $wUtama }} 55%, #DB2777);">
            <div class="relative z-10 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="max-w-xl">
                    <p class="text-sm font-semibold text-white/80">🎓 Ujian Semester</p>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight md:text-3xl">Ujian Kelas {{ $labelTingkat[$tingkat] }}</h2>
                    <p class="mt-2 text-[15px] leading-7 text-white/90">
                        Menguji pemahamanmu dari semua materi kelas {{ $labelTingkat[$tingkat] }}: {{ $ujian['jumlahSoal'] }} soal acak dari setiap materi.
                        Nilai {{ \App\Services\TkjGame::NILAI_LULUS }} ke atas lulus, dan XP diberikan di pencapaian pertama.
                    </p>

                    @if ($ujian['percobaan'] > 0)
                        <p class="mt-3 inline-flex rounded-full bg-white/20 px-3 py-1.5 text-xs font-bold ring-1 ring-white/30">
                            Nilai terbaikmu {{ $ujian['skorTerbaik'] }} &middot; {{ $ujian['percobaan'] }}x mencoba{{ $ujian['lulus'] ? ' &middot; Lulus ✔' : '' }}
                        </p>
                    @endif
                </div>

                <div class="w-full shrink-0 md:w-72">
                    @if ($ujian['terbuka'])
                        <a href="{{ route('siswa.tkj.ujian', $tingkat) }}"
                           class="flex w-full items-center justify-center gap-2 rounded-2xl bg-white px-6 py-4 text-base font-extrabold shadow-lg transition hover:scale-[1.02] active:scale-[.98]"
                           style="color: {{ $wGelap }}">
                            {{ $ujian['percobaan'] > 0 ? 'Ulangi ujian' : 'Mulai ujian' }} {!! $ico($kanan, 'h-5 w-5') !!}
                        </a>
                    @else
                        <div class="rounded-2xl bg-black/20 p-4 ring-1 ring-white/25">
                            <p class="text-sm font-bold">🔒 Belum terbuka</p>
                            <p class="mt-1 text-xs leading-5 text-white/85">Selesaikan semua materi kelas {{ $labelTingkat[$tingkat] }} dulu.</p>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/25">
                                <div class="h-full rounded-full bg-amber-300" style="width: {{ $persenUjian }}%"></div>
                            </div>
                            <p class="mt-1.5 text-right text-xs font-semibold">{{ $ujian['selesai'] }}/{{ $ujian['totalMateri'] }} materi selesai</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

</div>

@endsection
@extends('layouts.app')

@section('title', $materi->judul . ' - Jalur Belajar TKJ')
@section('page-title', 'Jalur Belajar TKJ')
@section('flash-kustom', '1')

@php
    /*
    | Dipakai siswa dan pratinjau guru ($pratinjau = true).
    | Dikirim controller: $materi, $isi, $bagian, $menit, $jalur, $posisi,
    | $totalMateri, $selesaiMapel, $selesai, $sebelumnya, $berikutnya
    */
    $mapel   = $materi->mapel;
    $tema    = $mapel->tema();
    $tingkat = $mapel->tingkat;
    $labelTingkat = \App\Models\TkjMapel::TINGKAT[$tingkat] ?? $tingkat;

    $urlIndex = $pratinjau
        ? route('guru.tkj.index', ['tingkat' => $tingkat])
        : route('siswa.tkj.index', ['tingkat' => $tingkat]);
    $rMateri = fn ($id) => $pratinjau ? route('guru.tkj.materi.lihat', $id) : route('siswa.tkj.materi', $id);

    $embedUrl = \App\Services\TkjBelajar::embedYoutube($materi->video_url);

    $persenMapel = $totalMateri > 0 ? round($selesaiMapel / $totalMateri * 100) : 0;
    $kelilingCincin = 138.23;
    $draft = $materi->status === 'draft';

    $I = [
        'kiri'  => 'M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18',
        'kanan' => 'M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3',
        'cek'   => 'M4.5 12.75l6 6 9-13.5',
        'jam'   => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'putar' => 'M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z',
        'buku'  => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
        'luar'  => 'M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25',
        'pensil'=> 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10',
        'chevR' => 'M8.25 4.5l7.5 7.5-7.5 7.5',
    ];
    $ico = fn (string $d, string $c = 'h-4 w-4') =>
        '<svg class="' . $c . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';

    $daftarIsi = [];
    if ($materi->video_url) { $daftarIsi[] = ['id' => 'video', 'judul' => 'Video', 'sub' => false]; }
    $daftarIsi[] = ['id' => 'isi-materi', 'judul' => 'Isi materi', 'sub' => false];
    foreach ($bagian as $b) { $daftarIsi[] = ['id' => $b['id'], 'judul' => $b['judul'], 'sub' => true]; }
    if ($jumlahSoal > 0 || $pratinjau) { $daftarIsi[] = ['id' => 'latihan', 'judul' => 'Latihan', 'sub' => false]; }
@endphp

@section('content')

<style>
    .materi-theme { --m-primary: #1F3C7A; --m-dark: #12264F; --m-soft: #EEF4FF; --m-accent: #C8D9FF; }
    .materi-theme :focus-visible { outline: 2px solid var(--m-primary); outline-offset: 2px; border-radius: 6px; }
    .materi-theme [id] { scroll-margin-top: 7rem; }
    .m-hero {
        background:
            radial-gradient(70% 90% at 88% -10%, rgba(255,255,255,.24), transparent 60%),
            radial-gradient(40% 60% at 5% 110%, rgba(255,255,255,.12), transparent 70%),
            linear-gradient(120deg, var(--m-dark) 0%, var(--m-primary) 100%);
    }
    .m-btn { background: linear-gradient(135deg, var(--m-dark), var(--m-primary)); }
    .m-net line   { stroke: var(--m-accent); stroke-opacity: .30; stroke-width: 1.4; }
    .m-net circle { fill: var(--m-accent); fill-opacity: .55; }
    .m-net .ring  { fill: none; stroke: var(--m-accent); stroke-opacity: .35; stroke-width: 1.2; }
    .m-net .hub   { fill-opacity: .9; }
    .m-spy a { border-left: 2px solid #e2e8f0; transition: color .15s, border-color .15s; }
    .m-spy a:hover { color: #0f172a; }
    .m-spy a.spy-aktif { border-left-color: var(--m-primary); color: #0f172a; font-weight: 600; }
    .m-baca-bar { transform-origin: left; transform: scaleX(0); background: var(--m-primary); }
    @media (prefers-reduced-motion: reduce) {
        .materi-theme * { animation: none !important; transition: none !important; }
        .materi-theme .animate-fade-up { opacity: 1 !important; transform: none !important; }
    }
</style>

<div class="materi-theme w-full pb-12" style="{{ $tema['css'] }}">

    {{-- Notifikasi (tandai selesai, dll.) berwarna sesuai mata pelajaran --}}
    @include('siswa.tkj._flash')

    <div class="pointer-events-none fixed inset-x-0 top-0 z-[60] h-[3px]" aria-hidden="true">
        <div id="bar-baca" class="m-baca-bar h-full w-full"></div>
    </div>

    {{-- Pratinjau guru --}}
    @if ($pratinjau)
        <div class="mb-5 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-amber-900">
                <span class="font-bold">Pratinjau guru.</span>
                Begini tampilan materi ini bagi siswa.@if ($draft) Materi ini masih draft, jadi belum terlihat siswa.@endif
            </p>
            @if ($materi->bisaDikelolaOleh(auth()->user()))
                <a href="{{ route('guru.tkj.materi.edit', $materi) }}" class="inline-flex items-center gap-2 self-start rounded-lg bg-white px-3.5 py-2 text-sm font-semibold text-amber-900 ring-1 ring-amber-200 hover:bg-amber-100 sm:self-auto">
                    {!! $ico($I['pensil']) !!} Ubah materi
                </a>
            @endif
        </div>
    @endif

    {{-- Jejak halaman --}}
    <nav class="mb-5 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-500" aria-label="Jejak halaman">
        <a href="{{ $urlIndex }}"
           class="mr-1 inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900"
           aria-label="Kembali ke daftar materi">{!! $ico($I['kiri']) !!}</a>
        <a href="{{ $urlIndex }}" class="hover:text-slate-900 hover:underline">{{ $pratinjau ? 'Kelola Mapel' : 'Jalur Belajar TKJ' }}</a>
        {!! $ico($I['chevR'], 'h-3.5 w-3.5 text-slate-300') !!}
        <a href="{{ $urlIndex }}" class="hover:text-slate-900 hover:underline">Kelas {{ $labelTingkat }}</a>
        {!! $ico($I['chevR'], 'h-3.5 w-3.5 text-slate-300') !!}
        <span class="max-w-[16rem] truncate sm:max-w-sm">{{ $mapel->nama }}</span>
    </nav>


    {{-- HERO --}}
    <header class="m-hero animate-fade-up relative mb-8 overflow-hidden rounded-[28px] px-6 py-9 text-white shadow-xl shadow-slate-900/10 sm:px-10 md:px-12 md:py-12">

        <svg class="m-net pointer-events-none absolute inset-y-0 right-0 hidden h-full w-[48%] sm:block"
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

        <div class="relative z-10 max-w-4xl">

            <div class="mb-5 flex flex-wrap items-center gap-2 text-xs font-semibold">
                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1.5 ring-1 ring-white/20">Kelas {{ $labelTingkat }}</span>

                @if ($posisi)
                    <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1.5 ring-1 ring-white/20">Materi {{ $posisi }} dari {{ $totalMateri }}</span>
                @endif
                @if ($draft)
                    <span class="inline-flex items-center rounded-full bg-amber-400/20 px-3 py-1.5 text-amber-100 ring-1 ring-amber-300/40">Draft</span>
                @endif
                @if ($selesai)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/20 px-3 py-1.5 text-emerald-100 ring-1 ring-emerald-300/40">{!! $ico($I['cek'], 'h-3.5 w-3.5') !!} Sudah selesai</span>
                @endif
            </div>

            <h1 class="text-3xl font-extrabold leading-[1.1] tracking-tight sm:text-4xl md:text-5xl" style="text-wrap: balance;">{{ $materi->judul }}</h1>

            <ul class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-white/80">
                <li class="inline-flex items-center gap-2"><span aria-hidden="true">{{ $tema['ikon'] }}</span> {{ $mapel->nama }}</li>
                <li class="inline-flex items-center gap-2">{!! $ico($I['jam']) !!} Sekitar {{ $menit }} menit baca</li>
                @if ($materi->video_url)
                    <li class="inline-flex items-center gap-2">{!! $ico($I['putar']) !!} Ada video</li>
                @endif
            </ul>

            @if ($materi->ringkasan)
                <div class="mt-8 max-w-3xl border-l-2 border-[var(--m-accent)] pl-5">
                    <p class="text-xs font-semibold text-white/60">Tujuan belajar</p>
                    <p class="mt-1.5 text-[15px] leading-7 text-white/95 md:text-base md:leading-8">{{ $materi->ringkasan }}</p>
                </div>
            @endif

            @if ($jalur->count() > 1)
                <nav class="mt-8 max-w-3xl" aria-label="Jalur materi">
                    <div class="flex items-center gap-1.5">
                        @foreach ($jalur as $j)
                            <a href="{{ $rMateri($j['id']) }}"
                               title="{{ $loop->iteration }}. {{ $j['judul'] }}{{ $j['selesai'] ? ' (selesai)' : '' }}"
                               aria-label="Materi {{ $loop->iteration }}: {{ $j['judul'] }}"
                               @if ($j['aktif']) aria-current="step" @endif
                               class="group flex h-6 min-w-[1.25rem] flex-1 items-center">
                                <span class="block w-full rounded-full transition-all group-hover:h-2
                                    {{ $j['aktif'] ? 'h-2 bg-white' : ($j['selesai'] ? 'h-1.5 bg-emerald-300' : 'h-1.5 bg-white/25 group-hover:bg-white/50') }}"></span>
                            </a>
                        @endforeach
                    </div>
                    @unless ($pratinjau)
                        <p class="mt-1 text-xs text-white/60">{{ $selesaiMapel }} dari {{ $totalMateri }} materi selesai di mata pelajaran ini</p>
                    @endunless
                </nav>
            @endif
        </div>
    </header>


    <div class="grid grid-cols-1 gap-8 xl:grid-cols-[minmax(0,1fr)_300px]">

        {{-- KOLOM UTAMA --}}
        <div class="min-w-0 space-y-8">

            @if ($embedUrl)
                <section id="video" aria-label="Video pembelajaran">
                    <div class="overflow-hidden rounded-[20px] bg-slate-950 shadow-lg shadow-slate-900/10 ring-1 ring-slate-900/10">
                        <div class="flex items-center gap-2.5 px-5 py-3 text-sm font-semibold text-white/90">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[var(--m-primary)] text-white">{!! $ico($I['putar'], 'h-3 w-3') !!}</span>
                            Video pembelajaran
                        </div>
                        <div class="aspect-video w-full bg-black">
                            <iframe class="h-full w-full" src="{{ $embedUrl }}" title="Video materi {{ $materi->judul }}" loading="lazy"
                                    allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>
                </section>
            @elseif ($materi->video_url)
                <a id="video" href="{{ $materi->video_url }}" target="_blank" rel="noopener noreferrer"
                   class="group flex items-center justify-between gap-4 rounded-[20px] border border-slate-200 bg-white p-5 transition hover:border-[var(--m-accent)] hover:bg-[var(--m-soft)]">
                    <div class="flex min-w-0 items-center gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[var(--m-primary)] text-white">{!! $ico($I['putar'], 'h-5 w-5') !!}</span>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800">Video referensi</p>
                            <p class="truncate text-sm text-slate-500">Dibuka di tab baru</p>
                        </div>
                    </div>
                    <span class="text-slate-400 transition group-hover:text-[var(--m-primary)]">{!! $ico($I['luar'], 'h-5 w-5') !!}</span>
                </a>
            @endif

            <article id="isi-materi" class="overflow-hidden rounded-[20px] border border-slate-200/80 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-4 md:px-10">
                    <h2 class="flex items-center gap-2.5 text-base font-bold text-slate-800">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[var(--m-soft)] text-[var(--m-primary)]">{!! $ico($I['buku']) !!}</span>
                        Isi materi
                    </h2>
                    <span class="inline-flex items-center gap-1.5 text-xs text-slate-400">{!! $ico($I['jam'], 'h-3.5 w-3.5') !!} {{ $menit }} menit</span>
                </div>

                <div class="px-6 py-8 md:px-10 md:py-10">
                    @if (count($isi))
                        <div class="max-w-[68ch] space-y-5 text-[16px] leading-[1.9] text-slate-700 md:text-[17px]">
                            @include('siswa.tkj._isi', ['isi' => $isi])
                        </div>
                    @else
                        <p class="text-slate-400">Isi materi ini belum ditambahkan.</p>
                    @endif
                </div>
            </article>

            {{-- LATIHAN --}}
            @if ($jumlahSoal > 0)
                <section id="latihan" class="rounded-[20px] border border-[var(--m-accent)] bg-[var(--m-soft)] p-5 md:p-6" aria-label="Latihan soal">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-[var(--m-primary)]">{!! $ico($I['cek'], 'h-5 w-5') !!}</span>
                            <div>
                                <h2 class="font-bold text-slate-800">Uji pemahamanmu</h2>
                                <p class="mt-1 text-sm leading-6 text-slate-600">
                                    {{ $jumlahSoal }} soal pilihan ganda. Nilai {{ \App\Services\TkjGame::NILAI_LULUS }} ke atas dianggap lulus.
                                </p>
                                @if ($skorTerbaik !== null)
                                    <p class="mt-1 text-sm font-semibold {{ $skorTerbaik >= \App\Services\TkjGame::NILAI_LULUS ? 'text-emerald-700' : 'text-amber-700' }}">
                                        Skor terbaikmu {{ $skorTerbaik }}, dari {{ $percobaan }} kali mencoba.
                                    </p>
                                @else
                                    <p class="mt-1 text-xs text-slate-500">
                                        +{{ \App\Services\TkjGame::XP_LULUS }} XP saat pertama kali lulus, bonus +{{ \App\Services\TkjGame::XP_SEMPURNA }} XP untuk nilai 100.
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if ($pratinjau)
                            <a href="{{ route('guru.tkj.soal.index', $materi) }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[var(--m-primary)] ring-1 ring-[var(--m-accent)] transition hover:bg-[var(--m-soft)]">Kelola soal</a>
                        @else
                            <a href="{{ route('siswa.tkj.latihan', $materi) }}" class="m-btn inline-flex shrink-0 items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition hover:brightness-110">
                                {{ $percobaan > 0 ? 'Coba lagi' : 'Mulai latihan' }} {!! $ico($I['kanan']) !!}
                            </a>
                        @endif
                    </div>
                </section>
            @elseif ($pratinjau)
                <section id="latihan" class="rounded-[20px] border-2 border-dashed border-slate-200 bg-white p-5 text-center md:p-6">
                    <p class="font-semibold text-slate-700">Materi ini belum punya soal latihan</p>
                    <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">Siswa akan melihat bagian latihan setelah ada soal.</p>
                    <a href="{{ route('guru.tkj.soal.index', $materi) }}" class="mt-4 inline-flex items-center rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-[var(--m-primary)] ring-1 ring-slate-200 hover:bg-slate-50">Tambah soal</a>
                </section>
            @endif
        </div>


        {{-- PANEL SAMPING --}}
        <aside class="space-y-5 xl:sticky xl:top-28 xl:self-start">

            <div class="rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm">

                @if ($posisi && ! $pratinjau)
                    <div class="mb-5 flex items-center gap-4">
                        <div class="relative h-14 w-14 shrink-0" role="progressbar" aria-valuenow="{{ $persenMapel }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres mata pelajaran">
                            <svg class="h-14 w-14 -rotate-90" viewBox="0 0 56 56" aria-hidden="true">
                                <circle cx="28" cy="28" r="22" fill="none" stroke="#e2e8f0" stroke-width="6"/>
                                <circle cx="28" cy="28" r="22" fill="none" stroke="var(--m-primary)" stroke-width="6" stroke-linecap="round"
                                        stroke-dasharray="{{ round($persenMapel / 100 * $kelilingCincin, 2) }} {{ $kelilingCincin }}"/>
                            </svg>
                            <span class="absolute inset-0 flex items-center justify-center text-[13px] font-extrabold text-slate-800">{{ $persenMapel }}%</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-800">Progres mata pelajaran</p>
                            <p class="mt-0.5 text-xs leading-5 text-slate-500">{{ $selesaiMapel }} dari {{ $totalMateri }} materi sudah selesai</p>
                        </div>
                    </div>
                @endif

                @if ($pratinjau)
                    <p class="text-sm leading-6 text-slate-500">Tombol "Tandai selesai" hanya muncul untuk siswa.</p>
                @elseif ($selesai)
                    <div class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-50 py-3.5 text-sm font-bold text-emerald-700 ring-1 ring-emerald-100">
                        {!! $ico($I['cek']) !!} Materi ini sudah selesai
                    </div>
                @else
                    <form method="POST" action="{{ route('siswa.tkj.selesai', $materi) }}">
                        @csrf
                        <button type="submit" class="m-btn flex w-full items-center justify-center gap-2 rounded-xl py-3.5 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition hover:brightness-110 active:scale-[.98]">
                            {!! $ico($I['cek']) !!} Tandai selesai
                        </button>
                    </form>
                    <p class="mt-2.5 text-center text-xs text-slate-400">Tandai setelah kamu selesai membaca.</p>
                @endif
            </div>

            <nav class="m-spy hidden rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm xl:block" aria-label="Di halaman ini">
                <p class="mb-3 text-sm font-bold text-slate-800">Di halaman ini</p>
                <div class="flex flex-col">
                    @foreach ($daftarIsi as $d)
                        <a href="#{{ $d['id'] }}" data-spy="{{ $d['id'] }}" class="py-1.5 text-sm text-slate-500 {{ $d['sub'] ? 'pl-7' : 'pl-3' }}">{{ $d['judul'] }}</a>
                    @endforeach
                </div>
            </nav>
        </aside>
    </div>


    {{-- Materi sebelumnya / berikutnya --}}
    @if ($sebelumnya || $berikutnya)
        <nav class="mt-10 grid grid-cols-1 gap-3 sm:grid-cols-2" aria-label="Pindah materi">
            @if ($sebelumnya)
                <a href="{{ $rMateri($sebelumnya->id) }}"
                   class="group flex items-center gap-4 rounded-[16px] border border-slate-200 bg-white p-4 transition hover:border-[var(--m-accent)] hover:bg-[var(--m-soft)]">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition group-hover:bg-[var(--m-primary)] group-hover:text-white">{!! $ico($I['kiri']) !!}</span>
                    <span class="min-w-0">
                        <span class="block text-xs text-slate-400">Materi sebelumnya</span>
                        <span class="block truncate text-sm font-bold text-slate-800">{{ $sebelumnya->judul }}</span>
                    </span>
                </a>
            @endif
            @if ($berikutnya)
                <a href="{{ $rMateri($berikutnya->id) }}"
                   class="group flex items-center gap-4 rounded-[16px] border border-slate-200 bg-white p-4 transition hover:border-[var(--m-accent)] hover:bg-[var(--m-soft)] {{ $sebelumnya ? 'justify-end text-right' : 'justify-between text-left sm:col-span-2' }}">
                    <span class="min-w-0">
                        <span class="block text-xs text-slate-400">Materi berikutnya</span>
                        <span class="block truncate text-sm font-bold text-slate-800">{{ $berikutnya->judul }}</span>
                    </span>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition group-hover:bg-[var(--m-primary)] group-hover:text-white">{!! $ico($I['kanan']) !!}</span>
                </a>
            @endif
        </nav>
    @endif

</div>

@endsection


@push('scripts')
<script>
(function () {
    var bar = document.getElementById('bar-baca');
    var isi = document.getElementById('isi-materi');
    var tunggu = false;

    function hitung() {
        tunggu = false;
        if (!bar || !isi) return;
        var r = isi.getBoundingClientRect();
        var p = (window.innerHeight * 0.5 - r.top) / r.height;
        bar.style.transform = 'scaleX(' + Math.max(0, Math.min(1, p)) + ')';
    }
    function jadwalkan() { if (!tunggu) { tunggu = true; requestAnimationFrame(hitung); } }
    window.addEventListener('scroll', jadwalkan, { passive: true });
    window.addEventListener('resize', jadwalkan);
    hitung();

    var links = [].slice.call(document.querySelectorAll('[data-spy]'));
    if (!links.length || !('IntersectionObserver' in window)) return;
    var peta = {};
    links.forEach(function (l) { peta[l.getAttribute('data-spy')] = l; });

    var io = new IntersectionObserver(function (entri) {
        entri.forEach(function (e) {
            if (!e.isIntersecting) return;
            links.forEach(function (l) { l.classList.remove('spy-aktif'); });
            var l = peta[e.target.id];
            if (l) l.classList.add('spy-aktif');
        });
    }, { rootMargin: '-15% 0px -70% 0px' });

    Object.keys(peta).forEach(function (id) {
        var el = document.getElementById(id);
        if (el) io.observe(el);
    });
})();
</script>
@endpush
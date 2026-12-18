@extends('layouts.app')

@section('title', $materi->judul . ' - Konekta')
@section('page-title', 'Detail Materi')
@section('flash-kustom', '1')

@php
    /*
    |--------------------------------------------------------------------------
    | Data dasar
    |--------------------------------------------------------------------------
    */
    $selesai = $materi->progress->first()?->selesai ?? false;

    $sebelumnya  = $sebelumnya ?? null;
    $berikutnya  = $berikutnya ?? null;
    $posisi      = $posisi ?? null;
    $totalMateri = $totalMateri ?? 0;
    $selesaiMapel = $selesaiMapel ?? 0;
    $jalur = $jalur ?? collect();

    $namaMapel = $materi->pengampu?->mapel?->nama_mapel;
    $namaGuru  = $materi->pengampu?->guru?->name;

    $urlMapel = $materi->pengampu_id
        ? route('siswa.mapel.show', [$materi->pengampu_id, 'tab' => 'materi'])
        : route('siswa.ruang-kelas.index');

    // Video: YouTube ditanam langsung, link lain dibuka di tab baru
    $embedUrl = null;
    if ($materi->video_url && preg_match('/(?:youtube.com\/watch\?v=|youtu.be\/)([a-zA-Z0-9_-]+)/', $materi->video_url, $match)) {
        $embedUrl = 'https://www.youtube.com/embed/' . $match[1];
    }

    /*
    |--------------------------------------------------------------------------
    | Isi materi -> paragraf + subjudul
    |--------------------------------------------------------------------------
    | Teks dipecah di baris kosong. Satu baris pendek tanpa tanda baca akhir
    | yang diikuti teks lain dianggap subjudul; subjudul dipakai untuk daftar
    | "Di halaman ini" di samping.
    */
    $teks  = trim(str_replace(["\r\n", "\r"], "\n", (string) $materi->konten));
    $blok  = $teks === '' ? [] : array_values(array_filter(array_map('trim', preg_split('/\n{2,}/', $teks))));
    $isi   = [];
    $bagian = [];

    foreach ($blok as $i => $b) {
        $subjudul = ! str_contains($b, "\n")
            && mb_strlen($b) <= 70
            && isset($blok[$i + 1])
            && ! preg_match('/[.;,!]$/u', $b)
            && ! preg_match('/^[-*•]\s/u', $b);

        if ($subjudul) {
            $id = 'bagian-' . (count($bagian) + 1);
            $bagian[] = ['id' => $id, 'judul' => $b];
            $isi[] = ['tipe' => 'h', 'id' => $id, 'teks' => $b];
        } else {
            $isi[] = ['tipe' => 'p', 'teks' => $b];
        }
    }

    $jumlahKata  = $teks === '' ? 0 : count(preg_split('/\s+/u', $teks));
    $menitBaca   = max(1, (int) ceil($jumlahKata / 200));

    /*
    |--------------------------------------------------------------------------
    | Tema warna (mengikuti kartu di daftar materi)
    |--------------------------------------------------------------------------
    */
    // Palet sama persis dengan kartu di daftar materi (mapel/show.blade.php).
    // Kartu mengirim ?w=0..3 (urutan kartu % 4), jadi warna selalu cocok dengan kartu yang diklik.
    $palet = [
        ['primary' => '#2458B8', 'dark' => '#1D478F', 'soft' => '#EAF1FF', 'accent' => '#BFD4FF'], // biru
        ['primary' => '#5B3FA6', 'dark' => '#453080', 'soft' => '#F1ECFF', 'accent' => '#D8C9FF'], // ungu
        ['primary' => '#167C91', 'dark' => '#126276', 'soft' => '#E8F8FA', 'accent' => '#B8E8ED'], // cyan
        ['primary' => '#354B91', 'dark' => '#29396F', 'soft' => '#EEF4FF', 'accent' => '#C8D9FF'], // indigo
    ];

    $w    = (int) request('w', 0);
    $tema = $palet[(($w % 4) + 4) % 4];

    /*
    |--------------------------------------------------------------------------
    | Asesmen formatif di mata pelajaran ini
    |--------------------------------------------------------------------------
    */
    $formatifIds = $materi->pengampu_id
        ? \App\Models\Kuis::where('pengampu_id', $materi->pengampu_id)->where('jenis', 'formatif')->pluck('id')
        : collect();

    $formatifSelesai = $formatifIds->isEmpty()
        ? 0
        : \App\Models\HasilKuis::where('user_id', auth()->id())
            ->where('status', 'selesai')
            ->whereIn('kuis_id', $formatifIds)
            ->count();

    // Dipakai card notifikasi (tombol "Materi berikutnya")
    $rMateri = fn ($id) => route('siswa.materi.show', $id);

    $persenMapel = $totalMateri > 0 ? round($selesaiMapel / $totalMateri * 100) : 0;
    $kelilingCincin = 138.23; // 2 * pi * r (r = 22)
    $sudahLead = false;

    // Ikon (heroicons outline)
    $I = [
        'kiri'    => 'M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18',
        'kanan'   => 'M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3',
        'cek'     => 'M4.5 12.75l6 6 9-13.5',
        'jam'     => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        'guru'    => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
        'klip'    => 'M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13',
        'putar'   => 'M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z',
        'buku'    => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
        'unduh'   => 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3',
        'dokumen' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
        'luar'    => 'M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25',
        'chevR'   => 'M8.25 4.5l7.5 7.5-7.5 7.5',
    ];
    $ico = fn (string $d, string $c = 'h-4 w-4') =>
        '<svg class="' . $c . '" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/></svg>';

    // Warna lencana tipe file
    $warnaFile = [
        'pdf' => 'bg-rose-50 text-rose-600', 'doc' => 'bg-blue-50 text-blue-600', 'docx' => 'bg-blue-50 text-blue-600',
        'ppt' => 'bg-orange-50 text-orange-600', 'pptx' => 'bg-orange-50 text-orange-600',
        'xls' => 'bg-emerald-50 text-emerald-600', 'xlsx' => 'bg-emerald-50 text-emerald-600',
        'jpg' => 'bg-violet-50 text-violet-600', 'jpeg' => 'bg-violet-50 text-violet-600', 'png' => 'bg-violet-50 text-violet-600',
        'mp4' => 'bg-pink-50 text-pink-600', 'zip' => 'bg-amber-50 text-amber-700', 'rar' => 'bg-amber-50 text-amber-700',
    ];

    // Daftar "Di halaman ini"
    $daftarIsi = [];
    if ($embedUrl || $materi->video_url) { $daftarIsi[] = ['id' => 'video', 'judul' => 'Video', 'sub' => false]; }
    $daftarIsi[] = ['id' => 'isi-materi', 'judul' => 'Isi materi', 'sub' => false];
    foreach ($bagian as $b) { $daftarIsi[] = ['id' => $b['id'], 'judul' => $b['judul'], 'sub' => true]; }
    if ($materi->lampiran->isNotEmpty()) { $daftarIsi[] = ['id' => 'lampiran', 'judul' => 'File lampiran', 'sub' => false]; }
    $daftarIsi[] = ['id' => 'diskusi', 'judul' => 'Diskusi', 'sub' => false];
@endphp

@section('content')

<style>
    .materi-theme {
        --m-primary: {{ $tema['primary'] }};
        --m-dark: {{ $tema['dark'] }};
        --m-soft: {{ $tema['soft'] }};
        --m-accent: {{ $tema['accent'] }};
    }
    .materi-theme :focus-visible { outline: 2px solid var(--m-primary); outline-offset: 2px; border-radius: 6px; }
    .materi-theme [id] { scroll-margin-top: 7rem; }

    .m-hero {
        background:
            radial-gradient(70% 90% at 88% -10%, rgba(255,255,255,.14), transparent 60%),
            linear-gradient(120deg, var(--m-dark) 0%, var(--m-primary) 100%);
    }
    .m-net line   { stroke: var(--m-accent); stroke-opacity: .30; stroke-width: 1.4; }
    .m-net circle { fill: var(--m-accent); fill-opacity: .55; }
    .m-net .ring  { fill: none; stroke: var(--m-accent); stroke-opacity: .35; stroke-width: 1.2; }
    .m-net .hub   { fill-opacity: .9; }
    .m-btn  { background: linear-gradient(135deg, var(--m-dark), var(--m-primary)); }

    .m-spy a { border-left: 2px solid #e2e8f0; transition: color .15s, border-color .15s; }
    .m-spy a:hover { color: #0f172a; }
    .m-spy a.spy-aktif { border-left-color: var(--m-primary); color: #0f172a; font-weight: 600; }

    .m-baca-bar { transform-origin: left; transform: scaleX(0); background: var(--m-primary); }

    @media (prefers-reduced-motion: reduce) {
        .materi-theme * { animation: none !important; transition: none !important; }
        .materi-theme .animate-fade-up { opacity: 1 !important; transform: none !important; }
    }
</style>

<div class="materi-theme w-full pb-12">

    {{-- Card notifikasi (sesudah "Tandai selesai", dll.) berwarna sesuai tema materi --}}
    @include('siswa.tkj._flash')

    {{-- Bilah progres baca (mengikuti scroll di isi materi) --}}
    <div class="pointer-events-none fixed inset-x-0 top-0 z-[60] h-[3px] bg-transparent" aria-hidden="true">
        <div id="bar-baca" class="m-baca-bar h-full w-full"></div>
    </div>


    {{-- ===================================================== --}}
    {{-- JEJAK HALAMAN --}}
    {{-- ===================================================== --}}
    <nav class="mb-5 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-500" aria-label="Jejak halaman">

        <a href="{{ $urlMapel }}"
           class="mr-1 inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900"
           aria-label="Kembali ke daftar materi">
            {!! $ico($I['kiri']) !!}
        </a>

        <a href="{{ route('siswa.ruang-kelas.index') }}" class="hover:text-slate-900 hover:underline">Ruang Kelas</a>

        @if ($namaMapel)
            {!! $ico($I['chevR'], 'h-3.5 w-3.5 text-slate-300') !!}
            <a href="{{ $urlMapel }}" class="hover:text-slate-900 hover:underline">{{ $namaMapel }}</a>
        @endif

        {!! $ico($I['chevR'], 'h-3.5 w-3.5 text-slate-300') !!}
        <span class="max-w-[16rem] truncate font-medium text-slate-700 sm:max-w-sm" aria-current="page">{{ $materi->judul }}</span>
    </nav>


    {{-- ===================================================== --}}
    {{-- HERO --}}
    {{-- ===================================================== --}}
    <header class="m-hero animate-fade-up relative mb-8 overflow-hidden rounded-[28px] px-6 py-9 text-white shadow-xl shadow-slate-900/10 sm:px-10 md:px-12 md:py-12">

        {{-- Motif topologi jaringan (khas TKJ), memudar ke arah teks --}}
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

                @if ($posisi)
                    <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1.5 text-white ring-1 ring-white/20">
                        Materi {{ $posisi }} dari {{ $totalMateri }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-white ring-1 ring-white/20">
                        {!! $ico($I['buku'], 'h-3.5 w-3.5') !!} Materi pembelajaran
                    </span>
                @endif

                @if ($selesai)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/20 px-3 py-1.5 text-emerald-100 ring-1 ring-emerald-300/40">
                        {!! $ico($I['cek'], 'h-3.5 w-3.5') !!} Sudah selesai
                    </span>
                @endif
            </div>

            <h1 class="text-3xl font-extrabold leading-[1.1] tracking-tight sm:text-4xl md:text-5xl" style="text-wrap: balance;">
                {{ $materi->judul }}
            </h1>

            <ul class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-white/80">
                @if ($namaGuru)
                    <li class="inline-flex items-center gap-2">{!! $ico($I['guru']) !!} {{ $namaGuru }}</li>
                @endif
                <li class="inline-flex items-center gap-2">{!! $ico($I['jam']) !!} Sekitar {{ $menitBaca }} menit baca</li>
                @if ($materi->video_url)
                    <li class="inline-flex items-center gap-2">{!! $ico($I['putar']) !!} Ada video</li>
                @endif
                @if ($materi->lampiran->isNotEmpty())
                    <li class="inline-flex items-center gap-2">{!! $ico($I['klip']) !!} {{ $materi->lampiran->count() }} file lampiran</li>
                @endif
            </ul>

            @if ($materi->kompetensi_dasar)
                <div class="mt-8 max-w-3xl border-l-2 border-[var(--m-accent)] pl-5">
                    <p class="text-xs font-semibold text-white/60">Kompetensi dasar</p>
                    <p class="mt-1.5 text-[15px] leading-7 text-white/95 md:text-base md:leading-8">{{ $materi->kompetensi_dasar }}</p>
                </div>
            @endif

            {{-- Jalur materi: setiap garis = satu materi di mata pelajaran ini --}}
            @if ($jalur->count() > 1)
                <nav class="mt-8 max-w-3xl" aria-label="Jalur materi">
                    <div class="flex items-center gap-1.5">
                        @foreach ($jalur as $j)
                            <a href="{{ route('siswa.materi.show', $j['id']) }}"
                               title="{{ $loop->iteration }}. {{ $j['judul'] }}{{ $j['selesai'] ? ' (selesai)' : '' }}"
                               aria-label="Materi {{ $loop->iteration }}: {{ $j['judul'] }}"
                               @if ($j['aktif']) aria-current="step" @endif
                               class="group flex h-6 min-w-[1.25rem] flex-1 items-center">
                                <span class="block w-full rounded-full transition-all group-hover:h-2
                                    {{ $j['aktif'] ? 'h-2 bg-white' : ($j['selesai'] ? 'h-1.5 bg-emerald-300' : 'h-1.5 bg-white/25 group-hover:bg-white/50') }}"></span>
                            </a>
                        @endforeach
                    </div>
                    <p class="mt-1 text-xs text-white/60">{{ $selesaiMapel }} dari {{ $totalMateri }} materi selesai di mata pelajaran ini</p>
                </nav>
            @endif
        </div>
    </header>


    {{-- ===================================================== --}}
    {{-- ISI + PANEL SAMPING --}}
    {{-- ===================================================== --}}
    @php $adaNavMateri = (bool) ($sebelumnya || $berikutnya); @endphp
    {{-- Layout xl: kolom kiri = isi materi -> navigasi materi -> diskusi (menempel berurutan,
         tinggi mengikuti isi). Panel samping dibentang di kolom kanan sepanjang ketiganya,
         jadi tidak lagi memaksa jarak kosong di bawah isi materi. --}}
    <div class="grid grid-cols-1 gap-x-8 gap-y-5 xl:grid-cols-[minmax(0,1fr)_300px] {{ $adaNavMateri ? 'xl:grid-rows-[auto_auto_1fr]' : 'xl:grid-rows-[auto_1fr]' }}">

        {{-- ---------------- KOLOM UTAMA ---------------- --}}
        <div class="min-w-0 space-y-8 xl:col-start-1 xl:row-start-1">

            {{-- VIDEO --}}
            @if ($embedUrl)
                <section id="video" aria-label="Video pembelajaran">
                    <div class="overflow-hidden rounded-[20px] bg-slate-950 shadow-lg shadow-slate-900/10 ring-1 ring-slate-900/10">
                        <div class="flex items-center gap-2.5 px-5 py-3 text-sm font-semibold text-white/90">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[var(--m-primary)] text-white">{!! $ico($I['putar'], 'h-3 w-3') !!}</span>
                            Video pembelajaran
                        </div>
                        <div class="aspect-video w-full bg-black">
                            <iframe class="h-full w-full"
                                    src="{{ $embedUrl }}"
                                    title="Video materi {{ $materi->judul }}"
                                    loading="lazy"
                                    allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen></iframe>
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


            {{-- ISI MATERI --}}
            <article id="isi-materi" class="overflow-hidden rounded-[20px] border border-slate-200/80 bg-white shadow-sm">

                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-4 md:px-10">
                    <h2 class="flex items-center gap-2.5 text-base font-bold text-slate-800">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[var(--m-soft)] text-[var(--m-primary)]">{!! $ico($I['buku']) !!}</span>
                        Isi materi
                    </h2>
                    <span class="inline-flex items-center gap-1.5 text-xs text-slate-400">{!! $ico($I['jam'], 'h-3.5 w-3.5') !!} {{ $menitBaca }} menit</span>
                </div>

                <div class="px-6 py-8 md:px-10 md:py-10">
                    @if (count($isi))
                        <div class="max-w-[68ch] space-y-5 text-[16px] leading-[1.9] text-slate-700 md:text-[17px]">
                            @foreach ($isi as $blokIsi)
                                @if ($blokIsi['tipe'] === 'h')
                                    <h3 id="{{ $blokIsi['id'] }}" class="!mt-10 border-l-[3px] border-[var(--m-primary)] pl-4 text-xl font-bold leading-snug tracking-tight text-slate-900">{{ $blokIsi['teks'] }}</h3>
                                @elseif (! $sudahLead)
                                    @php $sudahLead = true; @endphp
                                    <p class="whitespace-pre-line text-[17px] font-medium leading-[1.85] text-slate-800 md:text-[19px]">{{ $blokIsi['teks'] }}</p>
                                @else
                                    <p class="whitespace-pre-line">{{ $blokIsi['teks'] }}</p>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <p class="text-slate-400">Guru belum menambahkan isi materi untuk bagian ini.</p>
                    @endif
                </div>
            </article>


            {{-- LAMPIRAN --}}
            @if ($materi->lampiran->isNotEmpty())
                <section id="lampiran" aria-labelledby="judul-lampiran">

                    <h2 id="judul-lampiran" class="mb-4 flex items-center gap-2.5 text-base font-bold text-slate-800">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[var(--m-soft)] text-[var(--m-primary)]">{!! $ico($I['klip']) !!}</span>
                        File lampiran
                        <span class="text-sm font-medium text-slate-400">{{ $materi->lampiran->count() }} file</span>
                    </h2>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ($materi->lampiran as $l)
                            @php $ext = strtolower($l->ekstensi ?? ''); @endphp

                            <a href="{{ route('siswa.materi.lampiran.unduh', $l) }}"
                               class="group flex items-center gap-4 rounded-[14px] border border-slate-200 bg-white p-3.5 transition hover:border-[var(--m-accent)] hover:bg-[var(--m-soft)]">

                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-[11px] font-extrabold {{ $warnaFile[$ext] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $ext !== '' ? strtoupper(mb_substr($ext, 0, 4)) : 'FILE' }}
                                </span>

                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold text-slate-800">{{ $l->nama_asli }}</span>
                                    <span class="mt-0.5 block text-xs text-slate-400">{{ $l->ukuranFormatted() }}</span>
                                </span>

                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition group-hover:bg-[var(--m-primary)] group-hover:text-white" title="Unduh">
                                    {!! $ico($I['unduh']) !!}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

        </div>


        {{-- ---------------- PANEL SAMPING ---------------- --}}
        <aside class="space-y-5 xl:sticky xl:top-28 xl:col-start-2 xl:row-start-1 xl:self-start {{ $adaNavMateri ? 'xl:row-span-3' : 'xl:row-span-2' }}">

            {{-- Status & tombol selesai --}}
            <div class="rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm">

                @if ($posisi)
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

                @if ($selesai)
                    <div class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-50 py-3.5 text-sm font-bold text-emerald-700 ring-1 ring-emerald-100">
                        {!! $ico($I['cek'], 'h-4 w-4') !!} Materi ini sudah selesai
                    </div>
                @else
                    <form method="POST" action="{{ route('siswa.materi.selesai', $materi) }}">
                        @csrf
                        <button type="submit"
                                class="m-btn flex w-full items-center justify-center gap-2 rounded-xl py-3.5 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition hover:brightness-110 active:scale-[.98]">
                            {!! $ico($I['cek'], 'h-4 w-4') !!} Tandai selesai
                        </button>
                    </form>
                    <p class="mt-2.5 text-center text-xs text-slate-400">Tandai setelah kamu selesai membaca.</p>
                @endif
            </div>


            {{-- Di halaman ini (hanya layar lebar) --}}
            <nav class="m-spy hidden rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm xl:block" aria-label="Di halaman ini">
                <p class="mb-3 text-sm font-bold text-slate-800">Di halaman ini</p>

                <div class="flex flex-col">
                    @foreach ($daftarIsi as $d)
                        <a href="#{{ $d['id'] }}" data-spy="{{ $d['id'] }}"
                           class="py-1.5 text-sm text-slate-500 {{ $d['sub'] ? 'pl-7' : 'pl-3' }}">
                            {{ $d['judul'] }}
                        </a>
                    @endforeach
                </div>
            </nav>


            {{-- Asesmen formatif --}}
            @if ($formatifIds->isNotEmpty())
                <div class="rounded-[20px] border border-[var(--m-accent)] bg-[var(--m-soft)] p-5">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-[var(--m-primary)]">{!! $ico($I['dokumen']) !!}</span>
                        <div>
                            <p class="text-sm font-bold text-slate-800">Uji pemahamanmu</p>
                            <p class="mt-1 text-xs leading-5 text-slate-600">
                                {{ $formatifIds->count() }} asesmen formatif di mata pelajaran ini, {{ $formatifSelesai }} sudah kamu selesaikan.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('siswa.mapel.show', [$materi->pengampu_id, 'tab' => 'formatif']) }}"
                       class="m-btn mt-4 flex w-full items-center justify-center gap-2 rounded-xl py-3 text-sm font-bold text-white transition hover:brightness-110">
                        Buka asesmen formatif {!! $ico($I['kanan']) !!}
                    </a>
                </div>
            @endif

        </aside>


    {{-- ===================================================== --}}
    {{-- MATERI SEBELUMNYA / BERIKUTNYA --}}
    {{-- ===================================================== --}}
    @if ($sebelumnya || $berikutnya)
        <nav class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:col-start-1 xl:row-start-2" aria-label="Pindah materi">

            @if ($sebelumnya)
                <a href="{{ route('siswa.materi.show', $sebelumnya) }}"
                   class="group flex items-center gap-4 rounded-[16px] border border-slate-200 bg-white p-4 transition hover:border-[var(--m-accent)] hover:bg-[var(--m-soft)]">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition group-hover:bg-[var(--m-primary)] group-hover:text-white">{!! $ico($I['kiri']) !!}</span>
                    <span class="min-w-0">
                        <span class="block text-xs text-slate-400">Materi sebelumnya</span>
                        <span class="block truncate text-sm font-bold text-slate-800">{{ $sebelumnya->judul }}</span>
                    </span>
                </a>
            @endif

            @if ($berikutnya)
                <a href="{{ route('siswa.materi.show', $berikutnya) }}"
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


    {{-- ===================================================== --}}
    {{-- DISKUSI --}}
    {{-- ===================================================== --}}
    <section id="diskusi" class="-mt-4 min-w-0 xl:col-start-1 {{ $adaNavMateri ? 'xl:row-start-3' : 'xl:row-start-2' }}">
        @include('diskusi._thread', [
            'kelas' => $kelas,
            'materi' => $materi,
            'pesanMateri' => $pesanMateri,
            'tema' => 'guru'
        ])
    </section>

    </div>{{-- /grid isi + panel samping --}}

</div>

@endsection


@push('scripts')
<script>
(function () {
    // Bilah progres baca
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

    // Daftar "Di halaman ini": tandai bagian yang sedang dibaca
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
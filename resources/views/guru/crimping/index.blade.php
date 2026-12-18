{{-- =========================================================
     HASIL CRIMPING SISWA (guru, hanya melihat)
     Data dari CrimpingController@guruIndex: $hasil (HasilCrimping + user)
     Tampilan: ringkasan di atas, lalu SATU KARTU PER SISWA berisi
     statistik, tren kesalahan, pembahasan, dan riwayat percobaan.
========================================================== --}}
@extends('layouts.app')
@section('title', 'Hasil Simulasi Crimping - Konekta')
@section('page-title', 'Hasil Simulasi Crimping')

@section('content')
@include('guru.simulasi._tabs')
@php
    $total     = $hasil->count();
    $berhasil  = $hasil->where('berhasil', true)->count();
    $persen    = $total ? (int) round($berhasil / $total * 100) : 0;
    $rataWaktu = (int) $hasil->whereNotNull('waktu_detik')->avg('waktu_detik');

    // Jenis kesalahan: [ikon, penjelasan, gradasi, saran untuk siswa]
    $jenisInfo = [
        'Urutan warna salah' => ['🎨', 'Susunan warna kabel belum sesuai T568A / T568B.',      'from-rose-400 to-pink-500',    'Latih lagi urutan warna T568A / T568B.'],
        'Klip terbalik'      => ['📎', 'Klip konektor menghadap ke atas, seharusnya ke bawah.', 'from-amber-400 to-orange-500', 'Ingat: klip konektor harus menghadap ke bawah.'],
        'Kupasan jaket'      => ['✂️', 'Kupasan jaket kabel di luar 20–30 mm.',                 'from-violet-400 to-indigo-500', 'Kupas jaket kabel sekitar 20–30 mm.'],
        'Panjang potongan'   => ['📏', 'Panjang kabel setelah dipotong di luar 11–14 mm.',      'from-sky-400 to-blue-500',     'Potong kabel sekitar 11–14 mm sebelum dipasang.'],
    ];

    $klasifikasi = function (string $c): ?string {
        if (str_contains($c, 'posisi warna')) return 'Urutan warna salah';
        if (str_contains($c, 'klip'))         return 'Klip terbalik';
        if (str_contains($c, 'kupasan'))      return 'Kupasan jaket';
        if (str_contains($c, 'panjang kabel')) return 'Panjang potongan';
        return null;
    };

    // Kesalahan seluruh kelas
    $jenisSalah = array_fill_keys(array_keys($jenisInfo), 0);
    foreach ($hasil as $h) {
        foreach (($h->detail['catatan'] ?? []) as $c) {
            if ($j = $klasifikasi($c)) $jenisSalah[$j]++;
        }
    }
    $maks = max(1, max($jenisSalah));

    // Satu entri per siswa (diurutkan: paling banyak berhasil, lalu kesalahan terendah)
    $perSiswa = $hasil->groupBy('user_id')->map(function ($g) use ($klasifikasi, $jenisInfo) {
        $terbaru = $g->sortByDesc('created_at')->values();
        $salah = array_fill_keys(array_keys($jenisInfo), 0);
        foreach ($g as $h) {
            foreach (($h->detail['catatan'] ?? []) as $c) {
                if ($j = $klasifikasi($c)) $salah[$j]++;
            }
        }
        $top = null;
        if (max($salah) > 0) { $tmp = $salah; arsort($tmp); $top = array_key_first($tmp); }

        return [
            'nama'      => $g->first()->user->name,
            'coba'      => $g->count(),
            'ok'        => $g->where('berhasil', true)->count(),
            'terbaik'   => $g->min('jumlah_kesalahan'),
            'tercepat'  => $g->whereNotNull('waktu_detik')->min('waktu_detik'),
            'terbaru'   => $terbaru,
            'kronologis'=> $terbaru->reverse()->values(),
            'salah'     => $salah,
            'top'       => $top,
        ];
    })->sortBy([['ok', 'desc'], ['terbaik', 'asc']])->values();

    $nSiswa   = $perSiswa->count();
    $nSudah   = $perSiswa->filter(fn ($s) => $s['ok'] > 0)->count();
    $nBelum   = $nSiswa - $nSudah;
    $medali   = ['🥇', '🥈', '🥉'];
    $warnaAvatar = ['from-sky-400 to-blue-500', 'from-violet-400 to-purple-500', 'from-emerald-400 to-teal-500',
                    'from-amber-400 to-orange-500', 'from-pink-400 to-rose-500', 'from-indigo-400 to-blue-600'];
@endphp

<style>
    @keyframes crBar   { from { height: 0; } }
    @keyframes crBarW  { from { width: 0; } }
    @keyframes crMasuk { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @keyframes crOrb   { 0%,100% { transform: translate(0,0); } 50% { transform: translate(30px,22px); } }
    .cr-bar   { animation: crBar 0.8s cubic-bezier(.2,.8,.2,1) both; }
    .cr-barw  { animation: crBarW 1s cubic-bezier(.2,.8,.2,1) both; }
    .cr-masuk { animation: crMasuk .5s ease both; }
    .cr-orb   { animation: crOrb 14s ease-in-out infinite; }
    .cr-chip { border-radius: 9999px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-weight: 700; font-size: .95rem; padding: .55rem 1.1rem; transition: all .2s; cursor: pointer; }
    .cr-chip:hover { border-color: #6366f1; color: #4338ca; }
    .cr-chip[data-aktif="true"] { background: linear-gradient(135deg,#2563eb,#7c3aed); color: #fff; border-color: transparent; box-shadow: 0 8px 18px -8px rgba(79,70,229,.7); }
    .cr-chip:focus-visible, .cr-cari:focus-visible, .cr-ringkas:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    details.cr-siswa > summary { list-style: none; cursor: pointer; }
    details.cr-siswa > summary::-webkit-details-marker { display: none; }
    details.cr-siswa[open] { box-shadow: 0 0 0 2px #818cf8, 0 18px 36px -16px rgba(99,102,241,.45); }
    details.cr-siswa[open] > summary { border-radius: 24px 24px 0 0; background: #eef2ff; }
    .cr-panah-s { transition: transform .25s; }
    details.cr-siswa[open] > summary .cr-panah-s { transform: rotate(90deg); color: #4f46e5; }
    details.cr-siswa > summary:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    details.cr-riwayat > summary { list-style: none; cursor: pointer; }
    details.cr-riwayat > summary::-webkit-details-marker { display: none; }
    details.cr-riwayat[open] .cr-panah { transform: rotate(90deg); }
    .cr-panah { transition: transform .25s; }
    @media (prefers-reduced-motion: reduce) { .cr-bar, .cr-barw, .cr-masuk, .cr-orb { animation: none; } }
</style>

<div class="relative mx-auto max-w-6xl overflow-hidden rounded-[32px] border border-white bg-gradient-to-br from-sky-50 via-blue-50 to-indigo-100/80 p-3 sm:p-5 lg:p-6 shadow-[0_30px_80px_-30px_rgba(59,130,246,.35)]">

    <span class="pointer-events-none absolute -top-24 -left-24 w-80 h-80 rounded-full bg-sky-300/50 blur-3xl cr-orb"></span>
    <span class="pointer-events-none absolute top-1/3 -right-24 w-80 h-80 rounded-full bg-amber-200/50 blur-3xl cr-orb" style="animation-delay:-6s"></span>

    <div class="relative space-y-5">

        {{-- ===== Header ===== --}}
        <section class="relative isolate overflow-hidden rounded-[26px] bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-5 md:p-7 text-white shadow-xl shadow-indigo-500/30 cr-masuk">
            <span class="pointer-events-none absolute -top-20 -right-12 w-72 h-72 rounded-full bg-white/15 blur-3xl"></span>
            <span class="pointer-events-none absolute right-8 top-6 w-44 h-44 rounded-full border-[20px] border-white/10"></span>
            <span class="pointer-events-none absolute -bottom-24 left-1/4 w-80 h-64 rounded-full bg-fuchsia-400/25 blur-3xl"></span>

            <div class="relative flex items-start gap-4">
                <span class="w-14 h-14 shrink-0 rounded-2xl bg-white/20 ring-1 ring-white/30 backdrop-blur flex items-center justify-center text-3xl shadow-lg" aria-hidden="true">🔌</span>
                <div>
                    <h1 class="text-3xl md:text-4xl font-black tracking-tight leading-tight">Hasil crimping siswa</h1>
                    <p class="mt-2 max-w-2xl text-base md:text-lg font-medium text-blue-50 leading-relaxed">
                        Ringkasan percobaan, siswa terbaik, dan kesalahan yang paling sering muncul.
                    </p>
                </div>
            </div>
        </section>

        {{-- ===== Ringkasan ===== --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ([
                ['Percobaan',          $total,                                  '📝', 'from-sky-400 to-blue-500',      'text-blue-700',    'seluruh percobaan uji',         null],
                ['Siswa mengerjakan',  $nSiswa,                                 '👥', 'from-violet-400 to-indigo-500', 'text-indigo-700',  $nSudah . ' siswa sudah berhasil', null],
                ['Tingkat berhasil',   $persen . '%',                           '✅', 'from-emerald-400 to-teal-500',  'text-emerald-700', $berhasil . ' dari ' . $total . ' percobaan', $persen],
                ['Rata-rata waktu',    $rataWaktu ? gmdate('i:s', $rataWaktu) : '-', '⏱️', 'from-amber-400 to-orange-500',  'text-orange-700',  'menit : detik per percobaan',   null],
            ] as $k)
                <div class="relative overflow-hidden rounded-[22px] border border-white bg-white/90 p-5 shadow-lg shadow-blue-200/50 hover:-translate-y-1 hover:shadow-xl transition duration-300 cr-masuk">
                    <span class="pointer-events-none absolute -right-8 -top-8 w-32 h-32 rounded-full bg-gradient-to-br {{ $k[3] }} opacity-20 blur-2xl"></span>
                    <div class="relative flex items-center justify-between gap-3">
                        <span class="w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $k[3] }} flex items-center justify-center text-3xl shadow-lg ring-4 ring-white/70" aria-hidden="true">{{ $k[2] }}</span>
                        <p class="text-5xl font-black leading-none tracking-tight tabular-nums {{ $k[4] }}">{{ $k[1] }}</p>
                    </div>
                    <p class="relative mt-4 text-lg font-extrabold text-slate-800 leading-snug">{{ $k[0] }}</p>
                    <p class="relative mt-0.5 text-sm font-medium text-slate-500">{{ $k[5] }}</p>
                    @if ($k[6] !== null)
                        <span class="relative mt-3 block h-2.5 rounded-full bg-slate-100 overflow-hidden"><span class="cr-barw block h-full rounded-full bg-gradient-to-r {{ $k[3] }}" style="width: {{ $k[6] }}%"></span></span>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($total)

        {{-- ===== Kesalahan paling sering (seluruh siswa) ===== --}}
        <section class="rounded-[24px] border border-white bg-white/90 p-5 md:p-6 shadow-lg shadow-blue-200/50 cr-masuk">
            <h2 class="flex items-center gap-3 text-2xl font-black text-slate-900">
                <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-400 to-orange-500 flex items-center justify-center text-xl shadow-md" aria-hidden="true">⚠️</span>
                Kesalahan paling sering
            </h2>
            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                @foreach ($jenisSalah as $nama => $n)
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $jenisInfo[$nama][2] }} flex items-center justify-center text-xl shadow" aria-hidden="true">{{ $jenisInfo[$nama][0] }}</span>
                            <p class="text-4xl font-black tabular-nums text-slate-900">{{ $n }}<span class="ml-1 text-sm font-bold text-slate-400">kali</span></p>
                        </div>
                        <p class="mt-3 text-lg font-extrabold text-slate-900 leading-tight">{{ $nama }}</p>
                        <p class="mt-1 text-sm text-slate-500 leading-snug">{{ $jenisInfo[$nama][1] }}</p>
                        <span class="mt-3 block h-2.5 rounded-full bg-slate-200/80 overflow-hidden"><span class="cr-barw block h-full rounded-full bg-gradient-to-r {{ $jenisInfo[$nama][2] }}" style="width: {{ $n / $maks * 100 }}%"></span></span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ===== Per siswa ===== --}}
        <section class="cr-masuk">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="flex items-center gap-3 text-2xl font-black text-slate-900">
                        <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-violet-400 to-purple-500 flex items-center justify-center text-xl shadow-md" aria-hidden="true">📋</span>
                        Hasil per siswa
                    </h2>
                    <p class="mt-1 text-base text-slate-600">Diurutkan dari yang paling banyak berhasil, lalu kesalahan paling sedikit. Klik nama siswa untuk melihat statistik, tren, pembahasan, dan riwayat percobaannya.</p>
                </div>
                <p id="info-tampil" class="text-base font-semibold text-slate-500">Menampilkan {{ $nSiswa }} dari {{ $nSiswa }} siswa</p>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2.5" id="fl">
                <button type="button" class="cr-chip" data-f="semua" data-aktif="true" aria-pressed="true">Semua ({{ $nSiswa }})</button>
                <button type="button" class="cr-chip" data-f="ok" data-aktif="false" aria-pressed="false">Sudah berhasil ({{ $nSudah }})</button>
                <button type="button" class="cr-chip" data-f="er" data-aktif="false" aria-pressed="false">Belum berhasil ({{ $nBelum }})</button>
                <div class="relative flex-1 min-w-[220px]">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                    <input type="search" id="cari" placeholder="Cari nama siswa" autocomplete="off" aria-label="Cari nama siswa"
                           class="cr-cari w-full h-11 rounded-full border border-slate-300 bg-white pl-10 pr-3 text-base text-slate-900 placeholder:text-slate-400 shadow-sm focus:border-indigo-400">
                </div>
                <button type="button" id="toggle-semua" class="cr-chip">Buka semua</button>
            </div>

            <div class="mt-4 space-y-4">
                @foreach ($perSiswa as $i => $s)
                    @php
                        $warna   = $warnaAvatar[$i % count($warnaAvatar)];
                        $sudah   = $s['ok'] > 0;
                        $kron    = $s['kronologis']->take(-12);
                        $mulaiNo = max(0, $s['coba'] - 12);
                        $maksSis = max(1, (int) $kron->max('jumlah_kesalahan'));
                        $pertama = $s['kronologis']->first();
                        $terakhirCoba = $s['kronologis']->last();
                        $tren = $s['coba'] < 2 ? null : ($terakhirCoba->jumlah_kesalahan < $pertama->jumlah_kesalahan ? 'baik'
                              : ($terakhirCoba->jumlah_kesalahan > $pertama->jumlah_kesalahan ? 'buruk' : 'tetap'));
                        $totalSalahSiswa = array_sum($s['salah']);
                        $maksSalahSiswa  = max(1, max($s['salah']));
                    @endphp

                    <details data-s="{{ $sudah ? 'ok' : 'er' }}" data-n="{{ mb_strtolower($s['nama']) }}"
                             class="cr-siswa rounded-[24px] border border-white bg-white/90 shadow-lg shadow-blue-200/50 hover:shadow-xl transition duration-300">

                        {{-- Baris ringkas: hanya nama siswa (klik untuk membuka pembahasan) --}}
                        <summary class="cr-ringkas flex items-center gap-4 px-4 md:px-5 py-4 rounded-[24px] hover:bg-slate-50/80 transition">
                            <span class="relative shrink-0">
                                <span class="w-14 h-14 rounded-full bg-gradient-to-br {{ $warna }} text-white text-xl font-black flex items-center justify-center shadow-md ring-2 ring-white">{{ strtoupper(mb_substr($s['nama'], 0, 1)) }}</span>
                                @if ($sudah && $i < 3)
                                    <span class="absolute -top-2 -left-2 text-2xl leading-none drop-shadow" aria-label="peringkat {{ $i + 1 }}">{{ $medali[$i] }}</span>
                                @else
                                    <span class="absolute -top-1.5 -left-1.5 w-7 h-7 rounded-full bg-slate-800 text-white text-sm font-black flex items-center justify-center ring-2 ring-white" aria-label="peringkat {{ $i + 1 }}">{{ $i + 1 }}</span>
                                @endif
                            </span>

                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-xl font-extrabold text-slate-900 leading-tight">{{ $s['nama'] }}</span>
                                <span class="mt-0.5 block text-base text-slate-500">
                                    {{ $s['coba'] }} percobaan &middot; terakhir {{ $s['terbaru']->first()->created_at->translatedFormat('d M Y H:i') }}
                                </span>
                            </span>

                            <span class="hidden md:flex shrink-0 items-center gap-2">
                                <span class="rounded-full bg-amber-50 border border-amber-100 px-3 py-1 text-sm font-bold text-amber-700">Terendah {{ $s['terbaik'] }} salah</span>
                                @if ($s['tercepat'])
                                    <span class="rounded-full bg-indigo-50 border border-indigo-100 px-3 py-1 text-sm font-bold text-indigo-700">⏱ {{ gmdate('i:s', $s['tercepat']) }}</span>
                                @endif
                            </span>

                            <span class="shrink-0 rounded-full px-4 py-1.5 text-base font-extrabold ring-1 {{ $sudah ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-rose-100 text-rose-700 ring-rose-200' }}">
                                {{ $sudah ? '✓ Sudah berhasil' : 'Belum berhasil' }}
                            </span>

                            <svg class="cr-panah-s w-6 h-6 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </summary>

                        {{-- Isi: tampil setelah nama diklik --}}
                        <div class="border-t border-slate-100 p-5 md:p-6">

                            {{-- Statistik --}}
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @foreach ([
                                    ['Percobaan',          $s['coba'],                                                'text-slate-900'],
                                    ['Berhasil',           $s['ok'],                                                  $sudah ? 'text-emerald-600' : 'text-rose-600'],
                                    ['Kesalahan terendah', $s['terbaik'],                                             'text-amber-600'],
                                    ['Waktu tercepat',     $s['tercepat'] ? gmdate('i:s', $s['tercepat']) : '-',      'text-indigo-600'],
                                ] as $st)
                                    <div class="rounded-2xl bg-slate-50 border border-slate-100 px-4 py-3">
                                        <p class="text-3xl font-black leading-none tabular-nums {{ $st[2] }}">{{ $st[1] }}</p>
                                        <p class="mt-1.5 text-sm font-bold text-slate-500">{{ $st[0] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-5 grid grid-cols-1 lg:grid-cols-2 gap-4">

                                {{-- Tren kesalahan --}}
                                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-lg font-extrabold text-slate-900">Tren kesalahan</p>
                                        @if ($tren === 'baik')
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-extrabold text-emerald-700">↓ Membaik</span>
                                        @elseif ($tren === 'buruk')
                                            <span class="rounded-full bg-rose-100 px-3 py-1 text-sm font-extrabold text-rose-700">↑ Bertambah</span>
                                        @elseif ($tren === 'tetap')
                                            <span class="rounded-full bg-slate-200 px-3 py-1 text-sm font-extrabold text-slate-600">→ Tetap</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-slate-500">Jumlah kesalahan tiap percobaan &mdash; makin pendek makin baik.</p>
                                    <div class="mt-3 flex items-end gap-2 h-32">
                                        @foreach ($kron as $h)
                                            @php $tinggi = $h->jumlah_kesalahan ? max(10, (int) round($h->jumlah_kesalahan / $maksSis * 78)) : 8; @endphp
                                            <div class="flex-1 min-w-0 flex flex-col items-center justify-end h-full" title="Percobaan ke-{{ $mulaiNo + $loop->iteration }}: {{ $h->jumlah_kesalahan }} kesalahan, {{ $h->berhasil ? 'berhasil' : 'belum sesuai' }}">
                                                <span class="text-sm font-extrabold {{ $h->berhasil ? 'text-emerald-600' : 'text-slate-700' }}">{{ $h->berhasil ? '✓' : $h->jumlah_kesalahan }}</span>
                                                <span class="cr-bar mt-1 w-full max-w-[44px] rounded-t-lg bg-gradient-to-t {{ $h->berhasil ? 'from-emerald-400 to-teal-400' : 'from-orange-400 to-rose-400' }} shadow-sm" style="height: {{ $tinggi }}px"></span>
                                                <span class="mt-1 text-xs font-bold text-slate-500">#{{ $mulaiNo + $loop->iteration }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Pembahasan --}}
                                <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                                    <p class="text-lg font-extrabold text-slate-900">Pembahasan</p>

                                    @if ($totalSalahSiswa === 0)
                                        <div class="mt-3 rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-4 text-center">
                                            <p class="text-3xl" aria-hidden="true">🎉</p>
                                            <p class="mt-1 text-base font-bold text-emerald-800">Tidak ada kesalahan tercatat. Kerja bagus!</p>
                                        </div>
                                    @else
                                        <div class="mt-3 rounded-xl bg-amber-50 border border-amber-100 px-4 py-3">
                                            <p class="text-base text-slate-700 leading-relaxed">
                                                Paling sering salah di <strong class="font-extrabold text-slate-900">{{ $s['top'] }}</strong>
                                                ({{ $s['salah'][$s['top']] }} kali). <span class="font-semibold text-amber-800">{{ $jenisInfo[$s['top']][3] }}</span>
                                            </p>
                                            <p class="mt-1.5 text-sm font-bold {{ $terakhirCoba->berhasil ? 'text-emerald-700' : 'text-rose-600' }}">
                                                Percobaan terakhir: {{ $terakhirCoba->berhasil ? 'berhasil ✅' : 'belum sesuai' }}
                                            </p>
                                        </div>
                                        <div class="mt-3 space-y-2.5">
                                            @foreach ($s['salah'] as $nama => $n)
                                                @if ($n > 0)
                                                    <div class="flex items-center gap-3">
                                                        <span class="w-9 h-9 shrink-0 rounded-lg bg-gradient-to-br {{ $jenisInfo[$nama][2] }} flex items-center justify-center text-base shadow-sm" aria-hidden="true">{{ $jenisInfo[$nama][0] }}</span>
                                                        <div class="min-w-0 flex-1">
                                                            <div class="flex items-center justify-between gap-2">
                                                                <span class="text-base font-bold text-slate-800">{{ $nama }}</span>
                                                                <span class="text-base font-black tabular-nums text-slate-900">{{ $n }}&times;</span>
                                                            </div>
                                                            <span class="mt-1 block h-2 rounded-full bg-slate-200/80 overflow-hidden"><span class="cr-barw block h-full rounded-full bg-gradient-to-r {{ $jenisInfo[$nama][2] }}" style="width: {{ $n / $maksSalahSiswa * 100 }}%"></span></span>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Riwayat percobaan siswa ini --}}
                        <details class="cr-riwayat border-t border-slate-100">
                            <summary class="cr-ringkas flex items-center justify-between gap-3 px-5 md:px-6 py-4 rounded-b-[24px] hover:bg-slate-50 transition">
                                <span class="flex items-center gap-2.5 text-lg font-extrabold text-indigo-700">
                                    <svg class="cr-panah w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                    Riwayat percobaan ({{ $s['coba'] }})
                                </span>
                                <span class="text-sm font-semibold text-slate-500">klik untuk membuka</span>
                            </summary>

                            <div class="px-5 md:px-6 pb-5 space-y-3">
                                @foreach ($s['terbaru'] as $h)
                                    <div class="rounded-2xl border {{ $h->berhasil ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-100 bg-white' }} p-4 shadow-sm">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-lg font-extrabold text-slate-900">Percobaan ke-{{ $h->percobaan_ke }}</span>
                                            <span class="rounded-full bg-indigo-100 px-3 py-0.5 text-sm font-bold text-indigo-700">Kabel {{ $h->jenis }}</span>
                                            <span class="ml-auto rounded-full px-3.5 py-1 text-sm font-extrabold ring-1 {{ $h->berhasil ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-rose-100 text-rose-700 ring-rose-200' }}">{{ $h->berhasil ? 'Berhasil' : 'Belum sesuai' }}</span>
                                        </div>
                                        <p class="mt-1.5 text-base text-slate-600">
                                            ⏱ <span class="font-bold text-slate-800">{{ $h->waktu_detik ? gmdate('i:s', $h->waktu_detik) : '-' }}</span>
                                            <span class="text-slate-300">&nbsp;|&nbsp;</span>
                                            <span class="font-bold {{ $h->jumlah_kesalahan ? 'text-rose-600' : 'text-emerald-600' }}">{{ $h->jumlah_kesalahan }}</span> kesalahan
                                            <span class="text-slate-300">&nbsp;|&nbsp;</span>
                                            {{ $h->created_at->translatedFormat('d M Y H:i') }}
                                        </p>

                                        @if ($h->berhasil)
                                            <p class="mt-2 text-base font-bold text-emerald-700">Semua ujung sesuai standar. 🎉</p>
                                        @elseif (! empty($h->detail['catatan']))
                                            <ul class="mt-2.5 space-y-1.5">
                                                @foreach ($h->detail['catatan'] as $c)
                                                    <li class="flex gap-2 text-base text-slate-700 leading-snug">
                                                        <span aria-hidden="true">⚠️</span><span>{{ $c }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    </details>
                @endforeach

                <div id="kosong" style="display:none" class="rounded-2xl border border-dashed border-slate-300 bg-white/70 px-4 py-10 text-center">
                    <p class="text-4xl" aria-hidden="true">🔍</p>
                    <p class="mt-2 text-lg font-bold text-slate-700">Tidak ada siswa yang cocok.</p>
                    <p class="text-sm text-slate-500">Coba ubah filter atau kata pencarian.</p>
                </div>
            </div>
        </section>

        @else

        <section class="rounded-[24px] border border-white bg-white/90 p-10 text-center shadow-lg shadow-blue-200/50 cr-masuk">
            <p class="text-5xl" aria-hidden="true">🔌</p>
            <p class="mt-3 text-xl font-extrabold text-slate-800">Belum ada siswa yang mengerjakan simulasi crimping.</p>
            <p class="mt-1 text-base text-slate-500">Hasil uji siswa akan muncul di sini setelah mereka menyelesaikan percobaan.</p>
        </section>

        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const kartu = Array.from(document.querySelectorAll('[data-s]'));
  const tombol = Array.from(document.querySelectorAll('#fl [data-f]'));
  const cari = document.getElementById('cari');
  const info = document.getElementById('info-tampil');
  const kosong = document.getElementById('kosong');
  const tSemua = document.getElementById('toggle-semua');
  let filter = 'semua';

  const terlihat = () => kartu.filter(k => k.style.display !== 'none');
  function sinkron() {
    const t = terlihat();
    if (tSemua) tSemua.textContent = (t.length && t.every(k => k.open)) ? 'Tutup semua' : 'Buka semua';
  }

  function terapkan() {
    const q = (cari ? cari.value : '').trim().toLowerCase();
    let tampil = 0;

    kartu.forEach(k => {
      const cocok = (filter === 'semua' || k.dataset.s === filter) && k.dataset.n.includes(q);
      k.style.display = cocok ? '' : 'none';
      if (cocok) tampil++;
    });

    if (kosong) kosong.style.display = tampil ? 'none' : '';
    if (info) info.textContent = 'Menampilkan ' + tampil + ' dari ' + kartu.length + ' siswa';
    sinkron();
  }

  tombol.forEach(b => b.addEventListener('click', () => {
    filter = b.dataset.f;
    tombol.forEach(x => {
      const aktif = x === b;
      x.dataset.aktif = aktif ? 'true' : 'false';
      x.setAttribute('aria-pressed', aktif ? 'true' : 'false');
    });
    terapkan();
  }));

  if (cari) cari.addEventListener('input', terapkan);

  if (tSemua) tSemua.addEventListener('click', () => {
    const t = terlihat();
    const buka = !(t.length && t.every(k => k.open));
    t.forEach(k => { k.open = buka; });
    sinkron();
  });
  kartu.forEach(k => k.addEventListener('toggle', sinkron));
})();
</script>
@endpush
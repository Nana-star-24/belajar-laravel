{{-- =========================================================
     PROGRES SIMULASI TOPOLOGI (guru, hanya melihat)
     Data dari TopologiController@guruIndex:
       $siswa, $progres (keyBy user_id), $kesalahan, $penyebab
     Simulasi ini untuk latihan: tidak ada tugas dan tidak ada nilai.
     Tampilan disamakan dengan Progres Simulasi Perakitan PC.
========================================================== --}}
@extends('layouts.app')
@section('title', 'Progres Simulasi Topologi - Konekta')
@section('page-title', 'Progres Simulasi Topologi')

@section('content')
@include('guru.simulasi._tabs')
@php
    $total = $siswa->count();

    // Status tiap siswa: 'belum' | 'proses' | 'tuntas'
    $info = $siswa->mapWithKeys(function ($s) use ($progres) {
        $p = $progres->get($s->id);
        $tahap = $p ? $p->jumlahTahap() : 0;
        $aktif = $p && ($tahap > 0 || $p->total_ping > 0 || $p->pc_maks > 0);

        return [$s->id => [
            'p' => $p,
            'tahap' => $tahap,
            'status' => $tahap === 3 ? 'tuntas' : ($aktif ? 'proses' : 'belum'),
        ]];
    });

    $tuntas  = $info->where('status', 'tuntas')->count();
    $nProses = $info->where('status', 'proses')->count();
    $nBelum  = $info->where('status', 'belum')->count();
    $mencoba = $info->whereIn('status', ['proses', 'tuntas'])->count();

    $totalPing  = (int) $progres->sum('total_ping');
    $pingOk     = (int) $progres->sum('ping_berhasil');
    $pingGagal  = (int) $progres->sum('ping_gagal');
    $pctMencoba = $total ? (int) round($mencoba / $total * 100) : 0;
    $pctTuntas  = $total ? (int) round($tuntas / $total * 100) : 0;

    // Tiga tahap pencapaian: [nama, penjelasan, ikon, gradasi, jumlah siswa]
    $tahapInfo = [
        ['Membuat topologi',  'Menghubungkan PC, switch, dan router dengan kabel.', '🔌', 'from-sky-400 to-blue-500',
            $progres->filter(fn ($p) => $p->tahap()['topologi'])->count()],
        ['Ping satu jaringan', 'Ping berhasil antar PC di jaringan yang sama.',      '📡', 'from-violet-400 to-indigo-500',
            $progres->filter(fn ($p) => $p->tahap()['satu_jaringan'])->count()],
        ['Ping lewat router',  'Ping berhasil antar jaringan melalui router.',        '🌐', 'from-emerald-400 to-teal-500',
            $progres->filter(fn ($p) => $p->tahap()['lewat_router'])->count()],
    ];

    // Label langkah di kartu siswa: [kunci tahap => label]
    $labelTahap = [
        'topologi'      => 'Topologi',
        'satu_jaringan' => 'Satu jaringan',
        'lewat_router'  => 'Lewat router',
    ];

    $maksKesalahan = max(1, (int) (collect($kesalahan)->max() ?? 1));
    $warnaAvatar = ['from-sky-400 to-blue-500', 'from-violet-400 to-purple-500', 'from-emerald-400 to-teal-500',
                    'from-amber-400 to-orange-500', 'from-pink-400 to-rose-500', 'from-indigo-400 to-blue-600'];

    // Tampilan kartu "Kesalahan paling sering": [judul singkat, penjelasan, ikon, gradasi]
    // Kode sama dengan TopologiController::PENYEBAB
    $infoSalah = [
        'ip_kosong'               => ['IP PC',              'IP address PC sumber belum diisi atau formatnya tidak valid.',            '🔢', 'from-sky-400 to-blue-500'],
        'mask_salah'              => ['Subnet mask',        'Subnet mask PC sumber belum diisi atau formatnya salah.',                 '🎭', 'from-violet-400 to-indigo-500'],
        'tujuan_tidak_valid'      => ['IP tujuan',          'Alamat tujuan ping bukan IP yang valid.',                                 '🎯', 'from-pink-400 to-rose-500'],
        'tidak_ada_kabel'         => ['PC belum dikabel',   'PC sumber belum terhubung ke kabel mana pun.',                            '🔌', 'from-amber-400 to-orange-500'],
        'tujuan_tidak_ditemukan'  => ['Tujuan tak terjangkau', 'Tidak ada perangkat dengan IP tujuan yang terhubung. Periksa kabel atau IP.', '📍', 'from-slate-400 to-slate-600'],
        'mask_beda'               => ['Mask tidak cocok',   'Subnet mask pengirim dan tujuan berbeda, sehingga balasan tidak dikirim.', '🧩', 'from-indigo-400 to-blue-600'],
        'gateway_kosong'          => ['Gateway kosong',     'Tujuan di jaringan lain, tetapi default gateway belum diisi.',            '🚪', 'from-orange-400 to-amber-500'],
        'gateway_beda_subnet'     => ['Gateway salah subnet', 'Default gateway harus satu subnet dengan PC.',                         '📐', 'from-cyan-400 to-sky-500'],
        'gateway_tidak_merespons' => ['Gateway tak ditemukan', 'Tidak ada router dengan IP gateway itu yang terhubung ke PC.',         '📡', 'from-teal-400 to-emerald-500'],
        'tanpa_rute'              => ['Router tanpa rute',  'Router tidak punya rute ke jaringan tujuan. Atur IP port router.',        '🧭', 'from-rose-400 to-pink-500'],
        'port_belum_dikabel'      => ['Port router',        'Port router ke jaringan tujuan sudah ber-IP, tetapi belum dikabel.',      '🔗', 'from-fuchsia-400 to-pink-500'],
        'balasan_hilang'          => ['Balasan hilang',     'PC tujuan belum punya default gateway yang benar untuk membalas.',        '↩️', 'from-blue-400 to-indigo-500'],
    ];
@endphp

<style>
    @keyframes tpBar   { from { width: 0; } }
    @keyframes tpMasuk { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    .tp-bar   { animation: tpBar 1s cubic-bezier(.2,.8,.2,1) both; }
    .tp-masuk { animation: tpMasuk .5s ease both; }
    .tp-chip { border-radius: 9999px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-weight: 700; font-size: .95rem; padding: .55rem 1.1rem; transition: all .2s; cursor: pointer; }
    .tp-chip:hover { border-color: #6366f1; color: #4338ca; }
    .tp-chip[data-aktif="true"] { background: linear-gradient(135deg,#2563eb,#7c3aed); color: #fff; border-color: transparent; box-shadow: 0 8px 18px -8px rgba(79,70,229,.7); }
    .tp-chip:focus-visible, .tp-cari:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    /* kesalahan paling sering: di HP berjajar ke samping (geser), di layar lebar 2 kolom */
    .tp-geser { scrollbar-width: none; -webkit-overflow-scrolling: touch; overscroll-behavior-x: contain; }
    .tp-geser::-webkit-scrollbar { display: none; }

    /* kartu siswa: tertutup dulu, klik untuk membuka progres + pembahasan */
    .tp-toggle { cursor: pointer; }
    .tp-toggle:focus-visible { outline: 3px solid #a5b4fc; outline-offset: -3px; }
    .tp-chev { transition: transform .25s ease; }
    .tp-kartu[data-buka="true"] .tp-chev { transform: rotate(180deg); }
    .tp-kartu[data-buka="true"] { border-color: #c7d2fe; box-shadow: 0 14px 30px -18px rgba(79,70,229,.45); }
    .tp-detail { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .3s ease; }
    .tp-detail > div { overflow: hidden; min-height: 0; visibility: hidden; transition: visibility 0s linear .3s; }
    .tp-kartu[data-buka="true"] .tp-detail { grid-template-rows: 1fr; }
    .tp-kartu[data-buka="true"] .tp-detail > div { visibility: visible; transition-delay: 0s; }
    @media (prefers-reduced-motion: reduce) {
        .tp-bar, .tp-masuk { animation: none; }
        .tp-chev, .tp-detail, .tp-detail > div { transition: none; }
    }
</style>

<div class="relative mx-auto max-w-6xl overflow-hidden rounded-[32px] border border-white bg-gradient-to-br from-sky-50 via-blue-50 to-indigo-100/80 p-3 sm:p-5 lg:p-6 shadow-[0_30px_80px_-30px_rgba(59,130,246,.35)]">
    <div class="relative space-y-5">

        {{-- ===== Header ===== --}}
        <section class="relative isolate overflow-hidden rounded-[26px] bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-5 md:p-7 text-white shadow-xl shadow-indigo-500/30 tp-masuk">
            <span class="pointer-events-none absolute -top-20 -right-12 w-72 h-72 rounded-full bg-white/15 blur-3xl"></span>
            <span class="pointer-events-none absolute right-8 top-6 w-44 h-44 rounded-full border-[20px] border-white/10"></span>
            <div class="relative flex items-start gap-4">
                <span class="w-14 h-14 shrink-0 rounded-2xl bg-white/20 ring-1 ring-white/30 backdrop-blur flex items-center justify-center text-3xl shadow-lg" aria-hidden="true">🌐</span>
                <div>
                    <h1 class="text-3xl md:text-4xl font-black tracking-tight leading-tight">Progres simulasi topologi</h1>
                    <p class="mt-2 max-w-2xl text-base md:text-lg font-medium text-blue-50 leading-relaxed">
                        Simulasi ini untuk latihan: tersedia untuk semua siswa tanpa tugas dan tidak ada nilai. Halaman ini hanya menampilkan siapa yang sudah mencoba, sampai tahap mana, dan kesalahan apa yang paling sering terjadi.
                    </p>
                </div>
            </div>
        </section>

        @if ($total === 0)

            <section class="rounded-[24px] border border-white bg-white/90 p-10 text-center shadow-lg shadow-blue-200/50 tp-masuk">
                <p class="text-5xl" aria-hidden="true">🧑‍🏫</p>
                <p class="mt-3 text-xl font-extrabold text-slate-800">Belum ada siswa di kelas yang kamu ajar.</p>
                <p class="mt-1 text-base text-slate-500">Bagikan kode kelas ke siswa supaya progres simulasi mereka muncul di sini.</p>
            </section>

        @else

        {{-- ===== Ringkasan ===== --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ([
                ['Siswa',                 $total,      '👥', 'from-sky-400 to-blue-500',     'text-blue-700',    'di kelas yang kamu ajar',                 null],
                ['Sudah mencoba',         $mencoba,    '🧪', 'from-violet-400 to-indigo-500', 'text-indigo-700',  $pctMencoba . '% dari seluruh siswa',      $pctMencoba],
                ['Menyelesaikan 3 tahap', $tuntas,     '🏅', 'from-emerald-400 to-teal-500',  'text-emerald-700', $pctTuntas . '% dari seluruh siswa',       $pctTuntas],
                ['Total ping dikirim',    $totalPing,  '📶', 'from-amber-400 to-orange-500',  'text-orange-700',  $pingOk . ' berhasil · ' . $pingGagal . ' gagal', null],
            ] as $k)
                <div class="relative overflow-hidden rounded-[22px] border border-white bg-white/90 p-5 shadow-lg shadow-blue-200/50 hover:-translate-y-1 hover:shadow-xl transition duration-300 tp-masuk">
                    <span class="pointer-events-none absolute -right-8 -top-8 w-32 h-32 rounded-full bg-gradient-to-br {{ $k[3] }} opacity-20 blur-2xl"></span>
                    <div class="relative flex items-center justify-between gap-3">
                        <span class="w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $k[3] }} flex items-center justify-center text-3xl shadow-lg ring-4 ring-white/70" aria-hidden="true">{{ $k[2] }}</span>
                        <p class="text-5xl font-black leading-none tracking-tight tabular-nums {{ $k[4] }}">{{ $k[1] }}</p>
                    </div>
                    <p class="relative mt-4 text-lg font-extrabold text-slate-800 leading-snug">{{ $k[0] }}</p>
                    <p class="relative mt-0.5 text-sm font-medium text-slate-500">{{ $k[5] }}</p>
                    @if ($k[6] !== null)
                        <span class="relative mt-3 block h-2.5 rounded-full bg-slate-100 overflow-hidden"><span class="tp-bar block h-full rounded-full bg-gradient-to-r {{ $k[3] }}" style="width: {{ $k[6] }}%"></span></span>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- ===== Tahap pencapaian + kesalahan ===== --}}
        <div class="space-y-5">

            <section class="rounded-[24px] border border-white bg-white/90 p-5 md:p-6 shadow-lg shadow-blue-200/50 tp-masuk">
                <h2 class="flex items-center gap-3 text-2xl font-black text-slate-900">
                    <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-400 to-indigo-500 flex items-center justify-center text-xl shadow-md" aria-hidden="true">🎯</span>
                    Tahap pencapaian
                </h2>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($tahapInfo as $i => $th)
                        @php $pct = (int) round($th[4] / $total * 100); @endphp
                        <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 shrink-0 rounded-xl bg-gradient-to-br {{ $th[3] }} flex items-center justify-center text-lg shadow" aria-hidden="true">{{ $th[2] }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-lg font-extrabold text-slate-900 leading-tight">{{ $i + 1 }}. {{ $th[0] }}</p>
                                    <p class="text-sm text-slate-500 leading-snug">{{ $th[1] }}</p>
                                </div>
                                <p class="shrink-0 text-right">
                                    <span class="block text-2xl font-black tabular-nums text-slate-900">{{ $th[4] }}<span class="text-base font-bold text-slate-400">/{{ $total }}</span></span>
                                    <span class="block text-sm font-bold text-slate-500">{{ $pct }}%</span>
                                </p>
                            </div>
                            <span class="mt-3 block h-3 rounded-full bg-slate-200/80 overflow-hidden"><span class="tp-bar block h-full rounded-full bg-gradient-to-r {{ $th[3] }}" style="width: {{ $pct }}%"></span></span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-[24px] border border-white bg-white/90 p-5 md:p-6 shadow-lg shadow-blue-200/50 tp-masuk">
                <h2 class="flex items-center gap-3 text-2xl font-black text-slate-900">
                    <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-400 to-orange-500 flex items-center justify-center text-xl shadow-md" aria-hidden="true">⚠️</span>
                    Kesalahan paling sering
                </h2>
                {{-- semua jenis ping gagal yang pernah terjadi, sudah diurutkan dari yang paling sering --}}
                @php $daftarKesalahan = $kesalahan; @endphp

                @if (count($daftarKesalahan))
                    <div class="tp-geser mt-4 -mx-5 px-5 flex gap-3 overflow-x-auto snap-x snap-mandatory pb-2
                                sm:mx-0 sm:px-0 sm:pb-0 sm:grid sm:grid-cols-2 xl:grid-cols-4 sm:gap-4 sm:overflow-visible">
                        @foreach ($daftarKesalahan as $kode => $n)
                            @php $ik = $infoSalah[$kode] ?? [$penyebab[$kode] ?? $kode, '', '⚠️', 'from-rose-400 to-orange-500']; @endphp
                            <div class="snap-start shrink-0 w-[78%] max-w-[18rem] sm:w-auto sm:max-w-none sm:shrink min-w-0
                                        rounded-2xl border border-slate-100 bg-slate-50/70 p-4 flex flex-col">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $ik[3] }} flex items-center justify-center text-xl shadow" aria-hidden="true">{{ $ik[2] }}</span>
                                    <p class="text-4xl font-black tabular-nums text-slate-900">{{ $n }}<span class="ml-1 text-sm font-bold text-slate-400">kali</span></p>
                                </div>
                                <p class="mt-3 text-lg font-extrabold text-slate-900 leading-tight">{{ $ik[0] }}</p>
                                @if ($ik[1] !== '')
                                    <p class="mt-1 text-sm text-slate-500 leading-snug">{{ $ik[1] }}</p>
                                @endif
                                <span class="mt-auto pt-3 block"><span class="block h-2.5 rounded-full bg-slate-200/80 overflow-hidden"><span class="tp-bar block h-full rounded-full bg-gradient-to-r {{ $ik[3] }}" style="width: {{ $n / $maksKesalahan * 100 }}%"></span></span></span>
                            </div>
                        @endforeach
                    </div>

                    @if (count($daftarKesalahan) > 1)
                        <p class="sm:hidden mt-1.5 text-center text-xs font-semibold text-slate-400">Geser ke samping untuk melihat kesalahan lainnya &rarr;</p>
                    @endif
                @else
                    <div class="mt-4 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/60 px-4 py-10 text-center">
                        <p class="text-4xl" aria-hidden="true">🎉</p>
                        <p class="mt-2 text-lg font-extrabold text-emerald-800">Belum ada ping yang gagal.</p>
                        <p class="text-sm text-emerald-700/80">Kesalahan yang sering muncul akan tampil di sini.</p>
                    </div>
                @endif
            </section>
        </div>

        {{-- ===== Daftar siswa ===== --}}
        <section class="rounded-[24px] border border-white bg-white/90 p-5 md:p-6 shadow-lg shadow-blue-200/50 tp-masuk">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="flex items-center gap-3 text-2xl font-black text-slate-900">
                    <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-violet-400 to-purple-500 flex items-center justify-center text-xl shadow-md" aria-hidden="true">📋</span>
                    Daftar siswa
                </h2>
                <p id="info-tampil" class="text-base font-semibold text-slate-500">Menampilkan {{ $total }} dari {{ $total }} siswa</p>
            </div>
            <p class="mt-1.5 text-sm text-slate-500">Klik kartu siswa untuk melihat progres dan pembahasannya.</p>

            <div class="mt-4 flex flex-wrap items-center gap-2.5" id="fl">
                <button type="button" class="tp-chip" data-f="semua" data-aktif="true" aria-pressed="true">Semua ({{ $total }})</button>
                <button type="button" class="tp-chip" data-f="tuntas" data-aktif="false" aria-pressed="false">Tuntas ({{ $tuntas }})</button>
                <button type="button" class="tp-chip" data-f="proses" data-aktif="false" aria-pressed="false">Sedang belajar ({{ $nProses }})</button>
                <button type="button" class="tp-chip" data-f="belum" data-aktif="false" aria-pressed="false">Belum mulai ({{ $nBelum }})</button>
                <div class="relative flex-1 min-w-[220px]">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                    <input type="search" id="cari" placeholder="Cari nama siswa" autocomplete="off" aria-label="Cari nama siswa"
                           class="tp-cari w-full h-11 rounded-full border border-slate-300 bg-white pl-10 pr-3 text-base text-slate-900 placeholder:text-slate-400 shadow-sm focus:border-indigo-400">
                </div>
            </div>

            <div class="mt-4 space-y-3">
                @foreach ($siswa as $s)
                    @php
                        $d = $info[$s->id];
                        $p = $d['p'];
                        $t = $p ? $p->tahap() : ['topologi' => false, 'satu_jaringan' => false, 'lewat_router' => false];
                        $badge = $d['status'] === 'tuntas' ? 'bg-emerald-100 text-emerald-800 ring-emerald-200'
                               : ($d['status'] === 'proses' ? 'bg-amber-100 text-amber-800 ring-amber-200' : 'bg-slate-100 text-slate-600 ring-slate-200');
                        $warna = $warnaAvatar[$loop->index % count($warnaAvatar)];

                        // Topologi terbesar yang pernah dibuat siswa (hanya bagian yang > 0)
                        $rakitan = [];
                        if ($p) {
                            if ($p->pc_maks > 0)     { $rakitan[] = $p->pc_maks . ' PC'; }
                            if ($p->switch_maks > 0) { $rakitan[] = $p->switch_maks . ' switch'; }
                            if ($p->router_maks > 0) { $rakitan[] = $p->router_maks . ' router'; }
                            if ($p->koneksi_maks > 0){ $rakitan[] = $p->koneksi_maks . ' kabel'; }
                        }
                    @endphp
                    <div data-s="{{ $d['status'] }}" data-n="{{ mb_strtolower($s->name) }}" data-buka="false"
                         class="tp-kartu rounded-2xl border border-slate-100 bg-white shadow-sm hover:shadow-lg transition duration-300">

                        {{-- bagian yang selalu terlihat: klik untuk buka/tutup --}}
                        <button type="button" class="tp-toggle w-full flex items-center gap-3 md:gap-4 p-4 md:p-5 text-left rounded-2xl"
                                aria-expanded="false" aria-controls="tp-detail-{{ $s->id }}">
                            <span class="w-12 h-12 md:w-14 md:h-14 shrink-0 rounded-full bg-gradient-to-br {{ $warna }} text-white text-lg md:text-xl font-black flex items-center justify-center shadow-md ring-2 ring-white">{{ strtoupper(mb_substr($s->name, 0, 1)) }}</span>

                            <span class="min-w-0 flex-1 flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                <span class="text-lg md:text-xl font-extrabold text-slate-900 leading-tight">{{ $s->name }}</span>
                                @if ($s->kelas)
                                    <span class="rounded-full bg-slate-100 px-3 py-0.5 text-sm font-bold text-slate-600">{{ $s->kelas->nama_kelas }}</span>
                                @endif
                            </span>

                            <span class="shrink-0 rounded-full px-3 md:px-4 py-1 md:py-1.5 text-sm md:text-base font-extrabold ring-1 {{ $badge }}">
                                {{ $d['status'] === 'tuntas' ? 'Tuntas' : ($d['status'] === 'proses' ? $d['tahap'] . '/3 tahap' : ($p ? 'Baru membuka' : 'Belum mulai')) }}
                            </span>

                            <svg class="tp-chev w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        {{-- bagian yang terbuka saat diklik: progres + pembahasan --}}
                        <div id="tp-detail-{{ $s->id }}" class="tp-detail">
                            <div>
                                <div class="mx-4 md:mx-5 border-t border-slate-100 pt-4 pb-4 md:pb-5 md:pl-[4.5rem]">
                                {{-- langkah-langkah pencapaian --}}
                                <div class="flex items-start">
                                    @foreach (array_keys($labelTahap) as $i => $kunci)
                                        @php $ok = $t[$kunci]; @endphp
                                        <div class="flex flex-col items-center text-center" style="min-width: 5rem">
                                            <span class="w-9 h-9 rounded-full flex items-center justify-center text-base font-black {{ $ok ? 'bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-md shadow-emerald-300/50' : 'bg-slate-100 text-slate-400 ring-2 ring-slate-200' }}">{{ $ok ? '✓' : $i + 1 }}</span>
                                            <span class="mt-1.5 text-sm font-bold leading-tight {{ $ok ? 'text-emerald-700' : 'text-slate-500' }}">{{ $labelTahap[$kunci] }}</span>
                                        </div>
                                        @if ($i < 2)
                                            <span class="mt-4 h-1.5 flex-1 rounded-full {{ $ok ? 'bg-emerald-400' : 'bg-slate-200' }}" style="max-width: 7rem"></span>
                                        @endif
                                    @endforeach
                                </div>

                                <p class="mt-4 text-base text-slate-600 leading-relaxed">
                                    @if ($p && $p->total_ping > 0)
                                        <span class="font-extrabold text-slate-800">{{ $p->total_ping }}</span> kali ping:
                                        <span class="font-extrabold text-emerald-600">{{ $p->ping_berhasil }}</span> berhasil,
                                        <span class="font-extrabold {{ $p->ping_gagal > 0 ? 'text-rose-600' : 'text-slate-500' }}">{{ $p->ping_gagal }}</span> gagal
                                        <span class="text-slate-300">&nbsp;|&nbsp;</span>
                                    @endif
                                    @if ($p && $p->terakhir_aktif)
                                        Terakhir aktif <span class="font-bold text-slate-800">{{ $p->terakhir_aktif->translatedFormat('d M Y H:i') }}</span>
                                    @else
                                        Belum pernah membuka
                                    @endif
                                </p>

                                @if (count($rakitan))
                                    <p class="mt-2 text-sm text-slate-500 leading-snug">
                                        Topologi terbesar yang dibuat:
                                        <span class="font-semibold text-slate-700">{{ implode(' · ', $rakitan) }}</span>
                                    </p>
                                @endif

                                @if ($p && ! empty($p->kesalahan))
                                    @php $sering = collect($p->kesalahan)->sortDesc()->take(2); @endphp
                                    <p class="mt-2 text-sm text-slate-500 leading-snug">
                                        Sering salah:
                                        @foreach ($sering as $kode => $n)
                                            <span class="font-semibold text-rose-600">{{ $penyebab[$kode] ?? $kode }} ({{ $n }}×)</span>@if (! $loop->last); @endif
                                        @endforeach
                                    </p>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div id="kosong" style="display:none" class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-10 text-center">
                    <p class="text-4xl" aria-hidden="true">🔍</p>
                    <p class="mt-2 text-lg font-bold text-slate-700">Tidak ada siswa yang cocok.</p>
                    <p class="text-sm text-slate-500">Coba ubah filter atau kata pencarian.</p>
                </div>
            </div>
        </section>

        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const baris = Array.from(document.querySelectorAll('[data-s]'));
  const tombol = Array.from(document.querySelectorAll('#fl [data-f]'));
  const cari = document.getElementById('cari');
  const info = document.getElementById('info-tampil');
  const kosong = document.getElementById('kosong');
  let filter = 'semua';

  function terapkan() {
    const q = (cari ? cari.value : '').trim().toLowerCase();
    let tampil = 0;

    baris.forEach(r => {
      const cocok = (filter === 'semua' || r.dataset.s === filter) && r.dataset.n.includes(q);
      r.style.display = cocok ? '' : 'none';
      if (cocok) tampil++;
    });

    if (kosong) kosong.style.display = tampil ? 'none' : '';
    if (info) info.textContent = 'Menampilkan ' + tampil + ' dari ' + baris.length + ' siswa';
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

  // klik kartu siswa: buka / tutup progres dan pembahasan
  document.addEventListener('click', e => {
    const tombolKartu = e.target.closest('.tp-toggle');
    if (!tombolKartu) return;
    const kartu = tombolKartu.closest('.tp-kartu');
    const buka = kartu.dataset.buka !== 'true';
    kartu.dataset.buka = buka ? 'true' : 'false';
    tombolKartu.setAttribute('aria-expanded', buka ? 'true' : 'false');
  });
})();
</script>
@endpush
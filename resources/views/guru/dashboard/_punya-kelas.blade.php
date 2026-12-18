{{-- =========================================================
     DASHBOARD GURU — SUDAH PUNYA KELAS  (tampilan pastel)
     File ini yang diedit kalau mau mengubah dashboard guru
     yang sudah punya kelas: kartu selamat datang, ruang kerja (di atas),
     kalender akademik, kutipan, dan kartu penutup.
     Untuk guru yang BELUM punya kelas lihat:
     guru/dashboard/_belum-punya-kelas.blade.php
     Sidebar & header ada di layouts/app.blade.php (tidak diubah).

     Disesuaikan dengan fitur web ini:
       - "Tugas" diganti ASESMEN (kuis formatif & sumatif) → route guru.kuis.*
       - Tile "Praktik" tidak ditampilkan di Ruang Kerja
     Tambah kelas baru: lewat tile "Kelas" di Ruang Kerja (halaman Kelola Kelas).

     Ilustrasi guru di kartu sapaan: taruh gambarmu di
     public/images/dashboard/guru-hero.png (PNG transparan, rasio ±3:2).
     Kalau file itu belum ada, ilustrasi bawaan (SVG) yang dipakai.
========================================================== --}}

@php
    // ---------- Sapaan (WIB) ----------
    $wib        = now()->timezone('Asia/Jakarta');
    $jamWib     = $wib->hour;
    $sapaan     = $jamWib < 4  ? 'Selamat malam'
                : ($jamWib < 11 ? 'Selamat pagi'
                : ($jamWib < 15 ? 'Selamat siang'
                : ($jamWib < 18 ? 'Selamat sore' : 'Selamat malam')));
    $ikonWaktu  = $jamWib < 4 || $jamWib >= 18 ? '🌙' : ($jamWib < 15 ? '☀️' : '🌤️');
    $namaDepan  = \Illuminate\Support\Str::of(auth()->user()->name ?? 'Guru')->trim()->before(' ')->ucfirst();

    $namaHari   = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $namaBulan  = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $tanggalIni = $namaHari[$wib->dayOfWeek] . ', ' . $wib->day . ' ' . $namaBulan[$wib->month - 1] . ' ' . $wib->year;

    // ---------- Angka ringkas ----------
    $nMateri = (int) ($jumlahMateri ?? 0);
    $nSiswa  = (int) ($jumlahSiswa ?? 0);
    $nKelas  = is_numeric($totalKelas ?? null) ? (int) $totalKelas : null;
    $rataNilai = is_numeric($rataRataNilai ?? null) ? $rataRataNilai : null;

    // Asesmen = tabel kuis (jenis formatif / sumatif).
    // Dipakai dari controller kalau dikirim ($asesmenAktif), kalau tidak dihitung di sini.
    $guruId = auth()->id();
    try {
        $nAsesmenAktif = isset($asesmenAktif)
            ? (int) $asesmenAktif
            : \App\Models\Kuis::where('guru_id', $guruId)
                ->where(fn ($q) => $q->whereNull('waktu_selesai')->orWhere('waktu_selesai', '>=', now()))
                ->count();
    } catch (\Throwable $e) {
        $nAsesmenAktif   = 0;
    }


    // ---------- Aktivitas asesmen siswa (sedang dikerjakan & baru selesai) ----------
    $hasilLive = collect(); $hasilSelesai = collect(); $progresAsesmen = collect();
    $nLive = 0; $nSelesaiHariIni = 0;
    try {
        $kuisGuruIds = \App\Models\Kuis::where('guru_id', $guruId)->pluck('id');

        $queryLive = \App\Models\HasilKuis::whereIn('kuis_id', $kuisGuruIds)->where('status', 'berlangsung');
        $nLive     = (clone $queryLive)->count();
        $hasilLive = $queryLive->with(['user:id,name', 'kuis:id,judul,jenis,durasi_menit,kelas_id', 'kuis.kelas:id,nama_kelas'])
            ->orderByDesc('waktu_mulai')->limit(12)->get();

        $hasilSelesai = \App\Models\HasilKuis::whereIn('kuis_id', $kuisGuruIds)->where('status', 'selesai')
            ->with(['user:id,name', 'kuis:id,judul,jenis,kelas_id', 'kuis.kelas:id,nama_kelas'])
            ->orderByDesc('waktu_selesai')->limit(20)->get();

        $nSelesaiHariIni = \App\Models\HasilKuis::whereIn('kuis_id', $kuisGuruIds)->where('status', 'selesai')
            ->where('waktu_selesai', '>=', now()->startOfDay())->count();

        $progresAsesmen = \App\Models\Kuis::where('guru_id', $guruId)
            ->where(fn ($q) => $q->whereNull('waktu_selesai')->orWhere('waktu_selesai', '>=', now()))
            ->with('kelas:id,nama_kelas')
            ->withCount([
                'hasilKuis as selesai_count' => fn ($q) => $q->where('status', 'selesai'),
                'hasilKuis as live_count'    => fn ($q) => $q->where('status', 'berlangsung'),
            ])
            ->latest()->limit(4)->get();

        $totalSiswaKelas = \App\Models\User::whereIn('kelas_id', $progresAsesmen->pluck('kelas_id')->filter()->unique())
            ->where('role', 'siswa')->selectRaw('kelas_id, count(*) as n')->groupBy('kelas_id')->pluck('n', 'kelas_id');
        $progresAsesmen->each(fn ($k) => $k->total_siswa = (int) ($totalSiswaKelas[$k->kelas_id] ?? 0));
    } catch (\Throwable $e) {
        // tabel/kolom belum ada -> panel tampil kosong, dashboard tetap jalan
    }

    $inisial = fn ($nama) => \Illuminate\Support\Str::of($nama ?? '?')->trim()->explode(' ')
        ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $warnaAvatar = ['from-sky-400 to-blue-500', 'from-violet-400 to-purple-500', 'from-emerald-400 to-teal-500',
                    'from-amber-400 to-orange-500', 'from-pink-400 to-rose-500', 'from-indigo-400 to-blue-600'];

    // Dua kartu besar di bawah sapaan: Kelas & Jumlah siswa
    $ringkas = [
        [
            'label' => 'Kelas', 'n' => $nKelas, 'cadangan' => $totalKelas ?? '-',
            'sub' => 'kelas yang kamu ampu', 'aksi' => 'Kelola kelas', 'url' => route('guru.kelas.index'),
            'bg' => 'from-blue-600 via-indigo-600 to-violet-600', 'bayangan' => 'shadow-indigo-500/30',
            'path' => 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z',
            'pill' => null,
        ],
        [
            'label' => 'Jumlah siswa', 'n' => $nSiswa, 'cadangan' => $nSiswa,
            'sub' => 'siswa terdaftar di kelasmu', 'aksi' => 'Lihat siswa', 'url' => route('guru.siswa.index'),
            'bg' => 'from-emerald-500 via-teal-500 to-cyan-600', 'bayangan' => 'shadow-teal-500/30',
            'path' => 'M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5',
            'pill' => $rataNilai !== null ? 'Rata-rata nilai ' . rtrim(rtrim(number_format((float) $rataNilai, 1, ',', ''), '0'), ',') : null,
        ],
    ];

    // Ilustrasi guru buatan sendiri (opsional)
    $gambarHero = file_exists(public_path('images/dashboard/guru-hero.png'))
        ? asset('images/dashboard/guru-hero.png') : null;

    $statKategori = $statKategori ?? [];
    $pengampuList = $pengampuList ?? collect();

    // ---------- Ruang kerja: kategori + kelas (nama sama seperti di dalam kelas) ----------
    // Class ditulis lengkap supaya terbaca Tailwind
    $kategori = [
        'materi' => ['label' => 'Materi', 'card' => 'bg-blue-100/80 border-blue-200', 'ikon' => 'from-sky-400 to-blue-600', 'ring' => 'hover:ring-blue-300', 'path' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
        'rpp' => ['label' => 'RPP', 'card' => 'bg-sky-100/80 border-sky-200', 'ikon' => 'from-cyan-400 to-sky-600', 'ring' => 'hover:ring-sky-300', 'path' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z'],
        'modul-ajar' => ['label' => 'Modul Ajar', 'card' => 'bg-violet-100/80 border-violet-200', 'ikon' => 'from-violet-400 to-purple-600', 'ring' => 'hover:ring-violet-300', 'path' => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0118 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25'],
        'formatif' => ['label' => 'Asesmen Formatif', 'card' => 'bg-emerald-100/80 border-emerald-200', 'ikon' => 'from-emerald-400 to-teal-600', 'ring' => 'hover:ring-emerald-300', 'path' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10'],
        'sumatif' => ['label' => 'Asesmen Sumatif', 'card' => 'bg-indigo-100/80 border-indigo-200', 'ikon' => 'from-indigo-400 to-blue-700', 'ring' => 'hover:ring-indigo-300', 'path' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z'],
        'forum' => ['label' => 'Forum Diskusi', 'card' => 'bg-pink-100/80 border-pink-200', 'ikon' => 'from-pink-400 to-rose-500', 'ring' => 'hover:ring-pink-300', 'path' => 'M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155'],
    ];
    $jumlahKategori = count($kategori) + 1; // + tile "Kelas"
    $pathKelas = 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z';
@endphp

<style>
    @keyframes melayangA { 0%,100% { transform: translateY(0) rotate(-4deg); } 50% { transform: translateY(-9px) rotate(-1deg); } }
    @keyframes melayangB { 0%,100% { transform: translateY(0) rotate(3deg); } 50% { transform: translateY(-7px) rotate(6deg); } }
    @keyframes kedip     { 0%,100% { opacity: .35; transform: scale(.8); } 50% { opacity: 1; transform: scale(1.2); } }
    .dp-melayang-a { animation: melayangA 5.5s ease-in-out infinite; }
    .dp-melayang-b { animation: melayangB 6.5s ease-in-out infinite; }
    .dp-kedip      { animation: kedip 2.8s ease-in-out infinite; }
    .dp-tulisan    { font-family: 'Segoe Script', 'Bradley Hand', 'Brush Script MT', 'Comic Sans MS', cursive; font-style: italic; }
    .dp-kisi       { background-image: radial-gradient(rgba(59,130,246,.16) 1px, transparent 1px); background-size: 20px 20px; }

    @keyframes orbA   { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(40px,30px) scale(1.12); } }
    @keyframes orbB   { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(-36px,22px) scale(1.08); } }
    @keyframes denyut { 0% { box-shadow: 0 0 0 0 rgba(16,185,129,.55); } 70% { box-shadow: 0 0 0 10px rgba(16,185,129,0); } 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); } }
    @keyframes kilau  { 0% { transform: translateX(-120%) skewX(-18deg); } 60%,100% { transform: translateX(260%) skewX(-18deg); } }
    @keyframes geser  { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
    @keyframes masuk  { from { opacity: 0; transform: translateY(14px) scale(.98); } to { opacity: 1; transform: none; } }
    @keyframes toastMasuk { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: none; } }
    .dp-orb-a { animation: orbA 14s ease-in-out infinite; }
    .dp-orb-b { animation: orbB 17s ease-in-out infinite; }
    .dp-denyut { animation: denyut 1.8s ease-out infinite; }
    .dp-teks-gradien { background: linear-gradient(90deg,#2563eb,#7c3aed,#0ea5e9,#2563eb); background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: geser 6s linear infinite; }
    .dp-shine { position: relative; overflow: hidden; }
    .dp-shine::after { content: ''; position: absolute; inset: 0 auto 0 0; width: 40%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.65), transparent); transform: translateX(-120%) skewX(-18deg); pointer-events: none; }
    .dp-shine:hover::after { animation: kilau 1.1s ease; }
    .dp-kartu-kaca { background: rgba(255,255,255,.78); backdrop-filter: blur(14px) saturate(1.4); -webkit-backdrop-filter: blur(14px) saturate(1.4); }
    .dp-garis-hidup { position: relative; }
    .dp-garis-hidup::before { content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 1.5px; background: linear-gradient(135deg,#38bdf8,#818cf8,#34d399,#38bdf8); background-size: 300% 300%; animation: geser 8s linear infinite; -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask-composite: exclude; pointer-events: none; }
    .dp-baris-masuk { animation: masuk .5s ease both; }
    .dp-toast { animation: toastMasuk .45s cubic-bezier(.2,.9,.3,1.2) both; }
    .dp-bar-isi { background-image: linear-gradient(90deg,#38bdf8,#6366f1,#38bdf8); background-size: 200% 100%; animation: geser 2.5s linear infinite; }

    @keyframes garisEkg { to { stroke-dashoffset: -200; } }
    @keyframes tumbuh   { from { transform: scaleY(.15); opacity: .4; } to { transform: scaleY(1); opacity: 1; } }
    .dp-ekg { stroke-dasharray: 60 140; animation: garisEkg 2.2s linear infinite; }
    .dp-bar-tumbuh { transform-origin: bottom; animation: tumbuh .55s cubic-bezier(.2,.8,.2,1) both; }
    .dp-chip { border-radius: 9999px; padding: .5rem 1.1rem; font-size: .875rem; font-weight: 800; color: #475569; transition: all .2s; }
    .dp-chip:hover { background: #fff; color: #0f172a; }
    .dp-chip[data-aktif="true"] { background: linear-gradient(135deg,#2563eb,#7c3aed); color: #fff; box-shadow: 0 8px 18px -8px rgba(79,70,229,.7); }
    .dp-pcard { cursor: pointer; transition: all .3s; }
    .dp-pcard[data-aktif="true"] { box-shadow: 0 0 0 2px #6366f1, 0 16px 32px -14px rgba(99,102,241,.6); transform: translateY(-2px); background: #eef2ff; }
    .dp-row [data-chev] { transition: transform .25s; }
    .dp-row[data-buka="true"] [data-chev] { transform: rotate(90deg); }
    [data-timer-teks][data-urgent="1"] { color: #fda4af !important; animation: kedip 1s ease-in-out infinite; }
    [data-timer-teks][data-habis="1"] { color: #fcd34d !important; }
    [data-timer-bar][data-habis="1"] { background: #fbbf24 !important; animation: none !important; }
    .dp-fokus-saja { display: none; }
    .dp-live:fullscreen { padding: 2rem; overflow: auto; border-radius: 0; }
    .dp-live:fullscreen .dp-fokus-saja { display: block; }
    .dp-live:fullscreen [data-daftar="live"] { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: .75rem; }
    .dp-live:fullscreen .dp-judul-fokus { font-size: 1.5rem; }
    [data-menu-wadah][data-terbuka="true"] { z-index: 30; }
    [data-menu-wadah][data-terbuka="true"] > div:first-child { transform: translateY(-6px); box-shadow: 0 0 0 2px #3b82f6, 0 22px 34px -16px rgba(59,130,246,.55); }

    .dp-seg { cursor: pointer; transition: stroke-width .25s, opacity .25s; }
    .dp-seg:hover { stroke-width: 19; }
    @keyframes sorot { 0%,100% { opacity: .5; } 50% { opacity: 1; } }
    .dp-sorot { animation: sorot 3s ease-in-out infinite; }

    html { scroll-behavior: smooth; }
    .dp-kisi-putih { background-image: radial-gradient(rgba(255,255,255,.2) 1px, transparent 1px); background-size: 22px 22px; }
    .dp-teks-emas { background: linear-gradient(90deg,#fde68a,#fbbf24,#fb923c,#fde68a); background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: geser 6s linear infinite; }
    @media (prefers-reduced-motion: reduce) { .dp-teks-emas { animation: none; color: #fde68a; background: none; } .dp-sorot { animation: none; } .dp-ekg, .dp-bar-tumbuh { animation: none; } .dp-orb-a, .dp-orb-b, .dp-denyut, .dp-teks-gradien, .dp-garis-hidup::before, .dp-bar-isi, .dp-baris-masuk, .dp-toast { animation: none; } .dp-teks-gradien { color: #2563eb; background: none; } }
    @media (prefers-reduced-motion: reduce) { .dp-melayang-a, .dp-melayang-b, .dp-kedip { animation: none; } }
</style>

<div class="relative">

    {{-- Latar pastel seluruh dashboard --}}
    <div class="relative overflow-hidden rounded-[36px] border border-white bg-gradient-to-br from-sky-50 via-blue-50 to-indigo-100/80 p-3 sm:p-5 lg:p-6 shadow-[0_30px_80px_-30px_rgba(59,130,246,.35)]">

        <div class="absolute inset-0 dp-kisi opacity-60 pointer-events-none"></div>
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-sky-300/50 blur-3xl pointer-events-none dp-orb-a"></div>
        <div class="absolute top-1/3 -right-24 w-80 h-80 rounded-full bg-violet-300/45 blur-3xl pointer-events-none dp-orb-b"></div>
        <div class="absolute -bottom-24 left-1/3 w-96 h-72 rounded-full bg-emerald-200/40 blur-3xl pointer-events-none dp-orb-a"></div>

        <div class="relative">

            {{-- ========================================================= --}}
            {{-- KARTU SAPAAN (hero bergradasi)                            --}}
            {{-- ========================================================= --}}
            <section class="relative isolate overflow-hidden rounded-[26px] bg-gradient-to-br from-[#12244a] via-[#1a3266] to-[#2f5cb8] p-5 md:p-6 text-white shadow-xl shadow-[#12244a]/40 animate-fade-up">

                <span class="pointer-events-none absolute -top-24 -right-16 w-80 h-80 rounded-full bg-white/15 blur-3xl dp-orb-a"></span>
                <span class="pointer-events-none absolute -bottom-28 left-1/4 w-96 h-72 rounded-full bg-sky-400/25 blur-3xl dp-orb-b"></span>
                <span class="pointer-events-none absolute right-10 top-8 w-52 h-52 rounded-full border-[22px] border-white/10"></span>
                <span class="pointer-events-none absolute right-28 top-24 w-24 h-24 rounded-full border-[10px] border-white/10"></span>
                <span class="pointer-events-none absolute inset-0 dp-kisi-putih opacity-60"></span>

                <div class="relative grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_auto] gap-4 items-center">

                    <div class="min-w-0">

                        <span class="inline-flex items-center gap-2 rounded-full bg-white/15 ring-1 ring-white/30 backdrop-blur pl-2 pr-4 py-1.5 text-sm font-bold text-white">
                            <span class="w-7 h-7 rounded-full bg-gradient-to-br from-amber-200 to-orange-300 flex items-center justify-center text-sm" aria-hidden="true">{{ $ikonWaktu }}</span>
                            {{ $tanggalIni }}
                        </span>

                        <h2 class="mt-3 font-black tracking-tight leading-tight text-3xl md:text-[2.5rem]">
                            {{ $sapaan }},
                            <span class="dp-teks-emas">{{ $namaDepan }}!</span> <span aria-hidden="true">👋</span>
                        </h2>

                        <p class="mt-1.5 max-w-xl text-base font-medium text-blue-100 leading-relaxed">
                            @if ($nAsesmenAktif > 0)
                                Ada <strong class="font-extrabold text-amber-300">{{ $nAsesmenAktif }} asesmen</strong> yang sedang berlangsung atau belum berakhir.
                            @else
                                Belum ada asesmen yang berlangsung. Buat asesmen baru untuk siswamu!
                            @endif
                        </p>

                        {{-- chip: siswa sedang mengerjakan --}}
                        @if ($nLive > 0)
                            <a href="#asesmen-live" class="mt-3 inline-flex items-center gap-2.5 rounded-full bg-emerald-400/20 hover:bg-emerald-400/30 ring-1 ring-emerald-300/50 backdrop-blur pl-3.5 pr-4 py-1.5 text-sm font-bold text-emerald-100 transition">
                                <span class="relative flex w-2.5 h-2.5"><span class="dp-denyut absolute inset-0 rounded-full bg-emerald-300"></span><span class="relative w-2.5 h-2.5 rounded-full bg-emerald-300"></span></span>
                                {{ $nLive }} siswa sedang mengerjakan asesmen sekarang
                            </a>
                        @endif

                        {{-- aksi cepat --}}
                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            @foreach ([
                                ['Asesmen',  route('guru.kuis.index'),  'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z'],
                                ['Kelas',    route('guru.kelas.index'), $pathKelas],
                                ['Siswa',    route('guru.siswa.index'), $ringkas[1]['path']],
                                ['Kalender', '#kalender-akademik',      'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
                            ] as $aksi)
                                <a href="{{ $aksi[1] }}" class="group inline-flex items-center gap-2 rounded-xl bg-white/15 hover:bg-white ring-1 ring-white/25 backdrop-blur px-3.5 py-2 text-sm font-bold text-white hover:text-[#1a3266] shadow-md shadow-[#12244a]/20 hover:-translate-y-0.5 transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $aksi[2] }}"/></svg>
                                    {{ $aksi[0] }}
                                </a>
                            @endforeach
                        </div>

                        {{-- kode kelas --}}
                        <div class="mt-3 inline-flex flex-wrap items-center gap-x-3 rounded-xl bg-white/10 ring-1 ring-white/25 backdrop-blur px-3.5 py-2" title="Bagikan ke siswa supaya bisa bergabung">
                            <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-blue-100">Kode kelas</span>
                            <span class="font-mono text-lg font-black tracking-[0.2em] text-white">{{ $kelasUtama->kode_kelas }}</span>
                            <button type="button" data-kode="{{ $kelasUtama->kode_kelas }}"
                                    onclick="var b=this;navigator.clipboard&&navigator.clipboard.writeText(b.dataset.kode).then(function(){b.textContent='Tersalin!';setTimeout(function(){b.textContent='Salin'},1600)})"
                                    class="rounded-full bg-white hover:bg-amber-200 text-[#1a3266] text-xs font-extrabold px-3 py-1 transition">Salin</button>
                        </div>
                    </div>

                    {{-- Ilustrasi + kutipan tulisan tangan (layar lebar) --}}
                    <div class="hidden xl:flex items-center gap-2 pointer-events-none" aria-hidden="true">

                        <div class="relative w-[200px] h-[145px]">
                            <span class="absolute top-2 right-6 text-2xl text-amber-400 dp-kedip">✦</span>
                            <span class="absolute top-12 left-0 text-lg text-pink-300 dp-kedip" style="animation-delay:-1.3s">✦</span>

                            @if ($gambarHero)
                                <img src="{{ $gambarHero }}" alt="" class="absolute inset-0 w-full h-full object-contain dp-melayang-b">
                            @else
                                <svg viewBox="0 0 330 230" class="w-full h-full dp-melayang-b" fill="none">
                                    <defs>
                                        <linearGradient id="dpLayar" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#c7d2fe"/><stop offset="1" stop-color="#93c5fd"/></linearGradient>
                                        <linearGradient id="dpDaun" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#6ee7b7"/><stop offset="1" stop-color="#10b981"/></linearGradient>
                                    </defs>
                                    <ellipse cx="170" cy="212" rx="150" ry="13" fill="#1e1b4b" opacity=".25"/>
                                    <path d="M22 170h52l-5 40a8 8 0 0 1-8 7H35a8 8 0 0 1-8-7z" fill="#fff" stroke="#bfdbfe" stroke-width="2"/>
                                    <path d="M48 170C22 162 14 130 24 104c18 10 28 36 24 66z" fill="url(#dpDaun)"/>
                                    <path d="M48 170c6-30 24-52 52-58-2 28-20 50-52 58z" fill="#34d399"/>
                                    <path d="M48 170c-4-34 4-62 22-82 12 24 8 56-22 82z" fill="#10b981"/>
                                    <rect x="100" y="96" width="138" height="92" rx="10" fill="#fff" stroke="#a5b4fc" stroke-width="3"/>
                                    <rect x="108" y="104" width="122" height="76" rx="6" fill="url(#dpLayar)"/>
                                    <circle cx="169" cy="142" r="9" fill="#fff" opacity=".85"/>
                                    <path d="M86 190h166l-9 14a8 8 0 0 1-6.7 3.6H101.7a8 8 0 0 1-6.7-3.6z" fill="#c7d2fe" stroke="#a5b4fc" stroke-width="2"/>
                                    <rect x="262" y="194" width="58" height="14" rx="4" fill="#2563eb"/>
                                    <rect x="266" y="180" width="52" height="14" rx="4" fill="#60a5fa"/>
                                    <rect x="258" y="166" width="56" height="14" rx="4" fill="#93c5fd"/>
                                    <rect x="270" y="199" width="38" height="3" rx="1.5" fill="#fff" opacity=".55"/>
                                    <rect x="272" y="185" width="34" height="3" rx="1.5" fill="#fff" opacity=".55"/>
                                    <rect x="266" y="171" width="36" height="3" rx="1.5" fill="#fff" opacity=".55"/>
                                    <path transform="translate(284 120)" d="M0-10 3-3 10 0 3 3 0 10-3 3-10 0-3-3z" fill="#fbbf24"/>
                                    <path transform="translate(74 62)" d="M0-8 2.5-2.5 8 0 2.5 2.5 0 8-2.5 2.5-8 0-2.5-2.5z" fill="#f9a8d4"/>
                                </svg>
                            @endif
                        </div>

                        <p class="dp-tulisan w-[115px] -rotate-6 text-right text-[16px] leading-tight text-white drop-shadow [text-wrap:balance]">
                            Mengajar Hari Ini, Menginspirasi Masa Depan
                            <span class="block mt-1 ml-auto h-1 w-24 rounded-full bg-gradient-to-r from-amber-300 to-orange-400"></span>
                        </p>
                    </div>
                </div>
            </section>

            {{-- ========================================================= --}}
            {{-- RINGKASAN: KELAS & JUMLAH SISWA (kartu besar bergradasi)  --}}
            {{-- ========================================================= --}}
            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($ringkas as $r)
                    <a href="{{ $r['url'] }}"
                       class="group dp-shine relative isolate flex items-center gap-4 overflow-hidden rounded-[22px] bg-gradient-to-br {{ $r['bg'] }} px-4 py-3.5 text-white shadow-xl {{ $r['bayangan'] }} hover:-translate-y-0.5 transition duration-300 animate-fade-up">

                        <span class="pointer-events-none absolute -right-8 -top-10 w-32 h-32 rounded-full border-[14px] border-white/10"></span>
                        <span class="pointer-events-none absolute -left-8 -bottom-10 w-28 h-28 rounded-full bg-white/10 blur-2xl"></span>

                        <span class="relative w-12 h-12 shrink-0 rounded-2xl bg-white/20 backdrop-blur ring-1 ring-white/30 flex items-center justify-center shadow-lg" aria-hidden="true">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $r['path'] }}"/></svg>
                        </span>

                        <span class="relative min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-x-2 text-xs font-bold uppercase tracking-[0.16em] text-white/85">
                                {{ $r['label'] }}
                                @if (!empty($r['pill']))
                                    <span class="rounded-full bg-black/15 px-2.5 py-0.5 text-[11px] font-bold normal-case tracking-normal">{{ $r['pill'] }}</span>
                                @endif
                            </span>
                            <span class="mt-0.5 flex items-baseline gap-2">
                                <span class="text-4xl font-black leading-none tracking-tight">
                                    @if ($r['n'] !== null)<span data-countup="{{ $r['n'] }}">0</span>@else{{ $r['cadangan'] }}@endif
                                </span>
                                <span class="truncate text-sm font-semibold text-white/80">{{ $r['sub'] }}</span>
                            </span>
                        </span>

                        <span class="relative shrink-0 inline-flex items-center gap-1.5 rounded-full bg-white/20 backdrop-blur ring-1 ring-white/30 px-3 py-1.5 text-xs font-bold transition group-hover:bg-white group-hover:text-slate-900">
                            {{ $r['aksi'] }}
                            <svg class="w-3.5 h-3.5 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>

            {{-- ========================================================= --}}
            {{-- RUANG KERJA                                               --}}
            {{-- ========================================================= --}}
            <section class="relative z-20 mt-4 rounded-[28px] border border-white bg-white/75 backdrop-blur-xl p-5 md:p-6 shadow-xl shadow-blue-200/50 animate-fade-up stagger-4">
                <span class="pointer-events-none absolute inset-x-8 top-0 h-[3px] rounded-b-full bg-gradient-to-r from-sky-400 via-indigo-500 to-emerald-400"></span>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-400 via-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-blue-400/40 ring-4 ring-white/70" aria-hidden="true">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                        </span>
                        <div>
                            <h3 class="text-xl font-black text-slate-900 leading-tight">Ruang Kerja</h3>
                            <p class="text-sm text-slate-500">Akses cepat ke semua perangkat mengajarmu.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3">

                    @foreach ($kategori as $kunci => $k)
                        @php
                            $banyakKelas = $pengampuList->count();
                            $jumlahKartu = (int) ($statKategori[$kunci] ?? 0);
                            $sisiMenu    = $loop->iteration > 4 ? 'right-0' : 'left-0';
                        @endphp

                        <div class="group relative outline-none" data-menu-wadah data-terbuka="false">

                            <div class="dp-shine relative h-full min-h-[136px] overflow-hidden rounded-[22px] {{ $k['card'] }} border p-4 cursor-pointer transition-all duration-300
                                        group-hover:-translate-y-1.5 group-hover:shadow-xl group-hover:ring-2 {{ $k['ring'] }} group-focus-within:ring-2 group-focus-within:ring-blue-300">

                                <span class="pointer-events-none absolute -right-8 -top-8 w-28 h-28 rounded-full bg-gradient-to-br {{ $k['ikon'] }} opacity-20 blur-2xl transition-opacity duration-300 group-hover:opacity-50"></span>

                                <div class="relative flex items-start justify-between">
                                    <span class="flex w-12 h-12 rounded-2xl bg-gradient-to-br {{ $k['ikon'] }} text-white items-center justify-center shadow-lg ring-4 ring-white/60 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $k['path'] }}"/></svg>
                                    </span>
                                    <span class="w-7 h-7 rounded-full bg-white/90 text-slate-600 flex items-center justify-center shadow-sm opacity-0 -translate-x-1 transition duration-300 group-hover:opacity-100 group-hover:translate-x-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                                    </span>
                                </div>

                                <p class="relative mt-4 text-[13px] font-extrabold text-slate-700 leading-tight">{{ $k['label'] }}</p>
                                <p class="relative mt-1 text-3xl font-black leading-none tracking-tight text-slate-900"><span data-countup="{{ $jumlahKartu }}">0</span></p>

                                <span class="absolute bottom-0 left-0 h-1 w-0 bg-gradient-to-r {{ $k['ikon'] }} transition-all duration-500 group-hover:w-full"></span>
                            </div>

                            @if ($banyakKelas === 1)
                                <a href="{{ route('guru.kelas.show', [$pengampuList->first()->id, 'tab' => $kunci]) }}"
                                   class="absolute inset-0 z-10 rounded-[22px]" aria-label="Buka {{ $k['label'] }}"></a>

                            @elseif ($banyakKelas === 0)
                                <a href="{{ route('guru.kelas.index') }}"
                                   class="absolute inset-0 z-10 rounded-[22px]" aria-label="Buat kelas dulu"></a>

                            @else
                                <button type="button" data-menu-buka aria-haspopup="true" aria-expanded="false" aria-label="Pilih kelas untuk {{ $k['label'] }}"
                                        class="absolute inset-0 z-10 rounded-[22px] cursor-pointer"></button>
                                <div data-menu class="hidden absolute {{ $sisiMenu }} top-full mt-2 z-40 min-w-[240px] max-w-[85vw] bg-white rounded-2xl shadow-2xl border border-slate-200 p-2 text-left">
                                    <p class="px-3 pt-1.5 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wide">Buka {{ $k['label'] }} di kelas</p>
                                    @foreach ($pengampuList as $pg)
                                        <a href="{{ route('guru.kelas.show', [$pg->id, 'tab' => $kunci]) }}"
                                           class="block px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition">
                                            <span class="font-semibold">{{ $pg->kelas->nama_kelas }}</span>
                                            <span class="text-slate-400"> &middot; {{ $pg->mapel->nama_mapel ?? '-' }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- ========================================================= --}}
            {{-- AKTIVITAS ASESMEN (interaktif)                            --}}
            {{--  - banner pusat kendali, kartu progres, donut sebaran     --}}
            {{--  - filter jenis, cari nama, klik kartu / segmen donut     --}}
            {{--  - bagian [data-segar] diperbarui tiap 30 detik           --}}
            {{-- ========================================================= --}}
            <section id="asesmen-live" class="relative mt-4 rounded-[28px] border border-white bg-white/75 backdrop-blur-xl p-4 md:p-5 shadow-xl shadow-blue-200/50 animate-fade-up stagger-3">
              <div id="asesmen-live-isi" data-now="{{ now()->timestamp }}">

                {{-- ===== Banner pusat kendali ===== --}}
                <div class="relative overflow-hidden rounded-[24px] bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 p-5 md:p-6 text-white shadow-2xl shadow-indigo-900/30">
                    <span class="pointer-events-none absolute -top-20 -right-16 w-72 h-72 rounded-full bg-emerald-500/25 blur-3xl dp-sorot"></span>
                    <span class="pointer-events-none absolute -bottom-24 -left-10 w-72 h-72 rounded-full bg-violet-500/25 blur-3xl dp-sorot" style="animation-delay:-1.5s"></span>
                    <span class="pointer-events-none absolute inset-0 dp-kisi opacity-25"></span>
                    <span class="pointer-events-none absolute inset-x-8 top-0 h-[2px] rounded-b-full bg-gradient-to-r from-emerald-400 via-sky-400 to-violet-500"></span>

                    <div class="relative flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <span class="relative w-14 h-14 rounded-2xl bg-white/10 backdrop-blur ring-1 ring-white/25 flex items-center justify-center shadow-lg" aria-hidden="true">
                                <svg class="w-7 h-7 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                                @if ($nLive > 0)<span class="dp-denyut absolute -top-1 -right-1 w-4 h-4 rounded-full bg-emerald-400 border-2 border-slate-900"></span>@endif
                            </span>
                            <div>
                                <h3 class="text-2xl md:text-3xl font-black leading-tight tracking-tight">Aktivitas Asesmen</h3>
                                <p class="text-base text-slate-300">Pusat kendali asesmen: pantau, filter, dan buka detailnya.</p>
                            </div>
                        </div>
                        <a href="{{ route('guru.kuis.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white hover:bg-emerald-300 text-slate-900 text-sm font-extrabold pl-4 pr-3 py-2 shadow-lg transition">
                            Kelola asesmen
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>

                    <div data-segar="stat" class="relative mt-5">
                        <div class="flex items-center gap-3 rounded-2xl bg-white/[0.06] ring-1 ring-white/10 px-4 py-3">
                            @if ($nLive > 0)
                                <span class="relative flex w-3 h-3 shrink-0"><span class="dp-denyut absolute inset-0 rounded-full bg-emerald-400"></span><span class="relative w-3 h-3 rounded-full bg-emerald-400"></span></span>
                                <p class="text-base font-bold text-emerald-300"><strong class="text-white">{{ $nLive }} siswa</strong> sedang mengerjakan asesmen sekarang</p>
                            @else
                                <span class="w-3 h-3 shrink-0 rounded-full bg-slate-500"></span>
                                <p class="text-base font-semibold text-slate-300">Belum ada siswa yang mengerjakan saat ini</p>
                            @endif
                            <svg viewBox="0 0 200 30" class="ml-auto hidden sm:block w-32 h-7 shrink-0" fill="none" aria-hidden="true">
                                <polyline points="0,15 40,15 50,15 56,4 62,26 68,15 120,15 130,15 136,8 142,22 148,15 200,15" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <polyline class="{{ $nLive > 0 ? 'dp-ekg' : '' }}" points="0,15 40,15 50,15 56,4 62,26 68,15 120,15 130,15 136,8 142,22 148,15 200,15" stroke="{{ $nLive > 0 ? '#34d399' : '#475569' }}" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach ([
                                ['Sedang mengerjakan', $nLive,           'from-emerald-400 to-teal-500', 'text-emerald-300', $pathKelas],
                                ['Asesmen aktif',      $nAsesmenAktif,   'from-violet-400 to-indigo-500', 'text-violet-300', 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                                ['Selesai hari ini',   $nSelesaiHariIni, 'from-sky-400 to-blue-500',      'text-sky-300',     'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ] as $st)
                                <div class="relative overflow-hidden rounded-2xl bg-white/[0.06] ring-1 ring-white/10 p-4">
                                    <span class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full bg-gradient-to-br {{ $st[2] }} opacity-30 blur-2xl"></span>
                                    <div class="relative flex items-center justify-between gap-3">
                                        <span class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $st[2] }} text-white flex items-center justify-center shadow-lg" aria-hidden="true">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $st[4] }}"/></svg>
                                        </span>
                                        <p class="text-5xl md:text-6xl font-black leading-none tracking-tight {{ $st[3] }} drop-shadow" data-cu="{{ $st[1] }}">{{ $st[1] }}</p>
                                    </div>
                                    <p class="relative mt-3 text-sm font-bold text-slate-300">{{ $st[0] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- ===== Toolbar filter ===== --}}
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <div class="relative flex-1 min-w-[180px]">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                        <input type="search" data-cari placeholder="Cari nama siswa…" autocomplete="off"
                               class="w-full h-12 rounded-full bg-white border border-slate-200 pl-11 pr-4 text-base text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div class="flex items-center gap-1 rounded-full bg-slate-100 p-1 shadow-inner">
                        <button type="button" class="dp-chip" data-filter-jenis="semua" data-aktif="true">Semua</button>
                        <button type="button" class="dp-chip" data-filter-jenis="formatif" data-aktif="false">Formatif</button>
                        <button type="button" class="dp-chip" data-filter-jenis="sumatif" data-aktif="false">Sumatif</button>
                    </div>
                    <button type="button" data-reset style="display:none" class="rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 text-sm font-bold px-3.5 py-2.5 transition">Reset &#10005;</button>
                </div>
                <p data-info-filter class="mt-2 text-[13px] font-medium text-slate-400">Tip: klik kartu asesmen atau segmen donut nilai untuk memfilter daftar siswa.</p>

                {{-- ===== Kartu progres per asesmen ===== --}}
                <div data-segar="progres">
                    @if ($progresAsesmen->isNotEmpty())
                        <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($progresAsesmen as $pa)
                                @php
                                    $tot  = max((int) $pa->total_siswa, 1);
                                    $pctS = min(100, (int) round(($pa->selesai_count / $tot) * 100));
                                    $pctL = min(100 - $pctS, (int) round(($pa->live_count / $tot) * 100));
                                    $keliling = 2 * M_PI * 30;
                                    $formatif = $pa->jenis === 'formatif';
                                @endphp
                                <div role="button" tabindex="0" data-pilih-kuis="{{ $pa->id }}" data-jenis="{{ $pa->jenis }}" data-judul="{{ $pa->judul }}" data-aktif="false"
                                     class="dp-pcard group dp-shine relative flex items-center gap-4 rounded-2xl border border-slate-100 bg-white/95 pl-5 pr-4 py-4 shadow-sm hover:shadow-xl hover:-translate-y-0.5">
                                    <span class="pointer-events-none absolute left-0 top-4 bottom-4 w-1.5 rounded-r-full bg-gradient-to-b {{ $formatif ? 'from-emerald-400 to-teal-500' : 'from-indigo-400 to-violet-500' }}"></span>
                                    <span class="relative w-[92px] h-[92px] shrink-0">
                                        <svg viewBox="0 0 72 72" class="w-[92px] h-[92px] -rotate-90" fill="none" aria-hidden="true">
                                            <defs>
                                                <linearGradient id="rg{{ $pa->id }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#34d399"/><stop offset="1" stop-color="#06b6d4"/></linearGradient>
                                                <linearGradient id="rl{{ $pa->id }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#818cf8"/><stop offset="1" stop-color="#a855f7"/></linearGradient>
                                            </defs>
                                            <circle cx="36" cy="36" r="30" stroke="#e2e8f0" stroke-width="8"/>
                                            <circle class="dp-ring" cx="36" cy="36" r="30" stroke="url(#rg{{ $pa->id }})" stroke-width="8" stroke-linecap="round"
                                                    stroke-dasharray="0 {{ round($keliling, 2) }}" data-dash="{{ round($keliling * $pctS / 100, 2) }} {{ round($keliling, 2) }}"/>
                                            @if ($pctL > 0)
                                                <circle class="dp-ring" cx="36" cy="36" r="30" stroke="url(#rl{{ $pa->id }})" stroke-width="8" stroke-linecap="round"
                                                        stroke-dasharray="0 {{ round($keliling, 2) }}" data-dash="{{ round($keliling * $pctL / 100, 2) }} {{ round($keliling, 2) }}"
                                                        style="transform: rotate({{ $pctS * 3.6 }}deg); transform-origin: 36px 36px;"/>
                                            @endif
                                        </svg>
                                        <span class="absolute inset-0 flex items-center justify-center text-base font-black text-slate-900">{{ $pctS }}%</span>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex flex-wrap items-center gap-1.5">
                                            <span class="rounded-full px-2.5 py-0.5 text-xs font-extrabold uppercase tracking-wide {{ $formatif ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }}">{{ $formatif ? 'Formatif' : 'Sumatif' }}</span>
                                            @if ($pctS >= 100)
                                                <span class="rounded-full bg-emerald-500 text-white px-2.5 py-0.5 text-xs font-extrabold">&#10003; Selesai semua</span>
                                            @elseif ($pa->live_count > 0)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-indigo-500 text-white px-2.5 py-0.5 text-xs font-extrabold"><span class="w-1.5 h-1.5 rounded-full bg-white dp-kedip"></span>Berlangsung</span>
                                            @else
                                                <span class="rounded-full bg-slate-100 text-slate-500 px-2.5 py-0.5 text-xs font-extrabold">Menunggu</span>
                                            @endif
                                        </span>
                                        <span class="mt-1.5 block text-[17px] font-extrabold text-slate-900 leading-snug truncate">{{ $pa->judul }}</span>
                                        <span class="block text-sm text-slate-500 truncate">{{ $pa->kelas->nama_kelas ?? '-' }}</span>
                                        <span class="mt-1 block text-[13px] font-semibold text-slate-500">
                                            <strong class="text-slate-800">{{ $pa->selesai_count }}/{{ $pa->total_siswa }}</strong> selesai
                                            @if ($pa->live_count > 0)&middot; <span class="text-indigo-600">{{ $pa->live_count }} mengerjakan</span>@endif
                                        </span>
                                    </span>
                                    <a href="{{ route('guru.kuis.rekap', $pa->id) }}" class="shrink-0 rounded-full bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-600 text-[13px] font-bold px-3 py-1.5 transition">Rekap &rarr;</a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4">

                    {{-- Pemicu toast "siswa mulai mengerjakan" (tidak ditampilkan) --}}
                    <div data-segar="live" class="hidden" aria-hidden="true">
                        @foreach ($hasilLive as $h)
                            <span data-kunci="live-{{ $h->id }}" data-pesan="{{ $h->user->name ?? 'Siswa' }} mulai mengerjakan {{ $h->kuis->judul ?? 'asesmen' }}" data-ikon="🟢"></span>
                        @endforeach
                    </div>

                    {{-- ===== Baru selesai: KPI + donut sebaran + daftar ===== --}}
                    <div data-panel="selesai" class="relative overflow-hidden rounded-[24px] bg-gradient-to-br from-white via-sky-50 to-indigo-50 border border-sky-100 p-4 md:p-5 shadow-lg shadow-sky-100">
                        <span class="pointer-events-none absolute -top-16 -right-16 w-56 h-56 rounded-full bg-sky-200/50 blur-3xl"></span>
                        <span class="pointer-events-none absolute -bottom-20 -left-12 w-56 h-56 rounded-full bg-violet-200/40 blur-3xl"></span>
                        <span class="pointer-events-none absolute inset-x-8 top-0 h-[3px] rounded-b-full bg-gradient-to-r from-sky-400 via-indigo-500 to-violet-500"></span>

                        <div class="relative flex flex-wrap items-center justify-between gap-3">
                            <p class="flex items-center gap-3 text-xl font-black text-slate-900">
                                <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-400 via-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-blue-300/50 ring-4 ring-white/70"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg></span>
                                Baru selesai
                            </p>
                            <div class="flex items-center gap-1 rounded-full bg-white border border-sky-100 p-1 shadow-sm">
                                <button type="button" class="dp-chip" data-urut-selesai="baru" data-aktif="true">Terbaru</button>
                                <button type="button" class="dp-chip" data-urut-selesai="nilai" data-aktif="false">Nilai tertinggi</button>
                            </div>
                        </div>

                        {{-- KPI: dihitung otomatis dari daftar yang tampil (ikut filter) --}}
                        <div class="relative mt-4 grid grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach ([
                                ['rata',   'Rata-rata',            '📊', 'from-sky-400 to-blue-500',    'from-sky-400 to-blue-500'],
                                ['maks',   'Nilai tertinggi',      '🏆', 'from-amber-400 to-orange-500', 'from-amber-400 to-orange-500'],
                                ['min',    'Nilai terendah',       '📉', 'from-rose-400 to-pink-500',    'from-rose-400 to-pink-500'],
                                ['tuntas', 'Tuntas (KKM 75)',      '✅', 'from-emerald-400 to-teal-500', 'from-emerald-400 to-teal-500'],
                            ] as $kpi)
                                <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-100 p-4 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition">
                                    <span class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full bg-gradient-to-br {{ $kpi[4] }} opacity-25 blur-2xl"></span>
                                    <div class="relative flex items-center justify-between gap-2">
                                        <span class="w-12 h-12 shrink-0 rounded-xl bg-gradient-to-br {{ $kpi[3] }} flex items-center justify-center text-2xl shadow-lg" aria-hidden="true">{{ $kpi[2] }}</span>
                                        <p class="text-4xl font-black leading-none tracking-tight text-slate-900" data-kpi="{{ $kpi[0] }}">–</p>
                                    </div>
                                    <p class="relative mt-3 text-sm font-extrabold text-slate-700">{{ $kpi[1] }}</p>
                                    <p class="relative text-xs font-medium text-slate-500 truncate" data-kpi="{{ $kpi[0] }}-sub">–</p>
                                    @if ($kpi[0] === 'tuntas')
                                        <span class="relative mt-2 block h-1.5 rounded-full bg-slate-100 overflow-hidden"><span data-kpi-bar class="block h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-500 transition-all duration-700" style="width:0%"></span></span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="relative mt-4 grid grid-cols-1 lg:grid-cols-[350px_minmax(0,1fr)] gap-4">

                            <div class="rounded-2xl bg-white/90 border border-sky-100 p-4 shadow-sm lg:self-start">
                                <div class="flex items-center justify-between">
                                    <p class="text-[13px] font-extrabold uppercase tracking-wide text-slate-500">Sebaran nilai</p>
                                    <p class="text-xs text-slate-400">klik untuk memfilter</p>
                                </div>
                                <div data-histo class="mt-3"></div>
                            </div>

                            <div class="min-w-0">
                                <p data-info="selesai" class="text-[13px] font-semibold text-slate-500"></p>
                                <div data-segar="selesai" data-daftar="selesai" class="mt-2 grid grid-cols-1 gap-3 content-start max-h-[560px] overflow-y-auto pr-1">
                                    @forelse ($hasilSelesai as $h)
                                        @php
                                            $nilai = $h->nilai;
                                            $warna = $warnaAvatar[$h->user_id % count($warnaAvatar)];
                                            $lamaPengerjaan = ($h->waktu_mulai && $h->waktu_selesai) ? (int) $h->waktu_mulai->diffInMinutes($h->waktu_selesai) : null;
                                            $warnaRing = $nilai === null ? '#cbd5e1' : ($nilai >= 90 ? '#6366f1' : ($nilai >= 75 ? '#10b981' : ($nilai >= 60 ? '#f59e0b' : '#f43f5e')));
                                            $kelRing   = 2 * M_PI * 18;
                                            $pctNilai  = $nilai === null ? 0 : min(100, max(0, (float) $nilai));
                                            $isiRing   = $pctNilai / 100 * $kelRing;
                                            $teksNilai = $nilai !== null ? rtrim(rtrim(number_format($nilai, 1, ',', ''), '0'), ',') : '…';
                                            $waktuId   = $h->waktu_selesai ? $h->waktu_selesai->copy()->locale('id')->diffForHumans() : '';
                                            $rowFormatif = ($h->kuis->jenis ?? '') === 'formatif';
                                        @endphp
                                        <div class="dp-row dp-baris-masuk relative rounded-2xl bg-white border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-0.5 transition"
                                             style="animation-delay: {{ $loop->index * 60 }}ms"
                                             data-id="selesai-{{ $h->id }}" data-kunci="selesai-{{ $h->id }}"
                                             data-pesan="{{ $h->user->name ?? 'Siswa' }} selesai mengerjakan {{ $h->kuis->judul ?? 'asesmen' }}{{ $nilai !== null ? ' (nilai ' . $teksNilai . ')' : '' }}"
                                             data-ikon="{{ $nilai !== null && $nilai >= 90 ? '🏆' : '✅' }}"
                                             data-jenis="{{ $h->kuis->jenis ?? '' }}" data-kuis="{{ $h->kuis_id }}" data-nama="{{ mb_strtolower($h->user->name ?? '') }}"
                                             data-nama-tampil="{{ $h->user->name ?? 'Siswa' }}" data-waktu="{{ $h->waktu_selesai?->timestamp }}" data-nilai="{{ $nilai ?? '' }}">
                                            <span class="pointer-events-none absolute left-0 top-3 bottom-3 w-1.5 rounded-r-full" style="background: {{ $warnaRing }}"></span>
                                            <button type="button" data-toggle class="w-full flex items-center gap-4 pl-5 pr-3 py-3.5 text-left">
                                                <span class="relative shrink-0">
                                                    <span class="w-14 h-14 rounded-full bg-gradient-to-br {{ $warna }} text-white text-lg font-black flex items-center justify-center shadow-md ring-2 ring-white">{{ $inisial($h->user->name ?? '?') }}</span>
                                                    <span data-rank class="absolute -top-2 -left-2 text-xl leading-none drop-shadow"></span>
                                                </span>
                                                <span class="min-w-0 flex-1">
                                                    <span class="flex items-center gap-1.5 text-lg font-extrabold text-slate-900"><span class="truncate">{{ $h->user->name ?? 'Siswa' }}</span>@if ($nilai !== null && $nilai >= 90)<span aria-label="nilai tinggi">🏆</span>@endif</span>
                                                    <span class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-500">
                                                        <span class="truncate">{{ $h->kuis->judul ?? '-' }}</span>
                                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-extrabold uppercase tracking-wide {{ $rowFormatif ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }}">{{ $rowFormatif ? 'Formatif' : 'Sumatif' }}</span>
                                                    </span>
                                                    <span class="mt-2 flex items-center gap-2">
                                                        <span class="h-2 flex-1 rounded-full bg-slate-100 overflow-hidden"><span class="block h-full rounded-full" style="width: {{ $pctNilai }}%; background: {{ $warnaRing }}"></span></span>
                                                        <span class="shrink-0 text-xs font-semibold text-slate-400">{{ $waktuId }}</span>
                                                    </span>
                                                </span>
                                                <span class="relative w-16 h-16 shrink-0">
                                                    <svg viewBox="0 0 44 44" class="w-16 h-16 -rotate-90" fill="none" aria-hidden="true">
                                                        <circle cx="22" cy="22" r="18" stroke="#e2e8f0" stroke-width="5"/>
                                                        @if ($isiRing > 0)
                                                            <circle cx="22" cy="22" r="18" stroke="{{ $warnaRing }}" stroke-width="5" stroke-linecap="round" stroke-dasharray="{{ round($isiRing, 2) }} {{ round($kelRing, 2) }}"/>
                                                        @endif
                                                    </svg>
                                                    <span class="absolute inset-0 flex items-center justify-center text-lg font-black" style="color: {{ $warnaRing }}">{{ $teksNilai }}</span>
                                                </span>
                                                <svg data-chev class="w-5 h-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                            </button>
                                            <div data-detail style="display:none" class="px-4 pb-4">
                                                <div class="grid grid-cols-3 gap-2 text-center">
                                                    <div class="rounded-xl bg-slate-50 px-2 py-2.5"><p class="text-xs text-slate-400">Skor</p><p class="text-base font-black text-slate-800">{{ ($h->skor_total ?? null) !== null ? rtrim(rtrim(number_format((float) $h->skor_total, 1, ',', ''), '0'), ',') . '/' . rtrim(rtrim(number_format((float) ($h->skor_maks ?? 0), 1, ',', ''), '0'), ',') : '-' }}</p></div>
                                                    <div class="rounded-xl bg-slate-50 px-2 py-2.5"><p class="text-xs text-slate-400">Lama</p><p class="text-base font-black text-slate-800">{{ $lamaPengerjaan !== null ? $lamaPengerjaan . ' mnt' : '-' }}</p></div>
                                                    <div class="rounded-xl bg-slate-50 px-2 py-2.5"><p class="text-xs text-slate-400">Selesai</p><p class="text-base font-black text-slate-800">{{ $h->waktu_selesai ? $h->waktu_selesai->timezone('Asia/Jakarta')->format('H:i') : '-' }}</p></div>
                                                </div>
                                                <a href="{{ route('guru.kuis.rekap', $h->kuis_id) }}" class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-extrabold px-4 py-2 transition">Buka rekap &rarr;</a>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="rounded-2xl border border-dashed border-sky-200 bg-white/60 px-4 py-10 text-center">
                                            <p class="text-4xl" aria-hidden="true">📭</p>
                                            <p class="mt-1.5 text-base font-bold text-slate-700">Belum ada hasil yang masuk</p>
                                            <p class="text-sm text-slate-500">Nilai siswa akan tampil di sini.</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div data-kosong="selesai" style="display:none" class="mt-2 rounded-2xl border border-dashed border-sky-200 bg-white/60 px-4 py-6 text-center text-sm font-semibold text-slate-500">Tidak ada yang cocok dengan filter.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-3 flex items-center justify-end gap-1.5 text-[13px] text-slate-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 dp-kedip"></span>
                    Diperbarui otomatis &middot; <span data-segar="waktu" id="asesmen-live-waktu">{{ $wib->format('H:i:s') }}</span> WIB
                </p>
              </div>
            </section>

            {{-- ========================================================= --}}
            {{-- BARIS TENGAH: KALENDER                                    --}}
            {{-- ========================================================= --}}
            <div class="mt-4 grid grid-cols-1 xl:grid-cols-12 gap-4">

                {{-- ===== Kalender akademik ===== --}}
                <section id="kalender-akademik" class="relative xl:col-span-12 rounded-[28px] border border-white bg-white/75 backdrop-blur-xl p-5 md:p-6 shadow-xl shadow-blue-200/50 animate-fade-up stagger-2">
                    <span class="pointer-events-none absolute inset-x-8 top-0 h-[3px] rounded-b-full bg-gradient-to-r from-sky-400 via-indigo-500 to-violet-500"></span>

                    <div class="flex items-center justify-between gap-3">
                        <h3 class="flex items-center gap-3 text-2xl font-black text-slate-900">
                            <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-400 via-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-blue-400/40 ring-4 ring-white/70" aria-hidden="true">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                            </span>
                            Kalender Akademik
                        </h3>
                        <button type="button" id="kal-tambah"
                                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-violet-600 text-white text-sm font-bold pl-4 pr-2 py-2 shadow-lg shadow-indigo-300/60 hover:-translate-y-0.5 transition">
                            Agenda
                            <span class="w-6 h-6 rounded-full bg-white text-blue-700 flex items-center justify-center text-base leading-none">+</span>
                        </button>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1 rounded-full bg-blue-50 border border-blue-100 p-1">
                            <button type="button" id="kal-prev" aria-label="Bulan sebelumnya"
                                    class="w-8 h-8 rounded-full hover:bg-white hover:shadow flex items-center justify-center text-blue-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                            </button>
                            <p id="kal-judul" class="min-w-[150px] text-center text-base font-extrabold text-slate-900"></p>
                            <button type="button" id="kal-next" aria-label="Bulan berikutnya"
                                    class="w-8 h-8 rounded-full hover:bg-white hover:shadow flex items-center justify-center text-blue-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </button>
                        </div>
                        <button type="button" id="kal-hari-ini"
                                class="rounded-full border border-blue-100 bg-white hover:bg-blue-50 text-blue-700 text-xs font-bold px-4 py-2.5 transition">Hari ini</button>
                    </div>

                    <div class="mt-4 grid grid-cols-7 gap-1">
                        @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $hr)
                            <div class="text-center text-[13px] font-bold py-1.5 {{ $hr === 'Min' ? 'text-red-500' : 'text-slate-500' }}">{{ $hr }}</div>
                        @endforeach
                    </div>

                    <div id="kal-grid" class="grid grid-cols-7 gap-1"></div>

                    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1.5 text-xs font-medium text-slate-600">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>Libur</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span>Asesmen</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>Praktik</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>Ujian</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>Kegiatan</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Rapat</span>
                    </div>

                    {{-- Tanggal dipilih --}}
                    <div class="relative overflow-hidden mt-4 rounded-2xl bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 p-5 text-white shadow-xl shadow-indigo-900/20">
                        <span class="pointer-events-none absolute -top-12 -right-12 w-44 h-44 rounded-full bg-indigo-500/30 blur-3xl"></span>
                        <span class="pointer-events-none absolute -bottom-16 -left-10 w-40 h-40 rounded-full bg-emerald-500/20 blur-3xl"></span>
                        <p class="relative text-xs font-bold uppercase tracking-[0.18em] text-emerald-300">Tanggal dipilih</p>
                        <p id="kal-tgl-judul" class="relative text-xl font-black text-white leading-tight"></p>
                        <div id="kal-tgl-list" class="relative mt-3 space-y-2"></div>
                        <button type="button" id="kal-tambah-tgl"
                                class="relative mt-3 w-full h-11 rounded-xl bg-white/10 hover:bg-white hover:text-slate-900 border border-white/20 text-white text-sm font-bold transition">
                            + Tambah agenda di tanggal ini
                        </button>
                    </div>

                    {{-- Agenda mendatang --}}
                    <div class="mt-4">
                        <p class="text-lg font-black text-slate-900">Agenda Mendatang</p>
                        <div id="kal-mendatang" class="mt-2 space-y-1.5"></div>
                    </div>
                </section>
            </div>


        </div>
    </div>


    {{-- Modal tambah agenda --}}
    <div id="kal-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <form method="POST" action="{{ route('guru.agenda.store') }}"
              class="relative w-full max-w-lg overflow-hidden rounded-[28px] bg-white shadow-2xl ring-1 ring-black/5 p-6 md:p-7">
            <span class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-sky-400 via-indigo-500 to-violet-500"></span>
            @csrf
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h4 class="text-xl font-bold text-slate-900">Tambah Agenda</h4>
                    <p class="text-sm text-slate-500">Muncul di kalender akademikmu.</p>
                </div>
                <button type="button" id="kal-modal-tutup" aria-label="Tutup"
                        class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Judul agenda</label>
                    <input type="text" name="judul" required maxlength="120" placeholder="Contoh: Ujian Tengah Semester"
                           class="w-full h-12 rounded-2xl border border-slate-200 px-4 text-base text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Jenis</label>
                    <select name="jenis" required
                            class="w-full h-12 rounded-2xl border border-slate-200 px-4 text-base text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="kegiatan">Kegiatan sekolah</option>
                        <option value="ujian">Ujian / asesmen</option>
                        <option value="rapat">Rapat</option>
                        <option value="libur">Libur sekolah</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Tanggal mulai</label>
                        <input type="date" name="tanggal_mulai" id="kal-input-mulai" required
                               class="w-full h-12 rounded-2xl border border-slate-200 px-3 text-base text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Sampai <span class="font-normal text-slate-400">(opsional)</span></label>
                        <input type="date" name="tanggal_selesai"
                               class="w-full h-12 rounded-2xl border border-slate-200 px-3 text-base text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                    <textarea name="catatan" rows="2" maxlength="500"
                              class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-base text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="button" id="kal-modal-batal"
                        class="h-12 px-5 rounded-2xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit"
                        class="flex-1 h-12 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-violet-600 text-white font-bold shadow-lg shadow-indigo-300/50 transition">Simpan Agenda</button>
            </div>
        </form>
    </div>

    <script>
    (function () {
        var EVENTS = @json($kalenderEvents ?? []);
        var CSRF = @json(csrf_token());
        var HAPUS_URL = @json(url('/guru/agenda'));

        var BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        var HARI = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];

        // Class ditulis lengkap supaya terbaca Tailwind
        // 'tugas' = deadline praktik, 'kuis' = jadwal ASESMEN (formatif/sumatif)
        var JENIS = {
            libur:    { nama: 'Libur',            chip: 'bg-red-100 text-red-700',         dot: 'bg-red-500',     garis: 'border-red-400' },
            tugas:    { nama: 'Deadline praktik', chip: 'bg-amber-100 text-amber-800',     dot: 'bg-amber-500',   garis: 'border-amber-400' },
            kuis:     { nama: 'Asesmen',          chip: 'bg-violet-100 text-violet-700',   dot: 'bg-violet-500',  garis: 'border-violet-400' },
            ujian:    { nama: 'Ujian',            chip: 'bg-indigo-100 text-indigo-700',   dot: 'bg-indigo-500',  garis: 'border-indigo-400' },
            kegiatan: { nama: 'Kegiatan',         chip: 'bg-sky-100 text-sky-700',         dot: 'bg-sky-500',     garis: 'border-sky-400' },
            rapat:    { nama: 'Rapat',            chip: 'bg-emerald-100 text-emerald-700', dot: 'bg-emerald-500', garis: 'border-emerald-400' }
        };

        function pad(n) { return (n < 10 ? '0' : '') + n; }
        function kunci(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
        function dariKunci(k) { var p = k.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); }
        function esc(t) {
            var d = document.createElement('div');
            d.textContent = t == null ? '' : String(t);
            return d.innerHTML;
        }
        // Judul event dari server berawalan "Kuis: ..." → tampilkan sebagai "Asesmen: ..."
        function judulEvent(e) {
            var j = e.j == null ? '' : String(e.j);
            return e.k === 'kuis' ? j.replace(/^Kuis:\s*/i, 'Asesmen: ') : j;
        }

        // Petakan setiap tanggal -> daftar event (rentang tanggal dipecah per hari)
        var PETA = {};
        EVENTS.forEach(function (e) {
            var mulai = dariKunci(e.t);
            var akhir = e.s ? dariKunci(e.s) : mulai;
            var n = 0;
            for (var d = new Date(mulai); d <= akhir && n < 62; d.setDate(d.getDate() + 1), n++) {
                var k = kunci(d);
                (PETA[k] = PETA[k] || []).push(e);
            }
        });

        var hariIni = new Date();
        var bulanTampil = new Date(hariIni.getFullYear(), hariIni.getMonth(), 1);
        var terpilih = kunci(hariIni);

        var grid = document.getElementById('kal-grid');

        function gambar() {
            var y = bulanTampil.getFullYear(), m = bulanTampil.getMonth();
            document.getElementById('kal-judul').textContent = BULAN[m] + ' ' + y;

            // Minggu = kolom pertama (sesuai tampilan Min Sen Sel ...)
            var awal = new Date(y, m, 1);
            var offset = awal.getDay();
            var mulaiGrid = new Date(y, m, 1 - offset);
            var jumlahHari = new Date(y, m + 1, 0).getDate();
            var baris = Math.ceil((offset + jumlahHari) / 7);

            var html = '';
            for (var i = 0; i < baris * 7; i++) {
                var d = new Date(mulaiGrid.getFullYear(), mulaiGrid.getMonth(), mulaiGrid.getDate() + i);
                var k = kunci(d);
                var diBulanIni = d.getMonth() === m;
                var adalah = k === kunci(hariIni);
                var dipilih = k === terpilih;
                var evs = diBulanIni ? (PETA[k] || []) : [];
                var libur = evs.some(function (e) { return e.k === 'libur'; });
                var minggu = d.getDay() === 0;

                var angka = 'text-base font-bold ';
                if (adalah) angka += 'bg-gradient-to-br from-blue-600 to-indigo-600 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-lg shadow-indigo-300';
                else if (!diBulanIni) angka += 'text-slate-300';
                else if (libur || minggu) angka += 'text-red-500';
                else angka += 'text-slate-800';

                var kelasSel = 'relative h-14 rounded-2xl flex flex-col items-center justify-center transition ';
                if (dipilih && !adalah) kelasSel += 'bg-indigo-50 ring-2 ring-indigo-300 ';
                else if (dipilih && adalah) kelasSel += 'bg-indigo-50 ';
                else if (!diBulanIni) kelasSel += 'cursor-default ';
                else kelasSel += 'hover:bg-indigo-50 ';

                var titik = '';
                evs.slice(0, 3).forEach(function (e) {
                    var j = JENIS[e.k] || JENIS.kegiatan;
                    titik += '<span class="w-2 h-2 rounded-full ' + j.dot + '"></span>';
                });

                html += '<button type="button" data-tgl="' + k + '" class="kal-sel ' + kelasSel + '">' +
                        '<span class="' + angka + '">' + d.getDate() + '</span>' +
                        '<span class="absolute bottom-0.5 flex gap-0.5">' + titik + '</span>' +
                        '</button>';
            }
            grid.innerHTML = html;
            gambarDetail();
            gambarMendatang();
        }

        function tglPendek(k) {
            var d = dariKunci(k);
            return d.getDate() + ' ' + BULAN[d.getMonth()].slice(0, 3);
        }

        function barisEvent(e) {
            var j = JENIS[e.k] || JENIS.kegiatan;
            var hapus = e.id
                ? '<form method="POST" action="' + HAPUS_URL + '/' + e.id + '" onsubmit="return confirm(\'Hapus agenda ini?\')" class="shrink-0">' +
                  '<input type="hidden" name="_token" value="' + CSRF + '">' +
                  '<input type="hidden" name="_method" value="DELETE">' +
                  '<button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-700 px-2 py-1 rounded-lg hover:bg-red-50">Hapus</button></form>'
                : '';
            var rentang = (e.s && e.s !== e.t) ? '<p class="text-xs text-slate-500 mt-0.5">' + tglPendek(e.t) + ' – ' + tglPendek(e.s) + '</p>' : '';
            return '<div class="flex items-start justify-between gap-2 bg-white rounded-xl border-l-4 ' + j.garis + ' px-3 py-2.5 shadow-sm">' +
                   '<div class="min-w-0">' +
                   '<p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">' + j.nama + '</p>' +
                   '<p class="text-sm font-bold text-slate-900 leading-snug">' + esc(judulEvent(e)) + '</p>' +
                   rentang +
                   (e.ket ? '<p class="text-xs text-slate-600 mt-0.5">' + esc(e.ket) + '</p>' : '') +
                   '</div>' + hapus + '</div>';
        }

        function gambarDetail() {
            var d = dariKunci(terpilih);
            document.getElementById('kal-tgl-judul').textContent =
                HARI[d.getDay()] + ', ' + d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear();
            var evs = PETA[terpilih] || [];
            document.getElementById('kal-tgl-list').innerHTML = evs.length
                ? evs.map(barisEvent).join('')
                : '<p class="text-sm text-slate-300">Tidak ada agenda di tanggal ini.</p>';
        }

        function gambarMendatang() {
            var kini = kunci(hariIni);
            var daftar = EVENTS.filter(function (e) { return (e.s || e.t) >= kini; })
                .sort(function (a, b) { return a.t < b.t ? -1 : a.t > b.t ? 1 : 0; })
                .slice(0, 5);
            document.getElementById('kal-mendatang').innerHTML = daftar.length
                ? daftar.map(function (e) {
                    var j = JENIS[e.k] || JENIS.kegiatan;
                    var d = dariKunci(e.t);
                    return '<button type="button" data-tgl="' + e.t + '" class="kal-lompat w-full text-left flex items-center gap-3 rounded-xl hover:bg-blue-50 p-1.5 transition">' +
                           '<div class="w-11 shrink-0 rounded-xl ' + j.chip + ' text-center py-1">' +
                           '<p class="text-base font-extrabold leading-none">' + d.getDate() + '</p>' +
                           '<p class="text-[10px] font-bold uppercase">' + BULAN[d.getMonth()].slice(0, 3) + '</p></div>' +
                           '<div class="min-w-0"><p class="text-sm font-bold text-slate-900 truncate">' + esc(judulEvent(e)) + '</p>' +
                           '<p class="text-xs text-slate-500">' + j.nama + '</p></div></button>';
                }).join('')
                : '<p class="text-sm text-slate-500">Belum ada agenda mendatang.</p>';
        }

        function pilihTanggal(k) {
            terpilih = k;
            var d = dariKunci(terpilih);
            bulanTampil = new Date(d.getFullYear(), d.getMonth(), 1);
            gambar();
        }

        // Interaksi
        grid.addEventListener('click', function (ev) {
            var el = ev.target.closest('.kal-sel');
            if (el) pilihTanggal(el.dataset.tgl);
        });
        document.getElementById('kal-mendatang').addEventListener('click', function (ev) {
            var el = ev.target.closest('.kal-lompat');
            if (el) pilihTanggal(el.dataset.tgl);
        });
        document.getElementById('kal-prev').addEventListener('click', function () {
            bulanTampil = new Date(bulanTampil.getFullYear(), bulanTampil.getMonth() - 1, 1); gambar();
        });
        document.getElementById('kal-next').addEventListener('click', function () {
            bulanTampil = new Date(bulanTampil.getFullYear(), bulanTampil.getMonth() + 1, 1); gambar();
        });
        document.getElementById('kal-hari-ini').addEventListener('click', function () {
            hariIni = new Date();
            bulanTampil = new Date(hariIni.getFullYear(), hariIni.getMonth(), 1);
            terpilih = kunci(hariIni);
            gambar();
        });

        // Modal tambah agenda
        var modal = document.getElementById('kal-modal');
        function bukaModal(tgl) {
            document.getElementById('kal-input-mulai').value = tgl || terpilih;
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
        function tutupModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }
        document.getElementById('kal-tambah').addEventListener('click', function () { bukaModal(terpilih); });
        document.getElementById('kal-tambah-tgl').addEventListener('click', function () { bukaModal(terpilih); });
        document.getElementById('kal-modal-tutup').addEventListener('click', tutupModal);
        document.getElementById('kal-modal-batal').addEventListener('click', tutupModal);
        modal.addEventListener('click', function (e) { if (e.target === modal) tutupModal(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupModal(); });

        gambar();
    })();
    </script>


    {{-- Toast pemberitahuan asesmen --}}
    <div id="dp-toast-wadah" class="fixed bottom-5 right-5 z-[60] flex flex-col gap-2 pointer-events-none" aria-live="polite"></div>

    <script>
    (function () {
        var sec = document.getElementById('asesmen-live');
        var toastWadah = document.getElementById('dp-toast-wadah');
        if (!sec) return;

        // ===== State antarmuka (bertahan walau data diperbarui) =====
        var S = { jenis: 'semua', cari: '', kuis: null, bucket: null, urut: 'baru', urutS: 'baru', buka: {} };
        var KKM = 75;
        var dilihat = {}, pertama = true, OFF = 0;

        var BUCKET = [
            { k: '0',  nama: '< 60',  warna: '#f43f5e' },
            { k: '60', nama: '60–74', warna: '#f59e0b' },
            { k: '75', nama: '75–89', warna: '#10b981' },
            { k: '90', nama: '90+',   warna: '#6366f1' }
        ];
        function bucketOf(v) {
            if (v === '' || v == null) return 'x';
            v = parseFloat(v);
            return v >= 90 ? '90' : (v >= 75 ? '75' : (v >= 60 ? '60' : '0'));
        }
        function q(sel, akar) { return (akar || sec).querySelector(sel); }
        function qa(sel, akar) { return [].slice.call((akar || sec).querySelectorAll(sel)); }
        function esc(t) { var d = document.createElement('div'); d.textContent = t == null ? '' : String(t); return d.innerHTML; }
        function pad(n) { return (n < 10 ? '0' : '') + n; }
        function mmss(det) {
            det = Math.max(0, Math.floor(det));
            var j = Math.floor(det / 3600), m = Math.floor((det % 3600) / 60), d = det % 60;
            return (j ? j + ':' + pad(m) : m) + ':' + pad(d);
        }
        function fmt(n) { return (Math.round(n * 10) / 10).toString().replace('.', ','); }
        function sekarang() { return Date.now() + OFF; }
        function bacaOffset() {
            var isi = document.getElementById('asesmen-live-isi');
            if (isi && isi.dataset.now) OFF = (+isi.dataset.now) * 1000 - Date.now();
        }

        // ===== Toast =====
        function toast(ikon, pesan) {
            var el = document.createElement('div');
            el.className = 'dp-toast pointer-events-auto max-w-xs flex items-center gap-3 rounded-2xl bg-white/95 backdrop-blur border border-blue-100 shadow-2xl shadow-blue-300/50 pl-3 pr-4 py-3';
            el.innerHTML = '<span class="w-9 h-9 shrink-0 rounded-xl bg-blue-50 flex items-center justify-center text-lg">' + ikon + '</span>' +
                           '<span class="text-sm font-bold text-slate-800 leading-snug">' + esc(pesan) + '</span>';
            toastWadah.appendChild(el);
            setTimeout(function () { el.style.transition = 'opacity .4s, transform .4s'; el.style.opacity = '0'; el.style.transform = 'translateX(30px)'; }, 5200);
            setTimeout(function () { el.remove(); }, 5700);
        }
        function pindai() {
            var baru = [];
            qa('[data-kunci]').forEach(function (el) {
                var k = el.dataset.kunci;
                if (!dilihat[k]) { dilihat[k] = true; if (!pertama) baru.push(el); }
            });
            baru.slice(0, 3).forEach(function (el) { toast(el.dataset.ikon, el.dataset.pesan); });
            if (baru.length > 3) toast('🔔', '+' + (baru.length - 3) + ' aktivitas asesmen lainnya');
            pertama = false;
        }

        // ===== Filter + tampilan =====
        function cocok(r, abaikanBucket) {
            var d = r.dataset;
            if (S.jenis !== 'semua' && d.jenis !== S.jenis) return false;
            if (S.kuis && d.kuis !== S.kuis) return false;
            if (S.cari && (d.nama || '').indexOf(S.cari) === -1) return false;
            if (!abaikanBucket && S.bucket !== null && d.nilai !== undefined && bucketOf(d.nilai) !== S.bucket) return false;
            return true;
        }

        function terapkan() {
            // bersihkan pilihan asesmen yang sudah tidak ada
            if (S.kuis && !q('[data-pilih-kuis="' + S.kuis + '"]')) S.kuis = null;

            // tombol urut daftar selesai
            qa('[data-urut-selesai]').forEach(function (b) { b.dataset.aktif = (b.dataset.urutSelesai === S.urutS) ? 'true' : 'false'; });

            // chip jenis
            qa('[data-filter-jenis]').forEach(function (b) { b.dataset.aktif = (b.dataset.filterJenis === S.jenis) ? 'true' : 'false'; });

            // kartu asesmen: ikut filter jenis, sorot yang dipilih
            qa('[data-pilih-kuis]').forEach(function (c) {
                var cocokJenis = S.jenis === 'semua' || c.dataset.jenis === S.jenis;
                c.style.display = cocokJenis ? '' : 'none';
                c.dataset.aktif = (S.kuis === c.dataset.pilihKuis) ? 'true' : 'false';
            });

            // urutkan daftar live
            var cl = q('[data-daftar="live"]');
            if (cl) {
                var rows = qa('.dp-row', cl);
                rows.sort(S.urut === 'sisa'
                    ? function (x, y) { return (+x.dataset.berakhir || 1e15) - (+y.dataset.berakhir || 1e15); }
                    : function (x, y) { return (+y.dataset.mulai || 0) - (+x.dataset.mulai || 0); });
                rows.forEach(function (r) { cl.appendChild(r); });
            }
            var tb = q('[data-urut]');
            if (tb) tb.textContent = S.urut === 'sisa' ? 'Urut: Waktu hampir habis' : 'Urut: Terbaru';

            // urutkan daftar selesai
            var cs = q('[data-daftar="selesai"]');
            if (cs) {
                var rs = qa('.dp-row', cs);
                rs.sort(S.urutS === 'nilai'
                    ? function (x, y) { return (isNaN(parseFloat(y.dataset.nilai)) ? -1 : parseFloat(y.dataset.nilai)) - (isNaN(parseFloat(x.dataset.nilai)) ? -1 : parseFloat(x.dataset.nilai)); }
                    : function (x, y) { return (+y.dataset.waktu || 0) - (+x.dataset.waktu || 0); });
                rs.forEach(function (r) { cs.appendChild(r); });
            }

            // tampilkan / sembunyikan baris
            var tampil = { live: 0, selesai: 0 }, total = { live: 0, selesai: 0 };
            qa('[data-daftar]').forEach(function (c) {
                var key = c.dataset.daftar;
                qa('.dp-row', c).forEach(function (r) {
                    total[key]++;
                    var ok = cocok(r, false);
                    r.style.display = ok ? '' : 'none';
                    if (ok) tampil[key]++;
                    var buka = !!S.buka[r.dataset.id];
                    r.dataset.buka = buka ? 'true' : 'false';
                    var det = q('[data-detail]', r);
                    if (det) det.style.display = buka ? '' : 'none';
                });
            });
            ['live', 'selesai'].forEach(function (key) {
                var info = q('[data-info="' + key + '"]');
                if (info) info.textContent = total[key] ? 'Menampilkan ' + tampil[key] + ' dari ' + total[key] : '';
                var kosong = q('[data-kosong="' + key + '"]');
                if (kosong) kosong.style.display = (total[key] > 0 && tampil[key] === 0) ? '' : 'none';
            });

            // KPI + medali (dari baris yang tampil)
            var tampilNilai = qa('[data-daftar="selesai"] .dp-row').filter(function (r) { return cocok(r, false) && r.dataset.nilai !== ''; });
            qa('[data-daftar="selesai"] [data-rank]').forEach(function (b) { b.textContent = ''; });
            tampilNilai.slice().filter(function (r) { return parseFloat(r.dataset.nilai) > 0; })
                .sort(function (x, y) { return parseFloat(y.dataset.nilai) - parseFloat(x.dataset.nilai); })
                .slice(0, 3).forEach(function (r, i) { var b = q('[data-rank]', r); if (b) b.textContent = ['🥇', '🥈', '🥉'][i]; });
            (function () {
                function set(k, v) { var el = q('[data-kpi="' + k + '"]'); if (el) el.textContent = v; }
                var n = tampilNilai.length;
                if (!n) {
                    set('rata', '–'); set('rata-sub', 'belum ada nilai');
                    set('maks', '–'); set('maks-sub', '—'); set('min', '–'); set('min-sub', '—');
                    set('tuntas', '–'); set('tuntas-sub', 'belum ada nilai');
                    var b0 = q('[data-kpi-bar]'); if (b0) b0.style.width = '0%';
                    return;
                }
                var jum = 0, hi = tampilNilai[0], lo = tampilNilai[0], lulus = 0;
                tampilNilai.forEach(function (r) {
                    var v = parseFloat(r.dataset.nilai); jum += v;
                    if (v > parseFloat(hi.dataset.nilai)) hi = r;
                    if (v < parseFloat(lo.dataset.nilai)) lo = r;
                    if (v >= KKM) lulus++;
                });
                set('rata', fmt(jum / n)); set('rata-sub', 'dari ' + n + ' hasil');
                set('maks', fmt(parseFloat(hi.dataset.nilai))); set('maks-sub', hi.dataset.namaTampil || '—');
                set('min', fmt(parseFloat(lo.dataset.nilai))); set('min-sub', lo.dataset.namaTampil || '—');
                var pct = Math.round(lulus / n * 100);
                set('tuntas', pct + '%'); set('tuntas-sub', lulus + ' dari ' + n + ' siswa ≥ ' + KKM);
                var bar = q('[data-kpi-bar]'); if (bar) bar.style.width = pct + '%';
            })();

            // histogram + rata-rata (dari hasil yang lolos filter lain, tanpa filter batang)
            var cnt = { '0': 0, '60': 0, '75': 0, '90': 0 }, jml = 0, tot = 0;
            qa('[data-daftar="selesai"] .dp-row').forEach(function (r) {
                if (!cocok(r, true)) return;
                var b = bucketOf(r.dataset.nilai);
                if (b === 'x') return;
                cnt[b]++; jml++; tot += parseFloat(r.dataset.nilai);
            });
            var histo = q('[data-histo]');
            if (histo) {
                var jmlSeg = BUCKET.filter(function (b) { return cnt[b.k] > 0; }).length;
                var C = 2 * Math.PI * 44, acc = 0;
                var segmen = BUCKET.map(function (b) {
                    var n = cnt[b.k];
                    if (!n) return '';
                    var len = C * n / jml, vis = Math.max(2, len - (jmlSeg > 1 ? 3 : 0));
                    var aktif = S.bucket === b.k, redup = S.bucket !== null && !aktif;
                    var el = '<circle data-bucket="' + b.k + '" class="dp-seg" cx="60" cy="60" r="44" fill="none" stroke="' + b.warna +
                             '" stroke-width="' + (aktif ? 20 : 15) + '" stroke-dasharray="' + vis.toFixed(2) + ' ' + (C - vis).toFixed(2) +
                             '" stroke-dashoffset="' + (-acc).toFixed(2) + '"' + (redup ? ' opacity="0.25"' : '') + '/>';
                    acc += len;
                    return el;
                }).join('');
                var aktifB = BUCKET.filter(function (b) { return b.k === S.bucket; })[0];
                var tengah = aktifB
                    ? '<span class="text-4xl font-black leading-none text-slate-900">' + cnt[aktifB.k] + '</span><span class="mt-1 text-xs font-bold uppercase tracking-wide text-slate-500">siswa · ' + aktifB.nama + '</span>'
                    : (jml
                        ? '<span class="text-4xl font-black leading-none text-slate-900">' + fmt(tot / jml) + '</span><span class="mt-1 text-xs font-bold uppercase tracking-wide text-slate-500">rata-rata</span>'
                        : '<span class="text-3xl font-black text-slate-300">–</span><span class="mt-1 text-xs font-bold uppercase tracking-wide text-slate-400">belum ada nilai</span>');
                var legenda = BUCKET.map(function (b) {
                    var aktif = S.bucket === b.k, redup = S.bucket !== null && !aktif;
                    return '<button type="button" data-bucket="' + b.k + '" class="flex items-center gap-2 rounded-xl border px-2.5 py-2 text-left transition ' +
                           (aktif ? 'border-indigo-300 bg-indigo-50 shadow-sm' : 'border-slate-100 bg-white hover:bg-slate-50') + (redup ? ' opacity-50' : '') + '">' +
                           '<span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:' + b.warna + '"></span>' +
                           '<span class="min-w-0"><span class="block text-[13px] font-extrabold text-slate-800 leading-none">' + b.nama + '</span>' +
                           '<span class="block text-xs text-slate-500 mt-0.5">' + cnt[b.k] + ' siswa</span></span></button>';
                }).join('');
                histo.innerHTML =
                    '<div class="relative w-48 h-48 mx-auto">' +
                      '<svg viewBox="0 0 120 120" class="w-full h-full -rotate-90" fill="none" aria-hidden="true"><circle cx="60" cy="60" r="44" stroke="#e2e8f0" stroke-width="15"/>' + segmen + '</svg>' +
                      '<div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">' + tengah + '</div>' +
                    '</div>' +
                    '<div class="mt-4 grid grid-cols-2 gap-2">' + legenda + '</div>';
            }
            var rata = q('[data-rata]');
            if (rata) rata.textContent = jml ? 'Rata-rata ' + fmt(tot / jml) : 'Rata-rata –';

            // keterangan filter + tombol reset
            var bagian = [];
            if (S.jenis !== 'semua') bagian.push(S.jenis === 'formatif' ? 'Formatif' : 'Sumatif');
            if (S.kuis) { var kc = q('[data-pilih-kuis="' + S.kuis + '"]'); if (kc) bagian.push(kc.dataset.judul); }
            if (S.cari) bagian.push('“' + S.cari + '”');
            if (S.bucket !== null) bagian.push('nilai ' + BUCKET.filter(function (b) { return b.k === S.bucket; })[0].nama);
            var inf = q('[data-info-filter]');
            if (inf) inf.textContent = bagian.length ? 'Filter aktif: ' + bagian.join(' · ') : 'Tip: klik kartu asesmen atau segmen donut nilai untuk memfilter daftar siswa.';
            var rs = q('[data-reset]');
            if (rs) rs.style.display = bagian.length ? '' : 'none';
        }

        // ===== Cincin progres & angka =====
        function animasiRing(animasi) {
            qa('.dp-ring').forEach(function (c) {
                var v = c.dataset.dash;
                if (!animasi) { c.style.transition = 'none'; c.style.strokeDasharray = v; return; }
                c.style.transition = 'stroke-dasharray 1.1s cubic-bezier(.2,.8,.2,1)';
                requestAnimationFrame(function () { requestAnimationFrame(function () { c.style.strokeDasharray = v; }); });
            });
        }
        function hitungNaik() {
            qa('[data-cu]').forEach(function (el) {
                var ke = +el.dataset.cu;
                if (!ke) return;
                var t0 = null;
                (function f(ts) {
                    t0 = t0 || ts;
                    var p = Math.min(1, (ts - t0) / 800);
                    el.textContent = Math.round(ke * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(f);
                })(performance.now());
            });
        }

        // ===== Countdown live tiap detik =====
        function tick() {
            var now = sekarang() / 1000;
            qa('.dp-row[data-id^="live-"]').forEach(function (r) {
                var ber = +r.dataset.berakhir, mul = +r.dataset.mulai, dur = +r.dataset.durasi;
                var t = q('[data-timer-teks]', r), k = q('[data-timer-ket]', r), b = q('[data-timer-bar]', r);
                if (!t) return;
                if (ber) {
                    var sisa = ber - now;
                    if (sisa <= 0) {
                        t.textContent = 'Habis'; t.dataset.habis = '1'; t.dataset.urgent = '0';
                        k.textContent = 'belum submit'; b.dataset.habis = '1'; b.style.width = '100%';
                    } else {
                        t.textContent = mmss(sisa); t.dataset.habis = '0'; t.dataset.urgent = sisa < 300 ? '1' : '0';
                        k.textContent = 'tersisa'; b.dataset.habis = '0';
                        b.style.width = Math.min(100, Math.max(0, (1 - sisa / (dur * 60)) * 100)) + '%';
                    }
                } else if (mul) {
                    t.textContent = mmss(now - mul); k.textContent = 'berjalan';
                }
            });
            var jam = q('[data-jam]');
            if (jam && document.fullscreenElement) {
                jam.textContent = new Date(sekarang()).toLocaleTimeString('id-ID', { hour12: false, timeZone: 'Asia/Jakarta' }).replace(/\./g, ':');
            }
        }

        // ===== Interaksi (delegasi, aman walau isi diganti) =====
        sec.addEventListener('click', function (e) {
            var t = e.target;
            var el;
            if ((el = t.closest('[data-filter-jenis]'))) { S.jenis = el.dataset.filterJenis; terapkan(); return; }
            if ((el = t.closest('[data-urut-selesai]'))) { S.urutS = el.dataset.urutSelesai; terapkan(); return; }
            if (t.closest('a')) return;
            if ((el = t.closest('[data-bucket]'))) { S.bucket = (S.bucket === el.dataset.bucket) ? null : el.dataset.bucket; terapkan(); return; }
            if ((el = t.closest('[data-pilih-kuis]'))) { S.kuis = (S.kuis === el.dataset.pilihKuis) ? null : el.dataset.pilihKuis; terapkan(); return; }
            if ((el = t.closest('[data-toggle]'))) {
                var row = el.closest('.dp-row'); if (!row) return;
                var id = row.dataset.id; S.buka[id] = !S.buka[id]; terapkan(); return;
            }
            if (t.closest('[data-urut]')) { S.urut = S.urut === 'sisa' ? 'baru' : 'sisa'; terapkan(); return; }
            if (t.closest('[data-reset]')) {
                S.jenis = 'semua'; S.kuis = null; S.bucket = null; S.cari = '';
                var inp = q('[data-cari]'); if (inp) inp.value = '';
                terapkan(); return;
            }
            if (t.closest('[data-fokus]')) {
                var p = q('[data-panel="live"]');
                if (document.fullscreenElement) { document.exitFullscreen(); }
                else if (p && p.requestFullscreen) { p.requestFullscreen(); }
                return;
            }
        });
        sec.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            var el = e.target.closest && e.target.closest('[data-pilih-kuis]');
            if (el && e.target === el) { e.preventDefault(); S.kuis = (S.kuis === el.dataset.pilihKuis) ? null : el.dataset.pilihKuis; terapkan(); }
        });
        sec.addEventListener('input', function (e) {
            if (e.target.matches('[data-cari]')) { S.cari = e.target.value.trim().toLowerCase(); terapkan(); }
        });
        document.addEventListener('fullscreenchange', function () {
            var b = q('[data-fokus]');
            if (b) b.innerHTML = document.fullscreenElement ? '&#10005; Keluar layar penuh' : '&#9974; Layar penuh';
            tick();
        });
        if (!document.fullscreenEnabled) { var fb = q('[data-fokus]'); if (fb) fb.style.display = 'none'; }

        // ===== Pembaruan otomatis (per bagian, tanpa menghapus filter / layar penuh) =====
        var ZONA = ['stat', 'progres', 'live-badge', 'live', 'selesai', 'waktu'];
        function segarkan() {
            if (document.hidden) return;
            fetch(location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                .then(function (r) { return r.ok ? r.text() : Promise.reject(); })
                .then(function (html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var baru = doc.getElementById('asesmen-live-isi');
                    if (!baru) return;
                    ZONA.forEach(function (z) {
                        var n = baru.querySelector('[data-segar="' + z + '"]'), l = q('[data-segar="' + z + '"]');
                        if (n && l) l.innerHTML = n.innerHTML;
                    });
                    var lama = document.getElementById('asesmen-live-isi');
                    if (lama && baru.dataset.now) lama.dataset.now = baru.dataset.now;
                    bacaOffset();
                    terapkan(); animasiRing(false); tick(); pindai();
                })
                .catch(function () { /* diam, coba lagi nanti */ });
        }

        bacaOffset(); terapkan(); animasiRing(true); hitungNaik(); tick(); pindai();
        setInterval(tick, 1000);
        setInterval(segarkan, 30000);
        document.addEventListener('visibilitychange', function () { if (!document.hidden) segarkan(); });
    })();
    </script>

    <script>
    (function () {
        function tutup(kecuali) {
            document.querySelectorAll('[data-menu-wadah][data-terbuka="true"]').forEach(function (w) {
                if (w === kecuali) return;
                w.dataset.terbuka = 'false';
                var m = w.querySelector('[data-menu]'); if (m) m.classList.add('hidden');
                var b = w.querySelector('[data-menu-buka]'); if (b) b.setAttribute('aria-expanded', 'false');
            });
        }
        document.addEventListener('click', function (e) {
            var b = e.target.closest('[data-menu-buka]');
            if (!b) { if (!e.target.closest('[data-menu]')) tutup(null); return; }
            var w = b.closest('[data-menu-wadah]'), m = w.querySelector('[data-menu]');
            var sedangBuka = w.dataset.terbuka === 'true';
            tutup(w);
            if (sedangBuka) { w.dataset.terbuka = 'false'; m.classList.add('hidden'); b.setAttribute('aria-expanded', 'false'); return; }
            w.dataset.terbuka = 'true'; m.classList.remove('hidden'); b.setAttribute('aria-expanded', 'true');
            m.classList.remove('right-0'); m.classList.add('left-0');
            if (m.getBoundingClientRect().right > window.innerWidth - 8) { m.classList.remove('left-0'); m.classList.add('right-0'); }
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(null); });
    })();
    </script>

</div>{{-- /pembungkus halaman --}}
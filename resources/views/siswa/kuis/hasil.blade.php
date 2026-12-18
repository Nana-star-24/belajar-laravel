@extends('layouts.app')
@section('title', 'Hasil Kuis - Konekta')
@section('page-title', 'Hasil Kuis')

@section('content')

{{-- kartu notifikasi di tengah layar setelah jawaban dikumpulkan --}}
@include('siswa.kuis._notif-jawaban')

<script>document.documentElement.classList.add('js');</script>

<style>
    .js .reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s cubic-bezier(.22,1,.36,1); }
    .js .reveal.in { opacity: 1; transform: none; }

    .tab-hasil { transition: all .25s ease; }
    .tab-hasil.aktif { background: #fff; color: #1e3a8a; box-shadow: 0 4px 14px rgba(30,58,138,.14); }
    .kartu-soal.sembunyi { display: none; }
    .kartu-soal.sorot { animation: sorotKartu 1.4s ease; }
    @keyframes sorotKartu { 0%,100% { box-shadow: 0 0 0 0 rgba(99,102,241,0); } 30% { box-shadow: 0 0 0 6px rgba(99,102,241,.28); } }

    .ring-hasil { transition: stroke-dashoffset 1.6s cubic-bezier(.22,1,.36,1); }
    .bar-hasil { transition: width 1.2s cubic-bezier(.22,1,.36,1); }

    .konfeti { position: fixed; top: -14px; width: 10px; height: 14px; z-index: 60; pointer-events: none; opacity: 0;
        animation: konfetiJatuh var(--dur, 3s) linear var(--delay, 0s) forwards; }
    @keyframes konfetiJatuh {
        0% { opacity: 1; transform: translate3d(0,0,0) rotate(0deg); }
        100% { opacity: 0; transform: translate3d(var(--dx, 0px), 105vh, 0) rotate(var(--rot, 540deg)); }
    }

    @media (prefers-reduced-motion: reduce) {
        .js .reveal { opacity: 1; transform: none; transition: none; }
        .ring-hasil, .bar-hasil { transition: none; }
    }
    @media print {
        .tidak-dicetak { display: none !important; }
        .kartu-soal { break-inside: avoid; }
    }
</style>

@php
    // angka rapi: 10.00 -> 10, 13.33 -> 13.33
    $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');

    $totalSoal      = $hasil->jawaban->count();
    $jumlahBenar    = $hasil->jawaban->filter(fn ($j) => $j->status === 'benar')->count();
    $jumlahSebagian = $hasil->jawaban->filter(fn ($j) => $j->status === 'sebagian')->count();
    $jumlahSalah    = $hasil->jawaban->filter(fn ($j) => $j->status === 'salah')->count();

    $pB = $totalSoal ? round($jumlahBenar / $totalSoal * 100, 1) : 0;
    $pS = $totalSoal ? round($jumlahSebagian / $totalSoal * 100, 1) : 0;
    $pX = $totalSoal ? round($jumlahSalah / $totalSoal * 100, 1) : 0;

    $adaSkor = (float) $hasil->skor_maks > 0;
    $nilai   = (float) $hasil->nilai;
    $lulus   = $nilai >= 75;

    $keliling = 326.73; // 2 * pi * 52
    $offset   = round($keliling * (1 - min(max($nilai, 0), 100) / 100), 2);

    if ($nilai >= 90)      { $predikat = 'Luar Biasa!';      $emoji = '🏆'; $pesan = 'Hasilmu sangat memuaskan. Pertahankan semangat belajarmu!'; }
    elseif ($nilai >= 75)  { $predikat = 'Kamu Lulus!';      $emoji = '🎉'; $pesan = 'Kerja bagus! Pemahamanmu sudah memenuhi batas ketuntasan.'; }
    elseif ($nilai >= 50)  { $predikat = 'Hampir Berhasil';  $emoji = '💪'; $pesan = 'Sedikit lagi. Pelajari soal yang salah di bawah, lalu coba lagi materinya.'; }
    else                   { $predikat = 'Tetap Semangat';   $emoji = '📚'; $pesan = 'Jangan menyerah. Baca kembali materinya dan lihat review jawaban di bawah.'; }

    $jenisLabel = ucfirst($kuis->jenis ?? 'kuis');

    $tampilStatus = [
        'benar'    => ['label' => '✓ Benar',    'badge' => 'bg-emerald-100 text-emerald-700', 'nomor' => 'bg-emerald-500 text-white', 'teks' => 'text-emerald-700', 'tepi' => 'border-l-emerald-400', 'kotak' => 'bg-emerald-50 border-emerald-100'],
        'sebagian' => ['label' => '◐ Sebagian', 'badge' => 'bg-amber-100 text-amber-700',     'nomor' => 'bg-amber-500 text-white',   'teks' => 'text-amber-700',   'tepi' => 'border-l-amber-400',   'kotak' => 'bg-amber-50 border-amber-100'],
        'salah'    => ['label' => '✕ Salah',    'badge' => 'bg-rose-100 text-rose-600',       'nomor' => 'bg-rose-500 text-white',    'teks' => 'text-rose-600',    'tepi' => 'border-l-rose-400',    'kotak' => 'bg-rose-50 border-rose-100'],
    ];
@endphp

<div class="max-w-4xl mx-auto space-y-7">

    {{-- ================= HERO HASIL ================= --}}
    <div class="relative overflow-hidden rounded-[2rem] p-7 md:p-11 text-white shadow-2xl animate-fade-up
        {{ $lulus
            ? 'bg-gradient-to-br from-[#14275a] via-indigo-700 to-emerald-600 shadow-emerald-300/30'
            : 'bg-gradient-to-br from-[#14275a] via-violet-700 to-orange-500 shadow-orange-300/30' }}">

        <svg class="absolute inset-0 w-full h-full opacity-[0.07]" aria-hidden="true">
            <defs>
                <pattern id="grid-hasil" width="36" height="36" patternUnits="userSpaceOnUse">
                    <path d="M36 0H0V36" fill="none" stroke="#fff" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid-hasil)"/>
        </svg>
        <div class="absolute -top-24 -right-16 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
        <div class="absolute -bottom-28 -left-10 w-72 h-72 rounded-full bg-yellow-300/20 blur-3xl"></div>
        <div class="absolute top-10 right-20 w-2.5 h-2.5 rounded-full bg-white/70 animate-bounce-soft"></div>
        <div class="absolute bottom-14 left-16 w-2 h-2 rounded-full bg-yellow-200/80 animate-bounce-soft"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8 md:gap-12">

            {{-- Cincin nilai --}}
            <div class="relative w-52 h-52 md:w-60 md:h-60 shrink-0">
                <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90">
                    <circle cx="60" cy="60" r="52" fill="none" stroke="rgba(255,255,255,.16)" stroke-width="9"/>
                    <circle cx="60" cy="60" r="52" fill="none" stroke="{{ $lulus ? '#6ee7b7' : '#fde68a' }}" stroke-width="9" stroke-linecap="round"
                            stroke-dasharray="{{ $keliling }}" stroke-dashoffset="{{ $keliling }}"
                            class="ring-hasil" data-ring-hasil="{{ $offset }}"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-xs md:text-sm uppercase tracking-[0.25em] text-white/80 font-bold">Nilai</span>
                    <span class="text-6xl md:text-7xl font-extrabold leading-none mt-1 tabular-nums" data-hitung="{{ $fmt($nilai) }}">0</span>
                    <span class="text-sm text-white/70 mt-1.5 font-semibold">dari 100</span>
                </div>
            </div>

            {{-- Teks --}}
            <div class="text-center md:text-left min-w-0">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-sm font-bold mb-4">
                    {{ $jenisLabel }} &middot; {{ $kuis->judul }}
                </div>

                <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight leading-tight">
                    {{ $predikat }} <span class="inline-block animate-wave">{{ $emoji }}</span>
                </h2>

                <p class="text-white/90 text-base md:text-lg mt-3 max-w-md leading-relaxed">{{ $pesan }}</p>

                <div class="flex flex-wrap justify-center md:justify-start gap-2.5 mt-6">
                    @if ($adaSkor)
                        <span class="px-4 py-2 rounded-full bg-white/15 border border-white/25 text-sm font-bold">
                            Skor {{ $fmt($hasil->skor_total) }} / {{ $fmt($hasil->skor_maks) }} poin
                        </span>
                    @endif
                    <span class="px-4 py-2 rounded-full border text-sm font-bold {{ $lulus ? 'bg-emerald-400/25 border-emerald-200/40 text-emerald-50' : 'bg-amber-400/25 border-amber-200/40 text-amber-50' }}">
                        {{ $lulus ? '✓ Tuntas (≥ 75)' : 'Belum tuntas (batas 75)' }}
                    </span>
                    @if ($hasil->waktu_selesai)
                        <span class="px-4 py-2 rounded-full bg-white/10 border border-white/20 text-sm font-semibold">
                            🕒 {{ $hasil->waktu_selesai->translatedFormat('d M Y, H:i') }}
                        </span>
                    @endif
                </div>
            </div>

        </div>
    </div>


    {{-- ================= RINGKASAN ================= --}}
    <section class="reveal">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ([
                ['Total Soal', $totalSoal,      '📝', 'from-indigo-500 to-blue-600',  'shadow-indigo-200',  'text-slate-800'],
                ['Benar',      $jumlahBenar,    '✓',  'from-emerald-500 to-teal-600', 'shadow-emerald-200', 'text-emerald-600'],
                ['Sebagian',   $jumlahSebagian, '◐',  'from-amber-400 to-orange-500', 'shadow-amber-200',   'text-amber-600'],
                ['Salah',      $jumlahSalah,    '✕',  'from-rose-500 to-pink-600',    'shadow-rose-200',    'text-rose-600'],
            ] as [$lbl, $jml, $ik, $grad, $bayang, $warnaAngka])
                <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ $grad }} text-white flex items-center justify-center text-lg font-bold shadow-lg {{ $bayang }}">{{ $ik }}</div>
                    <p class="text-3xl font-extrabold mt-4 leading-none {{ $warnaAngka }}">{{ $jml }}</p>
                    <p class="text-sm font-semibold text-slate-500 mt-1.5">{{ $lbl }}</p>
                </div>
            @endforeach
        </div>

        {{-- Bar komposisi --}}
        @if ($totalSoal > 0)
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 md:p-6 mt-4">
                <div class="flex items-center justify-between mb-3">
                    <p class="font-extrabold text-slate-800">Komposisi Jawabanmu</p>
                    <p class="text-sm text-slate-500 font-medium">{{ round($pB) }}% jawaban benar</p>
                </div>
                <div class="flex h-4 rounded-full overflow-hidden bg-slate-100">
                    <div class="bar-hasil bg-gradient-to-r from-emerald-400 to-emerald-500" style="width:0%" data-bar-hasil="{{ $pB }}"></div>
                    <div class="bar-hasil bg-gradient-to-r from-amber-300 to-amber-400" style="width:0%" data-bar-hasil="{{ $pS }}"></div>
                    <div class="bar-hasil bg-gradient-to-r from-rose-400 to-rose-500" style="width:0%" data-bar-hasil="{{ $pX }}"></div>
                </div>
                <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 text-sm text-slate-600 font-medium">
                    <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-emerald-500"></span>Benar {{ $jumlahBenar }}</span>
                    <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-amber-400"></span>Sebagian {{ $jumlahSebagian }}</span>
                    <span class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-rose-500"></span>Salah {{ $jumlahSalah }}</span>
                </div>
            </div>
        @endif
    </section>


    {{-- ================= PETA SOAL ================= --}}
    <section class="reveal bg-white rounded-[1.75rem] border border-slate-100 shadow-sm p-6 md:p-7">
        <h3 class="text-xl font-extrabold text-slate-800">Peta Soal</h3>
        <p class="text-sm text-slate-500 mt-0.5 mb-5">Klik nomor untuk langsung melompat ke pembahasannya.</p>

        <div class="flex flex-wrap gap-2.5">
            @foreach ($hasil->jawaban as $i => $j)
                @php $s = $tampilStatus[$j->status]; @endphp
                <a href="#soal-{{ $i + 1 }}" data-lompat="{{ $i + 1 }}" title="Soal {{ $i + 1 }}: {{ $j->status }}"
                   class="w-11 h-11 rounded-xl flex items-center justify-center font-extrabold text-sm shadow-sm hover:-translate-y-1 hover:shadow-lg transition {{ $s['nomor'] }}">
                    {{ $i + 1 }}
                </a>
            @endforeach
        </div>
    </section>


    {{-- ================= REVIEW JAWABAN ================= --}}
    <section>

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5 px-1">
            <div>
                <h3 class="text-2xl font-extrabold text-slate-800">Review Jawaban</h3>
                <p class="text-sm text-slate-500 mt-0.5">Bandingkan jawabanmu dengan kunci, lalu pelajari yang masih keliru.</p>
            </div>

            <div class="tidak-dicetak inline-flex p-1.5 rounded-2xl bg-slate-100 gap-1 self-start" role="tablist">
                <button type="button" data-filter="semua" class="tab-hasil aktif px-4 py-2 rounded-xl text-sm font-bold text-slate-600">Semua <span class="ml-1 text-xs opacity-70">{{ $totalSoal }}</span></button>
                <button type="button" data-filter="benar" class="tab-hasil px-4 py-2 rounded-xl text-sm font-bold text-slate-600">Benar <span class="ml-1 text-xs opacity-70">{{ $jumlahBenar }}</span></button>
                <button type="button" data-filter="sebagian" class="tab-hasil px-4 py-2 rounded-xl text-sm font-bold text-slate-600">Sebagian <span class="ml-1 text-xs opacity-70">{{ $jumlahSebagian }}</span></button>
                <button type="button" data-filter="salah" class="tab-hasil px-4 py-2 rounded-xl text-sm font-bold text-slate-600">Salah <span class="ml-1 text-xs opacity-70">{{ $jumlahSalah }}</span></button>
            </div>
        </div>

        <div class="space-y-4" id="daftar-soal">

            @foreach ($hasil->jawaban as $i => $j)
                @php
                    $st      = $tampilStatus[$j->status];
                    $isEssay = $j->soal->tipe_soal === 'essay';
                    $kunci   = $isEssay ? $j->soal->kunci_jawaban : $j->soal->jawaban_benar;
                @endphp

                <div id="soal-{{ $i + 1 }}" data-status="{{ $j->status }}"
                     class="kartu-soal scroll-mt-24 reveal bg-white rounded-3xl border border-slate-100 border-l-[6px] {{ $st['tepi'] }} shadow-sm overflow-hidden hover:shadow-lg transition">

                    <div class="flex items-start gap-4 p-5 md:p-6">

                        <div class="shrink-0 w-12 h-12 rounded-2xl flex items-center justify-center font-extrabold text-lg shadow-md {{ $st['nomor'] }}">
                            {{ $i + 1 }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-2.5">
                                <span class="text-xs px-3 py-1 rounded-full font-bold {{ $st['badge'] }}">{{ $st['label'] }}</span>

                                @if ($j->skor_maks > 0)
                                    <span class="text-xs px-3 py-1 rounded-full bg-slate-100 text-slate-600 font-bold">
                                        {{ $fmt($j->skor_didapat) }} / {{ $fmt($j->skor_maks) }} poin
                                    </span>
                                @endif

                                @if ($isEssay)
                                    <span class="text-xs px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 font-bold">Essay &middot; dinilai otomatis</span>
                                @endif
                            </div>

                            <p class="text-base md:text-lg font-bold text-slate-800 leading-relaxed whitespace-pre-line">{{ $j->soal->pertanyaan }}</p>
                        </div>
                    </div>

                    <div class="px-5 md:px-6 pb-5 md:pb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                            <div class="rounded-2xl border p-4 {{ $st['kotak'] }}">
                                <p class="text-xs font-extrabold uppercase tracking-wide text-slate-500 mb-2">Jawaban Kamu</p>
                                <p class="text-[15px] font-bold whitespace-pre-line break-words {{ $st['teks'] }}">{{ $j->jawaban ?? '-' }}</p>
                            </div>

                            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4">
                                <p class="text-xs font-extrabold uppercase tracking-wide text-emerald-600/80 mb-2">{{ $isEssay ? 'Kunci / Pedoman Jawaban' : 'Kunci Jawaban' }}</p>
                                <p class="text-[15px] font-bold text-emerald-700 whitespace-pre-line break-words">{{ $kunci ?: '-' }}</p>
                            </div>

                        </div>

                        @if ($isEssay && $j->keterangan)
                            <div class="mt-3 flex gap-3 text-sm text-slate-600 bg-slate-50 rounded-2xl border border-slate-100 px-4 py-3 leading-relaxed">
                                <span class="text-lg leading-none">💬</span>
                                <p><span class="font-extrabold text-slate-700">Penilaian:</span> {{ $j->keterangan }}</p>
                            </div>
                        @endif
                    </div>

                </div>
            @endforeach

            <div id="soal-kosong" class="hidden py-14 text-center bg-white rounded-3xl border border-slate-100">
                <div class="text-5xl mb-3">🎯</div>
                <p class="font-extrabold text-slate-700 text-lg">Tidak ada soal di kategori ini</p>
                <p class="text-sm text-slate-500 mt-1">Coba pilih tab lain.</p>
            </div>

        </div>

    </section>


    {{-- ================= NAVIGASI ================= --}}
    <div class="tidak-dicetak flex flex-col sm:flex-row items-center justify-center gap-3 pt-2 pb-6">
        <a href="{{ $kuis->urlDaftarAsesmen() }}"
           class="inline-flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-slate-200 text-base font-bold text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:shadow-md transition group">
            <span class="w-8 h-8 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:-translate-x-1 transition">←</span>
            Daftar Asesmen
        </a>
        <a href="{{ route('siswa.dashboard') }}"
           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-base font-extrabold shadow-lg shadow-indigo-200 hover:-translate-y-0.5 hover:shadow-xl transition">
            Ke Dashboard
        </a>
        <button type="button" onclick="window.print()"
           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-white border border-slate-200 text-base font-bold text-slate-600 hover:border-slate-300 hover:shadow-md transition">
            🖨️ Cetak
        </button>
    </div>

</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---- Cincin nilai ----
    document.querySelectorAll('[data-ring-hasil]').forEach(function (el) {
        setTimeout(() => { el.style.strokeDashoffset = el.dataset.ringHasil; }, 250);
    });

    // ---- Bar komposisi ----
    document.querySelectorAll('[data-bar-hasil]').forEach(function (el) {
        setTimeout(() => { el.style.width = (parseFloat(el.dataset.barHasil) || 0) + '%'; }, 400);
    });

    // ---- Hitung naik nilai ----
    document.querySelectorAll('[data-hitung]').forEach(function (el) {
        const target = parseFloat(el.dataset.hitung) || 0;
        if (kurangGerak || target === 0) { el.textContent = el.dataset.hitung; return; }
        const durasi = 1400, mulai = performance.now() + 250;
        const desimal = (el.dataset.hitung.split('.')[1] || '').length;
        function langkah(t) {
            const p = Math.min(Math.max((t - mulai) / durasi, 0), 1);
            const e = 1 - Math.pow(1 - p, 3);
            el.textContent = (target * e).toFixed(desimal);
            if (p < 1) requestAnimationFrame(langkah); else el.textContent = el.dataset.hitung;
        }
        requestAnimationFrame(langkah);
    });

    // ---- Muncul saat di-scroll ----
    const reveal = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: 0.06 });
        reveal.forEach(el => io.observe(el));
    } else {
        reveal.forEach(el => el.classList.add('in'));
    }

    // ---- Filter soal ----
    const tabs = document.querySelectorAll('[data-filter]');
    const kartu = document.querySelectorAll('.kartu-soal');
    const kosong = document.getElementById('soal-kosong');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const f = tab.dataset.filter;
            tabs.forEach(t => t.classList.toggle('aktif', t === tab));
            let tampil = 0;
            kartu.forEach(function (k) {
                const cocok = f === 'semua' || k.dataset.status === f;
                k.classList.toggle('sembunyi', !cocok);
                if (cocok) { tampil++; k.classList.add('in'); }
            });
            if (kosong) kosong.classList.toggle('hidden', tampil > 0);
        });
    });

    // ---- Peta soal: lompat halus + sorot ----
    document.querySelectorAll('[data-lompat]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.getElementById('soal-' + a.dataset.lompat);
            if (!target) return;
            // pastikan kartunya tidak sedang tersaring
            if (target.classList.contains('sembunyi')) {
                const semua = document.querySelector('[data-filter="semua"]');
                if (semua) semua.click();
            }
            target.classList.add('in');
            target.scrollIntoView({ behavior: kurangGerak ? 'auto' : 'smooth', block: 'center' });
            target.classList.remove('sorot'); void target.offsetWidth; target.classList.add('sorot');
        });
    });

    // ---- Konfeti kalau lulus ----
    @if ($lulus)
    if (!kurangGerak) {
        const warna = ['#6ee7b7', '#fde68a', '#a5b4fc', '#f9a8d4', '#fff', '#fbbf24'];
        const wadah = document.createDocumentFragment();
        const dibuat = [];
        for (let n = 0; n < 70; n++) {
            const c = document.createElement('i');
            c.className = 'konfeti';
            c.style.left = (Math.random() * 100) + 'vw';
            c.style.background = warna[n % warna.length];
            c.style.borderRadius = Math.random() > .5 ? '50%' : '2px';
            c.style.setProperty('--dx', (Math.random() * 160 - 80) + 'px');
            c.style.setProperty('--rot', (Math.random() * 900 - 450) + 'deg');
            c.style.setProperty('--dur', (2.6 + Math.random() * 1.8) + 's');
            c.style.setProperty('--delay', (0.3 + Math.random() * 1.2) + 's');
            wadah.appendChild(c); dibuat.push(c);
        }
        document.body.appendChild(wadah);
        setTimeout(() => dibuat.forEach(c => c.remove()), 6000);
    }
    @endif
});
</script>
@endpush

@endsection
{{-- Simulasi buatan guru untuk kelas siswa. Data: $daftar (SimulasiAi publish) --}}
@extends('layouts.app')
@section('title', 'Simulasi dari Guru - Konekta')
@section('page-title', 'Simulasi')

@section('content')
@include('siswa.simulasi._tab')

<style>
    /* ---------- Banner ---------- */
    .sg-hero {
        position: relative; overflow: hidden; border-radius: 1.75rem;
        padding: 34px 28px; color: #fff;
        background-color: #0b1b3a;
        background-image:
            radial-gradient(60% 120% at 100% 0%, rgba(139,92,246,.55) 0%, transparent 60%),
            radial-gradient(50% 100% at 0% 100%, rgba(14,165,233,.40) 0%, transparent 65%),
            radial-gradient(rgba(255,255,255,.07) 1px, transparent 1px);
        background-size: 100% 100%, 100% 100%, 18px 18px;
    }
    @media (min-width: 768px) { .sg-hero { padding: 44px 44px; } }
    .sg-hero h2 { font-family: 'Space Grotesk', 'Inter', sans-serif; font-weight: 700; letter-spacing: -.015em; line-height: 1.1; font-size: 1.9rem; }
    @media (min-width: 768px) { .sg-hero h2 { font-size: 2.6rem; } }
    .sg-hero p { margin-top: 12px; max-width: 34rem; font-size: 16px; line-height: 1.65; color: #cbd5e1; }
    .sg-stat { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px; font-size: 14px; font-weight: 700; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); backdrop-filter: blur(6px); }
    .sg-hero-ikon { position: absolute; font-size: 44px; opacity: .9; filter: drop-shadow(0 8px 14px rgba(0,0,0,.35)); animation: sg-melayang 6s ease-in-out infinite; pointer-events: none; }
    .sg-hero-ikon.a { right: 8%; top: 18%; }
    .sg-hero-ikon.b { right: 22%; bottom: 14%; font-size: 34px; animation-delay: -2s; }
    .sg-hero-ikon.c { right: 3%; bottom: 10%; font-size: 30px; animation-delay: -4s; }
    @media (max-width: 767px) { .sg-hero-ikon { display: none; } }
    @keyframes sg-melayang { 50% { transform: translateY(-12px) rotate(4deg); } }

    /* ---------- Cari + filter ---------- */
    .sg-bar { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
    .sg-cari { position: relative; flex: 1 1 260px; max-width: 420px; }
    .sg-cari input {
        width: 100%; padding: 12px 16px 12px 44px; font-size: 15px; font-weight: 500; color: #0f172a;
        background: #fff; border: 1.5px solid #e2e8f0; border-radius: 999px; outline: none; transition: border-color .2s, box-shadow .2s;
    }
    .sg-cari input::placeholder { color: #64748b; }
    .sg-cari input:focus { border-color: #818cf8; box-shadow: 0 0 0 4px rgba(99,102,241,.15); }
    .sg-cari svg { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #64748b; }
    .sg-filter { display: flex; flex-wrap: wrap; gap: 8px; }
    .sg-chip {
        padding: 9px 16px; font-size: 14px; font-weight: 700; color: #334155; background: #fff;
        border: 1.5px solid #e2e8f0; border-radius: 999px; cursor: pointer; transition: all .2s;
    }
    .sg-chip:hover { border-color: #a5b4fc; color: #16305e; }
    .sg-chip[aria-pressed="true"] { background: #16305e; border-color: #16305e; color: #fff; box-shadow: 0 6px 14px -6px rgba(22,48,94,.6); }
    .sg-hitung { font-size: 14px; font-weight: 600; color: #475569; }

    /* ---------- Kartu ---------- */
    .sg-grid { display: grid; gap: 18px; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); }
    .sg-kartu {
        display: flex; flex-direction: column; background: #fff; border: 1px solid #e2e8f0; border-radius: 1.5rem; padding: 10px;
        box-shadow: 0 1px 2px rgba(15,23,42,.05);
        transition: transform .28s cubic-bezier(.22,1,.36,1), box-shadow .28s ease, border-color .28s ease;
        animation: sg-masuk .5s cubic-bezier(.22,1,.36,1) backwards; animation-delay: calc(var(--i) * 70ms);
        text-decoration: none; outline: none;
    }
    .sg-kartu:hover, .sg-kartu:focus-visible { transform: translateY(-6px); border-color: color-mix(in srgb, var(--a) 55%, white); box-shadow: 0 22px 38px -16px color-mix(in srgb, var(--a) 55%, #0f172a); }
    .sg-kartu:focus-visible { box-shadow: 0 0 0 4px color-mix(in srgb, var(--a) 30%, white); }
    @keyframes sg-masuk { from { opacity: 0; transform: translateY(16px) scale(.98); } }

    .sg-art {
        position: relative; height: 150px; border-radius: 1.1rem; overflow: hidden;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, var(--a), var(--b));
    }
    .sg-art::after { content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(255,255,255,.22) 1px, transparent 1px); background-size: 14px 14px; opacity: .5; }
    .sg-orb { position: absolute; border-radius: 50%; background: rgba(255,255,255,.18); }
    .sg-orb.o1 { width: 130px; height: 130px; right: -30px; top: -44px; }
    .sg-orb.o2 { width: 80px; height: 80px; left: -20px; bottom: -28px; background: rgba(255,255,255,.14); }
    .sg-ikon { position: relative; z-index: 1; font-size: 64px; line-height: 1; filter: drop-shadow(0 10px 14px rgba(0,0,0,.3)); transition: transform .4s cubic-bezier(.22,1,.36,1); }
    .sg-kartu:hover .sg-ikon, .sg-kartu:focus-visible .sg-ikon { transform: scale(1.18) rotate(-6deg); }
    .sg-label {
        position: absolute; z-index: 2; top: 10px; padding: 5px 11px; border-radius: 999px; font-size: 12.5px; font-weight: 800;
        background: rgba(255,255,255,.92); color: #0f172a; box-shadow: 0 2px 6px rgba(0,0,0,.15);
    }
    .sg-label.kiri { left: 10px; max-width: 70%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sg-label.kanan { right: 10px; background: #fde047; color: #713f12; }

    .sg-isi { padding: 16px 10px 8px; display: flex; flex-direction: column; flex: 1; }
    .sg-judul { font-size: 19px; line-height: 1.3; font-weight: 800; color: #0f172a; letter-spacing: -.01em; }
    .sg-guru { margin-top: 10px; display: flex; align-items: center; gap: 9px; font-size: 14.5px; font-weight: 600; color: #475569; }
    .sg-avatar {
        width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 800; color: #fff; background: linear-gradient(135deg, var(--a), var(--b)); flex: none;
    }
    .sg-kaki { margin-top: auto; padding-top: 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .sg-waktu { font-size: 13.5px; font-weight: 600; color: #64748b; }
    .sg-main {
        display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 999px; font-size: 14.5px; font-weight: 800; color: #fff;
        background: linear-gradient(135deg, var(--a), var(--b)); box-shadow: 0 8px 16px -8px var(--a);
    }
    .sg-main svg { transition: transform .25s ease; }
    .sg-kartu:hover .sg-main svg, .sg-kartu:focus-visible .sg-main svg { transform: translateX(4px); }

    /* ---------- Kosong ---------- */
    .sg-kosong { text-align: center; padding: 48px 24px; background: #fff; border: 1.5px dashed #cbd5e1; border-radius: 1.75rem; }
    .sg-kosong .e { font-size: 52px; }
    .sg-kosong h3 { margin-top: 8px; font-size: 20px; font-weight: 800; color: #0f172a; }
    .sg-kosong p { margin-top: 6px; font-size: 15px; color: #475569; }
    .sg-kosong[hidden] { display: none; }

    @media (prefers-reduced-motion: reduce) {
        .sg-hero-ikon, .sg-kartu { animation: none; }
        .sg-kartu, .sg-ikon, .sg-main svg { transition: none; }
        .sg-kartu:hover, .sg-kartu:focus-visible { transform: none; }
    }
</style>

@php
    // Ikon + warna otomatis dari kata kunci judul; yang tidak cocok dapat warna bergantian.
    $peta = [
        ['kata' => ['salju', 'kutub'],                                           'ikon' => '❄️', 'w' => ['#38bdf8', '#818cf8']],
        ['kata' => ['banjir', 'sungai'],                                         'ikon' => '🌊', 'w' => ['#0ea5e9', '#2563eb']],
        ['kata' => ['hujan', 'cuaca'],                                           'ikon' => '🌧️', 'w' => ['#3b82f6', '#6366f1']],
        ['kata' => ['gunung', 'meletus', 'vulkan', 'gempa'],                     'ikon' => '🌋', 'w' => ['#f97316', '#ef4444']],
        ['kata' => ['mikrotik', 'router', 'jaringan', 'topologi', 'internet'],   'ikon' => '🌐', 'w' => ['#6366f1', '#8b5cf6']],
        ['kata' => ['listrik', 'rangkaian'],                                     'ikon' => '⚡', 'w' => ['#f59e0b', '#eab308']],
        ['kata' => ['planet', 'tata surya'],                                     'ikon' => '🪐', 'w' => ['#8b5cf6', '#ec4899']],
        ['kata' => ['biologi', 'dna'],                                           'ikon' => '🧬', 'w' => ['#10b981', '#14b8a6']],
    ];
    $palet = [['#6366f1', '#8b5cf6'], ['#0ea5e9', '#06b6d4'], ['#10b981', '#14b8a6'], ['#f59e0b', '#f97316'], ['#ec4899', '#f43f5e']];

    $gayaSimulasi = function ($judul, $urut) use ($peta, $palet) {
        $j = \Illuminate\Support\Str::lower($judul);
        foreach ($peta as $p) {
            if (\Illuminate\Support\Str::contains($j, $p['kata'])) {
                return ['ikon' => $p['ikon'], 'w' => $p['w']];
            }
        }
        return ['ikon' => '🧪', 'w' => $palet[$urut % count($palet)]];
    };

    $namaMapel = fn ($s) => optional(optional($s->pengampu)->mapel)->nama_mapel ?? 'Umum';
    $daftarMapel = $daftar->map($namaMapel)->unique()->values();
@endphp

<div class="max-w-7xl mx-auto space-y-5 md:space-y-6">

    {{-- ================= BANNER ================= --}}
    <section class="sg-hero">
        <span class="sg-hero-ikon a" aria-hidden="true">🧪</span>
        <span class="sg-hero-ikon b" aria-hidden="true">🌋</span>
        <span class="sg-hero-ikon c" aria-hidden="true">🌊</span>
        <div style="position:relative;z-index:1">
            <h2>Simulasi dari Guru</h2>
            <p>Coba sendiri, geser slidernya, lalu lihat apa yang berubah. Salah? Ulangi saja sampai paham.</p>
            <div style="margin-top:18px;display:flex;flex-wrap:wrap;gap:10px">
                <span class="sg-stat">✨ {{ $daftar->count() }} simulasi</span>
                <span class="sg-stat">📚 {{ $daftarMapel->count() }} mata pelajaran</span>
            </div>
        </div>
    </section>

    @if ($daftar->isEmpty())
        <div class="sg-kosong">
            <p class="e">✨</p>
            <h3>Belum ada simulasi dari guru</h3>
            <p>Kalau gurumu menerbitkan simulasi baru, nanti muncul di sini.</p>
        </div>
    @else
        {{-- ================= CARI + FILTER ================= --}}
        <div class="sg-bar">
            <label class="sg-cari">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                <input type="search" id="sg-cari" placeholder="Cari simulasi, mapel, atau guru..." autocomplete="off" aria-label="Cari simulasi">
            </label>
            @if ($daftarMapel->count() > 1)
                <div class="sg-filter" role="group" aria-label="Filter mata pelajaran">
                    <button type="button" class="sg-chip" data-mapel="" aria-pressed="true">Semua</button>
                    @foreach ($daftarMapel as $m)
                        <button type="button" class="sg-chip" data-mapel="{{ $m }}" aria-pressed="false">{{ $m }}</button>
                    @endforeach
                </div>
            @endif
            <span class="sg-hitung" id="sg-hitung" aria-live="polite"></span>
        </div>

        {{-- ================= KARTU ================= --}}
        <div class="sg-grid" id="sg-grid">
            @foreach ($daftar as $i => $s)
                @php
                    $g = $gayaSimulasi($s->judul, $i);
                    $mapel = $namaMapel($s);
                    $guru = optional($s->guru)->name ?? 'Guru';
                    $baru = $s->updated_at && $s->updated_at->gt(now()->subDays(3));
                @endphp
                <a href="{{ route('siswa.simulasi-guru.show', $s) }}"
                   class="sg-kartu"
                   style="--a: {{ $g['w'][0] }}; --b: {{ $g['w'][1] }}; --i: {{ $i }}"
                   data-mapel="{{ $mapel }}"
                   data-cari="{{ \Illuminate\Support\Str::lower($s->judul . ' ' . $mapel . ' ' . $guru) }}">
                    <div class="sg-art">
                        <span class="sg-orb o1"></span>
                        <span class="sg-orb o2"></span>
                        <span class="sg-ikon" aria-hidden="true">{{ $g['ikon'] }}</span>
                        <span class="sg-label kiri">{{ $mapel }}</span>
                        @if ($baru)
                            <span class="sg-label kanan">✨ Baru</span>
                        @endif
                    </div>
                    <div class="sg-isi">
                        <h3 class="sg-judul">{{ $s->judul }}</h3>
                        <div class="sg-guru">
                            <span class="sg-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($guru, 0, 1)) }}</span>
                            <span>{{ $guru }}</span>
                        </div>
                        <div class="sg-kaki">
                            <span class="sg-waktu">🕒 {{ $s->updated_at ? $s->updated_at->locale('id')->diffForHumans() : '' }}</span>
                            <span class="sg-main">
                                Mulai
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="sg-kosong" id="sg-tak-ada" hidden>
            <p class="e">🔍</p>
            <h3>Tidak ada simulasi yang cocok</h3>
            <p>Coba kata kunci lain, atau pilih "Semua".</p>
        </div>
    @endif
</div>

@if ($daftar->isNotEmpty())
<script>
(function () {
    var kartu = [].slice.call(document.querySelectorAll('.sg-kartu'));
    var chips = [].slice.call(document.querySelectorAll('.sg-chip'));
    var cari = document.getElementById('sg-cari');
    var hitung = document.getElementById('sg-hitung');
    var kosong = document.getElementById('sg-tak-ada');
    var grid = document.getElementById('sg-grid');
    var mapelAktif = '';

    function saring() {
        var q = (cari.value || '').trim().toLowerCase();
        var tampil = 0;
        kartu.forEach(function (k) {
            var cocok = (!mapelAktif || k.dataset.mapel === mapelAktif)
                     && (!q || k.dataset.cari.indexOf(q) !== -1);
            k.style.display = cocok ? '' : 'none';
            if (cocok) tampil++;
        });
        hitung.textContent = (q || mapelAktif) ? tampil + ' dari ' + kartu.length + ' simulasi' : '';
        kosong.hidden = tampil !== 0;
        grid.style.display = tampil === 0 ? 'none' : '';
    }

    chips.forEach(function (c) {
        c.addEventListener('click', function () {
            mapelAktif = c.dataset.mapel;
            chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); });
            saring();
        });
    });
    cari.addEventListener('input', saring);
})();
</script>
@endif
@endsection
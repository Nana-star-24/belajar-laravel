{{-- =========================================================
     PRATINJAU + UBAH KODE + TERBITKAN (guru)
     Data dari SimulasiAiController@guruShow: $simulasi
     Simulasi dijalankan di iframe bersandbox (tanpa allow-same-origin).
     Di layar lebar (lg ke atas) seluruh halaman dibuat setinggi layar:
     pratinjau di kiri, panel ubah di kanan (scroll di dalam panelnya), halaman tidak ikut scroll.
========================================================== --}}
@extends('layouts.app')
@section('title', $simulasi->judul . ' - Simulasi AI')
@section('page-title', 'Simulasi AI')
{{-- banner hijau bawaan layout diganti toast di bawah, supaya tidak menambah tinggi halaman --}}
@section('flash-kustom', '1')

@section('content')
@php
    $terbit = $simulasi->status === 'publish';
    $kelas  = optional(optional($simulasi->pengampu)->kelas)->nama_kelas ?? 'Tanpa kelas';
    $mapel  = optional(optional($simulasi->pengampu)->mapel)->nama_mapel ?? '-';

    // Ikon dipilih dari kata di judul (sama dengan di halaman daftar)
    $ikonKata = [
        'salju' => '❄️', 'hujan' => '🌧️', 'banjir' => '🌊', 'gunung' => '🌋', 'meletus' => '🌋', 'vulkan' => '🌋',
        'mikrotik' => '📡', 'router' => '📡', 'subnet' => '🧮', 'kabel' => '🔌', 'crimp' => '🔌',
        'topologi' => '🌐', 'jaringan' => '🌐', 'firewall' => '🛡️', 'wifi' => '📶', 'server' => '🖥️',
        'dns' => '🧭', 'planet' => '🪐', 'listrik' => '⚡',
    ];
    $ikon = '🧪';
    foreach ($ikonKata as $kata => $emoji) {
        if (str_contains(mb_strtolower($simulasi->judul), $kata)) { $ikon = $emoji; break; }
    }

    // Gaya kolom isian panel kanan
    $kolom = 'w-full rounded-xl border-2 border-slate-200 bg-slate-50/70 px-3 py-2 text-sm font-medium text-slate-800 transition focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100';
@endphp

<style>
    @keyframes shMasuk { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    .sh-masuk { animation: shMasuk .45s ease both; }
    .sh-aksi:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    /* Layar penuh: kotak pratinjau menutupi seluruh layar, ada bar kecil berisi tombol kembali */
    .sh-bar-penuh { display: none; }
    .sh-penuh { position: fixed; inset: 0; z-index: 99999; display: flex; flex-direction: column; background: #0f172a; }
    .sh-penuh .sh-bar-penuh { display: flex; flex: 0 0 auto; align-items: center; gap: 12px; padding: 8px 12px; padding-top: calc(8px + env(safe-area-inset-top, 0px)); color: #fff; background: #1e293b; border-bottom: 1px solid rgba(255,255,255,.1); }
    .sh-penuh iframe { flex: 1 1 auto; width: 100% !important; max-width: none !important; height: auto !important; min-height: 0 !important; border: 0; }
    .sh-kembali { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px 8px 12px; border-radius: 999px; background: #4f46e5; color: #fff; font-size: 14px; font-weight: 800; }
    .sh-kembali:hover { background: #6366f1; }
    .sh-scroll { scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
    @media (prefers-reduced-motion: reduce) { .sh-masuk { animation: none; } }

    /* ---- Kartu konfirmasi hapus simulasi ---- */
    .hs-kunci { overflow: hidden; }
    .hs-modal { position: fixed; inset: 0; z-index: 100000; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .hs-modal[hidden] { display: none; }
    .hs-backdrop { position: absolute; inset: 0; background: rgba(15, 23, 42, .55); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); animation: hsFade .2s ease both; }
    .hs-card { position: relative; width: 100%; max-width: 400px; padding: 28px 24px 22px; text-align: center; background: #fff; border-radius: 20px; box-shadow: 0 25px 60px rgba(15, 23, 42, .35); animation: hsMuncul .25s cubic-bezier(.2, .9, .3, 1.2) both; }
    .hs-ikon { width: 60px; height: 60px; margin: 0 auto 14px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #fef2f2; color: #ef4444; }
    .hs-ikon svg { width: 28px; height: 28px; }
    .hs-card h3 { margin: 0 0 6px; font-size: 18px; font-weight: 800; color: #1e293b; }
    .hs-card p { margin: 0; font-size: 14px; line-height: 1.55; color: #64748b; }
    .hs-nama { margin: 14px 0 0; padding: 9px 12px; border-radius: 12px; background: #f1f5f9; color: #0f172a; font-size: 14px; font-weight: 800; word-break: break-word; }
    .hs-peringatan { margin: 10px 0 0; padding: 9px 12px; border-radius: 12px; background: #fffbeb; color: #92400e; font-size: 12.5px; font-weight: 600; line-height: 1.45; }
    .hs-aksi { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 22px; }
    .hs-aksi button { padding: 11px 12px; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; transition: background .15s ease, transform .15s ease; }
    .hs-batal { border: 1px solid #cbd5e1; background: #fff; color: #334155; }
    .hs-batal:hover { background: #f8fafc; }
    .hs-hapus { border: 0; background: #ef4444; color: #fff; }
    .hs-hapus:hover { background: #dc2626; }
    .hs-aksi button:active { transform: scale(.97); }
    .hs-aksi button:disabled { opacity: .7; cursor: wait; }
    .hs-aksi button:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    @keyframes hsFade { from { opacity: 0; } to { opacity: 1; } }
    @keyframes hsMuncul { from { opacity: 0; transform: translateY(12px) scale(.94); } to { opacity: 1; transform: none; } }
    @media (prefers-reduced-motion: reduce) { .hs-backdrop, .hs-card { animation: none; } }
</style>

{{-- ===== Toast pesan (menggantikan banner di atas halaman) ===== --}}
@if (session('success') || session('error'))
    @php $galat = (bool) session('error'); @endphp
    <div id="toast" role="status"
         class="fixed right-4 top-24 z-40 flex max-w-sm items-start gap-3 rounded-2xl border-2 bg-white px-4 py-3 shadow-2xl transition duration-300 sm:right-8
                {{ $galat ? 'border-rose-200 shadow-rose-200/60' : 'border-emerald-200 shadow-emerald-200/60' }}">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-lg text-white {{ $galat ? 'bg-gradient-to-br from-rose-400 to-pink-500' : 'bg-gradient-to-br from-emerald-400 to-teal-500' }}" aria-hidden="true">{{ $galat ? '⚠️' : '✅' }}</span>
        <p class="pt-1 text-sm font-bold leading-snug {{ $galat ? 'text-rose-700' : 'text-emerald-800' }}">{{ session('error') ?: session('success') }}</p>
        <button type="button" id="toast-tutup" aria-label="Tutup pesan" class="sh-aksi -mr-1 shrink-0 rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
@endif

<div id="layar" class="mx-auto flex max-w-7xl flex-col gap-3 rounded-[32px] border border-white bg-gradient-to-br from-sky-50 via-blue-50 to-indigo-100/80 p-3 shadow-[0_30px_80px_-30px_rgba(59,130,246,.35)] lg:h-[calc(100dvh-13rem)] lg:min-h-[34rem]">

    {{-- ===== Header: judul + status + tombol terbitkan ===== --}}
    <header class="sh-masuk relative isolate shrink-0 overflow-hidden rounded-[22px] bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 px-4 py-3 text-white shadow-xl shadow-indigo-500/30 md:px-5">
        <span class="pointer-events-none absolute -top-16 -right-10 h-56 w-56 rounded-full bg-white/15 blur-3xl"></span>
        <span class="pointer-events-none absolute right-24 top-3 h-32 w-32 rounded-full border-[14px] border-white/10"></span>

        <div class="relative flex flex-wrap items-center gap-x-4 gap-y-3">
            <a href="{{ route('guru.simulasi-ai.index') }}" title="Semua simulasi" aria-label="Kembali ke semua simulasi"
               class="sh-aksi flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/15 ring-1 ring-white/25 transition hover:bg-white/25">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>

            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/20 text-2xl shadow-lg ring-1 ring-white/30 backdrop-blur" aria-hidden="true">{{ $ikon }}</span>

            <div class="min-w-0 flex-1 basis-56">
                <h2 class="truncate text-xl font-black leading-tight tracking-tight md:text-2xl" title="{{ $simulasi->judul }}">{{ $simulasi->judul }}</h2>
                <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs font-bold">
                    <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-0.5 ring-1 ring-white/25"><span aria-hidden="true">👥</span>{{ $kelas }}</span>
                    <span class="inline-flex min-w-0 items-center gap-1 rounded-full bg-white/15 px-2.5 py-0.5 ring-1 ring-white/25"><span aria-hidden="true">📖</span><span class="truncate">{{ $mapel }}</span></span>
                </div>
            </div>

            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-extrabold ring-1
                         {{ $terbit ? 'bg-emerald-300/25 text-emerald-50 ring-emerald-200/40' : 'bg-amber-300/25 text-amber-50 ring-amber-200/40' }}">
                <span class="h-2 w-2 rounded-full {{ $terbit ? 'bg-emerald-300' : 'bg-amber-300' }}"></span>
                {{ $terbit ? 'Terbit untuk siswa' : 'Draft (siswa belum bisa melihat)' }}
            </span>

            <form id="form-terbit" method="POST" action="{{ route('guru.simulasi-ai.terbitkan', $simulasi) }}" class="shrink-0">
                @csrf
                <button type="submit"
                        class="sh-aksi inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-extrabold transition hover:-translate-y-0.5
                               {{ $terbit
                                    ? 'bg-white/15 text-white ring-1 ring-white/30 hover:bg-white/25'
                                    : 'bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-lg shadow-emerald-900/30' }}">
                    {{ $terbit ? 'Tarik kembali jadi draft' : '🚀 Terbitkan' }}
                </button>
            </form>
        </div>
    </header>

    {{-- ===== Isi: pratinjau (kiri) + panel ubah (kanan) ===== --}}
    <div class="grid min-h-0 flex-1 gap-3 lg:grid-cols-[minmax(0,1fr)_300px] lg:grid-rows-[minmax(0,1fr)] xl:grid-cols-[minmax(0,1fr)_360px]">

        {{-- Pratinjau --}}
        <section class="sh-masuk flex min-h-0 flex-col overflow-hidden rounded-[22px] border border-white bg-white/90 shadow-lg shadow-blue-200/50" style="animation-delay: 60ms">
            <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/80 px-4 py-2">
                <div class="flex items-center gap-3">
                    <span class="hidden items-center gap-1.5 sm:flex" aria-hidden="true">
                        <span class="h-3 w-3 rounded-full bg-rose-400"></span>
                        <span class="h-3 w-3 rounded-full bg-amber-400"></span>
                        <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
                    </span>
                    <p class="text-sm font-bold text-slate-600">Pratinjau seperti yang dilihat siswa</p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" id="muat-ulang" title="Muat ulang pratinjau" aria-label="Muat ulang pratinjau"
                            class="sh-aksi flex h-8 w-8 items-center justify-center rounded-full bg-slate-200/70 text-slate-500 transition hover:bg-indigo-100 hover:text-indigo-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.6 15a8 8 0 0014.1 2M18.4 9A8 8 0 004.3 7"/></svg>
                    </button>
                    <button type="button" id="layar-penuh"
                            class="sh-aksi inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-extrabold text-indigo-700 transition hover:bg-indigo-100">
                        Layar penuh
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </button>
                </div>
            </div>

            <div id="kotak-sim" class="flex min-h-0 flex-1 justify-center bg-slate-100" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 16px 16px;">
                <div class="sh-bar-penuh">
                    <button type="button" id="kembali-penuh" class="sh-kembali sh-aksi" aria-label="Kembali dari layar penuh">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Kembali
                    </button>
                    <span style="min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:14px;font-weight:700;opacity:.85">{{ $simulasi->judul }}</span>
                </div>
                <iframe id="pratinjau"
                        src="{{ route('guru.simulasi-ai.tampil', $simulasi) }}?v={{ $simulasi->updated_at->timestamp }}"
                        sandbox="allow-scripts" referrerpolicy="no-referrer"
                        title="{{ $simulasi->judul }}"
                        class="h-[65vh] min-h-[420px] w-full max-w-full bg-white transition-[width] duration-300 lg:h-full lg:min-h-0"></iframe>
            </div>
        </section>

        {{-- Panel kanan --}}
        <aside class="sh-masuk flex min-h-0 flex-col overflow-hidden rounded-[22px] border border-white bg-white/90 shadow-lg shadow-blue-200/50" style="animation-delay: 120ms">

            <div class="flex shrink-0 items-start gap-3 border-b px-4 py-3 {{ $terbit ? 'border-emerald-100 bg-emerald-50 text-emerald-800' : 'border-amber-100 bg-amber-50 text-amber-800' }}">
                <span class="text-xl" aria-hidden="true">{{ $terbit ? '🚀' : '🧪' }}</span>
                <p class="text-sm font-semibold leading-snug">
                    {{ $terbit
                        ? 'Siswa kelas ini bisa membukanya di menu Simulasi > Dari Guru.'
                        : 'Coba dulu simulasinya. Kalau sudah pas, terbitkan supaya muncul di menu siswa.' }}
                </p>
            </div>

            <form id="form-ubah" method="POST" action="{{ route('guru.simulasi-ai.update', $simulasi) }}"
                  class="sh-scroll flex min-h-0 flex-1 flex-col gap-3 p-4 lg:overflow-y-auto">
                @csrf @method('PUT')

                <div class="flex items-center justify-between gap-2">
                    <h3 class="flex items-center gap-2 text-lg font-black text-slate-900">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-100 text-base" aria-hidden="true">✏️</span>
                        Ubah judul / kode
                    </h3>
                    <span id="ada-ubah" class="hidden shrink-0 items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-extrabold text-amber-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Belum disimpan
                    </span>
                </div>
                <p class="-mt-1 text-xs leading-snug text-slate-500">Ada yang kurang pas? Minta AI memperbaikinya di chat yang sama, lalu tempel kode terbarunya di sini.</p>

                <label class="block">
                    <span class="mb-1 flex items-center gap-1.5 text-sm font-extrabold text-slate-800"><span aria-hidden="true">🏷️</span>Judul</span>
                    <input type="text" name="judul" id="judul-ubah" value="{{ old('judul', $simulasi->judul) }}" required maxlength="120" class="{{ $kolom }}">
                </label>

                <label class="block">
                    <span class="mb-1 flex items-center gap-1.5 text-sm font-extrabold text-slate-800"><span aria-hidden="true">📚</span>Materi <span class="font-medium text-slate-400">(opsional)</span></span>
                    <textarea name="materi_teks" id="materi-ubah" rows="3" maxlength="20000" class="{{ $kolom }} resize-none lg:max-h-28">{{ old('materi_teks', $simulasi->materi_teks) }}</textarea>
                </label>

                <label class="flex min-h-[10rem] flex-1 flex-col">
                    <span class="mb-1 flex items-center gap-1.5 text-sm font-extrabold text-slate-800"><span aria-hidden="true">🧩</span>Kode HTML</span>
                    <textarea name="html" id="html-ubah" rows="8" required spellcheck="false"
                              class="{{ $kolom }} min-h-0 flex-1 resize-none font-mono text-[12px] leading-relaxed">{{ old('html', $simulasi->html) }}</textarea>
                </label>

                <button type="submit"
                        class="sh-aksi inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-full bg-gradient-to-br from-blue-600 to-violet-600 px-5 py-2.5 text-sm font-extrabold text-white shadow-lg shadow-indigo-500/30 transition hover:-translate-y-0.5">
                    <span aria-hidden="true">💾</span> Simpan perubahan
                </button>
            </form>

            <form method="POST" action="{{ route('guru.simulasi-ai.destroy', $simulasi) }}"
                  id="form-hapus-simulasi"
                  class="shrink-0 border-t border-slate-100 px-4 py-1.5 text-center">
                @csrf @method('DELETE')
                <button type="submit" id="tombol-hapus-simulasi" class="sh-aksi rounded-lg px-3 py-1.5 text-xs font-extrabold text-rose-500 transition hover:bg-rose-50 hover:text-rose-700">🗑️ Hapus simulasi</button>
            </form>
        </aside>
    </div>
</div>

<script>
(function () {
    var layar = document.getElementById('layar');
    if (!layar) return;

    // ---- Tinggi halaman: pas satu layar di layar lebar (tanpa scroll halaman) ----
    function ukur() {
        layar.style.height = '';
        if (window.innerWidth < 1024) return;
        var atas = layar.getBoundingClientRect().top + window.pageYOffset;
        var footer = document.querySelector('footer');
        var main = layar.closest('main');
        var bawahMain = main ? (parseFloat(getComputedStyle(main).paddingBottom) || 0) : 0;
        var h = window.innerHeight - atas - (footer ? footer.offsetHeight : 0) - bawahMain - 1;
        layar.style.height = Math.max(Math.floor(h), 544) + 'px';
    }
    ukur();
    window.addEventListener('resize', ukur);
    window.addEventListener('load', ukur);

    // ---- Pratinjau: muat ulang + layar penuh ----
    var ifr = document.getElementById('pratinjau');
    var kotak = document.getElementById('kotak-sim');
    var penuh = false;

    // Beri tahu simulasi (di dalam iframe) bahwa tampilan sedang layar penuh,
    // supaya ia memakai seluruh lebar layar, tidak berhenti di tengah.
    function kirimPenuh(aktif) {
        try { ifr.contentWindow.postMessage({ shLayarPenuh: aktif }, '*'); } catch (x) {}
    }
    function bukaPenuh() {
        penuh = true;
        kotak.classList.add('sh-penuh');
        kirimPenuh(true);
        document.documentElement.style.overflow = 'hidden';
        var minta = kotak.requestFullscreen || kotak.webkitRequestFullscreen;
        if (minta) { try { var r = minta.call(kotak); if (r && r.catch) r.catch(function () {}); } catch (x) {} }
    }
    function tutupPenuh() {
        if (!penuh) return;
        penuh = false;
        kotak.classList.remove('sh-penuh');
        kirimPenuh(false);
        document.documentElement.style.overflow = '';
        var keluar = document.exitFullscreen || document.webkitExitFullscreen;
        if (keluar && (document.fullscreenElement || document.webkitFullscreenElement)) {
            try { var r = keluar.call(document); if (r && r.catch) r.catch(function () {}); } catch (x) {}
        }
        ukur();
    }
    document.getElementById('layar-penuh').addEventListener('click', bukaPenuh);
    document.getElementById('kembali-penuh').addEventListener('click', tutupPenuh);
    // Esc di mode layar penuh bawaan browser ikut menutup tampilan ini
    ['fullscreenchange', 'webkitfullscreenchange'].forEach(function (n) {
        document.addEventListener(n, function () {
            if (penuh && !(document.fullscreenElement || document.webkitFullscreenElement)) tutupPenuh();
        });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupPenuh(); });

    document.getElementById('muat-ulang').addEventListener('click', function () {
        var u = ifr.src;
        ifr.src = 'about:blank';
        setTimeout(function () { ifr.src = u; }, 40);
    });

    // ---- Penanda "belum disimpan" + pengaman saat terbitkan ----
    var kolom = ['judul-ubah', 'materi-ubah', 'html-ubah'].map(function (id) { return document.getElementById(id); });
    var awal = kolom.map(function (k) { return k.value; });
    var badge = document.getElementById('ada-ubah');
    function berubah() { return kolom.some(function (k, i) { return k.value !== awal[i]; }); }
    function tandai() {
        var b = berubah();
        badge.classList.toggle('hidden', !b);
        badge.classList.toggle('inline-flex', b);
    }
    kolom.forEach(function (k) { k.addEventListener('input', tandai); });
    document.getElementById('form-ubah').addEventListener('submit', function () { awal = kolom.map(function (k) { return k.value; }); });

    document.getElementById('form-terbit').addEventListener('submit', function (e) {
        if (berubah() && !confirm('Ada perubahan yang belum disimpan. Yang diterbitkan/ditarik adalah versi yang sudah tersimpan. Lanjutkan?')) {
            e.preventDefault();
        }
    });

    // ---- Toast pesan ----
    var toast = document.getElementById('toast');
    if (toast) {
        function tutup() {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-8px)';
            setTimeout(function () { toast.remove(); ukur(); }, 320);
        }
        document.getElementById('toast-tutup').addEventListener('click', tutup);
        setTimeout(tutup, 6000);
    }
})();
</script>

{{-- KARTU KONFIRMASI HAPUS SIMULASI --}}
<div id="hs-modal" class="hs-modal" hidden>
    <div class="hs-backdrop" data-hs-tutup></div>

    <div class="hs-card" role="alertdialog" aria-modal="true" aria-labelledby="hs-judul" aria-describedby="hs-isi">
        <div class="hs-ikon" aria-hidden="true">
            <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                <path d="M10 11v6"></path>
                <path d="M14 11v6"></path>
                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
            </svg>
        </div>

        <h3 id="hs-judul">Hapus simulasi ini?</h3>
        <p id="hs-isi">Simulasi akan dihapus permanen dan tidak bisa dikembalikan.</p>

        <div class="hs-nama">{{ $ikon }} {{ $simulasi->judul }}</div>

        @if ($terbit)
            <div class="hs-peringatan">
                Simulasi ini sedang diterbitkan. Setelah dihapus, siswa tidak bisa membukanya lagi.
            </div>
        @endif

        <div class="hs-aksi">
            <button type="button" class="hs-batal" data-hs-tutup>Batal</button>
            <button type="button" class="hs-hapus" id="hs-ya">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
(function () {
    var form  = document.getElementById('form-hapus-simulasi');
    var modal = document.getElementById('hs-modal');
    if (!form || !modal) return;

    var batal = modal.querySelector('.hs-batal');
    var ya    = document.getElementById('hs-ya');
    var pemicu = null;
    var sedangHapus = false;

    function buka() {
        pemicu = document.activeElement;
        modal.hidden = false;
        document.documentElement.classList.add('hs-kunci');
        batal.focus(); // fokus awal di "Batal" supaya Enter tidak langsung menghapus
    }

    function tutup() {
        if (sedangHapus) return;
        modal.hidden = true;
        document.documentElement.classList.remove('hs-kunci');
        if (pemicu && pemicu.focus) pemicu.focus();
    }

    // Tombol "Hapus simulasi" membuka kartu, bukan langsung menghapus
    form.addEventListener('submit', function (e) {
        if (sedangHapus) return;
        e.preventDefault();
        buka();
    });

    // "Ya, Hapus": kirim form (form.submit() tidak memicu event submit lagi)
    ya.addEventListener('click', function () {
        if (sedangHapus) return;
        sedangHapus = true;
        ya.disabled = true;
        batal.disabled = true;
        ya.textContent = 'Menghapus...';
        form.submit();
    });

    // Batal / klik latar gelap
    modal.addEventListener('click', function (e) {
        if (e.target.closest('[data-hs-tutup]')) tutup();
    });

    // Esc menutup; Tab berputar di antara dua tombol
    document.addEventListener('keydown', function (e) {
        if (modal.hidden) return;

        if (e.key === 'Escape') {
            tutup();
        } else if (e.key === 'Tab') {
            if (e.shiftKey && document.activeElement === batal) {
                e.preventDefault();
                ya.focus();
            } else if (!e.shiftKey && document.activeElement === ya) {
                e.preventDefault();
                batal.focus();
            }
        }
    });

    // Tombol Kembali di browser: pulihkan keadaan awal
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        sedangHapus = false;
        ya.disabled = false;
        batal.disabled = false;
        ya.textContent = 'Ya, Hapus';
        modal.hidden = true;
        document.documentElement.classList.remove('hs-kunci');
    });
})();
</script>
@endsection
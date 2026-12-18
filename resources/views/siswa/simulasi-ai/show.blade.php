{{-- Satu simulasi buatan guru. Data: $simulasi. Dijalankan di iframe bersandbox. --}}
@extends('layouts.app')
@section('title', $simulasi->judul . ' - Konekta')
@section('page-title', 'Simulasi')

@section('content')
@include('siswa.simulasi._tab')

<style>
    /* Layar penuh: kotak simulasi menutupi seluruh layar, ada bar kecil berisi tombol kembali */
    .sh-bar-penuh { display: none; }
    .sh-penuh { position: fixed; inset: 0; z-index: 99999; display: flex; flex-direction: column; background: #0f172a; border-radius: 0 !important; border: 0 !important; }
    .sh-penuh .sh-bar-penuh { display: flex; flex: 0 0 auto; align-items: center; gap: 12px; padding: 8px 12px; padding-top: calc(8px + env(safe-area-inset-top, 0px)); color: #fff; background: #1e293b; border-bottom: 1px solid rgba(255,255,255,.1); }
    .sh-penuh iframe { flex: 1 1 auto; width: 100% !important; height: auto !important; min-height: 0 !important; border: 0; }
    .sh-kembali { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px 8px 12px; border-radius: 999px; background: #4f46e5; color: #fff; font-size: 14px; font-weight: 800; }
    .sh-kembali:hover { background: #6366f1; }
</style>

<div class="max-w-7xl mx-auto space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="min-w-0">
            <h2 class="text-xl font-bold text-slate-800 truncate">{{ $simulasi->judul }}</h2>
            <p class="text-xs text-slate-500">
                {{ optional(optional($simulasi->pengampu)->mapel)->nama_mapel ?? '-' }}
                · dibuat oleh {{ optional($simulasi->guru)->name }}
            </p>
        </div>
        <button type="button" id="layar-penuh"
                class="text-xs font-semibold px-3 py-1.5 rounded-full border border-slate-200 bg-white text-slate-600 hover:border-indigo-300 hover:text-[#16305e]">
            Layar penuh ↗
        </button>
    </div>

    <div id="kotak-sim" class="bg-white rounded-[22px] border border-slate-100 shadow-sm overflow-hidden">
        <div class="sh-bar-penuh">
            <button type="button" id="kembali-penuh" class="sh-kembali" aria-label="Kembali dari layar penuh">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </button>
            <span style="min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:14px;font-weight:700;opacity:.85">{{ $simulasi->judul }}</span>
        </div>
        <iframe id="pratinjau"
                src="{{ route('siswa.simulasi-guru.tampil', $simulasi) }}?v={{ $simulasi->updated_at->timestamp }}"
                sandbox="allow-scripts" referrerpolicy="no-referrer"
                title="{{ $simulasi->judul }}"
                class="w-full h-[78vh] min-h-[520px] bg-white"></iframe>
    </div>
</div>

<script>
(function () {
    var kotak = document.getElementById('kotak-sim');
    var ifr = document.getElementById('pratinjau');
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
})();
</script>
@endsection
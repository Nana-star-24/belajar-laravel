{{-- =========================================================
     TAMBAH SIMULASI (guru)
     Alur: 1) tulis topik -> 2) salin prompt ke chat AI (Claude/ChatGPT/Gemini)
           3) tempel kode HTML hasilnya di sini -> simpan sebagai draft.
     Data dari SimulasiAiController@guruCreate:
       $pengampuList
     Tampilan disamakan dengan halaman Topologi, Crimping, dan Perakitan PC.
========================================================== --}}
@extends('layouts.app')
@section('title', 'Tambah Simulasi - Konekta')
@section('page-title', 'Tambah Simulasi')

@section('content')
@include('guru.simulasi._tabs', ['lebar' => 'max-w-4xl'])
@php
    // Gaya kolom isian (dipakai berulang). Sengaja ada border-2: tanpa class border, kolom tampak tanpa garis tepi.
    $input = 'w-full rounded-2xl border-2 border-slate-200 bg-slate-50/70 px-4 py-3 text-base font-medium text-slate-800 placeholder:font-normal placeholder:text-slate-400 transition focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100';

    // Tiga langkah: [nama pendek, gradasi]
    $langkah = [
        ['Tentukan topik', 'from-sky-400 to-blue-500'],
        ['Salin prompt',   'from-violet-400 to-indigo-500'],
        ['Tempel kode',    'from-emerald-400 to-teal-500'],
    ];

    // Contoh topik yang bisa diklik: [ikon, nama, isi lengkap]
    $ide = [
        ['📡', 'MikroTik',       'Simulasi MikroTik: siswa mengetik perintah untuk mengatur IP address lalu melihat hasilnya di topologi.'],
        ['🧮', 'Subnetting',     'Latihan subnetting: siswa menghitung network, broadcast, dan jumlah host dari sebuah IP address dan prefix, lalu jawabannya dicek.'],
        ['🌋', 'Gunung meletus', 'Simulasi gunung meletus: siswa mengatur tekanan magma lalu melihat tahap-tahap erupsinya.'],
    ];
@endphp

<style>
    @keyframes crMasuk { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    .cr-masuk { animation: crMasuk .5s ease both; }

    /* ---- penanda langkah: dipakai di hero (.cr-step) dan di tiap kartu (.cr-kartu) ---- */
    .cr-cek { display: none; }
    .cr-step[data-state="done"] .cr-cek, .cr-kartu[data-state="done"] .cr-cek { display: inline; }
    .cr-step[data-state="done"] .cr-no,  .cr-kartu[data-state="done"] .cr-no  { display: none; }

    .cr-bulat { display: flex; width: 2.25rem; height: 2.25rem; align-items: center; justify-content: center; flex-shrink: 0;
                border-radius: 9999px; font-weight: 900; color: #fff; background: rgba(255,255,255,.18);
                border: 2px solid rgba(255,255,255,.35); transition: all .3s ease; }
    .cr-step { color: rgba(255,255,255,.75); }
    .cr-step[data-state="now"]  { color: #fff; }
    .cr-step[data-state="now"] .cr-bulat  { background: #fff; color: #4338ca; border-color: #fff; box-shadow: 0 0 0 4px rgba(255,255,255,.25); }
    .cr-step[data-state="done"] { color: #fff; }
    .cr-step[data-state="done"] .cr-bulat { background: #34d399; color: #064e3b; border-color: #34d399; }
    .cr-garis { background: rgba(255,255,255,.25); transition: background .3s ease; }
    .cr-garis[data-isi="true"] { background: #34d399; }

    .cr-kartu[data-state="done"] .cr-badge { background-image: linear-gradient(135deg, #34d399, #14b8a6); }
    .cr-kartu[data-state="done"] { border-color: #a7f3d0; }

    .cr-step:focus-visible, .cr-ide:focus-visible, .cr-aksi:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    @media (prefers-reduced-motion: reduce) { .cr-masuk { animation: none; } .cr-bulat, .cr-garis { transition: none; } }
</style>

<div class="relative mx-auto max-w-4xl overflow-hidden rounded-[32px] border border-white bg-gradient-to-br from-sky-50 via-blue-50 to-indigo-100/80 p-3 sm:p-5 lg:p-6 shadow-[0_30px_80px_-30px_rgba(59,130,246,.35)]">
    <div class="relative space-y-5">

        {{-- ===== Header + penanda langkah ===== --}}
        <section class="cr-masuk relative isolate overflow-hidden rounded-[26px] bg-gradient-to-br from-blue-600 via-indigo-600 to-violet-700 p-5 text-white shadow-xl shadow-indigo-500/30 md:p-7">
            <span class="pointer-events-none absolute -top-20 -right-12 h-72 w-72 rounded-full bg-white/15 blur-3xl"></span>
            <span class="pointer-events-none absolute right-8 top-6 h-44 w-44 rounded-full border-[20px] border-white/10"></span>
            <span class="pointer-events-none absolute -bottom-16 left-1/3 h-40 w-40 rounded-full bg-fuchsia-400/20 blur-3xl"></span>

            <div class="relative flex items-start gap-4">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/20 text-3xl shadow-lg ring-1 ring-white/30 backdrop-blur" aria-hidden="true">🧪</span>
                <div>
                    <h2 class="text-3xl font-black leading-tight tracking-tight md:text-4xl">Tambah simulasi baru</h2>
                    <p class="mt-2 max-w-2xl text-base font-medium leading-relaxed text-blue-50 md:text-lg">
                        Tulis topiknya, minta AI membuatkan kodenya, lalu simpan. Simulasi tetap draft sampai kamu menerbitkannya ke kelas.
                    </p>
                </div>
            </div>

            @if ($pengampuList->isNotEmpty())
                <ol class="relative mt-6 flex items-center gap-2 text-sm font-bold sm:gap-3" aria-label="Langkah membuat simulasi">
                    @foreach ($langkah as $i => $l)
                        <li class="flex items-center gap-2 sm:gap-3 {{ $loop->last ? '' : 'flex-1' }}">
                            <a href="#langkah-{{ $i + 1 }}" data-step="{{ $i + 1 }}" data-state="{{ $i === 0 ? 'now' : 'todo' }}"
                               class="cr-step flex shrink-0 items-center gap-2.5 rounded-full">
                                <span class="cr-bulat"><span class="cr-no">{{ $i + 1 }}</span><span class="cr-cek" aria-hidden="true">✓</span></span>
                                <span class="hidden sm:inline">{{ $l[0] }}</span>
                            </a>
                            @unless ($loop->last)
                                <span class="cr-garis h-1 flex-1 rounded-full" data-garis="{{ $i + 1 }}"></span>
                            @endunless
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        @if ($errors->any())
            <div class="cr-masuk flex items-start gap-3 rounded-[22px] border-2 border-rose-200 bg-rose-50 px-5 py-4 text-rose-700" role="alert">
                <span class="text-2xl" aria-hidden="true">⚠️</span>
                <div class="text-base font-semibold leading-relaxed">
                    @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            </div>
        @endif

        @if ($pengampuList->isEmpty())

            <section class="cr-masuk rounded-[24px] border-2 border-dashed border-indigo-200 bg-white/70 px-6 py-14 text-center">
                <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-amber-400 to-orange-500 text-5xl shadow-lg ring-4 ring-white/70" aria-hidden="true">🏫</span>
                <h3 class="mt-5 text-2xl font-black text-slate-900">Kamu belum mengampu kelas apa pun</h3>
                <p class="mx-auto mt-1 max-w-md text-base font-medium text-slate-500">Buat atau gabung ke sebuah kelas dulu, supaya simulasinya bisa diterbitkan ke siswa.</p>
                <a href="{{ route('guru.kelas.index') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-full bg-gradient-to-br from-blue-600 to-violet-600 px-6 py-3 text-base font-extrabold text-white shadow-lg shadow-indigo-500/30 transition hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-indigo-300">
                    Ke Kelola Kelas
                </a>
            </section>

        @else

        <form method="POST" action="{{ route('guru.simulasi-ai.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="catatan" id="catatan" value="{{ old('catatan') }}">

            {{-- ============ LANGKAH 1 ============ --}}
            <section id="langkah-1" data-state="now"
                     class="cr-kartu cr-masuk scroll-mt-6 rounded-[24px] border border-white bg-white/90 p-5 shadow-lg shadow-blue-200/50 transition-colors md:p-7">
                <header class="flex items-start gap-4">
                    <span class="cr-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $langkah[0][1] }} text-xl font-black text-white shadow-lg ring-4 ring-white/70">
                        <span class="cr-no">1</span><span class="cr-cek" aria-hidden="true">✓</span>
                    </span>
                    <div>
                        <h2 class="text-2xl font-black leading-tight text-slate-900">Tentukan kelas dan topiknya</h2>
                        <p class="mt-1 text-base text-slate-500">Prompt di Langkah 2 akan tersusun otomatis dari isian ini.</p>
                    </div>
                </header>

                <div class="mt-6 space-y-6">
                    <div>
                        <label for="pilih-pengampu" class="mb-2 flex items-center gap-2 text-base font-extrabold text-slate-800">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-100 text-base" aria-hidden="true">🏫</span>
                            Kelas &amp; mata pelajaran
                        </label>
                        <div class="relative">
                            <select name="pengampu_id" id="pilih-pengampu" required class="{{ $input }} cursor-pointer appearance-none pr-12">
                                <option value="">Pilih…</option>
                                @foreach ($pengampuList as $p)
                                    <option value="{{ $p->id }}" @selected(old('pengampu_id') == $p->id)>
                                        {{ optional($p->kelas)->nama_kelas }} · {{ optional($p->mapel)->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-4 top-1/2 h-5 w-5 -translate-y-1/2 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-end justify-between gap-3">
                            <label for="topik" class="flex items-center gap-2 text-base font-extrabold text-slate-800">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 text-base" aria-hidden="true">💡</span>
                                Simulasi apa yang kamu mau?
                            </label>
                            <span id="topik-hitung" class="shrink-0 text-xs font-bold tabular-nums text-slate-400">0/600</span>
                        </div>
                        <textarea id="topik" rows="3" maxlength="600" class="{{ $input }} resize-y"
                                  placeholder="Contoh: Simulasi MikroTik, siswa mengetik perintah untuk mengatur IP address lalu melihat hasilnya di topologi."></textarea>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="text-sm font-semibold text-slate-500">Butuh ide? Klik salah satu:</span>
                            @foreach ($ide as $d)
                                <button type="button" data-isi="{{ $d[2] }}"
                                        class="cr-ide inline-flex items-center gap-1.5 rounded-full border-2 border-indigo-100 bg-indigo-50 px-3.5 py-1.5 text-sm font-bold text-indigo-700 transition hover:border-indigo-300 hover:bg-indigo-100">
                                    <span aria-hidden="true">{{ $d[0] }}</span>{{ $d[1] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-end justify-between gap-3">
                            <label for="materi-teks" class="flex flex-wrap items-center gap-x-2 text-base font-extrabold text-slate-800">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-base" aria-hidden="true">📚</span>
                                Materi
                                <span class="text-sm font-medium text-slate-400">(opsional, tulis atau tempel bebas)</span>
                            </label>
                            <span id="materi-hitung" class="shrink-0 text-xs font-bold tabular-nums text-slate-400">0/20.000</span>
                        </div>
                        <textarea name="materi_teks" id="materi-teks" rows="6" maxlength="20000" class="{{ $input }} resize-y"
                                  placeholder="Tulis materi yang ingin dijadikan acuan simulasi: definisi, langkah-langkah, istilah penting, contoh, atau apa pun. Boleh juga dikosongkan.">{{ old('materi_teks') }}</textarea>
                        <p class="mt-2 text-sm text-slate-500">Isi materi ini ikut dimasukkan ke prompt di Langkah 2, jadi AI mengikuti istilah dan urutan yang kamu tulis.</p>
                    </div>
                </div>
            </section>

            {{-- ============ LANGKAH 2 ============ --}}
            <section id="langkah-2" data-state="todo"
                     class="cr-kartu cr-masuk scroll-mt-6 rounded-[24px] border border-white bg-white/90 p-5 shadow-lg shadow-blue-200/50 transition-colors md:p-7" style="animation-delay: 80ms">
                <header class="flex items-start gap-4">
                    <span class="cr-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $langkah[1][1] }} text-xl font-black text-white shadow-lg ring-4 ring-white/70">
                        <span class="cr-no">2</span><span class="cr-cek" aria-hidden="true">✓</span>
                    </span>
                    <div>
                        <h2 class="text-2xl font-black leading-tight text-slate-900">Salin prompt ini ke chat AI</h2>
                        <p class="mt-1 text-base text-slate-500">Buka Claude, ChatGPT, atau Gemini (akun gratis juga bisa), tempel prompt di bawah, lalu salin seluruh kode HTML yang diberikan.</p>
                    </div>
                </header>

                <div class="mt-6 space-y-4">
                    <div class="overflow-hidden rounded-2xl border-2 border-slate-800 bg-slate-900 shadow-lg shadow-slate-900/20">
                        <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-slate-800 px-4 py-2.5">
                            <div class="flex items-center gap-2" aria-hidden="true">
                                <span class="h-3 w-3 rounded-full bg-rose-400"></span>
                                <span class="h-3 w-3 rounded-full bg-amber-400"></span>
                                <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-300">
                                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                Otomatis mengikuti isian Langkah 1
                            </span>
                        </div>
                        <textarea id="prompt-siap" rows="18" aria-label="Prompt siap salin"
                                  class="block w-full resize-y border-0 bg-transparent px-4 py-3 font-mono text-[13px] leading-relaxed text-emerald-100 focus:outline-none"></textarea>
                    </div>

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-wrap items-center gap-3">
                            <button type="button" id="salin"
                                    class="cr-aksi inline-flex items-center gap-2 rounded-full bg-gradient-to-br from-violet-600 to-indigo-600 px-6 py-3 text-base font-extrabold text-white shadow-lg shadow-indigo-500/30 transition hover:-translate-y-0.5 active:translate-y-0">
                                <span aria-hidden="true" id="salin-ikon">📋</span>
                                <span id="salin-label">Salin prompt</span>
                            </button>
                            <span id="salin-ket" role="status" class="hidden text-sm font-bold text-emerald-600">Tersalin! Tinggal tempel di chat AI.</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-semibold text-slate-500">Buka:</span>
                            <a href="https://claude.ai" target="_blank" rel="noopener noreferrer"
                               class="cr-aksi rounded-full bg-gradient-to-br from-amber-400 to-orange-500 px-3.5 py-1.5 text-sm font-extrabold text-white shadow-sm transition hover:-translate-y-0.5">Claude</a>
                            <a href="https://chatgpt.com" target="_blank" rel="noopener noreferrer"
                               class="cr-aksi rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 px-3.5 py-1.5 text-sm font-extrabold text-white shadow-sm transition hover:-translate-y-0.5">ChatGPT</a>
                            <a href="https://gemini.google.com" target="_blank" rel="noopener noreferrer"
                               class="cr-aksi rounded-full bg-gradient-to-br from-sky-400 to-indigo-500 px-3.5 py-1.5 text-sm font-extrabold text-white shadow-sm transition hover:-translate-y-0.5">Gemini</a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ============ LANGKAH 3 ============ --}}
            <section id="langkah-3" data-state="todo"
                     class="cr-kartu cr-masuk scroll-mt-6 rounded-[24px] border border-white bg-white/90 p-5 shadow-lg shadow-blue-200/50 transition-colors md:p-7" style="animation-delay: 160ms">
                <header class="flex items-start gap-4">
                    <span class="cr-badge flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $langkah[2][1] }} text-xl font-black text-white shadow-lg ring-4 ring-white/70">
                        <span class="cr-no">3</span><span class="cr-cek" aria-hidden="true">✓</span>
                    </span>
                    <div>
                        <h2 class="text-2xl font-black leading-tight text-slate-900">Tempel kode hasilnya</h2>
                        <p class="mt-1 text-base text-slate-500">Setelah disimpan, simulasi masih draft. Kamu bisa mencobanya dulu sebelum diterbitkan ke siswa.</p>
                    </div>
                </header>

                <div class="mt-6 space-y-6">
                    <div>
                        <label for="judul" class="mb-2 flex items-center gap-2 text-base font-extrabold text-slate-800">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-pink-100 text-base" aria-hidden="true">🏷️</span>
                            Judul simulasi
                        </label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required maxlength="120"
                               placeholder="Contoh: Simulasi MikroTik: Atur IP Address" class="{{ $input }}">
                    </div>

                    <div>
                        <label for="kode-html" class="mb-2 flex items-center gap-2 text-base font-extrabold text-slate-800">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-100 text-base" aria-hidden="true">🧩</span>
                            Kode HTML dari AI
                        </label>
                        <textarea name="html" id="kode-html" rows="10" required spellcheck="false"
                                  placeholder="Tempel di sini, mulai dari &lt;!DOCTYPE html&gt; sampai &lt;/html&gt;"
                                  class="{{ $input }} resize-y border-dashed font-mono text-sm">{{ old('html') }}</textarea>
                        <p id="html-info" aria-live="polite" class="mt-2 hidden rounded-xl px-3.5 py-2 text-sm font-bold"></p>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('guru.simulasi-ai.index') }}"
                           class="cr-aksi rounded-full px-4 py-2 text-center text-base font-bold text-slate-500 transition hover:text-slate-800">Batal</a>
                        <button type="submit"
                                class="cr-aksi inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-br from-blue-600 to-violet-600 px-7 py-3.5 text-base font-extrabold text-white shadow-lg shadow-indigo-500/30 transition hover:-translate-y-0.5 sm:w-auto">
                            <span aria-hidden="true">💾</span> Simpan sebagai draft
                        </button>
                    </div>
                </div>
            </section>
        </form>

        @endif
    </div>
</div>

<script>
(function () {
    var pPengampu = document.getElementById('pilih-pengampu');
    var topik = document.getElementById('topik');
    var materi = document.getElementById('materi-teks');
    var hasil = document.getElementById('prompt-siap');
    var catatan = document.getElementById('catatan');
    var judul = document.getElementById('judul');
    var kode = document.getElementById('kode-html');
    if (!pPengampu) return;

    var sudahSalin = false;

    // Susun prompt siap salin
    function susun() {
        var p = (topik.value || '').trim() || '[tulis simulasi yang kamu mau di kolom atas]';
        var mp = pPengampu.options[pPengampu.selectedIndex];
        var mapel = mp && mp.value ? mp.text.split('·').pop().trim() : '';
        var m = (materi.value || '').trim();

        var teks = 'Kamu adalah pengembang web edukasi sekaligus desainer visual senior. Buatkan satu simulasi pembelajaran interaktif untuk siswa SMK (dalam bahasa Indonesia yang santai tapi jelas). Hasilnya harus terlihat NYATA, rapi, dan profesional seperti media belajar berbayar, bukan sketsa kasar atau demo sederhana.\n'
            + '\n'
            + 'Simulasi yang diminta: ' + p + '\n';
        if (mapel) teks += 'Mata pelajaran: ' + mapel + '\n';
        if (m) {
            teks += '\nMateri dari guru (jadikan acuan istilah dan urutan):\n' + m + '\n';
        }
        teks += '\n'
            + 'Sebelum menulis kode, tentukan sendiri (tanpa ditampilkan): 3-5 variabel yang bisa diatur siswa, rumus atau aturan sebab-akibatnya, 3-4 tahapan proses, dan detail visual yang membuat adegan terasa nyata. Setelah itu langsung keluarkan kodenya.\n'
            + '\n'
            + '1) TAMPILAN VISUAL (bagian terpenting)\n'
            + '- Gambar utama dibuat di <canvas> atau SVG inline dengan detail kaya: latar berlapis (langit/dinding/lantai/tanah), gradasi warna, cahaya dan bayangan, tekstur halus, serta kedalaman (objek jauh lebih kecil dan lebih pudar). Hindari kotak dan lingkaran polos. Gambar objek dengan bentuk yang menyerupai aslinya (misalnya rumah lengkap dengan atap, jendela, dan pintu; pohon dengan batang dan daun berlapis).\n'
            + '- Hidupkan dengan animasi halus memakai requestAnimationFrame (sekitar 60 fps): partikel, aliran, gelombang, asap, api, cahaya berkedip, atau objek bergerak. Kecepatan dan intensitasnya mengikuti pengaturan siswa, dan berhenti saat dijeda.\n'
            + '- Perubahan kondisi harus terlihat jelas dan bertahap (warna, ukuran, posisi, dan jumlah partikel berubah mulus, tidak meloncat).\n'
            + '- Canvas harus tajam di layar HD (pakai devicePixelRatio) dan mengikuti lebar wadahnya. Beri label singkat pada bagian penting di gambar dan legenda kecil.\n'
            + '- Pakai satu warna utama, satu warna aksen, dan warna status yang konsisten (hijau aman, kuning waspada, merah bahaya). Kartu putih bersudut membulat dengan bayangan lembut di atas latar abu muda, header berlatar gradasi, font system-ui atau Segoe UI.\n'
            + '- Tulisan besar dan jelas: teks utama minimal 16px, keterangan kecil minimal 14px (jangan 11-12px), warna teks gelap dan kontras tinggi (jangan abu-abu pucat) supaya terbaca di layar proyektor maupun HP.\n'
            + '\n'
            + '2) SUSUNAN LAYAR\n'
            + '- Header ringkas berisi judul dan 1-2 kalimat tujuan belajar serta cara memakainya.\n'
            + '- Baris 3-4 kartu indikator yang berubah langsung, berisi angka dengan satuan nyata (misalnya mm/jam, derajat Celsius, Mbps).\n'
            + '- Di laptop (lebar 640px ke atas) taruh gambar simulasi di KIRI dan panel pengaturan (slider, tombol) di KANAN dalam satu layar, supaya siswa bisa mengubah pengaturan sambil melihat gambarnya berubah tanpa scroll naik-turun. Panel kanan dibuat position: sticky dan boleh scroll sendiri (max-height: calc(100vh - 20px)). Di HP, gambar ditaruh di atas dan dibuat menempel (position: sticky; top: 0) selama slider digeser.\n'
            + '- Di bawahnya: tahapan proses (menyala sesuai kondisi), penjelasan materi singkat, lalu kuis.\n'
            + '\n'
            + '3) KENYATAAN DAN KEAKURATAN\n'
            + '- Tiru perilaku aslinya sedekat mungkin. Pakai rumus atau aturan yang benar (boleh disederhanakan), tampilkan satuan nyata, dan tandai bagian yang disederhanakan dengan catatan kecil.\n'
            + '- Hubungan sebab-akibat harus jelas: setiap pengaturan memengaruhi gambar, angka indikator, dan penjelasan sekaligus.\n'
            + '- Sediakan 3 tombol skenario siap pakai (misalnya Kondisi normal, Kondisi waspada, dan Kasus ekstrem atau peristiwa nyata) yang mengisi semua pengaturan sekaligus.\n'
            + '- Untuk topik teknis (jaringan, komputer, listrik), tampilkan istilah, perintah, nilai, dan hasil seperti di perangkat sungguhan. Untuk topik keselamatan, tambahkan kotak Tindakan nyata yang benar.\n'
            + '\n'
            + '4) INTERAKSI\n'
            + '- 3-5 pengaturan (slider, pilihan, atau seret) ditambah tombol Mulai, Jeda, dan Ulangi. Nilai tampil di samping slider dan gambar langsung berubah saat slider digeser.\n'
            + '- Kotak status berubah warna dan teks penjelasannya (apa yang terjadi dan kenapa) mengikuti kondisi. Beri umpan balik benar/salah beserta alasannya saat siswa melakukan sesuatu.\n'
            + '- Tombol dan slider mudah disentuh di HP (tinggi minimal 44px).\n'
            + '\n'
            + '5) BELAJAR\n'
            + '- Beri satu misi kecil (misalnya: atur kondisi sampai terjadi ...), lalu 3 soal pilihan ganda di akhir yang menguji pemahaman (bukan hafalan), lengkap dengan umpan balik benar/salah, alasannya, dan skor akhir.\n'
            + '\n'
            + 'ATURAN TEKNIS (wajib):\n'
            + '- Keluarkan HANYA kode HTML lengkap dari <!DOCTYPE html> sampai </html>, dalam satu blok kode.\n'
            + '- Semua CSS dan JavaScript ditulis di dalam file itu (inline), JavaScript biasa tanpa library.\n'
            + '- DILARANG memakai sumber luar: tanpa CDN, tanpa Google Fonts, tanpa gambar dari URL, tanpa fetch/XMLHttpRequest. Gambar dibuat dengan SVG, canvas, atau CSS; emoji boleh.\n'
            + '- DILARANG memakai localStorage, sessionStorage, cookie, alert(), confirm(), prompt(), atau form yang disubmit.\n'
            + '- Harus nyaman dipakai di HP (lebar 360px) maupun laptop. Isi <title> dengan judul simulasi yang singkat.\n'
            + '- Semua teks harus lengkap dan siap pakai: tanpa lorem ipsum, placeholder, atau bagian bertanda TODO.\n'
            + '- Pastikan tidak ada error JavaScript: periksa ulang semua tombol, slider, dan kuis sebelum menjawab. Beri komentar singkat berbahasa Indonesia di kode.\n'
            + '- Kode boleh panjang (sampai sekitar 1000 baris) dan jangan dipotong di tengah. Kalau terlalu panjang, kurangi jumlah fitur, bukan kualitas visual.\n';

        hasil.value = teks;
        catatan.value = (topik.value || '').trim();
    }

    // Penghitung huruf di Langkah 1
    function hitung() {
        document.getElementById('topik-hitung').textContent = topik.value.length + '/600';
        document.getElementById('materi-hitung').textContent = materi.value.length.toLocaleString('id-ID') + '/20.000';
    }

    // Info singkat untuk kode yang ditempel (tidak memblokir penyimpanan)
    function periksaKode() {
        var info = document.getElementById('html-info');
        var v = kode.value.trim();
        info.className = 'mt-2 rounded-xl px-3.5 py-2 text-sm font-bold';

        if (!v) { info.classList.add('hidden'); return; }

        var mulaiBenar = /^(<!doctype html|<html)/i.test(v);
        var akhirBenar = /<\/html>\s*$/i.test(v);
        var baris = v.split('\n').length;

        if (mulaiBenar && akhirBenar) {
            info.classList.add('bg-emerald-50', 'text-emerald-700');
            info.textContent = '✓ Kode HTML terdeteksi lengkap (' + baris + ' baris).';
        } else {
            info.classList.add('bg-amber-50', 'text-amber-800');
            info.textContent = !mulaiBenar
                ? 'Kode belum dimulai dari <!DOCTYPE html>. Pastikan kamu menyalin seluruh kode dari AI.'
                : 'Belum ada </html> di bagian akhir. Kodenya mungkin terpotong, salin ulang dari AI.';
        }
    }

    // Penanda langkah (hero + kartu): selesai / sedang dikerjakan / belum
    function perbarui() {
        var selesai = [
            !!pPengampu.value && topik.value.trim().length > 0,
            sudahSalin || kode.value.trim() !== '',
            judul.value.trim() !== '' && kode.value.trim() !== ''
        ];
        var sekarang = selesai.indexOf(false);

        for (var i = 0; i < 3; i++) {
            var n = i + 1;
            var s = selesai[i] ? 'done' : (i === sekarang ? 'now' : 'todo');
            document.querySelector('.cr-step[data-step="' + n + '"]').setAttribute('data-state', s);
            document.getElementById('langkah-' + n).setAttribute('data-state', s);
            var g = document.querySelector('.cr-garis[data-garis="' + n + '"]');
            if (g) g.setAttribute('data-isi', selesai[i] ? 'true' : 'false');
        }
    }

    function segarkan() { susun(); hitung(); perbarui(); }

    pPengampu.addEventListener('change', segarkan);
    topik.addEventListener('input', segarkan);
    materi.addEventListener('input', segarkan);
    judul.addEventListener('input', perbarui);
    kode.addEventListener('input', function () { periksaKode(); perbarui(); });

    // Contoh topik: isi kolom lalu fokus supaya bisa langsung diedit
    Array.prototype.forEach.call(document.querySelectorAll('.cr-ide'), function (b) {
        b.addEventListener('click', function () {
            topik.value = b.getAttribute('data-isi');
            segarkan();
            topik.focus();
        });
    });

    // Isi awal dari catatan lama (kalau form dikirim ulang karena error)
    if (catatan.value) topik.value = catatan.value;
    segarkan();
    periksaKode();

    document.getElementById('salin').addEventListener('click', function () {
        var ket = document.getElementById('salin-ket');
        var label = document.getElementById('salin-label');
        var ikon = document.getElementById('salin-ikon');
        function ok() {
            sudahSalin = true;
            perbarui();
            ket.classList.remove('hidden');
            label.textContent = 'Tersalin';
            ikon.textContent = '✅';
            setTimeout(function () {
                ket.classList.add('hidden');
                label.textContent = 'Salin prompt';
                ikon.textContent = '📋';
            }, 2200);
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(hasil.value).then(ok);
        } else {
            hasil.select(); document.execCommand('copy'); ok();
        }
    });
})();
</script>
@endsection
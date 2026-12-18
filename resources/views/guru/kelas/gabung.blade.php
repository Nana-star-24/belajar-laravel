{{-- =========================================================
     GABUNG KELAS (guru)
     Guru memakai kode kelas dari guru yang membuat kelas, lalu
     mengisi mata pelajaran yang dia ajar. Siswa di kelas itu
     otomatis melihat mapel ini di Ruang Kelas mereka.
     Data dari KelasController@gabungForm: $mapelList

     Bagian kanan = pratinjau kartu mapel persis seperti yang
     dilihat siswa (siswa/mapel/index), berubah saat guru mengetik.
========================================================== --}}
@extends('layouts.app')
@section('title', 'Gabung Kelas - Konekta')
@section('page-title', 'Gabung Kelas')

@section('content')
@php
    // Saran mapel yang sudah ada di sistem (bisa diklik untuk mengisi kolom)
    $saranMapel = $mapelList->pluck('nama_mapel')->take(8)->values();
@endphp

<style>
    .gk-kode { font-family: 'Space Grotesk', 'Inter', sans-serif; letter-spacing: .04em; text-transform: uppercase; }
    .gk-kode::placeholder { text-transform: none; letter-spacing: 0; font-family: 'Inter', sans-serif; }
    .gk-field:focus-visible { outline: none; }
    .gk-chip:focus-visible, .gk-btn:focus-visible, .gk-balik:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }

    /* pratinjau: kartu "bangun" begitu mapel mulai diketik */
    .gk-kartu { transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
    .gk-kartu[data-isi="true"] { box-shadow: 0 18px 36px -18px rgba(26,50,102,.35); border-color: #c7d2fe; }
    .gk-kartu[data-isi="false"] .gk-ikon { background: #e2e8f0; color: #94a3b8; box-shadow: none; }
    .gk-kartu[data-isi="false"] .gk-bar { background: #cbd5e1; }
    .gk-kartu[data-isi="false"] .gk-nama { color: #94a3b8; }
    @keyframes gkLoncat { 0% { transform: scale(.94) rotate(-4deg); } 60% { transform: scale(1.06) rotate(2deg); } 100% { transform: none; } }
    .gk-ikon[data-loncat="true"] { animation: gkLoncat .35s ease; }
    @keyframes gkPutar { to { transform: rotate(360deg); } }
    .gk-spin { animation: gkPutar .8s linear infinite; }
    @media (prefers-reduced-motion: reduce) {
        .gk-kartu, .gk-ikon[data-loncat="true"], .gk-spin { animation: none; transition: none; }
    }
</style>

<div class="mx-auto max-w-5xl">

    <a href="{{ route('guru.kelas.index') }}"
       class="gk-balik inline-flex items-center gap-1.5 rounded-lg text-sm font-semibold text-slate-500 hover:text-[#1a3266] transition mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Kelola Kelas
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 lg:gap-10 items-start">

        {{-- ===================== FORM ===================== --}}
        <div class="lg:col-span-3">
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-[#142b5c] leading-tight">Gabung mengajar di kelas</h2>
            <p class="mt-3 max-w-lg text-base text-slate-500 leading-relaxed">
                Minta kode kelas dari guru yang membuatnya, lalu tulis mata pelajaran yang kamu ajar. Siswa langsung melihat mapelmu di Ruang Kelas.
            </p>

            <form id="form-gabung" method="POST" action="{{ route('guru.kelas.gabung.submit') }}" class="mt-8 space-y-7" novalidate>
                @csrf

                {{-- Kode kelas --}}
                <div>
                    <label for="kode_kelas" class="block text-sm font-bold text-slate-800 mb-2">Kode kelas</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.03 5.91c-.5-.1-1.03.04-1.4.4L11.25 16.5H9v2.25H6.75V21H3v-2.69c0-.4.16-.78.44-1.06l6.3-6.3c.36-.36.5-.9.4-1.4A6 6 0 1121.75 8.25z"/>
                            </svg>
                        </span>
                        <input type="text" name="kode_kelas" id="kode_kelas" value="{{ old('kode_kelas') }}"
                               required maxlength="20" autocomplete="off" autocapitalize="characters" spellcheck="false" autofocus
                               placeholder="Contoh: TKJ1-2026"
                               aria-describedby="{{ $errors->has('kode_kelas') ? 'galat-kode' : 'bantu-kode' }}"
                               class="gk-field gk-kode w-full h-16 rounded-2xl border-2 bg-white pl-14 pr-4 text-2xl font-bold text-[#142b5c] placeholder:text-lg placeholder:font-medium placeholder:text-slate-400 shadow-sm transition
                                      focus:border-[#315da8] focus:ring-4 focus:ring-[#315da8]/15
                                      {{ $errors->has('kode_kelas') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200' }}">
                    </div>
                    @error('kode_kelas')
                        <p id="galat-kode" class="mt-2 flex items-start gap-1.5 text-sm font-semibold text-rose-600">
                            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-4a.9.9 0 00-.9.9v3.2a.9.9 0 001.8 0V6.9A.9.9 0 0010 6zm0 7.2a1.1 1.1 0 100 2.2 1.1 1.1 0 000-2.2z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @else
                        <p id="bantu-kode" class="mt-2 text-sm text-slate-400">Huruf besar atau kecil sama saja.</p>
                    @enderror
                </div>

                {{-- Mata pelajaran --}}
                <div>
                    <label for="nama_mapel" class="block text-sm font-bold text-slate-800 mb-2">Mata pelajaran yang kamu ajar</label>
                    <input type="text" name="nama_mapel" id="nama_mapel" value="{{ old('nama_mapel') }}"
                           required maxlength="255" autocomplete="off"
                           placeholder="Contoh: Administrasi Infrastruktur Jaringan"
                           aria-describedby="{{ $errors->has('nama_mapel') ? 'galat-mapel' : 'bantu-mapel' }}"
                           class="gk-field w-full h-14 rounded-2xl border-2 bg-white px-4 text-lg font-semibold text-slate-900 placeholder:text-base placeholder:font-normal placeholder:text-slate-400 shadow-sm transition
                                  focus:border-[#315da8] focus:ring-4 focus:ring-[#315da8]/15
                                  {{ $errors->has('nama_mapel') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200' }}">
                    @error('nama_mapel')
                        <p id="galat-mapel" class="mt-2 flex items-start gap-1.5 text-sm font-semibold text-rose-600">
                            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-4a.9.9 0 00-.9.9v3.2a.9.9 0 001.8 0V6.9A.9.9 0 0010 6zm0 7.2a1.1 1.1 0 100 2.2 1.1 1.1 0 000-2.2z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @else
                        <p id="bantu-mapel" class="mt-2 text-sm text-slate-400">Belum ada di daftar? Tidak apa-apa, mapelnya dibuat dari yang kamu ketik.</p>
                    @enderror

                    @if ($saranMapel->count())
                        <div class="mt-3">
                            <p class="text-xs font-semibold text-slate-500 mb-2">Mapel yang sudah ada</p>
                            <div class="flex flex-wrap gap-2" id="saran-mapel">
                                @foreach ($saranMapel as $nama)
                                    <button type="button" data-mapel="{{ $nama }}"
                                            class="gk-chip rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-sm font-semibold text-slate-600 hover:border-[#315da8] hover:text-[#1a3266] hover:bg-blue-50/60 active:scale-95 transition">
                                        {{ $nama }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-4 pt-1">
                    <button type="submit" id="tombol-gabung"
                            class="gk-btn inline-flex items-center justify-center gap-2.5 min-w-[11rem] h-12 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] px-6 text-base font-bold text-white shadow-lg shadow-blue-900/25 hover:-translate-y-0.5 hover:shadow-xl active:scale-95 transition disabled:opacity-80 disabled:cursor-wait disabled:hover:translate-y-0">
                        <svg id="spin-gabung" class="gk-spin hidden w-5 h-5" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" opacity=".3"/>
                            <path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                        <span id="teks-gabung">Gabung ke kelas</span>
                    </button>
                    <a href="{{ route('guru.kelas.index') }}" class="gk-balik rounded-lg px-2 py-1 text-sm font-semibold text-slate-500 hover:text-slate-800 transition">Batal</a>
                </div>
            </form>
        </div>

        {{-- ===================== PRATINJAU ===================== --}}
        <aside class="lg:col-span-2 lg:sticky lg:top-6" aria-label="Pratinjau tampilan di Ruang Kelas siswa">
            <div class="rounded-3xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] p-5 md:p-6 shadow-xl shadow-blue-900/20">
                <p class="text-sm font-semibold text-blue-100">Begini mapelmu tampil di Ruang Kelas siswa</p>

                {{-- tiruan kartu dari siswa/mapel/index --}}
                <div id="kartu-pratinjau" data-isi="false"
                     class="gk-kartu relative overflow-hidden mt-4 bg-white border border-slate-100 rounded-2xl p-5 pl-6 shadow-md">
                    <span id="pv-bar" class="gk-bar absolute left-0 top-0 bottom-0 w-1.5 bg-blue-500 transition-colors duration-300"></span>

                    <div class="flex items-center gap-4">
                        <div id="pv-ikon" class="gk-ikon w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-extrabold text-lg shadow-md">
                            <span id="pv-inisial">?</span>
                        </div>
                        <div class="min-w-0">
                            <p id="pv-nama" class="gk-nama font-bold text-slate-800 text-lg leading-snug truncate">Nama mata pelajaran</p>
                            <p class="text-xs text-slate-500 mt-0.5 truncate">Guru: {{ auth()->user()->name }}</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs font-medium text-slate-500 mb-1.5">
                            <span>Materi selesai</span>
                            <span>0/0</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-slate-200" style="width: 0%"></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 mt-4">
                        <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📄 RPP 0</span>
                        <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📘 Modul 0</span>
                        <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📝 Asesmen 0/0</span>
                    </div>
                </div>

                <p class="mt-4 text-sm leading-relaxed text-blue-100/85">
                    Kartu ini muncul bersama mapel guru lain di kelas yang sama. Materi, tugas, dan kuismu terpisah dari mereka.
                </p>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const form   = document.getElementById('form-gabung');
  const kode   = document.getElementById('kode_kelas');
  const mapel  = document.getElementById('nama_mapel');
  const kartu  = document.getElementById('kartu-pratinjau');
  const ikon   = document.getElementById('pv-ikon');
  const bar    = document.getElementById('pv-bar');
  const nama   = document.getElementById('pv-nama');
  const inisial = document.getElementById('pv-inisial');
  const tombol = document.getElementById('tombol-gabung');
  const spin   = document.getElementById('spin-gabung');
  const teks   = document.getElementById('teks-gabung');

  // Warna sama dengan kartu mapel di Ruang Kelas siswa
  const aksen = [
    { ikon: 'from-blue-500 to-indigo-600',    bar: 'bg-blue-500' },
    { ikon: 'from-emerald-500 to-teal-600',   bar: 'bg-emerald-500' },
    { ikon: 'from-amber-400 to-orange-500',   bar: 'bg-amber-500' },
    { ikon: 'from-fuchsia-500 to-purple-600', bar: 'bg-fuchsia-500' },
    { ikon: 'from-sky-400 to-cyan-600',       bar: 'bg-sky-500' },
  ];
  const kelasIkon = aksen.flatMap(a => a.ikon.split(' '));
  const kelasBar  = aksen.map(a => a.bar);

  let terakhir = -1;

  function hash(s) {
    let h = 0;
    for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0;
    return h;
  }

  function perbarui() {
    const v = mapel.value.replace(/\s+/g, ' ').trim();
    const isi = v.length > 0;
    kartu.dataset.isi = isi ? 'true' : 'false';
    nama.textContent = isi ? v : 'Nama mata pelajaran';
    inisial.textContent = isi ? v.slice(0, 2).toUpperCase() : '?';

    const a = aksen[hash(v.toLowerCase()) % aksen.length];
    ikon.classList.remove(...kelasIkon);
    bar.classList.remove(...kelasBar);
    if (isi) {
      ikon.classList.add(...a.ikon.split(' '));
      bar.classList.add(a.bar);
    }

    // kartu "melompat" sekali saat warnanya berganti
    const idx = isi ? aksen.indexOf(a) : -1;
    if (idx !== terakhir && isi) {
      ikon.dataset.loncat = 'false';
      void ikon.offsetWidth;
      ikon.dataset.loncat = 'true';
    }
    terakhir = idx;
  }

  mapel.addEventListener('input', perbarui);

  // klik saran mapel: isi kolom, pratinjau ikut berubah
  document.querySelectorAll('#saran-mapel [data-mapel]').forEach(b => {
    b.addEventListener('click', () => {
      mapel.value = b.dataset.mapel;
      perbarui();
      mapel.focus();
    });
  });

  // cegah kirim dobel: tombol dikunci setelah form lolos validasi browser
  form.removeAttribute('novalidate');
  form.addEventListener('submit', () => {
    tombol.disabled = true;
    spin.classList.remove('hidden');
    teks.textContent = 'Menggabungkan...';
  });

  perbarui();
})();
</script>
@endpush
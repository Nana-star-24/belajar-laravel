@extends('layouts.app')
@section('title', 'Kelola Siswa - Konekta')
@section('page-title', 'Kelola Siswa')

@section('content')

    @php
        // Tampilan lencana status & nada warna (dipakai di daftar dan modal)
        $statusUi = [
            'aktif'     => ['label' => 'Aktif',           'kotak' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'titik' => 'bg-emerald-500'],
            'perhatian' => ['label' => 'Perlu perhatian', 'kotak' => 'bg-amber-50 text-amber-800 border-amber-200',       'titik' => 'bg-amber-500'],
            'belum'     => ['label' => 'Belum mulai',     'kotak' => 'bg-slate-100 text-slate-600 border-slate-200',      'titik' => 'bg-slate-400'],
        ];
        $nadaChip  = [
            'baik'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'sedang' => 'bg-amber-50 text-amber-700 border-amber-200',
            'buruk'  => 'bg-rose-50 text-rose-700 border-rose-200',
            'netral' => 'bg-slate-50 text-slate-500 border-slate-200',
        ];
        $nadaTitik = ['baik' => 'bg-emerald-500', 'sedang' => 'bg-amber-500', 'buruk' => 'bg-rose-500', 'netral' => 'bg-slate-300'];

        $hitung       = collect($detailSiswa)->countBy('status');
        $nAktif       = $hitung['aktif'] ?? 0;
        $nPerhatian   = $hitung['perhatian'] ?? 0;
        $nBelum       = $hitung['belum'] ?? 0;

        // Kolom tabel (layar lebar). Dipakai sama persis di header kolom & tiap baris.
        $kolom = 'xl:grid-cols-[minmax(0,2.3fr)_minmax(0,1.5fr)_minmax(0,1.3fr)_minmax(0,1.3fr)_4.5rem_minmax(0,1.1fr)_1.75rem]';
    @endphp

    {{-- ========================================================= --}}
    {{-- HERO RINGKAS                                              --}}
    {{-- ========================================================= --}}
    <div class="relative overflow-hidden rounded-[26px] mb-6
                bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                px-6 py-6 md:px-8 md:py-7
                shadow-xl shadow-blue-950/10 animate-fade-up">

        <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-20 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Kelola Siswa</h2>
                <p class="text-blue-100/80 text-sm md:text-base mt-1.5 max-w-xl leading-relaxed">
                    Pantau perkembangan siswa di setiap kelas yang kamu ampu.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 lg:flex lg:items-center">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-4 py-3 lg:px-5 lg:min-w-[110px]">
                    <p class="text-blue-100/70 text-xs mb-0.5">Total Kelas</p>
                    <p class="text-2xl font-bold text-white tabular-nums">{{ $daftarKelas->count() }}</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-4 py-3 lg:px-5 lg:min-w-[110px]">
                    <p class="text-blue-100/70 text-xs mb-0.5">Total Siswa</p>
                    <p class="text-2xl font-bold text-white tabular-nums">{{ $daftarKelas->sum('siswa_count') }}</p>
                </div>
                @if ($kelasAktif)
                    <div class="rounded-2xl px-4 py-3 lg:px-5 lg:min-w-[110px] border
                                {{ $nPerhatian > 0 ? 'bg-amber-300/20 border-amber-200/30' : 'bg-white/10 border-white/10' }}"
                         title="Siswa di kelas {{ $kelasAktif->nama_kelas }} yang perlu diperhatikan">
                        <p class="text-xs mb-0.5 {{ $nPerhatian > 0 ? 'text-amber-100' : 'text-blue-100/70' }}">Perlu perhatian</p>
                        <p class="text-2xl font-bold text-white tabular-nums">{{ $nPerhatian }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($daftarKelas->isEmpty())

        {{-- ================================================= --}}
        {{-- EMPTY STATE: BELUM PUNYA KELAS                    --}}
        {{-- ================================================= --}}
        <div class="relative overflow-hidden bg-white rounded-[26px] border border-slate-100 shadow-sm p-10 md:p-14 text-center animate-fade-up">
            <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-blue-50"></div>
            <div class="absolute -bottom-24 -left-20 w-52 h-52 rounded-full bg-slate-50"></div>

            <div class="relative">
                <div class="w-20 h-20 mx-auto rounded-[24px] bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center mb-5 animate-float">
                    <svg class="w-9 h-9 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632zM15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-2">Belum Ada Kelas</h3>
                <p class="text-sm text-slate-400 max-w-md mx-auto leading-relaxed">
                    Kamu belum punya kelas. Kelas dibuat otomatis saat mendaftar sebagai guru dengan mengisi nama &amp; kode kelas baru.
                </p>
            </div>
        </div>

    @else

        {{-- ========================================================= --}}
        {{-- PILIH KELAS (scroll horizontal di layar sempit)           --}}
        {{-- ========================================================= --}}
        <nav aria-label="Pilih kelas" class="mb-5 animate-fade-up stagger-1">
            <div class="flex items-center gap-2 overflow-x-auto pb-1 -mx-1 px-1" style="scrollbar-width: thin;">
                @foreach ($daftarKelas as $k)
                    @php $aktif = $kelasAktif && $kelasAktif->id === $k->id; @endphp
                    <a href="{{ route('guru.siswa.index', ['kelas' => $k->id]) }}"
                        @if ($aktif) aria-current="page" @endif
                        class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 border
                        {{ $aktif
                            ? 'bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white border-transparent shadow-lg shadow-blue-900/20'
                            : 'bg-white text-slate-600 border-slate-200 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600' }}">
                        {{ $k->nama_kelas }}
                        <span class="text-xs font-semibold tabular-nums px-1.5 py-0.5 rounded-md {{ $aktif ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                            {{ $k->siswa_count }}
                        </span>
                    </a>
                @endforeach
            </div>
        </nav>

        @if ($kelasAktif)

            <div class="bg-white rounded-[26px] border border-slate-100 shadow-sm overflow-hidden animate-fade-up stagger-2">

                {{-- ----------------------------------------------- --}}
                {{-- Kepala kartu: nama kelas + kode kelas           --}}
                {{-- ----------------------------------------------- --}}
                <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-5 md:px-7">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <span class="w-12 h-12 shrink-0 rounded-2xl bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white flex items-center justify-center shadow-md shadow-blue-900/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-slate-800 leading-tight truncate">{{ $kelasAktif->nama_kelas }}</h3>
                            <p class="text-sm text-slate-400 mt-0.5">{{ $siswa->count() }} siswa terdaftar</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <span class="hidden sm:inline text-xs text-slate-400">Kode kelas</span>
                        <button type="button" id="salin-kode" data-kode="{{ $kelasAktif->kode_kelas }}"
                            title="Salin kode kelas"
                            class="group inline-flex items-center gap-2.5 pl-3.5 pr-3 py-2 rounded-xl border border-dashed border-slate-300
                                   bg-slate-50 hover:bg-blue-50 hover:border-blue-300 transition active:scale-95
                                   focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-100">
                            <span class="font-mono font-semibold text-sm text-slate-700 group-hover:text-[#1a3266] tracking-wide">{{ $kelasAktif->kode_kelas }}</span>
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-400 group-hover:text-blue-600">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/></svg>
                                <span id="salin-teks">Salin</span>
                            </span>
                        </button>
                    </div>
                </div>

                @if ($siswa->isEmpty())

                    <div class="border-t border-slate-100 px-6 py-16 text-center">
                        <div class="w-16 h-16 mx-auto rounded-[24px] bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center mb-4 animate-float">
                            <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </div>
                        <p class="font-semibold text-slate-700">Belum ada siswa di kelas ini</p>
                        <p class="text-sm text-slate-400 mt-1.5 max-w-sm mx-auto leading-relaxed">
                            Bagikan kode kelas <span class="font-mono font-semibold text-slate-600">{{ $kelasAktif->kode_kelas }}</span>
                            agar siswa bisa bergabung.
                        </p>
                    </div>

                @else

                    {{-- ----------------------------------------------- --}}
                    {{-- Toolbar: cari + filter status + urutkan         --}}
                    {{-- ----------------------------------------------- --}}
                    <div class="border-t border-slate-100 px-5 py-4 md:px-7 space-y-3">
                        <div class="flex flex-col md:flex-row md:items-center gap-3">
                            <div class="relative w-full md:max-w-xs">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/>
                                </svg>
                                <input id="cari-siswa" type="search" placeholder="Cari nama atau email..." aria-label="Cari siswa"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/60 text-sm text-slate-700
                                           placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
                            </div>

                            <div class="flex items-center gap-2 md:ml-auto">
                                <label for="urut-siswa" class="text-xs text-slate-400 shrink-0">Urutkan</label>
                                <select id="urut-siswa"
                                    class="rounded-xl border border-slate-200 bg-white pl-3 pr-8 py-2.5 text-sm text-slate-700
                                           focus:outline-none focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
                                    <option value="nama">Nama (A–Z)</option>
                                    <option value="perhatian">Perlu perhatian dulu</option>
                                    <option value="materi">Progres materi terendah</option>
                                    <option value="kuis">Nilai kuis terendah</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter status siswa">
                            @foreach ([
                                ['semua',     'Semua',           $siswa->count(), null],
                                ['perhatian', 'Perlu perhatian', $nPerhatian,     'bg-amber-500'],
                                ['aktif',     'Aktif',           $nAktif,         'bg-emerald-500'],
                                ['belum',     'Belum mulai',     $nBelum,         'bg-slate-400'],
                            ] as [$kunci, $label, $jumlah, $warna])
                                <button type="button" data-filter="{{ $kunci }}" aria-pressed="{{ $kunci === 'semua' ? 'true' : 'false' }}"
                                    @if ($kunci !== 'semua' && $jumlah === 0) disabled @endif
                                    class="chip-filter inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-sm font-medium border transition
                                           disabled:opacity-40 disabled:cursor-not-allowed
                                           focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-100
                                           {{ $kunci === 'semua'
                                                ? 'bg-[#1a3266] text-white border-transparent'
                                                : 'bg-white text-slate-600 border-slate-200 hover:border-blue-200 hover:bg-blue-50' }}">
                                    @if ($warna)
                                        <span class="w-2 h-2 rounded-full {{ $warna }}"></span>
                                    @endif
                                    {{ $label }}
                                    <span class="text-xs tabular-nums opacity-70">{{ $jumlah }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- ----------------------------------------------- --}}
                    {{-- Header kolom (layar lebar saja)                 --}}
                    {{-- ----------------------------------------------- --}}
                    <div class="hidden xl:grid {{ $kolom }} gap-4 items-center px-7 py-2.5 border-t border-slate-100 bg-slate-50/70
                                text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <span>Siswa</span>
                        <span>Status</span>
                        <span>Progres materi</span>
                        <span>Tugas terkumpul</span>
                        <span class="text-center">Kuis</span>
                        <span>Terakhir aktif</span>
                        <span></span>
                    </div>

                    {{-- ----------------------------------------------- --}}
                    {{-- Daftar siswa                                    --}}
                    {{-- ----------------------------------------------- --}}
                    <div id="list-siswa">
                        @foreach ($siswa as $i => $s)
                            @php
                                $d        = $detailSiswa[$s->id];
                                $st       = $statusUi[$d['status']] ?? $statusUi['belum'];
                                $alasan   = $d['alasan'] ?? [];
                                $lebih    = max(0, count($alasan) - 1);
                                $kuisTeks = $d['kuis_rata'] !== null
                                    ? rtrim(rtrim(number_format($d['kuis_rata'], 1, ',', ''), '0'), ',')
                                    : null;
                            @endphp

                            <button type="button" data-id="{{ $s->id }}"
                                data-cari="{{ strtolower($s->name . ' ' . $s->email) }}"
                                data-nama="{{ strtolower($s->name) }}"
                                data-status="{{ $d['status'] }}"
                                data-materi="{{ $d['materi_total'] > 0 ? $d['materi_persen'] : 0 }}"
                                data-kuis="{{ $d['kuis_rata'] ?? 1000 }}"
                                class="baris-siswa group relative w-full text-left grid grid-cols-2 {{ $kolom }} gap-x-4 gap-y-3 xl:gap-4 items-center
                                       px-5 md:px-7 py-4 border-t border-slate-100 bg-white
                                       hover:bg-blue-50/50 transition-colors duration-200
                                       focus:outline-none focus-visible:bg-blue-50/70 focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-blue-100
                                       animate-fade-up stagger-{{ ($i % 8) + 1 }}">

                                {{-- aksen kiri saat hover --}}
                                <span class="absolute left-0 top-3 bottom-3 w-1 rounded-r-full bg-gradient-to-b from-[#1a3266] to-[#4f86d9]
                                             scale-y-0 group-hover:scale-y-100 group-focus-visible:scale-y-100 origin-center transition-transform duration-300"></span>

                                {{-- 1. Siswa --}}
                                <span class="col-span-2 xl:col-span-1 flex items-center justify-between gap-3 min-w-0">
                                    <span class="flex items-center gap-3.5 min-w-0">
                                        <span class="w-11 h-11 shrink-0 rounded-full bg-gradient-to-br from-[#1a3266] to-[#315da8]
                                                     text-white flex items-center justify-center font-semibold
                                                     overflow-hidden ring-2 ring-white shadow-md
                                                     group-hover:ring-blue-200 transition">
                                            @if ($s->avatarUrl())
                                                <img src="{{ $s->avatarUrl() }}" alt="" class="w-full h-full object-cover" loading="lazy">
                                            @else
                                                {{ strtoupper(mb_substr($s->name, 0, 1)) }}
                                            @endif
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block font-semibold text-slate-800 truncate group-hover:text-[#1a3266] transition-colors">{{ $s->name }}</span>
                                            <span class="block text-xs text-slate-400 truncate">{{ $s->email }}</span>
                                        </span>
                                    </span>
                                    <svg class="xl:hidden w-4 h-4 shrink-0 text-slate-300 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </span>

                                {{-- 2. Status --}}
                                <span class="col-span-2 xl:col-span-1 min-w-0">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full border {{ $st['kotak'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $st['titik'] }}"></span>
                                        {{ $st['label'] }}
                                    </span>
                                    @if (count($alasan))
                                        <span class="block text-xs text-slate-500 mt-1 truncate" title="{{ implode(' · ', $alasan) }}">
                                            {{ $alasan[0] }}@if ($lebih > 0) <span class="text-slate-400">+{{ $lebih }} lagi</span>@endif
                                        </span>
                                    @endif
                                </span>

                                {{-- 3. Progres materi --}}
                                <span class="min-w-0">
                                    <span class="block xl:hidden text-[11px] font-medium text-slate-400 mb-1">Progres materi</span>
                                    @if ($d['materi_total'] > 0)
                                        <span class="flex items-center gap-2" title="{{ $d['materi_selesai'] }} dari {{ $d['materi_total'] }} materi selesai">
                                            <span class="h-1.5 flex-1 rounded-full bg-slate-100 overflow-hidden">
                                                <span class="block h-full rounded-full bg-gradient-to-r from-blue-500 to-indigo-500" style="width: {{ $d['materi_persen'] }}%"></span>
                                            </span>
                                            <span class="w-9 text-right text-xs font-semibold text-slate-600 tabular-nums">{{ $d['materi_persen'] }}%</span>
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">Belum ada materi</span>
                                    @endif
                                </span>

                                {{-- 4. Tugas terkumpul --}}
                                <span class="min-w-0">
                                    <span class="block xl:hidden text-[11px] font-medium text-slate-400 mb-1">Tugas terkumpul</span>
                                    @if ($d['tugas_total'] > 0)
                                        <span class="flex items-center gap-2" title="{{ $d['tugas_terkumpul'] }} dari {{ $d['tugas_total'] }} tugas dikumpulkan">
                                            <span class="h-1.5 flex-1 rounded-full bg-slate-100 overflow-hidden">
                                                <span class="block h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500" style="width: {{ $d['tugas_persen'] }}%"></span>
                                            </span>
                                            <span class="w-9 text-right text-xs font-semibold text-slate-600 tabular-nums">{{ $d['tugas_persen'] }}%</span>
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">Belum ada tugas</span>
                                    @endif
                                </span>

                                {{-- 5. Rata-rata kuis --}}
                                <span class="xl:text-center">
                                    <span class="block xl:hidden text-[11px] font-medium text-slate-400 mb-1">Rata-rata kuis</span>
                                    @if ($kuisTeks !== null)
                                        <span class="inline-flex items-center justify-center min-w-[2.75rem] px-2.5 py-1 rounded-lg border text-sm font-bold tabular-nums {{ $nadaChip[$d['kuis_nada']] ?? $nadaChip['netral'] }}">{{ $kuisTeks }}</span>
                                    @else
                                        <span class="text-sm text-slate-300">–</span>
                                    @endif
                                </span>

                                {{-- 6. Terakhir aktif --}}
                                <span class="min-w-0" @if ($d['aktif_detail']) title="{{ $d['aktif_detail'] }}" @endif>
                                    <span class="block xl:hidden text-[11px] font-medium text-slate-400 mb-1">Terakhir aktif</span>
                                    <span class="inline-flex items-center gap-2 text-sm text-slate-600">
                                        <span class="w-2 h-2 shrink-0 rounded-full {{ $nadaTitik[$d['aktif_nada']] ?? $nadaTitik['netral'] }}"></span>
                                        <span class="truncate">{{ $d['aktif_teks'] }}</span>
                                    </span>
                                </span>

                                {{-- 7. Panah (layar lebar) --}}
                                <span class="hidden xl:flex justify-end">
                                    <span class="w-7 h-7 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center
                                                 group-hover:bg-gradient-to-br group-hover:from-[#1a3266] group-hover:to-[#315da8] group-hover:text-white
                                                 group-hover:translate-x-0.5 transition-all duration-300">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                    </span>
                                </span>
                            </button>
                        @endforeach

                        <div id="cari-kosong" class="hidden border-t border-slate-100 text-center py-14 px-6">
                            <p class="font-semibold text-slate-700">Tidak ada siswa yang cocok</p>
                            <p class="text-sm text-slate-400 mt-1">Coba ubah kata kunci atau filter status.</p>
                            <button type="button" id="reset-filter"
                                class="mt-4 px-4 py-2 rounded-xl text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 transition">
                                Reset pencarian
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 px-5 md:px-7 py-3 border-t border-slate-100 bg-slate-50/70 text-xs text-slate-400">
                        <p aria-live="polite">Menampilkan <span id="jumlah-tampil" class="font-semibold text-slate-600">{{ $siswa->count() }}</span> dari {{ $siswa->count() }} siswa</p>
                        <p>Klik baris siswa untuk melihat detail</p>
                    </div>

                    @push('scripts')
                    {{-- ============================================= --}}
                    {{-- MODAL DETAIL SISWA                            --}}
                    {{-- Tinggi kartu dibatasi setinggi layar; kalau layarnya sangat pendek, --}}
                    {{-- isi kartu bisa di-scroll di dalamnya (halaman di belakang tidak ikut). --}}
                    {{-- ============================================= --}}
                    <style>
                        .siswa-scroll { scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
                        .siswa-scroll::-webkit-scrollbar { width: 6px; }
                        .siswa-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
                    </style>

                    <div id="modal-siswa" class="fixed inset-x-0 top-0 z-[80] hidden h-[100dvh]" role="dialog" aria-modal="true" aria-labelledby="m-nama" aria-hidden="true">
                        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

                        <div id="modal-siswa-wrap" class="relative h-full flex items-center justify-center p-3 sm:p-4">
                        <div class="siswa-scroll relative w-full max-w-lg max-h-full overflow-y-auto overscroll-contain bg-white rounded-[26px] shadow-2xl shadow-slate-900/30 animate-pop-in">

                            {{-- tombol tutup: tetap terlihat walau isi kartu di-scroll --}}
                            <div class="sticky top-0 z-20 h-0 flex justify-end">
                                <button type="button" id="modal-siswa-tutup" aria-label="Tutup"
                                    class="mt-3 mr-3 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur text-white flex items-center justify-center transition active:scale-90">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            {{-- header --}}
                            <div class="relative overflow-hidden h-16 bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]">
                                <div class="absolute -right-10 -top-12 w-40 h-40 rounded-full bg-white/10"></div>
                                <div class="absolute right-16 -bottom-14 w-24 h-24 rounded-full bg-white/10"></div>
                                <div class="absolute inset-0 opacity-[.1]"
                                     style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 14px 14px;"></div>
                            </div>

                            {{-- avatar --}}
                            <div class="relative flex justify-center -mt-9">
                                <div class="p-1 rounded-full bg-white shadow-lg">
                                    <div id="m-avatar" class="w-[72px] h-[72px] rounded-full bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white flex items-center justify-center font-bold text-2xl overflow-hidden"></div>
                                </div>
                            </div>

                            <div class="px-5 pt-2 pb-4">
                                <div class="text-center">
                                    <h3 id="m-nama" class="text-xl font-bold text-slate-900 leading-snug"></h3>
                                    <p id="m-email" class="text-sm text-slate-500 truncate"></p>

                                    <div class="flex items-center justify-center flex-wrap gap-2 mt-2">
                                        <span class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-blue-800 bg-blue-50 border border-blue-200 px-3 py-1 rounded-full">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                                            <span id="m-kelas"></span>
                                        </span>
                                        <span id="m-status" class="inline-flex items-center gap-1.5 text-[13px] font-bold px-3 py-1 rounded-full border">
                                            <span id="m-status-titik" class="w-2 h-2 rounded-full"></span>
                                            <span id="m-status-teks"></span>
                                        </span>
                                    </div>

                                    <p id="m-alasan" class="text-[13px] font-medium text-slate-600 leading-snug mt-2 hidden"></p>
                                </div>

                                {{-- tiga angka ringkas --}}
                                <div class="mt-3 grid grid-cols-3 gap-2">
                                    <div class="rounded-2xl border p-2.5 text-center" id="k-aktif">
                                        <p class="text-xs font-bold text-slate-600 leading-tight">Terakhir aktif</p>
                                        <p id="k-aktif-nilai" class="mt-1 text-base font-extrabold leading-tight"></p>
                                    </div>
                                    <div class="rounded-2xl border p-2.5 text-center" id="k-kuis">
                                        <p class="text-xs font-bold text-slate-600 leading-tight">Rata-rata kuis</p>
                                        <p id="k-kuis-nilai" class="mt-1 text-base font-extrabold leading-tight"></p>
                                        <p id="k-kuis-sub" class="mt-0.5 text-xs text-slate-500 leading-tight"></p>
                                    </div>
                                    <div class="rounded-2xl border p-2.5 text-center" id="k-tugas">
                                        <p class="text-xs font-bold text-slate-600 leading-tight">Belum dikumpulkan</p>
                                        <p id="k-tugas-nilai" class="mt-1 text-base font-extrabold leading-tight"></p>
                                        <p id="k-tugas-sub" class="mt-0.5 text-xs text-slate-500 leading-tight"></p>
                                    </div>
                                </div>

                                {{-- progres materi + tugas dalam satu kartu --}}
                                <div class="mt-3 rounded-2xl border border-slate-100 bg-slate-50/60 p-3 space-y-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 shrink-0 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-baseline justify-between gap-2">
                                                <p class="text-sm font-bold text-slate-800 leading-tight">Progres Materi</p>
                                                <p id="m-materi-persen" class="text-lg font-extrabold text-blue-700 leading-none"></p>
                                            </div>
                                            <p id="m-materi-teks" class="text-xs text-slate-500 leading-tight mt-0.5"></p>
                                            <div class="h-2 rounded-full bg-slate-200/70 overflow-hidden mt-1.5">
                                                <div id="m-materi-bar" class="h-full w-0 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 transition-all duration-700 ease-out"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="border-t border-slate-100"></div>

                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 shrink-0 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-baseline justify-between gap-2">
                                                <p class="text-sm font-bold text-slate-800 leading-tight">Tugas Terkumpul</p>
                                                <p id="m-tugas-persen" class="text-lg font-extrabold text-emerald-700 leading-none"></p>
                                            </div>
                                            <p id="m-tugas-teks" class="text-xs text-slate-500 leading-tight mt-0.5"></p>
                                            <div class="h-2 rounded-full bg-slate-200/70 overflow-hidden mt-1.5">
                                                <div id="m-tugas-bar" class="h-full w-0 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all duration-700 ease-out"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- simulasi TKJ --}}
                                <div class="mt-3 rounded-2xl border border-slate-100 bg-slate-50/60 p-3">
                                    <p class="text-sm font-bold text-slate-800 leading-tight">Simulasi TKJ</p>
                                    <div id="m-simulasi" class="mt-2 space-y-2"></div>
                                </div>

                                <p class="text-center text-xs text-slate-500 mt-3">
                                    Bergabung sejak <span id="m-gabung" class="font-semibold text-slate-700"></span>
                                </p>
                            </div>
                        </div>
                        </div>
                    </div>

                    <script>
                        (function () {
                            const data  = @json($detailSiswa);
                            const modal = document.getElementById('modal-siswa');
                            if (!modal) return;

                            const el = function (id) { return document.getElementById(id); };

                            // ================== MODAL DETAIL ==================
                            const STATUS = {
                                aktif:     { label: 'Aktif',           kotak: 'bg-emerald-50 text-emerald-700 border-emerald-200', titik: 'bg-emerald-500' },
                                perhatian: { label: 'Perlu perhatian', kotak: 'bg-amber-50 text-amber-800 border-amber-200',       titik: 'bg-amber-500' },
                                belum:     { label: 'Belum mulai',     kotak: 'bg-slate-100 text-slate-700 border-slate-300',      titik: 'bg-slate-400' },
                            };

                            const NADA = {
                                baik:   'bg-emerald-50/70 border-emerald-200 text-emerald-700',
                                sedang: 'bg-amber-50/70 border-amber-200 text-amber-700',
                                buruk:  'bg-rose-50/70 border-rose-200 text-rose-700',
                                netral: 'bg-slate-50/60 border-slate-200 text-slate-600',
                            };

                            function isiTile(id, nada) {
                                el(id).className = 'rounded-2xl border p-2.5 text-center ' + (NADA[nada] || NADA.netral);
                            }

                            let pemicu = null; // tombol yang membuka modal, fokus dikembalikan ke sini saat ditutup

                            function buka(id, tombol) {
                                const d = data[id];
                                if (!d) return;
                                pemicu = tombol || null;

                                el('m-nama').textContent  = d.nama;
                                el('m-email').textContent = d.email;
                                el('m-kelas').textContent = d.kelas;
                                el('m-gabung').textContent = d.bergabung;

                                const av = el('m-avatar');
                                av.innerHTML = '';
                                if (d.avatar) {
                                    const img = document.createElement('img');
                                    img.src = d.avatar;
                                    img.alt = '';
                                    img.className = 'w-full h-full object-cover';
                                    av.appendChild(img);
                                } else {
                                    av.textContent = d.inisial;
                                }

                                el('m-materi-teks').textContent  = d.materi_total > 0
                                    ? d.materi_selesai + ' dari ' + d.materi_total + ' materi selesai'
                                    : 'Belum ada materi di kelas ini';
                                el('m-materi-persen').textContent = d.materi_persen + '%';

                                el('m-tugas-teks').textContent  = d.tugas_total > 0
                                    ? d.tugas_terkumpul + ' dari ' + d.tugas_total + ' tugas dikumpulkan'
                                    : 'Belum ada tugas di kelas ini';
                                el('m-tugas-persen').textContent = d.tugas_persen + '%';

                                el('m-materi-bar').style.width = '0%';
                                el('m-tugas-bar').style.width  = '0%';

                                // status + alasan
                                const st = STATUS[d.status] || STATUS.belum;
                                el('m-status').className = 'inline-flex items-center gap-1.5 text-[13px] font-bold px-3 py-1 rounded-full border ' + st.kotak;
                                el('m-status-titik').className = 'w-2 h-2 rounded-full ' + st.titik;
                                el('m-status-teks').textContent = st.label;
                                const alasan = el('m-alasan');
                                alasan.textContent = (d.alasan || []).join(' · ');
                                alasan.classList.toggle('hidden', !(d.alasan && d.alasan.length));

                                // tiga angka ringkas
                                isiTile('k-aktif', d.aktif_nada);
                                el('k-aktif-nilai').textContent = d.aktif_teks;
                                el('k-aktif').title = d.aktif_detail || '';

                                isiTile('k-kuis', d.kuis_nada);
                                el('k-kuis-nilai').textContent = d.kuis_rata !== null
                                    ? String(d.kuis_rata).replace('.', ',') : '-';
                                el('k-kuis-sub').textContent = d.kuis_total > 0
                                    ? d.kuis_dikerjakan + ' dari ' + d.kuis_total + ' dikerjakan'
                                    : 'Belum ada kuis';

                                isiTile('k-tugas', d.tugas_nada);
                                el('k-tugas-nilai').textContent = d.tugas_total > 0
                                    ? (d.tugas_belum === 0 ? 'Semua' : d.tugas_belum + ' tugas') : '-';
                                el('k-tugas-sub').textContent = d.tugas_total === 0 ? 'Belum ada tugas'
                                    : (d.tugas_belum === 0 ? 'sudah dikumpulkan'
                                        : (d.tugas_lewat > 0 ? d.tugas_lewat + ' lewat tenggat' : 'belum lewat tenggat'));

                                // simulasi TKJ
                                const kotakSim = el('m-simulasi');
                                kotakSim.innerHTML = '';
                                (d.simulasi || []).forEach(function (s) {
                                    const baris = document.createElement('div');
                                    baris.className = 'flex items-center justify-between gap-3';

                                    const kiri = document.createElement('div');
                                    kiri.className = 'min-w-0';
                                    const nama = document.createElement('p');
                                    nama.className = 'text-sm font-semibold text-slate-800 leading-tight';
                                    nama.textContent = s.nama;
                                    const ket = document.createElement('p');
                                    ket.className = 'text-xs text-slate-500 leading-tight mt-0.5';
                                    ket.textContent = s.dibuka ? s.tahap + ' dari ' + s.total + ' tahap' : 'Belum dicoba';
                                    kiri.appendChild(nama);
                                    kiri.appendChild(ket);

                                    const titik = document.createElement('div');
                                    titik.className = 'flex items-center gap-1.5 shrink-0';
                                    s.langkah.forEach(function (ok) {
                                        const t = document.createElement('span');
                                        t.className = 'w-6 h-6 rounded-full flex items-center justify-center text-xs font-black '
                                            + (ok ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-400');
                                        t.textContent = ok ? '\u2713' : '';
                                        titik.appendChild(t);
                                    });

                                    baris.appendChild(kiri);
                                    baris.appendChild(titik);
                                    kotakSim.appendChild(baris);
                                });

                                modal.classList.remove('hidden');
                                modal.classList.add('block');
                                modal.setAttribute('aria-hidden', 'false');
                                document.body.classList.add('overflow-hidden');
                                el('modal-siswa-tutup').focus();

                                setTimeout(function () {
                                    el('m-materi-bar').style.width = d.materi_persen + '%';
                                    el('m-tugas-bar').style.width  = d.tugas_persen + '%';
                                }, 80);
                            }

                            function tutup() {
                                if (modal.classList.contains('hidden')) return;
                                modal.classList.add('hidden');
                                modal.classList.remove('block');
                                modal.setAttribute('aria-hidden', 'true');
                                document.body.classList.remove('overflow-hidden');
                                if (pemicu) { pemicu.focus(); pemicu = null; }
                            }

                            const daftar = el('list-siswa');
                            const baris  = Array.prototype.slice.call(daftar.querySelectorAll('.baris-siswa'));

                            baris.forEach(function (b) {
                                b.addEventListener('click', function () { buka(b.dataset.id, b); });
                            });
                            el('modal-siswa-tutup').addEventListener('click', tutup);
                            el('modal-siswa-wrap').addEventListener('click', function (e) {
                                if (e.target === this) tutup();
                            });
                            document.addEventListener('keydown', function (e) {
                                if (e.key === 'Escape') tutup();
                            });

                            // ================== CARI + FILTER + URUTKAN ==================
                            const input   = el('cari-siswa');
                            const urut    = el('urut-siswa');
                            const kosong  = el('cari-kosong');
                            const jumlah  = el('jumlah-tampil');
                            const chips   = Array.prototype.slice.call(document.querySelectorAll('.chip-filter'));
                            const RANK    = { perhatian: 0, belum: 1, aktif: 2 };
                            const CHIP_ON  = 'bg-[#1a3266] text-white border-transparent';
                            const CHIP_OFF = 'bg-white text-slate-600 border-slate-200 hover:border-blue-200 hover:bg-blue-50';
                            let filter = 'semua';

                            function bandingNama(a, b) { return a.dataset.nama.localeCompare(b.dataset.nama, 'id'); }

                            function terapkan() {
                                const q = input.value.trim().toLowerCase();

                                // urutkan
                                const mode = urut.value;
                                const terurut = baris.slice().sort(function (a, b) {
                                    let h = 0;
                                    if (mode === 'perhatian') h = RANK[a.dataset.status] - RANK[b.dataset.status];
                                    else if (mode === 'materi') h = Number(a.dataset.materi) - Number(b.dataset.materi);
                                    else if (mode === 'kuis')   h = Number(a.dataset.kuis) - Number(b.dataset.kuis);
                                    return h !== 0 ? h : bandingNama(a, b);
                                });

                                // saring + susun ulang
                                let tampil = 0;
                                terurut.forEach(function (b) {
                                    const cocok = b.dataset.cari.indexOf(q) !== -1
                                        && (filter === 'semua' || b.dataset.status === filter);
                                    b.classList.toggle('hidden', !cocok);
                                    if (cocok) tampil++;
                                    daftar.insertBefore(b, kosong);
                                });

                                jumlah.textContent = tampil;
                                kosong.classList.toggle('hidden', tampil !== 0);

                                chips.forEach(function (c) {
                                    const on = c.dataset.filter === filter;
                                    c.setAttribute('aria-pressed', on ? 'true' : 'false');
                                    c.className = c.className
                                        .replace(CHIP_ON, '').replace(CHIP_OFF, '').replace(/\s+/g, ' ').trim()
                                        + ' ' + (on ? CHIP_ON : CHIP_OFF);
                                });
                            }

                            input.addEventListener('input', terapkan);
                            urut.addEventListener('change', terapkan);
                            chips.forEach(function (c) {
                                c.addEventListener('click', function () {
                                    filter = (filter === c.dataset.filter) ? 'semua' : c.dataset.filter;
                                    terapkan();
                                });
                            });
                            el('reset-filter').addEventListener('click', function () {
                                input.value = '';
                                filter = 'semua';
                                urut.value = 'nama';
                                terapkan();
                            });
                        })();
                    </script>
                    @endpush

                @endif
            </div>

            @push('scripts')
            <script>
                // Salin kode kelas
                (function () {
                    const tombol = document.getElementById('salin-kode');
                    const teks   = document.getElementById('salin-teks');
                    if (!tombol) return;

                    function berhasil() {
                        teks.textContent = 'Tersalin';
                        setTimeout(function () { teks.textContent = 'Salin'; }, 1600);
                    }

                    tombol.addEventListener('click', function () {
                        const kode = tombol.dataset.kode;
                        try {
                            if (navigator.clipboard && window.isSecureContext) {
                                navigator.clipboard.writeText(kode).then(berhasil);
                                return;
                            }
                            const ta = document.createElement('textarea');
                            ta.value = kode;
                            ta.style.position = 'fixed';
                            ta.style.opacity = '0';
                            document.body.appendChild(ta);
                            ta.select();
                            document.execCommand('copy');
                            document.body.removeChild(ta);
                            berhasil();
                        } catch (e) { /* abaikan: kode tetap bisa disalin manual */ }
                    });
                })();
            </script>
            @endpush

        @endif

    @endif

@endsection
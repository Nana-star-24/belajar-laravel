@extends('layouts.app')
@section('title', 'Rekap Nilai Siswa - Konekta')
@section('page-title', 'Rekap Nilai')

@section('content')

@php
    // 85 -> 85, 72.5 -> 72.5, null -> –
    $fmt = fn ($n) => $n === null ? '–' : (floor($n) == $n ? (int) $n : round($n, 1));

    // Warna sel menurut nilai (sama dengan halaman rekap nilai siswa)
    $warnaSel = function ($n) {
        if ($n === null) return 'bg-slate-50 text-slate-400';
        if ($n >= 85)    return 'bg-emerald-50 text-emerald-700';
        if ($n >= 75)    return 'bg-sky-50 text-sky-700';
        if ($n >= 60)    return 'bg-amber-50 text-amber-700';
        return 'bg-rose-50 text-rose-700';
    };

    $warnaTeks = function ($n) {
        if ($n === null) return 'text-slate-300';
        if ($n >= 85)    return 'text-emerald-600';
        if ($n >= 75)    return 'text-sky-600';
        if ($n >= 60)    return 'text-amber-600';
        return 'text-rose-600';
    };

    // Kotak angka. Isinya hanya angka hasil hitung, aman ditulis tanpa escape.
    $chip = fn ($n) => '<span class="inline-flex min-w-[2.75rem] justify-center px-2 py-1 rounded-lg text-sm font-bold ' . $warnaSel($n) . '">' . $fmt($n) . '</span>';

    // Tingkat awal yang ditampilkan di tab Kurikulum TKJ: ikut nama kelas ("XI TKJ 1" -> 11)
    $tingkatAwal = 10;
    if ($kelas && preg_match('/\b(XII|XI|X)\b/i', $kelas->nama_kelas, $cocok)) {
        $tingkatAwal = ['X' => 10, 'XI' => 11, 'XII' => 12][strtoupper($cocok[1])];
    }
@endphp

{{-- ================= HERO ================= --}}
<div class="relative overflow-hidden rounded-[26px] mb-7
            bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
            px-6 py-7 md:px-8 md:py-8
            shadow-xl shadow-blue-950/10 animate-fade-up">

    <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
    <div class="absolute right-20 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Rekap Nilai Siswa</h2>

            <p class="text-blue-100/80 text-sm md:text-base mt-2 max-w-xl leading-relaxed">
                Nilai semua siswa dari asesmen formatif, sumatif, dan kurikulum TKJ dalam satu tempat.
            </p>
        </div>

        @if ($kelas)
            <div class="flex items-center gap-3">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4 min-w-[120px]">
                    <p class="text-blue-100/70 text-xs mb-1">Siswa</p>
                    <p class="text-2xl font-bold text-white">{{ $rekap['baris']->count() }}</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4 min-w-[120px]">
                    <p class="text-blue-100/70 text-xs mb-1">Asesmen</p>
                    <p class="text-2xl font-bold text-white">{{ $rekap['kuis']->count() }}</p>
                </div>
            </div>
        @endif
    </div>
</div>

@if (! $kelas)

    {{-- ================= BELUM ADA KELAS ================= --}}
    <div class="bg-white rounded-[26px] border border-slate-100 shadow-sm p-10 md:p-14 text-center animate-fade-up">
        <h3 class="text-lg font-bold text-slate-800 mb-2">Belum ada kelas yang kamu ampu</h3>
        <p class="text-sm text-slate-500 max-w-md mx-auto leading-relaxed mb-5">
            Rekap nilai muncul setelah kamu mengampu minimal satu mata pelajaran di sebuah kelas.
        </p>
        <a href="{{ route('guru.kelas.index') }}"
           class="inline-flex items-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#254a91] text-white text-sm font-semibold rounded-xl px-5 py-2.5 hover:brightness-110 transition">
            Buka Kelola Kelas
        </a>
    </div>

@else

    {{-- ================= PILIH KELAS ================= --}}
    <div class="mb-6 animate-fade-up">
        <p class="text-sm text-slate-500 mb-2.5">Pilih kelas</p>
        <div class="flex flex-wrap gap-2">
            @foreach ($daftarKelas as $k)
                <a href="{{ route('guru.rekap-nilai.index', ['kelas' => $k->id]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border transition
                          {{ $k->id === $kelas->id
                                ? 'bg-[#1a3266] border-[#1a3266] text-white shadow-sm'
                                : 'bg-white border-slate-200 text-slate-600 hover:border-indigo-300 hover:text-indigo-700' }}">
                    {{ $k->nama_kelas }}
                    <span class="text-xs font-medium {{ $k->id === $kelas->id ? 'text-blue-200' : 'text-slate-400' }}">
                        {{ $k->siswa_count }} siswa
                    </span>
                </a>
            @endforeach
        </div>
        @if ($kelas->tahun_ajaran)
            <p class="text-xs text-slate-400 mt-2">Periode {{ $kelas->tahun_ajaran }} {{ $kelas->semester }}</p>
        @endif
    </div>

    @if ($rekap['baris']->isEmpty())

        <div class="bg-white rounded-[26px] border border-slate-100 shadow-sm p-10 md:p-14 text-center animate-fade-up">
            <h3 class="text-lg font-bold text-slate-800 mb-2">Belum ada siswa di {{ $kelas->nama_kelas }}</h3>
            <p class="text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
                Bagikan kode kelas
                @if ($kelas->kode_kelas)
                    <span class="font-semibold text-slate-700">{{ $kelas->kode_kelas }}</span>
                @endif
                ke siswa. Nilai mereka akan muncul di sini setelah mereka bergabung.
            </p>
        </div>

    @else

        {{-- ================= RINGKASAN KELAS ================= --}}
        @php
            $kartu = [
                ['Formatif', $rekap['stat']['formatif']],
                ['Sumatif', $rekap['stat']['sumatif']],
                ['Latihan TKJ', $rekap['stat']['latihan']],
                ['Ujian Semester TKJ', $rekap['stat']['ujian']],
            ];
            $jumlahSiswa = $rekap['baris']->count();
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6 animate-fade-up">
            @foreach ($kartu as [$label, $s])
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="text-4xl font-black mt-1 {{ $warnaTeks($s['rata']) }}">{{ $fmt($s['rata']) }}</p>
                    <p class="text-xs text-slate-400 mt-1">
                        Rata-rata kelas &middot; {{ $s['siswa'] }} dari {{ $jumlahSiswa }} siswa punya nilai
                    </p>
                </div>
            @endforeach
        </div>

        {{-- ================= TOOLBAR ================= --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-3 mb-4 flex flex-col xl:flex-row xl:items-center gap-3 animate-fade-up">

            <div class="flex bg-slate-100 rounded-xl p-1 gap-1 overflow-x-auto" role="tablist">
                @foreach ([['ringkasan', 'Ringkasan'], ['asesmen', 'Asesmen Mata Pelajaran'], ['tkj', 'Kurikulum TKJ']] as [$id, $nama])
                    <button type="button" role="tab" data-tab="{{ $id }}"
                            class="tab-btn whitespace-nowrap px-4 py-2 rounded-lg text-sm font-semibold transition text-slate-500 hover:text-slate-800">
                        {{ $nama }}
                    </button>
                @endforeach
            </div>

            <div class="flex-1"></div>

            <div class="flex flex-col sm:flex-row gap-2 sm:items-center">
                <input type="search" id="cari-siswa" placeholder="Cari nama siswa" autocomplete="off"
                       class="w-full sm:w-56 rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-300">

                <select id="urut-siswa"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-600 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    <option value="nama">Urutkan: Nama A-Z</option>
                    <option value="tinggi">Urutkan: Nilai tertinggi</option>
                    <option value="rendah">Urutkan: Nilai terendah</option>
                </select>

                <a href="{{ route('guru.rekap-nilai.ekspor', ['kelas' => $kelas->id]) }}"
                   class="inline-flex items-center justify-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#254a91] text-white text-sm font-semibold rounded-xl px-4 py-2 hover:brightness-110 transition whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                    Unduh CSV
                </a>
            </div>
        </div>

        <p id="info-hasil" class="text-xs text-slate-400 mb-3 px-1" aria-live="polite"></p>


        {{-- ============================================================ --}}
        {{-- TAB 1: RINGKASAN                                              --}}
        {{-- ============================================================ --}}
        <section data-panel="ringkasan" class="hidden">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-x-auto">
                <table class="w-full text-sm min-w-[860px]">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-left">
                            <th class="px-4 py-3 font-semibold w-12">No</th>
                            <th class="px-4 py-3 font-semibold">Siswa</th>
                            <th class="px-3 py-3 font-semibold text-center">Formatif</th>
                            <th class="px-3 py-3 font-semibold text-center">Sumatif</th>
                            <th class="px-3 py-3 font-semibold text-center">Latihan TKJ</th>
                            @foreach ($tingkatList as $label)
                                <th class="px-3 py-3 font-semibold text-center">Ujian {{ $label }}</th>
                            @endforeach
                            <th class="px-4 py-3 font-semibold text-center">Rata-rata</th>
                        </tr>
                    </thead>

                    <tbody data-rows class="divide-y divide-slate-100">
                        @foreach ($rekap['baris'] as $b)
                            @php $s = $b['siswa']; @endphp
                            <tr data-siswa data-nama="{{ mb_strtolower($s->name) }}" data-urut="{{ $loop->index }}"
                                data-nilai="{{ $b['gabungan'] ?? -1 }}" class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 text-slate-400 nomor">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm font-semibold shrink-0 overflow-hidden">
                                            @if ($s->avatarUrl())
                                                <img src="{{ $s->avatarUrl() }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                {{ strtoupper(mb_substr($s->name, 0, 1)) }}
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-800 truncate">{{ $s->name }}</p>
                                            <p class="text-xs text-slate-400 truncate">{{ $s->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {!! $chip($b['formatif']['rata']) !!}
                                    @if ($b['formatif']['total'] > 0)
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $b['formatif']['dinilai'] }}/{{ $b['formatif']['total'] }} dinilai</p>
                                    @endif
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {!! $chip($b['sumatif']['rata']) !!}
                                    @if ($b['sumatif']['total'] > 0)
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $b['sumatif']['dinilai'] }}/{{ $b['sumatif']['total'] }} dinilai</p>
                                    @endif
                                </td>

                                <td class="px-3 py-3 text-center">
                                    {!! $chip($b['latihan']['rata']) !!}
                                    @if ($b['latihan']['dilatih'] > 0)
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $b['latihan']['lulus'] }}/{{ $b['latihan']['dilatih'] }} lulus</p>
                                    @endif
                                </td>

                                @foreach ($tingkatList as $tingkat => $label)
                                    @php $u = $b['ujian'][$tingkat] ?? null; @endphp
                                    <td class="px-3 py-3 text-center">
                                        {!! $chip($u['skor'] ?? null) !!}
                                    </td>
                                @endforeach

                                <td class="px-4 py-3 text-center">{!! $chip($b['gabungan']) !!}</td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr class="bg-slate-50 border-t border-slate-200">
                            <td></td>
                            <td class="px-4 py-3 font-semibold text-slate-600">Rata-rata kelas</td>
                            <td class="px-3 py-3 text-center">{!! $chip($rekap['stat']['formatif']['rata']) !!}</td>
                            <td class="px-3 py-3 text-center">{!! $chip($rekap['stat']['sumatif']['rata']) !!}</td>
                            <td class="px-3 py-3 text-center">{!! $chip($rekap['stat']['latihan']['rata']) !!}</td>
                            @foreach ($tingkatList as $tingkat => $label)
                                @php
                                    $skorUjian = $rekap['baris']->map(fn ($b) => $b['ujian'][$tingkat]['skor'] ?? null)->filter(fn ($n) => $n !== null);
                                @endphp
                                <td class="px-3 py-3 text-center">{!! $chip($skorUjian->isNotEmpty() ? round($skorUjian->avg(), 1) : null) !!}</td>
                            @endforeach
                            <td class="px-4 py-3 text-center">{!! $chip($rekap['stat']['gabungan']['rata']) !!}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <p class="text-xs text-slate-400 mt-3 px-1 leading-relaxed">
                Kolom Rata-rata adalah rata-rata dari komponen yang sudah punya nilai (formatif, sumatif, latihan TKJ, ujian semester TKJ), dengan bobot sama.
                Latihan dan ujian TKJ memakai skor terbaik tiap siswa. Asesmen yang hanya berupa file tidak ikut dihitung.
            </p>
        </section>


        {{-- ============================================================ --}}
        {{-- TAB 2: ASESMEN MATA PELAJARAN                                 --}}
        {{-- ============================================================ --}}
        <section data-panel="asesmen" class="hidden">
            @if ($rekap['kuis']->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-10 text-center">
                    <h3 class="text-base font-bold text-slate-800 mb-1">Belum ada asesmen bernilai di {{ $kelas->nama_kelas }}</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto mb-4">
                        Asesmen formatif atau sumatif yang berisi soal akan muncul di sini beserta nilai tiap siswa.
                    </p>
                    <a href="{{ route('guru.kuis.create') }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#254a91] text-white text-sm font-semibold rounded-xl px-5 py-2.5 hover:brightness-110 transition">
                        Buat asesmen
                    </a>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-x-auto">
                    <table class="w-full text-sm" style="min-width: {{ 280 + $rekap['kuis']->count() * 130 + 220 }}px">
                        <thead>
                            {{-- Baris 1: mata pelajaran --}}
                            <tr class="bg-slate-50 text-slate-600">
                                <th rowspan="2" class="sticky left-0 z-20 bg-slate-50 px-4 py-3 text-left font-semibold min-w-[220px] border-r border-slate-100">Siswa</th>
                                @foreach ($rekap['kolomMapel'] as $m)
                                    <th colspan="{{ $m['kuis']->count() }}"
                                        class="px-3 py-2.5 text-center font-semibold border-l border-slate-200">
                                        {{ $m['pengampu']->mapel->nama_mapel }}
                                    </th>
                                @endforeach
                                <th colspan="2" class="px-3 py-2.5 text-center font-semibold border-l border-slate-200">Rata-rata siswa</th>
                            </tr>
                            {{-- Baris 2: tiap asesmen --}}
                            <tr class="bg-slate-50 text-slate-500">
                                @foreach ($rekap['kolomMapel'] as $m)
                                    @foreach ($m['kuis'] as $k)
                                        <th class="px-3 py-2 text-center font-medium w-[130px] {{ $loop->first ? 'border-l border-slate-200' : '' }}">
                                            <a href="{{ route('guru.kuis.rekap', $k) }}" title="{{ $k->judul }}: buka rekap detail"
                                               class="block leading-snug text-slate-700 hover:text-indigo-700">
                                                {{ \Illuminate\Support\Str::limit($k->judul, 26) }}
                                            </a>
                                            <span class="text-[11px] font-medium {{ $k->jenis === 'sumatif' ? 'text-fuchsia-600' : 'text-sky-600' }}">
                                                {{ ucfirst($k->jenis) }}
                                            </span>
                                        </th>
                                    @endforeach
                                @endforeach
                                <th class="px-3 py-2 text-center font-medium border-l border-slate-200 w-[100px]">Formatif</th>
                                <th class="px-3 py-2 text-center font-medium w-[100px]">Sumatif</th>
                            </tr>
                        </thead>

                        <tbody data-rows class="divide-y divide-slate-100">
                            @foreach ($rekap['baris'] as $b)
                                @php $s = $b['siswa']; @endphp
                                <tr data-siswa data-nama="{{ mb_strtolower($s->name) }}" data-urut="{{ $loop->index }}"
                                    data-nilai="{{ $b['gabungan'] ?? -1 }}" class="group">
                                    <td class="sticky left-0 z-10 bg-white group-hover:bg-slate-50 px-4 py-3 border-r border-slate-100">
                                        <p class="font-semibold text-slate-800 truncate max-w-[200px]">{{ $s->name }}</p>
                                    </td>

                                    @foreach ($rekap['kuis'] as $k)
                                        @php $c = $b['kuis'][$k->id]; @endphp
                                        <td class="px-3 py-3 text-center group-hover:bg-slate-50/70">
                                            @switch($c['status'])
                                                @case('dinilai')
                                                    {!! $chip($c['nilai']) !!}
                                                    @break
                                                @case('menunggu')
                                                    <span class="text-xs font-medium text-amber-600">Menunggu nilai</span>
                                                    @break
                                                @case('mengerjakan')
                                                    <span class="text-xs font-medium text-sky-600">Mengerjakan</span>
                                                    @break
                                                @default
                                                    <span class="text-slate-300">–</span>
                                            @endswitch
                                        </td>
                                    @endforeach

                                    <td class="px-3 py-3 text-center border-l border-slate-200 group-hover:bg-slate-50/70">{!! $chip($b['formatif']['rata']) !!}</td>
                                    <td class="px-3 py-3 text-center group-hover:bg-slate-50/70">{!! $chip($b['sumatif']['rata']) !!}</td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr class="bg-slate-50 border-t border-slate-200">
                                <td class="sticky left-0 z-10 bg-slate-50 px-4 py-3 font-semibold text-slate-600 border-r border-slate-100">Rata-rata kelas</td>
                                @foreach ($rekap['kuis'] as $k)
                                    <td class="px-3 py-3 text-center">{!! $chip($rekap['rataKuis'][$k->id]) !!}</td>
                                @endforeach
                                <td class="px-3 py-3 text-center border-l border-slate-200">{!! $chip($rekap['stat']['formatif']['rata']) !!}</td>
                                <td class="px-3 py-3 text-center">{!! $chip($rekap['stat']['sumatif']['rata']) !!}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <p class="text-xs text-slate-400 mt-3 px-1">
                    Hanya mata pelajaran yang kamu ampu di {{ $kelas->nama_kelas }}. Klik judul asesmen untuk melihat rekap detail jawaban per siswa.
                </p>
            @endif
        </section>


        {{-- ============================================================ --}}
        {{-- TAB 3: KURIKULUM TKJ                                          --}}
        {{-- ============================================================ --}}
        <section data-panel="tkj" class="hidden">

            <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="text-sm text-slate-500 mr-1">Tingkat</span>
                @foreach ($tingkatList as $tingkat => $label)
                    <button type="button" data-tingkat-btn="{{ $tingkat }}"
                            class="tingkat-btn px-4 py-1.5 rounded-xl text-sm font-semibold border transition border-slate-200 bg-white text-slate-600 hover:border-indigo-300">
                        Kelas {{ $label }}
                    </button>
                @endforeach
            </div>

            @foreach ($tingkatList as $tingkat => $label)
                @php $mapelIni = $rekap['mapelTkj']->where('tingkat', $tingkat)->values(); @endphp

                <div data-tingkat-panel="{{ $tingkat }}" class="hidden">
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-x-auto">
                        <table class="w-full text-sm" style="min-width: {{ 260 + $mapelIni->count() * 150 + 170 }}px">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600 align-bottom">
                                    <th class="sticky left-0 z-20 bg-slate-50 px-4 py-3 text-left font-semibold min-w-[220px] border-r border-slate-100">Siswa</th>
                                    @foreach ($mapelIni as $m)
                                        <th class="px-3 py-3 text-center font-medium w-[150px] border-l border-slate-200">
                                            <span class="block text-slate-700 leading-snug">{{ $m->nama }}</span>
                                            <span class="text-[11px] text-slate-400 font-normal">{{ $rekap['totalMateri'][$m->id] ?? 0 }} materi</span>
                                        </th>
                                    @endforeach
                                    <th class="px-3 py-3 text-center font-semibold w-[170px] border-l border-slate-200">
                                        Ujian Semester {{ $label }}
                                    </th>
                                </tr>
                            </thead>

                            <tbody data-rows class="divide-y divide-slate-100">
                                @foreach ($rekap['baris'] as $b)
                                    @php $s = $b['siswa']; $u = $b['ujian'][$tingkat] ?? null; @endphp
                                    <tr data-siswa data-nama="{{ mb_strtolower($s->name) }}" data-urut="{{ $loop->index }}"
                                        data-nilai="{{ $b['gabungan'] ?? -1 }}" class="group">
                                        <td class="sticky left-0 z-10 bg-white group-hover:bg-slate-50 px-4 py-3 border-r border-slate-100">
                                            <p class="font-semibold text-slate-800 truncate max-w-[200px]">{{ $s->name }}</p>
                                        </td>

                                        @foreach ($mapelIni as $m)
                                            @php $d = $b['tkjMapel'][$m->id] ?? null; @endphp
                                            <td class="px-3 py-3 text-center border-l border-slate-100 group-hover:bg-slate-50/70">
                                                @if ($d)
                                                    {!! $chip($d['rata']) !!}
                                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                                        {{ $d['lulus'] }}/{{ $rekap['totalMateri'][$m->id] ?? 0 }} lulus
                                                    </p>
                                                @else
                                                    <span class="text-slate-300">–</span>
                                                @endif
                                            </td>
                                        @endforeach

                                        <td class="px-3 py-3 text-center border-l border-slate-200 group-hover:bg-slate-50/70">
                                            @if ($u)
                                                {!! $chip($u['skor']) !!}
                                                <p class="text-[11px] mt-0.5 {{ $u['lulus'] ? 'text-emerald-600' : 'text-slate-400' }}">
                                                    {{ $u['lulus'] ? 'Lulus' : 'Belum lulus' }} &middot; {{ $u['percobaan'] }}x coba
                                                </p>
                                            @else
                                                <span class="text-slate-300">–</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr class="bg-slate-50 border-t border-slate-200">
                                    <td class="sticky left-0 z-10 bg-slate-50 px-4 py-3 font-semibold text-slate-600 border-r border-slate-100">Rata-rata kelas</td>
                                    @foreach ($mapelIni as $m)
                                        @php
                                            $rataMapel = $rekap['baris']->map(fn ($b) => $b['tkjMapel'][$m->id]['rata'] ?? null)->filter(fn ($n) => $n !== null);
                                        @endphp
                                        <td class="px-3 py-3 text-center border-l border-slate-100">{!! $chip($rataMapel->isNotEmpty() ? round($rataMapel->avg(), 1) : null) !!}</td>
                                    @endforeach
                                    @php
                                        $rataUjian = $rekap['baris']->map(fn ($b) => $b['ujian'][$tingkat]['skor'] ?? null)->filter(fn ($n) => $n !== null);
                                    @endphp
                                    <td class="px-3 py-3 text-center border-l border-slate-200">{!! $chip($rataUjian->isNotEmpty() ? round($rataUjian->avg(), 1) : null) !!}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if ($mapelIni->isEmpty())
                        <p class="text-xs text-slate-400 mt-3 px-1">
                            Belum ada mata pelajaran TKJ untuk kelas {{ $label }}. Tambahkan di menu Kelola Mapel.
                        </p>
                    @endif
                </div>
            @endforeach

            <p class="text-xs text-slate-400 mt-3 px-1 leading-relaxed">
                Nilai tiap mata pelajaran adalah rata-rata skor terbaik latihan per materi. Keterangan "lulus" menunjukkan jumlah materi yang lulus (skor minimal {{ $nilaiLulus }}) dari seluruh materi yang dipublikasikan.
                Kurikulum TKJ berlaku untuk semua siswa, jadi nilainya tidak bergantung pada mata pelajaran yang kamu ampu.
            </p>
        </section>

    @endif
@endif

@endsection

@if ($kelas && $rekap['baris']->isNotEmpty())
@push('scripts')
<script>
(function () {
    const tabBtns = document.querySelectorAll('[data-tab]');
    const panels = document.querySelectorAll('[data-panel]');
    const tingkatBtns = document.querySelectorAll('[data-tingkat-btn]');
    const tingkatPanels = document.querySelectorAll('[data-tingkat-panel]');
    const cari = document.getElementById('cari-siswa');
    const urut = document.getElementById('urut-siswa');
    const info = document.getElementById('info-hasil');
    const total = {{ $rekap['baris']->count() }};

    const aktifCls = ['bg-white', 'text-[#16305e]', 'shadow-sm'];
    const pasifCls = ['text-slate-500'];

    function tampilTab(nama) {
        if (!document.querySelector('[data-panel="' + nama + '"]')) nama = 'ringkasan';

        panels.forEach(p => p.classList.toggle('hidden', p.dataset.panel !== nama));
        tabBtns.forEach(b => {
            const on = b.dataset.tab === nama;
            aktifCls.forEach(c => b.classList.toggle(c, on));
            pasifCls.forEach(c => b.classList.toggle(c, !on));
            b.setAttribute('aria-selected', on ? 'true' : 'false');
        });

        history.replaceState(null, '', '#' + nama);
    }

    function tampilTingkat(t) {
        tingkatPanels.forEach(p => p.classList.toggle('hidden', p.dataset.tingkatPanel !== String(t)));
        tingkatBtns.forEach(b => {
            const on = b.dataset.tingkatBtn === String(t);
            ['bg-[#1a3266]', 'border-[#1a3266]', 'text-white'].forEach(c => b.classList.toggle(c, on));
            ['bg-white', 'text-slate-600', 'border-slate-200'].forEach(c => b.classList.toggle(c, !on));
        });
    }

    function urutkan() {
        const mode = urut.value;

        document.querySelectorAll('tbody[data-rows]').forEach(tbody => {
            const rows = Array.from(tbody.querySelectorAll('tr[data-siswa]'));

            rows.sort((a, b) => {
                if (mode === 'tinggi') return parseFloat(b.dataset.nilai) - parseFloat(a.dataset.nilai) || a.dataset.urut - b.dataset.urut;
                if (mode === 'rendah') {
                    // siswa yang belum punya nilai (-1) tetap di bawah
                    const na = parseFloat(a.dataset.nilai), nb = parseFloat(b.dataset.nilai);
                    if (na < 0 && nb >= 0) return 1;
                    if (nb < 0 && na >= 0) return -1;
                    return na - nb || a.dataset.urut - b.dataset.urut;
                }
                return a.dataset.urut - b.dataset.urut;
            });

            rows.forEach(r => tbody.appendChild(r));
        });

        saring();
    }

    function saring() {
        const kata = cari.value.trim().toLowerCase();
        let tampil = 0;

        document.querySelectorAll('tbody[data-rows]').forEach(tbody => {
            let nomor = 0;
            tbody.querySelectorAll('tr[data-siswa]').forEach(r => {
                const cocok = r.dataset.nama.includes(kata);
                r.classList.toggle('hidden', !cocok);
                if (cocok) {
                    nomor++;
                    const el = r.querySelector('.nomor');
                    if (el) el.textContent = nomor;
                }
            });
            tampil = nomor;
        });

        info.textContent = kata
            ? (tampil === 0 ? 'Tidak ada siswa dengan nama "' + cari.value.trim() + '".' : 'Menampilkan ' + tampil + ' dari ' + total + ' siswa.')
            : '';
    }

    tabBtns.forEach(b => b.addEventListener('click', () => tampilTab(b.dataset.tab)));
    tingkatBtns.forEach(b => b.addEventListener('click', () => tampilTingkat(b.dataset.tingkatBtn)));
    cari.addEventListener('input', saring);
    urut.addEventListener('change', urutkan);

    tampilTab(location.hash.replace('#', '') || 'ringkasan');
    tampilTingkat({{ $tingkatAwal }});
})();
</script>
@endpush
@endif
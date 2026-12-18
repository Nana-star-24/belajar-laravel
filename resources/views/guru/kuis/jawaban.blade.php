@extends('layouts.app')
@section('title', 'Rekap Nilai - Konekta')
@section('page-title', 'Rekap: ' . $kuis->judul)

@section('content')
    {{-- kartu notifikasi & konfirmasi hapus (tengah layar) --}}
    @include('siswa.kuis._notif-jawaban')

    @php
        $tz = 'Asia/Jakarta';
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
        $batasTuntas = 75;
        $totalSiswa = $daftarSiswa->count();
        $fokus = (int) session('fokus_pengumpulan');

        // urutan: yang sudah dinilai (nilai tertinggi dulu), lalu yang belum dinilai (paling lama menunggu dulu)
        $semua = $sudahKumpul->map(fn ($s) => $pengumpulan[$s->id]);
        $dinilaiList = $semua->filter(fn ($p) => $p->sudahDinilai())->sortByDesc(fn ($p) => (float) $p->nilai)->values();
        $belumDinilaiList = $semua->reject(fn ($p) => $p->sudahDinilai())->sortBy('waktu_kumpul')->values();
        $urut = $dinilaiList->concat($belumDinilaiList);

        $jumlahKumpul = $semua->count();
        $jumlahDinilai = $dinilaiList->count();
        $tuntas = $dinilaiList->filter(fn ($p) => (float) $p->nilai >= $batasTuntas)->count();
        $tertinggi = $dinilaiList->first();
        $terendah = $dinilaiList->last();

        $persen = fn ($bagian, $total) => $total > 0 ? (int) round($bagian / $total * 100) : 0;
        $persenKumpul = $persen($jumlahKumpul, $totalSiswa);
        $persenDinilai = $persen($jumlahDinilai, $jumlahKumpul);

        // peringkat: nilai sama = peringkat sama
        $peringkat = [];
        $prev = null; $rankSekarang = 0;
        foreach ($dinilaiList as $i => $h) {
            if ($prev === null || (float) $h->nilai !== (float) $prev) { $rankSekarang = $i + 1; }
            $peringkat[$h->id] = $rankSekarang;
            $prev = $h->nilai;
        }

        $rentang = [
            ['label' => '90 – 100', 'min' => 90, 'max' => 1000, 'bar' => 'from-emerald-400 to-emerald-600', 'dot' => 'bg-emerald-500'],
            ['label' => '75 – 89',  'min' => 75, 'max' => 90,   'bar' => 'from-sky-400 to-blue-600',        'dot' => 'bg-sky-500'],
            ['label' => '50 – 74',  'min' => 50, 'max' => 75,   'bar' => 'from-amber-300 to-amber-500',     'dot' => 'bg-amber-400'],
            ['label' => '0 – 49',   'min' => -1, 'max' => 50,   'bar' => 'from-rose-400 to-rose-600',       'dot' => 'bg-rose-500'],
        ];
        foreach ($rentang as $k => $r) {
            $rentang[$k]['jumlah'] = $dinilaiList->filter(fn ($h) => (float) $h->nilai >= $r['min'] && (float) $h->nilai < $r['max'])->count();
        }

        $warnaNilai = fn ($n) => $n === null ? 'text-amber-700 bg-amber-50 ring-amber-200'
            : ($n >= 90 ? 'text-emerald-700 bg-emerald-50 ring-emerald-200'
            : ($n >= $batasTuntas ? 'text-sky-700 bg-sky-50 ring-sky-200'
            : ($n >= 50 ? 'text-amber-700 bg-amber-50 ring-amber-200' : 'text-rose-700 bg-rose-50 ring-rose-200')));
        $warnaBar = fn ($n) => $n === null ? 'from-slate-200 to-slate-300'
            : ($n >= 90 ? 'from-emerald-400 to-emerald-600'
            : ($n >= $batasTuntas ? 'from-sky-400 to-blue-600'
            : ($n >= 50 ? 'from-amber-300 to-amber-500' : 'from-rose-400 to-rose-600')));

        $inisial = fn ($nama) => collect(preg_split('/\s+/', trim($nama)))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
        $sumatif = ($kuis->jenis ?? 'formatif') === 'sumatif';
        $cincin = $rataRata !== null ? min(100, max(0, (float) $rataRata)) * 3.6 : 0;
        $urlKembali = $kuis->pengampu_id
            ? route('guru.kelas.show', [$kuis->pengampu_id, 'tab' => $kuis->jenis ?? 'formatif'])
            : route('guru.kuis.index');
    @endphp

    <div class="w-full max-w-none px-1 md:px-4 xl:px-8 space-y-6">

        {{-- ============ HERO ============ --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-6 py-7 md:px-10 md:py-9 shadow-lg shadow-blue-900/15 animate-fade-up">
            <div class="absolute -right-10 -top-14 w-56 h-56 rounded-full bg-white/10"></div>
            <div class="absolute right-32 -bottom-20 w-40 h-40 rounded-full bg-white/10"></div>
            <div class="absolute inset-0 opacity-[.1]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

            <div class="relative flex flex-col md:flex-row md:items-center gap-6 md:gap-8">
                <div class="min-w-0 flex-1">
                    <a href="{{ $urlKembali }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-white/80 hover:text-white mb-3 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        Kembali ke asesmen
                    </a>

                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-white/90 bg-white/15 border border-white/10 px-2.5 py-1 rounded-full mb-2">
                        <span class="w-1.5 h-1.5 rounded-full {{ $sumatif ? 'bg-amber-300' : 'bg-emerald-300' }}"></span>
                        Rekap Nilai &middot; {{ ucfirst($kuis->jenis ?? 'formatif') }}
                    </span>
                    <h2 class="text-2xl md:text-4xl font-bold text-white leading-tight break-words">{{ $kuis->judul }}</h2>

                    <div class="flex flex-wrap items-center gap-2 mt-4">
                        @if ($kuis->kelas)
                            <span class="inline-flex items-center gap-1.5 text-sm font-medium text-white/90 bg-white/10 border border-white/15 px-3 py-1 rounded-full">🏫 {{ $kuis->kelas->nama_kelas }}</span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 text-sm font-medium text-white/90 bg-white/10 border border-white/15 px-3 py-1 rounded-full">📎 Berbentuk file &middot; dinilai manual</span>
                        <span class="inline-flex items-center gap-1.5 text-sm font-medium text-white/90 bg-white/10 border border-white/15 px-3 py-1 rounded-full">👥 {{ $totalSiswa }} siswa</span>
                    </div>
                </div>

                {{-- cincin rata-rata --}}
                <div class="shrink-0 flex items-center gap-4 self-start md:self-center">
                    <div class="relative w-28 h-28 md:w-32 md:h-32 rounded-full p-[9px]" style="background: conic-gradient(#fff {{ $cincin }}deg, rgba(255,255,255,.18) 0deg);">
                        <div class="w-full h-full rounded-full bg-[#1b3a78] flex flex-col items-center justify-center">
                            <span class="text-3xl md:text-4xl font-extrabold text-white leading-none">{{ $rataRata !== null ? $fmt($rataRata) : '–' }}</span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-blue-100/80 mt-1">Rata-rata</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ KARTU STATISTIK ============ --}}
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 animate-fade-up stagger-1">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Sudah mengumpulkan</p>
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">📥</span>
                </div>
                <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $jumlahKumpul }}<span class="text-base font-semibold text-slate-400"> / {{ $totalSiswa }}</span></p>
                <div class="h-2 rounded-full bg-slate-100 mt-3 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-indigo-600" style="width: {{ $persenKumpul }}%"></div>
                </div>
                <p class="text-xs text-slate-400 mt-1.5">{{ $persenKumpul }}% siswa</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 animate-fade-up stagger-2">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Sudah dinilai</p>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">✍️</span>
                </div>
                <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $jumlahDinilai }}<span class="text-base font-semibold text-slate-400"> / {{ $jumlahKumpul }}</span></p>
                <div class="h-2 rounded-full bg-slate-100 mt-3 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-emerald-600" style="width: {{ $persenDinilai }}%"></div>
                </div>
                <p class="text-xs text-slate-400 mt-1.5">{{ $jumlahDinilai ? $tuntas . ' tuntas (≥ ' . $batasTuntas . ')' : 'Belum ada nilai' }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 animate-fade-up stagger-3">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Tertinggi</p>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg">🏆</span>
                </div>
                <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $tertinggi ? $fmt($tertinggi->nilai) : '–' }}</p>
                <p class="text-sm text-slate-500 mt-3 truncate">{{ $tertinggi?->user?->name ?? 'Belum ada nilai' }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 animate-fade-up stagger-4">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Terendah</p>
                    <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-lg">📉</span>
                </div>
                <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $terendah ? $fmt($terendah->nilai) : '–' }}</p>
                <p class="text-sm text-slate-500 mt-3 truncate">{{ $terendah?->user?->name ?? 'Belum ada nilai' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">

            {{-- ============ SAMPING: sebaran + belum mengumpulkan ============ --}}
            <div class="space-y-6 order-2">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 animate-fade-up stagger-3">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white flex items-center justify-center text-lg shadow-sm">📊</span>
                        <div>
                            <h3 class="font-semibold text-slate-800 leading-tight">Sebaran Nilai</h3>
                            <p class="text-sm text-slate-400">Dari {{ $jumlahDinilai }} siswa yang sudah dinilai</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach ($rentang as $r)
                            @php $pr = $persen($r['jumlah'], $jumlahDinilai); @endphp
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5">
                                    <span class="inline-flex items-center gap-2 font-medium text-slate-600">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $r['dot'] }}"></span>{{ $r['label'] }}
                                    </span>
                                    <span class="font-semibold text-slate-700">{{ $r['jumlah'] }} <span class="text-slate-400 font-medium">({{ $pr }}%)</span></span>
                                </div>
                                <div class="h-3 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r {{ $r['bar'] }} transition-all duration-700" style="width: {{ $pr }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($belumKumpul->isNotEmpty())
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 animate-fade-up stagger-4">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg">⏳</span>
                            <div>
                                <h3 class="font-semibold text-slate-800 leading-tight">Belum Mengumpulkan</h3>
                                <p class="text-sm text-slate-400">{{ $belumKumpul->count() }} siswa</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($belumKumpul->take(15) as $s)
                                <span class="inline-flex items-center gap-2 text-sm text-slate-600 bg-slate-50 border border-slate-100 rounded-full pl-1 pr-3 py-1">
                                    <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 text-[10px] font-bold flex items-center justify-center overflow-hidden">
                                        @if ($s->avatarUrl()) <img src="{{ $s->avatarUrl() }}" alt="" class="w-full h-full object-cover"> @else {{ $inisial($s->name) }} @endif
                                    </span>
                                    {{ $s->name }}
                                </span>
                            @endforeach
                            @if ($belumKumpul->count() > 15)
                                <span class="inline-flex items-center text-sm font-semibold text-slate-500 bg-slate-100 rounded-full px-3 py-1">+{{ $belumKumpul->count() - 15 }} lainnya</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- ============ UTAMA: daftar jawaban + penilaian manual ============ --}}
            <div class="xl:col-span-2 order-1 bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-fade-up stagger-2">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 md:px-6 py-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white flex items-center justify-center text-lg shadow-sm">🏅</span>
                        <div>
                            <h3 class="font-semibold text-slate-800 leading-tight">Peringkat &amp; Jawaban Siswa</h3>
                            <p class="text-sm text-slate-400">Klik nama untuk membuka file dan memberi nilai</p>
                        </div>
                    </div>
                    @if ($urut->isNotEmpty())
                        <div class="relative sm:w-64">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2m0 0A7.5 7.5 0 105.2 5.2a7.5 7.5 0 0010.6 10.6z"/></svg>
                            <input type="search" id="cari-siswa" placeholder="Cari nama siswa…" autocomplete="off"
                                   class="w-full border border-slate-200 bg-slate-50/60 rounded-xl pl-10 pr-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400
                                          focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
                        </div>
                    @endif
                </div>

                @forelse ($urut as $p)
                    @php
                        $siswa = $p->user;
                        $nilai = $p->sudahDinilai() ? (float) $p->nilai : null;
                        $rank = $nilai !== null ? ($peringkat[$p->id] ?? null) : null;
                        $medali = [1 => '🥇', 2 => '🥈', 3 => '🥉'][$rank] ?? null;
                        $adaNilai = $nilai !== null;
                    @endphp

                    <details class="group baris-siswa border-b border-slate-100 last:border-b-0" data-nama="{{ mb_strtolower($siswa->name) }}" @if ($fokus === $p->id) open @endif id="pengumpulan-{{ $p->id }}">
                        <summary class="flex items-center gap-3 md:gap-4 px-5 md:px-6 py-4 cursor-pointer list-none hover:bg-slate-50/70 transition [&::-webkit-details-marker]:hidden">
                            {{-- peringkat --}}
                            <div class="w-9 shrink-0 text-center">
                                @if ($medali)
                                    <span class="text-2xl leading-none">{{ $medali }}</span>
                                @elseif ($rank)
                                    <span class="text-sm font-bold text-slate-400">#{{ $rank }}</span>
                                @else
                                    <span class="text-sm text-slate-300">…</span>
                                @endif
                            </div>

                            {{-- avatar --}}
                            <span class="w-10 h-10 shrink-0 rounded-full bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white text-sm font-bold flex items-center justify-center overflow-hidden">
                                @if ($siswa->avatarUrl()) <img src="{{ $siswa->avatarUrl() }}" alt="" class="w-full h-full object-cover"> @else {{ $inisial($siswa->name) }} @endif
                            </span>

                            {{-- nama & meta --}}
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-slate-800 text-[15px] truncate">{{ $siswa->name }}</p>
                                <p class="text-xs text-slate-400 truncate">
                                    Dikumpulkan {{ $p->waktu_kumpul?->copy()->setTimezone($tz)->translatedFormat('d M Y, H:i') }}
                                    &middot; {{ $p->files->count() }} file
                                    @unless ($adaNilai)
                                        &middot; <span class="text-amber-500 font-medium">Belum dinilai</span>
                                    @endunless
                                </p>
                                <div class="h-1.5 rounded-full bg-slate-100 mt-2 overflow-hidden max-w-xs">
                                    <div class="h-full rounded-full bg-gradient-to-r {{ $warnaBar($nilai) }}" style="width: {{ $adaNilai ? min(100, max(0, $nilai)) : 0 }}%"></div>
                                </div>
                            </div>

                            {{-- nilai + hapus + panah --}}
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="min-w-[3.25rem] text-center {{ $adaNilai ? 'text-lg' : 'text-sm' }} font-extrabold px-3 py-1.5 rounded-xl ring-1 {{ $warnaNilai($nilai) }}">
                                    {{ $adaNilai ? $fmt($nilai) : 'Nilai?' }}
                                </span>

                                <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                            </div>
                        </summary>

                        <div class="px-5 md:px-6 pb-5 pt-3 space-y-4 bg-slate-50/70 border-t border-slate-100">
                            {{-- file jawaban --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                @foreach ($p->files as $f)
                                    <div class="flex items-center gap-3 bg-white border border-slate-100 rounded-xl px-3 py-2">
                                        <span class="text-2xl shrink-0" aria-hidden="true">{{ $f->ikon() }}</span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold text-slate-800 truncate" title="{{ $f->nama_asli }}">{{ $f->nama_asli }}</p>
                                            <p class="text-xs text-slate-400">{{ strtoupper($f->ekstensi) }} &middot; {{ $f->ukuranFormatted() }}</p>
                                        </div>
                                        @if ($f->bisaDibuka())
                                            <a href="{{ route('guru.kuis.jawaban.unduh', ['file' => $f, 'lihat' => 1]) }}" target="_blank" rel="noopener"
                                               class="text-sm font-semibold text-blue-700 bg-blue-50 border border-blue-100 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">Buka</a>
                                        @endif
                                        <a href="{{ route('guru.kuis.jawaban.unduh', $f) }}"
                                           class="text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition">Unduh</a>
                                    </div>
                                @endforeach
                            </div>

                            {{-- penilaian manual --}}
                            <form method="POST" action="{{ route('guru.kuis.jawaban.nilai', [$kuis, $p]) }}"
                                  class="grid grid-cols-1 md:grid-cols-[9rem_1fr_auto] gap-3 items-end bg-white border border-slate-100 rounded-xl p-4">
                                @csrf @method('PUT')

                                <div>
                                    <label for="nilai-{{ $p->id }}" class="block text-sm font-semibold text-slate-500 mb-1">Nilai (0-100)</label>
                                    <input id="nilai-{{ $p->id }}" type="number" name="nilai" min="0" max="100" step="0.01"
                                           value="{{ $adaNilai ? $fmt($nilai) : '' }}" placeholder="mis. 85"
                                           class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-base focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                </div>

                                <div>
                                    <label for="komentar-{{ $p->id }}" class="block text-sm font-semibold text-slate-500 mb-1">Komentar (opsional)</label>
                                    <textarea id="komentar-{{ $p->id }}" name="komentar_guru" rows="2" maxlength="1000"
                                              placeholder="Catatan untuk siswa..."
                                              class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-base focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ $p->komentar_guru }}</textarea>
                                </div>

                                <button type="submit"
                                        class="inline-flex items-center justify-center text-base font-semibold text-white bg-gradient-to-br from-[#1a3266] to-[#315da8] px-6 py-3 rounded-xl shadow-md shadow-blue-900/20 hover:-translate-y-0.5 active:scale-95 transition">
                                    Simpan nilai
                                </button>
                            </form>
                            <p class="text-sm text-slate-400">
                                Setelah dinilai, siswa tidak bisa mengubah jawabannya. Kosongkan nilai lalu simpan untuk membukanya kembali.
                            </p>
                        </div>
                    </details>
                @empty
                    <div class="flex flex-col items-center text-center px-6 py-14">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100 flex items-center justify-center text-3xl mb-4">📭</div>
                        <p class="font-semibold text-slate-700 text-lg">Belum ada jawaban masuk</p>
                        <p class="text-sm text-slate-400 mt-1 max-w-sm">
                            Jawaban siswa akan muncul di sini setelah mereka mengunggah file.
                            @if ($totalSiswa > 0) Ada {{ $totalSiswa }} siswa di kelas ini. @endif
                        </p>
                    </div>
                @endforelse

                <p id="tidak-cocok" class="hidden text-sm text-slate-400 text-center py-10">Tidak ada siswa yang cocok dengan pencarian.</p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const input = document.getElementById('cari-siswa');
            if (!input) return;
            const baris = document.querySelectorAll('.baris-siswa');
            const kosong = document.getElementById('tidak-cocok');

            input.addEventListener('input', () => {
                const q = input.value.trim().toLowerCase();
                let tampil = 0;
                baris.forEach((el) => {
                    const cocok = el.dataset.nama.includes(q);
                    el.classList.toggle('hidden', !cocok);
                    if (cocok) tampil++;
                });
                kosong.classList.toggle('hidden', tampil > 0);
            });
        })();

        @if ($fokus)
            document.getElementById('pengumpulan-{{ $fokus }}')?.scrollIntoView({ block: 'center' });
        @endif
    </script>
@endsection
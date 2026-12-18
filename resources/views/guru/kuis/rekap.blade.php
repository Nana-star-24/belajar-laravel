@extends('layouts.app')
@section('title', 'Rekap Nilai - Konekta')
@section('page-title', 'Rekap: ' . $kuis->judul)

@section('content')
    @php
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');

        $batasTuntas = 75; // sama dengan batas hijau/kuning yang dipakai sebelumnya

        $selesai = $rekap->where('status', 'selesai')->whereNotNull('nilai')->values();
        $jumlahSelesai = $selesai->count();
        $sedangMengerjakan = $rekap->where('status', '!=', 'selesai')->count();

        $rataRata = $jumlahSelesai ? $selesai->avg('nilai') : null;
        $hasilTertinggi = $jumlahSelesai ? $selesai->sortByDesc('nilai')->first() : null;
        $hasilTerendah = $jumlahSelesai ? $selesai->sortBy('nilai')->first() : null;
        $tuntas = $selesai->where('nilai', '>=', $batasTuntas)->count();

        $persen = fn ($bagian, $total) => $total > 0 ? (int) round($bagian / $total * 100) : 0;
        $persenSelesai = $persen($jumlahSelesai, $totalSiswa);
        $persenTuntas = $persen($tuntas, $jumlahSelesai);

        // peringkat: nilai sama = peringkat sama
        $peringkat = [];
        $prev = null; $rankSekarang = 0;
        foreach ($selesai as $i => $h) {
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
            $rentang[$k]['jumlah'] = $selesai->filter(fn ($h) => $h->nilai >= $r['min'] && $h->nilai < $r['max'])->count();
        }

        $warnaNilai = fn ($n) => $n === null ? 'text-slate-400 bg-slate-100'
            : ($n >= 90 ? 'text-emerald-700 bg-emerald-50 ring-emerald-200'
            : ($n >= $batasTuntas ? 'text-sky-700 bg-sky-50 ring-sky-200'
            : ($n >= 50 ? 'text-amber-700 bg-amber-50 ring-amber-200' : 'text-rose-700 bg-rose-50 ring-rose-200')));
        $warnaBar = fn ($n) => $n === null ? 'from-slate-200 to-slate-300'
            : ($n >= 90 ? 'from-emerald-400 to-emerald-600'
            : ($n >= $batasTuntas ? 'from-sky-400 to-blue-600'
            : ($n >= 50 ? 'from-amber-300 to-amber-500' : 'from-rose-400 to-rose-600')));

        $badge = [
            'benar'    => 'bg-green-50 text-green-600',
            'sebagian' => 'bg-amber-50 text-amber-600',
            'salah'    => 'bg-red-50 text-red-500',
        ];
        $labelStatus = ['benar' => 'Benar', 'sebagian' => 'Sebagian', 'salah' => 'Salah'];

        $inisial = fn ($nama) => collect(preg_split('/\s+/', trim($nama)))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
        $sumatif = ($kuis->jenis ?? 'formatif') === 'sumatif';
        $cincin = $rataRata !== null ? min(100, max(0, (float) $rataRata)) * 3.6 : 0;
    @endphp

    <div class="w-full max-w-none px-1 md:px-4 xl:px-8 space-y-6">

        {{-- ============ HERO ============ --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4] px-6 py-7 md:px-10 md:py-9 shadow-lg shadow-blue-900/15 animate-fade-up">
            <div class="absolute -right-10 -top-14 w-56 h-56 rounded-full bg-white/10"></div>
            <div class="absolute right-32 -bottom-20 w-40 h-40 rounded-full bg-white/10"></div>
            <div class="absolute inset-0 opacity-[.1]" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 16px 16px;"></div>

            <div class="relative flex flex-col md:flex-row md:items-center gap-6 md:gap-8">
                <div class="min-w-0 flex-1">
                    <a href="{{ $kuis->pengampu_id ? route('guru.kelas.show', [$kuis->pengampu_id, 'tab' => $kuis->jenis ?? 'formatif']) : route('guru.kuis.index') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-white/80 hover:text-white mb-3 transition">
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
                        <span class="inline-flex items-center gap-1.5 text-sm font-medium text-white/90 bg-white/10 border border-white/15 px-3 py-1 rounded-full">📄 {{ $kuis->soal_count }} soal</span>
                        @if ((int) $kuis->durasi_menit > 0)
                            <span class="inline-flex items-center gap-1.5 text-sm font-medium text-white/90 bg-white/10 border border-white/15 px-3 py-1 rounded-full">⏱ {{ $kuis->durasi_menit }} menit</span>
                        @endif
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
            {{-- selesai --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 animate-fade-up stagger-1">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Sudah selesai</p>
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">✅</span>
                </div>
                <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $jumlahSelesai }}<span class="text-base font-semibold text-slate-400"> / {{ $totalSiswa }}</span></p>
                <div class="h-2 rounded-full bg-slate-100 mt-3 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-indigo-400 to-indigo-600" style="width: {{ $persenSelesai }}%"></div>
                </div>
                <p class="text-xs text-slate-400 mt-1.5">{{ $persenSelesai }}% siswa{{ $sedangMengerjakan ? ' · ' . $sedangMengerjakan . ' sedang mengerjakan' : '' }}</p>
            </div>

            {{-- tuntas --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 animate-fade-up stagger-2">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Tuntas (≥ {{ $batasTuntas }})</p>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">🎯</span>
                </div>
                <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $tuntas }}<span class="text-base font-semibold text-slate-400"> siswa</span></p>
                <div class="h-2 rounded-full bg-slate-100 mt-3 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-emerald-600" style="width: {{ $persenTuntas }}%"></div>
                </div>
                <p class="text-xs text-slate-400 mt-1.5">{{ $jumlahSelesai ? $persenTuntas . '% dari yang selesai' : 'Belum ada nilai' }}</p>
            </div>

            {{-- tertinggi --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 animate-fade-up stagger-3">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Tertinggi</p>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg">🏆</span>
                </div>
                <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $hasilTertinggi ? $fmt($hasilTertinggi->nilai) : '–' }}</p>
                <p class="text-sm text-slate-500 mt-3 truncate">{{ $hasilTertinggi?->user?->name ?? 'Belum ada nilai' }}</p>
            </div>

            {{-- terendah --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 animate-fade-up stagger-4">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Terendah</p>
                    <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-lg">📉</span>
                </div>
                <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $hasilTerendah ? $fmt($hasilTerendah->nilai) : '–' }}</p>
                <p class="text-sm text-slate-500 mt-3 truncate">{{ $hasilTerendah?->user?->name ?? 'Belum ada nilai' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">

            {{-- ============ SAMPING: sebaran + belum mengerjakan ============ --}}
            <div class="space-y-6 order-2">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 animate-fade-up stagger-3">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white flex items-center justify-center text-lg shadow-sm">📊</span>
                        <div>
                            <h3 class="font-semibold text-slate-800 leading-tight">Sebaran Nilai</h3>
                            <p class="text-sm text-slate-400">Dari {{ $jumlahSelesai }} siswa yang selesai</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach ($rentang as $r)
                            @php $p = $persen($r['jumlah'], $jumlahSelesai); @endphp
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5">
                                    <span class="inline-flex items-center gap-2 font-medium text-slate-600">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $r['dot'] }}"></span>{{ $r['label'] }}
                                    </span>
                                    <span class="font-semibold text-slate-700">{{ $r['jumlah'] }} <span class="text-slate-400 font-medium">({{ $p }}%)</span></span>
                                </div>
                                <div class="h-3 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r {{ $r['bar'] }} transition-all duration-700" style="width: {{ $p }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($belumMengerjakan->isNotEmpty())
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 animate-fade-up stagger-4">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg">⏳</span>
                            <div>
                                <h3 class="font-semibold text-slate-800 leading-tight">Belum Mengerjakan</h3>
                                <p class="text-sm text-slate-400">{{ $belumMengerjakan->count() }} siswa</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($belumMengerjakan->take(15) as $s)
                                <span class="inline-flex items-center gap-2 text-sm text-slate-600 bg-slate-50 border border-slate-100 rounded-full pl-1 pr-3 py-1">
                                    <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 text-[10px] font-bold flex items-center justify-center overflow-hidden">
                                        @if ($s->avatarUrl()) <img src="{{ $s->avatarUrl() }}" alt="" class="w-full h-full object-cover"> @else {{ $inisial($s->name) }} @endif
                                    </span>
                                    {{ $s->name }}
                                </span>
                            @endforeach
                            @if ($belumMengerjakan->count() > 15)
                                <span class="inline-flex items-center text-sm font-semibold text-slate-500 bg-slate-100 rounded-full px-3 py-1">+{{ $belumMengerjakan->count() - 15 }} lainnya</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            {{-- ============ UTAMA: daftar hasil ============ --}}
            <div class="xl:col-span-2 order-1 bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden animate-fade-up stagger-2">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 md:px-6 py-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white flex items-center justify-center text-lg shadow-sm">🏅</span>
                        <div>
                            <h3 class="font-semibold text-slate-800 leading-tight">Peringkat &amp; Hasil Siswa</h3>
                            <p class="text-sm text-slate-400">Klik nama untuk melihat jawaban</p>
                        </div>
                    </div>
                    @if ($rekap->isNotEmpty())
                        <div class="relative sm:w-64">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2m0 0A7.5 7.5 0 105.2 5.2a7.5 7.5 0 0010.6 10.6z"/></svg>
                            <input type="search" id="cari-siswa" placeholder="Cari nama siswa…" autocomplete="off"
                                   class="w-full border border-slate-200 bg-slate-50/60 rounded-xl pl-10 pr-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400
                                          focus:outline-none focus:bg-white focus:border-blue-300 focus:ring-4 focus:ring-blue-100 transition">
                        </div>
                    @endif
                </div>

                @forelse ($rekap as $r)
                    @php
                        $nilai = $r->nilai !== null ? (float) $r->nilai : null;
                        $isSelesai = $r->status === 'selesai' && $nilai !== null;
                        $rank = $isSelesai ? ($peringkat[$r->id] ?? null) : null;
                        $medali = [1 => '🥇', 2 => '🥈', 3 => '🥉'][$rank] ?? null;
                    @endphp
                    <details class="group baris-siswa border-b border-slate-100 last:border-b-0" data-nama="{{ mb_strtolower($r->user->name) }}">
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
                                @if ($r->user->avatarUrl()) <img src="{{ $r->user->avatarUrl() }}" alt="" class="w-full h-full object-cover"> @else {{ $inisial($r->user->name) }} @endif
                            </span>

                            {{-- nama & meta --}}
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-slate-800 text-[15px] truncate">{{ $r->user->name }}</p>
                                <p class="text-xs text-slate-400 truncate">
                                    @if ($isSelesai)
                                        Selesai @if ($r->waktu_selesai) &middot; {{ $r->waktu_selesai->translatedFormat('d M Y, H:i') }} @endif
                                    @else
                                        <span class="text-amber-500 font-medium">Sedang mengerjakan</span>
                                    @endif
                                    @if ((float) $r->skor_maks > 0)
                                        &middot; {{ $fmt($r->skor_total) }} / {{ $fmt($r->skor_maks) }} poin
                                    @endif
                                </p>
                                <div class="h-1.5 rounded-full bg-slate-100 mt-2 overflow-hidden max-w-xs">
                                    <div class="h-full rounded-full bg-gradient-to-r {{ $warnaBar($isSelesai ? $nilai : null) }}" style="width: {{ $isSelesai ? min(100, max(0, $nilai)) : 0 }}%"></div>
                                </div>
                            </div>

                            {{-- nilai --}}
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="min-w-[3.25rem] text-center text-lg font-extrabold px-3 py-1.5 rounded-xl ring-1 {{ $warnaNilai($isSelesai ? $nilai : null) }}">
                                    {{ $isSelesai ? $fmt($nilai) : '–' }}
                                </span>
                                @if ($r->jawaban->isNotEmpty())
                                    <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                @else
                                    <span class="w-4"></span>
                                @endif
                            </div>
                        </summary>

                        @if ($r->jawaban->isNotEmpty())
                            <div class="px-5 md:px-6 pb-5 pt-2 space-y-2.5 bg-slate-50/70 border-t border-slate-100">
                                @foreach ($r->jawaban as $j)
                                    @php $isEssay = $j->soal->tipe_soal === 'essay'; @endphp
                                    <div class="bg-white rounded-xl border border-slate-100 p-4 border-l-4 {{ ['benar' => 'border-l-green-400', 'sebagian' => 'border-l-amber-400', 'salah' => 'border-l-red-400'][$j->status] ?? 'border-l-slate-200' }}">
                                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                            <span class="text-xs font-semibold text-slate-400">Soal {{ $loop->iteration }}</span>
                                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $badge[$j->status] ?? 'bg-slate-100 text-slate-500' }}">{{ $labelStatus[$j->status] ?? '-' }}</span>
                                            @if ($j->skor_maks > 0)
                                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $fmt($j->skor_didapat) }} / {{ $fmt($j->skor_maks) }}</span>
                                            @endif
                                            @if ($isEssay)
                                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-600">Essay</span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-slate-700 font-medium whitespace-pre-line">{{ $j->soal->pertanyaan }}</p>
                                        <p class="text-sm text-slate-500 mt-1.5 whitespace-pre-line break-words"><span class="font-semibold text-slate-600">Jawaban:</span> {{ $j->jawaban ?? '-' }}</p>
                                        @if ($isEssay && $j->keterangan)
                                            <p class="text-xs text-slate-400 mt-1">{{ $j->keterangan }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </details>
                @empty
                    <div class="flex flex-col items-center text-center px-6 py-14">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100 flex items-center justify-center text-3xl mb-4">📊</div>
                        <p class="font-semibold text-slate-700 text-lg">Belum ada siswa yang mengerjakan</p>
                        <p class="text-sm text-slate-400 mt-1 max-w-sm">
                            Nilai dan peringkat akan muncul di sini begitu ada siswa yang menyelesaikan asesmen ini.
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
    </script>
@endsection
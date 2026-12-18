@extends('layouts.app')
@section('title', $pengampu->mapel->nama_mapel . ' - Konekta')
@section('page-title', $pengampu->mapel->nama_mapel)

@section('content')

    {{-- kartu notifikasi kirim / edit / hapus jawaban asesmen file --}}
    @include('siswa.kuis._notif-jawaban')

    @php
        $kelas = $pengampu->kelas;

        $daftarTab = [
            'materi'     => 'Materi',
            'rpp'        => 'RPP',
            'modul-ajar' => 'Modul Ajar',
            'formatif'   => 'Asesmen Formatif',
            'sumatif'  => 'Asesmen Sumatif',
            'forum'    => 'Forum Diskusi',
        ];

        $aksen = [
            ['ikon' => 'from-blue-500 to-indigo-600',   'bar' => 'bg-blue-500',    'chip' => 'bg-blue-50 text-blue-700 border-blue-100',       'glow' => 'hover:shadow-blue-100'],
            ['ikon' => 'from-emerald-500 to-teal-600',  'bar' => 'bg-emerald-500', 'chip' => 'bg-emerald-50 text-emerald-700 border-emerald-100', 'glow' => 'hover:shadow-emerald-100'],
            ['ikon' => 'from-amber-400 to-orange-500',  'bar' => 'bg-amber-500',   'chip' => 'bg-amber-50 text-amber-700 border-amber-100',     'glow' => 'hover:shadow-amber-100'],
            ['ikon' => 'from-fuchsia-500 to-purple-600','bar' => 'bg-fuchsia-500', 'chip' => 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-100','glow' => 'hover:shadow-fuchsia-100'],
            ['ikon' => 'from-sky-400 to-cyan-600',      'bar' => 'bg-sky-500',     'chip' => 'bg-sky-50 text-sky-700 border-sky-100',           'glow' => 'hover:shadow-sky-100'],
        ];

        $kartu = 'group relative flex flex-col md:flex-row md:items-center justify-between gap-4 overflow-hidden bg-white border border-slate-100 rounded-2xl pl-6 pr-4 py-4 shadow-sm hover:shadow-xl hover:-translate-y-0.5 hover:border-slate-200 transition-all duration-300';
        $btnAksi = 'relative z-10 inline-flex items-center justify-center text-xs font-semibold px-4 py-2 rounded-xl active:scale-95 transition';
        $tz = 'Asia/Jakarta';

        // Warna kartu materi (sama dengan tampilan materi sebelumnya)
        $warnaMateri = [
            ['header' => 'bg-gradient-to-br from-[#2458B8] to-[#1D478F]', 'soft' => 'bg-blue-50',   'icon' => 'text-blue-600',   'button' => 'bg-[#2458B8] hover:bg-[#1D478F]', 'text' => 'text-[#2458B8]', 'border' => 'border-blue-200/80',   'shadow' => 'hover:shadow-blue-200/50'],
            ['header' => 'bg-gradient-to-br from-[#5B3FA6] to-[#453080]', 'soft' => 'bg-purple-50', 'icon' => 'text-purple-600', 'button' => 'bg-[#5B3FA6] hover:bg-[#453080]', 'text' => 'text-[#5B3FA6]', 'border' => 'border-purple-200/80', 'shadow' => 'hover:shadow-purple-200/50'],
            ['header' => 'bg-gradient-to-br from-[#167C91] to-[#126276]', 'soft' => 'bg-cyan-50',   'icon' => 'text-cyan-600',   'button' => 'bg-[#167C91] hover:bg-[#126276]', 'text' => 'text-[#167C91]', 'border' => 'border-cyan-200/80',   'shadow' => 'hover:shadow-cyan-200/50'],
            ['header' => 'bg-gradient-to-br from-[#354B91] to-[#29396F]', 'soft' => 'bg-indigo-50', 'icon' => 'text-indigo-600', 'button' => 'bg-[#354B91] hover:bg-[#29396F]', 'text' => 'text-[#354B91]', 'border' => 'border-indigo-200/80', 'shadow' => 'hover:shadow-indigo-200/50'],
        ];
    @endphp


    {{-- ===================== HEADER MAPEL ===================== --}}
    <a href="{{ route('siswa.ruang-kelas.index') }}"
       class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-blue-600 mb-4 transition">
        &larr; Kembali ke ruang kelas
    </a>

    <div class="relative overflow-hidden rounded-[26px] mb-6
                bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                px-6 py-6 md:px-8 md:py-7 shadow-xl shadow-blue-950/10">

        <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-20 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="bg-white/10 border border-white/10 text-blue-100 text-xs font-medium px-3 py-1.5 rounded-full">
                        {{ $kelas->nama_kelas }}
                    </span>
                    <span class="bg-white/10 border border-white/10 text-blue-100 text-xs font-medium px-3 py-1.5 rounded-full">
                        {{ $kelas->tahun_ajaran ?? '-' }} {{ $kelas->semester }}
                    </span>
                </div>

                <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">{{ $pengampu->mapel->nama_mapel }}</h2>

                <p class="text-blue-100/80 text-sm mt-1.5">
                    Guru pengampu: {{ $pengampu->guru->name ?? '-' }}
                </p>
            </div>
        </div>
    </div>


    {{-- ===================== TAB ===================== --}}
    <div class="flex gap-2 overflow-x-auto pb-2 mb-5 -mx-1 px-1">
        @foreach ($daftarTab as $kunci => $label)
            <a href="{{ route('siswa.mapel.show', [$pengampu, 'tab' => $kunci]) }}"
               class="shrink-0 inline-flex items-center gap-2 text-sm font-semibold px-4 py-2.5 rounded-xl border transition
                      {{ $tab === $kunci
                          ? 'bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white border-transparent shadow-md shadow-blue-900/20'
                          : 'bg-white text-slate-600 border-slate-200 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600' }}">
                {{ $label }}
                <span class="text-[11px] font-bold px-1.5 py-0.5 rounded-full
                             {{ $tab === $kunci ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                    {{ $jumlah[$kunci] }}
                </span>
            </a>
        @endforeach
    </div>


    <div class="{{ $tab === 'materi' ? '' : 'bg-white rounded-[22px] border border-slate-100 shadow-sm p-5 md:p-6' }}">

        {{-- ===================== MATERI ===================== --}}
        @if ($tab === 'materi')

            @if ($materi->isEmpty())
                @include('siswa.mapel._kosong', ['ikon' => '📖', 'judul' => 'Belum ada materi', 'ket' => 'Guru belum membagikan materi untuk mata pelajaran ini.'])
            @else
                @php
                    $materiSelesai = $materi->filter(fn ($x) => $x->progress->first()?->selesai ?? false)->count();
                @endphp

                <p class="text-sm text-slate-500 mb-4">
                    {{ $materiSelesai }} dari {{ $materi->count() }} materi sudah kamu selesaikan.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($materi as $m)
                        @include('siswa.mapel._kartu-materi', [
                            'm' => $m,
                            'warna' => $warnaMateri[$loop->index % count($warnaMateri)],
                            'nomor' => $loop->iteration,
                        ])
                    @endforeach
                </div>
            @endif


        {{-- ===================== RPP & MODUL AJAR ===================== --}}
        @elseif ($tab === 'rpp' || $tab === 'modul-ajar')

            @php $labelDok = $tab === 'rpp' ? 'RPP' : 'Modul Ajar'; @endphp

            <div class="grid grid-cols-1 gap-4">
            @forelse ($perangkat as $d)
                @php
                    $c = $aksen[$loop->index % count($aksen)];

                    $ext = strtolower(pathinfo($d->nama_asli ?? '', PATHINFO_EXTENSION));

                    // PDF dan teks dibuka langsung di tab baru; jenis lain (Word, PowerPoint, dll.) diunduh
                    $bisaDibuka = in_array($ext, ['pdf', 'txt']);
                    $urlDokumen = $bisaDibuka
                        ? route('siswa.perangkat.lihat', $d)
                        : route('siswa.perangkat.unduh', $d);

                    $ukuranTeks = ! $d->ukuran_bytes ? null : ($d->ukuran_bytes >= 1048576
                        ? round($d->ukuran_bytes / 1048576, 1) . ' MB'
                        : number_format($d->ukuran_bytes / 1024, 0) . ' KB');
                @endphp

                <div class="{{ $kartu }} {{ $c['glow'] }}">
                    <span class="absolute left-0 top-0 bottom-0 w-1.5 {{ $c['bar'] }} group-hover:w-2 transition-all duration-300"></span>

                    <div class="flex items-center gap-4 min-w-0">
                        <div class="relative w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $c['ikon'] }} text-white flex items-center justify-center text-2xl shadow-md group-hover:scale-105 group-hover:-rotate-3 transition-transform duration-300">
                            📄
                            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-white text-slate-700 text-[10px] font-extrabold flex items-center justify-center shadow ring-2 ring-white">{{ $loop->iteration }}</span>
                        </div>

                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 text-base md:text-lg leading-snug truncate group-hover:text-[#1a3266] transition-colors">
                                @if ($d->file_path)
                                    <a href="{{ $urlDokumen }}"
                                       @if ($bisaDibuka) target="_blank" rel="noopener" @endif
                                       class="after:absolute after:inset-0 after:content-['']">{{ $d->judul }}</a>
                                @else
                                    {{ $d->judul }}
                                @endif
                            </p>

                            @if ($d->deskripsi)
                                <p class="text-sm text-slate-500 mt-0.5 truncate">{{ \Illuminate\Support\Str::limit($d->deskripsi, 140) }}</p>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                @if ($d->file_path)
                                    <span class="inline-flex max-w-[260px] items-center gap-1 text-[11px] font-semibold border px-2.5 py-1 rounded-full truncate {{ $c['chip'] }}">
                                        {{ $d->nama_asli }}
                                    </span>
                                    @if ($ukuranTeks)
                                        <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">{{ $ukuranTeks }}</span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center text-[11px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">Tanpa file</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($d->file_path)
                        <div class="shrink-0 flex items-center gap-2">
                            @if ($bisaDibuka)
                                <a href="{{ route('siswa.perangkat.lihat', $d) }}" target="_blank" rel="noopener"
                                   class="relative z-10 inline-flex items-center justify-center text-sm font-semibold px-5 py-2.5 rounded-xl active:scale-95 transition text-slate-600 bg-slate-50 border border-slate-200 hover:bg-slate-100">
                                    Buka
                                </a>
                            @endif
                            {{-- Unduh: dicatat ke halaman Unduhan --}}
                            <a href="{{ route('siswa.perangkat.unduh', $d) }}"
                               class="relative z-10 inline-flex items-center justify-center gap-1.5 text-sm font-semibold px-5 py-2.5 rounded-xl active:scale-95 transition text-white bg-gradient-to-br from-[#1a3266] to-[#315da8] shadow-md shadow-blue-900/20 hover:-translate-y-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M5 19h14"/></svg>
                                Unduh
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                @include('siswa.mapel._kosong', [
                    'ikon' => '📄',
                    'judul' => 'Belum ada ' . $labelDok,
                    'ket' => 'Guru belum mengirim ' . $labelDok . ' untuk mata pelajaran ini.',
                ])
            @endforelse
            </div>


        {{-- ===================== ASESMEN FORMATIF / SUMATIF ===================== --}}
        @elseif ($tab === 'formatif' || $tab === 'sumatif')

            <div class="grid grid-cols-1 gap-4">
            @forelse ($kuis as $k)
                @php
                    $c = $aksen[$loop->index % count($aksen)];
                    $hasil = $k->hasil_saya;
                    $selesai = $hasil && $hasil->status === 'selesai';
                    $berlangsung = $hasil && $hasil->status === 'berlangsung';
                    $adaFile = $k->isFile();

                    // Seluruh kartu bisa diklik: asesmen selesai -> hasil, asesmen file (1 file) -> lihat filenya.
                    // Asesmen yang belum dikerjakan sengaja tidak jadi tautan agar tidak ke-mulai tanpa sengaja.
                    $fileUtama = ($adaFile && $k->lampiran->count() === 1) ? $k->lampiran->first() : null;
                    $urlKartu = ($selesai && ! $adaFile)
                        ? route('siswa.kuis.hasil', $k)
                        : ($fileUtama ? route('siswa.kuis.lampiran.unduh', ['lampiran' => $fileUtama, 'lihat' => 1]) : null);
                    $kartuBukaTab = $fileUtama && $fileUtama->bisaDibuka();
                @endphp

                <div class="{{ $kartu }} {{ $c['glow'] }}">
                    <span class="absolute left-0 top-0 bottom-0 w-1.5 {{ $selesai ? 'bg-green-500' : $c['bar'] }} group-hover:w-2 transition-all duration-300"></span>

                    <div class="flex items-center gap-4 min-w-0 md:flex-1">
                        <div class="w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $selesai ? 'from-green-500 to-emerald-600' : $c['ikon'] }} text-white flex items-center justify-center text-2xl shadow-md group-hover:scale-105 group-hover:-rotate-3 transition-transform duration-300">
                            @include('siswa.kuis._ikon', ['jenis' => $adaFile ? 'file' : ($selesai ? 'selesai' : 'belum'), 'ukuran' => 'w-7 h-7'])
                        </div>

                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 text-base md:text-lg leading-snug truncate">
                                @if ($urlKartu)
                                    <a href="{{ $urlKartu }}"
                                       @if ($kartuBukaTab) target="_blank" rel="noopener" @endif
                                       class="after:absolute after:inset-0 after:content-[''] focus:outline-none focus-visible:underline">{{ $k->judul }}</a>
                                @else
                                    {{ $k->judul }}
                                @endif
                            </p>

                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                @if ($adaFile)
                                    <span class="inline-flex items-center text-sm font-semibold text-sky-700 bg-sky-50 border border-sky-100 px-3.5 py-1.5 rounded-full">📎 {{ $k->lampiran->count() }} file</span>
                                @else
                                <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">{{ $k->soal_count }} soal</span>
                                <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">⏱ {{ $k->durasi_menit }} menit</span>
                                @endif

                                @if ($adaFile)
                                    @php
                                        $pj = $k->pengumpulan->firstWhere('user_id', auth()->id());
                                        $lewatBatas = $k->waktu_selesai && now()->gt($k->waktu_selesai);
                                    @endphp
                                    @if ($pj && $pj->sudahDinilai())
                                        <span class="inline-flex items-center text-sm font-semibold text-green-600 bg-green-50 border border-green-100 px-3.5 py-1.5 rounded-full">✓ Dinilai • Nilai {{ $pj->nilaiTampil() }}</span>
                                    @elseif ($pj)
                                        <span class="inline-flex items-center text-sm font-semibold text-blue-600 bg-blue-50 border border-blue-100 px-3.5 py-1.5 rounded-full">✓ Jawaban terkirim</span>
                                    @elseif ($lewatBatas)
                                        <span class="inline-flex items-center text-sm font-semibold text-rose-600 bg-rose-50 border border-rose-100 px-3.5 py-1.5 rounded-full">Batas waktu lewat</span>
                                    @else
                                        <span class="inline-flex items-center text-sm font-semibold text-indigo-600 bg-indigo-50 border border-indigo-100 px-3.5 py-1.5 rounded-full">Belum mengumpulkan</span>
                                    @endif

                                    @if ($pj || ! $lewatBatas)
                                        <button type="button"
                                                onclick="document.getElementById('jawaban-kuis-{{ $k->id }}').classList.toggle('hidden')"
                                                class="relative z-10 inline-flex items-center gap-1.5 text-sm font-semibold text-white bg-gradient-to-br from-[#1a3266] to-[#315da8] px-4 py-2 rounded-full shadow-sm hover:brightness-110 active:scale-95 transition">
                                            {{ $pj ? 'Lihat / ubah jawaban' : '📤 Kirim jawaban' }}
                                        </button>
                                    @endif
                                @elseif ($selesai)
                                    <span class="inline-flex items-center text-[11px] font-semibold text-green-600 bg-green-50 border border-green-100 px-2.5 py-1 rounded-full">✓ Selesai • Nilai {{ $hasil->nilai }}</span>
                                @elseif ($berlangsung)
                                    <span class="inline-flex items-center text-[11px] font-semibold text-amber-600 bg-amber-50 border border-amber-100 px-2.5 py-1 rounded-full">Sedang dikerjakan</span>
                                @else
                                    <span class="inline-flex items-center text-[11px] font-semibold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-full">Belum dikerjakan</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if (! $adaFile && ! $selesai)
                        <div class="shrink-0">
                            <a href="{{ route('siswa.kuis.mulai', $k) }}"
                               class="{{ $btnAksi }} text-white bg-gradient-to-br from-[#1a3266] to-[#315da8] shadow-md shadow-blue-900/20 hover:-translate-y-0.5">
                                {{ $berlangsung ? 'Lanjutkan' : 'Mulai kerjakan' }}
                            </a>
                        </div>
                    @elseif ($selesai && ! $adaFile)
                        <div class="shrink-0">
                            <a href="{{ route('siswa.kuis.hasil', $k) }}"
                               class="{{ $btnAksi }} gap-1.5 text-green-700 bg-green-50 border border-green-100 hover:bg-green-100">
                                Lihat nilai
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    @endif

                    {{-- file asesmen: di dalam kartu, sisi kanan --}}
                    @if ($adaFile)
                        @include('siswa.kuis._file-panel', ['kuis' => $k])
                    @endif
                </div>

                {{-- panel upload / edit / hapus jawaban (khusus asesmen berbentuk file) --}}
                @if ($adaFile)
                    @include('siswa.kuis._jawaban-panel', ['kuis' => $k])
                @endif
            @empty
                @include('siswa.mapel._kosong', [
                    'ikon' => '📝',
                    'judul' => 'Belum ada asesmen ' . $tab,
                    'ket' => 'Guru belum membuat asesmen ' . $tab . ' untuk mata pelajaran ini.',
                ])
            @endforelse
            </div>


        {{-- ===================== FORUM DISKUSI ===================== --}}
        @elseif ($tab === 'forum')

            <p class="text-sm text-slate-500 mb-4">
                Forum ini dipakai bersama seluruh mata pelajaran di {{ $kelas->nama_kelas }}.
            </p>

            <div class="space-y-3 mb-5">
                @forelse ($pesanForum as $pesan)
                    @php $punyaSaya = $pesan->user_id === auth()->id(); @endphp
                    <div class="flex {{ $punyaSaya ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] rounded-2xl px-4 py-2.5 {{ $punyaSaya ? 'bg-[#1a3266] text-white' : 'bg-slate-100 text-slate-700' }}">
                            <p class="text-[11px] font-semibold mb-0.5 {{ $punyaSaya ? 'text-blue-100' : 'text-slate-500' }}">
                                {{ $pesan->user->name }}{{ $pesan->user->role === 'guru' ? ' (Guru)' : '' }}
                                • {{ $pesan->created_at->copy()->setTimezone($tz)->format('H:i') }}
                            </p>
                            <p class="text-sm whitespace-pre-line break-words">{{ $pesan->pesan }}</p>
                        </div>
                    </div>
                @empty
                    @include('siswa.mapel._kosong', ['ikon' => '💬', 'judul' => 'Belum ada pesan', 'ket' => 'Jadilah yang pertama memulai diskusi di kelas ini.'])
                @endforelse
            </div>

            <form method="POST" action="{{ route('diskusi.kirim') }}" class="flex items-end gap-3">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
                <textarea name="pesan" rows="2" required maxlength="2000" placeholder="Tulis pesan untuk kelas..."
                          class="flex-1 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                <button type="submit"
                        class="inline-flex items-center bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-blue-900/20 hover:-translate-y-0.5 transition">
                    Kirim
                </button>
            </form>

            <a href="{{ route('diskusi.index') }}" class="inline-block mt-4 text-sm font-semibold text-indigo-600 hover:underline">
                Buka ruang diskusi lengkap &rarr;
            </a>

        @endif

    </div>

@endsection
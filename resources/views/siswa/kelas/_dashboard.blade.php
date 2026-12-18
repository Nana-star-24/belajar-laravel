{{--
    Bagian "Kelas & Mata Pelajaran" di dashboard siswa.
    Variabel dari DashboardController::siswa:
      $kelas (null kalau belum gabung), $daftarMapel, $ringkasanMapel
--}}

@php
    $aksenMapel = [
        ['ikon' => 'from-blue-500 to-indigo-600',   'bar' => 'bg-blue-500',    'prog' => 'bg-blue-500',    'glow' => 'hover:shadow-blue-100'],
        ['ikon' => 'from-emerald-500 to-teal-600',  'bar' => 'bg-emerald-500', 'prog' => 'bg-emerald-500', 'glow' => 'hover:shadow-emerald-100'],
        ['ikon' => 'from-amber-400 to-orange-500',  'bar' => 'bg-amber-500',   'prog' => 'bg-amber-500',   'glow' => 'hover:shadow-amber-100'],
        ['ikon' => 'from-fuchsia-500 to-purple-600','bar' => 'bg-fuchsia-500', 'prog' => 'bg-fuchsia-500', 'glow' => 'hover:shadow-fuchsia-100'],
        ['ikon' => 'from-sky-400 to-cyan-600',      'bar' => 'bg-sky-500',     'prog' => 'bg-sky-500',     'glow' => 'hover:shadow-sky-100'],
    ];

    $inputKode = 'flex-1 min-w-0 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400';
    $btnKode = 'inline-flex items-center justify-center bg-gradient-to-br from-[#1a3266] to-[#315da8] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-blue-900/20 hover:-translate-y-0.5 active:scale-95 transition';
@endphp


@if (! $kelas)

    {{-- ===================== BELUM GABUNG KELAS ===================== --}}
    <div class="relative overflow-hidden rounded-[1.75rem] bg-white border border-slate-100 shadow-sm p-6 md:p-8">
        <div class="absolute -right-12 -top-12 w-44 h-44 rounded-full bg-indigo-50"></div>

        <div class="relative flex flex-col md:flex-row md:items-center gap-6">
            <div class="w-16 h-16 shrink-0 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center text-3xl shadow-lg shadow-blue-500/20">🏫</div>

            <div class="flex-1">
                <h3 class="text-lg md:text-xl font-bold text-slate-800">Gabung ke kelasmu</h3>
                <p class="text-sm text-slate-500 mt-1 mb-4">
                    Masukkan kode kelas dari gurumu. Setelah bergabung, semua mata pelajaran di kelas itu muncul di sini.
                </p>

                <form method="POST" action="{{ route('siswa.kelas.gabung.submit') }}" class="flex flex-col sm:flex-row gap-3 max-w-xl">
                    @csrf
                    <input type="text" name="kode_kelas" value="{{ old('kode_kelas') }}" required maxlength="20"
                           placeholder="Kode kelas, contoh: TKJ1-2026" class="{{ $inputKode }}">
                    <button type="submit" class="{{ $btnKode }}">Gabung Kelas</button>
                </form>
            </div>
        </div>
    </div>

@else

    {{-- ===================== KELAS + MATA PELAJARAN ===================== --}}
    <div class="bg-white rounded-[1.75rem] border border-slate-100 shadow-sm p-5 md:p-6">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-full">
                        {{ $kelas->tahun_ajaran ?? '-' }} {{ $kelas->semester }}
                    </span>
                    <span class="text-[11px] font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">
                        {{ $daftarMapel->count() }} mata pelajaran
                    </span>
                </div>
                <h3 class="text-xl font-bold text-slate-800">{{ $kelas->nama_kelas }}</h3>
                <p class="text-sm text-slate-500">Pilih mata pelajaran untuk membuka materi, RPP, modul ajar, dan asesmen dari gurumu.</p>
            </div>

            {{-- gabung kelas lain (tanpa JavaScript, pakai <details>) --}}
            <details class="group md:text-right" @if ($errors->has('kode_kelas')) open @endif>
                <summary class="list-none cursor-pointer inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 border border-indigo-100 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-xl transition select-none">
                    + Gabung kelas baru
                </summary>

                <form method="POST" action="{{ route('siswa.kelas.gabung.submit') }}" class="mt-3 flex flex-col sm:flex-row gap-3 md:justify-end">
                    @csrf
                    <input type="text" name="kode_kelas" value="{{ old('kode_kelas') }}" required maxlength="20"
                           placeholder="Kode kelas baru" class="{{ $inputKode }} md:max-w-[220px]">
                    <button type="submit" class="{{ $btnKode }}">Gabung</button>
                </form>
                <p class="text-xs text-slate-400 mt-2 max-w-sm md:ml-auto">
                    Kamu hanya aktif di satu kelas. Bergabung ke kelas baru akan memindahkanmu ke kelas tersebut.
                </p>
            </details>
        </div>


        @if ($daftarMapel->isEmpty())
            <div class="text-center py-12 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-blue-500/20 mb-3 text-2xl">📚</div>
                <p class="font-semibold text-slate-700">Belum ada mata pelajaran di kelas ini</p>
                <p class="text-sm text-slate-400 mt-1">Mata pelajaran muncul setelah guru bergabung mengajar di kelas {{ $kelas->nama_kelas }}.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach ($daftarMapel as $p)
                    @php
                        $c = $aksenMapel[$loop->index % count($aksenMapel)];
                        $r = $ringkasanMapel[$p->id];
                        $persen = $r['materi_total'] > 0 ? round($r['materi_selesai'] / $r['materi_total'] * 100) : 0;
                        $inisial = mb_strtoupper(mb_substr($p->mapel->nama_mapel, 0, 2));
                    @endphp

                    <div class="group relative overflow-hidden bg-white border border-slate-100 rounded-2xl p-5 pl-6
                                shadow-sm hover:shadow-xl {{ $c['glow'] }} hover:-translate-y-0.5 hover:border-slate-200 transition-all duration-300">
                        <span class="absolute left-0 top-0 bottom-0 w-1.5 {{ $c['bar'] }} group-hover:w-2 transition-all duration-300"></span>

                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 shrink-0 rounded-2xl bg-gradient-to-br {{ $c['ikon'] }} text-white flex items-center justify-center font-extrabold text-lg shadow-md group-hover:scale-105 group-hover:-rotate-3 transition-transform duration-300">
                                {{ $inisial }}
                            </div>

                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 text-lg leading-snug truncate group-hover:text-[#1a3266] transition-colors">
                                    {{-- Link menutupi seluruh kartu, klik di mana saja membuka mata pelajaran --}}
                                    <a href="{{ route('siswa.mapel.show', $p) }}" class="after:absolute after:inset-0 after:content-['']">{{ $p->mapel->nama_mapel }}</a>
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5 truncate">Guru: {{ $p->guru->name ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-500 mb-1.5">
                                <span>Materi selesai</span>
                                <span>{{ $r['materi_selesai'] }}/{{ $r['materi_total'] }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $c['prog'] }} transition-all duration-500" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mt-4">
                            <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📄 RPP {{ $r['rpp_total'] }}</span>
                            <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📘 Modul {{ $r['modul_total'] }}</span>
                            <span class="inline-flex items-center text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">📝 Asesmen {{ $r['kuis_selesai'] }}/{{ $r['kuis_total'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

@endif

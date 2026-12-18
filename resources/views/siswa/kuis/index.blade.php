@extends('layouts.app')
@section('title', 'Kuis - Konekta')
@section('page-title', 'Kuis')

@section('content')

```
<div class="w-full">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-indigo-600 via-blue-700 to-violet-700 p-7 md:p-10 mb-7 text-white shadow-xl shadow-indigo-900/15">

        {{-- Background decoration --}}
        <div class="absolute -right-20 -top-20 w-72 h-72 bg-white/10 rounded-full"></div>
        <div class="absolute right-1/4 bottom-[-110px] w-64 h-64 bg-violet-300/20 rounded-full blur-xl"></div>
        <div class="absolute left-[30%] top-[-90px] w-56 h-56 bg-blue-300/10 rounded-full blur-2xl"></div>

        {{-- Pattern --}}
        <div class="absolute right-10 top-10 grid grid-cols-4 gap-3 opacity-20">
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>

            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>

            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>
            <span class="w-2 h-2 bg-white rounded-full"></span>
        </div>

        <div class="relative z-10">

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-semibold mb-5">

                <span class="text-base">📝</span>

                Evaluasi Pembelajaran

            </div>

            <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-3">
                Uji Pemahaman Kamu
            </h2>

            <div class="w-14 h-1 bg-white/80 rounded-full mb-4"></div>

            <p class="text-indigo-100 text-sm md:text-base max-w-2xl leading-relaxed">
                Kerjakan kuis yang tersedia untuk menguji pemahamanmu terhadap materi pembelajaran yang telah dipelajari.
            </p>

        </div>

    </div>


    {{-- LIST KUIS --}}
    <div class="max-w-5xl mx-auto space-y-4">

        @forelse ($kuis as $k)

            @php
                $sudahSelesai = $k->hasil_saya && $k->hasil_saya->status === 'selesai';

                // Seluruh kartu bisa diklik: selesai -> hasil, asesmen file (1 file) -> lihat filenya.
                $fileUtama = ($k->isFile() && $k->lampiran->count() === 1) ? $k->lampiran->first() : null;
                $urlKartu = ($sudahSelesai && ! $k->isFile())
                    ? route('siswa.kuis.hasil', $k)
                    : ($fileUtama ? route('siswa.kuis.lampiran.unduh', ['lampiran' => $fileUtama, 'lihat' => 1]) : null);
                $kartuBukaTab = $fileUtama && $fileUtama->bisaDibuka();
            @endphp


            <div class="group relative overflow-hidden bg-white rounded-[1.5rem] shadow-sm border border-slate-100 hover:border-indigo-200 hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300">

                {{-- Accent --}}
                <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $sudahSelesai ? 'bg-green-500' : 'bg-gradient-to-b from-indigo-500 to-blue-600' }}"></div>


                <div class="p-5 md:p-6 flex items-center justify-between flex-wrap gap-5">

                    {{-- KIRI --}}
                    <div class="flex items-start gap-4 min-w-0 flex-1">

                        {{-- Icon --}}
                        <div class="w-12 h-12 shrink-0 rounded-2xl {{ $sudahSelesai ? 'bg-green-50 text-green-600' : 'bg-indigo-50 text-indigo-600' }} flex items-center justify-center group-hover:scale-105 transition-transform duration-300">

                            @include('siswa.kuis._ikon', ['jenis' => $k->isFile() ? 'file' : ($sudahSelesai ? 'selesai' : 'belum'), 'ukuran' => 'w-6 h-6'])

                        </div>


                        <div>

                            <div class="flex flex-wrap items-center gap-2 mb-2">

                                <p class="font-bold text-slate-800 text-base md:text-lg">
                                    @if ($urlKartu)
                                        <a href="{{ $urlKartu }}"
                                           @if ($kartuBukaTab) target="_blank" rel="noopener" @endif
                                           class="after:absolute after:inset-0 after:content-[''] focus:outline-none focus-visible:underline">{{ $k->judul }}</a>
                                    @else
                                        {{ $k->judul }}
                                    @endif
                                </p>


                                @if ($k->isFile())

                                    {{-- asesmen file: tidak ada status pengerjaan --}}

                                @elseif ($sudahSelesai)

                                    <span class="inline-flex items-center gap-1 text-xs px-3 py-1 rounded-full bg-green-50 text-green-600 font-semibold border border-green-100">

                                        ✓ Selesai

                                        <span class="text-green-300">•</span>

                                        Nilai {{ $k->hasil_saya->nilai }}

                                    </span>

                                @else

                                    <span class="text-xs px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 font-semibold border border-indigo-100">

                                        Belum dikerjakan

                                    </span>

                                @endif

                            </div>


                            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-400">

                                <span class="inline-flex items-center gap-1.5">

                                    <span class="text-sm">{{ $k->isFile() ? '📎' : '📄' }}</span>

                                    {{ $k->isFile() ? $k->lampiran->count() . ' file' : $k->soal_count . ' soal' }}

                                </span>

                                @unless ($k->isFile())

                                <span class="w-1 h-1 bg-slate-300 rounded-full"></span>


                                <span class="inline-flex items-center gap-1.5">

                                    <span class="text-sm">⏱</span>

                                    {{ $k->durasi_menit }} menit

                                </span>

                                @endunless

                            </div>

                        </div>

                    </div>


                    {{-- KANAN: asesmen selesai / file tidak punya tombol, seluruh kartu yang bisa diklik --}}
                    @if (! $k->isFile() && ! $sudahSelesai)
                        <div class="shrink-0 relative z-10">
                            <a href="{{ route('siswa.kuis.mulai', $k) }}"
                               class="group/btn inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-indigo-600 via-blue-600 to-violet-600 text-white text-sm font-bold shadow-md shadow-indigo-500/20 hover:shadow-lg hover:shadow-indigo-500/30 hover:-translate-y-0.5 transition-all">
                                Kerjakan Kuis
                                <span class="group-hover/btn:translate-x-1 transition-transform">→</span>
                            </a>
                        </div>
                    @elseif ($sudahSelesai && ! $k->isFile())
                        <div class="shrink-0 relative z-10">
                            <a href="{{ route('siswa.kuis.hasil', $k) }}"
                               class="group/btn inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-green-200 bg-green-50 text-green-700 text-sm font-bold hover:bg-green-100 transition-all">
                                Lihat nilai
                                <span class="group-hover/btn:translate-x-1 transition-transform">→</span>
                            </a>
                        </div>
                    @endif

                    {{-- file asesmen: di dalam kartu, sisi kanan --}}
                    @if ($k->isFile())
                        @include('siswa.kuis._file-panel', ['kuis' => $k])
                    @endif

                </div>

            </div>

        @empty


            {{-- EMPTY STATE --}}
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-10 md:p-16 text-center">

                <div class="w-20 h-20 mx-auto mb-5 rounded-3xl bg-indigo-50 flex items-center justify-center text-4xl">

                    📝

                </div>

                <h3 class="text-lg font-bold text-slate-700 mb-2">

                    Belum Ada Kuis

                </h3>

                <p class="text-sm text-slate-400 max-w-sm mx-auto leading-relaxed">

                    Saat ini belum ada kuis yang tersedia dari guru. Kuis baru akan muncul di halaman ini ketika sudah ditambahkan.

                </p>

            </div>

        @endforelse

    </div>

</div>
```

@endsection
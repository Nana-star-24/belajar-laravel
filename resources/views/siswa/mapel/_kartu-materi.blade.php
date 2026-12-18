{{--
    Kartu satu materi (tampilan lama halaman Materi, dipindah ke dalam mata pelajaran).
    Variabel: $m (Materi), $warna (palet warna), $nomor (urutan tampil)
--}}
@php
    $selesai = $m->progress->first()?->selesai ?? false;
@endphp

{{-- ================= CARD ================= --}}
<a
    href="{{ route('siswa.materi.show', [$m, 'w' => ($nomor - 1) % 4]) }}"
    class="group relative bg-white rounded-3xl border {{ $warna['border'] }} overflow-hidden flex flex-col min-h-[340px] transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl {{ $warna['shadow'] }}"
>

    {{-- ================= HEADER BERWARNA ================= --}}
    <div class="relative h-[155px] overflow-hidden {{ $warna['header'] }}">

        {{-- Dekorasi lingkaran --}}
        <div class="absolute -right-10 -top-16 w-44 h-44 rounded-full bg-white/10"></div>

        <div class="absolute -right-5 top-10 w-24 h-24 rounded-full border border-white/10"></div>


        {{-- Nomor --}}
        <div class="absolute top-5 left-5 w-11 h-11 rounded-xl bg-white/20 border border-white/25 backdrop-blur-sm flex items-center justify-center text-white font-bold text-sm shadow-sm">

            {{ str_pad($nomor, 2, '0', STR_PAD_LEFT) }}

        </div>


        {{-- Status --}}
        <div class="absolute top-5 right-5">

            @if ($selesai)

                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold px-3 py-1.5 rounded-full bg-white/95 text-emerald-600 shadow-sm">

                    <svg class="w-3.5 h-3.5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24"
                         stroke-width="2.5">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 13l4 4L19 7"/>

                    </svg>

                    Selesai

                </span>

            @else

                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium px-3 py-1.5 rounded-full bg-white/95 text-slate-500 shadow-sm">

                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>

                    Belum

                </span>

            @endif

        </div>


        {{-- ================= ILUSTRASI JARINGAN ================= --}}
        <div class="absolute right-5 bottom-4 w-32 h-24 text-white/90">

            <svg viewBox="0 0 160 120"
                 fill="none"
                 xmlns="http://www.w3.org/2000/svg"
                 class="w-full h-full transition-transform duration-500 group-hover:scale-110 group-hover:rotate-2">

                {{-- Gelombang sinyal --}}
                <path d="M92 18C108 18 121 24 132 35"
                      stroke="currentColor"
                      stroke-width="3"
                      stroke-linecap="round"
                      opacity=".6"/>

                <path d="M100 28C111 28 120 32 128 40"
                      stroke="currentColor"
                      stroke-width="3"
                      stroke-linecap="round"
                      opacity=".7"/>


                {{-- Router --}}
                <rect x="48" y="48" width="70" height="38" rx="8"
                      fill="white"
                      fill-opacity=".18"
                      stroke="white"
                      stroke-opacity=".6"
                      stroke-width="2"/>

                <rect x="56" y="56" width="54" height="5" rx="2.5"
                      fill="white"
                      fill-opacity=".5"/>


                {{-- Lampu --}}
                <circle cx="59" cy="75" r="3" fill="white"/>
                <circle cx="69" cy="75" r="3" fill="white" fill-opacity=".7"/>
                <circle cx="79" cy="75" r="3" fill="white" fill-opacity=".5"/>


                {{-- Antena --}}
                <path d="M65 48V36"
                      stroke="white"
                      stroke-width="2"
                      stroke-linecap="round"/>

                <path d="M101 48V36"
                      stroke="white"
                      stroke-width="2"
                      stroke-linecap="round"/>


                {{-- Perangkat kiri --}}
                <rect x="12" y="70" width="30" height="22" rx="4"
                      fill="white"
                      fill-opacity=".16"
                      stroke="white"
                      stroke-opacity=".5"
                      stroke-width="1.5"/>

                <path d="M18 76H36M18 82H31"
                      stroke="white"
                      stroke-opacity=".7"
                      stroke-width="1.5"
                      stroke-linecap="round"/>


                {{-- Perangkat kanan --}}
                <rect x="124" y="70" width="30" height="22" rx="4"
                      fill="white"
                      fill-opacity=".16"
                      stroke="white"
                      stroke-opacity=".5"
                      stroke-width="1.5"/>

                <path d="M130 76H148M130 82H143"
                      stroke="white"
                      stroke-opacity=".7"
                      stroke-width="1.5"
                      stroke-linecap="round"/>


                {{-- Garis koneksi --}}
                <path d="M42 80H48M118 80H124"
                      stroke="white"
                      stroke-opacity=".6"
                      stroke-width="2"
                      stroke-linecap="round"/>

            </svg>

        </div>


        {{-- ================= GELOMBANG PUTIH ================= --}}
        <svg
            class="absolute bottom-[-1px] left-0 w-full h-14"
            viewBox="0 0 500 80"
            preserveAspectRatio="none"
            fill="white">

            <path d="M0 55C80 15 150 15 230 42C330 75 410 65 500 25V80H0Z"/>

        </svg>

    </div>


    {{-- ================= CONTENT ================= --}}
    <div class="px-5 pt-5 flex-1">

        <p class="text-[10px] font-bold {{ $warna['text'] }} uppercase tracking-[0.12em]">

            Materi Pembelajaran

        </p>


        <h3 class="text-lg font-bold text-slate-800 leading-snug mt-2 {{ $warna['text'] }} transition-colors duration-300">

            {{ $m->judul }}

        </h3>


        @if ($m->kompetensi_dasar)

            <p class="text-sm text-slate-400 leading-relaxed mt-2 line-clamp-2">

                {{ $m->kompetensi_dasar }}

            </p>

        @else

            <p class="text-sm text-slate-400 mt-2">

                Pelajari materi ini untuk meningkatkan pemahamanmu.

            </p>

        @endif

    </div>


    {{-- ================= FOOTER ================= --}}
    <div class="mx-5 mt-5 pt-4 pb-5 border-t border-slate-100 flex items-center justify-between">

        <div class="flex items-center gap-2">

            @if ($m->video_url)

                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-500 bg-rose-50 px-2.5 py-1.5 rounded-lg">

                    <svg class="w-3.5 h-3.5"
                         fill="currentColor"
                         viewBox="0 0 24 24">

                        <path d="M8 5v14l11-7z"/>

                    </svg>

                    Video tersedia

                </span>

            @else

                <span class="inline-flex items-center gap-1.5 text-xs text-slate-400">

                    <svg class="w-4 h-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24"
                         stroke-width="2">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6l4 2"/>

                        <circle cx="12" cy="12" r="9"/>

                    </svg>

                    Siap dipelajari

                </span>

            @endif

        </div>


        {{-- Tombol Buka --}}
        <div class="inline-flex items-center gap-2 {{ $warna['button'] }} text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow-sm group-hover:shadow-md transition-all duration-300">

            <span>
                Buka
            </span>

            <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24"
                 stroke-width="2">

                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 5l7 7-7 7"/>

            </svg>

        </div>

    </div>


    {{-- Hover glow --}}
    <div class="absolute -right-16 -bottom-16 w-40 h-40 {{ $warna['soft'] }} rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

</a>
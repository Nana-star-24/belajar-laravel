{{--
    Daftar file asesmen berbentuk file (siswa) — versi ringkas yang diletakkan DI DALAM kartu,
    di sisi kanan (desktop) atau di bawah judul tapi tetap dalam kartu (HP).
    Klik baris file = langsung lihat (tab baru untuk PDF/gambar, selain itu terunduh). Tombol Unduh tersendiri.
    Butuh: $kuis (dengan relasi lampiran)
--}}
<div class="relative z-10 w-full md:w-[24rem] lg:w-[27rem] shrink-0 border-t border-slate-100 pt-3 md:border-t-0 md:pt-0 md:border-l md:pl-5">
    <div class="space-y-2 max-h-52 overflow-y-auto pr-0.5">
        @forelse ($kuis->lampiran as $f)
            <div class="flex items-center gap-2 rounded-xl bg-slate-50 border border-slate-100 pr-2 hover:bg-white hover:border-blue-200 transition">
                <a href="{{ route('siswa.kuis.lampiran.unduh', ['lampiran' => $f, 'lihat' => 1]) }}"
                   @if ($f->bisaDibuka()) target="_blank" rel="noopener" @endif
                   title="Lihat {{ $f->nama_asli }}"
                   class="flex items-center gap-3 min-w-0 flex-1 pl-3 py-2 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300">
                    <span class="text-2xl shrink-0" aria-hidden="true">{{ $f->ikon() }}</span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-800 truncate">{{ $f->nama_asli }}</span>
                        <span class="block text-[11px] text-slate-400">{{ strtoupper($f->ekstensi) }} &middot; {{ $f->ukuranFormatted() }}</span>
                    </span>
                </a>

                <a href="{{ route('siswa.kuis.lampiran.unduh', $f) }}"
                   title="Unduh" aria-label="Unduh {{ $f->nama_asli }}"
                   class="shrink-0 inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg text-xs font-semibold text-white bg-gradient-to-br from-[#1a3266] to-[#315da8] hover:brightness-110 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M5 19h14"/></svg>
                    <span class="hidden lg:inline">Unduh</span>
                </a>
            </div>
        @empty
            <p class="text-sm text-slate-400">Belum ada file.</p>
        @endforelse
    </div>
</div>
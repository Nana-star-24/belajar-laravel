{{--
    Panel "Jawabanmu" untuk asesmen berbentuk file (siswa): upload, ganti, hapus file jawaban,
    serta melihat nilai & komentar guru. Diletakkan tepat di bawah kartu asesmen.
    Butuh: $kuis (relasi pengumpulan.files sebaiknya sudah di-load untuk siswa ini)
    Pesan galat validasi sudah ditampilkan layout di bagian atas halaman.
--}}
@php
    $p        = $kuis->pengumpulan->firstWhere('user_id', auth()->id());
    $berkas   = $p ? $p->files : collect();
    $terkunci = $p && $p->sudahDinilai();
    $lewat    = $kuis->waktu_selesai && now()->gt($kuis->waktu_selesai);
    $bolehUbah = ! $terkunci && ! $lewat;
    $maksFile = 5;
    $sisa     = $maksFile - $berkas->count();
    $terbuka  = (int) session('buka_jawaban') === (int) $kuis->id || (int) old('_kuis_id') === (int) $kuis->id;
    $accept   = '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp4,.mov';
    $idPanel  = 'jawaban-kuis-' . $kuis->id;
    $idForm   = 'form-jawaban-' . $kuis->id;
@endphp

<div id="{{ $idPanel }}" class="{{ $terbuka ? '' : 'hidden' }} rounded-2xl border border-slate-200 bg-slate-50/70 p-5 -mt-1">

    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white flex items-center justify-center text-base shadow-sm" aria-hidden="true">📤</span>
            <div>
                <p class="text-lg font-bold text-slate-800 leading-tight">Jawabanmu</p>
                <p class="text-sm text-slate-500">
                    @if ($terkunci)
                        Sudah dinilai guru, jawaban tidak bisa diubah lagi.
                    @elseif ($lewat)
                        Batas waktu pengumpulan sudah lewat.
                    @elseif ($p)
                        Terakhir diubah {{ $p->waktu_kumpul?->copy()->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}. Kamu masih bisa menambah, mengganti, atau menghapus file.
                    @else
                        Unggah file jawabanmu (maks. {{ $maksFile }} file, masing-masing 20 MB).
                    @endif
                </p>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('{{ $idPanel }}').classList.add('hidden')"
                class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-500 hover:bg-slate-100 flex items-center justify-center" aria-label="Tutup">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- nilai & komentar guru --}}
    @if ($terkunci)
        <div class="mt-4 rounded-xl border border-green-100 bg-green-50 px-4 py-3">
            <p class="text-base font-bold text-green-700">Nilai: {{ $p->nilaiTampil() }}</p>
            @if ($p->komentar_guru)
                <p class="text-base text-green-800/80 mt-1 whitespace-pre-line break-words">{{ $p->komentar_guru }}</p>
            @endif
        </div>
    @elseif ($p && $p->komentar_guru)
        <div class="mt-4 rounded-xl border border-amber-100 bg-amber-50 px-4 py-3">
            <p class="text-sm font-bold text-amber-700">Komentar guru</p>
            <p class="text-base text-amber-800/80 mt-1 whitespace-pre-line break-words">{{ $p->komentar_guru }}</p>
        </div>
    @endif

    {{-- file yang sudah dikirim --}}
    @if ($berkas->isNotEmpty())
        <div class="mt-4 space-y-2">
            @foreach ($berkas as $f)
                <div class="flex flex-wrap items-center gap-3 bg-white border border-slate-100 rounded-xl px-3.5 py-2.5">
                    <span class="text-2xl shrink-0" aria-hidden="true">{{ $f->ikon() }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-base font-semibold text-slate-800 truncate">{{ $f->nama_asli }}</p>
                        <p class="text-sm text-slate-400">{{ strtoupper($f->ekstensi) }} &middot; {{ $f->ukuranFormatted() }}</p>
                    </div>

                    @if ($f->bisaDibuka())
                        <a href="{{ route('siswa.kuis.jawaban.unduh', ['file' => $f, 'lihat' => 1]) }}" target="_blank" rel="noopener"
                           class="text-sm font-semibold text-blue-700 bg-blue-50 border border-blue-100 px-4 py-2 rounded-lg hover:bg-blue-100 transition">Buka</a>
                    @endif
                    <a href="{{ route('siswa.kuis.jawaban.unduh', $f) }}"
                       class="text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2 rounded-lg hover:bg-slate-100 transition">Unduh</a>

                    @if ($bolehUbah)
                        {{-- Ganti: hanya memilih file. Terkirim bersama tombol "Simpan perubahan" di bawah (input terhubung lewat atribut form=). --}}
                        <div data-ganti-baris class="flex flex-wrap items-center gap-2">
                            <label data-ganti-label class="cursor-pointer text-sm font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 px-4 py-2 rounded-lg hover:bg-indigo-100 transition">
                                Ganti
                                <input type="file" name="pengganti[{{ $f->id }}]" form="{{ $idForm }}" accept="{{ $accept }}" class="hidden" onchange="pilihPengganti(this)">
                            </label>
                            <span data-ganti-nama class="hidden max-w-[11rem] truncate text-sm font-semibold text-indigo-700" title=""></span>
                            <button type="button" data-ganti-batal onclick="batalPengganti(this)"
                                    class="hidden text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-4 py-2 rounded-lg hover:bg-slate-100 transition">Batal</button>
                        </div>

                        <form method="POST" action="{{ route('siswa.kuis.jawaban.hapus-file', $f) }}"
                              onsubmit="return konfirmHapus(this)"
                              data-konfirm-judul="Hapus file ini?"
                              data-konfirm-pesan="{{ $f->nama_asli }} akan dihapus dari jawabanmu.">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-red-500 bg-red-50 border border-red-100 px-4 py-2 rounded-lg hover:bg-red-500 hover:text-white transition">Hapus</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- tambah file + simpan semua perubahan (tambah & ganti) dalam satu tombol --}}
    @if ($bolehUbah)
        <form id="{{ $idForm }}" method="POST" action="{{ route('siswa.kuis.jawaban.simpan', $kuis) }}" enctype="multipart/form-data"
              class="mt-4 rounded-xl border-2 border-dashed border-slate-200 bg-white px-4 py-4">
            @csrf
            <input type="hidden" name="_kuis_id" value="{{ $kuis->id }}">

            @if ($sisa > 0)
                <label for="jawaban-{{ $kuis->id }}" class="block text-base font-semibold text-slate-700">
                    {{ $p ? 'Tambah file' : 'Pilih file jawaban' }}
                    <span class="font-normal text-slate-400">(bisa lebih dari satu, sisa {{ $sisa }} file)</span>
                </label>
                <input id="jawaban-{{ $kuis->id }}" type="file" name="jawaban[]" multiple accept="{{ $accept }}"
                       class="mt-2 block w-full text-base text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-5 file:py-2.5 file:text-base file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
                <p class="text-sm text-slate-400 mt-1.5">PDF, Word, PowerPoint, Excel, gambar, ZIP, atau video. Maksimal 20 MB per file.</p>
            @else
                <p class="text-sm text-slate-500">Jumlah file sudah mencapai batas {{ $maksFile }}. Hapus file yang ada untuk menambah, atau ganti file lalu simpan.</p>
            @endif

            <button type="submit"
                    class="mt-3 inline-flex items-center gap-2 text-base font-semibold text-white bg-gradient-to-br from-[#1a3266] to-[#315da8] px-6 py-3 rounded-xl shadow-md shadow-blue-900/20 hover:-translate-y-0.5 active:scale-95 transition">
                {{ $p ? 'Simpan perubahan' : 'Kirim jawaban' }}
            </button>
            @if ($p)
                <p class="text-sm text-slate-400 mt-2">File yang dipilih lewat tombol Ganti dan file yang ditambahkan baru terkirim setelah kamu menekan tombol ini.</p>
            @endif
        </form>
    @endif

    {{-- hapus seluruh jawaban --}}
    @if ($p && $bolehUbah && $berkas->count() > 1)
        <form method="POST" action="{{ route('siswa.kuis.jawaban.hapus', $kuis) }}" class="mt-3"
              onsubmit="return konfirmHapus(this)"
              data-konfirm-judul="Hapus semua jawaban?"
              data-konfirm-pesan="Semua file jawabanmu untuk asesmen ini akan dihapus. Kamu bisa mengirim ulang setelahnya.">
            @csrf @method('DELETE')
            <button type="submit" class="text-sm font-semibold text-red-500 hover:underline">Hapus semua jawaban</button>
        </form>
    @endif
</div>

@if ($terbuka)
    <script>document.getElementById('{{ $idPanel }}')?.scrollIntoView({ block: 'center' });</script>
@endif
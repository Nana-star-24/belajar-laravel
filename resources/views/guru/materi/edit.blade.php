@extends('layouts.app')

@section('title', 'Edit Materi - Konekta')
@section('page-title', 'Edit Materi')

@section('content')

<div class="w-full max-w-none mx-auto">

    {{-- =====================================================
         HERO HEADER
         ===================================================== --}}
    <div class="relative overflow-hidden w-full rounded-[1.6rem] bg-[#162C5A] text-white mb-6 shadow-lg">

        <div class="absolute -top-24 -right-20 w-72 h-72 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-32 right-40 w-72 h-72 rounded-full border border-white/10"></div>
        <div class="absolute top-10 right-[32%] w-20 h-20 rounded-full bg-white/5 border border-white/10"></div>
        <div class="absolute bottom-8 right-[22%] w-10 h-10 rounded-full bg-white/5"></div>
        <div class="absolute inset-0 opacity-20"
             style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 24px 24px;"></div>

        <div class="relative z-10 px-7 py-8 md:px-10 md:py-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-7">

                <div class="flex items-center gap-5 min-w-0">
                    <div class="w-16 h-16 md:w-[72px] md:h-[72px] rounded-[1.4rem] bg-white/10 border border-white/20 backdrop-blur-md flex items-center justify-center shrink-0 shadow-lg">
                        <svg class="w-8 h-8 md:w-9 md:h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/10 mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                            <span class="text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] text-blue-50">Mode Edit</span>
                        </div>

                        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">Edit Materi</h2>

                        <p class="text-sm md:text-[15px] text-blue-100 mt-1.5 max-w-xl truncate" title="{{ $materi->judul }}">
                            Perbarui materi &ldquo;{{ $materi->judul }}&rdquo; sebelum dibagikan ke siswa.
                        </p>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-3 px-4 py-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-sm shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-blue-100 uppercase tracking-wider">Terakhir diubah</p>
                        <p class="text-sm font-bold">{{ $materi->updated_at ? $materi->updated_at->diffForHumans() : '-' }}</p>
                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- =====================================================
         FORM CONTAINER
         ===================================================== --}}
    <div class="max-w-5xl mx-auto">

        <div class="relative bg-white rounded-[2rem] border border-slate-200/70 shadow-[0_25px_70px_-25px_rgba(15,23,42,0.25)] overflow-hidden">

            <div class="h-1.5 bg-gradient-to-r from-[#15558a] via-blue-500 to-cyan-400"></div>

            {{-- Form header --}}
            <div class="relative px-6 md:px-9 py-7 border-b border-slate-100 bg-gradient-to-r from-slate-50 via-white to-blue-50/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-[15px] bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-200">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-slate-800">Perbarui Materi</h3>
                                <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-100 text-[10px] font-bold text-amber-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Sedang Diedit
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">Ubah informasi yang perlu, lalu simpan perubahan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('guru.materi.update', $materi) }}" enctype="multipart/form-data" class="p-5 md:p-8 lg:p-9 space-y-6">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="rounded-2xl border border-red-100 bg-red-50 px-5 py-4 text-sm text-red-600">
                        <p class="font-semibold mb-1">Ada yang perlu diperbaiki:</p>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- ================= SECTION 01 ================= --}}
                <div class="group rounded-[1.6rem] border border-slate-200 bg-white shadow-sm hover:shadow-md transition duration-300 overflow-hidden">
                    <div class="px-6 py-5 bg-gradient-to-r from-blue-50/80 via-white to-white border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-extrabold shadow-md shadow-blue-200">01</div>
                            <div>
                                <h4 class="text-base font-bold text-black">Informasi Dasar</h4>
                                <p class="text-sm text-slate-600 mt-0.5">Identitas materi pembelajaran.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 md:p-7 space-y-5">
                        <div>
                            <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">
                                Judul Materi <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                                </div>
                                <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-base text-black placeholder:text-slate-500 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 focus:bg-white transition duration-200">
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">
                                Kompetensi Dasar <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                                </div>
                                <input type="text" name="kompetensi_dasar" value="{{ old('kompetensi_dasar', $materi->kompetensi_dasar) }}" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-base text-black placeholder:text-slate-500 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 focus:bg-white transition duration-200">
                            </div>
                        </div>
                    </div>
                </div>


                {{-- ================= SECTION 02 ================= --}}
                <div class="group rounded-[1.6rem] border border-slate-200 bg-white shadow-sm hover:shadow-md transition duration-300 overflow-hidden">
                    <div class="px-6 py-5 bg-gradient-to-r from-violet-50/80 via-white to-white border-b border-slate-100">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-violet-600 text-white flex items-center justify-center text-sm font-extrabold shadow-md shadow-violet-200">02</div>
                                <div>
                                    <h4 class="text-base font-bold text-black">Isi Pembelajaran</h4>
                                    <p class="text-sm text-slate-600 mt-0.5">Materi yang akan dipelajari siswa.</p>
                                </div>
                            </div>
                            <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg bg-violet-50 border border-violet-100 text-sm font-bold text-black">
                                <span id="hitung-konten">0</span>&nbsp;karakter
                            </span>
                        </div>
                    </div>

                    <div class="p-6 md:p-7">
                        <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">
                            Isi Materi <span class="text-red-500">*</span>
                        </label>
                        <textarea id="konten-materi" name="konten" rows="10" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-base leading-relaxed text-black placeholder:text-slate-500 resize-y focus:outline-none focus:ring-4 focus:ring-violet-100 focus:border-violet-400 focus:bg-white transition duration-200">{{ old('konten', $materi->konten) }}</textarea>
                    </div>
                </div>


                {{-- ================= SECTION 03 ================= --}}
                <div class="group rounded-[1.6rem] border border-slate-200 bg-white shadow-sm hover:shadow-md transition duration-300 overflow-hidden">
                    <div class="px-6 py-5 bg-gradient-to-r from-emerald-50/80 via-white to-white border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm font-extrabold shadow-md shadow-emerald-200">03</div>
                            <div>
                                <h4 class="text-base font-bold text-black">Media Pembelajaran</h4>
                                <p class="text-sm text-slate-600 mt-0.5">Video dan file pendukung materi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 md:p-7 space-y-7">

                        {{-- Link video --}}
                        <div>
                            <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">
                                Link Video <span class="text-xs font-semibold text-slate-400">(opsional)</span>
                            </label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                                </div>
                                <input type="url" name="video_url" value="{{ old('video_url', $materi->video_url) }}" placeholder="https://www.youtube.com/watch?v=..."
                                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-base text-black placeholder:text-slate-500 focus:outline-none focus:ring-4 focus:ring-emerald-100 focus:border-emerald-400 focus:bg-white transition duration-200">
                            </div>
                        </div>

                        {{-- File terlampir --}}
                        @if ($materi->lampiran->isNotEmpty())
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <label class="text-base font-bold text-black">File Terlampir</label>
                                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1 rounded-full">
                                        {{ $materi->lampiran->count() }} file
                                    </span>
                                </div>

                                <div class="space-y-2.5">
                                    @foreach ($materi->lampiran as $l)
                                        <div class="flex items-center justify-between gap-3 p-3.5 rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-emerald-200 hover:shadow-sm transition">
                                            <a href="{{ asset('storage/' . $l->path) }}" target="_blank" class="flex items-center gap-3 min-w-0 flex-1 group/file">
                                                <span class="w-11 h-11 shrink-0 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-xl shadow-sm">{{ $l->ikon() }}</span>
                                                <span class="min-w-0">
                                                    <span class="block text-sm md:text-base font-semibold text-black truncate group-hover/file:text-blue-700 transition">{{ $l->nama_asli }}</span>
                                                    <span class="block text-xs text-slate-500 mt-0.5">
                                                        {{ strtoupper($l->ekstensi ?? 'file') }} &middot; {{ $l->ukuranFormatted() }}
                                                    </span>
                                                </span>
                                            </a>

                                            <button type="button"
                                                onclick="if (confirm('Hapus file ini dari materi?')) document.getElementById('hapus-lampiran-{{ $l->id }}').submit()"
                                                class="shrink-0 inline-flex items-center gap-1.5 text-xs font-semibold text-red-500 bg-red-50 hover:bg-red-500 hover:text-white px-3.5 py-2 rounded-xl transition active:scale-95">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                Hapus
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Upload file baru --}}
                        <div>
                            <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">
                                Tambah File Baru <span class="text-xs font-semibold text-slate-400">(opsional, bisa pilih beberapa)</span>
                            </label>

                            <div id="dropzone" class="rounded-[1.5rem] border-2 border-dashed border-blue-200 bg-gradient-to-b from-blue-50/50 to-white p-8 md:p-10 transition duration-200">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-16 h-16 rounded-[1.3rem] bg-white border border-blue-100 text-black flex items-center justify-center mb-4 shadow-sm">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                                    </div>
                                    <h5 class="text-lg font-bold text-black">Upload file tambahan</h5>
                                    <p class="text-sm text-slate-600 mt-1 mb-5">Seret file ke sini, atau pilih dari perangkatmu</p>

                                    <label class="inline-flex items-center gap-2 cursor-pointer bg-[#162C5A] hover:bg-[#102247] text-white px-7 py-3.5 rounded-xl text-base font-bold shadow-lg shadow-slate-300/40 hover:shadow-xl hover:-translate-y-0.5 transition duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Pilih File
                                        <input id="input-lampiran" type="file" name="lampiran[]" multiple
                                            accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp4,.mov"
                                            class="hidden">
                                    </label>

                                    <p class="text-sm text-slate-600 mt-3">Maksimal 20MB per file</p>
                                </div>

                                {{-- daftar file yang baru dipilih --}}
                                <div id="daftar-baru" class="hidden mt-6 space-y-2"></div>
                            </div>

                            <div class="mt-3 flex items-start gap-3 px-4 py-3.5 rounded-xl bg-amber-50/70 border border-amber-100">
                                <svg class="w-4 h-4 text-amber-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/></svg>
                                <p class="text-sm leading-relaxed text-black">
                                    File baru akan <span class="font-bold">ditambahkan</span>, bukan menggantikan file yang sudah ada.
                                    Untuk menghapus file lama, gunakan tombol Hapus di daftar file terlampir.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>


                {{-- ================= ACTION ================= --}}
                <div class="pt-3">
                    <div class="rounded-[1.5rem] bg-slate-50 border border-slate-200 p-4 md:p-5">
                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                            <a href="{{ $materi->pengampu_id ? route('guru.kelas.show', [$materi->pengampu_id, 'tab' => 'materi']) : route('guru.materi.index') }}"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl border border-slate-200 bg-white text-black text-base font-semibold hover:bg-slate-100 hover:border-slate-300 transition duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                Batal
                            </a>

                            <button type="submit"
                                class="group inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-[#162C5A] hover:bg-[#102247] text-white text-base font-bold shadow-lg shadow-slate-300/50 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition duration-200">
                                <svg class="w-4 h-4 group-hover:scale-110 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>

            </form>

            {{-- Form hapus lampiran ditaruh DI LUAR form utama (HTML tidak boleh nested form) --}}
            @foreach ($materi->lampiran as $l)
                <form id="hapus-lampiran-{{ $l->id }}" method="POST" action="{{ route('guru.materi.hapus-lampiran', $l) }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach

        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        // penghitung karakter isi materi
        const konten  = document.getElementById('konten-materi');
        const hitung  = document.getElementById('hitung-konten');
        if (konten && hitung) {
            const update = function () { hitung.textContent = konten.value.length.toLocaleString('id-ID'); };
            konten.addEventListener('input', update);
            update();
        }

        // daftar file baru + drag & drop
        const input = document.getElementById('input-lampiran');
        const daftar = document.getElementById('daftar-baru');
        const zone = document.getElementById('dropzone');
        if (!input || !daftar || !zone) return;

        function ukuran(b) {
            if (b >= 1048576) return (b / 1048576).toFixed(1) + ' MB';
            if (b >= 1024) return (b / 1024).toFixed(1) + ' KB';
            return b + ' B';
        }

        function tampilkan() {
            daftar.innerHTML = '';
            const files = Array.from(input.files);
            daftar.classList.toggle('hidden', files.length === 0);

            files.forEach(function (f) {
                const baris = document.createElement('div');
                baris.className = 'flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-white border border-emerald-100 text-left';

                const nama = document.createElement('span');
                nama.className = 'text-sm font-semibold text-black truncate';
                nama.textContent = f.name;

                const info = document.createElement('span');
                info.className = 'shrink-0 text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full';
                info.textContent = ukuran(f.size) + (f.size > 20 * 1048576 ? ' - terlalu besar' : '');

                baris.appendChild(nama);
                baris.appendChild(info);
                daftar.appendChild(baris);
            });
        }

        input.addEventListener('change', tampilkan);

        ['dragenter', 'dragover'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) {
                e.preventDefault();
                zone.classList.add('border-blue-500', 'bg-blue-50');
            });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) {
                e.preventDefault();
                zone.classList.remove('border-blue-500', 'bg-blue-50');
            });
        });
        zone.addEventListener('drop', function (e) {
            if (e.dataTransfer && e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                tampilkan();
            }
        });
    })();
</script>
@endpush

@endsection
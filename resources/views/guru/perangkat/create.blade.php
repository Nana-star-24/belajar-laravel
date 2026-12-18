@extends('layouts.app')

@section('title', 'Tambah ' . $label . ' - Konekta')
@section('page-title', 'Tambah ' . $label)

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
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/10 mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                            <span class="text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] text-blue-50">Perangkat Ajar</span>
                        </div>

                        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">Tambah {{ $label }}</h2>

                        <p class="text-sm md:text-[15px] text-blue-100 mt-1.5 max-w-xl">
                            Unggah dokumen {{ $label }} untuk dibagikan di kelas ini.
                        </p>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-3 px-4 py-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-sm shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] text-blue-100 uppercase tracking-wider">{{ $pengampu->mapel->nama_mapel }}</p>
                        <p class="text-sm font-bold">{{ $pengampu->kelas->nama_kelas }}</p>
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

            <div class="relative px-6 md:px-9 py-7 border-b border-slate-100 bg-gradient-to-r from-slate-50 via-white to-blue-50/50">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-[15px] bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg font-bold text-slate-800">Informasi {{ $label }}</h3>
                            <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-[10px] font-bold text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Form Aktif
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Lengkapi informasi berikut sebelum menyimpan dokumen.</p>
                    </div>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('guru.kelas.perangkat.store', $pengampu) }}"
                  enctype="multipart/form-data"
                  class="p-5 md:p-8 lg:p-9 space-y-6">
                @csrf
                <input type="hidden" name="jenis" value="{{ $jenis }}">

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
                                <h4 class="text-base font-bold text-black">Informasi Dokumen</h4>
                                <p class="text-sm text-slate-600 mt-0.5">Judul dan keterangan singkat dokumen.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 md:p-7 space-y-5">
                        <div>
                            <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">
                                Judul <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                                </div>
                                <input type="text" name="judul" value="{{ old('judul') }}" required
                                    placeholder="Contoh: {{ $label }} Bab 1 - Jaringan Dasar"
                                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-base text-black placeholder:text-slate-500 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 focus:bg-white transition duration-200">
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">
                                Keterangan <span class="text-xs font-semibold text-slate-400">(opsional)</span>
                            </label>
                            <textarea name="deskripsi" rows="4" placeholder="Tulis ringkasan singkat isi dokumen..."
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-base leading-relaxed text-black placeholder:text-slate-500 resize-y focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 focus:bg-white transition duration-200">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>


                {{-- ================= SECTION 02 ================= --}}
                <div class="group rounded-[1.6rem] border border-slate-200 bg-white shadow-sm hover:shadow-md transition duration-300 overflow-hidden">
                    <div class="px-6 py-5 bg-gradient-to-r from-emerald-50/80 via-white to-white border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm font-extrabold shadow-md shadow-emerald-200">02</div>
                            <div>
                                <h4 class="text-base font-bold text-black">File Dokumen</h4>
                                <p class="text-sm text-slate-600 mt-0.5">PDF, Word, PowerPoint, Excel, TXT, atau arsip.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 md:p-7">
                        <div class="dz rounded-[1.5rem] border-2 border-dashed border-blue-200 bg-gradient-to-b from-blue-50/50 to-white p-8 md:p-10 transition duration-200">

                            <div class="dz-kosong flex flex-col items-center text-center">
                                <div class="w-16 h-16 rounded-[1.3rem] bg-white border border-blue-100 text-black flex items-center justify-center mb-4 shadow-sm">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                                </div>
                                <h5 class="text-lg font-bold text-black">Upload file {{ $label }}</h5>
                                <p class="text-sm text-slate-600 mt-1 mb-5">Seret file ke sini, atau pilih dari perangkatmu</p>

                                <label class="inline-flex items-center gap-2 cursor-pointer bg-[#162C5A] hover:bg-[#102247] text-white px-7 py-3.5 rounded-xl text-base font-bold shadow-lg shadow-slate-300/40 hover:shadow-xl hover:-translate-y-0.5 transition duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Pilih File
                                    <input type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.zip,.rar" class="hidden">
                                </label>

                                <p class="text-sm text-slate-600 mt-3">Maksimal 20MB</p>
                            </div>

                            <div class="dz-info hidden">
                                <div class="flex items-center justify-between gap-3 text-left">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-12 h-12 shrink-0 rounded-xl bg-emerald-500 text-white flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.6"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="dz-nama block text-base font-semibold text-black truncate"></span>
                                            <span class="dz-ukuran block text-sm font-medium text-emerald-600"></span>
                                        </span>
                                    </div>
                                    <button type="button" class="dz-hapus shrink-0 text-sm font-semibold text-slate-500 hover:text-red-500 bg-white border border-slate-200 hover:border-red-200 px-4 py-2 rounded-xl transition">Batal pilih</button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 flex items-start gap-3 px-4 py-3.5 rounded-xl bg-blue-50/60 border border-blue-100">
                            <svg class="w-4 h-4 text-black mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/></svg>
                            <p class="text-sm leading-relaxed text-black">
                                Format didukung: PDF, Word, PowerPoint, Excel, TXT, dan ZIP/RAR.
                            </p>
                        </div>
                    </div>
                </div>


                {{-- ================= ACTION ================= --}}
                <div class="pt-3">
                    <div class="rounded-[1.5rem] bg-slate-50 border border-slate-200 p-4 md:p-5">
                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                            <a href="{{ route('guru.kelas.show', [$pengampu, 'tab' => $tabKembali]) }}"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl border border-slate-200 bg-white text-black text-base font-semibold hover:bg-slate-100 hover:border-slate-300 transition duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                Batal
                            </a>

                            <button type="submit"
                                class="group inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-[#162C5A] hover:bg-[#102247] text-white text-base font-bold shadow-lg shadow-slate-300/50 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition duration-200">
                                <svg class="w-4 h-4 group-hover:scale-110 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                                Simpan {{ $label }}
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<style>
    .dz-over { border-color: #3b82f6 !important; background: #eff6ff !important; }
</style>

@push('scripts')
<script>
    (function () {
        function ukuran(b) {
            if (b >= 1048576) return (b / 1048576).toFixed(1) + ' MB';
            if (b >= 1024) return Math.round(b / 1024) + ' KB';
            return b + ' B';
        }

        document.querySelectorAll('.dz').forEach(function (zone) {
            const input  = zone.querySelector('input[type=file]');
            const kosong = zone.querySelector('.dz-kosong');
            const info   = zone.querySelector('.dz-info');
            const hapus  = zone.querySelector('.dz-hapus');
            if (!input) return;

            function tampil() {
                if (input.files.length) {
                    const f = input.files[0];
                    zone.querySelector('.dz-nama').textContent = f.name;
                    zone.querySelector('.dz-ukuran').textContent =
                        ukuran(f.size) + (f.size > 20 * 1048576 ? ' - terlalu besar (maks. 20 MB)' : ' - siap diunggah');
                    kosong.classList.add('hidden');
                    info.classList.remove('hidden');
                } else {
                    info.classList.add('hidden');
                    kosong.classList.remove('hidden');
                }
            }

            input.addEventListener('change', tampil);

            if (hapus) {
                hapus.addEventListener('click', function () {
                    input.value = '';
                    tampil();
                });
            }

            ['dragenter', 'dragover'].forEach(function (ev) {
                zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('dz-over'); });
            });
            ['dragleave', 'drop'].forEach(function (ev) {
                zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('dz-over'); });
            });
            zone.addEventListener('drop', function (e) {
                if (e.dataTransfer && e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    tampil();
                }
            });
        });
    })();
</script>
@endpush

@endsection

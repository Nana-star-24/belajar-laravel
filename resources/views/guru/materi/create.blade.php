@extends('layouts.app')

@section('title', 'Materi Baru - Konekta')
@section('page-title', 'Materi Baru')

@section('content')

<div class="w-full max-w-none mx-auto">

    {{-- =====================================================
         HERO HEADER
         ===================================================== --}}
    <div class="relative overflow-hidden w-full rounded-[1.6rem] bg-[#162C5A] text-white px-7 py-7 md:px-8 md:py-8 mb-6 shadow-lg">

        {{-- Background Decoration --}}
        <div class="absolute -top-24 -right-20 w-72 h-72 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-32 right-40 w-72 h-72 rounded-full border border-white/10"></div>
        <div class="absolute top-10 right-[32%] w-20 h-20 rounded-full bg-white/5 border border-white/10"></div>
        <div class="absolute bottom-8 right-[22%] w-10 h-10 rounded-full bg-white/5"></div>

        <div class="absolute inset-0 opacity-20"
             style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 24px 24px;">
        </div>

        {{-- Hero Content --}}
        <div class="relative z-10 px-7 py-8 md:px-10 md:py-10">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-7">

                <div class="flex items-center gap-5">

                    {{-- Icon --}}
                    <div class="w-16 h-16 md:w-[72px] md:h-[72px] rounded-[1.4rem] bg-white/10 border border-white/20 backdrop-blur-md flex items-center justify-center shrink-0 shadow-lg">

                        <svg
                            class="w-8 h-8 md:w-9 md:h-9 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            stroke-width="1.6">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />

                        </svg>

                    </div>

                    <div>

                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/10 mb-2">

                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>

                            <span class="text-[10px] md:text-[11px] font-bold uppercase tracking-[0.18em] text-blue-50">
                                Pusat Pembelajaran
                            </span>

                        </div>

                        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                            Materi Baru
                        </h2>

                        <p class="text-sm md:text-[15px] text-blue-100 mt-1.5 max-w-xl">
                            Buat dan bagikan materi pembelajaran dengan mudah kepada siswa.
                        </p>

                    </div>

                </div>

                {{-- Hero Badge --}}
                <div class="hidden md:flex items-center gap-3 px-4 py-3 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-sm">

                    <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center">

                        <svg
                            class="w-5 h-5 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            stroke-width="1.7">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6v12m6-6H6"/>

                        </svg>

                    </div>

                    <div>
                        <p class="text-[10px] text-blue-100 uppercase tracking-wider">
                            Buat Materi
                        </p>

                        <p class="text-sm font-bold">
                            Siap Dibagikan
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         FORM CONTAINER
         ===================================================== --}}
    <div class="max-w-5xl mx-auto">

        {{-- MAIN FORM CARD --}}
        <div class="relative bg-white rounded-[2rem] border border-slate-200/70 shadow-[0_25px_70px_-25px_rgba(15,23,42,0.25)] overflow-hidden">

            {{-- Top Accent --}}
            <div class="h-1.5 bg-gradient-to-r from-[#15558a] via-blue-500 to-cyan-400"></div>


            {{-- =================================================
                 FORM HEADER
                 ================================================= --}}
            <div class="relative px-6 md:px-9 py-7 border-b border-slate-100 bg-gradient-to-r from-slate-50 via-white to-blue-50/50">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                    <div class="flex items-center gap-4">

                        <div class="w-12 h-12 rounded-[15px] bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-200">

                            <svg
                                class="w-6 h-6 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="1.8">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 4v16m8-8H4"/>

                            </svg>

                        </div>

                        <div>

                            <div class="flex items-center gap-2">

                                <h3 class="text-lg font-bold text-slate-800">
                                    Informasi Materi
                                </h3>

                                <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-[10px] font-bold text-emerald-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Form Aktif
                                </span>

                            </div>

                            <p class="text-xs text-slate-400 mt-1">
                                Lengkapi informasi berikut sebelum menyimpan materi.
                            </p>

                        </div>

                    </div>

                    <div class="hidden sm:flex items-center gap-2 text-[11px] text-slate-400">

                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>

                        Isi dengan lengkap

                    </div>

                </div>

            </div>


            {{-- =================================================
                 FORM
                 ================================================= --}}
            <form
                method="POST"
                action="{{ route('guru.materi.store') }}"
                enctype="multipart/form-data"
                class="p-5 md:p-8 lg:p-9 space-y-6">

                @csrf

                @if (! empty($pengampu))
                    <input type="hidden" name="pengampu_id" value="{{ $pengampu->id }}">
                @endif


                {{-- =================================================
                     SECTION 01 — INFORMASI DASAR
                     ================================================= --}}
                <div class="group rounded-[1.6rem] border border-slate-200 bg-white shadow-sm hover:shadow-md transition duration-300 overflow-hidden">

                    {{-- Section Header --}}
                    <div class="px-6 py-5 bg-gradient-to-r from-blue-50/80 via-white to-white border-b border-slate-100">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-extrabold shadow-md shadow-blue-200">
                                01
                            </div>

                            <div>

                                <h4 class="text-base font-bold text-black">
                                    Informasi Dasar
                                </h4>

                                <p class="text-sm text-black mt-0.5">
                                    Tentukan identitas materi pembelajaran.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Section Content --}}
                    <div class="p-6 md:p-7">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Judul --}}
                            <div class="md:col-span-2">

                                <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">

                                    <span>
                                        Judul Materi
                                    </span>

                                    <span class="text-red-500">
                                        *
                                    </span>

                                </label>

                                <div class="relative">

                                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-black pointer-events-none">

                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.7">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M4 6h16M4 12h16M4 18h10"/>

                                        </svg>

                                    </div>

                                    <input
                                        type="text"
                                        name="judul"
                                        value="{{ old('judul') }}"
                                        required
                                        placeholder="Contoh: Pengenalan Jaringan Komputer"
                                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-base text-black placeholder:text-slate-500 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 focus:bg-white transition duration-200">

                                </div>

                            </div>


                            {{-- KD --}}
                            <div class="md:col-span-2">

                                <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">

                                    <span>
                                        Kompetensi Dasar
                                    </span>

                                    <span class="text-red-500">
                                        *
                                    </span>

                                </label>

                                <div class="relative">

                                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-black pointer-events-none">

                                        <svg
                                            class="w-5 h-5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.7">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>

                                        </svg>

                                    </div>

                                    <input
                                        type="text"
                                        name="kompetensi_dasar"
                                        value="{{ old('kompetensi_dasar') }}"
                                        required
                                        placeholder="Contoh: KD 3.1 Pengenalan Jaringan"
                                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-base text-black placeholder:text-slate-500 focus:outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-400 focus:bg-white transition duration-200">

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     SECTION 02 — ISI MATERI
                     ================================================= --}}
                <div class="group rounded-[1.6rem] border border-slate-200 bg-white shadow-sm hover:shadow-md transition duration-300 overflow-hidden">

                    {{-- Section Header --}}
                    <div class="px-6 py-5 bg-gradient-to-r from-violet-50/80 via-white to-white border-b border-slate-100">

                        <div class="flex items-center justify-between gap-4">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-violet-600 text-white flex items-center justify-center text-sm font-extrabold shadow-md shadow-violet-200">
                                    02
                                </div>

                                <div>

                                    <h4 class="text-base font-bold text-black">
                                        Isi Pembelajaran
                                    </h4>

                                    <p class="text-sm text-black mt-0.5">
                                        Tulis materi yang ingin dipelajari siswa.
                                    </p>

                                </div>

                            </div>

                            <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg bg-violet-50 border border-violet-100 text-sm font-bold text-black">
                                Materi utama
                            </span>

                        </div>

                    </div>


                    {{-- Content --}}
                    <div class="p-6 md:p-7">

                        <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">

                            Isi Materi

                            <span class="text-red-500">
                                *
                            </span>

                        </label>

                        <div class="relative">

                            <div class="absolute left-4 top-4 text-black pointer-events-none">

                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.7">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4 5h16M4 9h16M4 13h10M4 17h7"/>

                                </svg>

                            </div>

                            <textarea
                                name="konten"
                                rows="4"
                                required
                                placeholder="Tulis isi materi pembelajaran di sini..."
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 text-base leading-7 text-black placeholder:text-slate-500 focus:outline-none focus:ring-4 focus:ring-violet-100 focus:border-violet-400 focus:bg-white transition duration-200 resize-y">{{ old('konten') }}</textarea>

                        </div>

                        <div class="flex items-start gap-2 mt-3 px-3 py-2.5 rounded-xl bg-violet-50/60 border border-violet-100">

                            <svg
                                class="w-4 h-4 text-black mt-0.5 shrink-0"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/>

                            </svg>

                            <p class="text-sm leading-relaxed text-black">
                                Gunakan bahasa yang jelas agar materi mudah dipahami siswa.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     SECTION 03 — MEDIA PEMBELAJARAN
                     ================================================= --}}
                <div class="group rounded-[1.6rem] border border-slate-200 bg-white shadow-sm hover:shadow-md transition duration-300 overflow-hidden">

                    {{-- Section Header --}}
                    <div class="px-6 py-5 bg-gradient-to-r from-red-50/80 via-white to-white border-b border-slate-100">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center text-sm font-extrabold shadow-md shadow-red-200">
                                03
                            </div>

                            <div>

                                <h4 class="text-base font-bold text-black">
                                    Media Pembelajaran
                                </h4>

                                <p class="text-sm text-black mt-0.5">
                                    Tambahkan video atau file pendukung.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Content --}}
                    <div class="p-6 md:p-7">

                        {{-- VIDEO --}}
                        <div class="mb-7">

                            <label class="flex items-center gap-2 text-base font-bold text-black mb-2.5">

                                Link Video

                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-sm font-medium text-black">
                                    Opsional
                                </span>

                            </label>

                            <div class="relative">

                                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-red-500">

                                    <svg
                                        class="w-5 h-5"
                                        fill="currentColor"
                                        viewBox="0 0 24 24">

                                        <path d="M23.498 6.186a2.999 2.999 0 0 0-2.112-2.112C19.505 3.5 12 3.5 12 3.5s-7.505 0-9.386.574A2.999 2.999 0 0 0 .502 6.186 31.68 31.68 0 0 0 0 12a31.68 31.68 0 0 0 .502 5.814 2.999 2.999 0 0 0 2.112 2.112C4.495 20.5 12 20.5s7.505-.574 9.386-.574a2.999 2.999 0 0 0 2.112-2.112A31.68 31.68 0 0 0 24 12a31.68 31.68 0 0 0-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>

                                    </svg>

                                </div>

                                <input
                                    type="url"
                                    name="video_url"
                                    value="{{ old('video_url') }}"
                                    placeholder="https://youtube.com/..."
                                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-base text-black placeholder:text-slate-500 focus:outline-none focus:ring-4 focus:ring-red-100 focus:border-red-300 focus:bg-white transition duration-200">

                            </div>

                            <p class="text-sm text-black mt-2 ml-1">
                                Tambahkan video pembelajaran dari YouTube jika tersedia.
                            </p>

                        </div>


                        {{-- UPLOAD FILE --}}
                        <div>

                            <label class="flex items-center gap-2 text-base font-bold text-black mb-3">

                                Lampiran Materi

                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-sm font-medium text-black">
                                    Opsional
                                </span>

                            </label>


                            <div class="relative border-2 border-dashed border-slate-200 rounded-[1.6rem] bg-gradient-to-br from-slate-50 via-white to-blue-50/50 p-8 md:p-10 hover:border-blue-300 hover:bg-blue-50/40 transition duration-300">

                                <div class="flex flex-col items-center text-center">

                                    <div class="w-16 h-16 rounded-[1.3rem] bg-white border border-blue-100 text-black flex items-center justify-center mb-4 shadow-sm">

                                        <svg
                                            class="w-8 h-8"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.6">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 16V4m0 0L8 8m4-4l4 4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>

                                        </svg>

                                    </div>


                                    <h5 class="text-lg font-bold text-black">
                                        Upload file materi
                                    </h5>

                                    <p class="text-sm text-black mt-1 mb-5">
                                        PDF, dokumen, gambar, arsip, atau video
                                    </p>


                                    <label class="inline-flex items-center gap-2 cursor-pointer bg-[#162C5A] hover:bg-[#102247] text-white px-7 py-3.5 rounded-xl text-base font-bold shadow-lg shadow-slate-300/40 hover:shadow-xl hover:-translate-y-0.5 transition duration-200">

                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 4v16m8-8H4"/>

                                        </svg>

                                        Pilih File

                                        <input
                                            type="file"
                                            name="lampiran[]"
                                            multiple
                                            accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar,.mp4,.mov"
                                            class="hidden">

                                    </label>


                                    <p class="text-sm text-black mt-3">
                                        Maksimal 20MB per file
                                    </p>

                                </div>

                            </div>


                            {{-- INFO FILE --}}
                            <div class="mt-3 flex items-start gap-3 px-4 py-3.5 rounded-xl bg-blue-50/60 border border-blue-100">

                                <svg
                                    class="w-4 h-4 text-black mt-0.5 shrink-0"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/>

                                </svg>

                                <p class="text-sm leading-relaxed text-black">
                                    Format didukung: PDF, Word, PowerPoint, Excel, TXT,
                                    JPG/PNG/GIF, ZIP/RAR, dan MP4/MOV.
                                    Kamu dapat memilih beberapa file sekaligus.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     ACTION BUTTON
                     ================================================= --}}
                <div class="pt-3">

                    <div class="rounded-[1.5rem] bg-slate-50 border border-slate-200 p-4 md:p-5">

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">

                            {{-- BATAL --}}
                            <a
                                href="{{ ! empty($pengampu) ? route('guru.kelas.show', [$pengampu, 'tab' => 'materi']) : route('guru.materi.index') }}"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl border border-slate-200 bg-white text-black text-base font-semibold hover:bg-slate-100 hover:border-slate-300 hover:text-black transition duration-200">

                                <svg
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 19l-7-7 7-7"/>

                                </svg>

                                Batal

                            </a>


                            {{-- SIMPAN --}}
                            <button
                                type="submit"
                                class="group inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-[#162C5A] hover:bg-[#102247] text-white text-base font-bold shadow-lg shadow-slate-300/50 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition duration-200">

                                <svg
                                    class="w-4 h-4 group-hover:scale-110 transition duration-200"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 13l4 4L19 7"/>

                                </svg>

                                Simpan Materi

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
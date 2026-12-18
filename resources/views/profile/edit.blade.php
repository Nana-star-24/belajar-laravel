@extends('layouts.app')

@section('title', 'Profil - Konekta')
@section('page-title', 'Profil Saya')

@section('content')

    {{-- ========================================================= --}}
    {{-- HERO PROFIL --}}
    {{-- ========================================================= --}}
    <div class="relative overflow-hidden rounded-[26px] mb-7
                bg-gradient-to-br from-[#142b5c] via-[#1a3975] to-[#2b5aa4]
                px-6 py-7 md:px-8 md:py-8
                shadow-xl shadow-blue-950/10
                animate-fade-up">

        <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute right-20 -bottom-24 w-48 h-48 rounded-full bg-blue-300/10"></div>
        <div class="absolute left-1/2 -top-20 w-32 h-32 rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-7">

            {{-- Avatar --}}
            <div class="relative shrink-0">

                @if ($user->avatarUrl())
                    <img
                        src="{{ $user->avatarUrl() }}"
                        alt="Foto profil"
                        class="w-28 h-28 md:w-32 md:h-32 rounded-3xl object-cover border-4 border-white/20 shadow-2xl"
                    >
                @else
                    <div class="w-28 h-28 md:w-32 md:h-32 rounded-3xl bg-white/10 border border-white/10 backdrop-blur flex items-center justify-center text-white font-bold text-5xl shadow-2xl">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                {{-- Tombol Ganti Foto --}}
                <label
                    for="avatar-input"
                    class="absolute -bottom-2 -right-2 w-11 h-11 rounded-xl bg-white text-[#1a3266] shadow-xl flex items-center justify-center cursor-pointer hover:scale-110 transition"
                    title="Ganti foto profil"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0118.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <circle cx="12" cy="13" r="3.5"/>
                    </svg>
                </label>

            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">

                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">
                        {{ $user->name }}
                    </h1>

                    <span class="inline-flex items-center gap-2 bg-white/10 border border-white/10 text-blue-100 text-xs font-medium px-3 py-1.5 rounded-full capitalize">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        {{ $user->role }}
                    </span>
                </div>

                <p class="text-blue-100/80 text-sm md:text-base mt-2">
                    {{ $user->email }}
                </p>

                <div class="flex flex-wrap gap-2 mt-4">

                    @if ($user->kelas)
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/10 text-xs md:text-sm text-white">
                            <svg class="w-4 h-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/>
                            </svg>
                            Kelas: {{ $user->kelas->nama_kelas }}
                        </span>
                    @endif

                    @if ($user->role === 'guru' && $user->kelasDiampu->isNotEmpty())
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/10 text-xs md:text-sm text-white">
                            <svg class="w-4 h-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5l8 4.5-8 4.5-8-4.5 8-4.5zM4 12l8 4.5 8-4.5M4 15.5l8 4.5 8-4.5"/>
                            </svg>
                            Mengampu {{ $user->kelasDiampu->count() }} Kelas
                        </span>
                    @endif

                </div>

                {{-- Upload Avatar --}}
                <form
                    id="form-avatar"
                    method="POST"
                    action="{{ route('profile.avatar.update') }}"
                    enctype="multipart/form-data"
                    class="hidden"
                >
                    @csrf
                    <input
                        id="avatar-input"
                        type="file"
                        name="avatar"
                        accept="image/png,image/jpeg,image/webp"
                        onchange="document.getElementById('form-avatar').submit()"
                    >
                </form>

                <div class="mt-4">
                    @if ($user->avatarUrl())
                        <form method="POST" action="{{ route('profile.avatar.destroy') }}">
                            @csrf
                            <button type="submit" class="text-sm text-blue-100 hover:text-white transition underline underline-offset-4">
                                Hapus foto profil
                            </button>
                        </form>
                    @else
                        <label for="avatar-input" class="text-sm text-blue-100 hover:text-white cursor-pointer transition underline underline-offset-4">
                            Unggah foto profil
                        </label>
                    @endif
                </div>

            </div>

        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- CONTENT GRID --}}
    {{-- ========================================================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ================= DATA PROFIL ================= --}}
        <div class="lg:col-span-2 bg-white rounded-[22px] border border-slate-100 shadow-sm overflow-hidden animate-fade-up">

            {{-- Header --}}
            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-4">
                <div class="w-12 h-12 shrink-0 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5.121 17.804A7 7 0 0112 14a7 7 0 016.879 3.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Informasi Profil</h2>
                    <p class="text-sm text-slate-400 mt-0.5">Kelola informasi akun kamu.</p>
                </div>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('profile.update') }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700
                               transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-transparent"
                    >
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700
                               transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-transparent"
                    >
                </div>

                {{-- Password --}}
                <div class="pt-5 border-t border-slate-100">
                    <div class="mb-4">
                        <h3 class="text-sm font-bold text-slate-700">Keamanan Akun</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Kosongkan jika kamu tidak ingin mengubah password.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Password Baru</label>
                            <input
                                type="password"
                                name="password"
                                placeholder="Password baru"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm
                                       transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-transparent"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Ulangi Password</label>
                            <input
                                type="password"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm
                                       transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-transparent"
                            >
                        </div>
                    </div>
                </div>

                {{-- Button --}}
                <div class="pt-2 flex items-center justify-end">
                    <button
                        type="submit"
                        class="group inline-flex items-center gap-2 bg-gradient-to-br from-[#1a3266] to-[#315da8]
                               text-white text-sm font-semibold px-6 py-3 rounded-xl
                               shadow-lg shadow-blue-900/20 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-900/25
                               transition-all duration-200"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

        {{-- ================= SIDEBAR ================= --}}
        <div class="space-y-6">

            {{-- NOTIFIKASI --}}
            <div class="bg-white rounded-[22px] border border-slate-100 shadow-sm overflow-hidden animate-fade-up stagger-1">

                <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Notifikasi</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Atur pemberitahuan kamu.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.notifikasi.update') }}" class="p-3">
                    @csrf
                    @method('PUT')

                    @if ($user->isSiswa())

                        {{-- Tugas --}}
                        <label class="flex items-start gap-4 p-3.5 rounded-2xl hover:bg-slate-50 cursor-pointer transition">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-slate-700">Tugas Baru</p>
                                <p class="text-xs text-slate-400 mt-1 leading-relaxed">Notifikasi saat guru memberikan tugas baru.</p>
                            </div>
                            <input type="hidden" name="notif_tugas_baru" value="0">
                            <input
                                type="checkbox"
                                name="notif_tugas_baru"
                                value="1"
                                {{ $user->notif_tugas_baru ? 'checked' : '' }}
                                onchange="this.form.submit()"
                                class="mt-1 w-5 h-5 rounded border-slate-300 text-[#1a3266] focus:ring-[#315da8]"
                            >
                        </label>

                        {{-- Materi --}}
                        <label class="flex items-start gap-4 p-3.5 rounded-2xl hover:bg-slate-50 cursor-pointer transition">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-slate-700">Materi Baru</p>
                                <p class="text-xs text-slate-400 mt-1 leading-relaxed">Notifikasi saat guru menambahkan materi.</p>
                            </div>
                            <input type="hidden" name="notif_materi_baru" value="0">
                            <input
                                type="checkbox"
                                name="notif_materi_baru"
                                value="1"
                                {{ $user->notif_materi_baru ? 'checked' : '' }}
                                onchange="this.form.submit()"
                                class="mt-1 w-5 h-5 rounded border-slate-300 text-[#1a3266] focus:ring-[#315da8]"
                            >
                        </label>

                    @else

                        {{-- Guru --}}
                        <label class="flex items-start gap-4 p-3.5 rounded-2xl hover:bg-slate-50 cursor-pointer transition">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-slate-700">Tugas Dikumpulkan</p>
                                <p class="text-xs text-slate-400 mt-1 leading-relaxed">Notifikasi setiap siswa mengumpulkan tugas.</p>
                            </div>
                            <input type="hidden" name="notif_tugas_dikumpulkan" value="0">
                            <input
                                type="checkbox"
                                name="notif_tugas_dikumpulkan"
                                value="1"
                                {{ $user->notif_tugas_dikumpulkan ? 'checked' : '' }}
                                onchange="this.form.submit()"
                                class="mt-1 w-5 h-5 rounded border-slate-300 text-[#1a3266] focus:ring-[#315da8]"
                            >
                        </label>

                    @endif

                </form>

            </div>

            {{-- ================= DANGER ZONE ================= --}}
            <div class="bg-white rounded-[22px] border border-red-100 shadow-sm overflow-hidden animate-fade-up stagger-2">

                <div class="p-6">

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 shrink-0 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-red-600">Zona Berbahaya</h2>
                            <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                                Menghapus akun akan menghapus akses dan data terkait secara permanen.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onclick="bukaModalHapusAkun()"
                        class="mt-5 w-full py-3 rounded-xl bg-red-50 border border-red-100 text-red-600 font-semibold text-sm hover:bg-red-100 transition"
                    >
                        Hapus Akun Saya
                    </button>

                </div>

            </div>

        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- MODAL HAPUS AKUN --}}
    {{-- ========================================================= --}}
    <div id="modal-hapus-akun" class="hidden fixed inset-0 z-50 items-center justify-center p-4">

        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="tutupModalHapusAkun()"></div>

        <div class="relative w-full max-w-md bg-white rounded-[26px] shadow-2xl overflow-hidden">

            <div class="p-7">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-slate-800 text-center">Hapus Akun?</h3>

                <p class="text-sm text-slate-500 text-center mt-3 mb-6 leading-relaxed">
                    Masukkan password kamu untuk mengonfirmasi penghapusan akun.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')

                    <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-3 text-sm
                               focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-transparent"
                    >

                    <div class="grid grid-cols-2 gap-3 mt-6">
                        <button
                            type="button"
                            onclick="tutupModalHapusAkun()"
                            class="py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50 transition"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="py-3 rounded-xl bg-red-500 text-white font-semibold text-sm hover:bg-red-600 transition shadow-sm"
                        >
                            Hapus Akun
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <script>
        function bukaModalHapusAkun() {
            const modal = document.getElementById('modal-hapus-akun');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalHapusAkun() {
            const modal = document.getElementById('modal-hapus-akun');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

@endsection
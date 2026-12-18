@extends('layouts.app')

@section('page-title', 'Notifikasi')

@section('content')

<div class="max-w-5xl mx-auto">

```
{{-- ================= HEADER ================= --}}
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0f4c81] via-[#1769aa] to-[#2387c8] p-6 md:p-8 mb-6 shadow-lg shadow-blue-900/10">

    {{-- Dekorasi --}}
    <div class="absolute -top-16 -right-16 w-56 h-56 rounded-full bg-white/5 border border-white/10"></div>
    <div class="absolute -bottom-20 right-24 w-44 h-44 rounded-full bg-white/5 border border-white/10"></div>

    <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-5">

        <div class="flex items-center gap-4">

            {{-- Icon --}}
            <div class="w-14 h-14 rounded-2xl bg-white/15 border border-white/15 backdrop-blur flex items-center justify-center text-white">

                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                    />
                </svg>

            </div>


            <div>

                <h1 class="text-2xl md:text-3xl font-bold text-white">
                    Notifikasi
                </h1>

                <p class="text-blue-100 text-sm md:text-base mt-1">
                    Lihat semua informasi dan aktivitas terbaru kamu.
                </p>

            </div>

        </div>


        {{-- Jumlah Notifikasi Belum Dibaca --}}
        @if ($notifikasi->where('dibaca_at', null)->count() > 0)

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 border border-white/10 text-white text-sm">

                <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse"></span>

                {{ $notifikasi->where('dibaca_at', null)->count() }} Belum Dibaca

            </div>

        @endif

    </div>

</div>



{{-- ================= LIST NOTIFIKASI ================= --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">

    {{-- Header List --}}
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">

        <div>

            <h2 class="text-lg font-bold text-slate-800">
                Semua Notifikasi
            </h2>

            <p class="text-sm text-slate-400 mt-1">
                Informasi terbaru dari aktivitas akun kamu.
            </p>

        </div>


        {{-- Tandai Semua --}}
        @if ($notifikasi->where('dibaca_at', null)->count() > 0)

            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">

                @csrf

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-50 text-[#1769aa] text-sm font-semibold hover:bg-blue-100 transition shrink-0"
                >

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>

                    <span class="hidden sm:inline">
                        Tandai sudah dibaca
                    </span>

                    <span class="sm:hidden">
                        Dibaca
                    </span>

                </button>

            </form>

        @endif

    </div>



    {{-- ================= ITEM NOTIFIKASI ================= --}}
    <div>

        @forelse ($notifikasi as $item)

            <form
                method="POST"
                action="{{ route('notifikasi.baca', $item) }}"
                class="block border-b border-slate-100 last:border-0"
            >

                @csrf


                <button
                    type="submit"
                    class="group w-full text-left px-6 py-5 flex items-start gap-4 hover:bg-slate-50 transition {{ $item->dibaca_at ? 'opacity-60' : '' }}"
                >

                    {{-- Icon Status --}}
                    <div
                        class="w-11 h-11 shrink-0 rounded-2xl flex items-center justify-center
                        {{ $item->dibaca_at ? 'bg-slate-100 text-slate-400' : 'bg-blue-50 text-[#1769aa]' }}"
                    >

                        @if ($item->dibaca_at)

                            {{-- Dibaca --}}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>

                        @else

                            {{-- Notifikasi Baru --}}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                                />
                            </svg>

                        @endif

                    </div>


                    {{-- Isi --}}
                    <div class="flex-1 min-w-0">

                        <div class="flex items-start justify-between gap-4">

                            <h3 class="text-base font-semibold text-slate-800 group-hover:text-[#1769aa] transition">
                                {{ $item->judul }}
                            </h3>


                            @if (!$item->dibaca_at)

                                <span class="w-2.5 h-2.5 mt-1.5 rounded-full bg-[#2387c8] shrink-0"></span>

                            @endif

                        </div>


                        @if ($item->pesan)

                            <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
                                {{ $item->pesan }}
                            </p>

                        @endif


                        <div class="flex items-center gap-2 mt-3 text-xs text-slate-400">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>

                            {{ $item->created_at->diffForHumans() }}

                        </div>

                    </div>


                    {{-- Arrow --}}
                    <div class="text-slate-300 group-hover:text-[#2387c8] group-hover:translate-x-1 transition">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5l7 7-7 7"
                            />
                        </svg>

                    </div>

                </button>

            </form>

        @empty


            {{-- EMPTY STATE --}}
            <div class="py-20 px-6 text-center">

                <div class="w-20 h-20 mx-auto rounded-3xl bg-blue-50 text-[#2387c8] flex items-center justify-center mb-5">

                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                        />
                    </svg>

                </div>


                <h3 class="text-lg font-bold text-slate-700">
                    Belum ada notifikasi
                </h3>

                <p class="text-sm text-slate-400 mt-2">
                    Semua informasi terbaru akan muncul di sini.
                </p>

            </div>

        @endforelse

    </div>

</div>



{{-- ================= PAGINATION ================= --}}
<div class="mt-6">

    {{ $notifikasi->links() }}

</div>
```

</div>

@endsection

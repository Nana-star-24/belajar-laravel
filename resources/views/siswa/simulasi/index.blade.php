@extends('layouts.app')
@section('title', 'Simulasi Topologi - Konekta')
@section('page-title', 'Simulasi Topologi')

@section('content')
@include('siswa.simulasi._tab')

{{-- ================= CONTENT ================= --}}
<div class="max-w-7xl mx-auto">


    <style>
        #kanvas.kompak .node-ikon { font-size: 24px; }
        #kanvas.kompak .node-nama { font-size: 11px; margin-top: 4px; }
        #kanvas.kompak .node-ip   { font-size: 9px; max-width: 62px; margin-top: 4px; }
    </style>

    {{-- ================= STUDIO ================= --}}
    <div id="studio" class="flex flex-col rounded-3xl overflow-hidden border border-indigo-400/20 bg-gradient-to-br from-[#1f1c78] via-[#14287f] to-[#2e1573] shadow-2xl shadow-indigo-900/30" style="height: calc(100dvh - 240px); min-height: 360px;">


        {{-- Toolbar --}}
        <div class="shrink-0 flex flex-wrap items-center gap-2 sm:gap-2.5 px-3 sm:px-5 py-2.5 sm:py-3.5 border-b border-white/15 bg-white/[0.07] backdrop-blur-md">

            <div class="hidden sm:flex items-center gap-3 mr-auto">

                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-lg">
                    🌐
                </div>

                <div class="leading-tight">
                    <p class="font-bold text-white text-base">Simulasi Topologi</p>
                    <p class="hidden sm:block text-xs text-indigo-100">Drag perangkat untuk mengatur posisi</p>
                </div>

            </div>


            <button type="button" onclick="bukaPetunjuk()"
                class="flex items-center gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-amber-300 text-slate-900 text-sm font-bold hover:bg-amber-200 hover:shadow-lg hover:shadow-amber-300/40 transition">
                <span class="text-base">❓</span> <span>Petunjuk</span>
            </button>

            <span class="hidden sm:block w-px h-8 bg-white/20 mx-1"></span>

            <button type="button" onclick="tambahNode('pc')"
                class="flex items-center gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-sky-400/20 border border-sky-300/40 text-sky-50 text-sm font-bold hover:bg-sky-300 hover:text-slate-900 hover:shadow-lg hover:shadow-sky-400/30 transition">
                <span class="text-base">🖥️</span> <span>PC</span>
            </button>

            <button type="button" onclick="tambahNode('switch')"
                class="flex items-center gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-violet-400/25 border border-violet-300/40 text-violet-50 text-sm font-bold hover:bg-violet-300 hover:text-slate-900 hover:shadow-lg hover:shadow-violet-400/30 transition">
                <span class="text-base">🔀</span> <span>Switch</span>
            </button>

            <button type="button" onclick="tambahNode('router')"
                class="flex items-center gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-emerald-400/20 border border-emerald-300/40 text-emerald-50 text-sm font-bold hover:bg-emerald-300 hover:text-slate-900 hover:shadow-lg hover:shadow-emerald-400/30 transition">
                <span class="text-base">📡</span> <span>Router</span>
            </button>

            <span class="hidden sm:block w-px h-8 bg-white/20 mx-1"></span>

            <button type="button" id="btn-mode-hubung" onclick="toggleModeHubung()"
                class="flex items-center gap-2 text-sm font-bold px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl transition bg-white text-indigo-700 hover:bg-indigo-50 shadow-md">
                <span>🔌</span><span>Hubungkan</span>
            </button>

            <button type="button" onclick="resetKanvas()"
                class="flex items-center gap-2 text-sm font-bold px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl text-white bg-white/10 border border-white/25 hover:bg-red-500 hover:border-red-400 transition">
                <span>↻</span><span class="hidden sm:inline">Reset</span>
            </button>

        </div>


        <div class="flex flex-col xl:flex-row flex-1 min-h-0">


            {{-- KANVAS --}}
            <div class="relative flex-1 min-w-0 min-h-0 p-2.5 sm:p-4">

                <div
                    id="kanvas"
                    class="relative h-full w-full overflow-hidden select-none rounded-2xl border border-white/20 shadow-inner"
                    style="background:
                        radial-gradient(circle at 12% 8%, rgba(99,102,241,.45), transparent 42%),
                        radial-gradient(circle at 70% 45%, rgba(37,99,235,.30), transparent 45%),
                        radial-gradient(circle at 95% 98%, rgba(139,92,246,.42), transparent 42%),
                        #0b1245;"
                >

                    {{-- Grid titik (seperti header) --}}
                    <div class="absolute inset-0 pointer-events-none"
                        style="background-image: radial-gradient(circle, rgba(255,255,255,.22) 1px, transparent 1px); background-size: 24px 24px;"></div>

                    {{-- Status mode --}}
                    <div id="status-mode"
                        class="absolute top-3 left-3 z-20 pointer-events-none flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/10 border border-white/25 backdrop-blur-md text-xs font-bold text-white">
                        <span class="w-2 h-2 rounded-full bg-indigo-200"></span>
                        <span id="status-mode-teks">Mode geser</span>
                    </div>

                    {{-- Legenda --}}
                    <div class="absolute bottom-3 left-3 z-20 pointer-events-none hidden sm:flex items-center gap-3.5 px-3.5 py-2 rounded-full bg-white/10 border border-white/25 backdrop-blur-md text-xs font-semibold text-white">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-300"></span>PC</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-violet-300"></span>Switch</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-300"></span>Router</span>
                    </div>

                    {{-- Tombol panel (HP) --}}
                    <div class="xl:hidden absolute bottom-3 right-3 z-20 flex gap-2">
                        <button type="button" onclick="bukaDrawer('perangkat')"
                            class="px-4 py-2.5 rounded-full bg-white text-indigo-700 text-sm font-bold shadow-lg">
                            ⚙️ Perangkat
                        </button>
                        <button type="button" onclick="bukaDrawer('ping')"
                            class="px-4 py-2.5 rounded-full bg-emerald-400 text-slate-900 text-sm font-bold shadow-lg shadow-emerald-500/40">
                            📶 Ping
                        </button>
                    </div>

                    {{-- Empty state --}}
                    <div id="empty-state" class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none px-6">

                        <div class="w-24 h-24 rounded-3xl bg-white/10 border border-white/25 backdrop-blur-md flex items-center justify-center text-5xl mb-5 shadow-xl">
                            🌐
                        </div>

                        <p class="font-bold text-white text-xl">Mulai membuat topologi</p>

                        <p class="text-sm text-indigo-100 mt-1.5 text-center max-w-xs leading-relaxed">
                            Tambahkan PC, Switch, atau Router dari toolbar. Bingung? Klik tombol <b class="text-amber-200">Petunjuk</b>.
                        </p>

                    </div>

                    <svg id="svg-garis" class="absolute inset-0 w-full h-full pointer-events-none"
                        style="filter: drop-shadow(0 0 6px rgba(165,180,252,.7));"></svg>

                </div>

            </div>


            {{-- Backdrop laci (HP) --}}
            <div id="panel-backdrop" onclick="tutupDrawer()" class="hidden fixed inset-0 z-40 bg-indigo-950/70 backdrop-blur-sm xl:hidden"></div>


            {{-- SIDEBAR --}}
            <aside
                id="panel-samping"
                class="fixed inset-x-0 bottom-0 z-50 max-h-[85dvh] translate-y-full transition-transform duration-300 flex flex-col rounded-t-3xl border-t border-white/20 bg-[#1a1d70] shadow-2xl
                       xl:static xl:z-auto xl:max-h-none xl:min-h-0 xl:w-[380px] xl:shrink-0 xl:translate-y-0 xl:rounded-none xl:border-t-0 xl:border-l xl:border-white/15 xl:bg-white/[0.06] xl:shadow-none"
            >

                <div class="xl:hidden flex justify-center pt-2.5">
                    <span class="h-1.5 w-12 rounded-full bg-white/30"></span>
                </div>

                {{-- Tab --}}
                <div class="flex items-center gap-2 p-3 sm:p-4 border-b border-white/15">

                    <div class="flex flex-1 rounded-2xl bg-black/20 p-1 gap-1">

                        <button type="button" id="tab-perangkat" onclick="bukaTab('perangkat')"
                            class="flex-1 px-3 py-2.5 rounded-xl text-sm font-bold transition">
                            ⚙️ Perangkat
                        </button>

                        <button type="button" id="tab-ping" onclick="bukaTab('ping')"
                            class="flex-1 px-3 py-2.5 rounded-xl text-sm font-bold transition">
                            📶 Ping
                        </button>

                    </div>

                    <button type="button" onclick="tutupDrawer()"
                        class="xl:hidden w-10 h-10 rounded-xl bg-white/10 text-white hover:bg-white/20 font-bold">
                        ✕
                    </button>

                </div>


                <div class="flex-1 min-h-0 overflow-y-auto p-4 sm:p-5">


                    {{-- TAB PERANGKAT --}}
                    <div id="pane-perangkat">

                        <div id="panel-kosong" class="rounded-2xl border border-dashed border-white/25 bg-white/[0.06] p-6 text-center">

                            <div class="text-4xl mb-3">👆</div>

                            <p class="text-base font-bold text-white">Belum ada perangkat dipilih</p>

                            <p class="text-sm text-indigo-100 mt-1.5 leading-relaxed">
                                Klik perangkat di kanvas (saat Mode Hubungkan nonaktif) untuk mengisi nama dan alamat IP-nya.
                            </p>

                        </div>

                        <div id="panel-isi" class="hidden">

                            <div class="flex items-center justify-between gap-3 mb-5">

                                <p id="panel-judul" class="font-bold text-white text-lg"></p>

                                <button type="button" onclick="hapusPerangkatTerpilih()"
                                    class="shrink-0 text-sm font-bold text-red-100 bg-red-500/25 border border-red-300/40 px-3.5 py-2 rounded-xl hover:bg-red-500 hover:text-white transition">
                                    Hapus
                                </button>

                            </div>

                            <div id="panel-field" class="space-y-4"></div>

                            <p id="panel-catatan" class="mt-5 rounded-xl bg-white/10 border border-white/15 p-3.5 text-[13px] text-indigo-50 leading-relaxed"></p>

                        </div>

                    </div>


                    {{-- TAB PING --}}
                    <div id="pane-ping" class="hidden">

                        <div class="space-y-4">

                            <label class="block">
                                <span class="text-[13px] font-bold text-indigo-100">Dari PC</span>
                                <select id="ping-sumber"
                                    class="mt-1.5 w-full rounded-xl border border-white/25 bg-[#0e1550] px-3.5 py-3 text-[15px] text-white focus:border-sky-300 focus:ring-sky-300 [&>option]:bg-white [&>option]:text-slate-900"></select>
                            </label>

                            <label class="block">
                                <span class="text-[13px] font-bold text-indigo-100">Ke alamat IP</span>
                                <input id="ping-tujuan" type="text" inputmode="decimal" placeholder="contoh: 192.168.1.2"
                                    class="mt-1.5 w-full rounded-xl border border-white/25 bg-[#0e1550] px-3.5 py-3 text-[15px] text-white placeholder-indigo-300/70 focus:border-sky-300 focus:ring-sky-300">
                            </label>

                            <button type="button" id="btn-ping" onclick="jalankanPing()"
                                class="w-full flex items-center justify-center gap-2 text-base font-bold bg-gradient-to-r from-emerald-400 to-teal-400 text-slate-900 px-4 py-3.5 rounded-xl hover:shadow-lg hover:shadow-emerald-400/40 hover:-translate-y-0.5 transition disabled:opacity-60 disabled:hover:translate-y-0">
                                📶 Kirim Ping
                            </button>

                        </div>

                        <div class="mt-5 rounded-xl border border-white/20 bg-[#070b33]/80 overflow-hidden">

                            <div class="flex items-center gap-1.5 px-3.5 py-2.5 border-b border-white/15 bg-white/10">
                                <span class="w-3 h-3 rounded-full bg-red-400"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-300"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                                <span class="ml-2 text-xs font-mono text-indigo-200">terminal</span>
                            </div>

                            <div id="ping-log" class="min-h-[160px] max-h-60 overflow-auto p-4 font-mono text-[13px] leading-relaxed">
                                <div class="text-indigo-200">Terminal siap. Pilih PC sumber, isi IP tujuan, lalu kirim ping.</div>
                            </div>

                        </div>

                        <div id="ping-petunjuk" class="hidden mt-4 p-4 rounded-xl text-[13px] leading-relaxed border"></div>

                    </div>

                </div>

            </aside>

        </div>

    </div>


    {{-- ================= MODAL PETUNJUK ================= --}}
    <div id="modal-petunjuk" class="hidden fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-6">

        <div onclick="tutupPetunjuk()" class="absolute inset-0 bg-indigo-950/70 backdrop-blur-sm"></div>

        <div class="relative w-full sm:max-w-3xl max-h-[92vh] sm:max-h-[88vh] flex flex-col rounded-t-3xl sm:rounded-3xl bg-white shadow-2xl overflow-hidden">

            {{-- Header --}}
            <div class="relative shrink-0 overflow-hidden bg-gradient-to-br from-indigo-600 via-blue-700 to-violet-800 px-6 py-5 text-white">

                <div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-white/10"></div>

                <div class="relative flex items-center justify-between gap-4">

                    <div class="flex items-center gap-3">

                        <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-xl">
                            📘
                        </div>

                        <div>
                            <p class="font-extrabold text-lg leading-tight">Petunjuk Penggunaan</p>
                            <p class="text-sm text-indigo-100">Cara membuat topologi dan menguji koneksi</p>
                        </div>

                    </div>

                    <button type="button" onclick="tutupPetunjuk()"
                        class="shrink-0 w-10 h-10 rounded-xl bg-white/15 border border-white/25 text-white font-bold hover:bg-white/30 transition">
                        ✕
                    </button>

                </div>

            </div>


            {{-- Isi --}}
            <div class="flex-1 min-h-0 overflow-y-auto px-5 sm:px-7 py-6 space-y-7">


                {{-- Langkah --}}
                <section>

                    <h3 class="text-base font-bold text-slate-800 mb-3">Langkah-langkah</h3>

                    <div class="grid sm:grid-cols-2 gap-3">

                        <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <span class="shrink-0 w-9 h-9 rounded-xl bg-gradient-to-br from-sky-500 to-blue-600 text-white font-bold flex items-center justify-center shadow-md shadow-blue-200">1</span>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Tambah perangkat</p>
                                <p class="text-[13px] text-slate-600 leading-snug mt-0.5">Klik PC, Switch, atau Router di toolbar. Geser perangkat untuk mengatur posisinya.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <span class="shrink-0 w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white font-bold flex items-center justify-center shadow-md shadow-indigo-200">2</span>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Hubungkan kabel</p>
                                <p class="text-[13px] text-slate-600 leading-snug mt-0.5">Aktifkan <b>Hubungkan</b>, lalu klik dua perangkat. Klik dua perangkat yang sudah terhubung untuk mencabut kabelnya.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <span class="shrink-0 w-9 h-9 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 text-white font-bold flex items-center justify-center shadow-md shadow-violet-200">3</span>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Isi alamat IP</p>
                                <p class="text-[13px] text-slate-600 leading-snug mt-0.5">Matikan Hubungkan, klik perangkat, lalu isi IP, subnet mask, dan gateway di tab <b>Perangkat</b>.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <span class="shrink-0 w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-bold flex items-center justify-center shadow-md shadow-emerald-200">4</span>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Uji dengan Ping</p>
                                <p class="text-[13px] text-slate-600 leading-snug mt-0.5">Buka tab <b>Ping</b>, pilih PC sumber, isi IP tujuan, lalu kirim. Kalau gagal, baca petunjuk di bawah terminal.</p>
                            </div>
                        </div>

                    </div>

                </section>


                {{-- Contoh 1 --}}
                <section>

                    <h3 class="text-base font-bold text-slate-800">Contoh 1: Satu jaringan (topologi star)</h3>
                    <p class="text-[13px] text-slate-600 mt-1 mb-3">Pasang 1 Switch dan 3 PC, hubungkan setiap PC ke Switch. Gateway boleh kosong.</p>

                    <div class="overflow-x-auto rounded-2xl border border-slate-200">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-2.5 font-bold">Perangkat</th>
                                    <th class="px-4 py-2.5 font-bold">IP Address</th>
                                    <th class="px-4 py-2.5 font-bold">Subnet Mask</th>
                                    <th class="px-4 py-2.5 font-bold">Gateway</th>
                                </tr>
                            </thead>
                            <tbody class="text-slate-700 divide-y divide-slate-100 font-mono text-[13px]">
                                <tr><td class="px-4 py-2.5 font-sans font-semibold">PC1</td><td class="px-4 py-2.5">192.168.1.10</td><td class="px-4 py-2.5">255.255.255.0</td><td class="px-4 py-2.5 text-slate-400">kosong</td></tr>
                                <tr><td class="px-4 py-2.5 font-sans font-semibold">PC2</td><td class="px-4 py-2.5">192.168.1.11</td><td class="px-4 py-2.5">255.255.255.0</td><td class="px-4 py-2.5 text-slate-400">kosong</td></tr>
                                <tr><td class="px-4 py-2.5 font-sans font-semibold">PC3</td><td class="px-4 py-2.5">192.168.1.12</td><td class="px-4 py-2.5">255.255.255.0</td><td class="px-4 py-2.5 text-slate-400">kosong</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="text-[13px] text-slate-600 mt-2.5">
                        ✅ Ping dari PC1 ke <span class="font-mono font-semibold">192.168.1.11</span> akan berhasil.
                    </p>

                </section>


                {{-- Contoh 2 --}}
                <section>

                    <h3 class="text-base font-bold text-slate-800">Contoh 2: Dua jaringan lewat router</h3>
                    <p class="text-[13px] text-slate-600 mt-1 mb-3">
                        Susun: PC1 – Switch1 – Router – Switch2 – PC2. Kabel pertama ke router memakai Gi0/0, kabel kedua memakai Gi0/1.
                    </p>

                    <div class="overflow-x-auto rounded-2xl border border-slate-200">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-2.5 font-bold">Perangkat</th>
                                    <th class="px-4 py-2.5 font-bold">IP Address</th>
                                    <th class="px-4 py-2.5 font-bold">Subnet Mask</th>
                                    <th class="px-4 py-2.5 font-bold">Gateway</th>
                                </tr>
                            </thead>
                            <tbody class="text-slate-700 divide-y divide-slate-100 font-mono text-[13px]">
                                <tr><td class="px-4 py-2.5 font-sans font-semibold">PC1</td><td class="px-4 py-2.5">192.168.1.2</td><td class="px-4 py-2.5">255.255.255.0</td><td class="px-4 py-2.5">192.168.1.1</td></tr>
                                <tr><td class="px-4 py-2.5 font-sans font-semibold">PC2</td><td class="px-4 py-2.5">192.168.2.2</td><td class="px-4 py-2.5">255.255.255.0</td><td class="px-4 py-2.5">192.168.2.1</td></tr>
                                <tr><td class="px-4 py-2.5 font-sans font-semibold">Router Gi0/0</td><td class="px-4 py-2.5">192.168.1.1</td><td class="px-4 py-2.5">255.255.255.0</td><td class="px-4 py-2.5 text-slate-400">-</td></tr>
                                <tr><td class="px-4 py-2.5 font-sans font-semibold">Router Gi0/1</td><td class="px-4 py-2.5">192.168.2.1</td><td class="px-4 py-2.5">255.255.255.0</td><td class="px-4 py-2.5 text-slate-400">-</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="text-[13px] text-slate-600 mt-2.5">
                        ✅ Ping dari PC1 ke <span class="font-mono font-semibold">192.168.2.2</span> berhasil dengan TTL 127.
                        Aturannya: <b>gateway PC = IP port router yang menghadap ke PC itu.</b>
                    </p>

                </section>


                {{-- Tips --}}
                <section class="rounded-2xl bg-amber-50 border border-amber-200 p-4">

                    <h3 class="text-sm font-bold text-amber-900 mb-2">💡 Tips</h3>

                    <ul class="text-[13px] text-amber-900/90 leading-relaxed space-y-1.5 list-disc pl-5">
                        <li>Subnet mask boleh ditulis <span class="font-mono">255.255.255.0</span> atau <span class="font-mono">/24</span>.</li>
                        <li>Kotak input berwarna merah berarti formatnya salah, misalnya IP <span class="font-mono">192.168.1.300</span>.</li>
                        <li>Dua perangkat satu jaringan harus punya tiga angka depan sama (pada mask /24) dan angka terakhir berbeda.</li>
                        <li>Coba kosongkan gateway lalu ping lagi untuk melihat penyebab kegagalannya.</li>
                    </ul>

                </section>

            </div>


            {{-- Footer --}}
            <div class="shrink-0 px-5 sm:px-7 py-4 border-t border-slate-100 bg-slate-50 flex justify-end">

                <button type="button" onclick="tutupPetunjuk()"
                    class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white text-sm font-bold hover:shadow-lg hover:shadow-indigo-200 transition">
                    Mengerti
                </button>

            </div>

        </div>

    </div>


</div>


<script>

    const TIPE = {
        pc:     { ikon: '🖥️', nama: 'PC',     warna: '#7dd3fc', glow: 'rgba(56,189,248,.55)',  kelas: 'bg-sky-400/25 border-sky-300/80 text-sky-50' },
        switch: { ikon: '🔀', nama: 'Switch', warna: '#c4b5fd', glow: 'rgba(167,139,250,.55)', kelas: 'bg-violet-400/25 border-violet-300/80 text-violet-50' },
        router: { ikon: '📡', nama: 'Router', warna: '#6ee7b7', glow: 'rgba(52,211,153,.55)',  kelas: 'bg-emerald-400/25 border-emerald-300/80 text-emerald-50' },
    };

    const MAKS_PORT_ROUTER = 2;

    // Ukuran perangkat di kanvas (mengecil di layar kecil)
    let UK = 96;

    let nodes = [];
    let edges = [];
    let nodeCounter = 0;
    let cacah = { pc: 0, switch: 0, router: 0 };
    let modeHubung = false;
    let nodePertamaDipilih = null;
    let nodeTerpilih = null;
    let sedangPing = false;
    let pingBerhasil = 0;

    const kanvas = document.getElementById('kanvas');
    const svg = document.getElementById('svg-garis');


    /* ============================================================
       CATATAN PROGRES (otomatis, tanpa tombol)
       ============================================================ */

    const URL_CATAT = "{{ route('siswa.simulasi.catat') }}";
    const CSRF = '{{ csrf_token() }}';

    let maksTerlapor = { pc: 0, switch: 0, router: 0, koneksi: 0 };
    let timerBangun = null;

    function hitungPerangkat() {
        return {
            pc: nodes.filter(n => n.type === 'pc').length,
            switch: nodes.filter(n => n.type === 'switch').length,
            router: nodes.filter(n => n.type === 'router').length,
            koneksi: edges.length,
        };
    }

    // Gagal mengirim tidak boleh mengganggu siswa
    function lapor(data) {

        try {
            fetch(URL_CATAT, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data),
                keepalive: true,
            }).catch(() => {});
        } catch (e) { /* abaikan */ }
    }

    // Kirim jumlah perangkat terbaru, hanya kalau ada rekor baru
    function laporBangun() {

        clearTimeout(timerBangun);

        timerBangun = setTimeout(() => {

            const h = hitungPerangkat();

            const rekor = Object.keys(h).some(k => h[k] > maksTerlapor[k]);

            if (!rekor) return;

            Object.keys(h).forEach(k => { maksTerlapor[k] = Math.max(maksTerlapor[k], h[k]); });

            lapor(Object.assign({ aksi: 'bangun' }, h));

        }, 4000);
    }


    /* ============================================================
       UKURAN LAYAR (muat satu layar tanpa scroll)
       ============================================================ */

    function hitungUkuran() {

        const w = kanvas.clientWidth;
        const h = kanvas.clientHeight;

        const kecil = w > 0 && (w < 480 || h < 420);

        UK = kecil ? 76 : 96;

        kanvas.classList.toggle('kompak', kecil);
    }

    function sesuaikanKanvas() {

        hitungUkuran();

        const w = kanvas.clientWidth;
        const h = kanvas.clientHeight;

        if (w > 0 && h > 0) {

            nodes.forEach(n => {

                n.x = Math.max(0, Math.min(n.x, w - UK));
                n.y = Math.max(0, Math.min(n.y, h - UK));

                const el = document.getElementById(n.id);

                if (!el) return;

                el.style.width = UK + 'px';
                el.style.height = UK + 'px';
                el.style.left = n.x + 'px';
                el.style.top = n.y + 'px';
            });
        }

        gambarUlangGaris();
    }

    // Tinggi studio = sisa layar setelah header, padding, dan footer layout
    function fitStudio() {

        const studio = document.getElementById('studio');

        if (!studio) return;

        const footer = document.querySelector('footer');
        const main = studio.closest('main');

        const atas = studio.getBoundingClientRect().top + window.scrollY;
        const padBawah = main ? (parseFloat(getComputedStyle(main).paddingBottom) || 0) : 0;
        const tinggiFooter = footer ? footer.offsetHeight : 0;

        const tinggi = Math.max(360, Math.floor(window.innerHeight - atas - padBawah - tinggiFooter - 2));

        studio.style.height = tinggi + 'px';

        sesuaikanKanvas();
    }


    /* ============================================================
       UTILITAS
       ============================================================ */

    function nodeById(id) {
        return nodes.find(n => n.id === id);
    }

    function tunggu(ms) {
        return new Promise(r => setTimeout(r, ms));
    }

    // "192.168.1.10" -> angka 32 bit, atau null kalau tidak valid
    function ipKeInt(s) {

        const p = String(s || '').trim().split('.');

        if (p.length !== 4) return null;

        let n = 0;

        for (const x of p) {
            if (!/^\d{1,3}$/.test(x)) return null;
            const v = parseInt(x, 10);
            if (v > 255) return null;
            n = n * 256 + v;
        }

        return n;
    }

    // Menerima "255.255.255.0" atau "/24"
    function maskKeInt(s) {

        s = String(s || '').trim();

        if (/^\/\d{1,2}$/.test(s)) {
            const b = parseInt(s.slice(1), 10);
            if (b > 32) return null;
            return b === 0 ? 0 : (0xFFFFFFFF << (32 - b)) >>> 0;
        }

        const n = ipKeInt(s);

        if (n === null) return null;

        // subnet mask harus berupa deretan 1 lalu 0
        const inv = (~n) >>> 0;
        if (((inv + 1) & inv) !== 0) return null;

        return n;
    }

    function samaJaringan(ipA, ipB, mask) {
        return ((ipA & mask) >>> 0) === ((ipB & mask) >>> 0);
    }


    /* ============================================================
       STATISTIK & NODE
       ============================================================ */

    function updateStatistik() {

        const perangkat = document.getElementById('jumlah-perangkat');
        const koneksi = document.getElementById('jumlah-koneksi');
        const emptyState = document.getElementById('empty-state');

        if (perangkat) perangkat.textContent = nodes.length;
        if (koneksi) koneksi.textContent = edges.length;

        if (emptyState) {
            emptyState.classList.toggle('hidden', nodes.length > 0);
        }

        isiPilihanPing();

        if (nodes.length > 0) laporBangun();
    }


    function tambahNode(type) {

        const id = 'n' + (nodeCounter++);

        const x = 20 + Math.random() * Math.max(10, kanvas.clientWidth - UK - 40);
        const y = 20 + Math.random() * Math.max(10, kanvas.clientHeight - UK - 40);

        cacah[type]++;

        const node = {
            id, type, x, y,
            nama: TIPE[type].nama + cacah[type],
            ip: '', mask: '', gw: '',
            ip2: '', mask2: '',
        };

        nodes.push(node);

        renderNode(node);

        updateStatistik();

        pilihNode(id, false);
    }


    function renderNode(node) {

        const el = document.createElement('div');

        el.id = node.id;
        el.dataset.type = node.type;

        el.className =
            'absolute z-10 rounded-2xl flex flex-col items-center justify-center text-xs font-bold cursor-move border-2 backdrop-blur-sm transition-transform hover:scale-105 ' +
            TIPE[node.type].kelas;

        el.style.left = node.x + 'px';
        el.style.top = node.y + 'px';
        el.style.width = UK + 'px';
        el.style.height = UK + 'px';
        el.style.touchAction = 'none';
        el.style.boxShadow = '0 0 26px ' + TIPE[node.type].glow + ', inset 0 1px 0 rgba(255,255,255,.12)';

        const ikon = document.createElement('span');
        ikon.className = 'node-ikon text-3xl leading-none';
        ikon.textContent = TIPE[node.type].ikon;

        const nama = document.createElement('span');
        nama.className = 'node-nama mt-1.5 text-[13px] leading-none text-white';

        const ip = document.createElement('span');
        ip.className = 'node-ip mt-1.5 max-w-[86px] truncate px-1.5 py-1 rounded-md bg-black/40 text-[10px] leading-none font-semibold text-white';

        el.append(ikon, nama, ip);

        el.addEventListener('pointerdown', mulaiDrag);
        el.addEventListener('click', (e) => klikNode(e, node.id));

        kanvas.appendChild(el);

        segarkanLabel(node);
    }


    function segarkanLabel(node) {

        const el = document.getElementById(node.id);

        if (!el) return;

        el.querySelector('.node-nama').textContent = node.nama;
        const teksIp = node.type === 'switch' ? '' : (node.ip || '');

        const ipEl = el.querySelector('.node-ip');

        ipEl.textContent = teksIp;
        ipEl.classList.toggle('hidden', teksIp === '');
    }


    /* ============================================================
       DRAG (mouse & sentuh)
       ============================================================ */

    let nodeSedangDigeser = null;

    function mulaiDrag(e) {

        if (modeHubung) return;

        nodeSedangDigeser = e.currentTarget;

        document.addEventListener('pointermove', prosesDrag);
        document.addEventListener('pointerup', selesaiDrag);
    }

    function prosesDrag(e) {

        if (!nodeSedangDigeser) return;

        const rect = kanvas.getBoundingClientRect();

        let x = e.clientX - rect.left - UK / 2;
        let y = e.clientY - rect.top - UK / 2;

        x = Math.max(0, Math.min(x, rect.width - UK));
        y = Math.max(0, Math.min(y, rect.height - UK));

        nodeSedangDigeser.style.left = x + 'px';
        nodeSedangDigeser.style.top = y + 'px';

        const node = nodeById(nodeSedangDigeser.id);

        if (node) {
            node.x = x;
            node.y = y;
        }

        gambarUlangGaris();
    }

    function selesaiDrag() {

        nodeSedangDigeser = null;

        document.removeEventListener('pointermove', prosesDrag);
        document.removeEventListener('pointerup', selesaiDrag);
    }


    /* ============================================================
       KABEL
       ============================================================ */

    function toggleModeHubung() {

        modeHubung = !modeHubung;

        if (nodePertamaDipilih) {
            tandaiHubung(nodePertamaDipilih, false);
        }

        nodePertamaDipilih = null;

        const btn = document.getElementById('btn-mode-hubung');

        btn.innerHTML = modeHubung
            ? '<span>🔌</span><span>Hubungkan aktif</span>'
            : '<span>🔌</span><span>Hubungkan</span>';

        btn.className =
            'flex items-center gap-2 text-sm font-bold px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl transition ' +
            (modeHubung
                ? 'bg-green-400 text-slate-900 shadow-lg shadow-green-400/40'
                : 'bg-white text-indigo-700 hover:bg-indigo-50 shadow-md');

        const status = document.getElementById('status-mode');

        status.className =
            'absolute top-3 left-3 z-20 pointer-events-none flex items-center gap-2 px-3.5 py-2 rounded-full border backdrop-blur-md text-xs font-bold ' +
            (modeHubung
                ? 'bg-green-400/25 border-green-300/60 text-green-50'
                : 'bg-white/10 border-white/25 text-white');

        status.firstElementChild.className =
            'w-2 h-2 rounded-full ' + (modeHubung ? 'bg-green-300 animate-pulse' : 'bg-indigo-200');

        document.getElementById('status-mode-teks').textContent =
            modeHubung ? 'Mode hubungkan: pilih 2 perangkat' : 'Mode geser';
    }

    function tandaiHubung(id, aktif) {

        const el = document.getElementById(id);

        if (!el) return;

        ['ring-4', 'ring-green-400', 'scale-105'].forEach(c => el.classList.toggle(c, aktif));
    }

    function edgeAntara(a, b) {
        return edges.find(e =>
            (e.from === a && e.to === b) || (e.from === b && e.to === a)
        );
    }

    // Port router yang masih kosong (0 = Gi0/0, 1 = Gi0/1), atau -1 kalau penuh
    function portRouterKosong(routerId) {

        for (let p = 0; p < MAKS_PORT_ROUTER; p++) {
            const dipakai = edges.some(e => (e.port || {})[routerId] === p);
            if (!dipakai) return p;
        }

        return -1;
    }

    function klikNode(e, id) {

        if (!modeHubung) {
            pilihNode(id, true);
            return;
        }

        e.stopPropagation();

        if (!nodePertamaDipilih) {
            nodePertamaDipilih = id;
            tandaiHubung(id, true);
            return;
        }

        if (nodePertamaDipilih === id) {
            tandaiHubung(id, false);
            nodePertamaDipilih = null;
            return;
        }

        const awal = nodePertamaDipilih;

        tandaiHubung(awal, false);
        nodePertamaDipilih = null;

        // Klik dua perangkat yang sudah terhubung = cabut kabelnya
        const ada = edgeAntara(awal, id);

        if (ada) {
            edges = edges.filter(x => x !== ada);
            gambarUlangGaris();
            updateStatistik();
            return;
        }

        const edge = { from: awal, to: id, port: {} };

        for (const nid of [awal, id]) {

            if (nodeById(nid).type !== 'router') continue;

            const p = portRouterKosong(nid);

            if (p === -1) {
                alert(nodeById(nid).nama + ' hanya punya ' + MAKS_PORT_ROUTER + ' port (Gi0/0 dan Gi0/1). Cabut salah satu kabelnya dulu.');
                return;
            }

            edge.port[nid] = p;
        }

        edges.push(edge);

        gambarUlangGaris();
        updateStatistik();
    }


    function gambarUlangGaris() {

        svg.innerHTML = '';

        const NS = 'http://www.w3.org/2000/svg';

        edges.forEach(edge => {

            const a = nodeById(edge.from);
            const b = nodeById(edge.to);

            if (!a || !b) return;

            const h = UK / 2;

            const x1 = a.x + h, y1 = a.y + h, x2 = b.x + h, y2 = b.y + h;

            const line = document.createElementNS(NS, 'line');

            line.setAttribute('x1', x1);
            line.setAttribute('y1', y1);
            line.setAttribute('x2', x2);
            line.setAttribute('y2', y2);
            line.setAttribute('stroke', '#a5b4fc');
            line.setAttribute('stroke-width', '3');
            line.setAttribute('stroke-linecap', 'round');

            svg.appendChild(line);

            // label port di sisi router
            [[a, x1, y1, x2, y2], [b, x2, y2, x1, y1]].forEach(([n, sx, sy, tx, ty]) => {

                if (n.type !== 'router') return;

                const port = (edge.port || {})[n.id];

                if (port === undefined) return;

                const dx = tx - sx, dy = ty - sy;
                const len = Math.hypot(dx, dy) || 1;

                const t = document.createElementNS(NS, 'text');

                t.setAttribute('x', sx + dx / len * (UK * 0.73));
                t.setAttribute('y', sy + dy / len * (UK * 0.73) + 3);
                t.setAttribute('text-anchor', 'middle');
                t.setAttribute('font-size', '11');
                t.setAttribute('font-weight', '700');
                t.setAttribute('fill', '#a7f3d0');
                t.setAttribute('paint-order', 'stroke');
                t.setAttribute('stroke', '#0b1245');
                t.setAttribute('stroke-width', '4');
                t.textContent = 'Gi0/' + port;

                svg.appendChild(t);
            });
        });
    }


    /* ============================================================
       PANEL PENGATURAN PERANGKAT
       ============================================================ */

    function bukaTab(nama) {

        const aktif = 'bg-white text-indigo-700 shadow-md';
        const mati = 'text-indigo-100 hover:text-white hover:bg-white/10';

        ['perangkat', 'ping'].forEach(t => {

            document.getElementById('pane-' + t).classList.toggle('hidden', t !== nama);

            document.getElementById('tab-' + t).className =
                'flex-1 px-3 py-2.5 rounded-xl text-sm font-bold transition ' +
                (t === nama ? aktif : mati);
        });
    }

    function bukaDrawer(tab) {

        if (tab) bukaTab(tab);

        document.getElementById('panel-samping').classList.remove('translate-y-full');
        document.getElementById('panel-backdrop').classList.remove('hidden');
    }

    function tutupDrawer() {

        document.getElementById('panel-samping').classList.add('translate-y-full');
        document.getElementById('panel-backdrop').classList.add('hidden');
    }

    function pilihNode(id, buka) {

        if (nodeTerpilih) {
            const lama = document.getElementById(nodeTerpilih);
            if (lama) ['ring-4', 'ring-white/80'].forEach(c => lama.classList.remove(c));
        }

        nodeTerpilih = id;

        const el = document.getElementById(id);
        if (el) ['ring-4', 'ring-white/80'].forEach(c => el.classList.add(c));

        tampilkanPanel();

        if (buka) {
            bukaTab('perangkat');

            if (window.matchMedia('(max-width: 1279px)').matches) {
                bukaDrawer('perangkat');
            }
        }
    }

    function buatField(node, label, kunci, placeholder, cek) {

        const wrap = document.createElement('label');
        wrap.className = 'block';

        const teks = document.createElement('span');
        teks.className = 'text-[13px] font-bold text-indigo-100';
        teks.textContent = label;

        const input = document.createElement('input');
        input.type = 'text';
        input.value = node[kunci] || '';
        input.placeholder = placeholder;
        input.className = 'mt-1.5 w-full rounded-xl border border-white/25 bg-[#0e1550] px-3.5 py-3 text-[15px] text-white placeholder-indigo-300/70 focus:border-sky-300 focus:ring-sky-300';

        const tandai = () => {
            const salah = cek && input.value.trim() !== '' && !cek(input.value);
            input.style.borderColor = salah ? '#f87171' : '';
            input.style.boxShadow = salah ? '0 0 0 3px rgba(248,113,113,.35)' : '';
        };

        input.addEventListener('input', () => {
            node[kunci] = input.value.trim();
            tandai();
            segarkanLabel(node);
            if (kunci === 'nama') updateStatistik();
        });

        tandai();

        wrap.append(teks, input);

        return wrap;
    }

    function tampilkanPanel() {

        const kosong = document.getElementById('panel-kosong');
        const isi = document.getElementById('panel-isi');
        const field = document.getElementById('panel-field');
        const judul = document.getElementById('panel-judul');
        const catatan = document.getElementById('panel-catatan');

        const node = nodeById(nodeTerpilih);

        if (!node) {
            kosong.classList.remove('hidden');
            isi.classList.add('hidden');
            return;
        }

        kosong.classList.add('hidden');
        isi.classList.remove('hidden');

        judul.textContent = TIPE[node.type].ikon + ' ' + node.nama;

        field.innerHTML = '';

        field.appendChild(buatField(node, 'Nama perangkat', 'nama', 'mis. PC1', null));

        const cekIp = v => ipKeInt(v) !== null;
        const cekMask = v => maskKeInt(v) !== null;

        if (node.type === 'pc') {
            field.appendChild(buatField(node, 'IP Address', 'ip', '192.168.1.10', cekIp));
            field.appendChild(buatField(node, 'Subnet Mask', 'mask', '255.255.255.0 atau /24', cekMask));
            field.appendChild(buatField(node, 'Default Gateway', 'gw', '192.168.1.1', cekIp));
            catatan.textContent = 'Default gateway hanya perlu diisi kalau PC ingin menghubungi jaringan lain.';
        }

        if (node.type === 'router') {
            field.appendChild(buatField(node, 'Gi0/0 - IP Address', 'ip', '192.168.1.1', cekIp));
            field.appendChild(buatField(node, 'Gi0/0 - Subnet Mask', 'mask', '255.255.255.0', cekMask));
            field.appendChild(buatField(node, 'Gi0/1 - IP Address', 'ip2', '192.168.2.1', cekIp));
            field.appendChild(buatField(node, 'Gi0/1 - Subnet Mask', 'mask2', '255.255.255.0', cekMask));
            catatan.textContent = 'Kabel pertama yang dipasang ke router memakai Gi0/0, kabel kedua memakai Gi0/1.';
        }

        if (node.type === 'switch') {
            catatan.textContent = 'Switch bekerja di Layer 2 sehingga tidak perlu alamat IP. Fungsinya meneruskan frame antar perangkat yang terhubung.';
        }

    }

    function hapusPerangkatTerpilih() {

        const node = nodeById(nodeTerpilih);

        if (!node) return;

        nodes = nodes.filter(n => n.id !== node.id);
        edges = edges.filter(e => e.from !== node.id && e.to !== node.id);

        const el = document.getElementById(node.id);
        if (el) el.remove();

        nodeTerpilih = null;

        gambarUlangGaris();
        updateStatistik();
        tampilkanPanel();
    }


    /* ============================================================
       MESIN PING
       ============================================================ */

    // Perangkat apa saja yang terjangkau lewat sebuah kabel (menembus switch)
    function jangkau(dariId, edge) {

        const hasil = [];
        const dikunjungi = new Set([dariId]);
        const antrian = [{
            id: edge.from === dariId ? edge.to : edge.from,
            lewat: edge,
        }];

        while (antrian.length) {

            const { id, lewat } = antrian.shift();

            if (dikunjungi.has(id)) continue;

            dikunjungi.add(id);

            const n = nodeById(id);

            if (!n) continue;

            if (n.type === 'switch') {

                edges.forEach(e => {
                    if (e === lewat) return;
                    if (e.from === id || e.to === id) {
                        antrian.push({ id: e.from === id ? e.to : e.from, lewat: e });
                    }
                });

            } else {

                hasil.push({
                    node: n,
                    port: n.type === 'router' ? ((lewat.port || {})[n.id] ?? 0) : 0,
                });
            }
        }

        return hasil;
    }

    function jangkauPc(pc) {
        return edges
            .filter(e => e.from === pc.id || e.to === pc.id)
            .flatMap(e => jangkau(pc.id, e));
    }

    // IP dan mask milik sebuah ujung kabel (PC, atau salah satu port router)
    function antarmuka(ep) {

        const n = ep.node;

        let ip, mask;

        if (n.type === 'router') {
            ip = ep.port === 0 ? n.ip : n.ip2;
            mask = ep.port === 0 ? n.mask : n.mask2;
        } else {
            ip = n.ip;
            mask = n.mask;
        }

        return { ip: ipKeInt(ip), mask: maskKeInt(mask), ipStr: ip };
    }

    function cocokIp(ep, ip) {
        const a = antarmuka(ep);
        return a.ip !== null && a.ip === ip;
    }

    function intKeIp(n) {
        return [n >>> 24, (n >>> 16) & 255, (n >>> 8) & 255, n & 255].join('.');
    }

    // Hasil: { ok, dari, ttl, info } atau { ok:false, jenis, dari, pesan, info }
    function hitungPing(src, tujuanStr) {

        const sIp = ipKeInt(src.ip);
        const sMask = maskKeInt(src.mask);
        const tIp = ipKeInt(tujuanStr);

        if (sIp === null) {
            return { ok: false, jenis: 'Request timed out.', kode: 'ip_kosong', info: 'PC sumber belum punya IP address yang valid. Klik PC itu lalu isi IP-nya.' };
        }

        if (sMask === null) {
            return { ok: false, jenis: 'Request timed out.', kode: 'mask_salah', info: 'Subnet mask PC sumber belum diisi atau formatnya salah.' };
        }

        if (tIp === null) {
            return { ok: false, jenis: 'Ping request could not find host.', kode: 'tujuan_tidak_valid', info: 'Alamat tujuan bukan IP yang valid. Contoh: 192.168.1.2' };
        }

        if (tIp === sIp) {
            return { ok: true, dari: tujuanStr, ttl: 128, diri: true, info: 'Ini alamat PC itu sendiri, jadi paket tidak keluar lewat kabel.' };
        }

        const domain = jangkauPc(src);

        // ---------- satu jaringan ----------
        if (samaJaringan(sIp, tIp, sMask)) {

            if (!edges.some(e => e.from === src.id || e.to === src.id)) {
                return { ok: false, jenis: 'Destination host unreachable.', dari: intKeIp(sIp), kode: 'tidak_ada_kabel', info: 'PC ini belum terhubung ke kabel mana pun.' };
            }

            const dst = domain.find(ep => cocokIp(ep, tIp));

            if (!dst) {
                return {
                    ok: false, jenis: 'Destination host unreachable.', dari: intKeIp(sIp),
                    kode: 'tujuan_tidak_ditemukan', info: 'Tujuan satu subnet, tetapi tidak ada perangkat dengan IP itu yang terhubung lewat kabel dan switch. Periksa kabel atau IP tujuan.',
                };
            }

            const d = antarmuka(dst);

            if (d.mask === null || !samaJaringan(sIp, d.ip, d.mask)) {
                return {
                    ok: false, jenis: 'Request timed out.',
                    kode: 'mask_beda', info: 'Paket sampai, tetapi perangkat tujuan menganggap IP pengirim berada di jaringan lain (subnet mask berbeda), jadi balasan tidak dikirim.',
                };
            }

            return { ok: true, dari: tujuanStr, ttl: 128, info: 'Satu subnet, jadi paket diteruskan switch langsung ke tujuan (Layer 2), tanpa lewat router.' };
        }

        // ---------- beda jaringan: harus lewat gateway ----------
        const gw = ipKeInt(src.gw);

        if (gw === null) {
            return { ok: false, jenis: 'Destination host unreachable.', dari: intKeIp(sIp), kode: 'gateway_kosong', info: 'Tujuan berada di jaringan lain, tetapi default gateway PC belum diisi.' };
        }

        if (!samaJaringan(sIp, gw, sMask)) {
            return { ok: false, jenis: 'Destination host unreachable.', dari: intKeIp(sIp), kode: 'gateway_beda_subnet', info: 'Default gateway harus berada di subnet yang sama dengan PC. Periksa IP gateway atau subnet mask.' };
        }

        const r = domain.find(ep => ep.node.type === 'router' && cocokIp(ep, gw));

        if (!r) {
            return {
                ok: false, jenis: 'Request timed out.',
                kode: 'gateway_tidak_merespons', info: 'Tidak ada router dengan IP gateway itu yang terhubung ke PC ini. Periksa kabel menuju router dan IP port router-nya.',
            };
        }

        const rn = r.node;

        // Router hanya tahu jaringan yang terhubung langsung ke port-nya
        let keluar = null;

        for (let p = 0; p < MAKS_PORT_ROUTER; p++) {

            const a = antarmuka({ node: rn, port: p });

            if (a.ip === null || a.mask === null) continue;

            if (samaJaringan(a.ip, tIp, a.mask)) {
                keluar = { port: p, ip: a.ip };
                break;
            }
        }

        if (!keluar) {
            return {
                ok: false, jenis: 'Destination host unreachable.', dari: intKeIp(gw),
                kode: 'tanpa_rute', info: 'Router menerima paket, tetapi tidak punya rute ke jaringan tujuan. Router hanya mengenal jaringan yang terhubung langsung ke port-nya, jadi atur IP port router untuk jaringan tujuan.',
            };
        }

        if (tIp === keluar.ip) {
            return { ok: true, dari: tujuanStr, ttl: 255, info: 'Ping ke port router di jaringan lain berhasil, paket melewati default gateway.' };
        }

        const kabel = edges.find(e =>
            (e.from === rn.id || e.to === rn.id) && (e.port || {})[rn.id] === keluar.port
        );

        if (!kabel) {
            return {
                ok: false, jenis: 'Destination host unreachable.', dari: intKeIp(gw),
                kode: 'port_belum_dikabel', info: 'Port router ke jaringan tujuan sudah punya IP, tetapi belum dikabel ke switch atau PC.',
            };
        }

        const dst = jangkau(rn.id, kabel).find(ep => cocokIp(ep, tIp));

        if (!dst) {
            return {
                ok: false, jenis: 'Destination host unreachable.', dari: intKeIp(gw),
                kode: 'tujuan_tidak_ditemukan', info: 'Router sudah meneruskan, tetapi tidak ada perangkat dengan IP tujuan di jaringan itu. Periksa kabel atau IP tujuan.',
            };
        }

        // balasan harus bisa kembali lewat router
        if (dst.node.type === 'pc') {

            const dgw = ipKeInt(dst.node.gw);

            if (dgw === null || dgw !== keluar.ip) {
                return {
                    ok: false, jenis: 'Request timed out.',
                    kode: 'balasan_hilang', info: 'Paket sampai ke tujuan, tetapi balasannya hilang: ' + dst.node.nama + ' belum punya default gateway yang benar (harus ' + intKeIp(keluar.ip) + ').',
                };
            }
        }

        return { ok: true, dari: tujuanStr, ttl: 127, info: 'Beda subnet, jadi paket dikirim ke default gateway, lalu router meneruskannya ke jaringan tujuan (Layer 3). TTL turun 1 karena melewati satu router.' };
    }


    // Jalur terpendek (daftar id perangkat) dari a ke b mengikuti kabel
    function cariJalur(aId, bId) {

        const asal = { [aId]: null };
        const antrian = [aId];

        while (antrian.length) {

            const cur = antrian.shift();

            if (cur === bId) break;

            edges.forEach(e => {

                if (e.from !== cur && e.to !== cur) return;

                const lain = e.from === cur ? e.to : e.from;

                if (lain in asal) return;

                asal[lain] = cur;
                antrian.push(lain);
            });
        }

        if (!(bId in asal)) return [];

        const jalur = [];

        for (let x = bId; x !== null; x = asal[x]) jalur.unshift(x);

        return jalur;
    }

    // Perangkat yang punya IP tertentu (PC, atau port router)
    function cariNodeByIp(ip) {

        return nodes.find(n =>
            n.type === 'pc' ? ipKeInt(n.ip) === ip :
            n.type === 'router' ? (ipKeInt(n.ip) === ip || ipKeInt(n.ip2) === ip) :
            false
        );
    }

    function animasiPaket(jalur) {

        return new Promise(resolve => {

            const pts = jalur.map(id => {
                const n = nodeById(id);
                return { x: n.x + UK / 2, y: n.y + UK / 2 };
            });

            const seg = [];
            let total = 0;

            for (let i = 1; i < pts.length; i++) {
                const l = Math.hypot(pts[i].x - pts[i - 1].x, pts[i].y - pts[i - 1].y);
                seg.push(l);
                total += l;
            }

            const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');

            dot.setAttribute('r', '7');
            dot.setAttribute('fill', '#fbbf24');
            dot.setAttribute('stroke', '#fff');
            dot.setAttribute('stroke-width', '2');

            svg.appendChild(dot);

            const durasi = Math.max(450, Math.min(950, total * 2.2));
            const t0 = performance.now();

            function frame(now) {

                const k = Math.min(1, (now - t0) / durasi);

                let d = k * total;
                let i = 0;

                while (i < seg.length - 1 && d > seg[i]) {
                    d -= seg[i];
                    i++;
                }

                const f = seg[i] ? Math.min(1, d / seg[i]) : 1;

                dot.setAttribute('cx', pts[i].x + (pts[i + 1].x - pts[i].x) * f);
                dot.setAttribute('cy', pts[i].y + (pts[i + 1].y - pts[i].y) * f);

                if (k < 1) {
                    requestAnimationFrame(frame);
                } else {
                    dot.remove();
                    resolve();
                }
            }

            requestAnimationFrame(frame);
        });
    }

    function kedipGagal(id) {

        const el = document.getElementById(id);

        if (!el) return;

        el.style.outline = '4px solid #f87171';
        el.style.outlineOffset = '3px';

        setTimeout(() => { el.style.outline = ''; }, 380);
    }


    function isiPilihanPing() {

        const sel = document.getElementById('ping-sumber');

        if (!sel) return;

        const lama = sel.value;

        sel.innerHTML = '';

        const daftarPc = nodes.filter(n => n.type === 'pc');

        if (daftarPc.length === 0) {
            const o = document.createElement('option');
            o.value = '';
            o.textContent = 'Belum ada PC';
            sel.appendChild(o);
            return;
        }

        daftarPc.forEach(n => {
            const o = document.createElement('option');
            o.value = n.id;
            o.textContent = n.nama + (n.ip ? ' (' + n.ip + ')' : '');
            sel.appendChild(o);
        });

        if (daftarPc.some(n => n.id === lama)) sel.value = lama;
    }

    function tulisLog(teks, kelas) {

        const log = document.getElementById('ping-log');

        const baris = document.createElement('div');
        baris.className = kelas || 'text-green-300';
        baris.textContent = teks;

        log.appendChild(baris);
        log.scrollTop = log.scrollHeight;
    }

    async function jalankanPing() {

        if (sedangPing) return;

        const log = document.getElementById('ping-log');
        const petunjuk = document.getElementById('ping-petunjuk');
        const tombol = document.getElementById('btn-ping');

        const src = nodeById(document.getElementById('ping-sumber').value);
        const tujuan = document.getElementById('ping-tujuan').value.trim();

        log.innerHTML = '';
        petunjuk.classList.add('hidden');

        if (!src) {
            tulisLog('Tambahkan minimal satu PC dulu sebagai sumber ping.', 'text-amber-300');
            return;
        }

        if (!tujuan) {
            tulisLog('Isi dulu alamat IP tujuan.', 'text-amber-300');
            return;
        }

        sedangPing = true;
        tombol.disabled = true;

        const hasil = hitungPing(src, tujuan);

        tulisLog(src.nama + '> ping ' + tujuan, 'text-indigo-100');
        tulisLog('', 'h-2');

        let diterima = 0;
        let jalur = [];

        if (hasil.ok) {
            const dstNode = cariNodeByIp(ipKeInt(tujuan));
            if (dstNode && dstNode.id !== src.id) jalur = cariJalur(src.id, dstNode.id);
        }

        for (let i = 0; i < 4; i++) {

            if (hasil.ok && jalur.length > 1) {
                await animasiPaket(jalur);
            } else {
                if (!hasil.ok) kedipGagal(src.id);
                await tunggu(450);
            }

            if (hasil.ok) {

                diterima++;

                const waktu = (hasil.ttl === 127 ? 2 : 1) + Math.floor(Math.random() * 3);

                tulisLog(
                    'Balasan dari ' + hasil.dari + ': bytes=32 waktu=' + waktu + 'ms TTL=' + hasil.ttl,
                    'text-green-300'
                );

            } else {

                tulisLog(
                    (hasil.dari ? 'Balasan dari ' + hasil.dari + ': ' : '') + hasil.jenis,
                    'text-red-300'
                );
            }
        }

        await tunggu(250);

        tulisLog('', 'h-2');
        tulisLog(
            'Dikirim = 4, Diterima = ' + diterima + ', Hilang = ' + (4 - diterima) + ' (' + ((4 - diterima) * 25) + '% loss)',
            'text-indigo-100'
        );

        petunjuk.className =
            'mt-4 p-4 rounded-xl text-[13px] leading-relaxed border ' +
            (hasil.ok
                ? 'bg-emerald-400/15 text-emerald-100 border-emerald-300/40'
                : 'bg-amber-400/15 text-amber-100 border-amber-300/40');

        petunjuk.textContent = (hasil.ok ? '✅ ' : '💡 ') + hasil.info;

        if (hasil.ok) pingBerhasil++;

        if (!hasil.diri) {
            lapor(Object.assign({
                aksi: 'ping',
                ok: hasil.ok,
                kode: hasil.ok ? null : (hasil.kode || null),
                lewat_router: hasil.ok && hasil.ttl !== 128,
            }, hitungPerangkat()));
        }

        sedangPing = false;
        tombol.disabled = false;
    }


    /* ============================================================
       RESET
       ============================================================ */

    function resetKanvas() {

        nodes = [];
        edges = [];
        nodeCounter = 0;
        cacah = { pc: 0, switch: 0, router: 0 };
        nodePertamaDipilih = null;
        nodeTerpilih = null;
        pingBerhasil = 0;

        document
            .querySelectorAll('#kanvas > [data-type]')
            .forEach(el => el.remove());

        svg.innerHTML = '';

        document.getElementById('ping-petunjuk').classList.add('hidden');
        document.getElementById('ping-log').innerHTML =
            '<div class="text-indigo-200">Terminal siap. Pilih PC sumber, isi IP tujuan, lalu kirim ping.</div>';

        updateStatistik();
        tampilkanPanel();
        tutupDrawer();
    }


    /* ============================================================
       PETUNJUK
       ============================================================ */

    function bukaPetunjuk() {
        document.getElementById('modal-petunjuk').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function tutupPetunjuk() {
        document.getElementById('modal-petunjuk').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') tutupPetunjuk();
    });


    updateStatistik();
    bukaTab('perangkat');

    lapor({ aksi: 'buka' });

    fitStudio();

    window.addEventListener('resize', fitStudio);
    window.addEventListener('orientationchange', () => setTimeout(fitStudio, 250));
    window.addEventListener('load', fitStudio);

    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitStudio);

</script>

@endsection
@extends('layouts.app')
@section('title', $kuis->judul . ' - Konekta')
@section('page-title', 'Kerjakan Kuis')

@section('content')

{{-- ================= TIMER MELAYANG ================= --}}
<div id="timer-pill" role="timer" aria-label="Sisa waktu pengerjaan"
     class="fixed top-20 right-3 sm:right-6 z-30 inline-flex items-center gap-2 px-3.5 py-2 rounded-full backdrop-blur border shadow-lg text-sm font-bold tabular-nums transition-colors bg-white/95 text-indigo-700 border-indigo-100">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>
    <span id="timer-teks">--:--</span>
</div>
<p id="timer-live" class="sr-only" aria-live="polite"></p>

<form method="POST" id="form-kumpul" novalidate
      action="{{ route('siswa.kuis.submit', $kuis) }}"
      class="max-w-4xl mx-auto space-y-5"
      onsubmit="return mintaKonfirmasiKumpul(this)">

    @csrf


    {{-- ================= HEADER KUIS ================= --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-blue-700 to-purple-800 p-6 md:p-8 text-white shadow-xl">

        {{-- Dekorasi --}}
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute -left-20 -bottom-24 w-56 h-56 rounded-full bg-purple-300/20"></div>
        <div class="absolute top-12 right-20 w-3 h-3 rounded-full bg-white/50"></div>
        <div class="absolute top-24 right-36 w-2 h-2 rounded-full bg-white/40"></div>

        <div class="relative z-10">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                {{-- Info Kuis --}}
                <div>

                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur border border-white/20 text-xs font-semibold mb-4">
                        📝 Kuis Pembelajaran
                    </div>

                    <h2 class="text-2xl md:text-3xl font-bold leading-tight mb-2">
                        {{ $kuis->judul }}
                    </h2>

                    <p class="text-indigo-100 text-sm">
                        Kerjakan setiap soal dengan teliti sebelum mengumpulkan jawaban.
                    </p>

                </div>


                {{-- Statistik --}}
                <div class="flex gap-3">

                    <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl px-4 py-3 text-center min-w-[100px]">

                        <p class="text-xl font-bold">
                            {{ $soal->count() }}
                        </p>

                        <p class="text-xs text-indigo-100 mt-1">
                            Soal
                        </p>

                    </div>


                    <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl px-4 py-3 text-center min-w-[100px]">

                        <p class="text-xl font-bold tabular-nums" id="timer-hero">
                            --:--
                        </p>

                        <p class="text-xs text-indigo-100 mt-1">
                            Sisa waktu
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= INFO PETUNJUK ================= --}}
    <div class="flex items-start gap-4 bg-indigo-50 border border-indigo-100 rounded-2xl p-4">

        <div class="w-10 h-10 shrink-0 rounded-xl bg-indigo-600 text-white flex items-center justify-center">
            💡
        </div>

        <div>

            <p class="text-sm font-semibold text-indigo-800">
                Petunjuk Pengerjaan
            </p>

            <p class="text-xs md:text-sm text-indigo-600 mt-1 leading-relaxed">
                Pilih satu jawaban yang paling tepat untuk setiap pertanyaan.
                Pastikan semua soal sudah dijawab sebelum mengumpulkan jawaban.
                Waktu pengerjaan {{ $kuis->durasi_menit }} menit dan tidak bisa dijeda. Jawaban dikumpulkan otomatis saat waktu habis.
            </p>

        </div>

    </div>


    {{-- ================= FILE PENDUKUNG (dari guru) ================= --}}
    @if ($kuis->lampiran->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">

            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 shrink-0 rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 text-white flex items-center justify-center text-lg shadow-sm">📎</div>
                <div>
                    <p class="text-sm font-bold text-slate-700">File Pendukung</p>
                    <p class="text-xs text-slate-400 mt-0.5">Dari gurumu. Buka di tab baru supaya jawabanmu tidak hilang.</p>
                </div>
            </div>

            <div class="space-y-2">
                @foreach ($kuis->lampiran as $f)
                    <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-3.5 py-2.5">
                        <span class="text-2xl shrink-0">{{ $f->ikon() }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $f->nama_asli }}</p>
                            <p class="text-xs text-slate-400">{{ strtoupper($f->ekstensi) }} &middot; {{ $f->ukuranFormatted() }}</p>
                        </div>

                        @if ($f->bisaDibuka())
                            <a href="{{ route('siswa.kuis.lampiran.unduh', ['lampiran' => $f, 'lihat' => 1]) }}" target="_blank" rel="noopener"
                               class="text-xs font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition">Buka</a>
                        @endif
                        <a href="{{ route('siswa.kuis.lampiran.unduh', $f) }}"
                           class="text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition">Unduh</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif


    {{-- ================= PROGRESS SOAL ================= --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">

        <div class="flex items-center justify-between mb-3">

            <div>

                <p class="text-sm font-bold text-slate-700">
                    Progress Pengerjaan
                </p>

                <p class="text-xs text-slate-400 mt-1">
                    Jawab semua soal sebelum mengumpulkan kuis.
                </p>

            </div>

            <span class="text-sm font-bold text-indigo-600">
                {{ $soal->count() }} Soal
            </span>

        </div>

        <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">

            <div class="h-full w-0 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full transition-all duration-300"></div>

        </div>

    </div>


    {{-- ================= DAFTAR SOAL ================= --}}
    @foreach ($soal as $i => $s)
        @php
            $tipe = $s->tipe_soal;
            $poin = (float) ($s->pivot->skor ?? 1);
            $poinTeks = rtrim(rtrim(number_format($poin, 2, '.', ''), '0'), '.');
            $labelTipe = match ($tipe) {
                'essay' => 'Essay',
                'benar_salah' => 'Benar / Salah',
                default => 'Pilihan Ganda',
            };
        @endphp

        <div class="group bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md hover:border-indigo-100 transition">

            <div class="p-5 md:p-7">

                <div class="flex items-start gap-4">

                    {{-- Nomor --}}
                    <div class="shrink-0 w-11 h-11 md:w-12 md:h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold border border-indigo-100">
                        {{ $i + 1 }}
                    </div>

                    <div class="flex-1 min-w-0">

                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="text-xs font-semibold text-slate-400">SOAL {{ $i + 1 }}</span>
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">{{ $labelTipe }}</span>
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100">{{ $poinTeks }} poin</span>
                        </div>

                        {{-- Pertanyaan --}}
                        <p class="font-semibold text-slate-700 text-sm md:text-base leading-relaxed whitespace-pre-line">{{ $s->pertanyaan }}</p>

                    </div>

                </div>


                {{-- ===== ESSAY ===== --}}
                @if ($tipe === 'essay')

                    <div class="mt-6">
                        <textarea name="jawaban[{{ $s->id }}]" rows="5" required maxlength="5000"
                            placeholder="Tulis jawabanmu dengan kalimat yang jelas dan lengkap..."
                            class="w-full border border-slate-200 bg-white rounded-2xl px-5 py-4 text-sm md:text-base text-slate-700 placeholder:text-slate-400 resize-y
                                   focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100 transition"></textarea>
                        <p class="text-xs text-slate-400 mt-2">Jawaban essay dinilai otomatis dari kata kunci yang kamu sebutkan, jadi jawab lengkap dan gunakan istilah yang tepat.</p>
                    </div>


                {{-- ===== BENAR / SALAH ===== --}}
                @elseif ($tipe === 'benar_salah')

                    <div class="grid grid-cols-2 gap-3 md:gap-4 mt-6 max-w-xl">
                        @foreach (['Benar', 'Salah'] as $pilihan)
                            <label class="relative cursor-pointer">
                                <input type="radio" name="jawaban[{{ $s->id }}]" value="{{ $pilihan }}" required class="sr-only peer">
                                <span class="flex items-center justify-center gap-2 rounded-2xl border-2 border-slate-200 bg-white py-4 text-base font-bold text-slate-500 transition-all duration-200
                                             hover:border-slate-300
                                             {{ $pilihan === 'Benar'
                                                ? 'peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700'
                                                : 'peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700' }}">
                                    {{ $pilihan }}
                                </span>
                            </label>
                        @endforeach
                    </div>


                {{-- ===== PILIHAN GANDA ===== --}}
                @else

                    <div class="space-y-3 mt-6">

                        @foreach ($s->opsi_jawaban ?? [] as $huruf => $teks)

                            <label class="group/option relative flex items-center gap-4 border border-slate-200 rounded-2xl px-4 md:px-5 py-4 cursor-pointer bg-white hover:border-indigo-300 hover:bg-indigo-50/40 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 has-[:checked]:shadow-sm transition-all duration-200">

                                <input type="radio" name="jawaban[{{ $s->id }}]" value="{{ $huruf }}" required class="sr-only peer">

                                {{-- Huruf --}}
                                <span class="shrink-0 w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center text-sm font-bold transition peer-checked:bg-indigo-600 peer-checked:text-white">
                                    {{ $huruf }}
                                </span>

                                {{-- Jawaban --}}
                                <span class="text-sm text-slate-600 leading-relaxed peer-checked:text-indigo-800 peer-checked:font-medium">
                                    {{ $teks }}
                                </span>

                                {{-- Icon Check --}}
                                <span class="ml-auto shrink-0 w-6 h-6 rounded-full border-2 border-slate-200 flex items-center justify-center text-xs text-white opacity-0 transition peer-checked:opacity-100 peer-checked:bg-indigo-600 peer-checked:border-indigo-600">
                                    ✓
                                </span>

                            </label>

                        @endforeach

                    </div>

                @endif

            </div>

        </div>

    @endforeach


    {{-- ================= SUBMIT ================= --}}
    <div class="sticky bottom-4 z-20 pt-2">

        <div class="bg-white/90 backdrop-blur-xl border border-slate-200 shadow-xl rounded-3xl p-4 md:p-5">

            <div class="flex flex-col md:flex-row items-center justify-between gap-4">

                <div class="text-center md:text-left">

                    <p class="text-sm font-bold text-slate-700">
                        Sudah selesai mengerjakan?
                    </p>

                    <p class="text-xs text-slate-400 mt-1">
                        Periksa kembali jawabanmu sebelum dikumpulkan.
                    </p>

                </div>


                <button type="submit"
                    class="w-full md:w-auto min-w-[230px] bg-gradient-to-r from-indigo-600 via-blue-600 to-purple-600 text-white px-7 py-4 rounded-2xl font-bold text-sm shadow-lg shadow-indigo-200 hover:shadow-xl hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">

                    <span class="text-base">
                        ✓
                    </span>

                    Kumpulkan Jawaban

                </button>

            </div>

        </div>

    </div>

</form>

{{-- kartu konfirmasi / peringatan di tengah layar saat klik "Kumpulkan Jawaban" --}}
@include('siswa.kuis._konfirmasi-kumpul')

{{-- kartu saat waktu habis (memakai gaya .kk-* dari partial di atas) --}}
<div id="waktu-habis" class="kk-lapis" hidden>
    <div class="kk-kartu" role="alertdialog" aria-modal="true" aria-labelledby="wh-judul">
        <div class="kk-isi">
            <span class="kk-ikon" style="background:#fef3c7;" aria-hidden="true">⏰</span>
            <p id="wh-judul" class="kk-judul" style="color:#92400e;">Waktu habis</p>
            <p class="kk-pesan">Jawabanmu sedang dikumpulkan otomatis. Jangan tutup halaman ini.</p>
        </div>
    </div>
</div>

<script>
    (function () {
        // Sisa waktu dihitung server dari waktu mulai + durasi, jadi tetap benar walau halaman di-refresh.
        var sisaAwal = {{ (int) $sisaDetik }};
        var akhir = Date.now() + sisaAwal * 1000;

        var form = document.getElementById('form-kumpul');
        var pil = document.getElementById('timer-pill');
        var teksPil = document.getElementById('timer-teks');
        var teksHero = document.getElementById('timer-hero');
        var live = document.getElementById('timer-live');
        var kartuHabis = document.getElementById('waktu-habis');

        var gayaNormal = 'bg-white/95 text-indigo-700 border-indigo-100';
        var gayaPeringatan = 'bg-amber-50 text-amber-700 border-amber-300';
        var gayaKritis = 'bg-rose-50 text-rose-700 border-rose-300 animate-pulse';
        var gayaSaatIni = gayaNormal;

        var sudahKirim = false, info5 = false, info1 = false;

        function dua(n) { return n < 10 ? '0' + n : '' + n; }

        function format(d) {
            var j = Math.floor(d / 3600), m = Math.floor((d % 3600) / 60), s = d % 60;
            return (j > 0 ? j + ':' + dua(m) : dua(m)) + ':' + dua(s);
        }

        function setGaya(baru) {
            if (baru === gayaSaatIni) return;
            pil.classList.remove.apply(pil.classList, gayaSaatIni.split(' '));
            pil.classList.add.apply(pil.classList, baru.split(' '));
            gayaSaatIni = baru;
        }

        function kirimOtomatis() {
            if (sudahKirim) return;
            sudahKirim = true;
            var kartuKonfirmasi = document.getElementById('kk-lapis');
            if (kartuKonfirmasi) kartuKonfirmasi.hidden = true;
            kartuHabis.hidden = false;
            form.submit(); // submit() tidak memicu konfirmasi lagi
        }

        function tik() {
            var d = Math.max(0, Math.ceil((akhir - Date.now()) / 1000));
            var teks = format(d);
            teksPil.textContent = teks;
            teksHero.textContent = teks;

            setGaya(d <= 60 ? gayaKritis : (d <= 300 ? gayaPeringatan : gayaNormal));

            if (d <= 300 && d > 60 && !info5) { info5 = true; live.textContent = 'Sisa waktu 5 menit.'; }
            if (d <= 60 && d > 0 && !info1) { info1 = true; live.textContent = 'Sisa waktu 1 menit.'; }

            if (d === 0) kirimOtomatis();
        }

        tik();
        setInterval(tik, 1000);
        // tab yang tertidur (HP dikunci, pindah aplikasi) langsung dicek saat aktif lagi
        document.addEventListener('visibilitychange', tik);
    })();
</script>

@endsection
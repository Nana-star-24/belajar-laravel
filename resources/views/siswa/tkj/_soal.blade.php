{{--
    Daftar soal pilihan ganda untuk latihan dan ujian.
    Dikirim: $soal (koleksi TkjSoal), $tampilMateri (bool, tampilkan asal materi di tiap soal).
    Urutan pilihan SELALU sama dengan data soal, jadi huruf A, B, C, D di layar ini sama
    dengan huruf di halaman pembahasan.
--}}
@php
    $huruf = ['A', 'B', 'C', 'D', 'E'];
    $tampilMateri = $tampilMateri ?? false;
@endphp

@foreach ($soal as $s)
    <fieldset class="rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm md:p-6">
        <legend class="sr-only">Soal {{ $loop->iteration }}</legend>

        <div class="mb-4 flex items-start gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[var(--m-primary)] text-sm font-bold text-white">{{ $loop->iteration }}</span>
            <div class="min-w-0">
                @if ($tampilMateri && $s->materi)
                    <p class="mb-1 inline-block rounded-full bg-[var(--m-soft)] px-2.5 py-0.5 text-[11px] font-semibold text-[var(--m-primary)]">{{ $s->materi->judul }}</p>
                @endif
                <p class="pt-0.5 text-[16px] font-semibold leading-7 text-slate-800">{{ $s->pertanyaan }}</p>
            </div>
        </div>

        <div class="space-y-2.5">
            @foreach (array_keys($s->opsi) as $i)
                <label class="block cursor-pointer">
                    <input type="radio" name="jawaban[{{ $s->id }}]" value="{{ $i }}" class="peer sr-only" @if ($i === array_key_first($s->opsi)) required @endif>
                    <span class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-[15px] leading-6 text-slate-700 transition
                                 hover:border-[var(--m-accent)] hover:bg-[var(--m-soft)]
                                 peer-checked:border-[var(--m-primary)] peer-checked:bg-[var(--m-soft)] peer-checked:text-slate-900
                                 peer-focus-visible:ring-4 peer-focus-visible:ring-[var(--m-accent)]">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-slate-100 text-xs font-bold text-slate-500">{{ $huruf[$i] ?? $i + 1 }}</span>
                        <span>{{ $s->opsi[$i] }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>
@endforeach
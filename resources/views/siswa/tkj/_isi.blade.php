{{-- Isi materi hasil TkjBelajar::pecahKonten(). Dikirim: $isi. --}}
@php
    $sudahLead = false;
    $noGambar = 0;
    $gayaInfo = [
        'tips'    => ['kotak' => 'border-emerald-300 bg-emerald-50 text-emerald-950', 'label' => 'text-emerald-700', 'ikon' => '💡', 'nama' => 'Tips'],
        'catatan' => ['kotak' => 'border-sky-300 bg-sky-50 text-sky-950',             'label' => 'text-sky-700',     'ikon' => '📝', 'nama' => 'Catatan'],
        'penting' => ['kotak' => 'border-rose-300 bg-rose-50 text-rose-950',          'label' => 'text-rose-700',    'ikon' => '⚠️', 'nama' => 'Penting'],
        'contoh'  => ['kotak' => 'border-violet-300 bg-violet-50 text-violet-950',    'label' => 'text-violet-700',  'ikon' => '🔍', 'nama' => 'Contoh'],
        'ingat'   => ['kotak' => 'border-amber-300 bg-amber-50 text-amber-950',       'label' => 'text-amber-700',   'ikon' => '📌', 'nama' => 'Ingat'],
    ];
@endphp

@foreach ($isi as $b)
    @switch ($b['tipe'])

        @case ('h')
            <h3 id="{{ $b['id'] }}" class="!mt-10 border-l-[3px] border-[var(--m-primary)] pl-4 text-xl font-bold leading-snug tracking-tight text-slate-900">{{ $b['teks'] }}</h3>
            @break

        @case ('h3')
            <h4 class="!mt-7 text-[17px] font-bold leading-snug text-[var(--m-primary)]">{{ $b['teks'] }}</h4>
            @break

        @case ('p')
            @if (! $sudahLead)
                @php $sudahLead = true; @endphp
                <p class="whitespace-pre-line text-[17px] font-medium leading-[1.85] text-slate-800 md:text-[19px]">{{ $b['teks'] }}</p>
            @else
                <p class="whitespace-pre-line">{{ $b['teks'] }}</p>
            @endif
            @break

        @case ('info')
            @php $g = $gayaInfo[$b['jenis']] ?? $gayaInfo['catatan']; @endphp
            <aside class="rounded-2xl border-l-4 px-5 py-4 text-[15px] leading-7 {{ $g['kotak'] }}">
                <p class="mb-1 text-sm font-extrabold {{ $g['label'] }}">{{ $g['ikon'] }} {{ $g['nama'] }}</p>
                <p class="whitespace-pre-line">{{ $b['teks'] }}</p>
            </aside>
            @break

        @case ('ul')
            <ul class="list-disc space-y-1.5 pl-6 marker:text-[var(--m-primary)]">
                @foreach ($b['item'] as $item)<li>{{ $item }}</li>@endforeach
            </ul>
            @break

        @case ('ol')
            <ol class="list-decimal space-y-1.5 pl-6 marker:font-bold marker:text-[var(--m-primary)]">
                @foreach ($b['item'] as $item)<li>{{ $item }}</li>@endforeach
            </ol>
            @break

        @case ('tabel')
            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full min-w-[28rem] border-collapse text-left text-[15px] leading-6">
                    <thead>
                        <tr class="bg-[var(--m-primary)] text-white">
                            @foreach ($b['kepala'] as $sel)<th class="px-4 py-2.5 font-bold">{{ $sel }}</th>@endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($b['baris'] as $baris)
                            <tr class="{{ $loop->even ? 'bg-[var(--m-soft)]' : 'bg-white' }}">
                                @foreach ($baris as $sel)<td class="border-t border-slate-100 px-4 py-2.5 align-top">{{ $sel }}</td>@endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @break

        @case ('kode')
            <div class="overflow-hidden rounded-2xl bg-slate-900 ring-1 ring-slate-900/10">
                @if ($b['bahasa'] !== '')
                    <p class="bg-slate-800 px-4 py-1.5 text-xs font-semibold uppercase tracking-wide text-slate-300">{{ $b['bahasa'] }}</p>
                @endif
                <pre class="overflow-x-auto p-4 text-[13.5px] leading-6 text-slate-100"><code>{{ $b['teks'] }}</code></pre>
            </div>
            @break

        @case ('gambar')
            @php $noGambar++; @endphp
            <figure class="!my-8 overflow-hidden rounded-2xl border border-[var(--m-accent)] bg-[var(--m-soft)]">
                <a href="{{ $b['src'] }}" target="_blank" rel="noopener noreferrer" class="block bg-white p-3 sm:p-5" title="Buka gambar ukuran penuh">
                    <img src="{{ $b['src'] }}" alt="{{ $b['keterangan'] ?: 'Gambar ' . $noGambar }}" loading="lazy" class="mx-auto h-auto max-h-[30rem] w-auto max-w-full">
                </a>
                <figcaption class="border-t border-[var(--m-accent)] px-4 py-3 text-sm leading-6 text-slate-600">
                    <span class="font-bold text-[var(--m-primary)]">Gambar {{ $noGambar }}.</span> {{ $b['keterangan'] }}
                </figcaption>
            </figure>
            @break

        @case ('video')
            <figure class="!my-8 overflow-hidden rounded-2xl bg-slate-950 shadow-md ring-1 ring-slate-900/10">
                @if ($b['embed'])
                    <div class="aspect-video w-full bg-black">
                        <iframe class="h-full w-full" src="{{ $b['embed'] }}" title="{{ $b['judul'] ?: 'Video pembelajaran' }}" loading="lazy"
                                allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                @endif
                <figcaption class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-sm text-white/90">
                    <span class="font-semibold">▶ {{ $b['judul'] ?: 'Video pembelajaran' }}</span>
                    <a href="{{ $b['url'] }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-[var(--m-accent)] underline underline-offset-2 hover:text-white">
                        {{ $b['embed'] ? 'Video tidak muncul? Buka di YouTube' : 'Buka video di tab baru' }}
                    </a>
                </figcaption>
            </figure>
            @break

    @endswitch
@endforeach

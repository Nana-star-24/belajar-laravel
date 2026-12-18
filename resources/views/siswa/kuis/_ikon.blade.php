{{--
    Ikon SVG untuk kartu asesmen siswa (menggantikan emoji/teks ✓ supaya tampil konsisten di semua perangkat).
    Butuh: $jenis = 'file' | 'selesai' | 'belum'   Opsional: $ukuran (kelas tailwind, default w-6 h-6)
--}}
@php $ukuran = $ukuran ?? 'w-6 h-6'; @endphp
<svg class="{{ $ukuran }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @if ($jenis === 'file')
        {{-- dokumen --}}
        <path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
    @elseif ($jenis === 'selesai')
        {{-- lingkaran centang --}}
        <circle cx="12" cy="12" r="9"/>
        <path d="M8 12.5l2.7 2.7L16 9.5"/>
    @else
        {{-- pensil di atas kertas --}}
        <path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
    @endif
</svg>

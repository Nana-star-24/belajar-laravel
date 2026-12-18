@extends('layouts.app')

@section('title', ($ubah ? 'Ubah' : 'Tambah') . ' Mata Pelajaran TKJ - Konekta')
@section('page-title', 'Kelola Mapel')

@php
    $tingkatDipilih = (int) old('tingkat', $mapel->tingkat ?: 10);
@endphp

@section('content')
<style>
    .mf{max-width:60rem;margin:0 auto;padding-bottom:2.5rem}
    .mf-back{display:inline-flex;align-items:center;gap:.4rem;margin-bottom:1rem;padding:.6rem 1.2rem .6rem .9rem;border-radius:99px;background:#16305e;color:#fff;font-size:.875rem;font-weight:700;box-shadow:0 8px 18px -8px rgba(22,48,94,.6)}
    .mf-back:hover{background:#2563eb}
    .mf-box{display:grid;background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 24px 60px -28px rgba(22,48,94,.45)}
    @media(min-width:900px){.mf-box{grid-template-columns:20rem 1fr}}
    .mf-side{padding:2rem;color:#fff;background-color:#16305e;background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:24px 24px}
    .mf-side h2{font-size:1.6rem;font-weight:800;line-height:1.2}
    .mf-side p{margin-top:.5rem;font-size:.875rem;color:#c7d6f5;line-height:1.6}
    .mf-card{margin-top:1.75rem;background:#fff;color:#1e293b;border-radius:16px;padding:1.25rem;border-top:6px solid #38bdf8;overflow-wrap:anywhere}
    .mf-card b{display:inline-block;font-size:.75rem;background:#e0f2fe;color:#075985;padding:.25rem .7rem;border-radius:99px}
    .mf-card strong{display:block;margin-top:.8rem;font-size:1.1rem;line-height:1.35}
    .mf-card span{display:block;margin-top:.4rem;font-size:.8rem;color:#64748b;line-height:1.55}
    .mf-form{padding:2rem;display:flex;flex-direction:column;gap:1.25rem}
    .mf-label{display:block;margin-bottom:.45rem;font-size:.875rem;font-weight:700;color:#334155}
    .mf-label small{font-weight:400;color:#64748b}
    .mf-input{width:100%;border:2px solid #e2e8f0;border-radius:12px;padding:.75rem 1rem;font-size:.9rem;background:#f8fafc}
    .mf-input:focus{outline:none;border-color:#2563eb;background:#fff;box-shadow:0 0 0 4px #dbeafe}
    .mf-kelas{display:grid;grid-template-columns:repeat(3,1fr);gap:.6rem}
    .mf-kelas input{position:absolute;opacity:0;width:1px;height:1px}
    .mf-kelas span{display:block;cursor:pointer;text-align:center;padding:.8rem;border:2px solid #e2e8f0;border-radius:12px;font-weight:700;font-size:.875rem;color:#475569}
    .mf-kelas input:checked+span{background:#16305e;border-color:#16305e;color:#fff}
    .mf-kelas input:focus-visible+span{box-shadow:0 0 0 4px #bfdbfe}
    .mf-aksi{display:flex;justify-content:flex-end;flex-wrap:wrap;gap:.75rem;padding-top:.5rem}
    .mf-aksi a,.mf-aksi button{padding:.8rem 1.4rem;border-radius:12px;font-size:.875rem;font-weight:700}
    .mf-aksi a{border:2px solid #e2e8f0;color:#475569}
    .mf-aksi button{background:#2563eb;color:#fff}
    .mf-aksi button:hover{background:#1d4ed8}
</style>

<div class="mf">
    <a href="{{ route('guru.tkj.index', ['tingkat' => $tingkatDipilih]) }}" class="mf-back"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Kembali</a>

    <div class="mf-box">
        <aside class="mf-side">
            <h2>{{ $ubah ? 'Ubah mata pelajaran' : 'Tambah mata pelajaran' }}</h2>
            <p>Mata pelajaran mengelompokkan materi dalam satu tingkat kelas.</p>
            <div class="mf-card" aria-hidden="true">
                <b id="pv-kelas"></b>
                <strong id="pv-nama"></strong>
                <span id="pv-desk"></span>
            </div>
        </aside>

        <form id="mf-form" method="POST" action="{{ $ubah ? route('guru.tkj.mapel.update', $mapel) : route('guru.tkj.mapel.store') }}" class="mf-form">
            @csrf
            @if ($ubah) @method('PUT') @endif

            <div>
                <span class="mf-label">Tingkat kelas</span>
                <div class="mf-kelas">
                    @foreach (\App\Models\TkjMapel::TINGKAT as $t => $nama)
                        <label>
                            <input type="radio" name="tingkat" value="{{ $t }}" data-nama="Kelas {{ $nama }}" @checked($tingkatDipilih === $t)>
                            <span>Kelas {{ $nama }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="nama" class="mf-label">Nama mata pelajaran</label>
                <input id="nama" name="nama" type="text" required maxlength="150" value="{{ old('nama', $mapel->nama) }}" placeholder="Contoh: Administrasi Sistem Jaringan" class="mf-input">
            </div>

            <div>
                <label for="deskripsi" class="mf-label">Deskripsi singkat <small>(opsional)</small></label>
                <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="600" placeholder="Apa yang dipelajari di mata pelajaran ini?" class="mf-input">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
            </div>

            <div class="mf-aksi">
                <a href="{{ route('guru.tkj.index', ['tingkat' => $tingkatDipilih]) }}">Batal</a>
                <button type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan mata pelajaran' }}</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var f = document.getElementById('mf-form');
    function isi() {
        var k = f.querySelector('input[name=tingkat]:checked');
        document.getElementById('pv-kelas').textContent = k ? k.dataset.nama : 'Pilih kelas';
        document.getElementById('pv-nama').textContent = f.nama.value || 'Nama mata pelajaran';
        document.getElementById('pv-desk').textContent = f.deskripsi.value || 'Deskripsi akan tampil di sini.';
    }
    f.addEventListener('input', isi);
    f.addEventListener('change', isi);
    isi();
})();
</script>
@endsection
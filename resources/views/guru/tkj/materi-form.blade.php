@extends('layouts.app')

@section('title', ($ubah ? 'Ubah' : 'Tambah') . ' Materi TKJ - Konekta')
@section('page-title', 'Kelola Mapel')

@php
    $input = 'mt-input';
    $label = 'mt-label';
    $mapelDipilih = (int) old('tkj_mapel_id', $materi->tkj_mapel_id);
    $statusDipilih = old('status', $materi->status ?: 'publish');
    $kembali = route('guru.tkj.index', ['tingkat' => optional($semuaMapel->firstWhere('id', $mapelDipilih))->tingkat ?? 10]);
@endphp

@section('content')
<style>
    .mt{max-width:52rem;margin:0 auto;padding-bottom:2.5rem}
    .mt-back{display:inline-flex;align-items:center;gap:.4rem;margin-bottom:1rem;padding:.6rem 1.2rem .6rem .9rem;border-radius:99px;background:#16305e;color:#fff;font-size:.875rem;font-weight:700}
    .mt-back:hover{background:#2563eb}
    .mt-box{background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 24px 60px -28px rgba(22,48,94,.45)}
    .mt-head{padding:1.75rem 2rem;color:#fff;border-bottom:6px solid #38bdf8;background-color:#16305e;background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:24px 24px}
    .mt-head h2{font-size:1.6rem;font-weight:800}
    .mt-head p{margin-top:.35rem;font-size:.875rem;color:#c7d6f5}
    .mt-form{padding:2rem}
    .mt-label{display:block;margin-bottom:.45rem;font-size:.875rem;font-weight:700;color:#334155}
    .mt-input{width:100%;border:2px solid #e2e8f0;border-radius:12px;padding:.75rem 1rem;font-size:.9rem;font-family:inherit;color:#1e293b;background:#f8fafc}
    .mt-input:focus{outline:none;border-color:#2563eb;background:#fff;box-shadow:0 0 0 4px #dbeafe}
    textarea.mt-input{line-height:1.7}
    .mt-aksi{display:flex;justify-content:flex-end;flex-wrap:wrap;gap:.75rem}
    .mt-aksi a,.mt-aksi button{padding:.8rem 1.4rem;border-radius:12px;font-size:.875rem;font-weight:700}
    .mt-aksi a{border:2px solid #e2e8f0;color:#475569}
    .mt-aksi button{background:#2563eb;color:#fff}
    .mt-aksi button:hover{background:#1d4ed8}
</style>

<div class="mt">
    <a href="{{ $kembali }}" class="mt-back">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>

    <div class="mt-box">
        <div class="mt-head">
            <h2>{{ $ubah ? 'Ubah materi' : 'Tambah materi' }}</h2>
            <p>Materi ini akan dibaca semua siswa pada tingkat kelasnya.</p>
        </div>

        <form method="POST" action="{{ $ubah ? route('guru.tkj.materi.update', $materi) : route('guru.tkj.materi.store') }}" class="mt-form space-y-5">
            @csrf
            @if ($ubah) @method('PUT') @endif

            <div>
                <label for="tkj_mapel_id" class="{{ $label }}">Mata pelajaran</label>
                <select id="tkj_mapel_id" name="tkj_mapel_id" required class="{{ $input }}">
                    <option value="" disabled @selected(! $mapelDipilih)>Pilih mata pelajaran</option>
                    @foreach ($semuaMapel->groupBy('tingkat') as $tingkat => $kelompok)
                        <optgroup label="Kelas {{ \App\Models\TkjMapel::TINGKAT[$tingkat] ?? $tingkat }}">
                            @foreach ($kelompok as $m)
                                <option value="{{ $m->id }}" @selected($mapelDipilih === $m->id)>{{ $m->nama }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="judul" class="{{ $label }}">Judul materi</label>
                <input id="judul" name="judul" type="text" required maxlength="200" value="{{ old('judul', $materi->judul) }}" placeholder="Contoh: Topologi Jaringan" class="{{ $input }}">
            </div>

            <div>
                <label for="ringkasan" class="{{ $label }}">Tujuan belajar <span class="font-normal text-slate-400">(opsional)</span></label>
                <textarea id="ringkasan" name="ringkasan" rows="2" maxlength="500" placeholder="Setelah membaca materi ini, siswa dapat..." class="{{ $input }}">{{ old('ringkasan', $materi->ringkasan) }}</textarea>
            </div>

            <div>
                <label for="konten" class="{{ $label }}">Isi materi</label>
                <textarea id="konten" name="konten" rows="16" placeholder="Tulis materinya di sini..." class="{{ $input }} font-[inherit] leading-7">{{ old('konten', $materi->konten) }}</textarea>
            </div>

            <div>
                <label for="video_url" class="{{ $label }}">Link video <span class="font-normal text-slate-400">(opsional, YouTube akan ditanam langsung)</span></label>
                <input id="video_url" name="video_url" type="url" maxlength="255" value="{{ old('video_url', $materi->video_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="{{ $input }}">
            </div>

            <input type="hidden" name="status" value="{{ $statusDipilih }}">

            <div class="mt-aksi">
                <a href="{{ $kembali }}">Batal</a>
                <button type="submit">
                    {{ $ubah ? 'Simpan perubahan' : 'Simpan materi' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
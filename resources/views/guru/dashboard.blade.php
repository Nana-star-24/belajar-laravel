@extends('layouts.app')
@section('title', 'Dashboard Guru - Konekta')
@section('page-title', 'Dashboard')

@section('content')

    @php
        // Fallback aman kalau controller belum kirim variable-variable baru ini,
        // supaya halaman tetap jalan sambil kamu sambungin data aslinya.
        $totalKelas      = $totalKelas ?? null;
        $rataRataNilai   = $rataRataNilai ?? null;
        $kelasDiampu     = $kelasDiampu ?? collect();
        $tugasMendatang  = $tugasMendatang ?? collect();
        $distribusiNilai = $distribusiNilai ?? collect();
        $materiTerbaru   = $materiTerbaru ?? collect();
        $tugasTerbaru    = $tugasTerbaru ?? collect();

        $aktivitasLabels = $aktivitasLabels ?? [];
        $aktivitasLogin  = $aktivitasLogin ?? [];
        $aktivitasTugas  = $aktivitasTugas ?? [];
        $aktivitasKuis   = $aktivitasKuis ?? [];
    @endphp

    @php
        $adaKelas = (bool) ($kelasUtama ?? false);
    @endphp

    {{-- =========================================================
         File ini hanya memilih tampilan. Isi desainnya dipisah:
           - sudah punya kelas  → guru/dashboard/_punya-kelas.blade.php
           - belum punya kelas  → guru/dashboard/_belum-punya-kelas.blade.php
         Semua variabel di atas otomatis ikut terbawa ke file-file itu.
    ========================================================== --}}
    @if ($adaKelas)
        @include('guru.dashboard._punya-kelas')
    @else
        @include('guru.dashboard._belum-punya-kelas')
    @endif

    {{-- Modal buat kelas: dibuka di dashboard ini, tidak pindah halaman --}}
    @include('guru.kelas._modal-buat', ['dariDashboard' => true])

    {{-- Modal gabung kelas: untuk guru yang masuk ke kelas buatan guru lain lewat kode kelas --}}
    @include('guru.kelas._modal-gabung')

@endsection
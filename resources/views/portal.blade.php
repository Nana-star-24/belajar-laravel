<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konekta</title>
    <link rel="stylesheet" href="{{ asset('css/tailwind.css') }}?v={{ @filemtime(public_path('css/tailwind.css')) }}">
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-md p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Konekta</h1>
            <p class="text-sm text-slate-500">Kelas 10 Teknik Komputer & Jaringan</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('portal.masuk') }}" class="space-y-4" id="portal-form">
            @csrf
            <input type="hidden" name="role" id="role-input" value="siswa">

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="name-input" value="{{ old('name') }}" required autofocus
                    placeholder="Contoh: Nanaa"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Saya masuk sebagai</label>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" id="btn-siswa" onclick="pilihPeran('siswa')"
                        class="peran-btn border-2 border-indigo-500 bg-indigo-50 rounded-lg py-2.5 text-sm font-medium text-slate-700 transition">
                        Siswa
                    </button>
                    <button type="button" id="btn-guru" onclick="pilihPeran('guru')"
                        class="peran-btn border-2 border-slate-300 rounded-lg py-2.5 text-sm font-medium text-slate-700 transition">
                        Guru
                    </button>
                </div>
            </div>

            <div id="info-sudah-lengkap" class="hidden p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
                Akun ditemukan &mdash; tidak perlu isi kode lagi, langsung klik Masuk.
            </div>

            <div id="area-siswa">
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode Kelas (opsional)</label>
                <input type="text" name="kode_kelas" id="kode-kelas-input" value="{{ old('kode_kelas') }}"
                    placeholder="Contoh: TKJ10A"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <p class="text-xs text-slate-400 mt-1">Minta kode ini ke guru kalau sudah punya kelas.</p>
            </div>

            <div id="area-guru" class="hidden space-y-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kelas Baru (opsional)</label>
                    <input type="text" name="nama_kelas" id="nama-kelas-input" value="{{ old('nama_kelas') }}"
                        placeholder="Contoh: TKJ 10-1"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Kelas Baru (opsional)</label>
                    <input type="text" name="kode_kelas_baru" id="kode-kelas-baru-input" value="{{ old('kode_kelas_baru') }}"
                        placeholder="Contoh: TKJ10A"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <p class="text-xs text-slate-400 mt-1">Kode ini nanti dikasih ke siswa supaya bisa gabung kelasmu.</p>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
                Masuk
            </button>
        </form>

        <p class="text-xs text-center text-slate-400 mt-6">
            Cukup masukkan nama, tidak perlu password. Kalau namamu sudah pernah dipakai,
            sistem otomatis membuka akun yang sama.
        </p>
    </div>

    <script>
        let peranAktif = 'siswa';
        let timerCek = null;

        function pilihPeran(peran) {
            peranAktif = peran;
            document.getElementById('role-input').value = peran;

            const btnSiswa = document.getElementById('btn-siswa');
            const btnGuru = document.getElementById('btn-guru');

            const aktif = 'border-2 border-indigo-500 bg-indigo-50 rounded-lg py-2.5 text-sm font-medium text-slate-700 transition';
            const nonAktif = 'border-2 border-slate-300 rounded-lg py-2.5 text-sm font-medium text-slate-700 transition';

            btnSiswa.className = 'peran-btn ' + (peran === 'siswa' ? aktif : nonAktif);
            btnGuru.className = 'peran-btn ' + (peran === 'guru' ? aktif : nonAktif);

            cekAkun();
        }

        function tampilkanArea(sudahLengkap) {
            const areaSiswa = document.getElementById('area-siswa');
            const areaGuru = document.getElementById('area-guru');
            const infoLengkap = document.getElementById('info-sudah-lengkap');

            if (sudahLengkap) {
                // Akun sudah pernah isi kode, sembunyikan semua field kode
                areaSiswa.classList.add('hidden');
                areaGuru.classList.add('hidden');
                infoLengkap.classList.remove('hidden');

                // Kosongkan value-nya supaya tidak ikut terkirim
                document.getElementById('kode-kelas-input').value = '';
                document.getElementById('nama-kelas-input').value = '';
                document.getElementById('kode-kelas-baru-input').value = '';
            } else {
                infoLengkap.classList.add('hidden');
                areaSiswa.classList.toggle('hidden', peranAktif !== 'siswa');
                areaGuru.classList.toggle('hidden', peranAktif !== 'guru');
            }
        }

        function cekAkun() {
            const nama = document.getElementById('name-input').value.trim();

            if (nama.length < 2) {
                tampilkanArea(false);
                return;
            }

            fetch(`{{ route('portal.cek') }}?name=${encodeURIComponent(nama)}&role=${peranAktif}`)
                .then(res => res.json())
                .then(data => tampilkanArea(data.sudah_lengkap))
                .catch(() => tampilkanArea(false));
        }

        document.getElementById('name-input').addEventListener('input', function () {
            clearTimeout(timerCek);
            timerCek = setTimeout(cekAkun, 400); // tunggu jeda ketikan biar gak spam request
        });
    </script>

</body>
</html>
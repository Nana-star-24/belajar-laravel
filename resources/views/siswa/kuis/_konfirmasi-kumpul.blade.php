{{--
    Kartu di tengah layar saat siswa menekan "Kumpulkan Jawaban" (asesmen formatif & sumatif).
      - Semua soal terjawab  -> kartu konfirmasi "Kumpulkan jawaban?" (Periksa lagi / Ya, kumpulkan)
      - Ada soal kosong      -> kartu peringatan menyebut nomor soalnya, lalu menggulir ke soal pertama yang kosong
    Form harus punya id="form-kumpul", atribut novalidate, dan onsubmit="return mintaKonfirmasiKumpul(this)".
--}}
<style>
    @keyframes kk-masuk { from { opacity: 0; transform: scale(.92) translateY(8px); } to { opacity: 1; transform: none; } }

    .kk-lapis { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center;
                padding: 1rem; background: rgba(15, 23, 42, .5); }
    .kk-lapis[hidden] { display: none; }
    .kk-kartu { width: min(26rem, 100%); background: #fff; border-radius: 1.25rem; overflow: hidden; text-align: center;
                box-shadow: 0 25px 60px rgba(15, 23, 42, .3); animation: kk-masuk .22s ease-out; }
    .kk-isi   { padding: 1.75rem 1.5rem 1.25rem; }
    .kk-ikon  { width: 4rem; height: 4rem; margin: 0 auto 1rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; font-size: 1.9rem; }
    .kk-judul { font-size: 1.25rem; font-weight: 800; line-height: 1.3; }
    .kk-pesan { font-size: 1rem; margin-top: .4rem; color: #475569; word-break: break-word; }
    .kk-aksi  { display: flex; gap: .75rem; justify-content: center; padding: 0 1.5rem 1.5rem; }
    .kk-tombol { flex: 1; font-size: 1rem; font-weight: 700; padding: .75rem 1rem; border-radius: .85rem; border: 1px solid transparent; cursor: pointer; transition: filter .15s, transform .1s; }
    .kk-tombol:hover { filter: brightness(.96); }
    .kk-tombol:active { transform: scale(.97); }
    .kk-tombol:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    .kk-tombol[disabled] { opacity: .65; cursor: wait; }
    .kk-sekunder { background: #f1f5f9; color: #334155; border-color: #e2e8f0; }
    .kk-utama { background: linear-gradient(90deg, #4f46e5, #2563eb, #7c3aed); color: #fff; }
    .kk-peringatan { background: #f59e0b; color: #fff; }
</style>

<div id="kk-lapis" class="kk-lapis" hidden onclick="if (event.target === this) tutupKonfirmasiKumpul()">
    <div class="kk-kartu" role="alertdialog" aria-modal="true" aria-labelledby="kk-judul" aria-describedby="kk-pesan">
        <div class="kk-isi">
            <span id="kk-ikon" class="kk-ikon" aria-hidden="true"></span>
            <p id="kk-judul" class="kk-judul"></p>
            <p id="kk-pesan" class="kk-pesan"></p>
        </div>
        <div class="kk-aksi">
            <button type="button" id="kk-batal" class="kk-tombol kk-sekunder" onclick="tutupKonfirmasiKumpul()">Periksa lagi</button>
            <button type="button" id="kk-ya" class="kk-tombol kk-utama" onclick="kumpulkanSekarang()">Ya, kumpulkan</button>
        </div>
    </div>
</div>

<script>
    var formKumpulTertunda = null;
    var soalKosongPertama = null;

    // Kelompokkan input per soal (nama jawaban[ID]); urutan kemunculan = nomor soal.
    function daftarSoalKumpul(form) {
        var peta = new Map();
        form.querySelectorAll('[name^="jawaban["]').forEach(function (el) {
            if (!peta.has(el.name)) peta.set(el.name, []);
            peta.get(el.name).push(el);
        });

        var hasil = [];
        var nomor = 0;
        peta.forEach(function (inputs) {
            nomor++;
            var terjawab = inputs.some(function (el) {
                return el.type === 'radio' || el.type === 'checkbox' ? el.checked : el.value.trim() !== '';
            });
            hasil.push({ nomor: nomor, terjawab: terjawab, el: inputs[0] });
        });
        return hasil;
    }

    function tampilKartuKumpul(opsi) {
        document.getElementById('kk-ikon').textContent = opsi.ikon;
        document.getElementById('kk-ikon').style.background = opsi.latar;
        document.getElementById('kk-judul').textContent = opsi.judul;
        document.getElementById('kk-judul').style.color = opsi.warnaJudul;
        document.getElementById('kk-pesan').textContent = opsi.pesan;

        var ya = document.getElementById('kk-ya');
        ya.hidden = !opsi.tombolYa;
        ya.disabled = false;
        ya.textContent = 'Ya, kumpulkan';

        var batal = document.getElementById('kk-batal');
        batal.textContent = opsi.tombolBatal;
        batal.className = 'kk-tombol ' + (opsi.tombolYa ? 'kk-sekunder' : 'kk-peringatan');

        document.getElementById('kk-lapis').hidden = false;
        (opsi.tombolYa ? batal : batal).focus();
    }

    // Dipanggil onsubmit pada form: selalu tampilkan kartu dulu, submit baru jalan setelah "Ya, kumpulkan".
    function mintaKonfirmasiKumpul(form) {
        formKumpulTertunda = form;
        var soal = daftarSoalKumpul(form);
        var kosong = soal.filter(function (s) { return !s.terjawab; });

        if (kosong.length > 0) {
            soalKosongPertama = kosong[0].el;
            var nomor = kosong.map(function (s) { return s.nomor; });
            var daftar = nomor.length > 6 ? nomor.slice(0, 6).join(', ') + ' dan ' + (nomor.length - 6) + ' lainnya' : nomor.join(', ');
            tampilKartuKumpul({
                ikon: '⚠️', latar: '#fef3c7', warnaJudul: '#92400e',
                judul: 'Masih ada soal belum dijawab',
                pesan: 'Soal nomor ' + daftar + ' belum dijawab. Jawab semua soal dulu sebelum mengumpulkan.',
                tombolYa: false, tombolBatal: 'Periksa soal'
            });
            return false;
        }

        soalKosongPertama = null;
        tampilKartuKumpul({
            ikon: '📤', latar: '#e0e7ff', warnaJudul: '#3730a3',
            judul: 'Kumpulkan jawaban?',
            pesan: 'Semua ' + soal.length + ' soal sudah dijawab. Jawaban tidak bisa diubah lagi setelah dikumpulkan.',
            tombolYa: true, tombolBatal: 'Periksa lagi'
        });
        return false;
    }

    function tutupKonfirmasiKumpul() {
        document.getElementById('kk-lapis').hidden = true;

        // peringatan soal kosong: gulir ke soal pertama yang belum dijawab dan beri sorotan sebentar
        if (soalKosongPertama) {
            var kartu = soalKosongPertama.closest('.group') || soalKosongPertama;
            kartu.scrollIntoView({ behavior: 'smooth', block: 'center' });
            kartu.classList.add('ring-4', 'ring-amber-300');
            setTimeout(function () { kartu.classList.remove('ring-4', 'ring-amber-300'); }, 2500);
            soalKosongPertama = null;
        }
    }

    function kumpulkanSekarang() {
        if (!formKumpulTertunda) return;
        var ya = document.getElementById('kk-ya');
        ya.disabled = true;
        ya.textContent = 'Mengumpulkan…';
        formKumpulTertunda.submit(); // submit() tidak memicu onsubmit lagi
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !document.getElementById('kk-lapis').hidden) tutupKonfirmasiKumpul();
    });
</script>

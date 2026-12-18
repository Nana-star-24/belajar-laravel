{{--
    Dialog di tengah layar untuk jawaban asesmen file (siswa):
      1) Kartu notifikasi setelah kirim / edit / hapus  -> dari session('notif_jawaban')
         = ['tipe' => kirim|edit|hapus, 'judul' => ..., 'pesan' => ...]
      2) Kartu konfirmasi "Yakin hapus?" menggantikan confirm() bawaan browser
         -> dipakai lewat atribut pada <form>:
            onsubmit="return konfirmHapus(this)" data-konfirm-judul="..." data-konfirm-pesan="..."
    Di-include sekali per halaman (siswa/mapel/show.blade.php).
--}}
@php
    $notif = session('notif_jawaban');

    $gaya = [
        'kirim' => ['warna' => '#16a34a', 'latar' => '#dcfce7', 'teks' => '#166534', 'ikon' => 'M5 13l4 4L19 7'],
        'edit'  => ['warna' => '#2563eb', 'latar' => '#dbeafe', 'teks' => '#1e40af', 'ikon' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z'],
        'hapus' => ['warna' => '#dc2626', 'latar' => '#fee2e2', 'teks' => '#991b1b', 'ikon' => 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0'],
    ];

    $gaya['waktu'] = ['warna' => '#d97706', 'latar' => '#fef3c7', 'teks' => '#92400e', 'ikon' => 'M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z'];

    $g = $notif ? ($gaya[$notif['tipe']] ?? $gaya['kirim']) : null;
    $ikonHapus = $gaya['hapus']['ikon'];
@endphp

<style>
    @keyframes nj-masuk { from { opacity: 0; transform: scale(.92) translateY(8px); } to { opacity: 1; transform: none; } }
    @keyframes nj-habis { from { width: 100%; } to { width: 0; } }

    .nj-lapis { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center;
                padding: 1rem; background: rgba(15, 23, 42, .45); transition: opacity .25s; }
    .nj-lapis[hidden] { display: none; }
    .nj-lapis.nj-menutup { opacity: 0; }

    .nj-kartu { width: min(26rem, 100%); background: #fff; border-radius: 1.25rem; overflow: hidden; text-align: center;
                box-shadow: 0 25px 60px rgba(15, 23, 42, .3); animation: nj-masuk .22s ease-out; }
    .nj-isi   { padding: 1.75rem 1.5rem 1.25rem; }
    .nj-ikon  { width: 4rem; height: 4rem; margin: 0 auto 1rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; }
    .nj-judul { font-size: 1.25rem; font-weight: 800; line-height: 1.3; }
    .nj-pesan { font-size: 1rem; margin-top: .4rem; color: #475569; word-break: break-word; }
    .nj-aksi  { display: flex; gap: .75rem; justify-content: center; padding: 0 1.5rem 1.5rem; }
    .nj-tombol { flex: 1; font-size: 1rem; font-weight: 700; padding: .7rem 1rem; border-radius: .85rem; border: 1px solid transparent; cursor: pointer; transition: filter .15s, transform .1s; }
    .nj-tombol:hover { filter: brightness(.96); }
    .nj-tombol:active { transform: scale(.97); }
    .nj-tombol:focus-visible { outline: 3px solid #93c5fd; outline-offset: 2px; }
    .nj-batal { background: #f1f5f9; color: #334155; border-color: #e2e8f0; }
    .nj-bahaya { background: #dc2626; color: #fff; }
    .nj-bahaya[disabled] { opacity: .6; cursor: wait; }
</style>

{{-- ===== Kartu notifikasi hasil aksi (tengah layar) ===== --}}
@if ($notif && $g)
    <div id="notif-jawaban" class="nj-lapis" onclick="if (event.target === this) tutupNotifJawaban()">
        <div class="nj-kartu" role="status" aria-live="polite">
            <div class="nj-isi">
                <span class="nj-ikon" style="background: {{ $g['latar'] }}; color: {{ $g['warna'] }};">
                    <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $g['ikon'] }}"/></svg>
                </span>
                <p class="nj-judul" style="color: {{ $g['teks'] }};">{{ $notif['judul'] }}</p>
                <p class="nj-pesan">{{ $notif['pesan'] }}</p>
            </div>
            <div class="nj-aksi">
                <button type="button" class="nj-tombol" style="background: {{ $g['warna'] }}; color: #fff;" onclick="tutupNotifJawaban()">Oke</button>
            </div>
            <div style="height: 4px; background: {{ $g['latar'] }};">
                <div style="height: 100%; background: {{ $g['warna'] }}; animation: nj-habis 5s linear forwards;"></div>
            </div>
        </div>
    </div>
@endif

{{-- ===== Kartu konfirmasi hapus (tengah layar) ===== --}}
<div id="konfirm-hapus" class="nj-lapis" hidden onclick="if (event.target === this) tutupKonfirm()">
    <div class="nj-kartu" role="alertdialog" aria-modal="true" aria-labelledby="konfirm-judul" aria-describedby="konfirm-pesan">
        <div class="nj-isi">
            <span class="nj-ikon" style="background: #fee2e2; color: #dc2626;">
                <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikonHapus }}"/></svg>
            </span>
            <p id="konfirm-judul" class="nj-judul" style="color: #991b1b;">Yakin ingin menghapus?</p>
            <p id="konfirm-pesan" class="nj-pesan">Tindakan ini tidak bisa dibatalkan.</p>
        </div>
        <div class="nj-aksi">
            <button type="button" id="konfirm-batal" class="nj-tombol nj-batal" onclick="tutupKonfirm()">Batal</button>
            <button type="button" id="konfirm-ya" class="nj-tombol nj-bahaya" onclick="lanjutHapus()">Ya, hapus</button>
        </div>
    </div>
</div>

<script>
    var formHapusTertunda = null;

    function tutupNotifJawaban() {
        var el = document.getElementById('notif-jawaban');
        if (!el) return;
        el.classList.add('nj-menutup');
        setTimeout(function () { el.remove(); }, 250);
    }

    // Dipanggil dari onsubmit pada <form> hapus: tampilkan kartu konfirmasi dulu, submit setelah "Ya, hapus".
    function konfirmHapus(form) {
        formHapusTertunda = form;
        document.getElementById('konfirm-judul').textContent = form.dataset.konfirmJudul || 'Yakin ingin menghapus?';
        document.getElementById('konfirm-pesan').textContent = form.dataset.konfirmPesan || 'Tindakan ini tidak bisa dibatalkan.';
        document.getElementById('konfirm-ya').disabled = false;
        document.getElementById('konfirm-hapus').hidden = false;
        document.getElementById('konfirm-batal').focus();
        return false;
    }

    function tutupKonfirm() {
        document.getElementById('konfirm-hapus').hidden = true;
        formHapusTertunda = null;
    }

    function lanjutHapus() {
        var form = formHapusTertunda;
        if (!form) return;
        document.getElementById('konfirm-ya').disabled = true;
        form.submit(); // submit() tidak memicu onsubmit lagi, jadi tidak berulang
    }

    // Ganti file: pilih file -> tampil nama + tombol Batal. Belum terkirim; terkirim lewat "Simpan perubahan".
    function aturGanti(baris, aktif, nama) {
        var tampil = function (sel, on) { baris.querySelector(sel).classList.toggle('hidden', !on); };
        tampil('[data-ganti-label]', !aktif);
        tampil('[data-ganti-nama]', aktif);
        tampil('[data-ganti-batal]', aktif);
        var el = baris.querySelector('[data-ganti-nama]');
        el.textContent = nama || '';
        el.title = nama || '';
    }

    function pilihPengganti(input) {
        var baris = input.closest('[data-ganti-baris]');
        if (!input.files.length) { aturGanti(baris, false); return; }
        aturGanti(baris, true, input.files[0].name);
    }

    function batalPengganti(el) {
        var baris = el.closest('[data-ganti-baris]');
        baris.querySelector('input[type=file]').value = '';
        aturGanti(baris, false);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { tutupKonfirm(); tutupNotifJawaban(); }
    });

    @if ($notif && $g)
        setTimeout(tutupNotifJawaban, 5000);
    @endif
</script>
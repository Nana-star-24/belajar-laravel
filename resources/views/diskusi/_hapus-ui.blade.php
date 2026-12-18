{{--
    Komponen hapus pesan ala WhatsApp, dipakai diskusi umum (index) dan diskusi per materi (_thread).

    Cara pakai (setelah @include partial ini):
        initHapusChat({
            chatBox,                 // elemen kotak chat (scroll container)
            tombolMenu,              // tombol titik tiga di header (menu "hapus semua")
            kelasId, materiId,       // materiId boleh dikosongkan untuk diskusi umum
            isGuru,                  // true = hapus semua pesan; false = hanya pesan sendiri
            csrf, urlTerpilih, urlSemua,
            setelahHapus,            // callback setelah ada yang terhapus (cek kosong + sinkron)
            bulat,                   // true = bar pilihan berbentuk kartu bulat (dipakai di thread materi)
        });

    Syarat markup tiap bubble pesan:
        - baris pesan punya data-pesan-id="ID"
        - baris yang boleh dihapus user ini punya data-bisa-hapus="1"
        - elemen bubble punya class "dc-bubble" dan (kalau boleh dihapus) berisi
          <button type="button" class="dc-chev">...</button>
--}}
@once
<style>
    .dc-bubble { position: relative; }

    /* panah kecil di pojok bubble (desktop, muncul saat hover) */
    .dc-chev {
        position: absolute; top: 4px; right: 5px; width: 22px; height: 22px;
        display: none; align-items: center; justify-content: center;
        border: 0; padding: 0; border-radius: 9999px;
        background: rgba(120, 120, 120, .28); color: inherit; cursor: pointer;
    }
    @media (hover: hover) { .dc-bubble:hover .dc-chev { display: flex; } }
    .dc-selmode .dc-chev { display: none !important; }

    /* di layar sentuh, teks bubble tidak ikut terblok saat ditekan lama */
    @media (hover: none) {
        [data-bisa-hapus="1"] .dc-bubble { -webkit-user-select: none; user-select: none; -webkit-touch-callout: none; }
    }

    /* mode pilih */
    .dc-selmode [data-bisa-hapus="1"] { cursor: pointer; }
    .dc-selmode [data-pesan-id] { -webkit-user-select: none; user-select: none; }
    .dc-sel { background: rgba(49, 93, 168, .18); box-shadow: 0 0 0 6px rgba(49, 93, 168, .18); border-radius: 12px; }

    /* bar atas saat memilih pesan */
    .dc-bar { display: none; align-items: center; gap: 10px; padding: 10px 14px; background: #1a3266; color: #fff; font-size: 14px; font-weight: 600; }
    .dc-bar.dc-on { display: flex; }
    .dc-bar.dc-bulat { border-radius: 14px; margin-bottom: 8px; }
    .dc-bar-x { display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border: 0; border-radius: 9999px; background: transparent; color: #fff; cursor: pointer; }
    .dc-bar-x:hover { background: rgba(255, 255, 255, .15); }
    .dc-bar-hapus { margin-left: auto; display: flex; align-items: center; gap: 8px; padding: 9px 16px; border: 0; border-radius: 9999px; background: #ef4444; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; }
    .dc-bar-hapus:hover { background: #dc2626; }

    /* tombol titik tiga di header */
    .dc-iconbtn { display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; border: 0; border-radius: 9999px; background: transparent; color: #64748b; cursor: pointer; transition: background .15s; }
    .dc-iconbtn:hover { background: #f1f5f9; }

    /* menu melayang */
    .dc-menu { position: fixed; z-index: 9998; min-width: 190px; padding: 6px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 12px 30px rgba(15, 23, 42, .18); }
    .dc-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 11px 12px; border: 0; border-radius: 10px; background: transparent; font-size: 14px; color: #334155; text-align: left; cursor: pointer; }
    .dc-menu button:hover { background: #f1f5f9; }
    .dc-menu button.dc-merah { color: #dc2626; }

    /* dialog konfirmasi */
    .dc-overlay { position: fixed; inset: 0; z-index: 9999; display: none; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, .5); }
    .dc-overlay.dc-on { display: flex; }
    .dc-dialog { width: 100%; max-width: 380px; padding: 22px; background: #fff; border-radius: 20px; box-shadow: 0 20px 50px rgba(15, 23, 42, .3); }
    .dc-dialog h4 { margin: 0 0 8px; font-size: 17px; font-weight: 700; color: #0f172a; }
    .dc-dialog p { margin: 0 0 20px; font-size: 14px; line-height: 1.5; color: #64748b; }
    .dc-dialog-aksi { display: flex; justify-content: flex-end; gap: 8px; }
    .dc-dialog-aksi button { padding: 10px 18px; border: 0; border-radius: 9999px; font-size: 14px; font-weight: 600; cursor: pointer; }
    .dc-btn-batal { background: #f1f5f9; color: #475569; }
    .dc-btn-ok { background: #ef4444; color: #fff; }
</style>

<script>
    window.initHapusChat = function (opt) {
        const chatBox = opt.chatBox;
        const isGuru = !!opt.isGuru;
        const selected = new Set();
        let selMode = false;
        let abaikanKlikSampai = 0;   // cegah "klik" yang menyusul setelah tekan-lama
        let sentuhanSampai = 0;      // tandai event contextmenu yang sebenarnya hasil tekan-lama di HP
        let timerTekan = null;
        let titikAwal = null;

        const IKON_SAMPAH = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>';
        const IKON_CEKLIS = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>';
        const IKON_TUTUP = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>';

        // ---------- Bar pilihan (muncul di atas chat saat ada pesan terpilih) ----------
        const bar = document.createElement('div');
        bar.className = 'dc-bar' + (opt.bulat ? ' dc-bulat' : '');
        bar.innerHTML =
            '<button type="button" class="dc-bar-x" data-aksi="batal" aria-label="Batal pilih">' + IKON_TUTUP + '</button>' +
            '<span class="dc-bar-hitung">0 dipilih</span>' +
            '<button type="button" class="dc-bar-hapus" data-aksi="hapus" aria-label="Hapus pesan terpilih">' + IKON_SAMPAH + '<span>Hapus</span></button>';
        chatBox.parentNode.insertBefore(bar, chatBox);
        const hitung = bar.querySelector('.dc-bar-hitung');

        // ---------- Dialog konfirmasi ----------
        const overlay = document.createElement('div');
        overlay.className = 'dc-overlay';
        overlay.innerHTML =
            '<div class="dc-dialog" role="dialog" aria-modal="true">' +
            '<h4></h4><p></p>' +
            '<div class="dc-dialog-aksi">' +
            '<button type="button" class="dc-btn-batal">Batal</button>' +
            '<button type="button" class="dc-btn-ok">Hapus</button>' +
            '</div></div>';
        document.body.appendChild(overlay);
        const dJudul = overlay.querySelector('h4');
        const dIsi = overlay.querySelector('p');
        const dBatal = overlay.querySelector('.dc-btn-batal');
        const dOk = overlay.querySelector('.dc-btn-ok');

        function tanya(judul, isi, labelOk) {
            return new Promise(function (selesai) {
                dJudul.textContent = judul;
                dIsi.textContent = isi;
                dOk.textContent = labelOk || 'Hapus';
                overlay.classList.add('dc-on');

                function tutup(hasil) {
                    overlay.classList.remove('dc-on');
                    dBatal.removeEventListener('click', onBatal);
                    dOk.removeEventListener('click', onOk);
                    overlay.removeEventListener('click', onLatar);
                    document.removeEventListener('keydown', onKey);
                    selesai(hasil);
                }
                function onBatal() { tutup(false); }
                function onOk() { tutup(true); }
                function onLatar(e) { if (e.target === overlay) tutup(false); }
                function onKey(e) { if (e.key === 'Escape') tutup(false); }

                dBatal.addEventListener('click', onBatal);
                dOk.addEventListener('click', onOk);
                overlay.addEventListener('click', onLatar);
                document.addEventListener('keydown', onKey);
                dBatal.focus();
            });
        }

        // ---------- Menu melayang ----------
        let menuAktif = null;

        function tutupMenu() {
            if (!menuAktif) return;
            menuAktif.remove();
            menuAktif = null;
            document.removeEventListener('click', tutupMenuLuar, true);
            document.removeEventListener('keydown', tutupMenuEsc);
            chatBox.removeEventListener('scroll', tutupMenu);
        }
        function tutupMenuLuar(e) { if (menuAktif && !menuAktif.contains(e.target)) tutupMenu(); }
        function tutupMenuEsc(e) { if (e.key === 'Escape') tutupMenu(); }

        function bukaMenu(x, y, daftar) {
            tutupMenu();
            const menu = document.createElement('div');
            menu.className = 'dc-menu';
            daftar.forEach(function (it) {
                const b = document.createElement('button');
                b.type = 'button';
                if (it.merah) b.className = 'dc-merah';
                b.innerHTML = it.ikon + '<span></span>';
                b.querySelector('span').textContent = it.label;
                b.addEventListener('click', function () { tutupMenu(); it.aksi(); });
                menu.appendChild(b);
            });
            document.body.appendChild(menu);

            // jaga supaya menu tidak keluar layar
            const lebar = menu.offsetWidth, tinggi = menu.offsetHeight;
            menu.style.left = Math.max(8, Math.min(x, window.innerWidth - lebar - 8)) + 'px';
            menu.style.top = Math.max(8, Math.min(y, window.innerHeight - tinggi - 8)) + 'px';
            menuAktif = menu;

            // dipasang setelah event klik pembuka selesai, supaya tidak langsung menutup menu
            setTimeout(function () {
                if (!menuAktif) return;
                document.addEventListener('click', tutupMenuLuar, true);
                document.addEventListener('keydown', tutupMenuEsc);
                chatBox.addEventListener('scroll', tutupMenu);
            }, 0);
        }

        // ---------- Mode pilih ----------
        function barisDari(node) { return node && node.closest ? node.closest('[data-pesan-id]') : null; }
        function bisaHapus(row) { return !!row && row.dataset.bisaHapus === '1'; }

        function perbarui() {
            bar.classList.toggle('dc-on', selMode);
            chatBox.classList.toggle('dc-selmode', selMode);
            hitung.textContent = selected.size + ' dipilih';
        }
        function pilih(row) {
            selected.add(row.dataset.pesanId);
            row.classList.add('dc-sel');
            selMode = true;
            perbarui();
        }
        function lepas(row) {
            selected.delete(row.dataset.pesanId);
            row.classList.remove('dc-sel');
            if (selected.size === 0) selMode = false;
            perbarui();
        }
        function batalPilih() {
            selected.forEach(function (id) {
                const row = chatBox.querySelector('[data-pesan-id="' + id + '"]');
                if (row) row.classList.remove('dc-sel');
            });
            selected.clear();
            selMode = false;
            perbarui();
        }
        function toggle(row) { selected.has(row.dataset.pesanId) ? lepas(row) : pilih(row); }

        // kalau pesan yang sedang dipilih ternyata dihapus orang lain, buang dari pilihan
        new MutationObserver(function () {
            selected.forEach(function (id) {
                if (!chatBox.querySelector('[data-pesan-id="' + id + '"]')) selected.delete(id);
            });
            if (selMode && selected.size === 0) selMode = false;
            perbarui();
        }).observe(chatBox, { childList: true });

        // ---------- Request ke server ----------
        function kirimHapus(url, body) {
            return fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': opt.csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(body),
            }).then(function (res) {
                if (!res.ok) throw new Error('gagal');
                return res.json();
            });
        }

        function hapusPesan(ids) {
            const n = ids.length;
            tanya(
                n === 1 ? 'Hapus pesan ini?' : 'Hapus ' + n + ' pesan?',
                'Pesan akan dihapus untuk semua orang di diskusi ini dan tidak bisa dikembalikan.',
                'Hapus'
            ).then(function (ya) {
                if (!ya) return;
                return kirimHapus(opt.urlTerpilih, { ids: ids.map(Number) })
                    .then(function () {
                        ids.forEach(function (id) {
                            const row = chatBox.querySelector('[data-pesan-id="' + id + '"]');
                            if (row) row.remove();
                        });
                        batalPilih();
                        if (opt.setelahHapus) opt.setelahHapus();
                    })
                    .catch(function () { alert('Gagal menghapus pesan. Coba lagi.'); });
            });
        }

        function hapusSemua() {
            tanya(
                isGuru ? 'Hapus semua pesan?' : 'Hapus semua pesan saya?',
                isGuru
                    ? 'Semua pesan di ruang diskusi ini, milik siapa pun, akan dihapus untuk semua orang dan tidak bisa dikembalikan.'
                    : 'Semua pesan milikmu di ruang diskusi ini akan dihapus untuk semua orang dan tidak bisa dikembalikan.',
                'Hapus semua'
            ).then(function (ya) {
                if (!ya) return;
                const body = { kelas_id: opt.kelasId };
                if (opt.materiId) body.materi_id = opt.materiId;
                return kirimHapus(opt.urlSemua, body)
                    .then(function () {
                        batalPilih();
                        if (opt.setelahHapus) opt.setelahHapus();
                    })
                    .catch(function () { alert('Gagal menghapus pesan. Coba lagi.'); });
            });
        }

        // ---------- Menu per pesan ----------
        function menuPesan(row, x, y) {
            bukaMenu(x, y, [
                { label: 'Hapus pesan', ikon: IKON_SAMPAH, merah: true, aksi: function () { hapusPesan([row.dataset.pesanId]); } },
                { label: 'Pilih', ikon: IKON_CEKLIS, aksi: function () { pilih(row); } },
            ]);
        }

        // ---------- Event ----------
        // Klik: panah di bubble membuka menu; saat mode pilih, klik bubble = pilih/lepas
        chatBox.addEventListener('click', function (e) {
            if (Date.now() < abaikanKlikSampai) return;

            const chev = e.target.closest('.dc-chev');
            if (chev) {
                const row = barisDari(chev);
                if (!bisaHapus(row)) return;
                const r = chev.getBoundingClientRect();
                menuPesan(row, r.left - 150, r.bottom + 4);
                return;
            }

            if (selMode) {
                const row = barisDari(e.target);
                if (bisaHapus(row)) toggle(row);
            }
        });

        // Klik kanan di desktop
        chatBox.addEventListener('contextmenu', function (e) {
            const row = barisDari(e.target);
            if (!bisaHapus(row)) return;
            e.preventDefault();
            if (Date.now() < sentuhanSampai) return; // di HP, tekan-lama ditangani touchstart
            if (selMode) { toggle(row); return; }
            menuPesan(row, e.clientX, e.clientY);
        });

        // Tekan lama di HP: langsung masuk mode pilih (seperti WhatsApp)
        chatBox.addEventListener('touchstart', function (e) {
            sentuhanSampai = Date.now() + 1500;
            if (selMode) return;
            const row = barisDari(e.target);
            if (!bisaHapus(row) || e.target.closest('.dc-chev')) return;

            const t = e.touches[0];
            titikAwal = { x: t.clientX, y: t.clientY };
            clearTimeout(timerTekan);
            timerTekan = setTimeout(function () {
                abaikanKlikSampai = Date.now() + 700;
                if (navigator.vibrate) navigator.vibrate(15);
                pilih(row);
            }, 420);
        }, { passive: true });

        chatBox.addEventListener('touchmove', function (e) {
            if (!titikAwal) return;
            const t = e.touches[0];
            if (Math.abs(t.clientX - titikAwal.x) > 10 || Math.abs(t.clientY - titikAwal.y) > 10) {
                clearTimeout(timerTekan);
            }
        }, { passive: true });

        ['touchend', 'touchcancel'].forEach(function (nama) {
            chatBox.addEventListener(nama, function () {
                clearTimeout(timerTekan);
                titikAwal = null;
                sentuhanSampai = Date.now() + 1500;
            }, { passive: true });
        });

        // Bar pilihan
        bar.addEventListener('click', function (e) {
            const tombol = e.target.closest('[data-aksi]');
            if (!tombol) return;
            if (tombol.dataset.aksi === 'batal') batalPilih();
            if (tombol.dataset.aksi === 'hapus' && selected.size > 0) hapusPesan(Array.from(selected));
        });

        // Titik tiga di header: hapus semua
        if (opt.tombolMenu) {
            opt.tombolMenu.addEventListener('click', function (e) {
                e.stopPropagation();
                const r = opt.tombolMenu.getBoundingClientRect();
                bukaMenu(r.right - 200, r.bottom + 6, [
                    { label: isGuru ? 'Hapus semua pesan' : 'Hapus semua pesan saya', ikon: IKON_SAMPAH, merah: true, aksi: hapusSemua },
                ]);
            });
        }

        // Esc membatalkan mode pilih
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && selMode && !overlay.classList.contains('dc-on') && !menuAktif) batalPilih();
        });
    };
</script>
@endonce

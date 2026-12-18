{{--
  Card konfirmasi saat siswa mau keluar di tengah game.
  Cara pakai di halaman game:
      @include('partials.keluar-game')            (di dalam @section('content'))
      KeluarGame.pasang({ aktif: () => game sedang berjalan });
  Yang dicegat: klik link, kirim form (mis. logout), dan tombol Back browser.
  Refresh/tutup tab hanya bisa memakai dialog bawaan browser (tidak bisa diganti card).
--}}
<style>
.kg-back{position:fixed;inset:0;z-index:10050;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgba(15,23,42,.65);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px)}
.kg-back[hidden]{display:none}
.kg-card{width:100%;max-width:22rem;background:#fff;color:#0f172a;border-radius:1.5rem;padding:1.75rem 1.5rem 1.5rem;text-align:center;box-shadow:0 25px 60px rgba(0,0,0,.45);animation:kgMuncul .22s cubic-bezier(.3,1.4,.5,1) both;font-family:inherit}
.kg-ikon{width:3.5rem;height:3.5rem;margin:0 auto .75rem;border-radius:999px;background:#ffe4e6;display:flex;align-items:center;justify-content:center;font-size:1.75rem}
.kg-judul{font-size:1.2rem;font-weight:800;line-height:1.3}
.kg-isi{margin-top:.4rem;font-size:.875rem;line-height:1.5;color:#475569}
.kg-aksi{display:flex;flex-direction:column;gap:.6rem;margin-top:1.25rem}
.kg-btn{width:100%;padding:.8rem 1rem;border-radius:.9rem;font-weight:800;font-size:.9rem;cursor:pointer;border:2px solid transparent;transition:filter .15s,background .15s}
.kg-lanjut{background:linear-gradient(135deg,#6366f1,#a21caf);color:#fff}
.kg-lanjut:hover{filter:brightness(1.1)}
.kg-keluar{background:#fff;color:#be123c;border-color:#fecdd3}
.kg-keluar:hover{background:#fff1f2}
.kg-btn:focus-visible{outline:3px solid #818cf8;outline-offset:2px}
@keyframes kgMuncul{from{opacity:0;transform:translateY(12px) scale(.92)}to{opacity:1;transform:none}}
@media (prefers-reduced-motion:reduce){.kg-card{animation:none}}
</style>

<div id="kg-back" class="kg-back" hidden>
  <div class="kg-card" role="alertdialog" aria-modal="true" aria-labelledby="kg-judul" aria-describedby="kg-isi">
    <div class="kg-ikon" aria-hidden="true">🚪</div>
    <p id="kg-judul" class="kg-judul">Keluar dari permainan?</p>
    <p id="kg-isi" class="kg-isi">Kemajuan ronde ini akan hilang kalau kamu keluar sekarang.</p>
    <div class="kg-aksi">
      <button type="button" id="kg-lanjut" class="kg-btn kg-lanjut">Lanjut main</button>
      <button type="button" id="kg-keluar" class="kg-btn kg-keluar">Keluar</button>
    </div>
  </div>
</div>

<script>
window.KeluarGame = (function () {
  const back = document.getElementById('kg-back');
  const btnLanjut = document.getElementById('kg-lanjut');
  const btnKeluar = document.getElementById('kg-keluar');
  let aktif = () => false, izin = false, terbuka = false, aksi = null, fokusAwal = null, terpasang = false;

  function tampil(onKeluar) {
    if (terbuka) return;
    terbuka = true; aksi = onKeluar; fokusAwal = document.activeElement;
    back.hidden = false;
    btnLanjut.focus();
  }
  function tutup() {
    terbuka = false; aksi = null; back.hidden = true;
    try { fokusAwal && fokusAwal.focus && fokusAwal.focus(); } catch (e) {}
  }

  btnLanjut.addEventListener('click', tutup);
  btnKeluar.addEventListener('click', () => {
    const f = aksi;
    izin = true; terbuka = false; back.hidden = true;
    if (f) f();
  });
  back.addEventListener('click', e => { if (e.target === back) tutup(); });
  document.addEventListener('keydown', e => {
    if (!terbuka) return;
    if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); tutup(); }
    else if (e.key === 'Tab') { // fokus tetap di dalam card
      e.preventDefault();
      (document.activeElement === btnLanjut ? btnKeluar : btnLanjut).focus();
    }
  }, true);

  function pasang(opsi) {
    aktif = (opsi && opsi.aktif) || aktif;
    if (terpasang) return;
    terpasang = true;

    // 1) Klik link (header game, sidebar, menu, dll.)
    document.addEventListener('click', e => {
      if (izin || terbuka || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      const a = e.target.closest && e.target.closest('a[href]');
      if (!a) return;
      const href = a.getAttribute('href') || '';
      if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(href) || a.target === '_blank' || a.hasAttribute('download')) return;
      if (!aktif()) return;
      e.preventDefault(); e.stopPropagation();
      tampil(() => { location.href = a.href; });
    }, true);

    // 2) Kirim form (mis. tombol Keluar akun di sidebar)
    document.addEventListener('submit', e => {
      if (izin || e.defaultPrevented || !aktif()) return;
      const f = e.target;
      if (!f || f.closest('#kg-back')) return;
      e.preventDefault(); e.stopPropagation();
      tampil(() => f.submit());
    }, true);

    // 3) Tombol Back browser/HP: tahan di halaman ini lalu tanya dulu
    history.pushState({kg: 1}, '', location.href);
    window.addEventListener('popstate', () => {
      if (izin) return;
      if (aktif()) {
        history.pushState({kg: 1}, '', location.href);
        tampil(() => history.go(-2));
      } else {
        history.back(); // game tidak berjalan: Back berjalan normal
      }
    });

    // 4) Refresh / tutup tab: hanya bisa dialog bawaan browser
    window.addEventListener('beforeunload', e => {
      if (izin || !aktif()) return;
      e.preventDefault(); e.returnValue = '';
    });
  }

  return { pasang, tampil };
})();
</script>

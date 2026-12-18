<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pengampu;
use App\Models\SimulasiAi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

// Simulasi buatan guru: guru membuat kode simulasi (HTML) di chat AI favoritnya,
// menempelkannya di sini, mencoba, lalu menerbitkannya ke kelas + mapel.
// Tidak ada API key: web ini tidak memanggil AI sama sekali.
class SimulasiAiController extends Controller
{
    // =====================================================
    // GURU
    // =====================================================

    public function guruIndex()
    {
        $daftar = SimulasiAi::with(['pengampu.kelas', 'pengampu.mapel'])
            ->where('guru_id', Auth::id())
            ->latest()
            ->get();

        return view('guru.simulasi-ai.index', compact('daftar'));
    }

    public function guruCreate()
    {
        $pengampuList = $this->pengampuGuru();

        return view('guru.simulasi-ai.create', compact('pengampuList'));
    }

    public function guruStore(Request $request)
    {
        $v = $request->validate([
            'pengampu_id' => 'required|integer',
            'judul' => 'required|string|max:120',
            'catatan' => 'nullable|string|max:3000',
            'materi_teks' => 'nullable|string|max:20000',
            'html' => 'required|string|max:400000',
        ], [
            'pengampu_id.required' => 'Pilih kelas dan mata pelajarannya dulu.',
            'judul.required' => 'Isi judul simulasinya.',
            'html.required' => 'Tempel kode simulasinya dulu.',
            'html.max' => 'Kodenya terlalu panjang (maksimal sekitar 400.000 karakter).',
        ]);

        $pengampu = Pengampu::where('guru_id', Auth::id())->findOrFail($v['pengampu_id']);

        $simulasi = SimulasiAi::create([
            'guru_id' => Auth::id(),
            'pengampu_id' => $pengampu->id,
            'judul' => $v['judul'],
            'prompt' => $v['catatan'] ?? '',
            'materi_teks' => $v['materi_teks'] ?? null,
            'html' => $this->rapikanHtml($v['html']),
            'riwayat' => [],
            'status' => 'draft',
        ]);

        return redirect()->route('guru.simulasi-ai.show', $simulasi)
            ->with('success', 'Simulasi tersimpan sebagai draft. Coba dulu di bawah, lalu terbitkan kalau sudah pas.');
    }

    public function guruShow(SimulasiAi $simulasi)
    {
        $this->pastikanMilikGuru($simulasi);
        $simulasi->load(['pengampu.kelas', 'pengampu.mapel']);

        return view('guru.simulasi-ai.show', compact('simulasi'));
    }

    // Isi simulasi mentah untuk iframe (pratinjau guru)
    public function guruTampil(SimulasiAi $simulasi)
    {
        $this->pastikanMilikGuru($simulasi);

        return $this->tampilkan($simulasi);
    }

    // Ganti judul dan/atau kode simulasi
    public function guruUpdate(Request $request, SimulasiAi $simulasi)
    {
        $this->pastikanMilikGuru($simulasi);

        $v = $request->validate([
            'judul' => 'required|string|max:120',
            'materi_teks' => 'nullable|string|max:20000',
            'html' => 'required|string|max:400000',
        ], [
            'judul.required' => 'Judul tidak boleh kosong.',
            'html.required' => 'Kode simulasi tidak boleh kosong.',
            'html.max' => 'Kodenya terlalu panjang (maksimal sekitar 400.000 karakter).',
        ]);

        $simulasi->update([
            'judul' => $v['judul'],
            'materi_teks' => $v['materi_teks'] ?? null,
            'html' => $this->rapikanHtml($v['html']),
        ]);

        return redirect()->route('guru.simulasi-ai.show', $simulasi)
            ->with('success', 'Simulasi diperbarui.');
    }

    public function guruTerbitkan(SimulasiAi $simulasi)
    {
        $this->pastikanMilikGuru($simulasi);
        abort_unless($simulasi->html, 422);

        $baru = $simulasi->status === 'publish' ? 'draft' : 'publish';
        $simulasi->update(['status' => $baru]);

        if ($baru === 'publish') {
            $this->notifikasiSimulasiBaru($simulasi);
        } else {
            $this->hapusNotifikasi($simulasi);
        }

        return back()->with('success', $baru === 'publish'
            ? 'Simulasi diterbitkan. Siswa di kelas ini sudah mendapat notifikasi.'
            : 'Simulasi ditarik kembali jadi draft. Siswa tidak bisa melihatnya lagi.');
    }

    public function guruHapus(SimulasiAi $simulasi)
    {
        $this->pastikanMilikGuru($simulasi);
        $this->hapusNotifikasi($simulasi);
        $simulasi->delete();

        return redirect()->route('guru.simulasi-ai.index')->with('success', 'Simulasi dihapus.');
    }

    // =====================================================
    // SISWA
    // =====================================================

    public function siswaIndex()
    {
        $daftar = SimulasiAi::publish()
            ->with(['pengampu.mapel', 'guru'])
            ->whereHas('pengampu', fn ($q) => $q->where('kelas_id', Auth::user()->kelas_id))
            ->latest()
            ->get();

        return view('siswa.simulasi-ai.index', compact('daftar'));
    }

    public function siswaShow(SimulasiAi $simulasi)
    {
        $this->pastikanBisaDibukaSiswa($simulasi);
        $simulasi->load(['pengampu.mapel', 'guru']);

        return view('siswa.simulasi-ai.show', compact('simulasi'));
    }

    public function siswaTampil(SimulasiAi $simulasi)
    {
        $this->pastikanBisaDibukaSiswa($simulasi);

        return $this->tampilkan($simulasi);
    }

    // =====================================================
    // PRIVAT
    // =====================================================

    // Kirim notifikasi ke semua siswa di kelas tujuan simulasi
    private function notifikasiSimulasiBaru(SimulasiAi $simulasi): void
    {
        $simulasi->loadMissing('pengampu.mapel');

        if (! $simulasi->pengampu) {
            return;
        }

        // Bersihkan notifikasi lama supaya tidak dobel
        $this->hapusNotifikasi($simulasi);

        $siswaIds = User::where('kelas_id', $simulasi->pengampu->kelas_id)
            ->where('role', 'siswa')
            ->pluck('id');

        $mapel = $simulasi->pengampu->mapel?->nama_mapel;

        Notifikasi::kirimKeBanyak(
            $siswaIds,
            'Simulasi baru: ' . $simulasi->judul,
            Auth::user()->name . ' mengirim simulasi "' . $simulasi->judul . '"' . ($mapel ? ' untuk mapel ' . $mapel : '') . '.',
            $this->urlSiswa($simulasi),
            'simulasi_baru'
        );
    }

    // Dipakai saat simulasi ditarik/dihapus, agar siswa tidak membuka tautan mati
    private function hapusNotifikasi(SimulasiAi $simulasi): void
    {
        Notifikasi::where('tipe', 'simulasi_baru')
            ->where('url', $this->urlSiswa($simulasi))
            ->delete();
    }

    // URL relatif, supaya tetap cocok walau web dibuka lewat localhost atau IP
    private function urlSiswa(SimulasiAi $simulasi): string
    {
        return route('siswa.simulasi-guru.show', $simulasi, false);
    }

    private function pengampuGuru()
    {
        return Pengampu::with(['kelas', 'mapel'])
            ->where('guru_id', Auth::id())
            ->get();
    }

    private function pastikanMilikGuru(SimulasiAi $simulasi): void
    {
        abort_unless($simulasi->guru_id === Auth::id(), 403);
    }

    private function pastikanBisaDibukaSiswa(SimulasiAi $simulasi): void
    {
        $simulasi->loadMissing('pengampu');

        abort_unless(
            $simulasi->status === 'publish'
                && $simulasi->pengampu
                && $simulasi->pengampu->kelas_id === Auth::user()->kelas_id,
            403,
            'Simulasi ini tidak tersedia untuk kelasmu.'
        );
    }

    /**
     * Kode tempelan dari chat AI sering datang dengan pagar markdown (```html)
     * atau hanya potongan tanpa <html>. Rapikan supaya selalu jadi satu halaman utuh.
     */
    private function rapikanHtml(string $kode): string
    {
        $kode = trim($kode);

        if (str_starts_with($kode, '```')) {
            $kode = preg_replace('/^```[a-zA-Z]*\s*/', '', $kode);
            $kode = preg_replace('/\s*```\s*$/', '', $kode);
        }

        if (! str_contains($kode, '<')) {
            throw ValidationException::withMessages([
                'html' => 'Yang ditempel sepertinya bukan kode HTML. Salin seluruh kode dari AI, mulai dari <!DOCTYPE html>.',
            ]);
        }

        if (stripos($kode, '<html') === false) {
            $kode = "<!DOCTYPE html>\n<html lang=\"id\">\n<head>\n<meta charset=\"UTF-8\">\n"
                . "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n</head>\n<body>\n"
                . $kode . "\n</body>\n</html>";
        }

        return $kode;
    }

    /**
     * Kirim HTML simulasi apa adanya, tapi dikurung CSP + sandbox:
     * - sandbox allow-scripts tanpa allow-same-origin => dokumen punya "origin kosong",
     *   jadi tidak bisa membaca cookie/sesi atau memanggil halaman aplikasi.
     * - default-src 'none' + connect-src 'none' => tidak bisa memuat atau mengirim data ke luar.
     */
    private function tampilkan(SimulasiAi $simulasi)
    {
        return response($this->sisipkanTataLetak($simulasi->html ?: '<p>Simulasi belum punya isi.</p>'), 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Security-Policy' => "sandbox allow-scripts; default-src 'none'; script-src 'unsafe-inline'; "
                . "style-src 'unsafe-inline'; img-src data: blob:; font-src data:; media-src data: blob:; "
                . "connect-src 'none'; form-action 'none'; base-uri 'none'",
            'Referrer-Policy' => 'no-referrer',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store',
        ]);
    }

    /**
     * Sisipkan skrip tata letak otomatis ke simulasi: gambar di kiri, pengaturan
     * (slider/tombol) di kanan, supaya siswa bisa mengubah pengaturan sambil melihat
     * perubahannya tanpa scroll. Di HP gambar menempel di atas selama slider digeser.
     * Simulasi yang tidak cocok (tanpa slider/gambar, atau sudah berdampingan) dibiarkan.
     */
    private function sisipkanTataLetak(string $html): string
    {
        $tambahan = <<<'HTML'
<style id="sh-tata-letak-css">
.sh-lab{display:block}
@media(min-width:640px){
.sh-lab{display:grid!important;grid-template-columns:minmax(0,1fr) clamp(240px,34%,340px);gap:14px;align-items:start}
.sh-lab>.sh-lab-scene{grid-column:1;grid-row:1;margin:0!important;position:sticky!important;top:10px;box-sizing:border-box}
.sh-lab>.sh-lab-ctrl{grid-column:2;grid-row:1;margin:0!important;position:sticky;top:10px;max-height:calc(100vh - 20px);overflow-y:auto;box-sizing:border-box}
.sh-lab-ctrl .sh-satu{grid-template-columns:1fr!important}
}
@media(max-width:639px){
.sh-lab>.sh-lab-scene.sh-nempel{position:sticky;top:0;z-index:50;box-shadow:0 6px 14px rgba(15,23,42,.18)}
}
html.sh-layar-penuh .sh-lebar{max-width:none!important}
@media(min-width:640px){html.sh-layar-penuh .sh-lab{grid-template-columns:minmax(0,1fr) clamp(300px,30%,440px)}}
</style>
<script id="sh-tata-letak-js">
/* Tata letak otomatis: gambar simulasi di kiri, pengaturan (slider/tombol) di kanan.
   Di HP gambar menempel di atas selama pengaturan digeser. Dilewati bila tidak cocok. */
(function(){
/* Mode layar penuh: halaman induk mengirim sinyal; lepas batas lebar (max-width) wadah utama */
window.addEventListener('message',function(e){
  try{
    if(e.source!==window.parent)return;
    var d=e.data;if(!d||typeof d!=='object'||!('shLayarPenuh' in d))return;
    var on=!!d.shLayarPenuh,root=document.documentElement;
    root.classList.toggle('sh-layar-penuh',on);
    [].slice.call(document.querySelectorAll('.sh-lebar')).forEach(function(el){el.classList.remove('sh-lebar');});
    if(on){
      [root,document.body].concat([].slice.call(document.body.querySelectorAll('*'))).forEach(function(el){
        var m=getComputedStyle(el).maxWidth;
        if(m&&m!=='none'&&m.slice(-2)==='px'&&parseFloat(m)>=800)el.classList.add('sh-lebar');
      });
    }
    setTimeout(function(){window.dispatchEvent(new Event('resize'));},50);
  }catch(x){}
});
})();
(function(){
function jalan(){
  try{
    if(document.querySelector('.lab,.sh-lab'))return;
    var rng=document.querySelector('input[type=range]');
    if(!rng)return;
    var scene=null,best=0;
    [].slice.call(document.querySelectorAll('canvas,svg')).forEach(function(e){
      if(e.parentNode&&e.parentNode.closest&&e.parentNode.closest('svg'))return;
      var r=e.getBoundingClientRect(),a=r.width*r.height;
      if(r.width>=280&&r.height>=140&&a>best){best=a;scene=e;}
    });
    if(!scene||scene.contains(rng))return;
    var rs=scene.getBoundingClientRect(),rr=rng.getBoundingClientRect();
    if(rr.left>=rs.right-5||rr.right<=rs.left+5)return;      // sudah berdampingan
    var lca=scene;
    while(lca&&!lca.contains(rng))lca=lca.parentElement;
    if(!lca)return;
    var sb=scene;while(sb.parentElement!==lca)sb=sb.parentElement;
    var cb=rng;while(cb.parentElement!==lca)cb=cb.parentElement;
    if(sb===cb)return;
    var w=document.createElement('div');w.className='sh-lab';
    var first=(sb.compareDocumentPosition(cb)&4)?sb:cb;
    lca.insertBefore(w,first);
    w.appendChild(sb);w.appendChild(cb);
    sb.classList.add('sh-lab-scene');cb.classList.add('sh-lab-ctrl');
    var bg=getComputedStyle(sb).backgroundColor;
    if(!bg||bg==='transparent'||bg==='rgba(0, 0, 0, 0)'){
      var b2=getComputedStyle(document.body).backgroundColor;
      sb.style.backgroundColor=(b2&&b2!=='rgba(0, 0, 0, 0)'&&b2!=='transparent')?b2:'#fff';
    }
    [cb].concat([].slice.call(cb.querySelectorAll('*'))).forEach(function(e){
      var d=getComputedStyle(e);
      if(d.display==='grid'&&d.gridTemplateColumns.split(' ').length>1)e.classList.add('sh-satu');
    });
    function atur(){sb.classList.toggle('sh-nempel',sb.getBoundingClientRect().height<=window.innerHeight*0.55);}
    /* Kecilkan gambar supaya seluruh kartunya muat setinggi layar */
    function pas(){
      scene.style.removeProperty('max-width');
      if(window.innerWidth<640)return;
      var g=scene.getBoundingClientRect();
      if(!g.height)return;
      var sisa=window.innerHeight-20-(sb.getBoundingClientRect().height-g.height);
      var tinggi=Math.max(220,sisa);
      if(g.height>tinggi){
        scene.style.setProperty('max-width',Math.floor(tinggi*g.width/g.height)+'px','important');
        scene.style.marginLeft=scene.style.marginRight='auto';
      }
    }
    atur();pas();
    window.addEventListener('resize',function(){pas();atur();});
    if(window.ResizeObserver)new ResizeObserver(atur).observe(sb);
    setTimeout(function(){window.dispatchEvent(new Event('resize'));},50);
  }catch(x){}
}
if(document.readyState==='complete')jalan();else window.addEventListener('load',jalan);
/* Coba lagi kalau saat dimuat pratinjaunya masih tersembunyi/terlalu kecil */
window.addEventListener('resize',jalan);
/* Saat masuk layar penuh, langsung geser ke bagian gambar + pengaturan */
window.addEventListener('message',function(e){
  if(e.source!==window.parent||!e.data||e.data.shLayarPenuh!==true)return;
  setTimeout(function(){
    jalan();
    window.dispatchEvent(new Event('resize'));
    var w=document.querySelector('.sh-lab');
    if(w)w.scrollIntoView({block:'start'});
  },400);
});
})();
(function(){
/* Tulisan lebih besar dan jelas: huruf kecil (di bawah 14px) dinaikkan, warna yang kontrasnya
   rendah digelapkan/diterangkan. Teks di atas gambar/gradasi/posisi absolut tidak disentuh. */
function warna(t){var m=t&&t.match(/rgba?\(([^)]+)\)/);if(!m)return null;var p=m[1].split(/[ ,\/]+/).filter(Boolean).map(parseFloat);return {r:p[0],g:p[1],b:p[2],a:p.length>3?p[3]:1};}
function lum(c){var a=c.map(function(v){v/=255;return v<=0.03928?v/12.92:Math.pow((v+0.055)/1.055,2.4);});return 0.2126*a[0]+0.7152*a[1]+0.0722*a[2];}
function rasio(a,b){var x=Math.max(a,b),y=Math.min(a,b);return (x+0.05)/(y+0.05);}
function latar(el){
  var lap=[];
  for(var e=el;e&&e.nodeType===1;e=e.parentElement){
    var cs=getComputedStyle(e);
    if(cs.position==='absolute'||cs.position==='fixed')return null;
    if(cs.backgroundImage&&cs.backgroundImage!=='none')return null;
    var c=warna(cs.backgroundColor);
    if(c&&c.a>0){lap.push(c);if(c.a>=0.99)break;}
  }
  var base=[255,255,255];
  for(var i=lap.length-1;i>=0;i--){var c=lap[i];base=[c.r*c.a+base[0]*(1-c.a),c.g*c.a+base[1]*(1-c.a),c.b*c.a+base[2]*(1-c.a)];}
  return base;
}
function olah(el){
  try{
    el._shT=1;
    var cs=getComputedStyle(el),fs=parseFloat(cs.fontSize);
    if(fs<14)el.style.setProperty('font-size',Math.max(14,Math.min(16,Math.round(fs*1.25)))+'px','important');
    var fg=warna(cs.color),bg=latar(el);
    if(!fg||fg.a<0.5||!bg)return;
    var Lb=lum(bg),Lf=lum([fg.r,fg.g,fg.b]);
    if(rasio(Lb,Lf)>=4.5)return;
    var tuju=Lb>0.179?[0,0,0]:[255,255,255];
    for(var t=0.1;t<=1.001;t+=0.1){
      var m=[fg.r,fg.g,fg.b].map(function(v,k){return Math.round(v*(1-t)+tuju[k]*t);});
      if(rasio(Lb,lum(m))>=5.5||t>=1){el.style.setProperty('color','rgb('+m.join(',')+')','important');break;}
    }
  }catch(x){}
}
function sapu(){
  var semua=document.body?document.body.querySelectorAll('*'):[];
  for(var i=0;i<semua.length;i++){
    var el=semua[i];
    if(el._shT)continue;
    var tag=el.tagName;
    if(tag==='SCRIPT'||tag==='STYLE'||tag==='CANVAS'||tag==='NOSCRIPT'||el.closest('svg'))continue;
    var ada=/^(INPUT|TEXTAREA|SELECT)$/.test(tag)&&el.type!=='range'&&el.type!=='checkbox'&&el.type!=='radio';
    if(!ada)for(var c=el.firstChild;c;c=c.nextSibling){if(c.nodeType===3&&c.nodeValue.trim()){ada=true;break;}}
    if(ada)olah(el);
  }
}
function mulai(){
  sapu();
  var tunda=null;
  try{new MutationObserver(function(){clearTimeout(tunda);tunda=setTimeout(sapu,150);}).observe(document.body,{childList:true,subtree:true,characterData:true});}catch(x){}
}
if(document.readyState==='complete')mulai();else window.addEventListener('load',mulai);
})();
</script>
HTML;

        $pos = strripos($html, '</body>');

        return $pos === false
            ? $html . $tambahan
            : substr($html, 0, $pos) . $tambahan . substr($html, $pos);
    }
}
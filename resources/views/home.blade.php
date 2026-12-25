<!DOCTYPE html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Saku — Unduh YouTube ke MP3 & MP4</title>
<style>
*{box-sizing:border-box}
:root{--ink:#201e1b;--muted:#696762;--line:#e6e3dd;--hot:#ed4927}
body{margin:0;background:#faf9f6;color:var(--ink);font:15px/1.5 Arial,sans-serif;min-height:100svh;display:flex;flex-direction:column}
button,input,select{font:inherit;color:inherit;border:0;background:none;min-width:0}
button,select{cursor:pointer}button{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:600;padding:0}
button:disabled{cursor:wait;opacity:.7}button:hover{filter:brightness(.94)}
svg{width:19px;height:19px;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;fill:none;flex:none}
header,footer{width:min(1120px,90%);margin:auto;display:flex;align-items:center;justify-content:space-between}
header{height:94px;margin-top:0;margin-bottom:0}
strong{display:flex;align-items:center;gap:10px;font-size:28px;letter-spacing:-1.5px}
strong svg{background:var(--hot);color:white;width:36px;height:36px;padding:5px;border-radius:12px;stroke-width:2.5}
nav{display:flex;gap:26px;font-size:14px}
nav button:hover{color:var(--hot)}
main{text-align:center;margin:auto 0;padding:58px 0 88px;position:relative;overflow:hidden}
h1{font-size:clamp(44px,5.3vw,76px);letter-spacing:-.067em;line-height:1.08;margin:0 0 16px}
h1 span{color:var(--hot)}
p{color:var(--muted);margin:0}
main>p{font-size:17px}
form{width:min(620px,92%);margin:40px auto 22px;background:white;border-radius:26px;border:1px solid var(--line);box-shadow:0 18px 40px -20px #50351c26,0 3px 5px #50351c06;padding:28px;text-align:left;position:relative}
label,legend{font-weight:bold;font-size:14px;display:block;margin-bottom:9px;padding:0}
.box,select,.choice{display:flex;align-items:center;border:1px solid #dbd9d4;border-radius:13px;height:56px;padding:0 15px;gap:10px;background:white}
.box{color:var(--muted);padding-right:9px}
.box:focus-within,select:focus-visible,.choice:focus-within{outline:2px solid #ffb6a4}
input[type=text]{flex:1;outline:none;color:var(--ink);padding:0}
#paste{background:#f4f2ef;color:var(--ink);font-size:13px;padding:9px 12px;border-radius:9px}
.row{display:grid;grid-template-columns:1.55fr 1fr;gap:18px;margin:22px 0 26px}
fieldset{border:0;margin:0;padding:0;min-width:0}
.choice{padding:4px;gap:4px;height:52px}
.choice label{margin:0;display:flex;flex:1;justify-content:center;align-items:center;gap:8px;height:100%;cursor:pointer;border-radius:9px;position:relative;color:var(--muted)}
.choice input{position:absolute;opacity:0}
.choice label:has(:checked){background:#fff0eb;color:#d63a19}
select{height:52px;width:100%;appearance:none;font-weight:600;position:relative;z-index:1;background:transparent}
.quality{position:relative}.quality svg{position:absolute;right:14px;bottom:16px}
.primary{background:var(--hot);color:white;height:56px;border-radius:13px;font-size:17px;width:100%;box-shadow:inset 0 -2px #bd321833}
small{display:flex;align-items:center;justify-content:center;gap:6px;color:var(--muted);padding:0 18px}
small svg,#paste svg{width:16px;height:16px}
footer{border-top:1px solid var(--line);padding:23px 0;color:var(--muted);font-size:13px;margin-bottom:0;margin-top:0}
.wave{display:flex;gap:6px;align-items:center;position:absolute;top:53%;transform:translateY(-50%);width:calc(50% - 335px);z-index:-1;mask-image:linear-gradient(90deg,black,transparent)}
.wave.right{right:0;transform:translateY(-50%) scaleX(-1)}
.wave i{background:#ff6942;width:7px;min-height:5px;border-radius:8px}
dialog{width:min(440px,92%);border:none;border-radius:22px;padding:26px;color:inherit}
dialog::backdrop{background:#201e1b59}
dialog button{float:right;padding:4px}
h2{margin:0 0 18px;letter-spacing:-1px}
dialog p{margin:12px 0}
#status:not(:empty){margin-top:14px;text-align:center;font-size:14px}
#status.error{color:#b7321a}
.busy svg{animation:spin 1s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
@media(max-width:650px){
 header{height:76px}nav{gap:14px;font-size:13px}nav svg{display:none}strong{font-size:23px}
 main{padding:36px 0 54px}h1 span{display:block}h1{font-size:48px}
 main>p{max-width:300px;margin:auto;font-size:15px}form{padding:18px;margin-top:28px;border-radius:20px}
 .row{grid-template-columns:1fr;gap:16px;margin:18px 0}
 input[type=text]{font-size:16px}#paste svg{display:none}.box{gap:6px;padding-left:10px}
 small{font-size:12px}footer{font-size:12px}
}
</style>
<header><strong><svg viewBox="0 0 24 24"><path d="M12 3v12m-5-5 5 5 5-5M4 17v1q0 3 3 3h10q3 0 3-3v-1"/></svg>Saku</strong>
<nav><button data-open="guide"><i data-icon="help"></i>Cara pakai</button><button data-open="faq"><i data-icon="info"></i>FAQ</button></nav></header>
<main>
<div class="wave"></div><div class="wave right"></div>
<h1>YouTube ke <span>MP3 &amp; MP4</span></h1>
<p>Tempel tautan, pilih format, lalu unduh ke perangkatmu.</p>
<form id="converter">
@csrf
<label for="link">Tautan YouTube</label>
<div class="box"><i data-icon="link"></i><input id="link" type="text" name="link" inputmode="url" autocomplete="off" maxlength="2048" required placeholder="https://youtu.be/…"><button id="paste" type="button"><i data-icon="copy"></i>Tempel</button></div>
<div class="row">
<fieldset><legend>Format</legend><div class="choice">
<label><input type="radio" name="format" value="mp3" checked><i data-icon="note"></i>MP3</label>
<label><input type="radio" name="format" value="mp4"><i data-icon="video"></i>MP4</label></div></fieldset>
<div class="quality"><label for="quality">Kualitas</label><select id="quality" name="quality"></select><i data-icon="down"></i></div>
</div>
<button class="primary" id="submitBtn"><i data-icon="save"></i>Unduh MP3</button>
<p role="status" id="status"></p>
</form>
<small><i data-icon="shield"></i>Unduh hanya konten milikmu atau yang kamu punya izin untuk unduh.</small>
</main>
<footer>© {{ date('Y') }} Saku<button data-open="privacy">Privasi</button></footer>
<dialog id="guide"><button aria-label="Tutup">✕</button><h2>Cara pakai</h2><p>1. Salin tautan dari menu Bagikan di YouTube atau Shorts.</p><p>2. Tempel tautan, lalu pilih MP3 untuk audio atau MP4 untuk video dengan suara.</p><p>3. Pilih kualitas dan tekan Unduh. Biarkan halaman terbuka sampai browser menerima file.</p></dialog>
<dialog id="faq"><button aria-label="Tutup">✕</button><h2>Pertanyaan umum</h2><b>Apa batas unduhannya?</b><p>Satu video publik per tautan, maksimal 60 menit. Batas pengambilan setiap aliran media 500 MiB. Siaran langsung dan video yang membutuhkan login tidak didukung.</p><b>Bagaimana kualitas dipilih?</b><p>Resolusi MP4 adalah batas tinggi video. MP3 memakai bitrate pilihanmu. Kualitas akhir mengikuti sumber aslinya.</p><b>Kenapa unduhan gagal?</b><p>Coba tautan publik lain atau kualitas lain. Jika YouTube membatasi akses, lihat log Laravel dan perbarui yt-dlp.</p></dialog>
<dialog id="privacy"><button aria-label="Tutup">✕</button><h2>Privasi</h2><p>Server lokal mengambil video dari YouTube dan memprosesnya di komputer ini. File sementara dibersihkan setelah permintaan selesai.</p><p>Cookie sesi digunakan untuk memvalidasi formulir. Log kegagalan dapat memuat ID video.</p></dialog>
<script>
const paths={help:'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M9 9a3 3 0 1 1 4 3q-1 .5-1 2m0 3h.01',info:'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M12 11v6m0-10h.01',link:'M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-2 2M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l2-2',copy:'M9 5H5v16h14V5h-4M9 3h6v4H9z',note:'M9 18V5l12-2v13M9 18a3 3 0 1 1-6 0 3 3 0 1 1 6 0m12-2a3 3 0 1 1-6 0 3 3 0 1 1 6 0',video:'M3 6h12v12H3zM15 10l6-4v12l-6-4',down:'M6 9l6 6 6-6',save:'M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4',shield:'M12 2 3 6q0 12 9 16 9-4 9-16zM8 12l3 3 5-6',wait:'M21 12a9 9 0 1 1-9-9'}
const icon=k=>'<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'+paths[k]+'"/></svg>'
document.querySelectorAll('[data-icon]').forEach(e=>e.outerHTML=icon(e.dataset.icon))
document.querySelectorAll('[data-open]').forEach(e=>e.onclick=()=>document.getElementById(e.dataset.open).showModal())
document.querySelectorAll('dialog button').forEach(e=>e.onclick=()=>e.parentElement.close())
document.querySelectorAll('.wave').forEach((w,j)=>{
for(let i=0;i<31;i++){
const b=document.createElement('i')
b.style.height=(7+Math.pow(Math.sin(i*.26+.9+j),2)*(45+152*Math.pow(Math.sin(i*.81+j),2)))+'px'
w.append(b)
}})
const form=document.querySelector('form'), field=form.elements.link, button=document.querySelector('#submitBtn'), statusEl=document.querySelector('#status'), paste=document.querySelector('#paste')
function message(t,err=false){statusEl.textContent=t;statusEl.classList.toggle('error',err)}
function resetLabel(){button.innerHTML=icon('save')+'Unduh '+form.elements.format.value.toUpperCase()}
function options(){
const audio=form.elements.format.value==='mp3'
form.elements.quality.replaceChildren(...(audio?[128,192,320]:[360,720,1080]).map((q,i)=>new Option(q+(audio?' kbps':'p'),q,false,i===1)))
resetLabel();message('')
}
form.querySelectorAll('[type=radio]').forEach(e=>e.onchange=options)
options()
field.oninput=()=>{paste.innerHTML=field.value?'Hapus':icon('copy')+'Tempel';message('')}
paste.onclick=async()=>{
field.focus()
try{field.value=field.value?'':(await navigator.clipboard.readText()).trim();field.oninput()}
catch{message('Tempel manual dengan Ctrl+V atau tekan lama pada kolom tautan.',true)}
}
let pausedUntil=0
function cooldown(seconds,reason){
 pausedUntil=Date.now()+seconds*1000
 function tick(){
  const left=Math.ceil((pausedUntil-Date.now())/1000)
  if(left<=0){button.disabled=false;resetLabel();message('Jeda Saku selesai. YouTube mungkin masih membatasi akses.');return}
  button.disabled=true
  button.textContent='Jeda Saku · '+Math.floor(left/60)+':'+String(left%60).padStart(2,'0')
  message(reason,true)
  setTimeout(tick,1000)
 }
 tick()
}
form.onsubmit=async e=>{
e.preventDefault()
if(Date.now()<pausedUntil)return
const data=new FormData(form)
const lock=v=>Array.from(form.elements).forEach(el=>el.disabled=v)
lock(true);button.classList.add('busy');button.innerHTML=icon('wait')+'Memproses…'
message('Biarkan halaman ini terbuka sampai unduhan dimulai.')
try{
const res=await fetch('/download',{method:'POST',body:data,headers:{Accept:'application/json'}})
if(res.status===429){
 const data=await res.json().catch(()=>({}))
 const reason=data.code==='youtube_limited'?data.message:'Terlalu banyak permintaan ke Saku.'
 cooldown(Number(res.headers.get('Retry-After'))||60,reason)
 return
}
if(!res.ok)throw Error(({419:'Sesi berakhir. Muat ulang halaman.'})[res.status]||(res.status===422?(await res.json()).message:'Server gagal memproses unduhan.'))
if(!/^(audio|video)\//.test(res.headers.get('Content-Type')))throw Error('Buka halaman melalui server Laravel.')
const a=document.createElement('a')
a.href=URL.createObjectURL(await res.blob())
a.download=res.headers.get('Content-Disposition')?.match(/Saku-[\w-]+\.mp[34]/)?.[0]||'Saku.'+data.get('format')
a.click();setTimeout(()=>URL.revokeObjectURL(a.href),60000)
message('File siap. Periksa unduhan di browser kamu.')
}catch(err){message(err instanceof TypeError?'Koneksi terputus. Pastikan server Laravel aktif.':err.message,true)}
finally{lock(false);button.classList.remove('busy');if(Date.now()<pausedUntil)button.disabled=true;else resetLabel()}
}
</script>
</html>

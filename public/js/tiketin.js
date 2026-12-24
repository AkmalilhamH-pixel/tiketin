/* TIKETIN — JavaScript sisi klien (tema, pratinjau kursi, antrean, timer, QR) */
const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>[...r.querySelectorAll(s)];
const rp=n=>'Rp '+Math.round(n).toLocaleString('id-ID');
const toast=m=>{const t=$('#toast');if(!t)return;t.textContent=m;t.classList.add('on');clearTimeout(toast.h);toast.h=setTimeout(()=>t.classList.remove('on'),3200)};
window.FLASH&&toast(window.FLASH);

/* mode gelap / terang */
const paintTheme=()=>$$('#th').forEach(b=>b.textContent=document.documentElement.dataset.theme==='dark'?'☀':'☾');
paintTheme();$$('#th').forEach(b=>b.onclick=()=>{const t=document.documentElement.dataset.theme==='dark'?'light':'dark';document.documentElement.dataset.theme=t;localStorage.setItem('tk_theme',t);paintTheme()});

/* timer kunci kursi — server tetap yang menentukan; ini hanya tampilan */
$$('[data-exp]').forEach(el=>{const f=()=>{const l=+el.dataset.exp-Date.now();if(l<=0){toast('Waktu pembayaran habis. Kursi dilepas.');setTimeout(()=>location.href=el.dataset.after,1200);return clearInterval(h)}
  el.textContent=`Kursi terkunci ${String(Math.floor(l/60000)).padStart(2,'0')}:${String(Math.floor(l%60000/1000)).padStart(2,'0')}`;el.classList.toggle('low',l<120000)};f();const h=setInterval(f,1000)});

/* antrean War Tiket: tanya server tiap 2 detik */
const Q=$('#queue');if(Q){let first=null;const tick=async()=>{const r=await fetch(Q.dataset.url,{headers:{Accept:'application/json'}});if(!r.ok)return;const d=await r.json();
  if(d.state==='waiting'){first??=d.ahead;$('#qa').textContent=d.ahead.toLocaleString('id-ID');$('#qe').textContent=`± ${Math.floor(d.wait/60)} mnt ${d.wait%60} dtk`;$('#qb').style.width=Math.min(100,100-d.ahead/first*100)+'%'}
  else if(d.state==='ready'){clearInterval(h);$('#qa').textContent='0';$('#qe').textContent='Sekarang!';$('#qb').style.width='100%';$('#qs').textContent='Giliranmu!';setTimeout(()=>location.href=d.url,800)}
  else{clearInterval(h);toast(d.msg||'Antrean dibatalkan.');setTimeout(()=>location.href=d.url,1800)}};
 tick();const h=setInterval(tick,2000)}

/* metode pembayaran (simulasi) */
window.TK={payMethods(code){const V={bank:['BCA Virtual Account','8801 0812 8840 9211',['Buka aplikasi m-Banking atau ATM, lalu pilih <b>Transfer › Virtual Account</b>.','Masukkan nomor di atas dan pastikan penerima <b>TIKETIN EVENT</b>.','Periksa nominal, lalu selesaikan transaksi.','Klik <b>Saya Sudah Membayar</b> untuk menerbitkan e-tiket.']],
 ewallet:['E-Wallet (GoPay, OVO, Dana)','0812 8840 9211',['Buka aplikasi e-wallet pilihanmu.','Pilih <b>Bayar › Masukkan Nomor</b>.','Konfirmasi nominal dan masukkan PIN.','Klik <b>Saya Sudah Membayar</b>.']],qris:['QRIS Instan',code,['Buka aplikasi yang mendukung QRIS.','Pindai kode QR.','Konfirmasi nominal pembayaran.','Klik <b>Saya Sudah Membayar</b>.']]};
 const show=m=>{const v=V[m];$('#method').value=m;$$('#mt button').forEach(b=>b.classList.toggle('on',b.dataset.m===m));
  $('#mi').innerHTML=`<div class="row"><b>${v[0]}</b><span class="sp"></span><span class="pri sm" style="font-weight:600">Verifikasi Otomatis</span></div><div class="va"><div><span class="sm mut">Nomor Pembayaran</span><br><b>${v[1]}</b></div><button type="button" class="btn s" id="cp">Salin Nomor</button></div><b>Instruksi Pembayaran:</b><ol>${v[2].map(x=>`<li>${x}</li>`).join('')}</ol>`;
  $('#cp').onclick=()=>{navigator.clipboard?.writeText(v[1].replace(/ /g,''));toast('Nomor disalin')}};
 $$('#mt button').forEach(b=>b.onclick=()=>show(b.dataset.m));show('bank')}};

/* QR e-tiket — visual saja. Untuk QR yang bisa dipindai asli, pakai paket simplesoftwareio/simple-qrcode */
$$('[data-qr]').forEach(el=>{let h=2166136261;for(const c of el.dataset.qr)h=Math.imul(h^c.charCodeAt(0),16777619);const N=21,rnd=()=>(h=Math.imul(h^h>>>15,2246822507)>>>0)/4294967295;let r='';
 for(let y=0;y<N;y++)for(let x=0;x<N;x++){const fin=x<7&&y<7||x>13&&y<7||x<7&&y>13;let on;if(fin){const m=Math.max(Math.abs((x<7?x:x-14)-3),Math.abs((y<7?y:y-14)-3));on=m===3||m<=1}else on=rnd()>.5;if(on)r+=`<rect x="${x}" y="${y}" width="1" height="1"/>`}
 el.innerHTML=`<svg viewBox="-1 -1 ${N+2} ${N+2}" width="200" height="200" shape-rendering="crispEdges" fill="#25232b" style="background:#fff;padding:14px;border-radius:10px" role="img" aria-label="Kode QR tiket">${r}</svg>`});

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

/* pratinjau pandangan dari kursi: menyesuaikan baris (jarak) dan posisi kiri/kanan (sudut) */
const ZD=['Barisan terdepan, panggung mengisi hampir seluruh pandangan.','Pandangan lurus dan lega ke panggung. Ekspresi pemain masih terlihat jelas.','Panggung terlihat utuh dan tata suara paling seimbang.','Pandangan menyeluruh dari kejauhan, cocok untuk menikmati tata cahaya.'];
const stageView=(g,f)=>{const s=1-.68*g/11,w=420*s+60,h=130*s+30,cx=300-f*110*(.4+.6*s),x=cx-w/2,yb=238-g*2,hl=h*(1-f*.16),hr=h*(1+f*.16),ht=a=>hl+(hr-hl)*a,sx=a=>x+w*a,top=yb-Math.max(hl,hr);
 const heads=g<2?'':Array.from({length:Math.min(12,g+3)},(_,i)=>`<circle cx="${(i*53+g*37)%620-10}" cy="${275-(i%3)*9}" r="${14+g*1.4}" fill="#0a0612"/>`).join('');
 return `<svg viewBox="0 0 600 340" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Pratinjau pandangan dari kursi"><defs><linearGradient id="svg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#150d26"/><stop offset="1" stop-color="#3d2a58"/></linearGradient></defs><rect width="600" height="340" fill="url(#svg)"/>
 ${[.25,.5,.75].map(a=>`<polygon points="${sx(a)},0 ${sx(a)-30-g*3},${top+6} ${sx(a)+30+g*3},${top+6}" fill="#d6c2ff" opacity=".13"/>`).join('')}
 <polygon points="${x},${yb-hl} ${x+w},${yb-hr} ${x+w},${yb} ${x},${yb}" fill="#6b5683"/>
 <polygon points="${sx(.08)},${yb-ht(.08)*.9} ${sx(.92)},${yb-ht(.92)*.9} ${sx(.92)},${yb-ht(.92)*.38} ${sx(.08)},${yb-ht(.08)*.38}" fill="#9d83c4" opacity=".85"/>
 ${[.3,.5,.7].map(a=>`<circle cx="${sx(a)}" cy="${yb-ht(a)*.17}" r="${4+s*8}" fill="#f1d9a7"/>`).join('')}<rect x="0" y="${yb}" width="600" height="340" fill="#0f0a1a" opacity=".55"/>${heads}</svg>`};

/* denah kursi di halaman event */
if($('#pv')){
 const sel=new Map(),show=b=>{const g=+b.dataset.g,n=+b.dataset.n,c=+b.dataset.cols,f=(n-1)/(c-1)*2-1,pos=f<-.35?'kiri':f>.35?'kanan':'tengah';
  $('#sv').innerHTML=stageView(g,f);$('#sd').textContent=`Kursi ${b.dataset.label} • baris ${b.dataset.label[0]} • posisi ${pos} • sekitar ${Math.round(4+g*1.6)} m dari panggung. ${g>=2?'Kemungkinan ada kepala penonton di barisan depan. ':''}${ZD[+b.dataset.z]}`};
 const upd=()=>{let tot=0,per={};sel.forEach(v=>{tot+=v.price;per[v.tier]=(per[v.tier]||0)+1});
  $$('.tier[data-tier]').forEach(t=>{const c=$('.cnt',t),n=per[t.dataset.tier]||0;t.classList.toggle('sel',n>0);if(c)c.textContent=n?`${n} kursi`:'Pilih kursi'});
  $('#sl').textContent=sel.size?[...sel.values()].map(v=>v.label).join(', '):'Belum ada kursi dipilih';$('#st').textContent=rp(tot);
  const buy=$('#buy');if(buy)buy.disabled=!sel.size;$('#inputs').innerHTML=[...sel.keys()].map(id=>`<input type="hidden" name="seats[]" value="${id}">`).join('');
  $('#picked').innerHTML=sel.size?`Kursi dipilih: <b>${[...sel.values()].map(v=>v.label).join(', ')}</b>`:'Pilih hingga 6 kursi per transaksi.'};
 $('#sv').innerHTML=stageView(3,0);
 $$('.seat').forEach(b=>{b.onmouseenter=b.onfocus=()=>show(b);b.onclick=()=>{show(b);
  if(b.matches('.taken,.held'))return toast(`Kursi ${b.dataset.label} sudah tidak tersedia.`);
  if(sel.has(b.dataset.id)){sel.delete(b.dataset.id);b.classList.remove('sel')}
  else{if(sel.size>=6)return toast('Maksimal 6 kursi per transaksi.');sel.set(b.dataset.id,{label:b.dataset.label,price:+b.dataset.price,tier:b.dataset.tier});b.classList.add('sel')}upd()}});
 $$('.tier:not(.off)').forEach(t=>t.onclick=()=>{const b=$(`.seat[data-z="${t.dataset.z}"]`);if(b){show(b);b.scrollIntoView({block:'center',behavior:'smooth'})}});
 upd()}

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

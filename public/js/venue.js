/* TIKETIN — denah venue, pemilihan tiket (kuota & bernomor), dan pratinjau pandangan 3D sederhana.
   Memakai $, $$, rp, toast dari tiketin.js. */
(() => {
const V = window.VENUE, MAX = 6;
const T = Object.fromEntries(V.tiers.map(t => [t.id, t]));
const picked = new Map(), qty = {};   // kursi bernomor, dan jumlah tiket kuota per kategori
const cache = {};
let cur = null, section = '';
const num = n => n.toLocaleString('id-ID');
const count = () => picked.size + Object.values(qty).reduce((a, b) => a + b, 0);
const secOf = (t, s) => V.layout?.areas[t.area]?.[s] ?? Object.values(V.layout?.areas[t.area] ?? {})[0];

/* ---------- ringkasan & form ---------- */
function update() {
  let total = 0; const lines = [], inputs = [];
  picked.forEach((s, id) => { total += T[s.tier].price; lines.push(s.label); inputs.push(['seats[]', id]); });
  Object.entries(qty).forEach(([id, n]) => { if (!n) return; total += T[id].price * n; lines.push(`${n}× ${T[id].name}`); inputs.push([`qty[${id}]`, n]); });
  $('#sl').textContent = lines.join(', ') || 'Belum ada tiket dipilih';
  $('#st').textContent = rp(total);
  $('#inputs').innerHTML = inputs.map(([k, v]) => `<input type="hidden" name="${k}" value="${v}">`).join('');
  const buy = $('#buy'); if (buy) buy.disabled = !count();
  $$('[data-qty]').forEach(q => $('b', q).textContent = qty[q.dataset.qty] || 0);
  $$('.tier[data-tier]').forEach(el => {
    const t = T[el.dataset.tier], n = t.quota ? qty[t.id] || 0 : [...picked.values()].filter(s => s.tier == t.id).length;
    el.classList.toggle('sel', n > 0);
    const c = $('.cnt', el); if (c) c.textContent = n ? `${n} kursi` : 'Pilih kursi';
  });
}
function step(id, d) {
  const n = (qty[id] || 0) + d;
  if (n < 0) return;
  if (d > 0 && count() >= MAX) return toast(`Maksimal ${MAX} tiket per transaksi.`);
  if (n > T[id].left) return toast('Kuota tidak mencukupi.');
  qty[id] = n; update();
}
document.addEventListener('click', e => {
  const b = e.target.closest('[data-qty] button');
  if (b) { e.stopPropagation(); step(b.closest('[data-qty]').dataset.qty, +b.dataset.d); }
});

/* ---------- pratinjau pandangan ---------- */
const sub = (a, b) => a.map((v, i) => v - b[i]), dot = (a, b) => a.reduce((s, v, i) => s + v * b[i], 0);
const cross = (a, b) => [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]];
const unit = a => { const l = Math.hypot(...a); return a.map(v => v / l); };

function viewSvg(cam, standing) {
  const W = V.layout.stage.width, h = W / 2, F = unit(sub([0, -3, 3], cam)), R = unit(cross([0, 0, 1], F)), U = cross(F, R);
  const toCam = p => { const d = sub(p, cam); return [dot(d, R), dot(d, U), dot(d, F)]; };
  const scr = c => [300 + 430 * c[0] / c[2], 175 - 430 * c[1] / c[2]];
  const poly = (pts, fill, extra = '') => {           // potong bidang dekat lalu proyeksikan
    const c = pts.map(toCam), out = [];
    c.forEach((a, i) => { const b = c[(i + 1) % c.length];
      if (a[2] >= .5) out.push(a);
      if ((a[2] >= .5) !== (b[2] >= .5)) { const k = (.5 - a[2]) / (b[2] - a[2]); out.push(a.map((v, j) => v + (b[j] - v) * k)); }
    });
    return out.length > 2 ? `<polygon points="${out.map(p => scr(p).map(v => v.toFixed(1))).join(' ')}" fill="${fill}" ${extra}/>` : '';
  };
  const dotAt = (p, r, fill) => { const c = toCam(p); if (c[2] < .8) return ''; const [x, y] = scr(c); return `<circle cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="${(430 * r / c[2]).toFixed(1)}" fill="${fill}"/>`; };
  const wall = (x1, x2, y, z1, z2, f, ex) => poly([[x1, y, z1], [x2, y, z1], [x2, y, z2], [x1, y, z2]], f, ex);
  let s = poly([[-90, -10, 0], [90, -10, 0], [90, 110, 0], [-90, 110, 0]], '#1b1430');
  s += wall(-h, h, -9, 1.5, W * .55, '#2c2147') + wall(-h * .6, h * .6, -8.9, 3, W * .4, '#8f6fd6', 'opacity=".75"');
  for (const d of [-1, 1]) s += wall(d * h * 1.08, d * h * 1.45, -1, 3, W * .38, '#6d55a8', 'stroke="#d8c8ff"');
  for (const x of [-.8, -.4, 0, .4, .8]) s += poly([[x * h, -4, W * .55], [x * h - 2, -3, 1.5], [x * h + 2, -3, 1.5]], '#e9dcff', 'opacity=".12"');
  s += poly([[-h, -9, 1.5], [h, -9, 1.5], [h, 0, 1.5], [-h, 0, 1.5]], '#5a4485') + wall(-h, h, 0, 0, 1.5, '#3a2a5c');
  for (const d of [-1, 1]) s += poly([[d * h, -9, 0], [d * h, 0, 0], [d * h, 0, 1.5], [d * h, -9, 1.5]], '#2e2149');
  for (const x of [-.45, 0, .45]) { const px = x * h;
    s += poly([[px - .35, -3, 1.5], [px + .35, -3, 1.5], [px + .3, -3, 2.9], [px - .3, -3, 2.9]], '#f4d9a0') + dotAt([px, -3, 3.25], .28, '#f4d9a0'); }
  // kepala penonton di antara posisi ini dan panggung, diurutkan dari yang terjauh
  const dist = Math.hypot(cam[0], cam[1]), dir = [-cam[0] / dist, -cam[1] / dist], heads = [];
  for (let k = 1; k <= 7; k++) for (let j = -7; j <= 7; j++) {
    const fwd = k * 1.15, side = j * .75 + (k % 2) * .37, p = [cam[0] + dir[0] * fwd - dir[1] * side, cam[1] + dir[1] * fwd + dir[0] * side];
    if (p[1] < 2) continue;
    const z = standing ? 1.55 + ((j * 7 + k * 3) % 5) * .07 : Math.max(1.1, cam[2] - .25 - k * (cam[2] > 3 ? .5 : .08));
    heads.push([p[0], p[1], z]);
  }
  heads.sort((a, b) => toCam(b)[2] - toCam(a)[2]).forEach(p => { s += dotAt([p[0], p[1], p[2] - .45], .27, '#0b0715') + dotAt(p, .15, '#0b0715'); });
  return `<svg viewBox="0 0 600 340" role="img" aria-label="Ilustrasi pandangan ke panggung"><rect width="600" height="340" fill="#120c22"/>${s}</svg>`;
}

/* posisi mata untuk satu kursi: maju/mundur sesuai baris, geser sesuai nomor */
function seatCam(sec, rowIndex, n, cols) {
  const side = (n - (cols + 1) / 2) * .55, [dx, dy] = sec.dir;
  return [sec.cam[0] + dx * sec.gap * rowIndex + dy * side, sec.cam[1] + dy * sec.gap * rowIndex - dx * side, sec.cam[2] + sec.rise * rowIndex];
}
function preview(cam, standing, text) {
  const box = $('#sv'); if (!box) return;
  const m = Math.round(Math.hypot(cam[0], cam[1]));
  const where = Math.abs(cam[0]) < 3 ? 'lurus di tengah' : `dari sisi ${cam[0] < 0 ? 'kiri' : 'kanan'}`;
  box.innerHTML = viewSvg(cam, standing) + `<p class="mut sm">${text} • ${where}, sekitar ${m} m dari panggung. Ilustrasi perkiraan, bukan foto venue.</p>`;
}

/* ---------- denah & area ---------- */
function drawMap() {
  const box = $('#vmap'); if (!box) return;
  const L = V.layout, center = p => p.split(' ').reduce((a, q) => { const [x, y] = q.split(',').map(Number); return [a[0] + x / 4, a[1] + y / 4]; }, [0, 0]);
  let s = `<polygon points="${L.stage.map}" fill="#25232b"/><text x="${center(L.stage.map)[0]}" y="${center(L.stage.map)[1] + 4}">PANGGUNG</text>`;
  V.tiers.forEach(t => Object.entries(L.areas[t.area] ?? {}).forEach(([key, sec]) => {
    if (!t.quota && key && !t.sections.includes(key)) return;
    const [x, y] = center(sec.map), side = Math.abs(sec.dir[0]) > 0, label = key || t.name.replace(' (Standing)', '').replace(' Lounge', '');
    s += `<g class="zn" tabindex="0" role="button" data-t="${t.id}" data-s="${key}" aria-label="${t.name} ${key}, ${rp(t.price)}, tersedia ${t.left}"><polygon points="${sec.map}" fill="${t.left ? t.color : '#8a8791'}"/><text x="${x}" y="${y + 4}"${side ? ' font-size="11"' : ''}>${label}</text></g>`;
  }));
  box.innerHTML = `<svg viewBox="0 0 600 490">${s}</svg>`;
  $$('.zn', box).forEach(g => { g.onclick = () => select(+g.dataset.t, g.dataset.s); g.onkeydown = e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); g.onclick(); } }; });
}

function select(id, sec) {
  cur = T[id]; section = cur.quota ? '' : (cur.sections.includes(sec) ? sec : cur.sections[0]);
  $$('#vareas button').forEach(b => b.classList.toggle('on', +b.dataset.t === id));
  $$('#vmap .zn').forEach(g => g.classList.toggle('on', +g.dataset.t === id && (cur.quota || g.dataset.s === section)));
  $('#vinfo').innerHTML = `<div class="vi" style="--c:${cur.color}"><b>${cur.name}</b> — <b>${rp(cur.price)}</b><div class="mut sm">Tersisa ${num(cur.left)} dari kapasitas ${num(cur.total)} • ${cur.note ?? ''}</div>`
    + (cur.quota && cur.left ? `<div class="qty" data-qty="${id}"><span class="sm">Jumlah tiket</span><button type="button" data-d="-1" aria-label="Kurangi">−</button><b>${qty[id] || 0}</b><button type="button" data-d="1" aria-label="Tambah">+</button></div>` : '') + '</div>';
  const d = $('#vdetail');
  const tabs = !cur.quota && cur.sections.filter(Boolean).length > 1
    ? `<div class="seg">${cur.sections.map(s => `<button type="button" data-sec="${s}" class="${s === section ? 'on' : ''}">Section ${s}</button>`).join('')}</div>` : '';
  d.innerHTML = (V.layout ? '<div class="sv" id="sv"></div>' : '') + (cur.quota ? '' : tabs + '<div class="seatmap" id="seats"><p class="mut sm">Memuat denah kursi…</p></div>');
  $$('[data-sec]', d).forEach(b => b.onclick = () => select(id, b.dataset.sec));
  if (cur.quota) {
    const s = secOf(cur, ''); if (s) preview(s.cam, true, `Area ${cur.name}`);
  } else loadSeats(cur, section);
}

async function loadSeats(tier, sec) {
  const key = tier.id + ':' + sec;
  try {
    cache[key] ??= await fetch(`${V.seatsUrl}/${tier.id}?section=${encodeURIComponent(sec)}`, { headers: { Accept: 'application/json' } }).then(r => { if (!r.ok) throw 0; return r.json(); });
  } catch { if ($('#seats')) $('#seats').innerHTML = '<p class="mut">Denah gagal dimuat. Pilih area ini sekali lagi.</p>'; return; }
  if (cur !== tier || section !== sec) return;   // pengguna sudah pindah area

  const seats = cache[key], rows = [...new Set(seats.map(s => s.row))], geo = secOf(tier, sec);
  $('#seats').innerHTML = '<div class="stagebar">arah panggung ↑</div>' + rows.map(row => `<div class="sr"><b>${row}</b>${seats.filter(s => s.row === row).map(s =>
    `<button type="button" class="seat ${s.state} ${picked.has(s.id) ? 'sel' : ''} ${s.n === Math.floor(s.cols / 2) ? 'gap' : ''}" data-id="${s.id}" aria-label="Kursi ${s.label}, ${{ free: 'tersedia', taken: 'terjual', held: 'sedang ditahan', mine: 'ditahan untukmu' }[s.state]}">${s.n}</button>`).join('')}</div>`).join('')
    + '<div class="leg"><span><i style="background:var(--card)"></i>Tersedia</span><span><i style="background:var(--pri)"></i>Dipilih</span><span><i style="background:var(--wabg)"></i>Ditahan pembeli lain</span><span><i style="background:var(--gr)"></i>Terjual</span><span><i style="background:var(--okbg);border-color:var(--ok)"></i>Ditahan untukmu</span></div>';

  const show = s => geo && preview(seatCam(geo, rows.indexOf(s.row), s.n, s.cols), false, `Kursi ${s.label}, baris ${s.row}`);
  const first = seats.find(s => s.state === 'free') ?? seats[0]; if (first) show(first);
  $$('#seats .seat').forEach(b => {
    const s = seats.find(x => x.id == b.dataset.id);
    b.onmouseenter = b.onfocus = () => show(s);
    b.onclick = () => {
      show(s);
      if (s.state === 'taken' || s.state === 'held') return toast(`Kursi ${s.label} sudah tidak tersedia.`);
      if (picked.has(s.id)) picked.delete(s.id);
      else { if (count() >= MAX) return toast(`Maksimal ${MAX} tiket per transaksi.`); picked.set(s.id, { label: s.label, tier: tier.id }); }
      b.classList.toggle('sel', picked.has(s.id)); update();
    };
  });
}

/* ---------- buka panel ---------- */
const panel = $('#pv'), opener = $('#openview');
function open(id) {
  if (!panel) return;
  panel.hidden = false; opener?.setAttribute('aria-expanded', 'true'); if (opener) opener.textContent = 'Tutup View Panggung';
  const t = T[id] ?? cur ?? V.tiers.find(x => x.left) ?? V.tiers[0];
  select(t.id, t.sections[0]);
}
if (panel) {
  $('#vareas').innerHTML = V.tiers.filter(t => V.layout || !t.quota).map(t => `<button type="button" data-t="${t.id}" style="--c:${t.color}"><i></i>${t.name}</button>`).join('');
  $$('#vareas button').forEach(b => b.onclick = () => { const t = T[b.dataset.t]; select(t.id, t.sections[0]); });
  drawMap();
}
if (opener) opener.onclick = () => {
  if (panel.hidden) return open();
  panel.hidden = true; opener.textContent = 'View Panggung'; opener.setAttribute('aria-expanded', 'false');
};
else if (panel) open();   // kursi bernomor tanpa panggung: langsung tampil
$$('.tier[data-tier]:not(.off)').forEach(el => el.addEventListener('click', e => {
  if (e.target.closest('[data-qty]') || !panel) return;
  const t = T[el.dataset.tier]; if (!V.layout && t.quota) return;
  open(t.id); panel.scrollIntoView({ block: 'start', behavior: 'smooth' });
}));
update();
})();

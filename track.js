// Logica pura del circuito: pezzi S (rettilineo), L (curva sinistra), R (curva destra).
// Coordinate intere in mezze-celle; direzioni: 0=+x, 1=+z, 2=-x, 3=-z. Destra = h+1.
export const T = 0.3; // lato di una cella in metri
const DIRS = [[1, 0], [0, 1], [-1, 0], [0, -1]];
export const START = { x: -1, z: 0, h: 0 };

export function step(st, p) {
  const d = DIRS[st.h];
  if (p === 'S') return { x: st.x + 2 * d[0], z: st.z + 2 * d[1], h: st.h };
  const nh = (st.h + (p === 'R' ? 1 : 3)) % 4, e = DIRS[nh];
  return { x: st.x + d[0] + e[0], z: st.z + d[1] + e[1], h: nh };
}
export function cellOf(st) {
  const d = DIRS[st.h];
  return ((st.x + d[0]) / 2) + ',' + ((st.z + d[1]) / 2);
}
// Analizza una sequenza: stato finale, celle occupate, chiusura, validità
export function analyze(seq) {
  let st = { ...START };
  const cells = new Set(), list = [];
  let ok = true;
  for (const p of seq) {
    const c = cellOf(st);
    if (cells.has(c)) ok = false;
    cells.add(c); list.push(c);
    st = step(st, p);
  }
  const closed = seq.length >= 4 && st.x === START.x && st.z === START.z && st.h === START.h;
  return { end: st, cells, list, closed, ok };
}
export function canAdd(seq, p) {
  const a = analyze(seq);
  if (a.closed || !a.ok) return false;
  return !a.cells.has(cellOf(a.end));
}
// Trova la sequenza più corta che chiude il circuito (BFS su celle libere)
export function autoClose(seq, maxDepth = 26) {
  const a = analyze(seq);
  if (a.closed) return seq;
  if (!a.ok) return null;
  const key = s => s.x + ',' + s.z + ',' + s.h;
  const goal = key(START);
  const q = [{ st: a.end, path: '', used: new Set() }];
  const seen = new Set([key(a.end)]);
  // limiti dell'area di ricerca
  let minx = 1e9, maxx = -1e9, minz = 1e9, maxz = -1e9;
  for (const c of a.cells) { const [x, z] = c.split(',').map(Number); minx = Math.min(minx, x); maxx = Math.max(maxx, x); minz = Math.min(minz, z); maxz = Math.max(maxz, z); }
  if (!a.cells.size) { minx = maxx = minz = maxz = 0; }
  while (q.length) {
    const n = q.shift();
    if (n.path.length >= maxDepth) continue;
    const c = cellOf(n.st);
    const [cx, cz] = c.split(',').map(Number);
    if (a.cells.has(c) || n.used.has(c)) continue;
    if (cx < minx - 3 || cx > maxx + 3 || cz < minz - 3 || cz > maxz + 3) continue;
    for (const p of ['S', 'R', 'L']) {
      const ns = step(n.st, p), k = key(ns);
      if (k === goal) return seq + n.path + p;
      if (seen.has(k)) continue;
      seen.add(k);
      const used = new Set(n.used); used.add(c);
      q.push({ st: ns, path: n.path + p, used });
    }
  }
  return null;
}
// Campiona la linea centrale (metri): array di {x,z,a (direzione),c (curva?)}
export function sampleTrack(seq, ds = 0.01) {
  const H = T / 2, out = [];
  let st = { ...START };
  for (const p of seq) {
    const a0 = st.h * Math.PI / 2, x0 = st.x * H, z0 = st.z * H;
    if (p === 'S') {
      const n = Math.round(T / ds);
      for (let i = 0; i < n; i++) { const t = i / n * T; out.push({ x: x0 + Math.cos(a0) * t, z: z0 + Math.sin(a0) * t, a: a0, c: 0 }); }
    } else {
      const s = p === 'R' ? 1 : -1, R = H;
      const cx = x0 + s * -Math.sin(a0) * R, cz = z0 + s * Math.cos(a0) * R;
      const n = Math.round(Math.PI / 2 * R / ds);
      for (let i = 0; i < n; i++) {
        const th = a0 + s * (i / n) * Math.PI / 2;
        out.push({ x: cx - s * -Math.sin(th) * R, z: cz - s * Math.cos(th) * R, a: th, c: s });
      }
    }
    st = step(st, p);
  }
  return out;
}
export const PRESETS = [
  ['Ovale', 'SSRRSSRR'],
  ['Gomito', 'SSSRRSLSRSRSSR'],
  ['Serpente', 'SSRSLLSRSLLSSSSSLL'],
  ['Gran premio', 'SSSSRRSLLRRSSSRSSR'],
];

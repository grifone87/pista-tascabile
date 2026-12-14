// Logica pura del circuito, con le misure vere dei pezzi per auto 1:32 (metri):
//   S  rettilineo 34,5 cm          X  rettilineo con cambio corsia 34,5 cm
//   L/R curva stretta 30°, raggio 30 cm sulla mezzeria (corsie a 25 e 35 cm)
//   l/r curva larga 30°, raggio 50 cm sulla mezzeria (corsie a 45 e 55 cm)
// Larghezza pista 20 cm, corsie a 10 cm l'una dall'altra. Direzioni a passi di 30° (h da 0 a 11).
export const STRAIGHT = 0.345;
export const R1 = 0.3, R2 = 0.5;
export const TRACK_W = 0.198;
export const START = { x: 0, z: 0, h: 0 };
const A30 = Math.PI / 6;
export const PIECE_NAMES = { S: 'Rettilineo', X: 'Cambio corsia', L: 'Curva sinistra', R: 'Curva destra', l: 'Curva larga sinistra', r: 'Curva larga destra' };
const isCurve = p => 'LRlr'.includes(p);
const radius = p => (p === 'L' || p === 'R' ? R1 : R2);
const sgn = p => (p === 'R' || p === 'r' ? 1 : -1);

export function step(st, p) {
  const a0 = st.h * A30;
  if (!isCurve(p)) return { x: st.x + Math.cos(a0) * STRAIGHT, z: st.z + Math.sin(a0) * STRAIGHT, h: st.h };
  const s = sgn(p), R = radius(p), cx = st.x - Math.sin(a0) * R * s, cz = st.z + Math.cos(a0) * R * s, a1 = a0 + s * A30;
  return { x: cx + Math.sin(a1) * R * s, z: cz - Math.cos(a1) * R * s, h: ((st.h + s) % 12 + 12) % 12 };
}
// Campiona la mezzeria: {x, z, a (direzione), c (segno curva: 1 destra, -1 sinistra, 0 dritto), r (raggio), lc (cambio corsia), k (indice pezzo)}
export function sampleTrack(seq, ds = 0.01) {
  const out = []; let st = { ...START };
  for (let k = 0; k < seq.length; k++) {
    const p = seq[k], a0 = st.h * A30;
    if (!isCurve(p)) {
      const n = Math.round(STRAIGHT / ds);
      for (let i = 0; i < n; i++) { const t = i / n * STRAIGHT; out.push({ x: st.x + Math.cos(a0) * t, z: st.z + Math.sin(a0) * t, a: a0, c: 0, r: 0, lc: p === 'X', k }); }
    } else {
      const s = sgn(p), R = radius(p), cx = st.x - Math.sin(a0) * R * s, cz = st.z + Math.cos(a0) * R * s;
      const n = Math.round(A30 * R / ds);
      for (let i = 0; i < n; i++) { const th = a0 + s * (i / n) * A30; out.push({ x: cx + Math.sin(th) * R * s, z: cz - Math.cos(th) * R * s, a: th, c: s, r: R, lc: false, k }); }
    }
    st = step(st, p);
  }
  return out;
}
// Analizza una sequenza: stato finale, chiusura, sovrapposizioni, ingombro
export function analyze(seq) {
  let st = { ...START };
  for (const p of seq) st = step(st, p);
  const closed = seq.length >= 4 && Math.hypot(st.x - START.x, st.z - START.z) < 0.004 && st.h === START.h;
  const P = sampleTrack(seq, 0.02), n = P.length;
  let ok = true, x0 = 1e9, x1 = -1e9, z0 = 1e9, z1 = -1e9;
  for (let i = 0; i < n && ok; i++) {
    const p = P[i];
    x0 = Math.min(x0, p.x); x1 = Math.max(x1, p.x); z0 = Math.min(z0, p.z); z1 = Math.max(z1, p.z);
    for (let j = i + 18; j < n; j++) {
      if (closed && n - j + i < 18) continue; // vicini lungo l'anello
      const q = P[j];
      if ((p.x - q.x) ** 2 + (p.z - q.z) ** 2 < (TRACK_W * 0.97) ** 2) { ok = false; break; }
    }
  }
  if (!n) { x0 = x1 = z0 = z1 = 0; }
  const m = TRACK_W / 2;
  return { end: st, closed, ok, box: { x0: x0 - m, x1: x1 + m, z0: z0 - m, z1: z1 + m } };
}
export function canAdd(seq, p) {
  const a = analyze(seq);
  if (a.closed) return false;
  return analyze(seq + p).ok;
}
// Trova una chiusura corta con rettilinei e curve strette (ricerca in ampiezza sugli stati)
export function autoClose(seq, maxDepth = 22) {
  const a = analyze(seq);
  if (a.closed) return seq;
  if (!a.ok) return null;
  const key = s => Math.round(s.x * 500) + ',' + Math.round(s.z * 500) + ',' + s.h;
  const goal = key(START);
  const pieces = ['S', 'R', 'L'];
  let frontier = [{ st: a.end, path: '' }];
  const seen = new Set([key(a.end)]);
  const t0 = Date.now();
  for (let depth = 0; depth < maxDepth && frontier.length; depth++) {
    const next = [];
    for (const n of frontier) {
      for (const p of pieces) {
        const ns = step(n.st, p), k = key(ns), path = n.path + p;
        if (k === goal) { const full = seq + path; if (analyze(full).ok) return full; continue; }
        if (seen.has(k)) continue;
        // non può tornare in tempo: scarta
        if (Math.hypot(ns.x - START.x, ns.z - START.z) > (maxDepth - depth) * STRAIGHT + 0.05) continue;
        seen.add(k); next.push({ st: ns, path });
      }
    }
    frontier = next;
    if (seen.size > 400000 || Date.now() - t0 > 2500) break;
  }
  return null;
}
// Tracciati di partenza (originali), tutti a misure vere
export const PRESETS = [
  ['Ovale', 'XSSSRRRRRRSSXSRRRRRR'],                         // 2,2 × 0,8 m
  ['Ovale largo', 'XSSSSrrrrrrSSXSSrrrrrr'],                  // 2,9 × 1,2 m
  ['Gomito', 'XSSSSSRRRRRRRRLLSSXSSSRRRRRRRRLL'],            // 3,4 × 1,1 m
  ['Esse', 'XSSSSSRRRRRRSSSXSLLLRRRSRRRRRRLLLRRR'],          // 3,5 × 1,4 m
  ['Grande giro', 'XSSSSSRRRRRRSSSXSLLSRRRRRRLLSRRRRRRLL'],   // 3,4 × 1,7 m
];

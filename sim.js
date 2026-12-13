// Simulazione condivisa (gioco e test): pista, urti con le barriere, giri, pilota automatico.
import { carStep } from './physics.js?v=5';

export const DS = 0.01;      // passo dei campioni della linea centrale (m)
export const W = 0.15;       // larghezza carreggiata (m)
export const WALL = W / 2 + 0.012;

export function nearest(P, x, z, from) {
  const N = P.length; let best = from, bd = 1e9;
  const scan = i => { const j = (i + N) % N, p = P[j], d = (p.x - x) ** 2 + (p.z - z) ** 2; if (d < bd) { bd = d; best = j; } };
  for (let k = -40; k <= 40; k++) scan(from + k);
  if (bd > 0.02) for (let i = 0; i < N; i++) scan(i);
  return best;
}
export function lateral(P, c) {
  const p = P[c.idx];
  return (c.x - p.x) * -Math.sin(p.a) + (c.z - p.z) * Math.cos(p.a);
}
// un passo di simulazione; restituisce { wall: velocità d'urto, lap: true se ha chiuso un giro }
export function stepRacer(c, spec, inp, dt, P) {
  const N = P.length, out = { wall: 0, lap: false };
  const grip = Math.abs(lateral(P, c)) > W / 2 - 0.01 ? 0.8 : 1; // sui cordoli si scivola un po'
  carStep(c, spec, inp, dt, grip);
  c.braking = inp.brake > 0.5;
  const prev = c.idx; c.idx = nearest(P, c.x, c.z, c.idx);
  const q = P[c.idx], rx = -Math.sin(q.a), rz = Math.cos(q.a);
  const l2 = (c.x - q.x) * rx + (c.z - q.z) * rz;
  if (Math.abs(l2) > WALL) {
    const s = Math.sign(l2);
    c.x = q.x + rx * s * WALL; c.z = q.z + rz * s * WALL;
    const ca = Math.cos(c.a), sa = Math.sin(c.a);
    let wx = c.vx * ca - c.vy * sa, wz = c.vx * sa + c.vy * ca;
    const vn = wx * rx * s + wz * rz * s;
    if (vn > 0) { wx -= rx * s * vn * 1.3; wz -= rz * s * vn * 1.3; out.wall = vn; }
    wx *= 0.93; wz *= 0.93;
    c.vx = wx * ca + wz * sa; c.vy = -wx * sa + wz * ca; c.r *= 0.6;
    // muso verso la pista: evita di restare incastrati contro il muro
    let da = q.a - c.a; da = Math.atan2(Math.sin(da), Math.cos(da));
    // la macchina "scivola" lungo il muro e si riallinea alla pista: niente incastri
    if (c.vx > -0.05) { const k = Math.abs(da) > 1.2 ? 0.12 : 0.18; c.a += da * k; }
  }
  c.v = c.vx;
  // giri: serve passare da metà pista prima di contare il traguardo
  if (c.idx > N * 0.4 && c.idx < N * 0.6) c.half = true;
  if (prev > N * 0.8 && c.idx < N * 0.2) { if (c.half) { c.laps++; c.half = false; out.lap = true; } }
  else if (prev < N * 0.2 && c.idx > N * 0.8) { if (!c.half) { c.laps--; c.half = true; } }
  return out;
}
// curvatura (1/raggio) massima nei prossimi `dist` metri
function curveAhead(P, idx, from, dist) {
  const N = P.length; let k = 0;
  for (let d = from; d < dist; d += DS) { const p = P[(idx + Math.round(d / DS)) % N]; if (p.c) k = Math.max(k, 1 / 0.15); }
  return k;
}
// pilota automatico: segue la linea con un punto di mira davanti e frena prima delle curve
export function autopilot(c, spec, P, skill = 1, lane = 0) {
  const N = P.length, v = Math.max(0, c.vx);
  const look = 0.06 + v * 0.1;
  const t = P[(c.idx + Math.round(look / DS)) % N];
  const tx = t.x - Math.sin(t.a) * lane, tz = t.z + Math.cos(t.a) * lane;
  let err = Math.atan2(tz - c.z, tx - c.x) - c.a; err = Math.atan2(Math.sin(err), Math.cos(err));
  const steer = Math.max(-1, Math.min(1, err * 2.6 / (spec.steer / (1 + v * 1.1)) * 0.5));
  // velocità ammessa in curva: aderenza laterale (con margine) e distanza di frenata
  const mu = Math.min(spec.muF, spec.muR) * 0.92 * skill;
  let target = spec.vmax;
  for (const d of [0, 0.1, 0.2, 0.3, 0.45]) {
    const k = curveAhead(P, c.idx, d, d + 0.1);
    if (k) target = Math.min(target, Math.sqrt(Math.sqrt(mu / k) ** 2 + 2 * spec.brk * 0.7 * d));
  }
  const dv = target - v;
  return { gas: dv > 0 ? Math.min(1, dv * 6 + 0.2) : 0, brake: dv < -0.04 ? Math.min(1, -dv * 5) : 0, steer };
}

// ---------- urti tra macchine ----------
// ogni auto è approssimata da due cerchi (muso e coda); b può essere "fisso" (auto di un altro giocatore)
const CR = 0.017, COFF = 0.018, IZ = 0.00052;
const toWorld = c => { const ca = Math.cos(c.a), sa = Math.sin(c.a); return [c.vx * ca - c.vy * sa, c.vx * sa + c.vy * ca]; };
const toBody = (c, wx, wz) => { const ca = Math.cos(c.a), sa = Math.sin(c.a); c.vx = wx * ca + wz * sa; c.vy = -wx * sa + wz * ca; };
export function collideCars(a, b, bothDyn) {
  if ((a.x - b.x) ** 2 + (a.z - b.z) ** 2 > 0.1 ** 2) return 0;
  const circ = c => [-1, 1].map(s => [c.x + Math.cos(c.a) * COFF * s, c.z + Math.sin(c.a) * COFF * s]);
  let best = null;
  for (const p of circ(a)) for (const q of circ(b)) {
    const dx = p[0] - q[0], dz = p[1] - q[1], d = Math.hypot(dx, dz) || 1e-6, pen = 2 * CR - d;
    if (pen > 0 && (!best || pen > best.pen)) best = { pen, nx: dx / d, nz: dz / d, cx: (p[0] + q[0]) / 2, cz: (p[1] + q[1]) / 2 };
  }
  if (!best) return 0;
  const { pen, nx, nz, cx, cz } = best, ka = bothDyn ? 0.5 : 1;
  a.x += nx * pen * ka; a.z += nz * pen * ka;
  if (bothDyn) { b.x -= nx * pen * 0.5; b.z -= nz * pen * 0.5; }
  let [ax, az] = toWorld(a), [bx, bz] = toWorld(b);
  const rel = (ax - bx) * nx + (az - bz) * nz;
  if (rel >= 0) return 0;
  const j = -(1 + 0.35) * rel / 2; // masse uguali
  ax += nx * j; az += nz * j;
  // attrito di contatto: le fiancate si "strusciano"
  const tx = -nz, tz = nx, relT = (ax - bx) * tx + (az - bz) * tz;
  ax -= tx * relT * 0.15; az -= tz * relT * 0.15;
  toBody(a, ax, az);
  // rotazione: un colpo fuori dal baricentro fa girare la macchina
  const spin = c => ((cx - c.x) * nz - (cz - c.z) * nx);
  a.r += spin(a) * j / IZ * 0.12;
  if (bothDyn) {
    bx -= nx * j; bz -= nz * j; bx += tx * relT * 0.15; bz += tz * relT * 0.15;
    toBody(b, bx, bz); b.r -= spin(b) * j / IZ * 0.12;
  }
  return -rel;
}

// ---------- aiuti alla guida: controllo di trazione e di stabilità ----------
export function assists(c, inp) {
  const out = { ...inp };
  const vx = Math.max(Math.abs(c.vx), 0.1);
  const aR = Math.atan2(c.vy - 0.022 * c.r, vx); // deriva del posteriore
  if (c.vx > 0.15 && Math.abs(aR) > 0.14) {
    out.steer = Math.max(-1, Math.min(1, out.steer + Math.sign(aR) * (Math.abs(aR) - 0.14) * 4)); // controsterzo automatico
    out.gas *= 0.45;                                          // meno gas quando il retro scappa
  }
  if ((c.slip || 0) > 0.14) out.gas *= 0.6;
  return out;
}

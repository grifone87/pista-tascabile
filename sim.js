// Simulazione condivisa (gioco e test): pista, urti con le barriere, giri, pilota automatico.
import { carStep } from './physics.js';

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
    if (Math.abs(da) > 1.2 && c.vx > -0.05) c.a += da * 0.08;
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

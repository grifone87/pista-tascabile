// Simulazione slot car condivisa (gioco e test).
// Ogni auto ha una lama di guida nella scanalatura: segue la sua corsia, il pilota dosa solo
// l'acceleratore. Se entra in curva troppo veloce supera la tenuta e esce dalla guida.
// Nei tratti di cambio corsia, se hai premuto il pulsante, passa nell'altra corsia.

// Tutto in metri, a grandezza vera: pista larga 20 cm, corsie a 10 cm, auto 1:32 lunghe 15,5 cm.
export const DS = 0.01;          // passo dei campioni della mezzeria
export const W = 0.198;          // larghezza della pista
export const LANE = 0.05;        // distanza di ogni corsia dalla mezzeria
export const WS = 1;             // scala del mondo: misure vere
export const CAR_LEN = 0.155;    // lunghezza auto
const GUIDE = 0.05;              // la lama di guida è 5 cm davanti al centro dell'auto
export const laneD = lane => (lane ? LANE : -LANE);

// lunghezza di ogni campione (le curve hanno passi leggermente diversi dai rettilinei)
export function prepTrack(P) {
  const N = P.length; let tot = 0;
  for (let i = 0; i < N; i++) { const q = P[(i + 1) % N]; P[i].len = Math.hypot(q.x - P[i].x, q.z - P[i].z) || DS; tot += P[i].len; }
  return tot;
}
// tratti di cambio corsia: i pezzi X (scambio digitale)
export function laneZones(P) {
  const N = P.length, Z = [];
  for (let i = 0; i < N; i++) if (P[i].lc && !P[(i - 1 + N) % N].lc) { let j = i; while (P[(j + 1) % N].lc && j - i < N) j++; Z.push({ u0: i, u1: j + 1 }); }
  return Z;
}
const smooth = t => t * t * (3 - 2 * t);
// curvatura della corsia (1/raggio) a distanza d dal centro
function kappa(p, d) { return p.c ? 1 / (p.r - p.c * d) : 0; }

export function newRacer(extra) {
  return Object.assign({ u: 0, d: -LANE, lane: 0, v: 0, thr: 0, slide: 0, ratio: 0, over: 0, want: false, lc: null, off: null, laps: -1, half: true, fin: 0, idx: 0, x: 0, z: 0, a: 0, y: 0 }, extra);
}
export function placeOnGrid(c, P, slot) {
  const N = P.length, row = Math.floor(slot / 2), back = 0.09 + row * (CAR_LEN + 0.06);
  let u = N, left = back; while (left > 0) { u--; left -= P[(u + N) % N].len; }
  Object.assign(c, { u: (u + N) % N, lane: slot % 2, d: laneD(slot % 2), v: 0, thr: 0, slide: 0, ratio: 0, over: 0, want: false, lc: null, off: null, laps: -1, half: true, fin: 0, marshalT: 0 });
  pose(c, P);
}

// un passo di simulazione. thr 0..1 = grilletto. bounds: bordi del tavolo (coordinate pista).
// Restituisce { lap, deslot, changed, blocked }
export function slotStep(c, spec, thr, dt, P, Z, bounds, others = []) {
  const N = P.length, out = { lap: false, deslot: false, changed: false, blocked: false, wall: 0 };
  if (c.off) {
    c.thr = 0;
    if (c.held) { c.off.t += dt; pose(c, P); return out; }          // in mano al giocatore: la muove lui
    out.wall = offStep(c, dt, bounds);
    // rientro automatico; con "rimetti a mano" il commissario aspetta di più (ma arriva comunque)
    if (c.off.t > (c.manual ? 12 : 1.6)) marshal(c, P);
    pose(c, P); return out;
  }
  c.thr = thr;
  const sub = Math.max(1, Math.ceil(dt * 240)), h = dt / sub;
  for (let k = 0; k < sub; k++) {
    const i = Math.floor(c.u) % N, p = P[i];
    // motore elettrico: spinge verso la velocità data dal grilletto; senza grilletto frena (freno motore)
    let a = thr > 0.02 ? spec.acc * (thr - c.v / spec.vmax) : -spec.brk * (0.25 + c.v / spec.vmax);
    a -= Math.abs(c.slide) * 2.2 * c.v; // la coda che scivola fa perdere velocità
    c.v = Math.max(0, c.v + a * h);
    // cambio corsia
    if (!c.lc && c.want) for (const z of Z) {
      if (c.u >= z.u0 && c.u < z.u0 + 3) {
        const to = 1 - c.lane, td = laneD(to);
        const busy = others.some(o => !o.off && Math.abs(o.d - td) < 0.03 && Math.abs(wrapDu(o.u - c.u, N)) < CAR_LEN / DS + 2);
        if (busy) { out.blocked = true; c.want = false; break; }
        c.lc = { u0: z.u0, n: z.u1 - z.u0, from: c.d, to: td, lane: to }; break;
      }
    }
    let latLC = 0;
    if (c.lc) {
      const t = Math.min(1, (c.u - c.lc.u0) / c.lc.n);
      if (t < 0 || t >= 1) { c.d = c.lc.to; c.lane = c.lc.lane; c.lc = null; c.want = false; out.changed = true; }
      else { c.d = c.lc.from + (c.lc.to - c.lc.from) * smooth(t); const lcL = c.lc.n * DS; latLC = Math.abs((c.lc.to - c.lc.from) * (6 - 12 * t) / (lcL * lcL)) * c.v * c.v * 0.25; }
    }
    // tenuta in curva: accelerazione laterale contro il limite (gomme + magnete)
    const k2 = kappa(p, c.d), lat = c.v * c.v * k2 + latLC;
    c.ratio = lat / spec.grip;
    if (c.ratio > 1) c.over += (c.ratio - 1) * h; else c.over = Math.max(0, c.over - h * 0.4);
    if (c.ratio > 1.32 || c.over > 0.012) { deslot(c, P); out.deslot = true; break; }
    // la coda si allarga quando sei vicino al limite (come le slot vere)
    const st = c.ratio > 0.68 ? Math.min(1, (c.ratio - 0.68) / 0.32) ** 1.5 * spec.slide * (p.c || 0) : 0;
    c.slide += (st - c.slide) * Math.min(1, h * 14);
    // avanzamento lungo la corsia (in curva la corsia esterna è più lunga)
    const fac = p.c ? p.r / (p.r - p.c * c.d) : 1;
    c.u += c.v * h * fac / p.len;
    if (c.u >= N) { c.u -= N; if (c.half) { c.laps++; c.half = false; out.lap = true; } if (c.lc) c.lc.u0 -= N; }
    if (c.u > N * 0.4 && c.u < N * 0.6) c.half = true;
  }
  pose(c, P);
  return out;
}
const wrapDu = (du, N) => ((du % N) + N * 1.5) % N - N / 2;
// posizione: la lama è sulla corsia, il resto dell'auto ruota attorno ad essa
export function pose(c, P) {
  const N = P.length; c.idx = Math.floor(c.u) % N;
  if (c.off) { c.x = c.off.x; c.z = c.off.z; c.a = c.off.a; c.y = c.off.y; return; }
  const i = c.idx, p = P[i], q = P[(i + 1) % N], f = c.u - Math.floor(c.u);
  let da = q.a - p.a; da = Math.atan2(Math.sin(da), Math.cos(da));
  const a = p.a + da * f, x = p.x + (q.x - p.x) * f, z = p.z + (q.z - p.z) * f;
  const gx = x - Math.sin(a) * c.d, gz = z + Math.cos(a) * c.d, h = a + c.slide;
  c.x = gx - Math.cos(h) * GUIDE; c.z = gz - Math.sin(h) * GUIDE; c.a = h; c.y = 0; c.ta = a;
}
// uscita di pista: l'auto prosegue per la tangente, salta, gira su sé stessa
function deslot(c, P) {
  pose(c, P);
  const sgn = P[c.idx].c || (Math.random() < 0.5 ? 1 : -1), v = c.v, dir = c.ta ?? c.a;
  c.off = { x: c.x, z: c.z, a: c.a, y: 0, vx: Math.cos(dir) * v, vz: Math.sin(dir) * v, vy: 0.15 + v * 0.12, w: sgn * (4 + v * 3), t: 0, roll: 0, vr: (Math.random() - 0.5) * 12 * (v > 2.6 ? 1 : 0.3) };
  c.v = 0; c.over = 0; c.slide = 0; c.want = false;
}
const G = 9.8;
// fuori dalla guida: vola, rimbalza sul tavolo, sbatte contro le sponde. Restituisce la velocità d'urto con la sponda.
function offStep(c, dt, b) {
  const o = c.off; o.t += dt; let hit = 0;
  if (b) {
    const m = 0.045;
    if (o.x < b.x0 + m && o.vx < 0) { hit = -o.vx; o.x = b.x0 + m; o.vx *= -0.35; o.w *= -0.6; }
    if (o.x > b.x1 - m && o.vx > 0) { hit = o.vx; o.x = b.x1 - m; o.vx *= -0.35; o.w *= -0.6; }
    if (o.z < b.z0 + m && o.vz < 0) { hit = -o.vz; o.z = b.z0 + m; o.vz *= -0.35; o.w *= -0.6; }
    if (o.z > b.z1 - m && o.vz > 0) { hit = o.vz; o.z = b.z1 - m; o.vz *= -0.35; o.w *= -0.6; }
    // case, chiesa e alberi del paese: l'auto ci sbatte contro e rimbalza
    if (b.obs && o.y < 0.08) for (const q of b.obs) {
      const dx = o.x - q.x, dz = o.z - q.z, d = Math.hypot(dx, dz), R = q.r + 0.03;
      if (d < R && d > 1e-6) { const nx = dx / d, nz = dz / d, vn = o.vx * nx + o.vz * nz; o.x = q.x + nx * R; o.z = q.z + nz * R; if (vn < 0) { hit = Math.max(hit, -vn); o.vx -= 1.35 * vn * nx; o.vz -= 1.35 * vn * nz; o.w *= -0.6; } }
    }
  }
  o.vy -= G * dt; o.y += o.vy * dt;
  if (o.y <= 0) { // tocca il tavolo: rimbalzo e attrito
    o.y = 0; if (o.vy < -0.3) o.vy *= -0.3; else o.vy = 0;
    const sp = Math.hypot(o.vx, o.vz), dec = Math.min(sp, 4.5 * dt);
    if (sp > 0) { o.vx -= o.vx / sp * dec; o.vz -= o.vz / sp * dec; }
    o.w *= Math.exp(-dt * 3); o.vr *= Math.exp(-dt * 5); o.roll *= Math.exp(-dt * 4);
  }
  o.x += o.vx * dt; o.z += o.vz * dt; o.a += o.w * dt; o.roll += o.vr * dt;
  return hit;
}
// il "commissario" rimette l'auto nella sua corsia, dove è uscita
function marshal(c, P) {
  if (c.lc) { c.d = c.lc.to; c.lane = c.lc.lane; c.lc = null; }
  c.d = laneD(c.lane); c.off = null; c.v = 0; c.slide = 0; c.over = 0; c.marshalT = 1;
}

// tamponamenti nella stessa corsia: chi sta dietro rimbalza, chi sta davanti riceve una spinta
export function bumpOn(a, b, P, bDyn) {
  if (a.off || b.off || Math.abs(a.d - b.d) > 0.035) return 0;
  const N = P.length, gap = wrapDu(b.u - a.u, N) * DS; // >0: b è davanti
  const lim = CAR_LEN * 0.95;
  if (Math.abs(gap) >= lim) return 0;
  const [back, front] = gap > 0 ? [a, b] : [b, a];
  const rel = back.v - front.v;
  if (rel <= 0) return 0;
  if (back === a || bDyn) back.v = front.v - rel * 0.15;
  if (front === a || bDyn) front.v += rel * 0.55;
  if (back === a || bDyn) back.u = ((front.u - lim / DS) % N + N) % N;
  return rel;
}

// pilota automatico: guarda le curve davanti e dosa l'acceleratore per restare sotto il limite
export function autopilot(c, spec, P, Z, skill = 0.92, others = []) {
  if (c.off) return { thr: 0, lane: false };
  const N = P.length, dec = spec.brk * 0.25 + 1.2, d = c.lc ? c.lc.to : c.d;
  let target = spec.vmax, dist = 0;
  for (let k = 0; k < 320; k++) {
    const p = P[(Math.floor(c.u) + k) % N];
    const kk = kappa(p, k < 6 ? c.d : d);
    if (kk) target = Math.min(target, Math.sqrt(Math.sqrt(skill * spec.grip / kk) ** 2 + 2 * dec * dist));
    dist += p.len;
  }
  // traffico: se davanti c'è uno più lento nella stessa corsia, rallenta e cerca il sorpasso
  let lane = false;
  for (const o of others) {
    if (o.off || Math.abs(o.d - c.d) > 0.035) continue;
    const gap = wrapDu(o.u - c.u, N) * DS;
    if (gap > 0 && gap < 0.6 && o.v < c.v + 0.3) lane = true;
    if (gap > 0 && gap < CAR_LEN * 1.6) target = Math.min(target, o.v * 0.97);
  }
  let thr = target / spec.vmax + (target - c.v) * 2.5;
  if (c.v > target + 0.04) thr = 0;
  return { thr: Math.max(0, Math.min(1, thr)), lane };
}

// rimettere l'auto in pista con le mani: la guida va nella corsia più vicina, non lontano da dove è uscita
export function putBack(c, P, x, z, a) {
  const N = P.length; let best = 1e9, bi = -1, bl = 0;
  const reach = 90;   // campioni: circa 90 cm prima o dopo il punto di uscita
  const u0 = Math.floor(c.u);
  for (let k = -reach; k <= reach; k++) {
    const i = ((u0 + k) % N + N) % N, p = P[i];
    for (const lane of [0, 1]) {
      const d = laneD(lane), gx = p.x - Math.sin(p.a) * d, gz = p.z + Math.cos(p.a) * d;
      const e = (gx - x) ** 2 + (gz - z) ** 2; if (e < best) { best = e; bi = i; bl = lane; }
    }
  }
  if (bi < 0 || Math.sqrt(best) > 0.06) return false;
  // l'auto si appoggia sempre nel senso di marcia
  let du = bi - u0; if (du > N / 2) du -= N; if (du < -N / 2) du += N;
  c.u = u0 + du; if (c.u < 0) c.u += N;
  c.lane = bl; c.d = laneD(bl); c.lc = null; c.off = null; c.held = false; c.v = 0; c.slide = 0; c.over = 0; c.marshalT = 0.4;
  pose(c, P); return true;
}

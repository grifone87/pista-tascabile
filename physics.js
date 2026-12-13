// Modello "bicicletta" con pneumatici: angoli di deriva, cerchio d'aderenza,
// trasferimento di carico in frenata/accelerazione, sovrasterzo di potenza.
export const CARS = {
  saetta:  { name: 'Saetta',  desc: 'Leggera e agile, tiene la strada', acc: 2.2, vmax: 0.95, muF: 3.7, muR: 3.9, C: 46, steer: 0.6, brk: 3.4 },
  bisonte: { name: 'Bisonte', desc: 'Tanta potenza, poca aderenza: derapa', acc: 3.0, vmax: 1.08, muF: 3.6, muR: 2.6, C: 38, steer: 0.62, brk: 2.9 },
  freccia: { name: 'Freccia', desc: 'La più veloce in rettilineo, va frenata', acc: 2.15, vmax: 1.22, muF: 3.35, muR: 3.5, C: 40, steer: 0.5, brk: 3.2 },
};
const LF = 0.022, LR = 0.022, L = LF + LR, IZ = 0.00052, HCG = 0.25; // HCG: quota baricentro / passo
export function carStep(c, spec, inp, dt, gripMul) {
  // c: {vx, vy, r, a, x, z, steer, ax, ay, slip}
  const sub = Math.max(1, Math.ceil(dt / (1 / 480))), h = dt / sub;
  // sterzo progressivo: meno angolo ad alta velocità
  const target = inp.steer * spec.steer / (1 + Math.max(0, c.vx) * 1.1);
  c.steer += (target - c.steer) * Math.min(1, dt * 10);
  let slipMax = 0;
  for (let k = 0; k < sub; k++) {
    const vx = c.vx, vy = c.vy, r = c.r, d = c.steer;
    // forza longitudinale (sulle ruote posteriori)
    let Fx = 0;
    if (inp.gas > 0) Fx += inp.gas * spec.acc * Math.max(0, 1 - Math.max(0, vx) / spec.vmax);
    if (inp.brake > 0) Fx += vx > 0.03 ? -spec.brk * inp.brake : -0.9 * inp.brake * (vx > -0.3 ? 1 : 0);
    if (!inp.gas && !inp.brake) Fx -= Math.sign(vx) * Math.min(Math.abs(vx) / h, 0.45);
    Fx -= vx * Math.abs(vx) * 0.25;
    // trasferimento di carico
    const wf = THREE_clamp(0.5 - HCG * (c.ax || 0) / 6, 0.25, 0.75), wr = 1 - wf;
    const fMaxF = spec.muF * wf * 2 * gripMul, fMaxR = spec.muR * wr * 2 * gripMul;
    // cerchio d'aderenza posteriore: la trazione "ruba" aderenza laterale
    const FxR = THREE_clamp(Fx, -fMaxR, fMaxR);
    const latR = Math.sqrt(Math.max(0, fMaxR * fMaxR - FxR * FxR));
    const avx = Math.max(Math.abs(vx), 0.1), sv = vx >= 0 ? 1 : -1;
    const aF = Math.atan2(vy + LF * r, avx) - d * sv;
    const aR = Math.atan2(vy - LR * r, avx);
    let Fyf = THREE_clamp(-spec.C * aF * wf * 2, -fMaxF, fMaxF);
    let Fyr = THREE_clamp(-spec.C * aR * wr * 2, -latR, latR);
    slipMax = Math.max(slipMax, Math.abs(aR) * (Math.abs(vx) > 0.15 ? 1 : 0), Math.abs(Fx) > fMaxR * 0.98 && Math.abs(vx) < 0.4 ? 0.3 : 0);
    let ax = FxR - Fyf * Math.sin(d) + vy * r;
    let ay = Fyf * Math.cos(d) + Fyr - vx * r;
    const rd = (LF * Fyf * Math.cos(d) - LR * Fyr) / IZ;
    c.vx += ax * h; c.vy += ay * h; c.r += rd * h;
    // a bassa velocità: modello cinematico (niente instabilità da fermo)
    const kin = Math.max(0, 1 - Math.abs(c.vx) / 0.15);
    if (kin > 0) { c.r += ((c.vx * Math.tan(d) / L) - c.r) * kin; c.vy *= 1 - kin; }
    // aiuto alla stabilità: oltre ~30° di derapata smorza l'imbardata (niente testacoda continui)
    const beta = Math.atan2(c.vy, Math.max(Math.abs(c.vx), 0.05));
    if (Math.abs(beta) > 0.5) { c.r *= 0.985; c.vy *= 0.995; }
    c.ax = FxR; c.ay = Fyf + Fyr;
    c.a += c.r * h;
    const ca = Math.cos(c.a), sa = Math.sin(c.a);
    c.x += (c.vx * ca - c.vy * sa) * h; c.z += (c.vx * sa + c.vy * ca) * h;
  }
  c.slip = slipMax;
  c.v = c.vx;
}
function THREE_clamp(v, a, b) { return v < a ? a : v > b ? b : v; }

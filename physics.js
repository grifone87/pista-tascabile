// Auto da slot 1:32, valori a grandezza vera (metri, secondi). Riferimento: auto digitali 1:32
// lunghe circa 15 cm e pesanti 70-90 g, motore elettrico con magnete posteriore.
//   acc  spunto del motore (m/s² da fermo a grilletto pieno)
//   vmax velocità a grilletto pieno con velocità 10 (m/s; 3,5 m/s = circa 400 km/h "in scala")
//   grip accelerazione laterale prima di uscire dalla guida (gomme + magnete, m/s²)
//   brk  freno motore quando lasci il grilletto (m/s² con freno 10)
//   slide quanto la coda si allarga vicino al limite
// Auto e nomi originali.
export const CARS = {
  saetta:  { name: 'Saetta',  desc: 'Magnete forte: tiene bene in curva, meno veloce', acc: 8.5, vmax: 3.3, grip: 15.5, brk: 11, slide: 0.3, mass: 78 },
  bisonte: { name: 'Bisonte', desc: 'Motore potente, magnete leggero: la coda scappa', acc: 11, vmax: 3.6, grip: 12.5, brk: 10, slide: 0.55, mass: 92 },
  freccia: { name: 'Freccia', desc: 'La più veloce in rettilineo, va frenata prima',   acc: 8, vmax: 4.0, grip: 13.8, brk: 12, slide: 0.4, mass: 71 },
};
// Come sulle centraline digitali: velocità e freno regolabili da 1 a 10 per ogni auto
export function tuned(spec, speed = 10, brake = 10) {
  return { ...spec, vmax: spec.vmax * (0.5 + 0.05 * speed), acc: spec.acc * (0.6 + 0.04 * speed), brk: spec.brk * (0.3 + 0.07 * brake) };
}

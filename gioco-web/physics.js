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
  grifo:   { name: 'Grifo',   desc: 'Pesante, freni fortissimi: stabile negli urti',   acc: 9, vmax: 3.45, grip: 14.6, brk: 14, slide: 0.25, mass: 96 },
  lampo:   { name: 'Lampo',   desc: 'Leggerissima e scattante, ma nervosa',            acc: 11.5, vmax: 3.85, grip: 12, brk: 9, slide: 0.65, mass: 64 },
  scuola:  { name: 'Scuola',  desc: 'Per imparare: lenta e incollata alla pista',         acc: 6.5, vmax: 2.7, grip: 16.5, brk: 13, slide: 0.15, mass: 82 },
};
// Magnete come sulle auto vere: forte (più tenuta, un filo più lenta), normale, tolto (si guida di traverso)
export const MAGNETS = [['forte', 1.14, 0.97, 0.7], ['normale', 1, 1, 1], ['tolto', 0.7, 1.02, 1.7]];
// Come sulle centraline digitali: velocità e freno regolabili da 1 a 10 per ogni auto
export function tuned(spec, speed = 10, brake = 10, mag = 1) {
  const [, g, v, sl] = MAGNETS[mag] || MAGNETS[1];
  return { ...spec, vmax: spec.vmax * (0.5 + 0.05 * speed) * v, acc: spec.acc * (0.6 + 0.04 * speed), brk: spec.brk * (0.3 + 0.07 * brake) * (0.85 + 0.15 * g), grip: spec.grip * g, slide: spec.slide * sl };
}

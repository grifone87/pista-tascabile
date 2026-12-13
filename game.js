import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
import { XRControllerModelFactory } from 'three/addons/webxr/XRControllerModelFactory.js';
import { XRHandModelFactory } from 'three/addons/webxr/XRHandModelFactory.js';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { CARS, MAGNETS, tuned } from './physics.js?v=12';
import { DS, W, LANE, WS, CAR_LEN, prepTrack, laneZones, newRacer, placeOnGrid, slotStep, autopilot, bumpOn, putBack } from './sim.js?v=12';
import { dress, makeMaterials, sharedMaterials, spriteMaterial, boxUV } from './decor.js?v=12';
import { START, analyze, canAdd, autoClose, sampleTrack, PRESETS, PIECE_NAMES } from './track.js?v=12';

// ---------- versione (si alza a ogni pubblicazione, si vede in alto nel gioco) ----------
const VERSION = 12;

// ---------- costanti di gioco ----------
let LAPS = 6;
const BOT_LEVELS = [['facile', 0.8], ['normale', 0.9], ['difficile', 0.97]];
const COLORS = ['#ff4b2b', '#1f8bff', '#ffc21a', '#22c55e', '#a855f7', '#ff5fa8'];
const PAINTS = ['#e3262b', '#ff7a1a', '#ffc21a', '#1d9b4a', '#1f8bff', '#14306e', '#a855f7', '#f4f4f2', '#1b1c20', '#9aa3ad'];
const TABLE_H = 0.76;            // altezza del tavolo virtuale (m)
const FLOOR_Y = -TABLE_H;        // il pavimento sotto il tavolo
const CS = 2.15;                 // modellini 1:32: circa 15 cm di lunghezza
const $ = id => document.getElementById(id);
for (const el of document.querySelectorAll('.ver')) el.textContent = 'versione ' + VERSION;

// ---------- stato ----------
const S = {
  seq: PRESETS[0][1], samples: [], N: 0, L: 0, zones: [], closed: true, bounds: null, table: { w: 1, d: 1, tw: 1, td: 1 },
  mode: 'build',          // build | check | count | race | done
  placing: false,         // in MR: scegli dove appoggiare la pista
  placed: false, onReal: false, surfY: TABLE_H,
  presetI: 0, botI: 1, color: '', timeTrial: false, saved: [], speedLvl: 10, brakeLvl: 10, quality: 2, qAuto: true, magnet: 1, handPut: false, aid: true, occl: false, menu: '', trackName: '', checked: false, check: null,
  countT: 0, raceT0: 0, fps: 0, rate: 0, rates: [],
  name: 'Pilota', solo: true, msg: '',
};
const me = newRacer({ id: 'me', slot: 0, car: 'saetta', best: 0, last: 0, lapT0: 0, deslots: 0 });
const remotes = new Map();   // id -> {name, slot, st:{...}, mesh, vis}
let bot = null;

// ---------- renderer e scena ----------
const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
renderer.setSize(innerWidth, innerHeight);
renderer.outputColorSpace = THREE.SRGBColorSpace;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1.05;
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFShadowMap;   // ombre morbide costano troppo sul visore
// le ombre del plastico si calcolano solo quando cambia qualcosa (le auto hanno un'ombra morbida propria): più fotogrammi
renderer.shadowMap.autoUpdate = false;
const shadowsDirty = () => { renderer.shadowMap.needsUpdate = true; };
renderer.xr.enabled = true;
// risoluzione nativa e foveazione: lascia margine per i 120 Hz
renderer.xr.setFramebufferScaleFactor(1.0);
renderer.xr.setFoveation(1.0);   // bordi della vista a risoluzione ridotta: molto più fluido, non si nota
$('scene').appendChild(renderer.domElement);

const scene = new THREE.Scene();
const deskBg = new THREE.Color('#1b2230');
scene.background = deskBg;
const pmrem = new THREE.PMREMGenerator(renderer);
scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

const camera = new THREE.PerspectiveCamera(50, innerWidth / innerHeight, 0.02, 60);
camera.position.set(0.3, 1.7, 2.6);
const orbit = new OrbitControls(camera, renderer.domElement);
orbit.target.set(0, 0, 0); orbit.enableDamping = true; orbit.maxPolarAngle = 1.45;
orbit.minDistance = 0.25; orbit.maxDistance = 6;

scene.add(new THREE.HemisphereLight('#ffffff', '#6a5a48', 0.6));
const sun = new THREE.DirectionalLight('#fff6e8', 2.4);
sun.castShadow = true;
sun.shadow.mapSize.set(1024, 1024);
sun.shadow.bias = -0.0004; sun.shadow.normalBias = 0.01;
const sc = sun.shadow.camera; sc.left = sc.bottom = -2.4; sc.right = sc.top = 2.4; sc.near = 0.1; sc.far = 8;
scene.add(sun, sun.target);

// radice della pista (ancorata nella stanza, misure vere), contenuto (centrato) e tavolo
const trackRoot = new THREE.Group(); trackRoot.scale.setScalar(WS); scene.add(trackRoot);
const content = new THREE.Group(); trackRoot.add(content);
const trackMesh = new THREE.Group(); content.add(trackMesh);
const tableG = new THREE.Group(); trackRoot.add(tableG);

// pavimento: in MR solo le ombre sul pavimento vero, sul monitor un parquet
const floorG = new THREE.Group(); floorG.position.y = FLOOR_Y; trackRoot.add(floorG);
const shadowCatcher = new THREE.Mesh(new THREE.PlaneGeometry(8, 8), new THREE.ShadowMaterial({ opacity: 0.35 }));
shadowCatcher.rotation.x = -Math.PI / 2; shadowCatcher.receiveShadow = true;
floorG.add(shadowCatcher);
const texLoader = new THREE.TextureLoader();
function loadTex(name, rep, srgb = true) { const t = texLoader.load('./assets/' + name + '?v=' + VERSION, () => shadowsDirty()); t.wrapS = t.wrapT = THREE.RepeatWrapping; t.anisotropy = 8; if (srgb) t.colorSpace = THREE.SRGBColorSpace; if (rep) t.repeat.set(rep, rep); return t; }
const deskFloor = new THREE.Mesh(new THREE.CircleGeometry(4, 64), new THREE.MeshStandardMaterial({ map: loadTex('parquet.jpg', 4), roughness: 0.6 }));
deskFloor.rotation.x = -Math.PI / 2; deskFloor.position.y = -0.001; deskFloor.receiveShadow = true;
floorG.add(deskFloor);

// ---------- texture procedurali ----------
function canvasTex(w, h, draw, repeat) {
  const c = document.createElement('canvas'); c.width = w; c.height = h;
  draw(c.getContext('2d'), w, h);
  const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; t.anisotropy = 8;
  if (repeat) { t.wrapS = t.wrapT = THREE.RepeatWrapping; }
  return t;
}
function woodTexture() {
  const t = canvasTex(512, 512, (g, w, h) => {
    g.fillStyle = '#5b3a24'; g.fillRect(0, 0, w, h);
    for (let i = 0; i < 90; i++) {
      g.strokeStyle = `rgba(${40 + Math.random() * 40},${20 + Math.random() * 20},10,${0.15 + Math.random() * 0.2})`;
      g.lineWidth = 1 + Math.random() * 3; g.beginPath();
      const y = Math.random() * h; g.moveTo(0, y);
      for (let x = 0; x <= w; x += 32) g.lineTo(x, y + Math.sin(x * 0.02 + i) * 6);
      g.stroke();
    }
    for (let k = 1; k < 4; k++) { g.fillStyle = 'rgba(30,15,5,.35)'; g.fillRect(0, k * h / 4, w, 2); }
  }, true);
  t.repeat.set(3, 3); return t;
}
// asfalto fine, senza righe: le corsie le disegnano scanalature e binari
const asphaltTex = canvasTex(512, 512, (g, w, h) => {
  g.fillStyle = '#3b3e44'; g.fillRect(0, 0, w, h);
  for (let i = 0; i < 40; i++) { g.fillStyle = `rgba(${Math.random() < 0.5 ? '20,20,24' : '90,92,98'},.06)`; g.beginPath(); g.arc(Math.random() * w, Math.random() * h, 12 + Math.random() * 50, 0, 7); g.fill(); }
  for (let i = 0; i < 16000; i++) { const v = 40 + Math.random() * 55; g.fillStyle = `rgba(${v},${v},${v + 4},.75)`; g.fillRect(Math.random() * w, Math.random() * h, 1.3, 1.3); }
}, true);
// piano del tavolo: compensato di betulla con venature
const tableTex = canvasTex(1024, 1024, (g, w, h) => {
  g.fillStyle = '#b98a5c'; g.fillRect(0, 0, w, h);
  for (let i = 0; i < 260; i++) {
    const y = Math.random() * h, a = 0.05 + Math.random() * 0.12;
    g.strokeStyle = `rgba(${110 + Math.random() * 40},${70 + Math.random() * 25},${35 + Math.random() * 20},${a})`;
    g.lineWidth = 1 + Math.random() * 4; g.beginPath(); g.moveTo(0, y);
    for (let x = 0; x <= w; x += 24) g.lineTo(x, y + Math.sin(x * 0.006 + i) * 10 + Math.sin(x * 0.03 + i * 3) * 2);
    g.stroke();
  }
  for (let i = 0; i < 6; i++) { const x = Math.random() * w, y = Math.random() * h; const gr = g.createRadialGradient(x, y, 2, x, y, 26); gr.addColorStop(0, 'rgba(90,50,20,.35)'); gr.addColorStop(1, 'rgba(90,50,20,0)'); g.fillStyle = gr; g.beginPath(); g.ellipse(x, y, 40, 14, 0, 0, 7); g.fill(); }
}, true);
const checkerTex = canvasTex(128, 32, (g, w, h) => {
  for (let x = 0; x < 16; x++) for (let y = 0; y < 4; y++) { g.fillStyle = (x + y) % 2 ? '#111' : '#fff'; g.fillRect(x * 8, y * 8, 8, 8); }
});

// ---------- materiali ----------
const grassTex = canvasTex(256, 256, (g, w, h) => {
  g.fillStyle = '#4c9a3c'; g.fillRect(0, 0, w, h);
  for (let i = 0; i < 4000; i++) { const v = Math.random(); g.fillStyle = `rgba(${v > .5 ? 120 : 30},${v > .5 ? 190 : 110},${v > .5 ? 80 : 40},.5)`; g.fillRect(Math.random() * w, Math.random() * h, 1.5, 3); }
}, true);
const M = {
  grass: new THREE.MeshStandardMaterial({ map: grassTex, roughness: 0.95 }),
  tyreR: new THREE.MeshStandardMaterial({ color: '#d62828', roughness: 0.6 }),
  tyreW: new THREE.MeshStandardMaterial({ color: '#f1f1f1', roughness: 0.6 }),
  tyreK: new THREE.MeshStandardMaterial({ color: '#1b1b1b', roughness: 0.85 }),
  cone: new THREE.MeshStandardMaterial({ color: '#ff7a1a', roughness: 0.5 }),
  leaf: new THREE.MeshStandardMaterial({ color: '#2f8f3a', roughness: 0.8, flatShading: true }),
  leaf2: new THREE.MeshStandardMaterial({ color: '#57b346', roughness: 0.8, flatShading: true }),
  leafY: new THREE.MeshStandardMaterial({ color: '#e8c23a', roughness: 0.8, flatShading: true }),
  glove: new THREE.MeshPhysicalMaterial({ color: '#f4f5f7', roughness: 0.45, clearcoat: 0.6 }),
  cuff: new THREE.MeshStandardMaterial({ color: '#e23b3b', roughness: 0.5 }),
  trunk: new THREE.MeshStandardMaterial({ color: '#7b4a2a', roughness: 0.9 }),
  stand: new THREE.MeshStandardMaterial({ color: '#9aa7b8', roughness: 0.6, metalness: 0.2 }),
  roofS: new THREE.MeshStandardMaterial({ color: '#1f6feb', roughness: 0.4 }),
  chrome: new THREE.MeshStandardMaterial({ color: '#ffffff', metalness: 1, roughness: 0.12 }),
  plateA: new THREE.MeshStandardMaterial({ color: '#e8edf2', roughness: 0.45 }),
  plateB: new THREE.MeshStandardMaterial({ color: '#d7e0e8', roughness: 0.45 }),
  road: new THREE.MeshStandardMaterial({ map: loadTex('track_a.jpg'), normalMap: loadTex('track_n.jpg', 0, false), normalScale: new THREE.Vector2(0.6, 0.6), roughnessMap: loadTex('track_rm.jpg', 0, false), metalnessMap: loadTex('track_rm.jpg', 0, false), roughness: 1, metalness: 1, side: THREE.DoubleSide }),
  curb: new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 0.5, side: THREE.DoubleSide }),
  rail: new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 0.35, side: THREE.DoubleSide }),
  checker: new THREE.MeshStandardMaterial({ map: checkerTex, roughness: 0.6 }),
  post: new THREE.MeshStandardMaterial({ color: '#f3f4f6', roughness: 0.3, metalness: 0.2 }),
  tire: new THREE.MeshStandardMaterial({ color: '#16171a', roughness: 0.8 }),
  hub: new THREE.MeshStandardMaterial({ color: '#d9dde3', metalness: 0.9, roughness: 0.25 }),
  glass: new THREE.MeshPhysicalMaterial({ color: '#0d1420', metalness: 0.2, roughness: 0.05, clearcoat: 1 }),
  head: new THREE.MeshStandardMaterial({ color: '#fffbe6', emissive: '#fff3c0', emissiveIntensity: 1.5 }),
  tail: new THREE.MeshStandardMaterial({ color: '#ff2030', emissive: '#ff1020', emissiveIntensity: 1.2 }),
};

// ---------- costruzione della mesh del circuito ----------
function ribbon(pts, closed, offA, offB, yA, yB, colorFn, vertical, vTile = 0.15, d0 = 0) {
  // striscia tra due offset laterali (o verticale tra due altezze)
  const n = pts.length, cnt = closed ? n + 1 : n;
  const pos = [], uv = [], col = [], idx = [];
  let dist = d0;
  for (let i = 0; i < cnt; i++) {
    const p = pts[i % n];
    if (i > 0) { const q = pts[(i - 1) % n]; dist += Math.hypot(p.x - q.x, p.z - q.z); }
    const rx = -Math.sin(p.a), rz = Math.cos(p.a);
    pos.push(p.x + rx * offA, yA, p.z + rz * offA, p.x + rx * offB, yB, p.z + rz * offB);
    uv.push(0, dist / vTile, 1, dist / vTile);
    if (colorFn) { const c = colorFn(i % n, dist); col.push(c.r, c.g, c.b, c.r, c.g, c.b); }
    if (i < cnt - 1) { const a = i * 2; idx.push(a, a + 2, a + 1, a + 1, a + 2, a + 3); }
  }
  const g = new THREE.BufferGeometry();
  g.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3));
  g.setAttribute('uv', new THREE.Float32BufferAttribute(uv, 2));
  if (colorFn) g.setAttribute('color', new THREE.Float32BufferAttribute(col, 3));
  g.setIndex(idx); g.computeVertexNormals();
  return g;
}
const cRed = new THREE.Color('#e02424'), cWhite = new THREE.Color('#f5f5f5');
const cRailA = new THREE.Color('#ffd23f'), cRailB = new THREE.Color('#1f6feb');

// numeri pseudo-casuali ripetibili: stessa pista = stesse decorazioni per tutti
function rng(seed) { let s = 0; for (const ch of seed) s = (s * 31 + ch.charCodeAt(0)) >>> 0; return () => ((s = (s * 1664525 + 1013904223) >>> 0) / 4294967296); }
function tree(r) {
  const g = new THREE.Group(), h = 0.045 + r() * 0.04;
  const t = new THREE.Mesh(new THREE.CylinderGeometry(0.0028, 0.0055, h * 0.75, 7), M.trunk); t.position.y = h * 0.37; t.rotation.z = (r() - 0.5) * 0.2; g.add(t);
  // ramo laterale
  const b = new THREE.Mesh(new THREE.CylinderGeometry(0.0014, 0.0024, h * 0.35, 5), M.trunk); b.position.set(0.006, h * 0.6, 0); b.rotation.z = -0.8; g.add(b);
  // chioma a nuvola: tre-cinque sfere sfaccettate, ogni tanto una gialla
  const n = 3 + Math.floor(r() * 3);
  for (let i = 0; i < n; i++) {
    const rad = 0.012 + r() * 0.01, a = r() * 6.28, d = i ? 0.008 + r() * 0.01 : 0;
    const c = new THREE.Mesh(new THREE.IcosahedronGeometry(rad, 1), r() < 0.12 ? M.leafY : (r() < 0.5 ? M.leaf : M.leaf2));
    c.position.set(Math.cos(a) * d, h * 0.82 + r() * 0.012, Math.sin(a) * d); g.add(c);
  }
  g.traverse(o => { o.castShadow = true; }); return g;
}
function tuft(r) {
  const g = new THREE.Group();
  for (let i = 0; i < 4; i++) { const c = new THREE.Mesh(new THREE.ConeGeometry(0.0012, 0.008 + r() * 0.006, 4), M.leaf2); c.position.set((r() - .5) * 0.006, 0.005, (r() - .5) * 0.006); c.rotation.set((r() - .5) * 0.6, 0, (r() - .5) * 0.6); g.add(c); }
  return g;
}
function tyreStack(n) {
  const g = new THREE.Group();
  for (let i = 0; i < n; i++) { const t = new THREE.Mesh(new THREE.TorusGeometry(0.009, 0.0045, 8, 16), i % 2 ? M.tyreW : M.tyreR); t.rotation.x = Math.PI / 2; t.position.y = 0.004 + i * 0.008; t.castShadow = true; g.add(t); }
  return g;
}
function cone() { const c = new THREE.Mesh(new THREE.ConeGeometry(0.005, 0.016, 10), M.cone); c.position.y = 0.008; c.castShadow = true; return c; }
function grandstand(len) {
  const g = new THREE.Group();
  for (let i = 0; i < 3; i++) { const s = new THREE.Mesh(new THREE.BoxGeometry(len, 0.012, 0.018), M.stand); s.position.set(0, 0.006 + i * 0.012, -i * 0.016); s.castShadow = s.receiveShadow = true; g.add(s); }
  const crowd = new THREE.InstancedMesh(new THREE.SphereGeometry(0.0035, 6, 4), new THREE.MeshStandardMaterial({ roughness: 0.6 }), 60);
  const col = new THREE.Color(), m4 = new THREE.Matrix4(); let k = 0;
  for (let i = 0; i < 3; i++) for (let j = 0; j < 20; j++) {
    m4.makeTranslation(-len / 2 + 0.008 + j * (len - 0.016) / 19, 0.017 + i * 0.012, -i * 0.016 - 0.002);
    crowd.setMatrixAt(k, m4); crowd.setColorAt(k++, col.setHSL(Math.random(), 0.7, 0.55));
  }
  g.add(crowd);
  const roof = new THREE.Mesh(new THREE.BoxGeometry(len + 0.01, 0.003, 0.06), M.roofS); roof.position.set(0, 0.075, -0.016); roof.castShadow = true; g.add(roof);
  for (const s of [-1, 1]) { const p = new THREE.Mesh(new THREE.CylinderGeometry(0.002, 0.002, 0.075, 6), M.post); p.position.set(s * len / 2, 0.037, -0.04); g.add(p); }
  return g;
}
// unisce i pezzi fermi con lo stesso materiale: molte meno chiamate di disegno, più fluido sul Quest
function batchStatic() {
  trackMesh.updateMatrixWorld(true);
  const inv = new THREE.Matrix4().copy(trackMesh.matrixWorld).invert(), groups = new Map(), drop = [];
  const skip = dressInfo?.d?.group; // il paese è già unito per materiale e deve restare separato per poterlo spegnere
  trackMesh.traverse(o => {
    if (!o.isMesh || o.isInstancedMesh || Array.isArray(o.material)) return;
    for (let p = o; p; p = p.parent) if (p === skip) return;
    const g = o.geometry.index ? o.geometry.toNonIndexed() : o.geometry.clone();
    for (const k of Object.keys(g.attributes)) if (!['position', 'normal', 'uv', 'color'].includes(k)) g.deleteAttribute(k);
    g.applyMatrix4(new THREE.Matrix4().multiplyMatrices(inv, o.matrixWorld));
    const key = o.material.uuid + '|' + Object.keys(g.attributes).sort().join(',');
    if (!groups.has(key)) groups.set(key, { mat: o.material, list: [], shadow: o.castShadow }); groups.get(key).list.push(g); drop.push(o);
  });
  for (const o of drop) o.parent.remove(o);
  for (const { mat, list, shadow } of groups.values()) {
    const m = new THREE.Mesh(mergeGeometries(list), mat); m.castShadow = shadow; m.receiveShadow = true; trackMesh.add(m);
  }
}
// ---------- materiali della pista vera ----------
Object.assign(M, {
  line: new THREE.MeshStandardMaterial({ vertexColors: true, roughness: 0.6, side: THREE.DoubleSide }),
  groove: new THREE.MeshStandardMaterial({ color: '#08090b', roughness: 0.9, side: THREE.DoubleSide }),
  braid: new THREE.MeshStandardMaterial({ color: '#c9ccd1', metalness: 1, roughness: 0.32, side: THREE.DoubleSide }),
  skirt: new THREE.MeshStandardMaterial({ color: '#1d1f23', roughness: 0.8, side: THREE.DoubleSide }),
  joint: new THREE.MeshStandardMaterial({ color: '#15171a', roughness: 0.9 }),
  tableTop: new THREE.MeshLambertMaterial({ map: loadTex('ground.jpg'), normalMap: loadTex('ground_n.jpg', 0, false), color: '#c9bda4' }),
  tableLeg: new THREE.MeshLambertMaterial({ map: loadTex('wood.jpg') }),
  sponda: new THREE.MeshLambertMaterial({ map: loadTex('wood.jpg'), normalMap: loadTex('wood_n.jpg', 0, false), color: '#d9c7ad' }),
  lcMark: new THREE.MeshStandardMaterial({ color: '#facc15', roughness: 0.5 }),
});
const TY = 0.009;                 // spessore dei pezzi di pista (9 mm)
const MARGIN = 0.2;               // spazio tra pista e sponde
const smooth01 = t => t * t * (3 - 2 * t);
// tratti consecutivi di campioni con la stessa curva (per cordoli e sponde)
function curveRuns(P, closed) {
  const N = P.length, out = []; let cur = null;
  for (let i = 0; i < N; i++) {
    const p = P[i];
    if (p.c && cur && cur.c === p.c) cur.pts.push(p);
    else { if (cur) out.push(cur); cur = p.c ? { c: p.c, pts: [p], i0: i } : null; }
  }
  if (cur) out.push(cur);
  for (const r of out) { const j = (r.i0 + r.pts.length) % N; if (closed || j > r.i0) r.pts.push(P[j]); }
  return out;
}
// tribuna e pubblico sul bordo del tavolo, lungo il rettilineo di partenza (solo se c'è spazio)
function decorate() {
  const P = S.samples; if (!S.closed || P.length < 40) return;
  const p0 = P[17], N = P.length;
  for (const side of [-1, 1]) {
    const off = W / 2 + 0.11, gx = p0.x - Math.sin(p0.a) * off * side, gz = p0.z + Math.cos(p0.a) * off * side;
    let free = true;
    for (let i = 0; i < N && free; i += 3) if ((P[i].x - gx) ** 2 + (P[i].z - gz) ** 2 < 0.2 ** 2) free = false;
    if (!free) continue;
    const gs = grandstand(0.3); gs.scale.setScalar(1.25); gs.rotation.y = -p0.a + (side > 0 ? Math.PI : 0); gs.position.set(gx, 0, gz); trackMesh.add(gs);
    return;
  }
}
const TILE = 0.1725;               // la texture della pista si ripete ogni mezzo rettilineo (345 mm / 2)
const DM = makeMaterials(loadTex), SHARED = sharedMaterials(DM, loadTex);
const spriteTex = loadTex('sprites.png'); spriteTex.wrapS = spriteTex.wrapT = THREE.ClampToEdgeWrapping; spriteTex.anisotropy = 4;
const sprMat = spriteMaterial(spriteTex);
let ATLAS = [];
fetch('./assets/sprites.json?v=' + VERSION).then(r => r.json()).then(j => { ATLAS = j; if (S.samples.length) buildTrackMesh(); }).catch(() => { });
let dressInfo = null;
// ---------- arredo a mano: case, figure e oggetti messi dove vuoi (salvati con il tracciato, condivisi online) ----------
const DECOR_KINDS = [['house', 'Casa'], ['church', 'Chiesa'], ['tree', 'Albero'], ['marshal', 'Commissario'], ['people', 'Pubblico'], ['bale', 'Balle di paglia'], ['tyres', 'Gomme'], ['bush', 'Cespuglio'], ['rock', 'Roccia']];
S.decorMap = {}; S.edit = { tool: 'house', held: -1, last: -1 };
try { S.decorMap = JSON.parse(localStorage.getItem('pt-decor') || '{}') || {}; } catch (e) { }
function decorOf(seq = S.seq) { return S.decorMap[seq] || { auto: true, items: [] }; }
function setDecor(d, broadcast = true) {
  S.decorMap[S.seq] = d; try { localStorage.setItem('pt-decor', JSON.stringify(S.decorMap)); } catch (e) { }
  buildTrackMesh();
  if (broadcast && net.isHost) net.broadcast({ t: 'decor', seq: S.seq, decor: d });
}
function decorAt(x, z) {
  // x, z in coordinate della pista: aggiungi, sposta o togli secondo lo strumento scelto
  const d = JSON.parse(JSON.stringify(decorOf())), b = S.bounds, ed = S.edit;
  if (!b || x < b.x0 + 0.02 || x > b.x1 - 0.02 || z < b.z0 + 0.02 || z > b.z1 - 0.02) { flash('Fuori dal tavolo'); return; }
  let near = -1, nd = 0.07; d.items.forEach((it, i) => { const q = Math.hypot(it.x - x, it.z - z); if (q < nd) { nd = q; near = i; } });
  let onTrack = false, ang = 0, best = 9;
  for (let i = 0; i < S.N; i += 4) { const p = S.samples[i], q = Math.hypot(p.x - x, p.z - z); if (q < best) { best = q; ang = Math.atan2(p.z - z, p.x - x); } }
  onTrack = best < W / 2 + 0.012;
  if (ed.tool === 'del') { if (near < 0) { flash('Tocca un oggetto messo a mano per toglierlo'); return; } d.items.splice(near, 1); beep(380, 0.06); setDecor(d); return; }
  if (ed.tool === 'move') {
    if (ed.held < 0) { if (near < 0) { flash('Tocca un oggetto messo a mano per prenderlo'); return; } ed.held = near; ed.last = near; beep(520, 0.05); flash('Preso: ora tocca dove metterlo'); return; }
    if (onTrack) { flash('Non sulla pista: scegli un punto del terreno'); return; }
    const it = d.items[ed.held]; if (it) { it.x = x; it.z = z; } ed.held = -1; beep(700, 0.05); setDecor(d); return;
  }
  if (onTrack) { flash('Non sulla pista: scegli un punto del terreno'); return; }
  const v = Math.floor(Math.random() * 1000);
  d.items.push({ k: ed.tool, v, x: +x.toFixed(4), z: +z.toFixed(4), r: +(-ang + Math.PI / 2).toFixed(3) });
  ed.last = d.items.length - 1; beep(700, 0.05); setDecor(d);
}

// ---------- modelli 3D di Matteo (GLB) ----------
// assets/modelli/elenco.json dice quali file usare per ogni tipo, es. { "house": ["casa_1.glb"], "church": ["chiesa.glb"] }.
// Ogni modello viene portato alla misura giusta in scala 1:32 (altezza qui sotto), appoggiato a terra e unito per materiale.
const MODEL_H = { house: 0.11, church: 0.24, marshal: 0.056, people: 0.056, bale: 0.012, tyres: 0.03, bush: 0.035, rock: 0.025, tree: 0.14 };
const MODELS = {};
function shrinkTex(t) {
  const im = t?.image; if (!im || !(im.width > 1024 || im.height > 1024)) return t;
  const k = 1024 / Math.max(im.width, im.height), c = document.createElement('canvas'); c.width = Math.round(im.width * k); c.height = Math.round(im.height * k);
  c.getContext('2d').drawImage(im, 0, 0, c.width, c.height); t.image = c; t.needsUpdate = true; return t;
}
function prepModel(scene, type, extraScale = 1, real = 0) {
  scene.updateMatrixWorld(true);
  const by = new Map(), box = new THREE.Box3();
  scene.traverse(o => {
    if (!o.isMesh) return;
    const mats = Array.isArray(o.material) ? o.material : [o.material];
    let g = o.geometry.index ? o.geometry.toNonIndexed() : o.geometry.clone();
    for (const k of Object.keys(g.attributes)) if (!['position', 'normal', 'uv'].includes(k)) g.deleteAttribute(k);
    if (!g.attributes.normal) g.computeVertexNormals();
    if (!g.attributes.uv) g.setAttribute('uv', new THREE.Float32BufferAttribute(new Float32Array(g.attributes.position.count * 2), 2));
    g.applyMatrix4(o.matrixWorld);
    const groups = g.groups.length && mats.length > 1 ? g.groups : [{ start: 0, count: g.attributes.position.count, materialIndex: 0 }];
    for (const gr of groups) {
      const m0 = mats[gr.materialIndex] || mats[0], m = SHARED[m0.name] || m0;
      if (m === m0) for (const k of ['map', 'normalMap', 'roughnessMap', 'metalnessMap', 'emissiveMap', 'aoMap']) if (m[k]) shrinkTex(m[k]);
      const sub = groups.length > 1 ? new THREE.BufferGeometry() : g;
      if (groups.length > 1) for (const k of Object.keys(g.attributes)) { const a = g.attributes[k]; sub.setAttribute(k, new THREE.BufferAttribute(a.array.slice(gr.start * a.itemSize, (gr.start + gr.count) * a.itemSize), a.itemSize)); }
      if (!by.has(m)) by.set(m, []); by.get(m).push(sub);
    }
  });
  const pieces = [];
  for (const [mat, list] of by) { const geo = mergeGeometries(list); if (geo) { geo.computeBoundingBox(); box.union(geo.boundingBox); pieces.push({ geo, mat }); } }
  if (!pieces.length) return null;
  // real: modello in metri veri, ridotto di quella scala (es. 64 per le case di sfondo); altrimenti altezza fissa per tipo
  const size = box.getSize(new THREE.Vector3()), k = real ? extraScale / real : (MODEL_H[type] || 0.05) * extraScale / Math.max(1e-6, size.y);
  // i modelli in metri veri (Blender) hanno il suolo a quota 0: si appoggiano lì, e le parti sotto (zoccoli, scale) finiscono nel terreno
  const base = real && box.min.y < 0 && box.max.y > 0 ? 0 : box.min.y;
  const c = box.getCenter(new THREE.Vector3()), m = new THREE.Matrix4().makeScale(k, k, k).multiply(new THREE.Matrix4().makeTranslation(-c.x, -base, -c.z));
  let tris = 0;
  for (const p of pieces) { p.geo.applyMatrix4(m); p.geo.computeBoundingSphere(); tris += p.geo.attributes.position.count / 3; }
  return { pieces, tris: Math.round(tris), type, rad: Math.hypot(size.x, size.z) * k / 2 + 0.008 };
}
let modelRebuild = 0;
fetch('./assets/modelli/elenco.json?v=' + VERSION).then(r => r.ok ? r.json() : {}).then(list => {
  const gl = new GLTFLoader();
  for (const [type, files] of Object.entries(list)) {
    if (!MODEL_H[type] || !Array.isArray(files)) continue;
    for (const f of files) {
      const name = typeof f === 'string' ? f : f.file, sc = (typeof f === 'object' && f.scale) || 1, real = (typeof f === 'object' && f.real) || 0;
      gl.load('./assets/modelli/' + name + '?v=' + VERSION, g => {
        const mod = prepModel(g.scene, type, sc, real); if (!mod) return;
        (MODELS[type] ||= []).push(mod);
        clearTimeout(modelRebuild); modelRebuild = setTimeout(() => { if (S.samples.length) buildTrackMesh(); }, 300);
      }, undefined, () => console.warn('modello non caricato', name));
    }
  }
}).catch(() => { });
function buildTrackMesh() {
  trackMesh.clear();
  const a = analyze(S.seq), pts = S.samples, closed = S.closed, N = pts.length;
  // area del tavolo: serve prima, per sapere dove mettere il paese
  const b = a.box, cx = (b.x0 + b.x1) / 2, cz = (b.z0 + b.z1) / 2;
  const tw = Math.max(1.0, b.x1 - b.x0 + MARGIN * 2), td = Math.max(0.8, b.z1 - b.z0 + MARGIN * 2);
  S.bounds = { x0: cx - tw / 2 + 0.015, x1: cx + tw / 2 - 0.015, z0: cz - td / 2 + 0.015, z1: cz + td / 2 - 0.015, obs: [] };
  if (N > 1) {
    const road = new THREE.Mesh(ribbon(pts, closed, -W / 2, W / 2, TY, TY, null, false, TILE), M.road); road.receiveShadow = true; trackMesh.add(road);
    // fianchi dei pezzi
    for (const s of [-1, 1]) { const sk = new THREE.Mesh(ribbon(pts, closed, s * W / 2, s * W / 2, 0, TY, null, true), M.skirt); sk.castShadow = true; trackMesh.add(sk); }
    // scanalature diagonali e trecce dei cambi corsia (quelle diritte sono già nella texture)
    const laneStrips = (P, cl, d0, d1) => {
      trackMesh.add(new THREE.Mesh(ribbonOff(P, cl, d0, d1, -0.0025, 0.0025, TY + 0.0003), M.groove));
      for (const s of [-1, 1]) trackMesh.add(new THREE.Mesh(ribbonOff(P, cl, d0, d1, s * 0.0045, s * 0.0085, TY + 0.0004), M.braid));
    };
    for (const z of S.zones) {
      const seg = []; for (let u = z.u0; u <= z.u1; u++) seg.push(pts[u % N]);
      const n = seg.length - 1;
      for (const dir of [1, -1]) laneStrips(seg, false, (i) => dir * LANE * (1 - 2 * smooth01(i / n)));
      // frecce gialle ai lati: qui puoi cambiare corsia
      for (const s of [-1, 1]) {
        const p = seg[Math.floor(n / 2)], m = new THREE.Mesh(new THREE.ConeGeometry(0.008, 0.02, 3).rotateX(Math.PI / 2).rotateY(Math.PI / 2), M.lcMark);
        m.scale.y = 0.15; m.position.set(p.x - Math.sin(p.a) * s * (W / 2 - 0.024), TY + 0.0005, p.z + Math.cos(p.a) * s * (W / 2 - 0.024)); m.rotation.y = -p.a; trackMesh.add(m);
      }
    }
    // cordoli bianchi e rossi in curva, all'interno e all'esterno
    const stripe = (i, d) => (Math.floor(d / 0.03) % 2 ? cRed : cWhite);
    for (const r of curveRuns(pts, closed)) for (const s of [-1, 1]) {
      trackMesh.add(new THREE.Mesh(ribbon(r.pts, false, s * (W / 2 - 0.008), s * (W / 2), TY + 0.0003, TY + 0.0003, stripe), M.curb));
    }
    // giunture tra i pezzi
    for (let i = 1; i < N; i++) if (pts[i].k !== pts[i - 1].k) {
      const p = pts[i], j = new THREE.Mesh(new THREE.BoxGeometry(0.0012, 0.0008, W), M.joint);
      j.position.set(p.x, TY + 0.0001, p.z); j.rotation.y = -p.a; trackMesh.add(j);
    }
  }
  // il paese intorno alla pista (solo a circuito chiuso)
  dressInfo = null;
  if (closed && N > 40 && ATLAS.length) {
    const t0 = performance.now();
    const d = dress({ P: pts, W, box: { x0: S.bounds.x0 + 0.01, x1: S.bounds.x1 - 0.01, z0: S.bounds.z0 + 0.01, z1: S.bounds.z1 - 0.01 }, seed: S.seq, M: DM, atlas: ATLAS, sprMat, shadowMat: blobMat, models: MODELS, user: decorOf().items, auto: decorOf().auto });
    trackMesh.add(d.group); S.bounds.obs = d.obstacles;
    dressInfo = { ...d.counts, ms: Math.round(performance.now() - t0), d };
  }
  batchStatic();
  if (dressInfo) { if (dressInfo.d.sprites) trackMesh.add(dressInfo.d.sprites); if (dressInfo.d.shadows) trackMesh.add(dressInfo.d.shadows); applyQuality(); }
  // linea del traguardo e portale contagiri
  if (N) {
    const p0 = pts[0];
    const line = new THREE.Mesh(new THREE.PlaneGeometry(0.03, W - 0.01), M.checker);
    line.rotation.set(-Math.PI / 2, 0, -p0.a); line.position.set(p0.x, TY + 0.0006, p0.z); trackMesh.add(line);
    gantry.position.set(p0.x, TY, p0.z); gantry.rotation.y = -p0.a; trackMesh.add(gantry);
  }
  // freccia del prossimo pezzo durante la costruzione
  if (!S.closed && S.mode === 'build') {
    const e = a.end, ang = e.h * Math.PI / 6;
    arrow.position.set(e.x + Math.cos(ang) * 0.06, 0.04, e.z + Math.sin(ang) * 0.06);
    arrow.rotation.set(0, -ang, -Math.PI / 2);
    trackMesh.add(arrow);
  }
  // centra la pista sul tavolo e costruisci il tavolo delle misure giuste
  content.position.set(-cx, 0, -cz);
  buildTable(tw, td);
  shadowsDirty();
}
// striscia a distanza variabile dalla mezzeria (per corsie e cambi corsia)
function ribbonOff(P, closed, dFn, _u, o0, o1, y) {
  const pts = P.map((p, i) => { const d = dFn(i); return { x: p.x - Math.sin(p.a) * d, z: p.z + Math.cos(p.a) * d, a: p.a }; });
  // direzione vera della corsia (nei cambi corsia è inclinata)
  for (let i = 0; i < pts.length; i++) { const q = pts[Math.min(pts.length - 1, i + 1)], p = pts[Math.max(0, i - 1)]; if (q !== p) pts[i].a = Math.atan2(q.z - p.z, q.x - p.x); }
  return ribbon(pts, closed, o0, o1, y, y);
}
// tavolo di legno con le sponde bianche (come le piste montate in casa)
function buildTable(w, d) {
  tableG.clear(); S.table = { w, d };
  const th = 0.025, H = TABLE_H;
  M.tableTop.map.repeat.set(w / 0.35, d / 0.35); M.tableTop.normalMap.repeat.copy(M.tableTop.map.repeat);
  const top = new THREE.Mesh(new RoundedBoxGeometry(w, th, d, 2, 0.004), M.tableTop); top.position.y = -th / 2; top.receiveShadow = true; top.castShadow = true; tableG.add(top);
  const ap = new THREE.Mesh(boxUV(new THREE.BoxGeometry(w - 0.12, 0.08, d - 0.12), 0.25), M.tableLeg); ap.position.y = -th - 0.04; ap.castShadow = true; tableG.add(ap);
  for (const sx of [-1, 1]) for (const sz of [-1, 1]) {
    const l = new THREE.Mesh(boxUV(new THREE.BoxGeometry(0.06, H - th, 0.06), 0.25), M.tableLeg);
    l.position.set(sx * (w / 2 - 0.08), -th - (H - th) / 2, sz * (d / 2 - 0.08)); l.castShadow = true; tableG.add(l);
  }
  // sponde: tavole bianche alte 7 cm tutt'intorno
  const sh = 0.07, st = 0.015;
  for (const [sx, sz, lx, lz] of [[0, -1, w, st], [0, 1, w, st], [-1, 0, st, d], [1, 0, st, d]]) {
    const s = new THREE.Mesh(boxUV(new THREE.BoxGeometry(lx, sh, lz), 0.25), M.sponda);
    s.position.set(sx * (w / 2 - st / 2), sh / 2, sz * (d / 2 - st / 2)); s.castShadow = true; s.receiveShadow = true; tableG.add(s);
  }
  mergeByMaterial(tableG); for (const o of tableG.children) { o.castShadow = true; o.receiveShadow = true; }
  tableG.visible = !S.onReal;
}
const arrow = new THREE.Mesh(new THREE.ConeGeometry(0.03, 0.07, 24), new THREE.MeshStandardMaterial({ color: '#22d3ee', emissive: '#0891b2', emissiveIntensity: 0.6 }));

// portale di partenza con tabellone (fa anche da HUD nel mondo)
const board = document.createElement('canvas'); board.width = 512; board.height = 128;
const boardTex = new THREE.CanvasTexture(board); boardTex.colorSpace = THREE.SRGBColorSpace;
const gantry = new THREE.Group();
{
  const h = 0.16, span = W + 0.09;
  for (const s of [-1, 1]) {
    const p = new THREE.Mesh(new THREE.CylinderGeometry(0.006, 0.008, h, 16), M.post);
    p.position.set(0, h / 2, s * span / 2); p.castShadow = true; gantry.add(p);
  }
  const bm = new THREE.MeshBasicMaterial({ map: boardTex, toneMapped: false });
  const b = new THREE.Mesh(new THREE.BoxGeometry(0.012, 0.055, span + 0.02), M.post);
  b.position.y = h; b.castShadow = true; gantry.add(b);
  for (const s of [1, -1]) {
    const f = new THREE.Mesh(new THREE.PlaneGeometry(span + 0.012, 0.049), bm);
    f.position.set(s * 0.0062, h, 0); f.rotation.y = s * Math.PI / 2; gantry.add(f);
  }
  // la faccia +z del box guarda lungo -x dopo la rotazione: ok per chi arriva
}
let boardText = '';
function drawBoard(top, bottom, color = '#22d3ee') {
  const key = top + '|' + bottom + color; if (key === boardText) return; boardText = key;
  const g = board.getContext('2d');
  g.fillStyle = '#0b1220'; g.fillRect(0, 0, 512, 128);
  g.fillStyle = color; g.font = 'bold 64px system-ui,sans-serif'; g.textAlign = 'center'; g.textBaseline = 'middle';
  g.fillText(top, 256, 52);
  g.fillStyle = '#e5e7eb'; g.font = '600 30px system-ui,sans-serif'; g.fillText(bottom, 256, 106);
  boardTex.needsUpdate = true;
}

// ---------- macchinine ----------
const numMats = {};
function numberMat(n) {
  if (numMats[n]) return numMats[n];
  const t = canvasTex(128, 96, (g) => { g.fillStyle = '#fff'; g.beginPath(); g.ellipse(64, 48, 58, 44, 0, 0, 7); g.fill(); g.fillStyle = '#111'; g.font = 'bold 66px system-ui,sans-serif'; g.textAlign = 'center'; g.textBaseline = 'middle'; g.fillText(String(n), 64, 52); });
  return (numMats[n] = new THREE.MeshStandardMaterial({ map: t, transparent: true, roughness: 0.3, polygonOffset: true, polygonOffsetFactor: -2 }));
}
// tre carrozzerie originali: proporzioni diverse per ogni modello
// tre carrozzerie originali, modellate come sezioni morbide lungo la lunghezza (unità modello; ×CS = misure vere)
//   prof: altezza del tetto da dietro (0) a davanti (1); cab: dove sono i vetri
const SHAPES = {
  saetta: { len: 0.068, wid: 0.03, hi: 0.0175, clr: 0.0018, wheel: 0.0056, wb: 0.0195, box: 0.42, prof: [[0, .5], [.08, .6], [.22, .66], [.36, 1], [.55, .98], [.66, .6], [.84, .48], [1, .3]], cab: [.24, .64], wing: false, stripe: false },
  bisonte: { len: 0.071, wid: 0.032, hi: 0.0195, clr: 0.002, wheel: 0.006, wb: 0.021, box: 0.3, prof: [[0, .62], [.1, .66], [.2, .7], [.3, 1], [.5, 1], [.6, .66], [.85, .6], [1, .45]], cab: [.22, .58], wing: false, stripe: true },
  freccia: { len: 0.073, wid: 0.031, hi: 0.015, clr: 0.0016, wheel: 0.0055, wb: 0.022, box: 0.5, prof: [[0, .62], [.1, .58], [.3, .8], [.45, 1], [.6, .95], [.72, .5], [.88, .36], [1, .22]], cab: [.38, .7], wing: true, stripe: false },
};
SHAPES.grifo = { ...SHAPES.bisonte, len: 0.072, wid: 0.033, hi: 0.018, box: 0.36, cab: [.26, .6], wing: true, stripe: false };
SHAPES.lampo = { ...SHAPES.freccia, len: 0.07, wid: 0.03, hi: 0.0135, box: 0.55, cab: [.4, .66], wing: true, stripe: true };
SHAPES.scuola = { ...SHAPES.saetta, hi: 0.0185, box: 0.35, stripe: true };
function profAt(pr, t) { for (let i = 1; i < pr.length; i++) if (t <= pr[i][0]) { const [t0, h0] = pr[i - 1], [t1, h1] = pr[i], k = (t - t0) / (t1 - t0), s = k * k * (3 - 2 * k); return h0 + (h1 - h0) * s; } return pr[pr.length - 1][1]; }
function carBodyGeo(sh, paint, glass, stripe) {
  const NS = 44, NR = 28, pos = [], col = [], idx = [], L = sh.len, W2 = sh.wid / 2;
  for (let i = 0; i <= NS; i++) {
    const t = i / NS, x = -L / 2 + t * L;
    // pianta: musetto e coda arrotondati
    const endR = Math.min(1, Math.min(t, 1 - t) / 0.1), w = W2 * (0.55 + 0.45 * Math.sqrt(Math.max(0, endR)) ) * (t > 0.85 ? 1 - (t - 0.85) * 0.35 : 1);
    const top = sh.clr + (sh.hi - sh.clr) * profAt(sh.prof, t), bot = sh.clr, mid = bot + (top - bot) * 0.45;
    const inCab = t > sh.cab[0] && t < sh.cab[1];
    for (let j = 0; j <= NR; j++) {
      const th = j / NR * Math.PI * 2, c = Math.cos(th), s = Math.sin(th);
      const sc = Math.sign(c) * Math.abs(c) ** sh.box, ss = Math.sign(s) * Math.abs(s) ** sh.box;
      const y = ss > 0 ? mid + (top - mid) * ss : mid + (mid - bot) * ss;
      // fiancata più larga in basso (linea di cintura), più stretta sul tetto
      const narrow = ss > 0 ? 1 - 0.35 * ss ** 2 * (inCab ? 1.4 : 0.6) : 1 - 0.08 * ss * ss;
      const z = w * sc * narrow;
      pos.push(x, y, z);
      const inW = t > sh.cab[0] + 0.02 && t < sh.cab[1] - 0.02, isGlass = inW && ((ss > 0.42 && ss < 0.86 && Math.abs(sc) > 0.25) || (ss >= 0.86 && (t < sh.cab[0] + 0.07 || t > sh.cab[1] - 0.12)));
      const isStripe = stripe && ss > 0.8 && Math.abs(z) < W2 * 0.28 && !isGlass;
      const cc = isGlass ? glass : isStripe ? cWhite : paint;
      col.push(cc.r, cc.g, cc.b);
    }
  }
  for (let i = 0; i < NS; i++) for (let j = 0; j < NR; j++) { const a = i * (NR + 1) + j, b = a + NR + 1; idx.push(a, a + 1, b, a + 1, b + 1, b); }
  const g = new THREE.BufferGeometry();
  g.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3)); g.setAttribute('color', new THREE.Float32BufferAttribute(col, 3));
  g.setIndex(idx); g.computeVertexNormals(); return g;
}
const cGlass = new THREE.Color('#0b1018');
// unisce i pezzi di un gruppo con lo stesso materiale (meno chiamate di disegno: più fps sul Quest)
function mergeByMaterial(grp) {
  const by = new Map();
  for (const o of [...grp.children]) {
    if (!o.isMesh) continue; o.updateMatrix();
    const gg = o.geometry.index ? o.geometry.toNonIndexed() : o.geometry.clone();
    for (const k of Object.keys(gg.attributes)) if (!['position', 'normal', 'uv'].includes(k)) gg.deleteAttribute(k);
    if (!gg.attributes.uv) gg.setAttribute('uv', new THREE.Float32BufferAttribute(new Float32Array(gg.attributes.position.count * 2), 2));
    gg.applyMatrix4(o.matrix);
    if (!by.has(o.material)) by.set(o.material, { list: [], cast: false, recv: false });
    const e = by.get(o.material); e.list.push(gg); e.cast ||= o.castShadow; e.recv ||= o.receiveShadow; grp.remove(o);
  }
  for (const [m, e] of by) { const mm = new THREE.Mesh(mergeGeometries(e.list), m); mm.castShadow = e.cast; mm.receiveShadow = e.recv; grp.add(mm); }
}
function makeCar(color, name, type = 'saetta', num = 1) {
  const sh = SHAPES[type] || SHAPES.saetta, L = sh.len / 2;
  const g = new THREE.Group(), s0 = new THREE.Group(), body = new THREE.Group(); s0.scale.setScalar(CS); g.add(s0); s0.add(body); g.body = body;
  const paint = new THREE.MeshPhysicalMaterial({ color: '#ffffff', vertexColors: true, metalness: 0.35, roughness: 0.25, clearcoat: 1, clearcoatRoughness: 0.05, side: THREE.DoubleSide });
  const pc = new THREE.Color(color);
  const shell = new THREE.Mesh(carBodyGeo(sh, pc, cGlass, sh.stripe), paint); body.add(shell);
  const colorMat = new THREE.MeshPhysicalMaterial({ color, metalness: 0.35, roughness: 0.25, clearcoat: 1 });
  // fari, luci posteriori, prese d'aria
  const tailMat = M.tail.clone(); g.tailMat = tailMat;
  const yl = sh.clr + (sh.hi - sh.clr) * 0.45;
  for (const s of [-1, 1]) {
    const hl = new THREE.Mesh(new THREE.SphereGeometry(0.0026, 12, 8), M.head); hl.scale.set(0.6, 0.55, 1.25); hl.position.set(L - 0.0035, yl + 0.0012, s * sh.wid * 0.3); body.add(hl);
    const tl = new THREE.Mesh(new THREE.BoxGeometry(0.0012, 0.0022, 0.008), tailMat); tl.position.set(-L + 0.0012, yl + 0.002, s * sh.wid * 0.28); body.add(tl);
    const mi = new THREE.Mesh(new RoundedBoxGeometry(0.004, 0.0024, 0.003, 2, 0.001), colorMat);
    mi.position.set(-L + sh.len * sh.cab[1] - 0.003, sh.clr + (sh.hi - sh.clr) * 0.62, s * (sh.wid / 2 * 0.86)); body.add(mi);
    // numero di gara sulle portiere
    const dec = new THREE.Mesh(new THREE.PlaneGeometry(0.011, 0.008), numberMat(num));
    dec.position.set(-L + sh.len * 0.47, yl, s * (sh.wid / 2 + 0.0004)); dec.rotation.y = s > 0 ? 0 : Math.PI; body.add(dec);
  }
  // diffusore e splitter neri
  const diff = new THREE.Mesh(new THREE.BoxGeometry(0.006, 0.002, sh.wid * 0.8), M.tire); diff.position.set(-L + 0.002, sh.clr + 0.001, 0); body.add(diff);
  const sp = new THREE.Mesh(new THREE.BoxGeometry(0.007, 0.001, sh.wid * 0.85), M.tire); sp.position.set(L - 0.003, sh.clr - 0.0002, 0); body.add(sp);
  if (sh.wing) {
    const wing = new THREE.Mesh(new RoundedBoxGeometry(0.008, 0.0012, sh.wid + 0.002, 2, 0.0005), colorMat); wing.position.set(-L + 0.004, sh.hi * 0.82, 0); body.add(wing);
    for (const s of [-1, 1]) { const st = new THREE.Mesh(new THREE.BoxGeometry(0.003, sh.hi * 0.25, 0.0012), M.tire); st.position.set(-L + 0.004, sh.hi * 0.7, s * 0.008); body.add(st); }
  }
  // pilota con il casco, visibile dal vetro
  const helm = new THREE.Mesh(new THREE.SphereGeometry(0.0034, 14, 10), new THREE.MeshStandardMaterial({ color: '#f5f5f5', roughness: 0.3 }));
  helm.position.set(-L + sh.len * (sh.cab[0] + sh.cab[1]) / 2, sh.clr + (sh.hi - sh.clr) * 0.7, -sh.wid * 0.12); helm.scale.setScalar(0.85); body.add(helm);
  // ruote (fuori dalla carrozzeria: non si inclinano)
  g.wheels = []; const r = sh.wheel, wz = sh.wid / 2 - 0.0028;
  for (const [x, z] of [[sh.wb, wz], [sh.wb, -wz], [-sh.wb + 0.001, wz], [-sh.wb + 0.001, -wz]]) {
    const w = new THREE.Group(), spin = new THREE.Group(); w.add(spin);
    const tire = new THREE.Mesh(new THREE.CylinderGeometry(r, r, 0.0052, 24), M.tire); tire.rotation.x = Math.PI / 2;
    const hub = new THREE.Mesh(new THREE.CylinderGeometry(r * 0.66, r * 0.66, 0.0054, 20), M.hub); hub.rotation.x = Math.PI / 2;
    spin.add(tire, hub);
    for (let k = 0; k < 5; k++) { const sk = new THREE.Mesh(new THREE.BoxGeometry(r * 1.2, 0.0009, 0.0057), M.tire); sk.rotation.z = k * Math.PI / 5; spin.add(sk); }
    const cap = new THREE.Mesh(new THREE.CylinderGeometry(r * 0.18, r * 0.18, 0.0059, 10), M.chrome); cap.rotation.x = Math.PI / 2; spin.add(cap);
    mergeByMaterial(spin);
    w.position.set(x, r, z); s0.add(w); g.wheels.push(w);
  }
  // ombra morbida sotto l'auto (le ombre vere restano ferme: più fotogrammi al secondo)
  const blob = new THREE.Mesh(new THREE.PlaneGeometry(sh.len * 1.3, sh.wid * 1.7).rotateX(-Math.PI / 2), blobMat); blob.position.y = 0.0004; blob.renderOrder = 1; s0.add(blob);
  g.traverse(o => { o.castShadow = false; });
  if (name) {
    const c = document.createElement('canvas'); c.width = 256; c.height = 64;
    const x = c.getContext('2d'); x.fillStyle = 'rgba(11,18,32,.8)'; x.beginPath(); x.roundRect(4, 4, 248, 56, 28); x.fill();
    x.fillStyle = color; x.font = 'bold 34px system-ui,sans-serif'; x.textAlign = 'center'; x.textBaseline = 'middle'; x.fillText(name.slice(0, 12), 128, 34);
    const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace;
    const spr = new THREE.Sprite(new THREE.SpriteMaterial({ map: t, depthTest: false })); spr.scale.set(0.12, 0.03, 1); spr.position.y = 0.1; spr.renderOrder = 5; g.add(spr);
  }
  return g;
}
const blobMat = new THREE.MeshBasicMaterial({ map: canvasTex(128, 64, (g) => { const gr = g.createRadialGradient(64, 32, 4, 64, 32, 60); gr.addColorStop(0, 'rgba(0,0,0,.75)'); gr.addColorStop(1, 'rgba(0,0,0,0)'); g.setTransform(1, 0, 0, 0.5, 0, 16); g.fillStyle = gr; g.fillRect(0, -32, 128, 128); }), transparent: true, depthWrite: false, polygonOffset: true, polygonOffsetFactor: -1 });
// posa la macchina sulla pista: coda che si allarga in curva, carrozzeria che si inclina, stop accesi quando lasci il grilletto
function placeMesh(mesh, s, dt = 1) {
  mesh.rotation.order = 'YXZ';
  mesh.position.set(s.x, TY + (s.y || 0), s.z); mesh.rotation.y = -s.a;
  mesh.rotation.x = s.off ? (s.off.roll || 0) : 0;
  const spin = (s.off ? 0 : (s.v || 0)) * dt / (0.0057 * CS);
  for (const w of mesh.wheels) w.children[0].rotation.z -= spin;
  const k = Math.min(1, dt * 10);
  mesh.body.rotation.x += ((s.off ? 0 : -(s.slide || 0) * 0.22) - mesh.body.rotation.x) * k;
  const pitch = (s.thr || 0) > 0.05 ? -0.025 * s.thr : ((s.v || 0) > 0.3 ? 0.02 : 0);
  mesh.body.rotation.z += (-pitch - mesh.body.rotation.z) * k;
  if (mesh.tailMat) mesh.tailMat.emissiveIntensity = (!s.off && (s.thr || 0) < 0.05 && (s.v || 0) > 0.3) ? 5 : 1.2;
  // rimessa in pista dal commissario: lampeggia un attimo
  if (s.marshalT > 0) { s.marshalT = Math.max(0, s.marshalT - dt); mesh.visible = Math.floor(performance.now() / 80) % 2 === 0; } else mesh.visible = true;
}
const colorOf = (slot, c) => (c && /^#[0-9a-f]{6}$/i.test(c) ? c : COLORS[slot % 6]);
let myCar = makeCar(colorOf(0, S.color), null, me.car, 1); content.add(myCar);

// ---------- circuito ----------
function setTrack(seq, broadcast = true) {
  S.seq = seq;
  S.trackName = (allTracks().find(t => t[1] === seq) || [seq.length ? 'Pista libera' : ''])[0];
  const a = analyze(seq);
  S.closed = a.closed && a.ok;
  S.samples = sampleTrack(seq, DS); S.N = S.samples.length;
  S.L = S.N > 1 ? prepTrack(S.samples) : 0;
  S.zones = S.closed ? laneZones(S.samples) : [];
  LAPS = Math.max(5, Math.min(15, Math.round(30 * 1.9 / Math.max(1, S.L))));
  buildTrackMesh();
  resetGrid();
  if (broadcast && net.isHost) net.broadcast({ t: 'track', seq, decor: decorOf(seq) });
  refreshUI();
}
function gridState(slot) { const c = newRacer(); if (S.N > 1) placeOnGrid(c, S.samples, slot); return c; }
function resetGrid() {
  for (const [c, slot] of [[me, me.slot], ...(bot ? [[bot, 1]] : [])]) {
    if (S.N > 1) placeOnGrid(c, S.samples, slot); else Object.assign(c, { x: 0, z: 0, a: 0, y: 0, v: 0, off: null });
    Object.assign(c, { best: 0, last: 0, lapT0: 0, deslots: 0 });
  }
  placeMesh(myCar, me, 0); if (bot) placeMesh(bot.mesh, bot, 0);
}
// ---------- fisica slot ----------
const specOf = c => tuned(CARS[c.car] || CARS.saetta, c === me ? S.speedLvl : 10, c === me ? S.brakeLvl : 10, c === me ? S.magnet : 1);
function others(c) {
  const list = [];
  if (c !== me) list.push(me);
  if (bot && c !== bot) list.push(bot);
  for (const r of remotes.values()) if (r.st && S.mode !== 'build') list.push(r.vis);
  return list;
}
function updateCar(c, thr, dt) {
  if (!S.N || !S.closed) return;
  const o = slotStep(c, specOf(c), thr, dt, S.samples, S.zones, S.bounds, others(c));
  if (o.deslot) onDeslot(c);
  if (o.wall > 0.4) { thump(Math.min(0.6, o.wall * 0.2), 300); if (c === me) fx.impact = Math.min(1, o.wall * 0.3); }
  if (c === me) {
    if (o.blocked) flash('Corsia occupata: cambio annullato');
    if (o.changed) beep(620, 0.05);
  }
  if (o.lap) onLap(c);
}
function onDeslot(c) {
  const mine = c === me;
  sparks(c.x, c.z, 14, 1.2); thump(mine ? 0.6 : 0.3, 200);
  c.deslots = (c.deslots || 0) + 1;
  if (mine) { fx.impact = 1; flash(S.handPut ? 'Fuori pista! Prendila con la mano e rimettila in corsia' : 'Fuori pista! Troppo veloce in curva: il commissario ti rimette in corsia'); }
}
function onLap(c) {
  const t = now();
  if (c.lapT0) {
    c.last = t - c.lapT0; if (!c.best || c.last < c.best) c.best = c.last;
    if (c === me && S.speedLvl === 10) { const r = getRec(); if (!r || c.last < r) { try { localStorage.setItem(recKey(), c.last.toFixed(3)); } catch (e) { } if (r) { flash('Nuovo record sul giro: ' + lapTxt(c.last)); beep(1180, 0.2); } } }
  }
  c.lapT0 = t;
  if (c === me) {
    if (me.laps >= LAPS && !me.fin) { me.fin = t - S.raceT0; S.mode = 'done'; beep(880, 0.4); refreshUI(); }
    else if (me.laps > 0) beep(660, 0.12);
  } else if (c === bot && bot.laps >= LAPS && !bot.fin) bot.fin = t - S.raceT0;
}
const now = () => performance.now() / 1000;

// ---------- avversario guidato dal computer (solo in singolo) ----------
function makeBot() {
  bot = newRacer({ mesh: makeCar(COLORS[1], 'Robo', 'bisonte', 2), car: 'bisonte', fin: 0, slot: 1 });
  content.add(bot.mesh); resetGrid();
}
function updateBot(dt) {
  if (!bot || !S.N || !S.closed) return;
  if (S.mode === 'race' || S.mode === 'done') {
    let thr = 0;
    if (!bot.fin) { const ai = autopilot(bot, specOf(bot), S.samples, S.zones, BOT_LEVELS[S.botI][1], others(bot)); thr = ai.thr; if (ai.lane) bot.want = true; }
    updateCar(bot, thr, dt);
  }
  placeMesh(bot.mesh, bot, dt);
}
// ---------- classifica ----------
function racers() {
  const list = [{ name: S.name + ' (tu)', color: colorOf(me.slot, S.color), laps: me.laps, idx: me.idx, fin: me.fin, me: true }];
  if (bot) list.push({ name: 'Robo', color: COLORS[1], laps: bot.laps, idx: bot.idx, fin: bot.fin });
  for (const r of remotes.values()) if (r.st) list.push({ name: r.name, color: colorOf(r.slot, r.color), laps: r.st.l, idx: r.st.i, fin: r.st.f });
  return list.sort((a, b) => (a.fin && b.fin) ? a.fin - b.fin : a.fin ? -1 : b.fin ? 1 : (b.laps * 1e5 + b.idx) - (a.laps * 1e5 + a.idx));
}
const fmt = t => { const m = Math.floor(t / 60), s = t - m * 60; return m + ':' + (s < 10 ? '0' : '') + s.toFixed(1); };

const lapTxt = t => (t ? t.toFixed(2) + ' s' : '–');
const allTracks = () => [...PRESETS, ...S.saved.map(t => [t.name, t.seq])];
// record sul giro, per tracciato e auto (prova a tempo e gare)
const recKey = () => 'pt-rec-' + me.car + '-' + S.seq;
const getRec = () => { try { return +localStorage.getItem(recKey()) || 0; } catch (e) { return 0; } };
// ---------- regole e azioni ----------
const canEdit = () => !net.guest && (S.mode === 'build' || S.mode === 'done');
const ACTIONS = {
  S: () => addPiece('S'), X: () => addPiece('X'), L: () => addPiece('L'), R: () => addPiece('R'), l: () => addPiece('l'), r: () => addPiece('r'),
  undo: () => { if (S.seq.length) setTrack(S.seq.slice(0, -1)); },
  close: () => { const c = autoClose(S.seq); if (c) setTrack(c); else flash('Non trovo una chiusura: togli qualche pezzo'); },
  clear: () => setTrack(''),
  preset: () => { S.menu = 'tracks'; refreshUI(); },
  back: () => { S.menu = ''; refreshUI(); },
  decor: () => { S.menu = 'decor'; S.edit.held = -1; flash(inXR() ? 'Scegli un oggetto e punta il tavolo col grilletto' : 'Scegli un oggetto e clicca sul tavolo'); refreshUI(); },
  dmove: () => { S.edit.tool = 'move'; S.edit.held = -1; refreshUI(); },
  ddel: () => { S.edit.tool = 'del'; refreshUI(); },
  drot: () => { const d = JSON.parse(JSON.stringify(decorOf())), it = d.items[S.edit.last]; if (!it) { flash('Prima metti o sposta un oggetto'); return; } it.r = +((it.r || 0) + Math.PI / 4).toFixed(3); setDecor(d); },
  dauto: () => { const d = { ...decorOf() }; d.auto = !d.auto; setDecor(d); flash(d.auto ? 'Paesaggio automatico acceso: il resto del tavolo si riempie da solo' : 'Paesaggio automatico spento: sul tavolo solo quello che metti tu'); },
  dclear: () => { setDecor({ ...decorOf(), items: [] }); S.edit.last = -1; flash('Tolti tutti gli oggetti messi a mano'); },
  share: () => { flash('Codice della pista: ' + encodeTrack(S.seq) + ' (scrivilo nel menu, "Codice pista")'); },
  save: () => {
    if (!S.closed) { flash('Chiudi il circuito prima di salvarlo'); return; }
    if (allTracks().some(t => t[1] === S.seq)) { flash('Questo tracciato è già tra i tuoi'); return; }
    const name = 'Mio tracciato ' + (S.saved.length + 1);
    S.saved.push({ name, seq: S.seq }); S.saved = S.saved.slice(-12);
    try { localStorage.setItem('pt-tracks', JSON.stringify(S.saved)); } catch (e) { }
    flash(`Salvato come "${name}": lo ritrovi in Tracciati`);
  },
  go: () => startRace(true),
  build: () => { S.mode = 'build'; if (net.isHost) net.broadcast({ t: 'mode', m: 'build' }); setTrack(S.seq, false); },
  move: () => { if (inXR()) { S.placing = true; reticle.visible = false; refreshUI(); } },
  bot: () => { S.botI = (S.botI + 1) % BOT_LEVELS.length; flash('Robo: livello ' + BOT_LEVELS[S.botI][0]); },
  speed: () => { S.speedLvl = S.speedLvl <= 1 ? 10 : S.speedLvl - 1; savePrefs(); flash('Velocità ' + S.speedLvl + ' di 10: ' + (S.speedLvl < 6 ? 'ideale per imparare' : 'come in gara')); },
  brake: () => { S.brakeLvl = S.brakeLvl <= 1 ? 10 : S.brakeLvl - 1; savePrefs(); flash('Freno ' + S.brakeLvl + ' di 10: quanto frena il motore quando lasci il grilletto'); },
  lane: () => { if (S.mode === 'race' && !me.off && !me.want) { me.want = true; beep(540, 0.04); flash('Cambio corsia prenotato: avviene sul prossimo scambio (frecce gialle)'); } },
  update: () => { const go = () => location.replace(location.pathname + '?v=' + S.newVer); const ses = renderer.xr.getSession(); if (ses) ses.end().then(go, go); else go(); },
  hide: () => { panel.visible = false; flash('Pannello chiuso: premi B o Y, o il tasto sul polso sinistro, per riaprirlo'); },
  check: () => startCheck(),
  skip: () => endCheck(true),
  occl: () => { S.occl = !S.occl; savePrefs(); flash(S.occl ? (hasDepth() ? 'Occlusione attiva: mani e mobili veri coprono la pista' : 'Occlusione: vale dal prossimo ingresso nel visore') : 'Occlusione spenta'); },
  car: () => {
    if (net.peer && (net.guest || remotes.size)) { flash('In una gara online l\'auto si sceglie nella schermata iniziale'); return; }
    const ks = Object.keys(CARS); me.car = ks[(ks.indexOf(me.car) + 1) % ks.length]; try { localStorage.setItem('pt-car', me.car); } catch (e) { }
    recolorMe(); renderCars(); const c = CARS[me.car]; flash(`${c.name}: ${c.desc}`);
  },
  magnet: () => { S.magnet = (S.magnet + 1) % 3; savePrefs(); flash(['Magnete forte: più tenuta in curva, un filo più lenta', 'Magnete normale', 'Magnete tolto: si guida di traverso, come i veri esperti'][S.magnet]); },
  gfx: () => { if (S.qAuto) { S.qAuto = false; S.quality = 2; } else if (S.quality > 0) S.quality--; else S.qAuto = true; applyQuality(); flash('Grafica: ' + (S.qAuto ? 'automatica (si alleggerisce da sola se il visore rallenta)' : QNAMES[S.quality])); },
  hand: () => { S.handPut = !S.handPut; savePrefs(); flash(S.handPut ? 'Dopo un\'uscita prendi l\'auto (grilletto, impugnatura o pizzico vicino all\'auto) e rimettila in corsia. Se non lo fai, arriva il commissario' : 'Dopo un\'uscita il commissario rimette subito l\'auto in corsia'); },
  aid: () => { S.aid = !S.aid; savePrefs(); flash(S.aid ? 'Spia di tenuta accesa: anello verde, giallo, rosso sotto la tua auto' : 'Spia di tenuta spenta'); },
};
function act(id) {
  if (id.startsWith('d:')) { S.edit.tool = id.slice(2); S.edit.held = -1; refreshUI(); return; }
  if (id.startsWith('t:')) { const t = allTracks()[+id.slice(2)]; if (t) { S.presetI = +id.slice(2); S.menu = ''; setTrack(t[1]); flash(`Tracciato: ${t[0]} · ${S.L.toFixed(1)} m · tavolo ${S.table.w.toFixed(1)} × ${S.table.d.toFixed(1)} m`); } return; }
  ACTIONS[id]?.();
}
// codice pista compatto da condividere: es. "XS3R6S2XSR6"
function encodeTrack(seq) { return seq.replace(/(.)\1*/g, m => m[0] + (m.length > 1 ? m.length : '')); }
function decodeTrack(code) { const s = String(code || '').replace(/\s/g, '').replace(/([SXLRlr])(\d*)/g, (m, p, n) => p.repeat(Math.min(40, +n || 1))); return /^[SXLRlr]*$/.test(s) ? s : ''; }
function addPiece(p) {
  if (S.closed) { flash('Il circuito è già chiuso: premi Annulla per modificarlo'); return; }
  if (!canAdd(S.seq, p)) { flash('Lì il pezzo andrebbe sopra la pista'); return; }
  setTrack(S.seq + p);
  if (S.closed) { flash('Circuito chiuso! Premi VIA'); beep(990, 0.15); }
}
function startRace(local) {
  if (!S.closed) { flash('Prima chiudi il circuito'); return; }
  if (local && net.guest) return;
  if (local && net.isHost) net.broadcast({ t: 'go' });
  S.mode = 'count'; S.countT = now(); setTrack(S.seq, false);
  S.mode = 'count';
  if (inXR() && panel.visible) { panel.visible = false; flash('Pannello nascosto durante la gara: B o Y per riaprirlo'); }
}
let flashT = 0;
function flash(m) { S.msg = m; flashT = now(); refreshUI(); }

function buttons() {
  const B = (id, label, kind = '') => ({ id, label, kind });
  if (S.placing) return [];
  if (S.mode === 'check') return [B('skip', 'Salta')];
  if (S.menu === 'decor' && canEdit()) {
    const ed = S.edit, dd = decorOf();
    return [...DECOR_KINDS.map(([k, l]) => B('d:' + k, l, ed.tool === k ? 'go' : '')), B('dmove', ed.held >= 0 ? 'Sposta: tocca dove' : 'Sposta', ed.tool === 'move' ? 'go' : ''), B('drot', 'Ruota'), B('ddel', 'Togli', ed.tool === 'del' ? 'go' : ''),
      B('dauto', 'Paesaggio automatico: ' + (dd.auto ? 'sì' : 'no')), B('dclear', 'Togli tutto'), B('back', 'Fine')];
  }
  if (S.menu === 'tracks' && canEdit()) return [...allTracks().map((t, i) => B('t:' + i, t[0] + (t[1] === S.seq ? ' ✓' : ''), t[1] === S.seq ? 'go' : '')), B('back', 'Indietro')];
  const upd = S.newVer ? [B('update', 'Aggiorna a ' + S.newVer, 'go')] : [];
  const set = [B('speed', 'Velocità ' + S.speedLvl), B('brake', 'Freno ' + S.brakeLvl), B('magnet', 'Magnete: ' + MAGNETS[S.magnet][0]), B('hand', 'Rimetti: ' + (S.handPut ? 'a mano' : 'da solo')), B('aid', 'Spia tenuta: ' + (S.aid ? 'sì' : 'no')), B('gfx', 'Grafica: ' + (S.qAuto ? 'auto' : QNAMES[S.quality]))];
  if (S.mode === 'build' && canEdit()) return [
    ...upd, B('go', 'VIA!', 'go'), B('car', 'Auto: ' + CARS[me.car].name), B('preset', 'Tracciati: ' + (S.trackName || '–')), ...(S.closed ? [B('decor', 'Arreda il tavolo')] : []), B('move', 'Sposta tavolo'), ...(bot ? [B('bot', 'Robo: ' + BOT_LEVELS[S.botI][0])] : []),
    ...set, B('check', 'Prova comandi'),
    B('S', 'Rettilineo'), B('X', 'Cambio corsia'), B('L', 'Curva sx'), B('R', 'Curva dx'), B('l', 'Curva larga sx'), B('r', 'Curva larga dx'),
    B('undo', 'Annulla'), B('close', 'Chiudi da solo'), B('save', 'Salva tracciato'), B('share', 'Codice pista'),
    ...(typeof XRWebGLBinding !== 'undefined' ? [B('occl', 'Occlusione: ' + (S.occl ? 'sì' : 'no'))] : []),
  ];
  if (S.mode === 'done' && canEdit()) return [...upd, B('go', 'Rivincita', 'go'), B('car', 'Auto: ' + CARS[me.car].name), B('build', 'Cambia pista'), ...set, B('move', 'Sposta tavolo')];
  if (S.mode === 'count' || S.mode === 'race') return [B('lane', 'Cambio corsia'), ...set, ...(!net.guest ? [B('build', 'Ferma gara')] : [])];
  return [...set, B('move', 'Sposta tavolo')];
}
function statusText() {
  if (S.mode === 'check') return ['Prova dei comandi', 'Fai ogni passo: la gara parte solo con i comandi che rispondono'];
  if (S.placing) return ['Dove metto la pista?', 'Mira il pavimento (tavolo virtuale) o un tavolo vero e premi il grilletto'];
  const hz = inXR() && S.fps ? ` · ${S.fps} fps su ${S.rate || '?'} Hz · ${S.load.calls} disegni · ${S.load.tris}k triangoli · grafica ${QNAMES[S.quality]}` : '';
  if (S.mode === 'build') {
    if (net.guest) return ['In attesa dell\'host', `${remotes.size + 1} piloti nella stanza · stanza ${net.code}`];
    return [S.closed ? 'Circuito pronto' : 'Costruisci il circuito', `${S.seq.length} pezzi · ${S.L.toFixed(1)} m · tavolo ${S.table.w.toFixed(1)}×${S.table.d.toFixed(1)} m` + (net.code ? ` · stanza ${net.code}` : '') + hz];
  }
  const rk = racers(), pos = rk.findIndex(r => r.me) + 1;
  if (S.mode === 'count') return ['Pronti…', `${rk.length} auto in griglia · ${LAPS} giri · velocità ${S.speedLvl} freno ${S.brakeLvl}`];
  if (S.mode === 'race') return [`Giro ${Math.max(1, Math.min(LAPS, me.laps + 1))}/${LAPS}` + (rk.length > 1 ? ` · ${pos}° di ${rk.length}` : ` · record ${lapTxt(getRec())}`), `${fmt(now() - S.raceT0)} · ultimo ${lapTxt(me.last)} · migliore ${lapTxt(me.best)}` + (me.want ? ' · cambio corsia prenotato' : '') + hz];
  if (rk.length < 2) return [`Finito in ${fmt(me.fin)}`, `Giro migliore ${lapTxt(me.best)} · record ${lapTxt(getRec())}` + (S.speedLvl < 10 ? ' (i record valgono a velocità 10)' : '') + ` · uscite ${me.deslots || 0}`];
  return [`Arrivato ${pos}° · ${fmt(me.fin)}`, `Giro migliore ${lapTxt(me.best)} · uscite ${me.deslots || 0} · ` + rk.map((r, i) => `${i + 1}. ${r.name.replace(' (tu)', '')} ${r.fin ? fmt(r.fin) : '…'}`).slice(0, 3).join('  ')];
}

// ---------- pannello comandi (DOM sul monitor, tabellone 3D in MR) ----------
function refreshUI() {
  const [a, b] = statusText();
  $('st1').textContent = a; $('st2').textContent = b;
  $('msg').textContent = (now() - flashT < 3) ? S.msg : '';
  const bt = $('btns'); bt.innerHTML = '';
  for (const x of buttons()) {
    const e = document.createElement('button'); e.textContent = x.label; if (x.kind) e.className = x.kind;
    e.onclick = () => { audioOn(); act(x.id); }; bt.appendChild(e);
  }
  if (!inXR() || panel.visible) drawPanel();
}
const PW = 1024, PH = 760;
const panelCanvas = document.createElement('canvas'); panelCanvas.width = PW; panelCanvas.height = PH;
const panelTex = new THREE.CanvasTexture(panelCanvas); panelTex.colorSpace = THREE.SRGBColorSpace;
const panel = new THREE.Mesh(new THREE.PlaneGeometry(0.44, 0.44 * PH / PW), new THREE.MeshBasicMaterial({ map: panelTex, transparent: true, toneMapped: false }));
panel.visible = false; scene.add(panel);
const panelBar = new THREE.Mesh(new THREE.CapsuleGeometry(0.009, 0.12, 4, 12).rotateZ(Math.PI / 2), new THREE.MeshBasicMaterial({ color: '#e5e7eb', transparent: true, opacity: 0.75 }));
panelBar.position.set(0, -0.44 * PH / PW / 2 - 0.025, 0.002); panel.add(panelBar);
// pulsantino sul polso sinistro per riaprire il pannello
const menuChip = new THREE.Mesh(new THREE.CylinderGeometry(0.018, 0.018, 0.006, 24).rotateX(Math.PI / 2), new THREE.MeshBasicMaterial({ map: canvasTex(128, 128, (g) => { g.fillStyle = '#22d3ee'; g.beginPath(); g.arc(64, 64, 62, 0, 7); g.fill(); g.fillStyle = '#0b1220'; for (let i = 0; i < 3; i++) g.fillRect(34, 40 + i * 20, 60, 9); }) }));
menuChip.visible = false; scene.add(menuChip);
let panelRects = [], hoverId = null;
let panelKey = '';
function drawPanel() {
  // ridisegna (e ricarica sulla scheda video) solo se qualcosa è cambiato
  const key = JSON.stringify([statusText(), (now() - flashT < 3) ? S.msg : '', buttons(), hoverId, S.mode === 'check' && S.check ? [S.check.done, Math.round((S.check.inp?.thr || 0) * 20), !!S.check.okT, S.check.devText] : 0]);
  if (key === panelKey) return; panelKey = key;
  const g = panelCanvas.getContext('2d');
  g.clearRect(0, 0, PW, PH);
  g.fillStyle = 'rgba(11,18,32,.92)'; g.beginPath(); g.roundRect(0, 0, PW, PH, 36); g.fill();
  const [a, b] = statusText();
  g.fillStyle = '#fff'; g.font = 'bold 54px system-ui,sans-serif'; g.textAlign = 'left'; g.textBaseline = 'alphabetic';
  g.fillText(a, 40, 82, PW - 330);
  g.fillStyle = '#22d3ee'; g.font = 'bold 30px system-ui,sans-serif'; g.textAlign = 'right'; g.fillText('versione ' + VERSION, PW - 130, 76); g.textAlign = 'left';
  g.fillStyle = '#9fb3c8'; g.font = '30px system-ui,sans-serif'; g.fillText(b.slice(0, 60), 40, 128);
  const m = (now() - flashT < 3) ? S.msg : '';
  if (m) { g.fillStyle = '#fde68a'; g.font = '600 30px system-ui,sans-serif'; g.fillText(m, 40, 170); }
  panelRects = [];
  // X per chiudere
  g.fillStyle = hoverId === 'hide' ? '#ef4444' : '#24324a'; g.beginPath(); g.roundRect(PW - 110, 24, 80, 80, 20); g.fill();
  g.strokeStyle = '#fff'; g.lineWidth = 8; g.beginPath(); g.moveTo(PW - 88, 46); g.lineTo(PW - 52, 82); g.moveTo(PW - 52, 46); g.lineTo(PW - 88, 82); g.stroke();
  panelRects.push({ id: 'hide', x: PW - 110, y: 24, w: 80, h: 80 });
  let top = 200;
  if (S.mode === 'check' && S.check) top = drawCheck(g);
  const bs = buttons(), cols = 4, gap = 14, bw = (PW - 80 - gap * (cols - 1)) / cols, bh = 96;
  bs.forEach((x, i) => {
    const cx = 40 + (i % cols) * (bw + gap), cy = top + Math.floor(i / cols) * (bh + gap);
    g.fillStyle = x.kind === 'go' ? '#22c55e' : (hoverId === x.id ? '#3b82f6' : '#24324a');
    g.beginPath(); g.roundRect(cx, cy, bw, bh, 22); g.fill();
    if (hoverId === x.id) { g.strokeStyle = '#fff'; g.lineWidth = 5; g.stroke(); }
    g.fillStyle = '#fff'; g.font = 'bold 31px system-ui,sans-serif'; g.textAlign = 'center'; g.textBaseline = 'middle';
    g.fillText(x.label, cx + bw / 2, cy + bh / 2, bw - 16);
    g.textAlign = 'left'; g.textBaseline = 'alphabetic';
    panelRects.push({ id: x.id, x: cx, y: cy, w: bw, h: bh });
  });
  panelTex.needsUpdate = true;
}
const CHECK_STEPS = [['dev', 'Comandi riconosciuti'], ['half', 'Grilletto destro a metà, tienilo un attimo'], ['full', 'Grilletto fino in fondo'], ['zero', 'Lascialo: l\'auto frena da sola'], ['lane', 'Premi A (o X) per il cambio corsia']];
function drawCheck(g) {
  const c = S.check, inp = c.inp || { thr: 0 };
  CHECK_STEPS.forEach(([id, label], i) => {
    const y = 190 + i * 62, ok = c.done[id];
    g.fillStyle = ok ? '#22c55e' : '#24324a'; g.beginPath(); g.arc(66, y + 24, 22, 0, 7); g.fill();
    if (ok) { g.strokeStyle = '#fff'; g.lineWidth = 6; g.beginPath(); g.moveTo(55, y + 24); g.lineTo(63, y + 33); g.lineTo(79, y + 14); g.stroke(); }
    g.fillStyle = ok ? '#bbf7d0' : '#fff'; g.font = '600 30px system-ui,sans-serif'; g.textAlign = 'left'; g.textBaseline = 'middle';
    let t = label;
    if (id === 'dev' && c.devText) t = label + ': ' + c.devText;
    else if (c.hands && id === 'half') t = 'Mano destra: avvicina pollice e indice a metà';
    else if (c.hands && id === 'full') t = 'Chiudi del tutto pollice e indice';
    else if (c.hands && id === 'zero') t = 'Apri la mano: l\'auto frena da sola';
    else if (c.hands && id === 'lane') t = 'Pizzica con la mano sinistra: cambio corsia';
    g.fillText(t, 104, y + 26, 560);
  });
  const bx = 690, bw = 290, v = inp.thr || 0;
  g.fillStyle = '#9fb3c8'; g.font = '600 24px system-ui,sans-serif'; g.textAlign = 'left'; g.fillText('Acceleratore ' + Math.round(v * 100) + '%', bx, 210);
  g.fillStyle = '#24324a'; g.beginPath(); g.roundRect(bx, 230, bw, 34, 17); g.fill();
  g.fillStyle = v > 0.95 ? '#ef4444' : v > 0.3 ? '#facc15' : '#22c55e'; g.beginPath(); g.roundRect(bx, 230, Math.max(0.001, v) * bw, 34, 17); g.fill();
  g.fillStyle = '#9fb3c8'; g.font = '24px system-ui,sans-serif'; g.fillText('Come la pistola vera: più premi,', bx, 310); g.fillText('più corre. Lasci = freno motore.', bx, 342);
  if (c.okT) { g.fillStyle = '#22c55e'; g.font = 'bold 34px system-ui,sans-serif'; g.fillText('Tutto a posto!', bx, 420); }
  return 520;
}
function startCheck() {
  S.mode = 'check'; S.check = { done: {}, inp: null, okT: 0, hs: 0 }; if (inXR() && !panel.visible) openPanelHere(); refreshUI();
}
function endCheck(skipped) {
  S.mode = 'build'; S.checked = true; S.check = null;
  flash(skipped ? 'Prova saltata: la rifai quando vuoi con "Prova comandi"' : 'Comandi a posto! Premi VIA'); if (!skipped) beep(990, 0.2);
  setTrack(S.seq, false);
}
function runCheck(inp) {
  const c = S.check; c.inp = inp;
  const ctl = ctrls.filter(i => i.src && !i.src.hand && i.src.gamepad).length, hands = ctrls.filter(i => i.src?.hand).length;
  c.hands = hands > 0 && !ctl;
  c.devText = ctl ? ctl + ' controller' : hands ? hands + (hands > 1 ? ' mani' : ' mano') : inXR() ? '' : 'tastiera o schermo';
  const d = c.done, was = Object.keys(d).length, t = now();
  if (c.devText) d.dev = true;
  if (inp.thr > 0.3 && inp.thr < 0.8) { if (!c.hs) c.hs = t; else if (t - c.hs > 0.4) d.half = true; } else c.hs = 0;
  if (inp.thr > 0.95) d.full = true;
  if (d.full && inp.thr < 0.03) d.zero = true;
  if (inp.lane) d.lane = true;
  if (Object.keys(d).length > was) { beep(760, 0.07); for (const i of ctrls) pulse(i, 0.4); }
  if (Object.keys(d).length === CHECK_STEPS.length && !c.okT) c.okT = t;
  if (c.okT && t - c.okT > 1.5) endCheck(false);
}
function panelHit(uv) {
  const px = uv.x * PW, py = (1 - uv.y) * PH;
  return panelRects.find(r => px >= r.x && px <= r.x + r.w && py >= r.y && py <= r.y + r.h)?.id || null;
}

// ---------- audio: motore con marce (posizionale, lo senti dalla macchina), gomme, urti ----------
let actx = null, listener = null, noiseBuf = null;
const engines = new Map(); // mesh -> motore
function audioOn() {
  if (actx) { if (actx.state === 'suspended') actx.resume(); return; }
  try {
    listener = new THREE.AudioListener(); camera.add(listener); actx = listener.context; actx.resume();
    noiseBuf = actx.createBuffer(1, actx.sampleRate, actx.sampleRate);
    const d = noiseBuf.getChannelData(0); for (let i = 0; i < d.length; i++) d[i] = Math.random() * 2 - 1;
  } catch (e) { actx = null; }
}
// motorino elettrico: fischio che sale con i giri, ronzio delle spazzole, rotolamento della lama nella scanalatura
function makeEngine(mesh, vol) {
  if (!actx || engines.has(mesh)) return engines.get(mesh);
  const o1 = actx.createOscillator(), o2 = actx.createOscillator(), f = actx.createBiquadFilter(), g = actx.createGain();
  o1.type = 'sawtooth'; o2.type = 'square'; f.type = 'lowpass'; f.Q.value = 2; g.gain.value = 0;
  const g2 = actx.createGain(); g2.gain.value = 0.22; o2.connect(g2).connect(f); o1.connect(f); f.connect(g);
  const n = actx.createBufferSource(); n.buffer = noiseBuf; n.loop = true;
  const nf = actx.createBiquadFilter(); nf.type = 'bandpass'; nf.frequency.value = 3200; nf.Q.value = 1.2;
  const ng = actx.createGain(); ng.gain.value = 0; n.connect(nf).connect(ng);
  const mix = actx.createGain(); g.connect(mix); ng.connect(mix);
  o1.start(); o2.start(); n.start();
  const pa = new THREE.PositionalAudio(listener); pa.setNodeSource(mix);
  pa.setRefDistance(0.35); pa.setRolloffFactor(1.2); pa.setDistanceModel('inverse'); mesh.add(pa);
  const en = { o1, o2, f, g, ng, vol };
  engines.set(mesh, en); return en;
}
function runEngine(mesh, s, vmax, thr, running) {
  const en = makeEngine(mesh, mesh === myCar ? 1 : 0.6); if (!en) return;
  const t = actx.currentTime, f = Math.min(1.2, (s.off ? 0 : s.v || 0) / vmax);
  const freq = 95 + f * 640 + thr * 50;
  en.o1.frequency.setTargetAtTime(freq, t, 0.025); en.o2.frequency.setTargetAtTime(freq * 2.01, t, 0.025);
  en.f.frequency.setTargetAtTime(700 + f * 2600 + thr * 900, t, 0.05);
  en.g.gain.setTargetAtTime(running ? en.vol * (0.01 + thr * 0.045 + f * 0.03) : 0, t, 0.04);
  en.ng.gain.setTargetAtTime(running ? en.vol * (f * 0.05 + Math.max(0, (s.ratio || 0) - 0.8) * 0.35) : 0, t, 0.05);
}
function thump(strength, freq = 160) {
  if (!actx) return;
  const n = actx.createBufferSource(); n.buffer = noiseBuf;
  const f = actx.createBiquadFilter(); f.type = 'lowpass'; f.frequency.value = freq + strength * 900;
  const g = actx.createGain(), t = actx.currentTime; g.gain.setValueAtTime(Math.min(0.5, 0.08 + strength * 0.8), t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.18);
  n.connect(f).connect(g).connect(listener.getInput()); n.start(); n.stop(t + 0.2);
}
function beep(freq, dur) {
  if (!actx) return;
  const o = actx.createOscillator(), g = actx.createGain();
  o.frequency.value = freq; o.type = 'square'; g.gain.value = 0.06;
  g.gain.exponentialRampToValueAtTime(0.0001, actx.currentTime + dur);
  o.connect(g).connect(listener.getInput()); o.start(); o.stop(actx.currentTime + dur);
}

// ---------- particelle: fumo delle gomme e scintille ----------
const PN = 400;
const pGeo = new THREE.BufferGeometry();
const pPos = new Float32Array(PN * 3), pCol = new Float32Array(PN * 3), pA = new Float32Array(PN), pS = new Float32Array(PN);
pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3)); pGeo.setAttribute('color', new THREE.BufferAttribute(pCol, 3));
pGeo.setAttribute('alpha', new THREE.BufferAttribute(pA, 1)); pGeo.setAttribute('size', new THREE.BufferAttribute(pS, 1));
const pMat = new THREE.ShaderMaterial({
  uniforms: { uScale: { value: 900 } }, transparent: true, depthWrite: false,
  vertexShader: 'attribute float alpha; attribute float size; attribute vec3 color; varying float vA; varying vec3 vC; uniform float uScale; void main(){ vA=alpha; vC=color; vec4 mv=modelViewMatrix*vec4(position,1.); gl_PointSize=size*uScale/max(0.05,-mv.z); gl_Position=projectionMatrix*mv; }',
  fragmentShader: 'varying float vA; varying vec3 vC; void main(){ float d=length(gl_PointCoord-.5); if(d>.5) discard; gl_FragColor=vec4(vC, vA*smoothstep(.5,.15,d)); }',
});
const particles = new THREE.Points(pGeo, pMat); particles.frustumCulled = false; particles.renderOrder = 3; content.add(particles);
const parts = Array.from({ length: PN }, () => ({ life: 0 })); let pI = 0;
function emit(x, y, z, vx, vy, vz, life, size, grow, r, g, b, a, grav) {
  const q = parts[pI]; pI = (pI + 1) % PN;
  Object.assign(q, { x, y, z, vx, vy, vz, life, max: life, size, grow, r, g, b, a, grav });
}
function smoke(c) { const ca = Math.cos(c.a), sa = Math.sin(c.a); for (const s of [-1, 1]) emit(c.x - ca * 0.022 - sa * s * 0.016, 0.018, c.z - sa * 0.022 + ca * s * 0.016, (Math.random() - .5) * .03, 0.03, (Math.random() - .5) * .03, 0.9, 0.012, 0.05, .85, .85, .88, 0.35, 0); }
function sparks(x, z, n, power) { for (let i = 0; i < n; i++) { const a = Math.random() * 6.28, sp = (0.15 + Math.random() * 0.4) * power; emit(x, 0.02, z, Math.cos(a) * sp, 0.15 + Math.random() * 0.3 * power, Math.sin(a) * sp, 0.25 + Math.random() * 0.2, 0.0022, 0, 1, 0.75 + Math.random() * 0.25, 0.3, 1, 2.5); } }
function updateParticles(dt) {
  for (let i = 0; i < PN; i++) {
    const q = parts[i];
    if (q.life > 0) {
      q.life -= dt; q.vy -= (q.grav || 0) * dt; q.x += q.vx * dt; q.y = Math.max(0.013, q.y + q.vy * dt); q.z += q.vz * dt;
      const k = Math.max(0, q.life / q.max);
      pPos[i * 3] = q.x; pPos[i * 3 + 1] = q.y; pPos[i * 3 + 2] = q.z;
      pCol[i * 3] = q.r; pCol[i * 3 + 1] = q.g; pCol[i * 3 + 2] = q.b;
      pA[i] = q.a * k; pS[i] = q.size + q.grow * (1 - k);
    } else pA[i] = 0;
  }
  pMat.uniforms.uScale.value = (inXR() ? 1000 : renderer.domElement.height * 0.9) * trackRoot.scale.x;
  for (const at of ['position', 'color', 'alpha', 'size']) pGeo.attributes[at].needsUpdate = true;
}

// ---------- realtà mista (WebXR) ----------
const inXR = () => renderer.xr.isPresenting;
const reticle = new THREE.Mesh(new THREE.RingGeometry(0.09, 0.11, 48).rotateX(-Math.PI / 2), new THREE.MeshBasicMaterial({ color: '#22d3ee' }));
reticle.matrixAutoUpdate = false; reticle.visible = false; scene.add(reticle);
let hitSource = null;
const ctrls = [];
const cmf = new XRControllerModelFactory(), hmf = new XRHandModelFactory();
for (let i = 0; i < 2; i++) {
  const c = renderer.xr.getController(i);
  const line = new THREE.Line(new THREE.BufferGeometry().setFromPoints([new THREE.Vector3(), new THREE.Vector3(0, 0, -1)]), new THREE.LineBasicMaterial({ color: '#ffffff', transparent: true, opacity: 0.6 }));
  line.scale.z = 0.6; c.add(line);
  const grip = renderer.xr.getControllerGrip(i);
  const info = { c, g: grip, line, src: null, pinch: false, squeeze: false, x0: 0, drag: null, hold: null };
  c.addEventListener('connected', e => { info.src = e.data; line.visible = true; });
  c.addEventListener('disconnected', () => { info.src = null; info.pinch = false; });
  c.addEventListener('selectstart', () => onSelectStart(info));
  c.addEventListener('selectend', () => { info.pinch = false; endDrag(info); });
  c.addEventListener('squeezestart', () => { info.squeeze = true; if (!isHand(info)) tryDrag(info); });
  c.addEventListener('squeezeend', () => { info.squeeze = false; endDrag(info); });
  scene.add(c);
  grip.add(cmf.createControllerModel(grip)); scene.add(grip);
  const hand = renderer.xr.getHand(i); info.hand = hand; info.hm = hmf.createHandModel(hand, 'mesh'); hand.add(info.hm); scene.add(hand);
  ctrls.push(info);
}
const ray = new THREE.Raycaster(), tmpM = new THREE.Matrix4();
function ctrlRay(info) {
  tmpM.identity().extractRotation(info.c.matrixWorld);
  ray.ray.origin.setFromMatrixPosition(info.c.matrixWorld);
  ray.ray.direction.set(0, 0, -1).applyMatrix4(tmpM);
  return ray;
}
function onSelectStart(info) {
  audioOn();
  if (isHand(info)) { info.pinch = true; info.x0 = sideOf(info.c); }
  if (tryDrag(info)) return;
  if (panel.visible) {
    const h = ctrlRay(info).intersectObject(panel)[0];
    if (h) { const id = panelHit(h.uv); if (id) { act(id); beep(520, 0.05); pulse(info, 0.3); } return; }
  }
  if (menuChip.visible && ctrlRay(info).intersectObject(menuChip)[0]) { togglePanel(); return; }
  if (S.menu === 'decor' && S.mode === 'build' && !S.placing) {
    const r = ctrlRay(info), pl = new THREE.Plane(new THREE.Vector3(0, 1, 0), -trackRoot.localToWorld(new THREE.Vector3(0, TY, 0)).y), hp = new THREE.Vector3();
    if (r.ray.intersectPlane(pl, hp)) { const l = content.worldToLocal(hp); decorAt(l.x, l.z); pulse(info, 0.3); }
    return;
  }
  if (S.placing) { placeTrack(); return; }
  if (!panel.visible && S.placed && S.mode !== 'race' && S.mode !== 'count') { openPanelHere(); return; }
}
// --- finestra: afferra la barra sotto il pannello per spostarlo, X per chiuderlo ---
function tryDrag(info) {
  if (!panel.visible || !info.src) return false;
  const r = ctrlRay(info);
  const onBar = r.intersectObject(panelBar)[0], onPanel = r.intersectObject(panel)[0];
  if (!onBar && !(info.squeeze && onPanel)) return false;
  const hit = onBar || onPanel;
  info.drag = { dist: hit.distance, off: panel.position.clone().sub(hit.point) };
  pulse(info, 0.2); return true;
}
function endDrag(info) { if (info.drag) { info.drag = null; S.panelMoved = true; } }
function updateDrag(dt) {
  for (const info of ctrls) {
    if (!info.drag) continue;
    const r = ctrlRay(info), gp = info.src?.gamepad;
    const push = gp && !info.src.hand ? -(gp.axes[3] || 0) : 0; // levetta avanti/indietro = allontana/avvicina
    info.drag.dist = THREE.MathUtils.clamp(info.drag.dist + push * dt * 0.8, 0.2, 2.5);
    panel.position.copy(r.ray.origin).addScaledVector(r.ray.direction, info.drag.dist).add(info.drag.off);
    const head = tv.setFromMatrixPosition(renderer.xr.getCamera().matrixWorld);
    panel.lookAt(head.x, head.y, head.z);
  }
}
function togglePanel() { if (panel.visible) ACTIONS.hide(); else openPanelHere(); }
function openPanelHere() {
  const cam = renderer.xr.getCamera(), head = new THREE.Vector3().setFromMatrixPosition(cam.matrixWorld);
  const f = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion).setY(0).normalize();
  panel.position.copy(head).addScaledVector(f, 0.55); panel.position.y = head.y - 0.2;
  panel.lookAt(head); panel.visible = true; beep(700, 0.06); refreshUI();
}
const isHand = info => info.src && !!info.src.hand;
function pulse(info, v, ms = 60) { try { info.src?.gamepad?.hapticActuators?.[0]?.pulse(v, ms); } catch (e) { } }
const camRight = new THREE.Vector3(), tv = new THREE.Vector3();
function sideOf(obj) {
  const cam = renderer.xr.getCamera();
  camRight.set(1, 0, 0).applyQuaternion(cam.quaternion);
  return tv.setFromMatrixPosition(obj.matrixWorld).dot(camRight);
}
function placeTrack() {
  const cam = renderer.xr.getCamera();
  const head = new THREE.Vector3().setFromMatrixPosition(cam.matrixWorld);
  const fwd = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion); fwd.y = 0; fwd.normalize();
  const pos = new THREE.Vector3();
  if (reticle.visible) pos.setFromMatrixPosition(reticle.matrix);
  else pos.copy(head).addScaledVector(fwd, 1.4).setY(0); // senza hit-test: tavolo sul pavimento davanti a te
  applySurface(pos);
  trackRoot.rotation.y = Math.atan2(-fwd.x, -fwd.z);
  S.placing = false; S.placed = true; reticle.visible = false;
  // pannello: tra te e il tavolo, un po' di lato, ad altezza comoda
  const top = trackRoot.position, toMe = head.clone().sub(top).setY(0), dist = toMe.length(); toMe.normalize();
  const left = new THREE.Vector3(toMe.z, 0, -toMe.x);
  panel.position.copy(top).addScaledVector(toMe, Math.min(0.9, dist * 0.6)).addScaledVector(left, 0.55);
  panel.position.y = Math.max(top.y + 0.25, head.y - 0.4);
  panel.lookAt(head.x, panel.position.y + 0.1, head.z);
  panel.visible = true;
  placeSun(); beep(740, 0.1); checkFit(); refreshUI();
  if (!S.checked) startCheck();
}
// sul pavimento compare il tavolo virtuale (76 cm); su un piano già alto (un tavolo vero) la pista va lì sopra
function applySurface(pos) {
  S.onReal = pos.y > 0.45; S.surfY = S.onReal ? pos.y : TABLE_H;
  trackRoot.position.set(pos.x, S.onReal ? pos.y : pos.y + TABLE_H, pos.z);
  tableG.visible = !S.onReal;
  floorG.position.y = -(S.onReal ? pos.y : TABLE_H);
}
function placeSun() {
  const p = trackRoot.position; sun.position.set(p.x + 1.2, p.y + 2.6, p.z + 0.8); sun.target.position.copy(p); sun.target.updateMatrixWorld(); shadowsDirty();
}
// la Depth API in Three.js passa dai livelli WebXR: la chiediamo solo dove ci sono (Quest sì), altrimenti il gioco parte senza
const depthOK = typeof XRWebGLBinding !== 'undefined' && !!XRWebGLBinding.prototype?.createProjectionLayer;
async function enterXR() {
  audioOn();
  // il sensore di profondità si chiede solo se l'occlusione è accesa: costa GPU e sposta il piano di taglio vicino
  // (da vicino la pista spariva), quindi di base resta spento
  const useDepth = depthOK && S.occl;
  const session = await navigator.xr.requestSession('immersive-ar', {
    requiredFeatures: ['local-floor'], optionalFeatures: ['hit-test', 'hand-tracking', 'bounded-floor', 'plane-detection', 'mesh-detection', ...(useDepth ? ['depth-sensing'] : [])],
    ...(useDepth ? { depthSensing: { usagePreference: ['gpu-optimized'], dataFormatPreference: [] } } : {}),
  });
  renderer.xr.setReferenceSpaceType('local-floor');
  await renderer.xr.setSession(session);
  setBestRate(session);
  scene.background = null; deskFloor.visible = false; for (const id of ['ui', 'hud', 'lobby']) $(id).classList.add('hidden');
  S.placing = true; panel.visible = false; S.xrT0 = now(); S.roomAsked = false;
  try {
    const vs = await session.requestReferenceSpace('viewer');
    hitSource = await session.requestHitTestSource({ space: vs });
  } catch (e) { hitSource = null; }
  session.addEventListener('end', () => {
    hitSource = null; for (const m of planeMeshes.values()) scene.remove(m); planeMeshes.clear(); scene.background = deskBg; deskFloor.visible = true; $('ui').classList.remove('hidden'); $('hud').classList.remove('hidden');
    trackRoot.position.set(0, 0, 0); trackRoot.rotation.set(0, 0, 0); S.onReal = false; tableG.visible = true; floorG.position.y = FLOOR_Y;
    panel.visible = false; S.placing = false; S.rate = 0; S.fps = 0;
    sun.position.set(1.2, 2.6, 0.8); sun.target.position.set(0, 0, 0); sun.target.updateMatrixWorld(); shadowsDirty(); refreshUI();
  });
  refreshUI();
}
// frequenza più alta che il visore permette (Quest 3: fino a 120 Hz). Meno latenza = meno nausea.
function setBestRate(session) {
  const rates = [...(session.supportedFrameRates || [])].filter(r => r <= 120).sort((a, b) => b - a);
  S.rates = rates; S.rate = Math.round(session.frameRate || 0);
  // obiettivo fisso 90 Hz: 120 lascia solo 8 ms per fotogramma e con il paese fa scattare
  const want = rates.find(r => r <= 90) || rates[rates.length - 1];
  if (want && session.updateTargetFrameRate) session.updateTargetFrameRate(want).then(() => { S.rate = want; flash('Visore a ' + want + ' Hz'); }).catch(() => { });
}
// se il visore non tiene la frequenza scelta, scende a quella sotto: meglio fluido e costante che a scatti
const fpsMon = { t: 0, n: 0, low: 0 };
S.load = { calls: 0, tris: 0 };
function monitorFps(tn) {
  S.load.calls = renderer.info.render.calls; S.load.tris = Math.round(renderer.info.render.triangles / 1000);
  fpsMon.n++; if (!fpsMon.t) fpsMon.t = tn;
  if (tn - fpsMon.t < 1) return;
  S.fps = Math.round(fpsMon.n / (tn - fpsMon.t)); fpsMon.n = 0; fpsMon.t = tn;
  if (S.rate && S.fps < S.rate * 0.8 && !S.placing && S.mode !== 'check') fpsMon.low++; else fpsMon.low = 0;
  if (fpsMon.low >= 5) {
    fpsMon.low = 0;
    const ses = renderer.xr.getSession(), next = S.rates.find(r => r < S.rate);
    // prima si scende a 90 Hz (costa meno della grafica), poi si alleggerisce la scena, solo alla fine si scende sotto 90
    if (S.rate > 90 && next && ses?.updateTargetFrameRate) ses.updateTargetFrameRate(next).then(() => { S.rate = next; flash('Visore a ' + next + ' Hz: più stabile'); }).catch(() => { });
    else if (S.qAuto && S.quality > 0) { S.quality--; applyQuality(); flash('Grafica ' + QNAMES[S.quality] + ': più fluido'); }
    else if (next && ses?.updateTargetFrameRate) ses.updateTargetFrameRate(next).then(() => { S.rate = next; flash('Visore a ' + next + ' Hz: più stabile'); }).catch(() => { });
  }
}
// ---------- qualità grafica: alta (tutto), media (senza ombre), bassa (solo pista e tavolo) ----------
const QNAMES = ['bassa', 'media', 'alta'];
function applyQuality() {
  const sh = S.quality >= 2;
  if (renderer.shadowMap.enabled !== sh) { renderer.shadowMap.enabled = sh; scene.traverse(o => { if (o.material) for (const m of [].concat(o.material)) m.needsUpdate = true; }); shadowsDirty(); }
  const d = dressInfo?.d, vis = S.quality >= 1;
  if (d) { d.group.visible = vis; if (d.sprites) d.sprites.visible = vis; if (d.shadows) d.shadows.visible = vis; }
}
// ---------- mappa della stanza: piani rilevati dal Quest (pavimento, tavoli) ----------
const planeMeshes = new Map();
const planeMat = new THREE.MeshBasicMaterial({ color: '#22d3ee', transparent: true, opacity: 0.18, depthWrite: false, side: THREE.DoubleSide });
const edgeMat = new THREE.LineBasicMaterial({ color: '#22d3ee' });
function updatePlanes(frame) {
  const planes = frame.detectedPlanes; if (!planes) return 0;
  const ref = renderer.xr.getReferenceSpace();
  for (const [pl, m] of planeMeshes) if (!planes.has(pl)) { scene.remove(m); planeMeshes.delete(pl); }
  let n = 0;
  planes.forEach(pl => {
    if (pl.orientation !== 'horizontal') return;
    const pose = frame.getPose(pl.planeSpace, ref); if (!pose) return;
    n++;
    let m = planeMeshes.get(pl);
    if (!m || m.userData.t !== pl.lastChangedTime) {
      if (m) scene.remove(m);
      const pts = pl.polygon.map(q => new THREE.Vector3(q.x, 0.002, q.z));
      const pos = []; for (let i = 1; i < pts.length - 1; i++) pos.push(...pts[0].toArray(), ...pts[i].toArray(), ...pts[i + 1].toArray());
      const g = new THREE.BufferGeometry(); g.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3));
      m = new THREE.Mesh(g, planeMat);
      m.add(new THREE.LineLoop(new THREE.BufferGeometry().setFromPoints(pts), edgeMat));
      m.matrixAutoUpdate = false; m.userData.t = pl.lastChangedTime;
      let x0 = 1e9, x1 = -1e9, z0 = 1e9, z1 = -1e9; for (const q of pl.polygon) { x0 = Math.min(x0, q.x); x1 = Math.max(x1, q.x); z0 = Math.min(z0, q.z); z1 = Math.max(z1, q.z); }
      m.userData.size = Math.min(x1 - x0, z1 - z0); m.userData.big = Math.max(x1 - x0, z1 - z0);
      planeMeshes.set(pl, m); scene.add(m);
    }
    m.matrix.fromArray(pose.transform.matrix); m.matrixWorldNeedsUpdate = true;
    m.visible = S.placing;
  });
  return n;
}
// su un tavolo vero: avvisa se la pista ci sta stretta
function checkFit() {
  if (!S.onReal) return;
  let best = null, bd = 0.06; const y = trackRoot.position.y;
  for (const m of planeMeshes.values()) { const py = m.matrix.elements[13]; const d = Math.abs(py - y); if (d < bd) { bd = d; best = m; } }
  if (!best) return;
  const w = S.table.w - MARGIN * 2 + 0.05, d = S.table.d - MARGIN * 2 + 0.05;
  if (Math.max(w, d) > best.userData.big + 0.05 || Math.min(w, d) > best.userData.size + 0.05) flash('La pista è più grande del tavolo: appoggiala sul pavimento e userai il tavolo virtuale');
}

// ---------- input ----------
const keys = {};
addEventListener('keydown', e => { keys[e.code] = true; if (e.code === 'Space' || e.code === 'KeyC') { e.preventDefault(); kb.lane = true; } });
addEventListener('keyup', e => { keys[e.code] = false; });
function savePrefs() { try { localStorage.setItem('pt-prefs', JSON.stringify({ aid: S.aid, occl: S.occl, speed: S.speedLvl, brake: S.brakeLvl, mag: S.magnet, hand: S.handPut })); } catch (e) { } }
const hasDepth = () => { try { return inXR() && renderer.xr.hasDepthSensing(); } catch (e) { return false; } };
try {
  const pr = JSON.parse(localStorage.getItem('pt-prefs') || '{}');
  if (typeof pr.aid === 'boolean') S.aid = pr.aid; if (typeof pr.occl === 'boolean') S.occl = pr.occl;
  if (pr.mag >= 0 && pr.mag <= 2) S.magnet = pr.mag; if (typeof pr.hand === 'boolean') S.handPut = pr.hand;
  if (pr.speed >= 1 && pr.speed <= 10) S.speedLvl = pr.speed; if (pr.brake >= 1 && pr.brake <= 10) S.brakeLvl = pr.brake;
} catch (e) { }

// spia di tenuta: anello sotto la tua auto, verde → giallo → rosso quando ti avvicini al limite della curva
const aidRing = new THREE.Mesh(new THREE.RingGeometry(0.095, 0.108, 48).rotateX(-Math.PI / 2), new THREE.MeshBasicMaterial({ color: '#22c55e', transparent: true, opacity: 0.85, depthWrite: false, toneMapped: false }));
aidRing.renderOrder = 2; content.add(aidRing);
const cG = new THREE.Color('#22c55e'), cY = new THREE.Color('#facc15'), cR = new THREE.Color('#ef4444');
function updateAid() {
  aidRing.visible = S.aid && (S.mode === 'race' || S.mode === 'count') && !me.off;
  if (!aidRing.visible) return;
  aidRing.position.set(me.x, TY + 0.001, me.z);
  const r = me.ratio || 0;
  aidRing.material.color.copy(r < 0.7 ? cG : r < 0.92 ? cY : cR);
  aidRing.scale.setScalar(1 + Math.max(0, r - 0.7) * 0.5);
}

// ---------- vibrazioni: motore, coda che scappa, uscita di pista ----------
const fx = { impact: 0 };
function haptics(dt) {
  const racing = S.mode === 'race';
  for (const info of ctrls) {
    const gp = info.src?.gamepad; if (!gp || info.src.hand) continue;
    let v = 0;
    if (racing && !me.off) v = 0.01 + me.thr * 0.04 + (me.v / 4) * 0.04 + Math.max(0, (me.ratio || 0) - 0.8) * 0.9;
    v += fx.impact;
    if (v > 0.015) pulse(info, Math.min(1, v), 30);
  }
  fx.impact = Math.max(0, fx.impact - dt * 4);
}

// ---------- pistola acceleratore: resta in mano da sola (niente grip da tenere premuto) ----------
const PM = { body: new THREE.MeshStandardMaterial({ color: '#202327', roughness: 0.55 }), trig: new THREE.MeshStandardMaterial({ color: '#d1d5db', metalness: 0.7, roughness: 0.3 }), btn: new THREE.MeshStandardMaterial({ color: '#facc15', emissive: '#a16207', emissiveIntensity: 0.2 }) };
function makePistol() {
  const g = new THREE.Group();
  const head = new THREE.Mesh(new RoundedBoxGeometry(0.036, 0.045, 0.085, 3, 0.012), PM.body); head.position.set(0, 0.02, -0.03); g.add(head);
  const grip = new THREE.Mesh(new RoundedBoxGeometry(0.03, 0.1, 0.04, 3, 0.012), PM.body); grip.position.set(0, -0.035, 0.012); grip.rotation.x = 0.28; g.add(grip);
  const trig = new THREE.Group(); trig.position.set(0, 0.0, -0.07); g.add(trig);
  const lever = new THREE.Mesh(new RoundedBoxGeometry(0.014, 0.05, 0.012, 2, 0.005), PM.trig); lever.position.set(0, -0.022, 0); trig.add(lever);
  const btn = new THREE.Mesh(new THREE.CylinderGeometry(0.007, 0.007, 0.006, 16), PM.btn); btn.position.set(0, 0.044, -0.045); g.add(btn);
  g.trig = trig; g.btn = btn; g.visible = false; return g;
}
const pistols = [makePistol(), makePistol()];
function updatePistols(inp) {
  const on = inXR() && S.placed && !S.placing;
  ctrls.forEach((info, i) => {
    const pi = pistols[i], gp = info.src?.gamepad, isCtl = !!gp && !info.src.hand;
    if (pi.parent !== info.g) info.g.add(pi);
    pi.visible = on && isCtl && info.src.handedness !== 'left';
    if (info.g.children[0] && info.g.children[0] !== pi) info.g.children[0].visible = !pi.visible;
    if (!pi.visible) return;
    const v = gp.buttons[0]?.value || 0;
    pi.trig.position.z = -0.07 + v * 0.022; pi.trig.rotation.x = -v * 0.25;
    pi.btn.material.emissiveIntensity = me.want ? 1.4 : 0.2;
  });
}
pistols.forEach(p => { p.position.set(0, -0.01, 0.035); p.rotation.x = -0.35; });

// grilletto = acceleratore analogico, come la pistola delle piste vere. A o X = cambio corsia. B o Y = pannello.
// Solo mani: pollice e indice della destra fanno da grilletto (più li avvicini, più corre); pizzico della sinistra = cambio corsia.
const kb = { thr: 0, lane: false };
const PINCH_OPEN = 0.085, PINCH_CLOSED = 0.018;
function readInput(dt) {
  const inp = { thr: 0, lane: false };
  // tastiera: tieni premuto freccia su o W e l'acceleratore sale piano; lo lasci e scende di colpo
  const kd = keys.ArrowUp || keys.KeyW;
  kb.thr = kd ? Math.min(keys.ShiftLeft || keys.ShiftRight ? 0.55 : 1, kb.thr + dt * 1.5) : Math.max(0, kb.thr - dt * 8);
  inp.thr = Math.max(kb.thr, touch.thr);
  if (kb.lane || touch.lane) { inp.lane = true; kb.lane = touch.lane = false; }
  if (inXR()) {
    for (const info of ctrls) {
      if (info.src?.hand) {
        const j = info.hand?.joints, ti = j?.['index-finger-tip'], tt = j?.['thumb-tip'];
        if (!ti || !tt || !ti.visible) continue;
        const dist = ti.position.distanceTo(tt.position);
        const v = THREE.MathUtils.clamp((PINCH_OPEN - dist) / (PINCH_OPEN - PINCH_CLOSED), 0, 1);
        if (info.src.handedness === 'right') inp.thr = Math.max(inp.thr, v);
        else { const p = v > 0.9; if (p && !info.lWas) inp.lane = true; info.lWas = p; }
        continue;
      }
      const gp = info.src?.gamepad; if (!gp) continue;
      inp.thr = Math.max(inp.thr, gp.buttons[0]?.value || 0); // anche il sinistro, per i mancini
      const a = !!gp.buttons[4]?.pressed; if (a && !info.aWas) inp.lane = true; info.aWas = a;
      const b = !!gp.buttons[5]?.pressed; if (b && !info.bWas) togglePanel(); info.bWas = b;
    }
  }
  return inp;
}
// ---------- rimettere l'auto in pista con le mani ----------
// Dopo un'uscita: avvicina la mano all'auto e chiudi (grilletto, impugnatura o pizzico), portala sulla corsia e lascia.
// Se la lasci a meno di 6 cm da una corsia si aggancia da sola; altrimenti cade sul tavolo e puoi riprovare.
const grab = { info: null, mouse: false };
const gv = new THREE.Vector3(), gv2 = new THREE.Vector3();
const canGrab = () => S.handPut && S.mode === 'race' && !!me.off;
function grabPoint(info, out) {
  if (isHand(info)) {
    const j = info.hand?.joints, ti = j?.['index-finger-tip'], tt = j?.['thumb-tip'];
    if (!ti || !tt || !ti.visible) return null;
    return ti.getWorldPosition(out).add(tt.getWorldPosition(gv2)).multiplyScalar(0.5);
  }
  return out.setFromMatrixPosition(info.g.matrixWorld);
}
function closedOf(info) {
  if (isHand(info)) { const j = info.hand?.joints, ti = j?.['index-finger-tip'], tt = j?.['thumb-tip']; return !!(ti && tt && ti.visible && ti.position.distanceTo(tt.position) < 0.03); }
  const gp = info.src?.gamepad; return !!(info.squeeze || (gp && (gp.buttons[0]?.value || 0) > 0.6));
}
function holdAt(world) {
  const l = content.worldToLocal(gv2.copy(world));
  Object.assign(me.off, { x: l.x, z: l.z, y: Math.max(0, l.y - 0.012), vx: 0, vz: 0, vy: 0, w: 0 }); me.off.roll *= 0.85;
}
function dropHeld(info) {
  me.held = false; grab.info = null; grab.mouse = false;
  if (putBack(me, S.samples, me.off.x, me.off.z)) { beep(880, 0.08); if (info) pulse(info, 0.5, 60); flash('Auto rimessa in corsia: via!'); }
  else { me.off.t = Math.min(me.off.t, 3); flash('Avvicinala di più a una corsia per rimetterla in pista'); }
}
function updateGrab() {
  me.manual = S.handPut;
  if (!canGrab()) { if (me.held) { me.held = false; grab.info = null; grab.mouse = false; } return; }
  if (!inXR()) return;
  const car = myCar.getWorldPosition(gv);
  for (const info of ctrls) {
    if (!info.src) continue;
    const p = grabPoint(info, info.gp || (info.gp = new THREE.Vector3())), cl = closedOf(info);
    if (grab.info === info) { if (cl && p) holdAt(p); else dropHeld(info); }
    else if (!me.held && p && cl && !info.gWas && p.distanceTo(car) < 0.1) { grab.info = info; me.held = true; beep(520, 0.05); pulse(info, 0.4, 40); holdAt(p); }
    info.gWas = cl;
  }
}
// sullo schermo: clicca l'auto uscita e trascinala sulla corsia
{
  const el = renderer.domElement, rc = new THREE.Raycaster(), m2 = new THREE.Vector2(), plane = new THREE.Plane(), hit = new THREE.Vector3();
  const setRay = e => { const r = el.getBoundingClientRect(); m2.set((e.clientX - r.left) / r.width * 2 - 1, -(e.clientY - r.top) / r.height * 2 + 1); rc.setFromCamera(m2, camera); };
  el.addEventListener('pointerdown', e => {
    if (inXR() || !canGrab()) return; setRay(e);
    if (!rc.intersectObject(myCar, true).length) return;
    grab.mouse = true; me.held = true; orbit.enabled = false; el.setPointerCapture(e.pointerId); beep(520, 0.05);
  });
  el.addEventListener('pointermove', e => {
    if (!grab.mouse) return; setRay(e);
    const y = trackRoot.localToWorld(gv.set(0, TY + 0.03, 0)).y; plane.set(new THREE.Vector3(0, 1, 0), -y);
    if (rc.ray.intersectPlane(plane, hit)) holdAt(hit.setY(y + 0.012));
  });
  for (const ev of ['pointerup', 'pointercancel']) el.addEventListener(ev, () => { if (!grab.mouse) return; orbit.enabled = true; dropHeld(null); });
}
// schermo touch o mouse: barra verticale dell'acceleratore (trascini su e giù) e tasto cambio corsia
const touch = { thr: 0, lane: false };
{
  const bar = $('thrBar'), fill = bar.querySelector('i');
  const set = e => { const r = bar.getBoundingClientRect(); touch.thr = Math.max(0, Math.min(1, (r.bottom - e.clientY) / r.height)); fill.style.height = Math.round(touch.thr * 100) + '%'; };
  bar.addEventListener('pointerdown', e => { e.preventDefault(); audioOn(); bar.setPointerCapture(e.pointerId); set(e); });
  bar.addEventListener('pointermove', e => { if (bar.hasPointerCapture(e.pointerId)) set(e); });
  for (const ev of ['pointerup', 'pointercancel']) bar.addEventListener(ev, () => { touch.thr = 0; fill.style.height = '0%'; });
  $('tlane').addEventListener('pointerdown', e => { e.preventDefault(); audioOn(); touch.lane = true; });
}

// ---------- rete (PeerJS: connessione diretta tra browser, nessun server da gestire) ----------
const PREFIX = 'pistatascabile-v1-';
const net = {
  peer: null, isHost: false, guest: false, code: '', conns: new Map(), hostConn: null, myId: 'me',
  broadcast(m) { for (const c of this.conns.values()) if (c.open) c.send(m); },
};
const CODE_CHARS = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
function hostRoom() {
  return new Promise((res, rej) => {
    const code = Array.from({ length: 4 }, () => CODE_CHARS[Math.floor(Math.random() * CODE_CHARS.length)]).join('');
    const peer = new Peer(PREFIX + code);
    peer.on('open', () => { net.peer = peer; net.isHost = true; net.code = code; net.myId = 'host'; res(code); });
    peer.on('error', e => { if (e.type === 'unavailable-id') hostRoom().then(res, rej); else { lobbyMsg('Errore di rete: ' + e.type); rej(e); } });
    peer.on('connection', c => {
      c.on('data', d => onHostData(c, d));
      c.on('close', () => { net.conns.delete(c.peer); dropRemote(c.peer); sendLobby(); });
    });
  });
}
function onHostData(c, d) {
  if (d.t === 'hello') {
    net.conns.set(c.peer, c);
    const used = new Set([0, ...[...remotes.values()].map(r => r.slot)]);
    let slot = 1; while (used.has(slot)) slot++;
    addRemote(c.peer, String(d.name || 'Pilota').slice(0, 14), slot, CARS[d.car] ? d.car : 'saetta', d.color);
    c.send({ t: 'welcome', id: c.peer, slot, seq: S.seq, decor: decorOf(), mode: S.mode === 'build' || S.mode === 'done' ? 'build' : 'build' });
    sendLobby(); flash(d.name + ' è entrato');
  } else if (d.t === 'st') { const r = remotes.get(c.peer); if (r) r.st = d; }
}
function sendLobby() {
  const players = [{ id: 'host', name: S.name, slot: 0, car: me.car, color: S.color }, ...[...remotes.entries()].map(([id, r]) => ({ id, name: r.name, slot: r.slot, car: r.car, color: r.color }))];
  net.broadcast({ t: 'lobby', players }); updateLobbyList(players);
}
function joinRoom(code) {
  return new Promise((res, rej) => {
    const peer = new Peer();
    peer.on('error', e => { lobbyMsg(e.type === 'peer-unavailable' ? 'Stanza non trovata: controlla il codice' : 'Errore di rete: ' + e.type); rej(e); });
    peer.on('open', () => {
      net.peer = peer;
      const c = peer.connect(PREFIX + code, { reliable: true });
      c.on('open', () => { net.hostConn = c; net.guest = true; net.code = code; c.send({ t: 'hello', name: S.name, car: me.car, color: S.color }); });
      c.on('data', d => onGuestData(d, res));
      c.on('close', () => { flash('L\'host ha chiuso la stanza'); lobbyMsg('L\'host ha chiuso la stanza'); });
    });
  });
}
function onGuestData(d, res) {
  if (d.t === 'welcome') { net.myId = d.id; me.slot = d.slot; recolorMe(); if (d.decor) S.decorMap[d.seq] = d.decor; setTrack(d.seq, false); res && res(); }
  else if (d.t === 'lobby') {
    const ids = new Set();
    for (const p of d.players) if (p.id !== net.myId) { ids.add(p.id); if (!remotes.has(p.id)) addRemote(p.id, p.name, p.slot, CARS[p.car] ? p.car : 'saetta', p.color); }
    for (const id of [...remotes.keys()]) if (!ids.has(id)) dropRemote(id);
    updateLobbyList(d.players); refreshUI();
  }
  else if (d.t === 'track') { if (d.decor) S.decorMap[d.seq] = d.decor; setTrack(d.seq, false); }
  else if (d.t === 'decor') { if (d.decor && d.seq === S.seq) { S.decorMap[d.seq] = d.decor; buildTrackMesh(); } }
  else if (d.t === 'go') startRace(false);
  else if (d.t === 'mode') { S.mode = d.m; setTrack(S.seq, false); }
  else if (d.t === 'all') for (const [id, st] of Object.entries(d.s)) { if (id !== net.myId && remotes.has(id)) remotes.get(id).st = st; }
}
function addRemote(id, name, slot, car, color) {
  const mesh = makeCar(colorOf(slot, color), name, car, slot + 1); content.add(mesh);
  remotes.set(id, { name, slot, car, color, mesh, st: null, vis: gridState(slot) });
  refreshUI();
}
function dropRemote(id) { const r = remotes.get(id); if (r) { content.remove(r.mesh); remotes.delete(id); refreshUI(); } }
function stopEngine(mesh) { const en = engines.get(mesh); if (en) { try { en.o1.stop(); en.o2.stop(); en.g.disconnect(); en.ng.disconnect(); } catch (e) { } engines.delete(mesh); } }
function recolorMe() { content.remove(myCar); stopEngine(myCar); myCar = makeCar(colorOf(me.slot, S.color), null, me.car, me.slot + 1); content.add(myCar); resetGrid(); }
let netT = 0;
const fx2 = (v, n) => +(+v || 0).toFixed(n);
function netTick(t) {
  if (!net.peer || t - netT < 1 / 20) return; netT = t;
  const st = { u: fx2(me.u, 2), d: fx2(me.d, 3), x: fx2(me.x, 4), z: fx2(me.z, 4), a: fx2(me.a, 3), y: fx2(me.y, 3), v: fx2(me.v, 2), sl: fx2(me.slide, 2), r: fx2(me.ratio, 2), th: fx2(me.thr, 2), o: me.off ? 1 : 0, ro: fx2(me.off?.roll, 2), m: me.marshalT > 0 ? 1 : 0, l: me.laps, i: me.idx, f: me.fin, b: fx2(me.best, 2) };
  if (net.guest && net.hostConn?.open) net.hostConn.send({ t: 'st', ...st });
  if (net.isHost && net.conns.size) {
    const s = { host: st }; for (const [id, r] of remotes) if (r.st) s[id] = r.st;
    net.broadcast({ t: 'all', s });
  }
}
function updateRemotes(dt) {
  for (const r of remotes.values()) {
    const v = r.vis, st = r.st;
    if (st && S.mode !== 'build') {
      const k = Math.min(1, dt * 14);
      if (Math.hypot(st.x - v.x, st.z - v.z) > 0.25) { v.x = st.x; v.z = st.z; v.a = st.a; } // rimessa in pista: salta subito
      else { v.x += (st.x - v.x) * k; v.z += (st.z - v.z) * k; let da = st.a - v.a; da = Math.atan2(Math.sin(da), Math.cos(da)); v.a += da * k; }
      v.y += ((st.y || 0) - v.y) * k;
      Object.assign(v, { u: st.u, d: st.d, v: st.v, slide: st.sl, ratio: st.r, thr: st.th, off: st.o ? { roll: st.ro } : null, marshalT: st.m, laps: st.l });
    } else { const g = gridState(r.slot); Object.assign(v, { x: g.x, z: g.z, a: g.a, y: 0, u: g.u, d: g.d, v: 0, off: null, thr: 0, slide: 0 }); }
    placeMesh(r.mesh, v, dt);
  }
}

// ---------- lobby ----------
function lobbyMsg(m) { $('lmsg').textContent = m; }
function updateLobbyList(players) {
  $('plist').innerHTML = '';
  for (const p of players) {
    const li = document.createElement('li'); li.textContent = p.name + (p.id === 'host' ? ' (host)' : '');
    li.style.setProperty('--c', colorOf(p.slot, p.color)); $('plist').appendChild(li);
  }
}
function readName() { S.name = ($('name').value.trim() || 'Pilota').slice(0, 14); try { localStorage.setItem('pt-name', S.name); } catch (e) { } }
try { $('name').value = localStorage.getItem('pt-name') || ''; me.car = CARS[localStorage.getItem('pt-car')] ? localStorage.getItem('pt-car') : 'saetta'; S.color = localStorage.getItem('pt-color') || ''; S.saved = JSON.parse(localStorage.getItem('pt-tracks') || '[]').filter(t => typeof t.seq === 'string'); } catch (e) { }
// colore della carrozzeria a scelta
function renderColors() {
  $('colors').innerHTML = PAINTS.map(c => `<button class="sw" style="background:${c}" data-c="${c}" aria-label="Colore ${c}" aria-pressed="${c === S.color}"></button>`).join('');
  for (const b of $('colors').querySelectorAll('button')) b.onclick = () => { S.color = b.dataset.c; try { localStorage.setItem('pt-color', S.color); } catch (e) { } renderColors(); recolorMe(); };
}
renderColors();
function renderCars() {
  const max = { vmax: 4.0, acc: 11.5, grip: 16.5, brk: 14 };
  $('cars').innerHTML = Object.entries(CARS).map(([k, c]) => `<button class="car" data-car="${k}" aria-pressed="${k === me.car}"><b>${c.name}</b><small>${c.desc}</small>
    <span class="bar">Velocità<i style="--w:${Math.round(c.vmax / max.vmax * 100)}%"></i></span>
    <span class="bar">Spunto<i style="--w:${Math.round(c.acc / max.acc * 100)}%"></i></span>
    <span class="bar">Tenuta<i style="--w:${Math.round(c.grip / max.grip * 100)}%"></i></span>
    <span class="bar">Freno<i style="--w:${Math.round(c.brk / max.brk * 100)}%"></i></span></button>`).join('');
  for (const b of $('cars').querySelectorAll('button')) b.onclick = () => {
    me.car = b.dataset.car; try { localStorage.setItem('pt-car', me.car); } catch (e) { }
    renderCars(); recolorMe();
  };
}
renderCars(); recolorMe();
function toReady(title) {
  $('step1').classList.add('hidden'); $('step2').classList.remove('hidden'); $('rtitle').textContent = title;
}
$('bSolo').onclick = () => { readName(); S.solo = true; S.timeTrial = false; if (!bot) makeBot(); toReady('Gara contro Robo'); $('roomBox').classList.add('hidden'); };
$('bTime').onclick = () => { readName(); S.solo = true; S.timeTrial = true; if (bot) { content.remove(bot.mesh); stopEngine(bot.mesh); bot = null; } toReady('Prova a tempo'); $('roomBox').classList.add('hidden'); refreshUI(); };
$('bHost').onclick = async () => {
  readName(); S.solo = false; lobbyMsg('Creo la stanza…');
  try { const code = await hostRoom(); toReady('Stanza creata'); $('code').textContent = code; lobbyMsg(''); sendLobby(); refreshUI(); }
  catch (e) { }
};
$('bJoin').onclick = async () => {
  readName(); S.solo = false;
  const code = $('jcode').value.trim().toUpperCase(); if (code.length < 4) { lobbyMsg('Scrivi il codice di 4 lettere'); return; }
  lobbyMsg('Mi collego…');
  try { await joinRoom(code); toReady('Sei nella stanza'); $('code').textContent = code; lobbyMsg(''); refreshUI(); } catch (e) { }
};
$('bCode').onclick = () => {
  const seq = decodeTrack($('tcode').value), a = analyze(seq);
  if (!seq || !a.closed || !a.ok) { lobbyMsg('Codice pista non valido: controlla le lettere'); return; }
  if (net.guest) { lobbyMsg('La pista la sceglie chi ha creato la stanza'); return; }
  setTrack(seq); lobbyMsg('Pista caricata: ' + S.L.toFixed(1) + ' m');
};
$('bXR').onclick = () => enterXR().catch(e => lobbyMsg('Impossibile avviare la realtà mista: ' + e.message));
$('bScreen').onclick = () => { $('lobby').classList.add('hidden'); $('ui').classList.remove('hidden'); $('hud').classList.remove('hidden'); audioOn(); refreshUI(); };
$('bXR2').onclick = $('bXR').onclick;
$('bLobby').onclick = () => { $('lobby').classList.remove('hidden'); $('ui').classList.add('hidden'); $('hud').classList.add('hidden'); };
(async () => {
  let ok = false; try { ok = await navigator.xr?.isSessionSupported('immersive-ar'); } catch (e) { }
  if (!ok) { $('bXR').classList.add('hidden'); $('bXR2').classList.add('hidden'); $('noxr').classList.remove('hidden'); }
  else $('bScreen').textContent = 'Gioca sullo schermo';
})();

// ---------- installazione come app (Home del Quest, telefono, computer) ----------
let installEv = null;
try { navigator.serviceWorker?.register('./sw.js'); } catch (e) { }
addEventListener('beforeinstallprompt', e => { e.preventDefault(); installEv = e; });
const standalone = matchMedia('(display-mode: standalone)').matches || matchMedia('(display-mode: fullscreen)').matches;
if (standalone) $('instBox').classList.add('hidden');
addEventListener('appinstalled', () => { $('instBox').classList.add('hidden'); lobbyMsg('Installato: lo trovi tra le app'); });
$('bInstall').onclick = async () => {
  if (installEv) { installEv.prompt(); const r = await installEv.userChoice; installEv = null; if (r.outcome === 'accepted') lobbyMsg('Fatto! Lo trovi tra le app'); return; }
  const quest = /OculusBrowser|Quest/i.test(navigator.userAgent), h = $('instHelp');
  h.textContent = quest
    ? 'Nel browser del Quest apri il menu con i tre puntini in alto a destra e scegli "Installa app" (o "Aggiungi alla libreria"). Se non c\'è, aggiungi la pagina ai Preferiti: la ritrovi nella pagina iniziale del browser.'
    : 'Nel menu del browser scegli "Installa app" o "Aggiungi a schermata Home". Su iPhone: Condividi, poi "Aggiungi alla schermata Home".';
  h.classList.remove('hidden');
};

// ---------- aggiornamento automatico: se è uscita una versione nuova la carica da sola ----------
async function checkUpdate() {
  try {
    const r = await fetch('./version.json?t=' + Date.now(), { cache: 'no-store' }); if (!r.ok) return;
    const v = +(await r.json()).v; if (!(v > VERSION)) return;
    S.newVer = v;
    const idle = !inXR() && (S.mode === 'build' || S.mode === 'done') && !net.peer;
    if (idle) { location.replace(location.pathname + '?v=' + v); return; }
    flash('Versione ' + v + ' disponibile: si aggiorna appena esci dalla gara (o premi Aggiorna)');
  } catch (e) { }
}
setTimeout(checkUpdate, 1500); setInterval(checkUpdate, 60000);
addEventListener('visibilitychange', () => { if (!document.hidden) checkUpdate(); });

// ---------- ciclo principale ----------
let last = now();
const tmpP = new THREE.Vector3();
renderer.setAnimationLoop((t, frame) => {
  const tn = now(), dt = Math.min(0.05, tn - last); last = tn;
  if (inXR()) monitorFps(tn);
  // hit-test per appoggiare la pista
  if (frame && hitSource && S.placing) {
    const hits = frame.getHitTestResults(hitSource);
    if (hits.length) {
      const pose = hits[0].getPose(renderer.xr.getReferenceSpace());
      reticle.visible = true; reticle.matrix.fromArray(pose.transform.matrix);
    } else reticle.visible = false;
  }
  if (S.placing && !hitSource) reticle.visible = false;
  if (frame && inXR()) {
    let np = 0; try { np = updatePlanes(frame); } catch (e) { }
    if (S.placing && !np && !S.roomAsked && now() - S.xrT0 > 3) {
      S.roomAsked = true;
      const ses = renderer.xr.getSession();
      if (ses?.initiateRoomCapture) ses.initiateRoomCapture().catch(() => { });
    }
  }
  trackRoot.visible = !inXR() || S.placed || S.placing;
  if (inXR() && S.placing) {
    // anteprima: tavolo e pista seguono il mirino
    const cam = renderer.xr.getCamera(), head = tv.setFromMatrixPosition(cam.matrixWorld);
    if (reticle.visible) tmpP.setFromMatrixPosition(reticle.matrix);
    else { const f = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion).setY(0).normalize(); tmpP.copy(head).addScaledVector(f, 1.4).setY(0); }
    applySurface(tmpP);
    const f2 = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion); trackRoot.rotation.y = Math.atan2(-f2.x, -f2.z);
    placeSun();
  }
  updateGrab();
  const inp = readInput(dt);
  if (inp.lane && S.mode !== 'check') ACTIONS.lane();
  updatePistols(inp);
  updateDrag(dt);
  if (S.mode === 'check' && S.check) { runCheck(inp); if (Math.floor(tn * 10) !== S.ckT) { S.ckT = Math.floor(tn * 10); drawPanel(); } }
  if (S.mode === 'count') {
    const left = 3 - (tn - S.countT), n = Math.ceil(left);
    if (n !== S.lastN) { S.lastN = n; if (n > 0) beep(440, 0.15); }
    drawBoard(n > 0 ? String(n) : 'VIA!', LAPS + ' giri', n > 0 ? '#ef4444' : '#22c55e');
    if (left <= 0) { S.mode = 'race'; S.raceT0 = tn; beep(880, 0.3); refreshUI(); }
  } else if (S.mode === 'race' || S.mode === 'done') {
    updateCar(me, S.mode === 'race' ? inp.thr : 0, dt);
    const [a, b] = statusText(); drawBoard(a, b.split(' · ').slice(0, 2).join(' · '), S.mode === 'done' ? '#22c55e' : '#22d3ee');
    if (Math.floor(tn * 4) !== S.uiT) { S.uiT = Math.floor(tn * 4); refreshUI(); }
  } else {
    drawBoard(S.trackName ? S.trackName.toUpperCase() : 'PISTA TASCABILE', S.closed ? S.L.toFixed(1) + ' m · ' + LAPS + ' giri' : 'In costruzione', '#22d3ee');
    if (Math.floor(tn * 2) !== S.uiT) { S.uiT = Math.floor(tn * 2); if (now() - flashT < 3.5) refreshUI(); }
  }
  placeMesh(myCar, me, dt);
  updateBot(dt); updateRemotes(dt);
  // tamponamenti nella stessa corsia
  if (S.mode === 'race' || S.mode === 'done') {
    let h = 0;
    if (bot) h = Math.max(h, bumpOn(me, bot, S.samples, true));
    for (const r of remotes.values()) if (r.st) h = Math.max(h, bumpOn(me, r.vis, S.samples, false));
    if (h > 0.15) { fx.impact = Math.min(1, 0.3 + h * 0.4); thump(Math.min(0.5, h * 0.2), 260); }
  }
  netTick(tn);
  updateParticles(dt); haptics(dt); updateAid();
  if (actx) {
    const run = S.mode === 'race' || S.mode === 'done' || S.mode === 'count';
    runEngine(myCar, me, specOf(me).vmax, run && S.mode !== 'count' ? me.thr : 0, run);
    if (bot) runEngine(bot.mesh, bot, CARS[bot.car].vmax, bot.thr || 0, run);
    for (const r of remotes.values()) runEngine(r.mesh, r.vis, CARS[r.car]?.vmax || 3.5, r.vis.thr || 0, run);
  }
  // occlusione con la Depth API
  if (inXR()) { const dm = renderer.xr.getDepthSensingMesh?.(); if (dm) { dm.visible = S.occl; if (S.occl && !S.depthSaid) { S.depthSaid = true; flash('Occlusione attiva: mani e mobili veri coprono la pista'); } } }
  // pulsantino sul polso sinistro
  menuChip.visible = false;
  if (inXR() && S.placed) for (const info of ctrls) if (info.src?.handedness === 'left') {
    const obj = info.src.hand ? info.c : info.g; obj.updateMatrixWorld();
    menuChip.position.setFromMatrixPosition(obj.matrixWorld); menuChip.position.y += 0.06;
    menuChip.lookAt(tv.setFromMatrixPosition(renderer.xr.getCamera().matrixWorld)); menuChip.visible = true;
  }
  // evidenzia i pulsanti puntati
  if (inXR() && panel.visible) {
    let h = null;
    for (const info of ctrls) {
      if (!info.src) continue;
      const hit = ctrlRay(info).intersectObject(panel)[0];
      info.line.scale.z = hit ? hit.distance : 0.6;
      if (hit) h = panelHit(hit.uv) || h;
    }
    if (h !== hoverId) { hoverId = h; drawPanel(); }
  }
  if (!inXR()) orbit.update();
  renderer.render(scene, camera);
});
addEventListener('resize', () => { camera.aspect = innerWidth / innerHeight; camera.updateProjectionMatrix(); renderer.setSize(innerWidth, innerHeight); });

// avvio
sun.position.set(1.2, 2.6, 0.8);
setTrack(S.seq);
window.__game = {
  S, me, ACTIONS, act, encodeTrack, decodeTrack, setTrack, dressInfo: () => dressInfo && { ...dressInfo, d: undefined }, camera: () => camera, orbit: () => orbit, myCar: () => myCar, content: () => content, models: () => Object.fromEntries(Object.entries(MODELS).map(([k, v]) => [k, v.map(m => m.tris)])), bot: () => bot, remotesDbg: () => [...remotes.values()].map(r => ({ name: r.name, st: r.st && { u: r.st.u, l: r.st.l } })),
  calls: () => renderer.info.render.calls, info: () => ({ ...renderer.info.render, mem: { ...renderer.info.memory } }),
  depth: () => ({ has: hasDepth(), feats: renderer.xr.getSession()?.enabledFeatures || null, mesh: !!renderer.xr.getDepthSensingMesh?.() }),
  rate: () => ({ rate: S.rate, fps: S.fps, rates: S.rates }),
  aid: () => (aidRing.visible ? aidRing.material.color.getHexString() : null),
  closeup() { const w = new THREE.Vector3(); myCar.getWorldPosition(w); orbit.target.copy(w); camera.position.set(w.x - 0.05, w.y + 0.13, w.z + 0.3); orbit.update(); },
  overview() { orbit.target.set(0, 0, 0); camera.position.set(0.3, 1.7, 2.6); orbit.update(); },
  debug: () => ({ reticle: reticle.visible, hit: !!hitSource, planes: planeMeshes.size, root: trackRoot.position.toArray().map(v => +v.toFixed(2)), table: tableG.visible, onReal: S.onReal, panel: panel.visible ? panel.position.toArray().map(v => +v.toFixed(2)) : null }),
  aimAt(id) { // per i test: punta il controller destro al pulsante id del pannello
    const r = panelRects.find(q => q.id === id); if (!r || !window.__xr) return null;
    panel.updateMatrixWorld();
    const pw = 0.44, ph = 0.44 * PH / PW;
    const local = new THREE.Vector3(((r.x + r.w / 2) / PW - 0.5) * pw, (0.5 - (r.y + r.h / 2) / PH) * ph, 0);
    const world = panel.localToWorld(local);
    const from = world.clone().add(new THREE.Vector3(0, 0.1, 0.35).applyQuaternion(panel.quaternion));
    const q = new THREE.Quaternion().setFromUnitVectors(new THREE.Vector3(0, 0, -1), world.clone().sub(from).normalize());
    const c = window.__xr.controllers.right; c.position.set(from.x, from.y, from.z); c.quaternion.set(q.x, q.y, q.z, q.w);
    return { world: world.toArray().map(v => +v.toFixed(2)) };
  },
};

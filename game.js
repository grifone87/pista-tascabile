import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
import { XRControllerModelFactory } from 'three/addons/webxr/XRControllerModelFactory.js';
import { XRHandModelFactory } from 'three/addons/webxr/XRHandModelFactory.js';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';
import { CARS } from './physics.js?v=7';
import { stepRacer, autopilot, collideCars, assists, lateral } from './sim.js?v=7';
import { T, START, analyze, canAdd, autoClose, sampleTrack, PRESETS } from './track.js?v=7';

// ---------- versione (si alza a ogni pubblicazione, si vede in alto nel gioco) ----------
const VERSION = 7;

// ---------- costanti di gioco ----------
const W = 0.15, DS = 0.01;
let LAPS = 3;
const BOT_LEVELS = [['facile', 0.8], ['normale', 0.9], ['difficile', 1]];
const COLORS = ['#ff4b2b', '#1f8bff', '#ffc21a', '#22c55e', '#a855f7', '#ff5fa8'];
const SCALES = [0.6, 1, 1.6];
const $ = id => document.getElementById(id);
for (const el of document.querySelectorAll('.ver')) el.textContent = 'versione ' + VERSION;

// ---------- stato ----------
const S = {
  seq: 'SSRRSSRR', samples: [], N: 0, closed: true,
  mode: 'build',          // build | count | race | done
  placing: false,         // in MR: scegli dove appoggiare la pista
  placed: false,
  scaleI: 1, presetI: 0, botI: 1, ctrl: 'volante', assist: true, occl: true, view: 'stanza', checked: false, check: null,
  countT: 0, raceT0: 0,
  name: 'Pilota', solo: true, msg: '',
};
const me = { id: 'me', slot: 0, car: 'saetta', x: 0, z: 0, a: 0, v: 0, vx: 0, vy: 0, r: 0, ax: 0, ay: 0, slip: 0, idx: 0, laps: -1, half: true, fin: 0, steer: 0 };
const remotes = new Map();   // id -> {name, slot, st:{...}, mesh}
let bot = null;

// ---------- renderer e scena ----------
const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
renderer.setSize(innerWidth, innerHeight);
renderer.outputColorSpace = THREE.SRGBColorSpace;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1.05;
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;
renderer.xr.enabled = true;
// come nelle demo WebXR più curate: risoluzione un po' più alta al centro, meno ai bordi
renderer.xr.setFramebufferScaleFactor(1.2);
renderer.xr.setFoveation(0.5);
$('scene').appendChild(renderer.domElement);

const scene = new THREE.Scene();
const deskBg = new THREE.Color('#1b2230');
scene.background = deskBg;
const pmrem = new THREE.PMREMGenerator(renderer);
scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

const camera = new THREE.PerspectiveCamera(50, innerWidth / innerHeight, 0.01, 50);
camera.position.set(0.15, 0.75, 0.95);
const orbit = new OrbitControls(camera, renderer.domElement);
orbit.target.set(0, 0, 0); orbit.enableDamping = true; orbit.maxPolarAngle = 1.45;
orbit.minDistance = 0.4; orbit.maxDistance = 5;

scene.add(new THREE.HemisphereLight('#ffffff', '#6a5a48', 0.7));
const sun = new THREE.DirectionalLight('#fff6e8', 2.2);
sun.castShadow = true;
sun.shadow.mapSize.set(2048, 2048);
sun.shadow.bias = -0.0004; sun.shadow.normalBias = 0.01;
const sc = sun.shadow.camera; sc.left = sc.bottom = -1.6; sc.right = sc.top = 1.6; sc.near = 0.1; sc.far = 6;
scene.add(sun, sun.target);

// radice della pista (ancorata nella stanza) e contenuto (centrato)
const trackRoot = new THREE.Group(); scene.add(trackRoot);
const content = new THREE.Group(); trackRoot.add(content);
const trackMesh = new THREE.Group(); content.add(trackMesh);

// pavimento: in MR solo ombre sul pavimento vero, sul monitor un tavolo di legno
const shadowCatcher = new THREE.Mesh(new THREE.PlaneGeometry(6, 6), new THREE.ShadowMaterial({ opacity: 0.38 }));
shadowCatcher.rotation.x = -Math.PI / 2; shadowCatcher.receiveShadow = true;
trackRoot.add(shadowCatcher);
const deskFloor = new THREE.Mesh(new THREE.CircleGeometry(3.2, 64), new THREE.MeshStandardMaterial({ map: woodTexture(), roughness: 0.75 }));
deskFloor.rotation.x = -Math.PI / 2; deskFloor.position.y = -0.001; deskFloor.receiveShadow = true;
trackRoot.add(deskFloor);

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
const asphaltTex = canvasTex(256, 256, (g, w, h) => {
  g.fillStyle = '#30343c'; g.fillRect(0, 0, w, h);
  for (let i = 0; i < 2600; i++) { const v = 40 + Math.random() * 50; g.fillStyle = `rgb(${v},${v},${v + 6})`; g.fillRect(Math.random() * w, Math.random() * h, 1.5, 1.5); }
  g.fillStyle = 'rgba(255,255,255,.85)'; g.fillRect(w * 0.49, 0, w * 0.02, h * 0.5);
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
  road: new THREE.MeshStandardMaterial({ map: asphaltTex, bumpMap: asphaltTex, bumpScale: 0.6, roughness: 0.82, side: THREE.DoubleSide }),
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
function ribbon(pts, closed, offA, offB, yA, yB, colorFn, vertical) {
  // striscia tra due offset laterali (o verticale tra due altezze)
  const n = pts.length, cnt = closed ? n + 1 : n;
  const pos = [], uv = [], col = [], idx = [];
  let dist = 0;
  for (let i = 0; i < cnt; i++) {
    const p = pts[i % n];
    if (i > 0) { const q = pts[(i - 1) % n]; dist += Math.hypot(p.x - q.x, p.z - q.z); }
    const rx = -Math.sin(p.a), rz = Math.cos(p.a);
    pos.push(p.x + rx * offA, yA, p.z + rz * offA, p.x + rx * offB, yB, p.z + rz * offB);
    uv.push(0, dist / 0.15, 1, dist / 0.15);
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

const plateGeo = new RoundedBoxGeometry(T * 0.985, 0.012, T * 0.985, 3, 0.004);
const grassGeo = new RoundedBoxGeometry(T * 0.985, 0.01, T * 0.985, 3, 0.004);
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
// diorama: prato, alberi, tribuna, gomme e coni intorno al circuito
function decorate(a) {
  const r = rng(S.seq || 'x'), occ = a.cells, P = S.samples;
  let x0 = 1e9, x1 = -1e9, z0 = 1e9, z1 = -1e9;
  for (const c of occ) { const [x, z] = c.split(',').map(Number); x0 = Math.min(x0, x); x1 = Math.max(x1, x); z0 = Math.min(z0, z); z1 = Math.max(z1, z); }
  if (!occ.size) return;
  for (let x = x0; x <= x1; x++) for (let z = z0; z <= z1; z++) {
    if (occ.has(x + ',' + z)) continue;
    const g = new THREE.Mesh(grassGeo, M.grass); g.position.set(x * T, 0.005, z * T); g.receiveShadow = true; trackMesh.add(g);
    const n = 2 + Math.floor(r() * 3);
    for (let i = 0; i < n; i++) { const t = tree(r); t.position.set(x * T + (r() - 0.5) * T * 0.7, 0.01, z * T + (r() - 0.5) * T * 0.7); t.rotation.y = r() * 6; trackMesh.add(t); }
    for (let i = 0; i < 6; i++) { const t = tuft(r); t.position.set(x * T + (r() - 0.5) * T * 0.85, 0.01, z * T + (r() - 0.5) * T * 0.85); trackMesh.add(t); }
  }
  if (!S.closed) return;
  // gomme all'esterno delle curve, coni a inizio curva
  const N = P.length; let last = -999;
  for (let i = 0; i < N; i++) {
    const p = P[i];
    if (p.c && i - last > 12) {
      const mid = P[(i + 6) % N]; if (!mid.c) continue;
      last = i;
      const side = -mid.c, off = W / 2 + 0.045, rx = -Math.sin(mid.a), rz = Math.cos(mid.a);
      const st = tyreStack(2 + Math.floor(r() * 2)); st.position.set(mid.x + rx * off * side, 0.012, mid.z + rz * off * side); trackMesh.add(st);
      const cn = cone(); const q = P[(i + N - 4) % N]; cn.position.set(q.x - Math.sin(q.a) * (W / 2 + 0.04) * side, 0.012, q.z + Math.cos(q.a) * (W / 2 + 0.04) * side); trackMesh.add(cn);
    }
  }
  // tribuna lungo il rettilineo di partenza
  const p0 = P[Math.floor(T / 2 / DS)] || P[0];
  if (p0 && !p0.c) {
    const gs = grandstand(0.2); gs.rotation.y = -p0.a;
    const rx = -Math.sin(p0.a), rz = Math.cos(p0.a);
    gs.position.set(p0.x - rx * (W / 2 + 0.05), 0.012, p0.z - rz * (W / 2 + 0.05)); trackMesh.add(gs);
  }
}
// unisce i pezzi fermi con lo stesso materiale: molte meno chiamate di disegno, più fluido sul Quest
function batchStatic() {
  trackMesh.updateMatrixWorld(true);
  const inv = new THREE.Matrix4().copy(trackMesh.matrixWorld).invert(), groups = new Map(), drop = [];
  trackMesh.traverse(o => {
    if (!o.isMesh || o.isInstancedMesh || Array.isArray(o.material)) return;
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
function buildTrackMesh() {
  trackMesh.clear();
  const a = analyze(S.seq);
  // piastre dei pezzi
  let k = 0;
  for (const c of a.list) {
    const [cx, cz] = c.split(',').map(Number);
    const m = new THREE.Mesh(plateGeo, (k++ % 2) ? M.plateA : M.plateB);
    m.position.set(cx * T, 0.006, cz * T); m.receiveShadow = true; m.castShadow = true;
    trackMesh.add(m);
  }
  const pts = S.samples, closed = S.closed;
  if (pts.length > 1) {
    const road = new THREE.Mesh(ribbon(pts, closed, -W / 2, W / 2, 0.0125, 0.0125), M.road);
    road.receiveShadow = true; trackMesh.add(road);
    const stripe = (i, d) => (Math.floor(d / 0.025) % 2 ? cRed : cWhite);
    for (const s of [-1, 1]) {
      const curb = new THREE.Mesh(ribbon(pts, closed, s * W / 2, s * (W / 2 + 0.014), 0.0132, 0.0132, stripe), M.curb);
      curb.receiveShadow = true; trackMesh.add(curb);
      const off = s * (W / 2 + 0.028);
      const rail = new THREE.Mesh(ribbon(pts, closed, off, off, 0.012, 0.03, (i, d) => (Math.floor(d / 0.3) % 2 ? cRailA : cRailB), true), M.rail);
      rail.castShadow = true; rail.receiveShadow = true; trackMesh.add(rail);
    }
  }
  decorate(a);
  batchStatic();
  // linea di partenza + portale
  if (pts.length) {
    const p0 = pts[0];
    const line = new THREE.Mesh(new THREE.PlaneGeometry(0.025, W), M.checker);
    line.rotation.set(-Math.PI / 2, 0, -p0.a + Math.PI / 2 - Math.PI / 2);
    line.position.set(p0.x, 0.0135, p0.z); line.rotation.z = -p0.a; trackMesh.add(line);
    gantry.position.set(p0.x, 0.012, p0.z); gantry.rotation.y = -p0.a; trackMesh.add(gantry);
  }
  // freccia del prossimo pezzo durante la costruzione
  if (!S.closed && S.mode === 'build') {
    const e = a.end, H = T / 2, ang = e.h * Math.PI / 2;
    arrow.position.set(e.x * H + Math.cos(ang) * 0.06, 0.03, e.z * H + Math.sin(ang) * 0.06);
    arrow.rotation.set(0, -ang, -Math.PI / 2);
    trackMesh.add(arrow);
  }
  // centra
  const xs = [], zs = [];
  for (const c of a.list) { const [cx, cz] = c.split(',').map(Number); xs.push(cx); zs.push(cz); }
  if (!xs.length) { xs.push(0); zs.push(0); }
  const cx = (Math.min(...xs) + Math.max(...xs)) / 2 * T, cz = (Math.min(...zs) + Math.max(...zs)) / 2 * T;
  content.position.set(-cx, 0, -cz);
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
const SHAPES = {
  saetta: { len: 0.064, wid: 0.03, hi: 0.019, cab: 0.011, wing: false, wheel: 0.0085, nose: 0.012 },
  bisonte: { len: 0.07, wid: 0.036, hi: 0.022, cab: 0.009, wing: false, wheel: 0.0098, nose: 0.006, scoop: true },
  freccia: { len: 0.076, wid: 0.03, hi: 0.016, cab: 0.009, wing: true, wheel: 0.0085, nose: 0.02 },
};
function makeCar(color, name, type = 'saetta', num = 1) {
  const sh = SHAPES[type] || SHAPES.saetta, L = sh.len / 2, Wd = sh.wid - 0.008;
  const g = new THREE.Group(), body = new THREE.Group(); g.add(body); g.body = body;
  const paint = new THREE.MeshPhysicalMaterial({ color, metalness: 0.4, roughness: 0.2, clearcoat: 1, clearcoatRoughness: 0.04 });
  const prof = new THREE.Shape(), y0 = 0.007, y1 = sh.hi;
  prof.moveTo(-L, y0); prof.lineTo(L - 0.004, y0); prof.quadraticCurveTo(L + 0.002, y0 + 0.001, L, y0 + 0.006);
  prof.lineTo(L - sh.nose, y1 - 0.001); prof.lineTo(-L + 0.006, y1); prof.quadraticCurveTo(-L - 0.001, y1, -L, y0);
  const bodyM = new THREE.Mesh(new THREE.ExtrudeGeometry(prof, { depth: Wd, bevelEnabled: true, bevelThickness: 0.004, bevelSize: 0.003, bevelSegments: 4, curveSegments: 10 }), paint);
  bodyM.position.z = -Wd / 2; bodyM.castShadow = true; body.add(bodyM);
  const cab = new THREE.Shape(), cx = L - sh.nose - 0.004, ct = y1 + sh.cab;
  cab.moveTo(cx, y1 - 0.002); cab.lineTo(cx - 0.012, ct); cab.lineTo(cx - 0.012 - sh.len * 0.25, ct); cab.lineTo(cx - 0.02 - sh.len * 0.33, y1 - 0.002);
  const cw = Wd - 0.006;
  const glass = new THREE.Mesh(new THREE.ExtrudeGeometry(cab, { depth: cw, bevelEnabled: true, bevelThickness: 0.002, bevelSize: 0.0015, bevelSegments: 2 }), M.glass);
  glass.position.z = -cw / 2; glass.castShadow = true; body.add(glass);
  const roof = new THREE.Mesh(new THREE.BoxGeometry(sh.len * 0.25 + 0.002, 0.0018, cw + 0.002), paint);
  roof.position.set(cx - 0.012 - sh.len * 0.125, ct + 0.0016, 0); body.add(roof);
  // strisce racing
  const stripeM = new THREE.MeshStandardMaterial({ color: '#ffffff', roughness: 0.3 });
  for (const s of [-1, 1]) { const st = new THREE.Mesh(new THREE.BoxGeometry(sh.len * 0.98, 0.0012, 0.003), stripeM); st.position.set(0, y1 + 0.0012 - (s > 0 ? 0 : 0), s * 0.0035); st.visible = type !== 'saetta'; body.add(st); }
  if (sh.wing) {
    const wing = new THREE.Mesh(new THREE.BoxGeometry(0.009, 0.0015, sh.wid + 0.004), paint); wing.position.set(-L + 0.002, y1 + 0.009, 0); body.add(wing);
    for (const s of [-1, 1]) { const st = new THREE.Mesh(new THREE.BoxGeometry(0.003, 0.009, 0.002), M.tire); st.position.set(-L + 0.003, y1 + 0.004, s * 0.009); body.add(st); }
  }
  if (sh.scoop) { const sc = new THREE.Mesh(new THREE.BoxGeometry(0.012, 0.004, 0.01), M.tire); sc.position.set(L - 0.02, y1 + 0.001, 0); body.add(sc); }
  const tailMat = M.tail.clone(); g.tailMat = tailMat;
  for (const s of [-1, 1]) {
    const hl = new THREE.Mesh(new THREE.BoxGeometry(0.002, 0.003, 0.006), M.head); hl.position.set(L + 0.0015, 0.012, s * (Wd / 2 - 0.002)); body.add(hl);
    const tl = new THREE.Mesh(new THREE.BoxGeometry(0.002, 0.003, 0.007), tailMat); tl.position.set(-L - 0.0035, y1 - 0.004, s * (Wd / 2 - 0.002)); body.add(tl);
    // specchietti
    const mi = new THREE.Mesh(new THREE.BoxGeometry(0.003, 0.0025, 0.004), paint); mi.position.set(cx - 0.004, y1 + 0.001, s * (Wd / 2 + 0.004)); body.add(mi);
    // numero di gara sulle portiere
    const dec = new THREE.Mesh(new THREE.PlaneGeometry(0.013, 0.0095), numberMat(num));
    dec.position.set(-0.004, (y0 + y1) / 2 + 0.001, s * (Wd / 2 + 0.0041)); dec.rotation.y = s > 0 ? 0 : Math.PI; body.add(dec);
  }
  // splitter anteriore
  const sp = new THREE.Mesh(new THREE.BoxGeometry(0.006, 0.0012, Wd + 0.004), M.tire); sp.position.set(L - 0.001, y0 - 0.001, 0); body.add(sp);
  // ruote (fuori dal gruppo carrozzeria: non rollano)
  g.wheels = []; const r = sh.wheel, wx = L - 0.012, wz = sh.wid / 2 + 0.001;
  for (const [x, z] of [[wx, wz], [wx, -wz], [-wx, wz], [-wx, -wz]]) {
    const w = new THREE.Group(), spin = new THREE.Group(); w.add(spin);
    const tire = new THREE.Mesh(new THREE.CylinderGeometry(r, r, 0.007, 22), M.tire); tire.rotation.x = Math.PI / 2; tire.castShadow = true;
    const hub = new THREE.Mesh(new THREE.CylinderGeometry(r * 0.6, r * 0.6, 0.0072, 20), M.hub); hub.rotation.x = Math.PI / 2;
    spin.add(tire, hub);
    for (let k = 0; k < 5; k++) { const sk = new THREE.Mesh(new THREE.BoxGeometry(r * 1.1, 0.0012, 0.0076), M.tire); sk.rotation.z = k * Math.PI / 5; spin.add(sk); }
    const cap = new THREE.Mesh(new THREE.CylinderGeometry(r * 0.18, r * 0.18, 0.0078, 10), M.chrome); cap.rotation.x = Math.PI / 2; spin.add(cap); w.position.set(x, r, z); g.add(w); g.wheels.push(w);
  }
  if (name) {
    const c = document.createElement('canvas'); c.width = 256; c.height = 64;
    const x = c.getContext('2d'); x.fillStyle = 'rgba(11,18,32,.8)'; x.beginPath(); x.roundRect(4, 4, 248, 56, 28); x.fill();
    x.fillStyle = color; x.font = 'bold 34px system-ui,sans-serif'; x.textAlign = 'center'; x.textBaseline = 'middle'; x.fillText(name.slice(0, 12), 128, 34);
    const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace;
    const sp = new THREE.Sprite(new THREE.SpriteMaterial({ map: t, depthTest: false })); sp.scale.set(0.08, 0.02, 1); sp.position.y = 0.06; sp.renderOrder = 5; g.add(sp);
  }
  return g;
}
// posa la macchina: rollio e beccheggio dalle accelerazioni (sospensioni finte ma credibili)
function placeMesh(mesh, s, dt = 1) {
  mesh.position.set(s.x, 0.0125, s.z); mesh.rotation.y = -s.a;
  const spin = (s.v || 0) * dt / 0.009;
  for (const w of mesh.wheels) w.children[0].rotation.z -= spin;
  mesh.wheels[0].rotation.y = mesh.wheels[1].rotation.y = -(s.steer || 0);
  const k = Math.min(1, dt * 8);
  mesh.body.rotation.x += ((-(s.ay || 0) * 0.018) - mesh.body.rotation.x) * k;
  mesh.body.rotation.z += (((s.ax || 0) * 0.01) - mesh.body.rotation.z) * k;
  if (mesh.tailMat) mesh.tailMat.emissiveIntensity = s.braking ? 5 : 1.2;
}
// segni delle gomme sull'asfalto
const SKID_N = 900;
const skids = new THREE.InstancedMesh(new THREE.PlaneGeometry(0.006, 0.005).rotateX(-Math.PI / 2), new THREE.MeshBasicMaterial({ color: '#0a0a0a', transparent: true, opacity: 0.55, depthWrite: false }), SKID_N);
skids.count = 0; skids.frustumCulled = false; skids.renderOrder = 1; content.add(skids);
let skidI = 0; const skM = new THREE.Matrix4(), skQ = new THREE.Quaternion(), skS = new THREE.Vector3(1, 1, 1), skP = new THREE.Vector3(), skY = new THREE.Vector3(0, 1, 0);
function addSkids(c) {
  if (!(c.slip > 0.11 && Math.abs(c.vx) > 0.08) && !(c.braking && c.vx > 0.4)) return;
  const L = 0.02, ca = Math.cos(c.a), sa = Math.sin(c.a);
  skQ.setFromAxisAngle(skY, -c.a);
  for (const s of [-1, 1]) {
    skP.set(c.x - ca * L - sa * s * 0.016, 0.0134, c.z - sa * L + ca * s * 0.016);
    skM.compose(skP, skQ, skS); skids.setMatrixAt(skidI, skM);
    skidI = (skidI + 1) % SKID_N; skids.count = Math.min(SKID_N, skids.count + 1);
  }
  skids.instanceMatrix.needsUpdate = true;
}
function clearSkids() { skids.count = 0; skidI = 0; }
let myCar = makeCar(COLORS[0], null, me.car, 1); content.add(myCar);

// ---------- circuito ----------
function setTrack(seq, broadcast = true) {
  S.seq = seq;
  const a = analyze(seq);
  S.closed = a.closed;
  S.samples = sampleTrack(seq, DS); S.N = S.samples.length;
  LAPS = Math.max(3, Math.min(8, Math.round(24 / (S.N * DS / 0.75))));
  buildTrackMesh();
  resetGrid(); clearSkids();
  if (broadcast && net.isHost) net.broadcast({ t: 'track', seq });
  refreshUI();
}
function gridPos(slot) {
  const N = S.N; if (!N) return { x: START.x * T / 2, z: 0, a: 0, idx: 0 };
  const row = Math.floor(slot / 2), back = 0.07 + row * 0.1;
  const i = ((N - Math.round(back / DS)) % N + N) % N, p = S.samples[i];
  const lat = (slot % 2 ? 1 : -1) * W / 4;
  return { x: p.x - Math.sin(p.a) * lat, z: p.z + Math.cos(p.a) * lat, a: p.a, idx: i };
}
function resetGrid() {
  const g = gridPos(me.slot);
  Object.assign(me, { x: g.x, z: g.z, a: g.a, v: 0, vx: 0, vy: 0, r: 0, ax: 0, ay: 0, slip: 0, idx: g.idx, laps: -1, half: true, fin: 0, steer: 0 });
  placeMesh(myCar, me, 0);
  if (bot) { const b = gridPos(1); Object.assign(bot, { x: b.x, z: b.z, a: b.a, v: 0, vx: 0, vy: 0, r: 0, ax: 0, ay: 0, slip: 0, steer: 0, idx: b.idx, laps: -1, half: true, fin: 0 }); placeMesh(bot.mesh, bot, 0); }
}

// ---------- fisica ----------
function updateCar(c, inp, dt) {
  if (!S.N || !S.closed) return;
  const o = stepRacer(c, CARS[c.car], inp, dt, S.samples);
  if (o.wall > 0.03) { fx.impact = Math.min(1, 0.25 + o.wall * 2.5); thump(o.wall); if (o.wall > 0.12) sparks(c.x, c.z, Math.round(6 + o.wall * 30), 1 + o.wall); }
  fx.curb = Math.abs(lateral(S.samples, c)) > W / 2 - 0.008 && Math.abs(c.vx) > 0.15;
  if ((c.slip || 0) > 0.12 && Math.abs(c.vx) > 0.1 && Math.random() < 0.6) smoke(c);
  addSkids(c);
  if (o.lap) onLap(c);
}
function onLap(c) {
  if (c === me) {
    if (me.laps >= LAPS && !me.fin) { me.fin = now() - S.raceT0; S.mode = 'done'; beep(880, 0.4); refreshUI(); }
    else if (me.laps > 0) beep(660, 0.12);
  }
}
const now = () => performance.now() / 1000;

// ---------- avversario guidato dal computer (solo in singolo) ----------
function makeBot() {
  bot = { mesh: makeCar(COLORS[1], 'Robo', 'bisonte', 2), car: 'bisonte', fin: 0 };
  content.add(bot.mesh); resetGrid();
}
function updateBot(dt) {
  if (!bot || !S.N || !S.closed) return;
  if (S.mode === 'race' || (S.mode === 'done' && !bot.fin)) {
    const inp = autopilot(bot, CARS[bot.car], S.samples, BOT_LEVELS[S.botI][1], 0);
    const o = stepRacer(bot, CARS[bot.car], inp, dt, S.samples);
    addSkids(bot); if ((bot.slip || 0) > 0.14 && Math.random() < 0.4) smoke(bot);
    if (o.lap && bot.laps >= LAPS && !bot.fin) bot.fin = now() - S.raceT0;
  } else if (S.mode === 'done') { bot.vx *= 0.95; bot.v = bot.vx; bot.x += Math.cos(bot.a) * bot.v * dt; bot.z += Math.sin(bot.a) * bot.v * dt; }
  placeMesh(bot.mesh, bot, dt);
}
// ---------- classifica ----------
function racers() {
  const list = [{ name: S.name + ' (tu)', color: COLORS[me.slot % 6], laps: me.laps, idx: me.idx, fin: me.fin, me: true }];
  if (bot) list.push({ name: 'Robo', color: COLORS[1], laps: bot.laps, idx: bot.idx, fin: bot.fin });
  for (const r of remotes.values()) if (r.st) list.push({ name: r.name, color: COLORS[r.slot % 6], laps: r.st.l, idx: r.st.i, fin: r.st.f });
  return list.sort((a, b) => (a.fin && b.fin) ? a.fin - b.fin : a.fin ? -1 : b.fin ? 1 : (b.laps * 1e5 + b.idx) - (a.laps * 1e5 + a.idx));
}
const fmt = t => { const m = Math.floor(t / 60), s = t - m * 60; return m + ':' + (s < 10 ? '0' : '') + s.toFixed(1); };

// ---------- regole e azioni ----------
const canEdit = () => !net.guest && (S.mode === 'build' || S.mode === 'done');
const ACTIONS = {
  S: () => addPiece('S'), L: () => addPiece('L'), R: () => addPiece('R'),
  undo: () => { if (S.seq.length) setTrack(S.seq.slice(0, -1)); },
  close: () => { const c = autoClose(S.seq); if (c) setTrack(c); else flash('Non trovo una chiusura: togli qualche pezzo'); },
  clear: () => setTrack(''),
  preset: () => { S.presetI = (S.presetI + 1) % PRESETS.length; setTrack(PRESETS[S.presetI][1]); flash('Modello: ' + PRESETS[S.presetI][0]); },
  go: () => startRace(true),
  build: () => { S.mode = 'build'; wheelRig.visible = false; if (net.isHost) net.broadcast({ t: 'mode', m: 'build' }); setTrack(S.seq, false); },
  move: () => { if (S.view !== 'stanza') setView('stanza'); if (inXR()) { S.placing = true; reticle.visible = false; refreshUI(); } },
  bot: () => { S.botI = (S.botI + 1) % BOT_LEVELS.length; flash('Robo: livello ' + BOT_LEVELS[S.botI][0]); },
  scale: () => { S.scaleSet = true; S.scaleI = (S.scaleI + 1) % SCALES.length; trackRoot.scale.setScalar(SCALES[S.scaleI]); flash('Scala ' + SCALES[S.scaleI] + '×'); },
  reset: () => resetCarOnTrack(),
  close: () => { panel.visible = false; flash('Pannello chiuso: premi Y o B, o il tasto sul polso sinistro, per riaprirlo'); },
  ctrl: () => { const m = ['volante', 'levetta', 'facile']; S.ctrl = m[(m.indexOf(S.ctrl) + 1) % 3]; savePrefs(); flash(CTRL_HELP[S.ctrl]); if (S.mode !== 'build') placeWheel(); if (S.mode === 'check') startCheck(); },
  view: () => setView(VIEWS[(VIEWS.indexOf(S.view) + 1) % VIEWS.length]),
  check: () => startCheck(),
  skip: () => endCheck(true),
  occl: () => { S.occl = !S.occl; savePrefs(); flash(S.occl ? 'Occlusione attiva: mani e mobili veri coprono la pista' : 'Occlusione spenta'); },
  assist: () => { S.assist = !S.assist; savePrefs(); flash(S.assist ? 'Aiuti alla guida attivi' : 'Aiuti alla guida spenti: guida pura'); },
};
function addPiece(p) {
  if (S.closed) { flash('Il circuito è già chiuso: premi Annulla per modificarlo'); return; }
  if (!canAdd(S.seq, p)) { flash('Lì c\'è già un pezzo'); return; }
  setTrack(S.seq + p);
  if (S.closed) { flash('Circuito chiuso! Premi VIA'); beep(990, 0.15); }
}
function resetCarOnTrack() {
  const p = S.samples[me.idx]; if (!p) return;
  Object.assign(me, { x: p.x, z: p.z, a: p.a, v: 0, vx: 0, vy: 0, r: 0 });
}
function startRace(local) {
  if (!S.closed) { flash('Prima chiudi il circuito'); return; }
  if (local && net.guest) return;
  if (local && net.isHost) net.broadcast({ t: 'go' });
  resetGrid(); S.mode = 'count'; S.countT = now(); setTrack(S.seq, false); placeWheel();
  S.mode = 'count';
}
let flashT = 0;
function flash(m) { S.msg = m; flashT = now(); refreshUI(); }

function buttons() {
  const B = (id, label, kind = '') => ({ id, label, kind });
  if (S.placing) return [B('scale', 'Scala ' + SCALES[S.scaleI] + '×')];
  if (S.mode === 'check') return [B('skip', 'Salta'), B('ctrl', 'Comandi: ' + S.ctrl), B('view', 'Vista: ' + S.view)];
  if (S.mode === 'build' && canEdit()) return [
    B('S', 'Rettilineo'), B('L', 'Curva sinistra'), B('R', 'Curva destra'),
    B('undo', 'Annulla'), B('close', 'Chiudi da solo'), B('preset', 'Modelli'),
    B('move', 'Sposta pista'), B('scale', 'Scala ' + SCALES[S.scaleI] + '×'), B('go', 'VIA!', 'go'),
    ...(bot ? [B('bot', 'Robo: ' + BOT_LEVELS[S.botI][0])] : []), B('ctrl', 'Comandi: ' + S.ctrl), B('assist', 'Aiuti: ' + (S.assist ? 'sì' : 'no')), B('view', 'Vista: ' + S.view), B('check', 'Prova comandi'), ...(hasDepth() ? [B('occl', 'Occlusione: ' + (S.occl ? 'sì' : 'no'))] : []),
  ];
  if (S.mode === 'done' && canEdit()) return [B('go', 'Rivincita', 'go'), B('build', 'Modifica pista'), B('view', 'Vista: ' + S.view), B('move', 'Sposta pista')];
  if (S.mode === 'count' || S.mode === 'race') return [B('reset', 'Rimetti in pista'), B('view', 'Vista: ' + S.view), B('ctrl', 'Comandi: ' + S.ctrl), B('assist', 'Aiuti: ' + (S.assist ? 'sì' : 'no')), ...(canEdit() || (!net.guest && S.mode !== 'build') ? [B('build', 'Ferma gara')] : [])];
  return [B('move', 'Sposta pista'), B('scale', 'Scala ' + SCALES[S.scaleI] + '×')];
}
function statusText() {
  if (S.mode === 'check') return ['Prova dei comandi', 'Fai ogni passo: la gara parte solo con i comandi che rispondono'];
  if (S.placing) return ['Guarda il pavimento o un tavolo', 'Premi il grilletto (o pizzica) per appoggiare la pista'];
  if (S.mode === 'build') {
    if (net.guest) return ['In attesa dell\'host', `${remotes.size + 1} piloti nella stanza · stanza ${net.code}`];
    return [S.closed ? 'Circuito pronto' : 'Costruisci il circuito', `${S.seq.length} pezzi` + (S.closed ? ' · chiuso' : ' · aperto') + (net.code ? ` · stanza ${net.code} · ${remotes.size + 1} piloti` : '')];
  }
  const rk = racers(), pos = rk.findIndex(r => r.me) + 1;
  if (S.mode === 'count') return ['Pronti…', `${rk.length} piloti in griglia`];
  if (S.mode === 'race') return [`Giro ${Math.max(1, Math.min(LAPS, me.laps + 1))}/${LAPS} · ${pos}° di ${rk.length}`, fmt(now() - S.raceT0)];
  return [`Arrivato ${pos}° · ${fmt(me.fin)}`, rk.map((r, i) => `${i + 1}. ${r.name.replace(' (tu)', '')} ${r.fin ? fmt(r.fin) : '…'}`).slice(0, 4).join('   ')];
}

// ---------- pannello comandi (DOM sul monitor, tabellone 3D in MR) ----------
function refreshUI() {
  const [a, b] = statusText();
  $('st1').textContent = a; $('st2').textContent = b;
  $('msg').textContent = (now() - flashT < 3) ? S.msg : '';
  const bt = $('btns'); bt.innerHTML = '';
  for (const x of buttons()) {
    const e = document.createElement('button'); e.textContent = x.label; if (x.kind) e.className = x.kind;
    e.onclick = () => { audioOn(); ACTIONS[x.id](); }; bt.appendChild(e);
  }
  drawPanel();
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
function drawPanel() {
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
  g.fillStyle = hoverId === 'close' ? '#ef4444' : '#24324a'; g.beginPath(); g.roundRect(PW - 110, 24, 80, 80, 20); g.fill();
  g.strokeStyle = '#fff'; g.lineWidth = 8; g.beginPath(); g.moveTo(PW - 88, 46); g.lineTo(PW - 52, 82); g.moveTo(PW - 52, 46); g.lineTo(PW - 88, 82); g.stroke();
  panelRects.push({ id: 'close', x: PW - 110, y: 24, w: 80, h: 80 });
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
const CHECK_STEPS = [['dev', 'Comandi riconosciuti'], ['right', 'Gira tutto a destra'], ['left', 'Gira tutto a sinistra'], ['gas', 'Premi il gas (grilletto destro)'], ['brake', 'Premi il freno (grilletto sinistro)']];
function drawCheck(g) {
  const c = S.check, inp = c.inp || { gas: 0, brake: 0, steer: 0 };
  CHECK_STEPS.forEach(([id, label], i) => {
    const y = 190 + i * 62, ok = c.done[id];
    g.fillStyle = ok ? '#22c55e' : '#24324a'; g.beginPath(); g.arc(66, y + 24, 22, 0, 7); g.fill();
    if (ok) { g.strokeStyle = '#fff'; g.lineWidth = 6; g.beginPath(); g.moveTo(55, y + 24); g.lineTo(63, y + 33); g.lineTo(79, y + 14); g.stroke(); }
    g.fillStyle = ok ? '#bbf7d0' : '#fff'; g.font = '600 32px system-ui,sans-serif'; g.textAlign = 'left'; g.textBaseline = 'middle';
    g.fillText(id === 'dev' && c.devText ? label + ': ' + c.devText : (id === 'gas' && S.ctrl === 'volante' && c.hands ? 'Due mani sul volante = gas' : id === 'brake' && c.hands ? 'Lascia il volante = freno' : label), 104, y + 26, 560);
  });
  // indicatori dal vivo
  const bx = 690, bw = 290;
  const bar = (y, label, v, col, center) => {
    g.fillStyle = '#9fb3c8'; g.font = '600 24px system-ui,sans-serif'; g.textAlign = 'left'; g.fillText(label, bx, y);
    g.fillStyle = '#24324a'; g.beginPath(); g.roundRect(bx, y + 14, bw, 26, 13); g.fill();
    g.fillStyle = col;
    if (center) { const w = Math.abs(v) * bw / 2; g.fillRect(v > 0 ? bx + bw / 2 : bx + bw / 2 - w, y + 14, w, 26); g.fillStyle = '#fff'; g.fillRect(bx + bw / 2 - 2, y + 10, 4, 34); }
    else { g.beginPath(); g.roundRect(bx, y + 14, Math.max(0.001, v) * bw, 26, 13); g.fill(); }
  };
  bar(210, 'Sterzo', inp.steer, '#22d3ee', true); bar(290, 'Gas', inp.gas, '#22c55e'); bar(370, 'Freno', inp.brake, '#ef4444');
  if (c.okT) { g.fillStyle = '#22c55e'; g.font = 'bold 34px system-ui,sans-serif'; g.fillText('Tutto a posto!', bx, 450); }
  return 520;
}
function startCheck() {
  S.mode = 'check'; S.check = { done: {}, inp: null, okT: 0 }; placeWheel(); if (inXR() && !panel.visible) openPanelHere(); refreshUI();
}
function endCheck(skipped) {
  S.mode = 'build'; S.checked = true; S.check = null; wheelRig.visible = false;
  flash(skipped ? 'Prova saltata: la rifai quando vuoi con "Prova comandi"' : 'Comandi a posto! Premi VIA'); if (!skipped) beep(990, 0.2);
  setTrack(S.seq, false);
}
function runCheck(inp) {
  const c = S.check; c.inp = inp;
  const ctl = ctrls.filter(i => i.src && !i.src.hand && i.src.gamepad).length, hands = ctrls.filter(i => i.src?.hand).length;
  c.hands = hands > 0 && !ctl;
  c.devText = ctl ? ctl + ' controller' : hands ? hands + (hands > 1 ? ' mani' : ' mano') : inXR() ? '' : 'tastiera';
  const d = c.done, was = Object.keys(d).length;
  if (c.devText) d.dev = true;
  if (inp.steer > 0.6) d.right = true;
  if (inp.steer < -0.6) d.left = true;
  if (inp.gas > 0.8) d.gas = true;
  if (inp.brake > 0.5) d.brake = true;
  if (Object.keys(d).length > was) { beep(760, 0.07); for (const i of ctrls) pulse(i, 0.4); }
  if (Object.keys(d).length === CHECK_STEPS.length && !c.okT) c.okT = now();
  if (c.okT && now() - c.okT > 1.5) endCheck(false);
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
function makeEngine(mesh, vol) {
  if (!actx || engines.has(mesh)) return engines.get(mesh);
  const o1 = actx.createOscillator(), o2 = actx.createOscillator(), f = actx.createBiquadFilter(), g = actx.createGain();
  o1.type = 'sawtooth'; o2.type = 'square'; f.type = 'lowpass'; f.Q.value = 4; g.gain.value = 0;
  const g2 = actx.createGain(); g2.gain.value = 0.35; o2.connect(g2).connect(f); o1.connect(f); f.connect(g);
  // stridio gomme: rumore filtrato
  const n = actx.createBufferSource(); n.buffer = noiseBuf; n.loop = true;
  const nf = actx.createBiquadFilter(); nf.type = 'bandpass'; nf.frequency.value = 2200; nf.Q.value = 6;
  const ng = actx.createGain(); ng.gain.value = 0; n.connect(nf).connect(ng);
  const mix = actx.createGain(); g.connect(mix); ng.connect(mix);
  o1.start(); o2.start(); n.start();
  const pa = new THREE.PositionalAudio(listener); pa.setNodeSource(mix);
  pa.setRefDistance(0.25); pa.setRolloffFactor(1.2); pa.setDistanceModel('inverse'); mesh.add(pa);
  const en = { o1, o2, f, g, ng, vol, gear: 1, shiftT: 0 };
  engines.set(mesh, en); return en;
}
const GEARS = [0, 0.22, 0.42, 0.62, 0.82, 1.3];
function runEngine(mesh, s, vmax, thr, running) {
  const en = makeEngine(mesh, mesh === myCar ? 1 : 0.6); if (!en) return;
  const t = actx.currentTime, f = Math.min(1.25, Math.abs(s.v || 0) / vmax);
  let g = 1; while (g < 5 && f > GEARS[g]) g++;
  if (g !== en.gear) { en.shiftT = t; en.gear = g; }
  const lo = GEARS[g - 1], hi = GEARS[g], within = Math.min(1, (f - lo) / (hi - lo));
  const rpm = (g === 1 ? 0.25 : 0.45) + 0.55 * within; // 0..1
  const shifting = t - en.shiftT < 0.09;
  const freq = 38 + rpm * 115;
  en.o1.frequency.setTargetAtTime(freq, t, 0.03); en.o2.frequency.setTargetAtTime(freq * 0.5, t, 0.03);
  en.f.frequency.setTargetAtTime(250 + thr * 1400 + rpm * 900, t, 0.05);
  en.g.gain.setTargetAtTime(running ? en.vol * (shifting ? 0.02 : 0.05 + thr * 0.09) : 0, t, 0.04);
  const sq = running ? Math.max(0, (s.slip || 0) - 0.07) * 1.4 + (s.braking && Math.abs(s.v) > 0.45 ? 0.08 : 0) : 0;
  en.ng.gain.setTargetAtTime(Math.min(0.35, sq) * en.vol, t, 0.05);
  s.rpm = rpm; s.gear = g;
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
  const hand = renderer.xr.getHand(i); info.hm = hmf.createHandModel(hand, 'mesh'); hand.add(info.hm); scene.add(hand);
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
    if (h) { const id = panelHit(h.uv); if (id) { ACTIONS[id](); beep(520, 0.05); pulse(info, 0.3); } return; }
  }
  if (menuChip.visible && ctrlRay(info).intersectObject(menuChip)[0]) { togglePanel(); return; }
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
function togglePanel() { if (panel.visible) ACTIONS.close(); else openPanelHere(); }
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
  else pos.copy(head).addScaledVector(fwd, 0.9).setY(0); // senza hit-test: sul pavimento davanti a te
  trackRoot.position.copy(pos);
  // sul pavimento la pista viene più grande, sul tavolo resta da tavolo (se non hai scelto tu la scala)
  if (!S.scaleSet) { S.scaleI = pos.y < 0.2 ? 2 : 1; trackRoot.scale.setScalar(SCALES[S.scaleI]); }
  trackRoot.rotation.y = Math.atan2(-fwd.x, -fwd.z);
  S.placing = false; S.placed = true; reticle.visible = false;
  // pannello: tra te e la pista, ad altezza comoda
  const toMe = head.clone().sub(pos).setY(0).normalize();
  const left = new THREE.Vector3(toMe.z, 0, -toMe.x);
  panel.position.copy(pos).addScaledVector(toMe, 0.55).addScaledVector(left, 0.25);
  panel.position.y = Math.max(pos.y + 0.3, head.y - 0.45);
  panel.lookAt(head.x, panel.position.y + 0.15, head.z);
  panel.visible = true;
  sun.position.copy(pos).add(new THREE.Vector3(0.8, 2.2, 0.6)); sun.target.position.copy(pos);
  beep(740, 0.1); checkFit(pos); refreshUI();
  if (!S.checked) startCheck();
}
// la Depth API in Three.js passa dai livelli WebXR: la chiediamo solo dove ci sono (Quest sì), altrimenti il gioco parte senza
const depthOK = typeof XRWebGLBinding !== 'undefined' && !!XRWebGLBinding.prototype?.createProjectionLayer;
async function enterXR() {
  audioOn();
  const session = await navigator.xr.requestSession('immersive-ar', {
    requiredFeatures: ['local-floor'], optionalFeatures: ['hit-test', 'hand-tracking', 'bounded-floor', 'plane-detection', 'mesh-detection', ...(depthOK ? ['depth-sensing'] : [])],
    // Depth API del Quest 3: mani, gambe e mobili veri coprono pista e macchine (se il visore la concede)
    ...(depthOK ? { depthSensing: { usagePreference: ['gpu-optimized'], dataFormatPreference: [] } } : {}),
  });
  renderer.xr.setReferenceSpaceType('local-floor');
  await renderer.xr.setSession(session);
  scene.background = null; deskFloor.visible = false; for (const id of ['ui', 'hud', 'lobby']) $(id).classList.add('hidden');
  S.placing = true; panel.visible = false; S.xrT0 = now(); S.roomAsked = false;
  try {
    const vs = await session.requestReferenceSpace('viewer');
    hitSource = await session.requestHitTestSource({ space: vs });
  } catch (e) { hitSource = null; }
  session.addEventListener('end', () => {
    if (S.view !== 'stanza') setView('stanza'); S.room = null; hitSource = null; wheelRig.visible = false; for (const m of planeMeshes.values()) scene.remove(m); planeMeshes.clear(); scene.background = deskBg; deskFloor.visible = true; $('ui').classList.remove('hidden'); $('hud').classList.remove('hidden');
    trackRoot.position.set(0, 0, 0); trackRoot.rotation.set(0, 0, 0); panel.visible = false; S.placing = false;
    sun.position.set(0.8, 2.2, 0.6); sun.target.position.set(0, 0, 0); refreshUI();
  });
  refreshUI();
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
// controlla se la pista sta sul piano su cui l'hai appoggiata (es. un tavolo)
function checkFit(pos) {
  let best = null, bd = 0.06;
  for (const m of planeMeshes.values()) { const y = m.matrix.elements[13]; const d = Math.abs(y - pos.y); if (d < bd) { bd = d; best = m; } }
  if (!best || pos.y < 0.15) return; // sul pavimento c'è spazio
  const a = analyze(S.seq); let x0 = 1e9, x1 = -1e9, z0 = 1e9, z1 = -1e9;
  for (const c of a.list) { const [x, z] = c.split(',').map(Number); x0 = Math.min(x0, x); x1 = Math.max(x1, x); z0 = Math.min(z0, z); z1 = Math.max(z1, z); }
  const sc = SCALES[S.scaleI], w = (x1 - x0 + 1) * T * sc, d = (z1 - z0 + 1) * T * sc;
  if (Math.max(w, d) > best.userData.big + 0.05 || Math.min(w, d) > best.userData.size + 0.05) flash('La pista sporge dal tavolo: prova Scala o un modello più piccolo');
}

// ---------- input ----------
const keys = {};
addEventListener('keydown', e => { keys[e.code] = true; if (e.code === 'KeyR') ACTIONS.reset(); });
addEventListener('keyup', e => { keys[e.code] = false; });
const CTRL_HELP = {
  volante: 'Volante: afferralo con i grip (o pizzicando con le mani), grilletto destro gas, sinistro freno',
  levetta: 'Levetta: sterzi con la levetta, grilletto destro gas, sinistro freno',
  facile: 'Facile: spingi la levetta dove vuoi andare, la macchina gira da sola',
};
function savePrefs() { try { localStorage.setItem('pt-prefs', JSON.stringify({ ctrl: S.ctrl, assist: S.assist, occl: S.occl })); } catch (e) { } }
const hasDepth = () => { try { return inXR() && renderer.xr.hasDepthSensing(); } catch (e) { return false; } };
try { const pr = JSON.parse(localStorage.getItem('pt-prefs') || '{}'); if (CTRL_HELP[pr.ctrl]) S.ctrl = pr.ctrl; if (typeof pr.assist === 'boolean') S.assist = pr.assist; if (typeof pr.occl === 'boolean') S.occl = pr.occl; } catch (e) { }

// ---------- volante virtuale ----------
const wheelRig = new THREE.Group(), wheelSpin = new THREE.Group(); wheelRig.add(wheelSpin); wheelRig.visible = false; scene.add(wheelRig);
const WR = 0.15;
{
  const rim = new THREE.Mesh(new THREE.TorusGeometry(WR, 0.016, 16, 64), new THREE.MeshStandardMaterial({ color: '#1c1d21', roughness: 0.55 }));
  wheelSpin.add(rim);
  const mark = new THREE.Mesh(new THREE.TorusGeometry(WR, 0.0172, 16, 8, 0.22), new THREE.MeshStandardMaterial({ color: '#ff4b2b', roughness: 0.4 }));
  mark.rotation.z = Math.PI / 2 - 0.11; wheelSpin.add(mark);
  for (const a of [0, Math.PI, -Math.PI / 2]) {
    const sp = new THREE.Mesh(new THREE.BoxGeometry(WR, 0.022, 0.008), new THREE.MeshStandardMaterial({ color: '#c9ced6', metalness: 0.8, roughness: 0.3 }));
    sp.position.set(Math.cos(a) * WR / 2, Math.sin(a) * WR / 2, 0); sp.rotation.z = a; wheelSpin.add(sp);
  }
}
// pedaliera: freno a sinistra, gas a destra, si abbassano con i grilletti
const pedals = {};
{
  const base = new THREE.Mesh(new RoundedBoxGeometry(0.2, 0.012, 0.11, 2, 0.004), new THREE.MeshStandardMaterial({ color: '#202329', roughness: 0.7 }));
  base.position.set(0, -0.215, 0.05); base.rotation.x = 0.5; wheelRig.add(base);
  for (const [id, x, w, col, label] of [['brake', -0.05, 0.06, '#ef4444', 'FRENO'], ['gas', 0.055, 0.042, '#22c55e', 'GAS']]) {
    const piv = new THREE.Group(); piv.position.set(x, -0.235, 0.03); wheelRig.add(piv);
    const plate = new THREE.Mesh(new RoundedBoxGeometry(w, 0.008, 0.085, 2, 0.003), new THREE.MeshStandardMaterial({ color: '#c9ced6', metalness: 0.85, roughness: 0.3 }));
    plate.position.set(0, 0.004, 0.045); piv.add(plate);
    for (let k = 0; k < 4; k++) { const r = new THREE.Mesh(new THREE.BoxGeometry(w * 0.8, 0.002, 0.006), new THREE.MeshStandardMaterial({ color: '#15171b' })); r.position.set(0, 0.0085, 0.015 + k * 0.018); piv.add(r); }
    const glow = new THREE.Mesh(new THREE.BoxGeometry(w * 0.9, 0.0015, 0.008), new THREE.MeshBasicMaterial({ color: col })); glow.position.set(0, 0.009, 0.085); piv.add(glow);
    const tag = new THREE.Mesh(new THREE.PlaneGeometry(0.06, 0.015), new THREE.MeshBasicMaterial({ map: canvasTex(256, 64, g => { g.fillStyle = col; g.font = 'bold 44px system-ui,sans-serif'; g.textAlign = 'center'; g.textBaseline = 'middle'; g.fillText(label, 128, 34); }), transparent: true, toneMapped: false }));
    tag.position.set(x, -0.175, 0.07); tag.rotation.x = -0.3; wheelRig.add(tag);
    piv.rotation.x = 0.55; pedals[id] = { piv, glow };
  }
}
function updatePedals(inp) {
  for (const id of ['gas', 'brake']) { const v = inp[id] || 0, pd = pedals[id]; pd.piv.rotation.x = 0.55 - v * 0.45; pd.glow.material.color.setScalar(1).lerp(new THREE.Color(id === 'gas' ? '#22c55e' : '#ef4444'), 0.4 + v * 0.6); }
}
const hubCanvas = document.createElement('canvas'); hubCanvas.width = hubCanvas.height = 256;
const hubTex = new THREE.CanvasTexture(hubCanvas); hubTex.colorSpace = THREE.SRGBColorSpace;
const hub = new THREE.Mesh(new THREE.CircleGeometry(0.058, 48), new THREE.MeshBasicMaterial({ map: hubTex, toneMapped: false }));
hub.position.z = 0.012; wheelRig.add(hub); // il contachilometri resta dritto
const W_ = { angle: 0, hands: 0 };
let hubT = 0;
function drawHub() {
  const g = hubCanvas.getContext('2d'), C = 128, A0 = Math.PI * 0.75, SPAN = Math.PI * 1.5, MAX = 180;
  g.clearRect(0, 0, 256, 256);
  g.fillStyle = '#f3f1ea'; g.beginPath(); g.arc(C, C, 124, 0, 7); g.fill();
  g.strokeStyle = '#9aa1ab'; g.lineWidth = 6; g.stroke();
  // zona rossa e tacche
  g.strokeStyle = '#e23b3b'; g.lineWidth = 8; g.beginPath(); g.arc(C, C, 104, A0 + SPAN * 0.83, A0 + SPAN); g.stroke();
  g.fillStyle = '#1b1f27'; g.strokeStyle = '#1b1f27'; g.textAlign = 'center'; g.textBaseline = 'middle'; g.font = 'bold 22px system-ui,sans-serif';
  for (let v = 0; v <= MAX; v += 10) {
    const a = A0 + SPAN * v / MAX, big = v % 30 === 0, r1 = big ? 90 : 97;
    g.lineWidth = big ? 4 : 2; g.beginPath(); g.moveTo(C + Math.cos(a) * r1, C + Math.sin(a) * r1); g.lineTo(C + Math.cos(a) * 108, C + Math.sin(a) * 108); g.stroke();
    if (big) g.fillText(String(v), C + Math.cos(a) * 72, C + Math.sin(a) * 72);
  }
  const kmh = Math.abs(me.v) * 43 * 3.6, a = A0 + SPAN * Math.min(1, kmh / MAX);
  g.font = '600 18px system-ui,sans-serif'; g.fillStyle = '#6b7280'; g.fillText('km/h', C, C + 36);
  g.font = 'bold 26px system-ui,sans-serif'; g.fillStyle = '#1b1f27'; g.fillText((me.vx < -0.02 ? 'R' : String(me.gear || 1)), C, C + 66);
  // lancetta
  g.strokeStyle = '#e23b3b'; g.lineWidth = 6; g.lineCap = 'round'; g.beginPath(); g.moveTo(C - Math.cos(a) * 14, C - Math.sin(a) * 14); g.lineTo(C + Math.cos(a) * 98, C + Math.sin(a) * 98); g.stroke();
  g.fillStyle = '#1b1f27'; g.beginPath(); g.arc(C, C, 12, 0, 7); g.fill();
  hubTex.needsUpdate = true;
}
// guanti: quando impugni il volante il controller sparisce e compare una mano guantata sul bordo
function makeGlove(right) {
  const g = new THREE.Group();
  const palm = new THREE.Mesh(new RoundedBoxGeometry(0.07, 0.05, 0.026, 3, 0.011), M.glove); palm.position.set(0, -0.006, 0.03); g.add(palm);
  for (let i = 0; i < 4; i++) {
    const f = new THREE.Mesh(new THREE.TorusGeometry(0.02, 0.0085, 8, 16, Math.PI * 1.45), M.glove);
    f.rotation.set(0, Math.PI / 2, Math.PI * 0.62); f.position.set(-0.024 + i * 0.016, 0, 0); f.scale.setScalar(1 - Math.abs(i - 1.5) * 0.06); g.add(f);
  }
  const th = new THREE.Mesh(new THREE.CapsuleGeometry(0.008, 0.026, 4, 8), M.glove); th.position.set(right ? -0.04 : 0.04, 0.012, 0.022); th.rotation.z = right ? 1.1 : -1.1; g.add(th);
  const cuff = new THREE.Mesh(new THREE.CylinderGeometry(0.026, 0.028, 0.03, 16), M.cuff); cuff.position.set(0, -0.045, 0.045); cuff.rotation.x = 0.4; g.add(cuff);
  g.visible = false; wheelSpin.add(g); return g;
}
const gloves = { left: makeGlove(false), right: makeGlove(true) };
function updateGloves() {
  for (const side of ['left', 'right']) gloves[side].visible = false;
  for (const info of ctrls) {
    const side = info.src?.handedness, gl = gloves[side]; if (!gl) continue;
    const held = !!info.hold && wheelSpin.visible && wheelRig.visible;
    if (info.g.children[0]) info.g.children[0].visible = !held;
    if (info.hm) info.hm.visible = !held;
    if (!held) continue;
    const phi = info.hold.a0 - info.hold.w0;
    gl.position.set(Math.cos(phi) * WR, Math.sin(phi) * WR, 0); gl.rotation.set(0, 0, phi - Math.PI / 2); gl.visible = true;
  }
}
function placeWheel() {
  if (!inXR()) { wheelRig.visible = false; return; }
  wheelSpin.visible = S.ctrl === 'volante'; // con levetta/facile restano pedali e contachilometri
  const cam = renderer.xr.getCamera(), head = new THREE.Vector3().setFromMatrixPosition(cam.matrixWorld);
  const f = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion).setY(0).normalize();
  wheelRig.position.copy(head).addScaledVector(f, 0.4); wheelRig.position.y = head.y - 0.3;
  wheelRig.lookAt(head.x, wheelRig.position.y + 0.25, head.z); // inclinato come in macchina
  wheelRig.visible = true; W_.angle = 0;
}
const wLocal = new THREE.Vector3();
function handAngle(info) {
  const obj = isHand(info) ? info.c : info.g;
  wLocal.setFromMatrixPosition(obj.matrixWorld); wheelRig.worldToLocal(wLocal);
  return { a: Math.atan2(wLocal.y, wLocal.x), r: Math.hypot(wLocal.x, wLocal.y), z: wLocal.z };
}
function updateWheel(dt) {
  let sum = 0, n = 0;
  if (!wheelRig.visible || !wheelSpin.visible) { W_.hands = 0; return null; }
  for (const info of ctrls) {
    if (!info.src) { info.hold = null; continue; }
    const want = isHand(info) ? info.pinch : info.squeeze;
    if (!want) { info.hold = null; continue; }
    const h = handAngle(info);
    if (!info.hold) {
      if (h.r > 0.04 && h.r < 0.3 && Math.abs(h.z) < 0.18) { info.hold = { a0: h.a, w0: W_.angle }; pulse(info, 0.25); }
      else continue;
    }
    let d = h.a - info.hold.a0; d = Math.atan2(Math.sin(d), Math.cos(d));
    sum += info.hold.w0 + d; n++;
  }
  W_.hands = n;
  if (n) W_.angle = THREE.MathUtils.clamp(sum / n, -2.1, 2.1);
  else W_.angle *= Math.exp(-dt * 7); // ritorno al centro
  wheelSpin.rotation.z = W_.angle;
  return n ? -W_.angle / 2.1 : null;
}

// ---------- viste: stanza (plastico), inseguimento (dietro l'auto), abitacolo (dentro l'auto) ----------
const VIEWS = ['stanza', 'inseguimento', 'abitacolo'];
const YAX = new THREE.Vector3(0, 1, 0);
function setView(v) {
  if (S.view === 'stanza' && v !== 'stanza') S.room = { p: trackRoot.position.clone(), r: trackRoot.rotation.y, s: trackRoot.scale.x };
  S.view = v;
  myCar.body.visible = v !== 'abitacolo'; // dentro l'auto vedi strada, volante e cruscotto
  if (v !== 'stanza' && inXR() && panel.visible && (S.mode === 'race' || S.mode === 'count')) { panel.visible = false; }
  if (v === 'stanza') {
    if (S.room) { trackRoot.position.copy(S.room.p); trackRoot.rotation.set(0, S.room.r, 0); trackRoot.scale.setScalar(S.room.s); }
    camera.near = 0.01; camera.updateProjectionMatrix(); orbit.enabled = true;
  } else if (inXR()) {
    const cam = renderer.xr.getCamera();
    S.head0 = new THREE.Vector3().setFromMatrixPosition(cam.matrixWorld);
    const f = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion).setY(0).normalize();
    S.f0 = f; S.phi = Math.atan2(-f.z, f.x); S.vtheta = S.phi + me.a;
  } else { orbit.enabled = false; camera.near = 0.002; camera.updateProjectionMatrix(); }
  flash({ stanza: 'Vista stanza: la pista è un plastico', inseguimento: 'Vista inseguimento: sei dietro la tua macchina', abitacolo: 'Vista abitacolo: sei dentro la macchina' }[v]);
}
const vTmp = new THREE.Vector3(), vDir = new THREE.Vector3();
function updateView(dt) {
  if (S.view === 'stanza' || !S.N) return;
  if (inXR()) {
    const big = S.view === 'abitacolo', s = big ? 25 : 10;
    const target = S.phi + me.a;
    let d = target - S.vtheta; d = Math.atan2(Math.sin(d), Math.cos(d));
    S.vtheta += big ? d : d * Math.min(1, dt * 3);
    trackRoot.scale.setScalar(s); trackRoot.rotation.set(0, S.vtheta, 0);
    vTmp.set(content.position.x + me.x, 0, content.position.z + me.z).multiplyScalar(s).applyAxisAngle(YAX, S.vtheta);
    const ahead = big ? 0.006 * s : 0.95;
    trackRoot.position.copy(S.head0).addScaledVector(S.f0, ahead).sub(vTmp);
    trackRoot.position.y = S.head0.y - (big ? (0.0125 + 0.026) * s : 0.95);
    myCar.getWorldPosition(vTmp); sun.target.position.copy(vTmp); sun.position.copy(vTmp).add(vDir.set(0.8, 2.2, 0.6));
  } else {
    myCar.updateMatrixWorld(); myCar.getWorldPosition(vTmp);
    vDir.set(Math.cos(me.a), 0, Math.sin(me.a)).applyQuaternion(trackRoot.quaternion);
    const k = Math.min(1, dt * 6);
    if (S.view === 'inseguimento') { camera.position.lerp(vTmp.clone().addScaledVector(vDir, -0.22).add(new THREE.Vector3(0, 0.09, 0)), k); camera.lookAt(vTmp.clone().addScaledVector(vDir, 0.15)); }
    else { camera.position.copy(vTmp).addScaledVector(vDir, -0.004).add(new THREE.Vector3(0, 0.024, 0)); camera.lookAt(vTmp.clone().addScaledVector(vDir, 1).add(new THREE.Vector3(0, 0.01, 0))); }
  }
}

// ---------- vibrazioni ----------
const fx = { impact: 0, curb: 0 };
function haptics(dt) {
  const racing = S.mode === 'race';
  const curbOn = racing && fx.curb && Math.floor(now() * 22) % 2 === 0;
  for (const info of ctrls) {
    const gp = info.src?.gamepad; if (!gp || info.src.hand) continue;
    const holding = !!info.hold || S.ctrl !== 'volante';
    let v = 0;
    if (racing && holding) v = 0.02 + Math.abs(me.v) * 0.06 + (me.rpm || 0) * 0.05 * (gp.buttons[0]?.value || 0);
    if (racing) v += Math.max(0, (me.slip || 0) - 0.07) * 1.5;
    if (curbOn) v += 0.35;
    v += fx.impact;
    if (v > 0.015) pulse(info, Math.min(1, v), 30);
  }
  fx.impact = Math.max(0, fx.impact - dt * 6);
}

function readInput(dt) {
  const inp = { gas: 0, brake: 0, steer: 0 };
  if (keys.ArrowUp || keys.KeyW) inp.gas = 1;
  if (keys.ArrowDown || keys.KeyS || keys.Space) inp.brake = 1;
  if (keys.ArrowLeft || keys.KeyA) inp.steer -= 1;
  if (keys.ArrowRight || keys.KeyD) inp.steer += 1;
  // touch sul monitor/telefono
  inp.gas = Math.max(inp.gas, touch.gas); inp.brake = Math.max(inp.brake, touch.brake); if (touch.steer) inp.steer = touch.steer;
  if (inXR()) {
    let stickX = 0, stickY = 0, handsOn = 0, handsPinch = 0;
    for (const info of ctrls) {
      const gp = info.src?.gamepad;
      if (info.src?.hand) { if (info.pinch) handsPinch++; if (info.hold) handsOn++; continue; }
      if (!gp) continue;
      const trig = gp.buttons[0]?.value || 0;
      if (info.src.handedness === 'left') inp.brake = Math.max(inp.brake, trig);
      else inp.gas = Math.max(inp.gas, trig);
      if (S.ctrl === 'levetta' && (gp.buttons[1]?.value || 0) > 0.3 && !info.drag) inp.brake = Math.max(inp.brake, gp.buttons[1].value);
      const ax = gp.axes[2] || 0, ay = gp.axes[3] || 0;
      if (!info.drag && Math.hypot(ax, ay) > Math.hypot(stickX, stickY)) { stickX = ax; stickY = ay; }
      if (gp.buttons[4]?.pressed && !info.aWas) ACTIONS.reset();
      info.aWas = !!gp.buttons[4]?.pressed;
      if (gp.buttons[5]?.pressed && !info.bWas) togglePanel();
      if (gp.buttons[3]?.pressed && !info.sWas) ACTIONS.view();
      info.sWas = !!gp.buttons[3]?.pressed;
      info.bWas = !!gp.buttons[5]?.pressed;
    }
    const wheel = updateWheel(dt);
    if (S.ctrl === 'facile' && Math.hypot(stickX, stickY) > 0.2) {
      // direzione voluta, vista da te, portata nel sistema della pista
      const cam = renderer.xr.getCamera();
      const r = new THREE.Vector3(1, 0, 0).applyQuaternion(cam.quaternion).setY(0).normalize();
      const f = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion).setY(0).normalize();
      const d = r.multiplyScalar(stickX).addScaledVector(f, -stickY);
      const q = new THREE.Quaternion(); content.getWorldQuaternion(q); d.applyQuaternion(q.invert());
      let err = Math.atan2(d.z, d.x) - me.a; err = Math.atan2(Math.sin(err), Math.cos(err));
      inp.steer = THREE.MathUtils.clamp(err * 2.2, -1, 1);
      inp.gas = Math.max(inp.gas, Math.min(1, Math.hypot(stickX, stickY)) * (Math.abs(err) < 1.4 ? 1 : 0.35));
    } else if (wheel !== null) {
      inp.steer = Math.sign(wheel) * Math.abs(wheel) ** 1.25;
    } else if (Math.abs(stickX) > 0.1) inp.steer = stickX;
    // solo mani: due mani sul volante = gas, una = rilascio, nessuna = freno
    if (handsPinch || ctrls.some(i => i.src?.hand)) {
      if (S.ctrl === 'volante') { if (handsOn >= 2) inp.gas = Math.max(inp.gas, 1); else if (!handsOn) inp.brake = Math.max(inp.brake, 0.6); }
      else for (const info of ctrls) if (info.src?.hand && info.pinch && !info.drag) {
        if (info.src.handedness === 'left') inp.brake = 1;
        else { inp.gas = 1; inp.steer = THREE.MathUtils.clamp((sideOf(info.c) - info.x0) / 0.1, -1, 1); }
      }
    }
  }
  return S.assist && S.mode === 'race' ? assists(me, inp) : inp;
}
const touch = { gas: 0, brake: 0, steer: 0 };
for (const [id, k, v] of [['tl', 'steer', -1], ['tr', 'steer', 1], ['tg', 'gas', 1], ['tb', 'brake', 1]]) {
  const el = $(id);
  el.addEventListener('pointerdown', e => { e.preventDefault(); audioOn(); touch[k] = v; });
  for (const ev of ['pointerup', 'pointerleave', 'pointercancel']) el.addEventListener(ev, () => { if (touch[k] === v) touch[k] = 0; });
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
    addRemote(c.peer, String(d.name || 'Pilota').slice(0, 14), slot, CARS[d.car] ? d.car : 'saetta');
    c.send({ t: 'welcome', id: c.peer, slot, seq: S.seq, mode: S.mode === 'build' || S.mode === 'done' ? 'build' : 'build' });
    sendLobby(); flash(d.name + ' è entrato');
  } else if (d.t === 'st') { const r = remotes.get(c.peer); if (r) r.st = d; }
}
function sendLobby() {
  const players = [{ id: 'host', name: S.name, slot: 0, car: me.car }, ...[...remotes.entries()].map(([id, r]) => ({ id, name: r.name, slot: r.slot, car: r.car }))];
  net.broadcast({ t: 'lobby', players }); updateLobbyList(players);
}
function joinRoom(code) {
  return new Promise((res, rej) => {
    const peer = new Peer();
    peer.on('error', e => { lobbyMsg(e.type === 'peer-unavailable' ? 'Stanza non trovata: controlla il codice' : 'Errore di rete: ' + e.type); rej(e); });
    peer.on('open', () => {
      net.peer = peer;
      const c = peer.connect(PREFIX + code, { reliable: true });
      c.on('open', () => { net.hostConn = c; net.guest = true; net.code = code; c.send({ t: 'hello', name: S.name, car: me.car }); });
      c.on('data', d => onGuestData(d, res));
      c.on('close', () => { flash('L\'host ha chiuso la stanza'); lobbyMsg('L\'host ha chiuso la stanza'); });
    });
  });
}
function onGuestData(d, res) {
  if (d.t === 'welcome') { net.myId = d.id; me.slot = d.slot; recolorMe(); setTrack(d.seq, false); res && res(); }
  else if (d.t === 'lobby') {
    const ids = new Set();
    for (const p of d.players) if (p.id !== net.myId) { ids.add(p.id); if (!remotes.has(p.id)) addRemote(p.id, p.name, p.slot, CARS[p.car] ? p.car : 'saetta'); }
    for (const id of [...remotes.keys()]) if (!ids.has(id)) dropRemote(id);
    updateLobbyList(d.players); refreshUI();
  }
  else if (d.t === 'track') setTrack(d.seq, false);
  else if (d.t === 'go') startRace(false);
  else if (d.t === 'mode') { S.mode = d.m; wheelRig.visible = false; setTrack(S.seq, false); }
  else if (d.t === 'all') for (const [id, st] of Object.entries(d.s)) { if (id !== net.myId && remotes.has(id)) remotes.get(id).st = st; }
}
function addRemote(id, name, slot, car) {
  const mesh = makeCar(COLORS[slot % 6], name, car, slot + 1); content.add(mesh);
  const g = gridPos(slot);
  remotes.set(id, { name, slot, car, mesh, st: null, vis: { x: g.x, z: g.z, a: g.a, v: 0, steer: 0 } });
  refreshUI();
}
function dropRemote(id) { const r = remotes.get(id); if (r) { content.remove(r.mesh); remotes.delete(id); refreshUI(); } }
function recolorMe() { content.remove(myCar); myCar = makeCar(COLORS[me.slot % 6], null, me.car, me.slot + 1); content.add(myCar); myCar.body.visible = S.view !== 'abitacolo'; resetGrid(); }
let netT = 0;
function netTick(t) {
  if (!net.peer || t - netT < 1 / 15) return; netT = t;
  const st = { x: +me.x.toFixed(4), z: +me.z.toFixed(4), a: +me.a.toFixed(3), v: +me.v.toFixed(3), s: +me.steer.toFixed(2), ax: +me.ax.toFixed(2), ay: +me.ay.toFixed(2), b: me.braking ? 1 : 0, l: me.laps, i: me.idx, f: me.fin };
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
      const k = Math.min(1, dt * 12);
      v.x += (st.x - v.x) * k; v.z += (st.z - v.z) * k;
      let da = st.a - v.a; da = Math.atan2(Math.sin(da), Math.cos(da)); v.a += da * k;
      v.v = st.v; v.steer = st.s; v.ax = st.ax; v.ay = st.ay; v.braking = st.b;
    } else { const g = gridPos(r.slot); Object.assign(v, { x: g.x, z: g.z, a: g.a, v: 0, steer: 0 }); }
    placeMesh(r.mesh, v, dt);
  }
}

// ---------- lobby ----------
function lobbyMsg(m) { $('lmsg').textContent = m; }
function updateLobbyList(players) {
  $('plist').innerHTML = '';
  for (const p of players) {
    const li = document.createElement('li'); li.textContent = p.name + (p.id === 'host' ? ' (host)' : '');
    li.style.setProperty('--c', COLORS[p.slot % 6]); $('plist').appendChild(li);
  }
}
function readName() { S.name = ($('name').value.trim() || 'Pilota').slice(0, 14); try { localStorage.setItem('pt-name', S.name); } catch (e) { } }
try { $('name').value = localStorage.getItem('pt-name') || ''; me.car = CARS[localStorage.getItem('pt-car')] ? localStorage.getItem('pt-car') : 'saetta'; } catch (e) { }
function renderCars() {
  const max = { vmax: 1.22, acc: 3.1, mu: 3.9 };
  $('cars').innerHTML = Object.entries(CARS).map(([k, c]) => `<button class="car" data-car="${k}" aria-pressed="${k === me.car}"><b>${c.name}</b><small>${c.desc}</small>
    <span class="bar">Velocità<i style="--w:${Math.round(c.vmax / max.vmax * 100)}%"></i></span>
    <span class="bar">Spunto<i style="--w:${Math.round(c.acc / max.acc * 100)}%"></i></span>
    <span class="bar">Aderenza<i style="--w:${Math.round((c.muF + c.muR) / 2 / max.mu * 100)}%"></i></span></button>`).join('');
  for (const b of $('cars').querySelectorAll('button')) b.onclick = () => {
    me.car = b.dataset.car; try { localStorage.setItem('pt-car', me.car); } catch (e) { }
    renderCars(); recolorMe();
  };
}
renderCars(); recolorMe();
function toReady(title) {
  $('step1').classList.add('hidden'); $('step2').classList.remove('hidden'); $('rtitle').textContent = title;
}
$('bSolo').onclick = () => { readName(); S.solo = true; makeBot(); toReady('Gara contro Robo'); $('roomBox').classList.add('hidden'); };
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

// ---------- ciclo principale ----------
let last = now();
renderer.setAnimationLoop((t, frame) => {
  const tn = now(), dt = Math.min(0.05, tn - last); last = tn;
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
    // nessuna mappa della stanza? chiedi al Quest di fare la scansione (una volta)
    if (S.placing && !np && !S.roomAsked && now() - S.xrT0 > 3) {
      S.roomAsked = true;
      const ses = renderer.xr.getSession();
      if (ses?.initiateRoomCapture) ses.initiateRoomCapture().catch(() => { });
    }
  }
  trackRoot.visible = !inXR() || S.placed || S.placing;
  if (inXR() && S.placing) {
    // anteprima: la pista segue il mirino
    const cam = renderer.xr.getCamera(), head = tv.setFromMatrixPosition(cam.matrixWorld);
    if (reticle.visible) { trackRoot.position.setFromMatrixPosition(reticle.matrix); }
    else { const f = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion).setY(0).normalize(); trackRoot.position.copy(head).addScaledVector(f, 0.9).setY(0); }
    const f2 = new THREE.Vector3(0, 0, -1).applyQuaternion(cam.quaternion); trackRoot.rotation.y = Math.atan2(-f2.x, -f2.z);
  }
  // macchina
  const inp = readInput(dt);
  updateDrag(dt);
  if (wheelRig.visible) updatePedals(inp);
  if (inXR()) updateGloves();
  if (S.mode === 'check' && S.check) { runCheck(inp); if (Math.floor(tn * 10) !== S.ckT) { S.ckT = Math.floor(tn * 10); drawPanel(); } }
  if (S.mode === 'count') {
    const left = 3 - (tn - S.countT), n = Math.ceil(left);
    if (n !== S.lastN) { S.lastN = n; if (n > 0) beep(440, 0.15); }
    drawBoard(n > 0 ? String(n) : 'VIA!', 'Primo a fare ' + LAPS + ' giri', n > 0 ? '#ef4444' : '#22c55e');
    if (left <= 0) { S.mode = 'race'; S.raceT0 = tn; beep(880, 0.3); refreshUI(); }
  } else if (S.mode === 'race' || S.mode === 'done') {
    if (S.mode === 'race') updateCar(me, inp, dt);
    else { me.vx *= 0.95; me.vy *= 0.9; me.r *= 0.9; me.v = me.vx; me.a += me.r * dt; me.x += Math.cos(me.a) * me.v * dt; me.z += Math.sin(me.a) * me.v * dt; }
    const [a, b] = statusText(); drawBoard(a, b, S.mode === 'done' ? '#22c55e' : '#22d3ee');
    if (Math.floor(tn * 4) !== S.uiT) { S.uiT = Math.floor(tn * 4); refreshUI(); }
  } else {
    drawBoard('PISTA TASCABILE', S.closed ? 'Circuito pronto' : 'In costruzione', '#22d3ee');
    if (Math.floor(tn * 2) !== S.uiT) { S.uiT = Math.floor(tn * 2); if (now() - flashT < 3.5) refreshUI(); }
  }
  placeMesh(myCar, me, dt);
  updateBot(dt); updateRemotes(dt);
  // scontri tra macchine
  if (S.mode === 'race' || S.mode === 'done') {
    const hits = [];
    if (bot) hits.push(collideCars(me, bot, true));
    for (const r of remotes.values()) { const v = r.vis; hits.push(collideCars(me, { x: v.x, z: v.z, a: v.a, vx: v.v || 0, vy: 0, r: 0 }, false)); }
    const h = Math.max(0, ...hits);
    if (h > 0.03) { fx.impact = Math.min(1, 0.3 + h * 2.5); thump(h, 260); sparks(me.x, me.z, Math.round(4 + h * 25), 0.8 + h); }
  }
  netTick(tn);
  updateParticles(dt); haptics(dt);
  if (actx) {
    const run = S.mode === 'race' || S.mode === 'done' || S.mode === 'count';
    runEngine(myCar, me, CARS[me.car].vmax, run ? (S.mode === 'count' ? 0.3 : inp.gas) : 0, run);
    if (bot) runEngine(bot.mesh, bot, CARS[bot.car].vmax, Math.max(0, bot.ax || 0) / 2, run);
    for (const r of remotes.values()) runEngine(r.mesh, r.vis, CARS[r.car]?.vmax || 1, Math.max(0, r.vis.ax || 0) / 2, run);
  }
  updateView(dt);
  // occlusione con la Depth API: solo nella vista stanza (nelle viste grandi la stanza coprirebbe la strada)
  if (inXR()) { const dm = renderer.xr.getDepthSensingMesh?.(); if (dm) { dm.visible = S.occl && S.view === 'stanza'; if (!S.depthSaid) { S.depthSaid = true; flash('Occlusione attiva: mani e mobili veri coprono la pista'); } } }
  if (wheelRig.visible && tn - hubT > 0.1) { hubT = tn; drawHub(); }
  // pulsantino sul polso sinistro
  menuChip.visible = false;
  if (inXR() && S.placed) for (const info of ctrls) if (info.src?.handedness === 'left') {
    const obj = info.src.hand ? info.c : info.g; obj.updateMatrixWorld();
    menuChip.position.setFromMatrixPosition(obj.matrixWorld).add(new THREE.Vector3(0, 0.06, 0));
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
  if (!inXR() && S.view === 'stanza') orbit.update();
  renderer.render(scene, camera);
});
addEventListener('resize', () => { camera.aspect = innerWidth / innerHeight; camera.updateProjectionMatrix(); renderer.setSize(innerWidth, innerHeight); });

// avvio
sun.position.set(0.8, 2.2, 0.6);
setTrack(S.seq);
window.__game = {
  S, me, ACTIONS, setTrack,
  wheelPoint(ang) { wheelRig.updateMatrixWorld(); return wheelRig.localToWorld(new THREE.Vector3(Math.cos(ang) * WR, Math.sin(ang) * WR, 0)).toArray(); },
  wheel: () => ({ vis: wheelRig.visible, angle: +W_.angle.toFixed(2), hands: W_.hands, steer: +me.steer.toFixed(2) }),
  calls: () => renderer.info.render.calls,
  depth: () => ({ has: hasDepth(), feats: renderer.xr.getSession()?.enabledFeatures || null, mesh: !!renderer.xr.getDepthSensingMesh?.() }),
  pedal: id => +(0.55 - pedals[id].piv.rotation.x).toFixed(2),
  debugScale: () => +trackRoot.scale.x.toFixed(1),
  closeup() { const w = new THREE.Vector3(); myCar.getWorldPosition(w); orbit.target.copy(w); camera.position.set(w.x + 0.12, w.y + 0.07, w.z + 0.12); orbit.update(); },
  debug: () => ({ reticle: reticle.visible, hit: !!hitSource, planes: planeMeshes.size, root: trackRoot.position.toArray().map(v => +v.toFixed(2)), panel: panel.visible ? panel.position.toArray().map(v => +v.toFixed(2)) : null }),
  aimAt(id) { // per i test: punta il controller destro al pulsante id del pannello
    const r = panelRects.find(q => q.id === id); if (!r || !window.__xr) return null;
    panel.updateMatrixWorld();
    const pw = 0.44, ph = 0.44 * PH / PW;
    const local = new THREE.Vector3(((r.x + r.w / 2) / PW - 0.5) * pw, (0.5 - (r.y + r.h / 2) / PH) * ph, 0);
    const world = panel.localToWorld(local);
    const from = new THREE.Vector3(0.15, 1.2, 0); // vicino alla testa
    from.copy(world).add(new THREE.Vector3(0, 0.1, 0.35).applyQuaternion(panel.quaternion));
    const q = new THREE.Quaternion().setFromUnitVectors(new THREE.Vector3(0, 0, -1), world.clone().sub(from).normalize());
    const c = window.__xr.controllers.right; c.position.set(from.x, from.y, from.z); c.quaternion.set(q.x, q.y, q.z, q.w);
    return { world: world.toArray().map(v => +v.toFixed(2)) };
  },
};

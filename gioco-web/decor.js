// Pista Tascabile - diorama intorno alla pista: borgo mediterraneo, pubblico, commissari, balle di paglia, gomme, cespugli.
// Tutto in metri, scala 1:32 (una persona alta 1,75 m qui è alta 5,5 cm).
import * as THREE from 'three';

// numeri pseudo-casuali ripetibili: stessa pista = stesso paesaggio per tutti i giocatori
// materiale leggero per il visore: Lambert (niente riflessi calcolati), con texture e rilievo
export const lam = (o) => { const { roughness, metalness, ...r } = o; return new THREE.MeshLambertMaterial(r); };
export function rng(seed) { let s = 0; for (const ch of String(seed)) s = (s * 31 + ch.charCodeAt(0)) >>> 0; return () => ((s = (s * 1664525 + 1013904223) >>> 0) / 4294967296); }

// coordinate di texture "a muro": la texture ha la stessa grandezza su ogni faccia
export function boxUV(g, tile) {
  const p = g.attributes.position, n = g.attributes.normal, uv = g.attributes.uv;
  for (let i = 0; i < p.count; i++) {
    const x = p.getX(i), y = p.getY(i), z = p.getZ(i), ax = Math.abs(n.getX(i)), az = Math.abs(n.getZ(i));
    if (ax > 0.5) uv.setXY(i, z / tile, y / tile); else if (az > 0.5) uv.setXY(i, x / tile, y / tile); else uv.setXY(i, x / tile, z / tile);
  }
  uv.needsUpdate = true; return g;
}
function quad(a, b, c, d, uvs) {
  const g = new THREE.BufferGeometry();
  g.setAttribute('position', new THREE.Float32BufferAttribute([...a, ...b, ...c, ...a, ...c, ...d], 3));
  g.setAttribute('uv', new THREE.Float32BufferAttribute([...uvs[0], ...uvs[1], ...uvs[2], ...uvs[0], ...uvs[2], ...uvs[3]], 2));
  g.computeVertexNormals(); return g;
}
function tri(a, b, c, tile) {
  const g = new THREE.BufferGeometry();
  g.setAttribute('position', new THREE.Float32BufferAttribute([...a, ...b, ...c], 3));
  g.computeVertexNormals();
  const n = new THREE.Vector3().fromBufferAttribute(g.attributes.normal, 0), u = Math.abs(n.x) > 0.5 ? 2 : 0;
  g.setAttribute('uv', new THREE.Float32BufferAttribute([a[u] / tile, a[1] / tile, b[u] / tile, b[1] / tile, c[u] / tile, c[1] / tile], 2));
  return g;
}

export function makeMaterials(loadTex) {
  const std = lam;
  return {
    plaster: std({ map: loadTex('plaster.jpg'), normalMap: loadTex('plaster_n.jpg', 0, false), normalScale: new THREE.Vector2(0.8, 0.8), roughness: 0.95 }),
    stone: std({ map: loadTex('stone.jpg'), normalMap: loadTex('stone_n.jpg', 0, false), roughness: 0.95 }),
    coppi: std({ map: loadTex('coppi.jpg'), normalMap: loadTex('coppi_n.jpg', 0, false), normalScale: new THREE.Vector2(1.2, 1.2), roughness: 0.8, side: THREE.DoubleSide }),
    straw: std({ map: loadTex('straw.jpg'), color: '#f3d58a', roughness: 1 }),
    leafC: std({ map: loadTex('foglie_cipresso.png'), alphaTest: 0.5, side: THREE.DoubleSide }),
    leafO: std({ map: loadTex('foglie_ulivo.png'), alphaTest: 0.5, side: THREE.DoubleSide }),
    leafP: std({ map: loadTex('foglie_pino.png'), alphaTest: 0.5, side: THREE.DoubleSide }),
    bark: std({ map: loadTex('wood.jpg'), color: '#8a6e58' }),
    shutter: std({ color: '#3d6b4f', roughness: 0.7 }),
    door: std({ color: '#5b3a22', roughness: 0.8 }),
    dark: std({ color: '#1b1714', roughness: 1 }),
    cypress: std({ color: '#2c4a2a', roughness: 0.9, flatShading: true }),
    olive: std({ color: '#7d8f55', roughness: 0.9, flatShading: true }),
    trunk: std({ color: '#5e4630', roughness: 0.9 }),
    tyre: std({ color: '#151515', roughness: 0.85 }),
    tyreR: std({ color: '#c8242a', roughness: 0.6 }),
    tyreW: std({ color: '#efefef', roughness: 0.6 }),
    rail: std({ color: '#c9cdd2', metalness: 0.85, roughness: 0.35 }),
    concrete: std({ color: '#b9b6ae', roughness: 0.9 }),
    bronze: std({ color: '#8a6d3b', metalness: 0.6, roughness: 0.4 }),
  };
}
// materiali dei modelli fatti in Blender: per nome, condivisi con il gioco (stesse texture, una sola copia in memoria)
export function sharedMaterials(M, loadTex) {
  const std = lam;
  const tint = (base, color) => { const m = base.clone(); m.color = new THREE.Color(color); return m; };
  const wood = std({ map: loadTex('wood.jpg'), normalMap: loadTex('wood_n.jpg', 0, false), roughness: 0.8 });
  return {
    intonaco: M.plaster, intonaco_rosa: tint(M.plaster, '#ffdcc7'), intonaco_giallo: tint(M.plaster, '#ffeeb3'),
    pietra: M.stone, coppi: M.coppi, legno: wood,
    persiane: tint(wood, '#527d5e'), persiane_marroni: tint(wood, '#8c5c33'),
    vetro_scuro: new THREE.MeshStandardMaterial({ color: '#0d0f12', roughness: 0.15, metalness: 0.3 }), ferro: std({ color: '#151515' }), bronzo: M.bronze,
    paglia: M.straw, spago: std({ color: '#8c6b40', roughness: 0.9 }),
    gomma: M.tyre, gomma_rossa: M.tyreR, gomma_bianca: M.tyreW,
    fogliame_cipresso: M.leafC, fogliame_ulivo: M.leafO, fogliame_pino: M.leafP, corteccia: M.bark,
    foglia_cipresso_0: std({ color: '#1c3a1a' }), foglia_ulivo_0: std({ color: '#4a5634' }), foglia_pino_0: std({ color: '#21401c' }),
  };
}

// ---------- edifici ----------
function gable(g, M, w, d, h, rise, over, roofMat, wallMat) {
  // tetto a due falde di coppi, colmo lungo x
  const x0 = -w / 2 - over, x1 = w / 2 + over, z0 = -d / 2 - over, z1 = d / 2 + over, top = h + rise, sl = Math.hypot(d / 2 + over, rise + over * rise / (d / 2)) / 0.07;
  const eave = h - over * rise / (d / 2), L = (x1 - x0) / 0.07;
  g.push([quad([x0, eave, z1], [x1, eave, z1], [x1, top, 0], [x0, top, 0], [[0, 0], [L, 0], [L, sl], [0, sl]]), roofMat]);
  g.push([quad([x1, eave, z0], [x0, eave, z0], [x0, top, 0], [x1, top, 0], [[0, 0], [L, 0], [L, sl], [0, sl]]), roofMat]);
  for (const s of [-1, 1]) g.push([s > 0 ? tri([w / 2, h, d / 2], [w / 2, h, -d / 2], [w / 2, h + rise, 0], 0.1) : tri([-w / 2, h, -d / 2], [-w / 2, h, d / 2], [-w / 2, h + rise, 0], 0.1), wallMat]);
  // colmo
  const ridge = new THREE.CylinderGeometry(0.0035, 0.0035, x1 - x0, 6).rotateZ(Math.PI / 2).translate(0, top, 0);
  g.push([ridge, roofMat]);
}
function windows(g, M, w, d, h, floors, r, doorSide = 1) {
  const fl = h / floors;
  for (let f = 0; f < floors; f++) {
    const y = fl * f + fl * 0.55;
    const nx = Math.max(1, Math.round(w / 0.05));
    for (let i = 0; i < nx; i++) {
      const x = -w / 2 + (i + 0.5) * w / nx;
      for (const s of [-1, 1]) {
        if (f === 0 && s === doorSide && i === Math.floor(nx / 2)) {
          g.push([new THREE.BoxGeometry(0.016, 0.028, 0.003).translate(x, 0.014, s * (d / 2 + 0.001)), M.door]);
          continue;
        }
        if (r() < 0.15) continue;
        g.push([new THREE.BoxGeometry(0.010, 0.014, 0.002).translate(x, y, s * (d / 2 + 0.0005)), M.dark]);
        for (const k of [-1, 1]) g.push([new THREE.BoxGeometry(0.0055, 0.015, 0.0015).translate(x + k * 0.0085, y, s * (d / 2 + 0.0012)), M.shutter]);
      }
    }
    const nz = Math.max(0, Math.round(d / 0.06) - 1);
    for (let i = 0; i < nz; i++) {
      const z = -d / 2 + (i + 1) * d / (nz + 1);
      for (const s of [-1, 1]) if (r() < 0.6) {
        g.push([new THREE.BoxGeometry(0.002, 0.014, 0.010).translate(s * (w / 2 + 0.0005), y, z), M.dark]);
        for (const k of [-1, 1]) g.push([new THREE.BoxGeometry(0.0015, 0.015, 0.0055).translate(s * (w / 2 + 0.0012), y, z + k * 0.0085), M.shutter]);
      }
    }
  }
}
function house(M, r) {
  const g = [], w = 0.085 + r() * 0.05, d = 0.065 + r() * 0.025, floors = r() < 0.6 ? 2 : 1, h = floors * 0.042 + 0.006;
  const wall = r() < 0.3 ? M.stone : M.plaster;
  g.push([boxUV(new THREE.BoxGeometry(w, h, d).translate(0, h / 2, 0), 0.11), wall]);
  // zoccolo in pietra
  if (wall === M.plaster) g.push([boxUV(new THREE.BoxGeometry(w + 0.003, 0.012, d + 0.003).translate(0, 0.006, 0), 0.08), M.stone]);
  gable(g, M, w, d, h, d * 0.32, 0.007, M.coppi, wall);
  windows(g, M, w, d, h, floors, r);
  // comignolo
  const cx = (r() - 0.5) * w * 0.6, ch = d * 0.32 + 0.02;
  g.push([boxUV(new THREE.BoxGeometry(0.012, ch, 0.012).translate(cx, h + ch / 2, d * 0.15), 0.08), wall]);
  g.push([new THREE.BoxGeometry(0.016, 0.003, 0.016).translate(cx, h + ch, d * 0.15), M.coppi]);
  // scala esterna in pietra, come nelle case di paese
  if (floors === 2 && r() < 0.6) for (let i = 0; i < 6; i++) g.push([boxUV(new THREE.BoxGeometry(0.014, 0.007 * (i + 1), 0.012).translate(w / 2 - 0.01 - i * 0.012 + 0.003, 0.0035 * (i + 1), d / 2 + 0.008), 0.08), M.stone]);
  return { parts: g, rad: Math.hypot(w, d) / 2 + 0.01 };
}
function church(M, r) {
  const g = [], w = 0.17, d = 0.095, h = 0.085;
  g.push([boxUV(new THREE.BoxGeometry(w, h, d).translate(0, h / 2, 0), 0.11), M.plaster]);
  g.push([boxUV(new THREE.BoxGeometry(w + 0.004, 0.012, d + 0.004).translate(0, 0.006, 0), 0.08), M.stone]);
  gable(g, M, w, d, h, 0.035, 0.006, M.coppi, M.plaster);
  // facciata: portale, rosone
  g.push([new THREE.BoxGeometry(0.003, 0.034, 0.02).translate(-w / 2 - 0.001, 0.017, 0), M.door]);
  g.push([new THREE.CylinderGeometry(0.008, 0.008, 0.003, 16).rotateZ(Math.PI / 2).translate(-w / 2 - 0.001, 0.064, 0), M.dark]);
  for (let i = 0; i < 3; i++) for (const s of [-1, 1]) g.push([new THREE.BoxGeometry(0.008, 0.024, 0.002).translate(-0.04 + i * 0.045, 0.05, s * (d / 2 + 0.0005)), M.dark]);
  // campanile in pietra con tetto a piramide e cella campanaria
  const tw = 0.045, th = 0.2, tx = w / 2 - tw / 2, tz = -d / 2 - tw / 2 + 0.005;
  g.push([boxUV(new THREE.BoxGeometry(tw, th, tw).translate(tx, th / 2, tz), 0.08), M.stone]);
  for (const [ax, az] of [[1, 0], [-1, 0], [0, 1], [0, -1]]) g.push([new THREE.BoxGeometry(ax ? 0.003 : 0.018, 0.026, az ? 0.003 : 0.018).translate(tx + ax * tw / 2, th - 0.024, tz + az * tw / 2), M.dark]);
  g.push([new THREE.BoxGeometry(0.008, 0.01, 0.008).translate(tx, th - 0.02, tz), M.bronze]);
  g.push([new THREE.ConeGeometry(tw * 0.78, 0.05, 4).rotateY(Math.PI / 4).translate(tx, th + 0.025, tz), M.coppi]);
  g.push([new THREE.BoxGeometry(0.0015, 0.022, 0.0015).translate(tx, th + 0.06, tz), M.bronze]);
  g.push([new THREE.BoxGeometry(0.0015, 0.0015, 0.012).translate(tx, th + 0.064, tz), M.bronze]);
  return { parts: g, rad: Math.hypot(w, d + tw) / 2 + 0.012 };
}
function cypress(M, r) {
  const h = 0.11 + r() * 0.07;
  return { parts: [[new THREE.CylinderGeometry(0.002, 0.003, 0.02, 5).translate(0, 0.01, 0), M.trunk], [new THREE.ConeGeometry(0.014, h, 7, 2).translate(0, 0.015 + h / 2, 0), M.cypress], [new THREE.SphereGeometry(0.0145, 7, 5).scale(1, 1.6, 1).translate(0, 0.02 + h * 0.18, 0), M.cypress]], rad: 0.02 };
}
function olive(M, r) {
  const g = [[new THREE.CylinderGeometry(0.0025, 0.004, 0.035, 6).translate(0, 0.0175, 0).applyMatrix4(new THREE.Matrix4().makeRotationZ((r() - 0.5) * 0.4)), M.trunk]];
  for (let i = 0; i < 5; i++) { const a = r() * 6.28, d = 0.006 + r() * 0.01; g.push([new THREE.IcosahedronGeometry(0.011 + r() * 0.006, 0).translate(Math.cos(a) * d, 0.038 + r() * 0.012, Math.sin(a) * d), M.olive]); }
  return { parts: g, rad: 0.03 };
}
function bale() { return new THREE.BoxGeometry(0.03, 0.011, 0.014).translate(0, 0.0055, 0); }
function tyres(M, n, red) {
  const g = [];
  for (let i = 0; i < n; i++) g.push([new THREE.TorusGeometry(0.0072, 0.0036, 6, 14).rotateX(Math.PI / 2).translate(0, 0.0036 + i * 0.0068, 0), red ? (i % 2 ? M.tyreW : M.tyreR) : M.tyre]);
  return g;
}

// ---------- figure e cespugli: sagome ritagliate dalle tavole, sempre girate verso chi guarda ----------
export function spriteMaterial(tex) {
  return new THREE.ShaderMaterial({
    uniforms: { map: { value: tex } },
    vertexShader: `
      attribute vec2 corner; varying vec2 vUv; varying float vShade;
      void main() {
        vUv = uv;
        vec4 wp = modelMatrix * vec4(position, 1.0);
        float sc = length(modelMatrix[0].xyz);
        vec3 right = vec3(viewMatrix[0][0], viewMatrix[1][0], viewMatrix[2][0]);
        right.y = 0.0; right = length(right) > 1e-4 ? normalize(right) : vec3(1.0, 0.0, 0.0);
        wp.xyz += right * corner.x * sc + vec3(0.0, corner.y * sc, 0.0);
        vShade = 0.82 + 0.18 * clamp(corner.y * 30.0, 0.0, 1.0);
        gl_Position = projectionMatrix * viewMatrix * wp;
      }`,
    fragmentShader: `
      uniform sampler2D map; varying vec2 vUv; varying float vShade;
      void main() {
        vec4 c = texture2D(map, vUv);
        if (c.a < 0.5) discard;
        gl_FragColor = vec4(c.rgb * vShade * 1.05, 1.0);
        #include <tonemapping_fragment>
        #include <colorspace_fragment>
      }`,
  });
}
function spriteGeo(list) {
  // list: {x,z,y,w,h,u0,v0,u1,v1,flip}
  const n = list.length, pos = new Float32Array(n * 12), cor = new Float32Array(n * 8), uv = new Float32Array(n * 8), idx = [];
  list.forEach((s, i) => {
    for (let k = 0; k < 4; k++) { pos[i * 12 + k * 3] = s.x; pos[i * 12 + k * 3 + 1] = s.y || 0; pos[i * 12 + k * 3 + 2] = s.z; }
    const hw = s.w / 2;
    cor.set([-hw, 0, hw, 0, hw, s.h, -hw, s.h], i * 8);
    const [ua, ub] = s.flip ? [s.u1, s.u0] : [s.u0, s.u1];
    uv.set([ua, s.v0, ub, s.v0, ub, s.v1, ua, s.v1], i * 8);
    const b = i * 4; idx.push(b, b + 1, b + 2, b, b + 2, b + 3);
  });
  const g = new THREE.BufferGeometry();
  g.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  g.setAttribute('corner', new THREE.BufferAttribute(cor, 2));
  g.setAttribute('uv', new THREE.BufferAttribute(uv, 2));
  g.setIndex(idx); return g;
}

// ---------- disposizione sul tavolo ----------
// P: campioni della pista (x,z,a,c), W: larghezza pista, box: area del tavolo dentro le sponde
export function dress({ P, W, box, seed, M, atlas, sprMat, shadowMat, models = {}, user = [], auto = true }) {
  const r = rng(seed), parts = [], spr = [], shadows = [], obs = [], inst = [];
  // modelli 3D di Matteo (GLB): se c'è quello di un tipo, prende il posto della versione semplice
  const pick = t => { const l = models[t]; return l && l.length ? l[Math.floor(r() * l.length)] : null; };
  const half = W / 2, N = P.length;
  // campo delle distanze dalla pista (griglia di 2 cm)
  const cell = 0.02, gx = Math.ceil((box.x1 - box.x0) / cell), gz = Math.ceil((box.z1 - box.z0) / cell);
  const dist = new Float32Array(gx * gz).fill(9), used = new Uint8Array(gx * gz);
  const sub = P.filter((_, i) => i % 3 === 0);
  for (let j = 0; j < gz; j++) for (let i = 0; i < gx; i++) {
    const x = box.x0 + (i + 0.5) * cell, z = box.z0 + (j + 0.5) * cell; let m = 9;
    for (const p of sub) { const d = (p.x - x) ** 2 + (p.z - z) ** 2; if (d < m) m = d; }
    dist[j * gx + i] = Math.sqrt(m) - half;
  }
  const at = (x, z) => { const i = Math.floor((x - box.x0) / cell), j = Math.floor((z - box.z0) / cell); return i < 0 || j < 0 || i >= gx || j >= gz ? -1 : j * gx + i; };
  const free = (x, z, rad, clear) => {
    if (x - rad < box.x0 || x + rad > box.x1 || z - rad < box.z0 || z + rad > box.z1) return false;
    const k = Math.ceil(rad / cell);
    const i0 = Math.floor((x - box.x0) / cell), j0 = Math.floor((z - box.z0) / cell);
    for (let j = j0 - k; j <= j0 + k; j++) for (let i = i0 - k; i <= i0 + k; i++) {
      if (i < 0 || j < 0 || i >= gx || j >= gz) continue;
      const cx = box.x0 + (i + 0.5) * cell - x, cz = box.z0 + (j + 0.5) * cell - z; if (cx * cx + cz * cz > rad * rad) continue;
      const id = j * gx + i; if (used[id] || dist[id] < clear) return false;
    }
    return true;
  };
  const mark = (x, z, rad) => {
    const k = Math.ceil(rad / cell), i0 = Math.floor((x - box.x0) / cell), j0 = Math.floor((z - box.z0) / cell);
    for (let j = j0 - k; j <= j0 + k; j++) for (let i = i0 - k; i <= i0 + k; i++) if (i >= 0 && j >= 0 && i < gx && j < gz) used[j * gx + i] = 1;
  };
  const put = (obj, x, z, rot, solid = true) => {
    const m = new THREE.Matrix4().makeRotationY(rot).setPosition(x, 0, z);
    const mod = obj.mod;
    if (mod) inst.push({ mod, m });
    else for (const [g, mat] of obj.parts) parts.push([g.applyMatrix4(m), mat]);
    mark(x, z, obj.rad); if (solid) obs.push({ x, z, r: obj.rad * 0.8 });
  };
  const shadow = (x, z, w, d = w) => shadows.push(new THREE.PlaneGeometry(w, d).rotateX(-Math.PI / 2).translate(x, 0.0006, z));
  // angolo verso la pista più vicina (per girare le case verso la strada)
  const facing = (x, z) => { let best = 9, a = 0; for (const p of sub) { const d = (p.x - x) ** 2 + (p.z - z) ** 2; if (d < best) { best = d; a = Math.atan2(p.z - z, p.x - x); } } return a; };
  // candidati in ordine casuale
  const cand = []; for (let j = 0; j < gz; j += 2) for (let i = 0; i < gx; i += 2) cand.push([box.x0 + (i + 0.5) * cell, box.z0 + (j + 0.5) * cell]);
  for (let i = cand.length - 1; i > 0; i--) { const j = Math.floor(r() * (i + 1)); [cand[i], cand[j]] = [cand[j], cand[i]]; }
  const place = (make, clear, maxN, faceTrack) => {
    let n = 0;
    for (const [x, z] of cand) {
      if (n >= maxN) break;
      const o = make(); const mod = o.type && pick(o.type); if (mod) { o.mod = mod; o.rad = mod.rad; }
      if (!free(x, z, o.rad, clear)) continue;
      const rot = faceTrack ? -facing(x, z) + Math.PI / 2 + (r() < 0.5 ? 0 : Math.PI) : r() * 6.28;
      put(o, x, z, faceTrack ? Math.round(rot / (Math.PI / 2)) * (Math.PI / 2) : rot); n++;
    }
    return n;
  };
  // 0) oggetti messi a mano dai giocatori: vanno per primi, il resto si sistema intorno
  const people = atlas.filter(s => s.k === 'p'), marsh = atlas.filter(s => s.k === 'm'), bush = atlas.filter(s => s.k === 'b'), rock = atlas.filter(s => s.k === 'r');
  const baleG = [];
  const nth = (l, v) => l && l.length ? l[Math.abs(v | 0) % l.length] : null;
  for (const it of user) {
    const rr = rng(String(it.v)), m = new THREE.Matrix4().makeRotationY(it.r || 0).setPosition(it.x, 0, it.z);
    const mod = nth(models[it.k], it.v);
    if (it.k === 'house' || it.k === 'church' || it.k === 'tree') {
      if (mod) { inst.push({ mod, m }); mark(it.x, it.z, mod.rad); obs.push({ x: it.x, z: it.z, r: mod.rad * 0.8 }); continue; }
      const o = it.k === 'house' ? house(M, rr) : it.k === 'church' ? church(M, rr) : (it.v % 2 ? olive(M, rr) : cypress(M, rr));
      for (const [g, mat] of o.parts) parts.push([g.applyMatrix4(m), mat]); mark(it.x, it.z, o.rad); obs.push({ x: it.x, z: it.z, r: o.rad * 0.8 });
    } else if (it.k === 'bale') {
      if (mod) inst.push({ mod, m }); else { baleG.push(bale().applyMatrix4(m)); baleG.push(bale().applyMatrix4(new THREE.Matrix4().makeRotationY(it.r || 0).setPosition(it.x + 0.002, 0.011, it.z))); }
      mark(it.x, it.z, 0.02);
    } else if (it.k === 'tyres') {
      if (mod) inst.push({ mod, m }); else for (const [g, mat] of tyres(M, 3, it.v % 2)) parts.push([g.applyMatrix4(m), mat]);
      mark(it.x, it.z, 0.02);
    } else {
      const list = it.k === 'marshal' ? marsh : it.k === 'people' ? people : it.k === 'rock' ? rock : bush;
      const sp = nth(list, it.v); if (!sp) continue;
      if (mod) inst.push({ mod, m }); else spr.push({ ...sp, x: it.x, z: it.z, y: 0, flip: !!(it.v & 1) });
      if (it.k === 'marshal' || it.k === 'people') shadow(it.x, it.z, sp.w * 0.9, sp.w * 0.5);
      mark(it.x, it.z, 0.012);
    }
  }
  if (!auto) cand.length = 0;
  // 1) chiesa e case, lontane dal bordo pista
  place(() => ({ ...church(M, r), type: 'church' }), 0.06, 1, true);
  place(() => ({ ...house(M, r), type: 'house' }), 0.05, 7, true);
  // 2) cipressi e ulivi
  place(() => ({ ...cypress(M, r), type: 'tree' }), 0.03, 10, false);
  place(() => ({ ...olive(M, r), type: 'tree' }), 0.035, 8, false);
  // 3) bordo curve: balle di paglia all'esterno, gomme agli ingressi, commissari con le bandiere
  const addSpr = (s, x, z, y = 0) => {
    const mod = pick(s.k === 'm' ? 'marshal' : 'people');
    if (mod) inst.push({ mod, m: new THREE.Matrix4().makeRotationY(r() * 6.28).setPosition(x, y, z) });
    else spr.push({ ...s, x, z, y, flip: r() < 0.5 });
    shadow(x, z, s.w * 0.9, s.w * 0.5);
  };
  let run = null; const runs = [];
  for (let i = 0; i < N; i++) { const p = P[i]; if (p.c) { if (!run || run.c !== p.c) { run = { c: p.c, i0: i, i1: i }; runs.push(run); } else run.i1 = i; } else run = null; }
  for (const rn of (auto ? runs : [])) {
    const out = -Math.sign(rn.c);           // lato esterno della curva
    const len = rn.i1 - rn.i0;
    for (let i = rn.i0; i <= rn.i1; i += 4) {
      const p = P[i], off = (half + 0.022) * out, x = p.x - Math.sin(p.a) * off, z = p.z + Math.cos(p.a) * off;
      const id = at(x, z); if (id < 0 || used[id] || dist[id] < 0.012) continue;
      const m = new THREE.Matrix4().makeRotationY(-p.a).setPosition(x, 0, z), bm = pick('bale');
      if (bm) { inst.push({ mod: bm, m }); continue; }
      baleG.push(bale().applyMatrix4(m));
      if ((i - rn.i0) % 8 === 0) baleG.push(bale().applyMatrix4(new THREE.Matrix4().makeRotationY(-p.a).setPosition(x, 0.011, z)));
    }
    // pila di gomme all'ingresso e commissario all'uscita
    const pe = P[(rn.i0 - 12 + N) % N], ox = (half + 0.03) * out;
    const tx = pe.x - Math.sin(pe.a) * ox, tz = pe.z + Math.cos(pe.a) * ox;
    const tm = pick('tyres');
    if (tm && free(tx, tz, 0.01, 0.012)) { inst.push({ mod: tm, m: new THREE.Matrix4().makeRotationY(-pe.a).setPosition(tx, 0, tz) }); mark(tx, tz, 0.02); }
    else if (free(tx, tz, 0.01, 0.012)) { const red = r() < 0.5; for (const [k, dx] of [[3, 0], [2, 0.015]]) { const m = new THREE.Matrix4().setPosition(tx + Math.cos(pe.a) * dx, 0, tz + Math.sin(pe.a) * dx); for (const [g, mat] of tyres(M, k, red)) parts.push([g.applyMatrix4(m), mat]); } mark(tx, tz, 0.02); }
    if (len > 20 && marsh.length) {
      const px = P[Math.min(N - 1, rn.i1 + 8)], oo = (half + 0.045) * out, mx = px.x - Math.sin(px.a) * oo, mz = px.z + Math.cos(px.a) * oo;
      if (free(mx, mz, 0.012, 0.02)) { addSpr(marsh[Math.floor(r() * marsh.length)], mx, mz); mark(mx, mz, 0.015); }
    }
  }
  if (baleG.length) parts.push([mergeAll(baleG), M.straw]);
  // 4) pubblico lungo i rettilinei, a gruppi
  for (let i = 0; i < (auto ? N : 0); i += 30) {
    const p = P[i]; if (p.c) continue;
    for (const side of [-1, 1]) {
      if (r() < 0.45) continue;
      const n = 2 + Math.floor(r() * 4);
      for (let k = 0; k < n; k++) {
        const along = (k - n / 2) * 0.022, off = (half + 0.05 + r() * 0.03) * side;
        const x = p.x - Math.sin(p.a) * off + Math.cos(p.a) * along, z = p.z + Math.cos(p.a) * off + Math.sin(p.a) * along;
        if (!free(x, z, 0.01, 0.035)) continue;
        addSpr(people[Math.floor(r() * people.length)], x, z); mark(x, z, 0.011);
      }
    }
  }
  // 5) cespugli, ciuffi d'erba e rocce dappertutto dove c'è spazio
  let nb = 0;
  for (const [x, z] of cand) {
    if (nb > 140) break;
    const s = r() < 0.18 ? rock[Math.floor(r() * rock.length)] : bush[Math.floor(r() * bush.length)];
    if (!s || !free(x, z, s.w * 0.4, 0.015)) continue;
    const jx = x + (r() - 0.5) * 0.02, jz = z + (r() - 0.5) * 0.02, sc = 0.7 + r() * 0.6;
    const bmod = pick(s.k === 'r' ? 'rock' : 'bush');
    if (bmod) { inst.push({ mod: bmod, m: new THREE.Matrix4().makeRotationY(r() * 6.28).scale(new THREE.Vector3(sc, sc, sc)).setPosition(jx, 0, jz) }); mark(jx, jz, s.w * 0.35); nb++; continue; }
    spr.push({ ...s, w: s.w * sc, h: s.h * sc, x: jx, z: jz, flip: r() < 0.5 }); mark(jx, jz, s.w * 0.35); nb++;
  }
  for (const { mod, m } of inst) for (const { geo, mat } of mod.pieces) parts.push([geo.clone().applyMatrix4(m), mat]);
  // geometrie unite per materiale: poche chiamate di disegno
  const group = new THREE.Group(), by = new Map();
  for (const [g, mat] of parts) { if (!by.has(mat)) by.set(mat, []); by.get(mat).push(g); }
  for (const [mat, list] of by) { const m = new THREE.Mesh(mergeAll(list), mat); m.castShadow = true; m.receiveShadow = true; group.add(m); }
  const sprites = spr.length ? new THREE.Mesh(spriteGeo(spr), sprMat) : null;
  if (sprites) { sprites.frustumCulled = false; sprites.renderOrder = 1; }
  const sh = shadows.length ? new THREE.Mesh(mergeAll(shadows), shadowMat) : null;
  if (sh) sh.renderOrder = 1;
  return { group, sprites, shadows: sh, obstacles: obs, counts: { models: inst.length, parts: parts.length, sprites: spr.length, people: spr.filter(s => s.k === 'p' || s.k === 'm').length } };
}
// unione semplice (tutte non indicizzate, solo posizione/normale/uv)
function mergeAll(list) {
  let n = 0; const gs = list.map(g => { const h = g.index ? g.toNonIndexed() : g; if (!h.attributes.normal) h.computeVertexNormals(); n += h.attributes.position.count; return h; });
  const pos = new Float32Array(n * 3), nor = new Float32Array(n * 3), uv = new Float32Array(n * 2); let o = 0;
  for (const g of gs) {
    pos.set(g.attributes.position.array, o * 3); nor.set(g.attributes.normal.array, o * 3);
    if (g.attributes.uv) uv.set(g.attributes.uv.array, o * 2);
    o += g.attributes.position.count;
  }
  const m = new THREE.BufferGeometry();
  m.setAttribute('position', new THREE.BufferAttribute(pos, 3)); m.setAttribute('normal', new THREE.BufferAttribute(nor, 3)); m.setAttribute('uv', new THREE.BufferAttribute(uv, 2));
  m.computeBoundingSphere(); return m;
}

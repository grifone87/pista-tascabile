# Pista Tascabile - modelli del paese per il diorama, costruiti in Blender da script.
# Uso: Blender -b -P borgo.py -- <cartella_assets> <cartella_uscita>
# Misure vere in metri (il gioco li porta da solo in scala 1:32). Texture: quelle delle tavole di Matteo.
import bpy, bmesh, sys, math, os, random
_mats = {}
from mathutils import Vector, Matrix

argv = sys.argv[sys.argv.index('--') + 1:] if '--' in sys.argv else []
ASSETS = argv[0] if len(argv) > 0 else os.path.expanduser('~/pista-tascabile/assets')
OUT = argv[1] if len(argv) > 1 else os.path.expanduser('~/pista-tascabile/assets/modelli')
os.makedirs(OUT, exist_ok=True)

def reset():
    bpy.ops.wm.read_factory_settings(use_empty=True); _mats.clear()

# ---------- materiali ----------
def tex_mat(name, img, nrm=None, rough=0.9, color=None, nstr=0.6):
    if name in _mats: return _mats[name]
    m = bpy.data.materials.new(name); m.use_nodes = True
    nt = m.node_tree; b = nt.nodes['Principled BSDF']; b.inputs['Roughness'].default_value = rough
    if img:
        t = nt.nodes.new('ShaderNodeTexImage'); t.image = bpy.data.images.load(os.path.join(ASSETS, img))
        if color:
            mix = nt.nodes.new('ShaderNodeMix'); mix.data_type = 'RGBA'; mix.blend_type = 'MULTIPLY'; mix.inputs['Factor'].default_value = 1
            nt.links.new(t.outputs['Color'], mix.inputs[6]); mix.inputs[7].default_value = (*color, 1)
            nt.links.new(mix.outputs[2], b.inputs['Base Color'])
        else:
            nt.links.new(t.outputs['Color'], b.inputs['Base Color'])
    elif color:
        b.inputs['Base Color'].default_value = (*color, 1)
    if nrm:
        n = nt.nodes.new('ShaderNodeTexImage'); n.image = bpy.data.images.load(os.path.join(ASSETS, nrm)); n.image.colorspace_settings.name = 'Non-Color'
        nm = nt.nodes.new('ShaderNodeNormalMap'); nm.inputs['Strength'].default_value = nstr
        nt.links.new(n.outputs['Color'], nm.inputs['Color']); nt.links.new(nm.outputs['Normal'], b.inputs['Normal'])
    _mats[name] = m; return m

def mats():
    return dict(
        plaster=tex_mat('intonaco', 'plaster.jpg', 'plaster_n.jpg', 0.95),
        plaster2=tex_mat('intonaco_rosa', 'plaster.jpg', 'plaster_n.jpg', 0.95, color=(1.0, 0.86, 0.78)),
        plaster3=tex_mat('intonaco_giallo', 'plaster.jpg', 'plaster_n.jpg', 0.95, color=(1.0, 0.93, 0.7)),
        stone=tex_mat('pietra', 'stone.jpg', 'stone_n.jpg', 0.95, nstr=1.0),
        roof=tex_mat('coppi', 'coppi.jpg', 'coppi_n.jpg', 0.75, nstr=1.2),
        wood=tex_mat('legno', 'wood.jpg', 'wood_n.jpg', 0.8),
        shutter=tex_mat('persiane', 'wood.jpg', None, 0.7, color=(0.32, 0.55, 0.38)),
        shutter2=tex_mat('persiane_marroni', 'wood.jpg', None, 0.7, color=(0.55, 0.36, 0.2)),
        glass=tex_mat('vetro_scuro', None, None, 0.2, color=(0.05, 0.06, 0.07)),
        iron=tex_mat('ferro', None, None, 0.5, color=(0.08, 0.08, 0.08)),
        bronze=tex_mat('bronzo', None, None, 0.35, color=(0.45, 0.33, 0.15)),
        ground=tex_mat('terra', 'ground.jpg', 'ground_n.jpg', 1.0),
    )

# ---------- utilità ----------
def obj_from_bm(bm, name, mat):
    me = bpy.data.meshes.new(name); bm.to_mesh(me); bm.free()
    o = bpy.data.objects.new(name, me); bpy.context.collection.objects.link(o)
    o.data.materials.append(mat); return o

def box(name, size, loc, mat, rot=0.0):
    bm = bmesh.new(); bmesh.ops.create_cube(bm, size=1.0)
    bmesh.ops.scale(bm, vec=Vector(size), verts=bm.verts)
    bmesh.ops.rotate(bm, cent=Vector((0, 0, 0)), matrix=Matrix.Rotation(rot, 3, 'Z'), verts=bm.verts)
    bmesh.ops.translate(bm, vec=Vector(loc), verts=bm.verts)
    return obj_from_bm(bm, name, mat)

def prism(name, pts2d, length, loc, mat, axis='Y'):
    """profilo nel piano (u, z) estruso lungo l'asse"""
    bm = bmesh.new()
    vs = [bm.verts.new((u, -length / 2, z)) for u, z in pts2d]
    f = bm.faces.new(vs)
    r = bmesh.ops.extrude_face_region(bm, geom=[f])
    nv = [e for e in r['geom'] if isinstance(e, bmesh.types.BMVert)]
    bmesh.ops.translate(bm, vec=Vector((0, length, 0)), verts=nv)
    bmesh.ops.recalc_face_normals(bm, faces=bm.faces)
    if axis == 'X': bmesh.ops.rotate(bm, cent=Vector((0, 0, 0)), matrix=Matrix.Rotation(math.pi / 2, 3, 'Z'), verts=bm.verts)
    bmesh.ops.translate(bm, vec=Vector(loc), verts=bm.verts)
    return obj_from_bm(bm, name, mat)

def cyl(name, r, h, loc, mat, seg=12, rot=None):
    bm = bmesh.new(); bmesh.ops.create_cone(bm, cap_ends=True, segments=seg, radius1=r, radius2=r, depth=h)
    if rot: bmesh.ops.rotate(bm, cent=Vector((0, 0, 0)), matrix=rot, verts=bm.verts)
    bmesh.ops.translate(bm, vec=Vector(loc), verts=bm.verts)
    return obj_from_bm(bm, name, mat)

def cut(target, cutter):
    m = target.modifiers.new('taglio', 'BOOLEAN'); m.operation = 'DIFFERENCE'; m.object = cutter; m.solver = 'EXACT'
    bpy.context.view_layer.objects.active = target; bpy.ops.object.modifier_apply(modifier=m.name)
    bpy.data.objects.remove(cutter, do_unlink=True)

def uv_world(o, tile):
    """coordinate texture in metri: la texture ha la stessa grandezza su ogni faccia"""
    me = o.data; bm = bmesh.new(); bm.from_mesh(me)
    uv = bm.loops.layers.uv.verify(); mw = o.matrix_world
    for f in bm.faces:
        n = f.normal; ax = max(range(3), key=lambda i: abs(n[i]))
        for l in f.loops:
            p = mw @ l.vert.co
            l[uv].uv = ((p.y, p.z) if ax == 0 else (p.x, p.z) if ax == 1 else (p.x, p.y))
            l[uv].uv = (l[uv].uv[0] / tile, l[uv].uv[1] / tile)
    bm.to_mesh(me); bm.free()

def uv_roof(o, tile=1.2):
    """coppi: colonne lungo la pendenza"""
    me = o.data; bm = bmesh.new(); bm.from_mesh(me); uv = bm.loops.layers.uv.verify()
    for f in bm.faces:
        n = f.normal
        for l in f.loops:
            p = l.vert.co
            if abs(n.z) > 0.2:
                slope = Vector((n.x, n.y, 0)).normalized() if Vector((n.x, n.y)).length > 1e-3 else Vector((1, 0, 0))
                along = Vector((-slope.y, slope.x, 0))
                down = p.dot(slope) / max(0.2, math.sqrt(1 - n.z * n.z) if abs(n.z) < 1 else 1) * 0 + p.dot(slope) / max(abs(n.z), 0.3)
                l[uv].uv = (p.dot(along) / tile, down / tile)
            else:
                l[uv].uv = ((p.x + p.y) / tile, p.z / tile)
    bm.to_mesh(me); bm.free()

def gable_roof(name, w, d, h, rise, over, M, thick=0.14):
    """tetto a due falde (due lastre inclinate) sopra un muro w (x) per d (y), colmo lungo x"""
    slope = math.atan2(rise, d / 2); L = math.hypot(d / 2, rise) + over / math.cos(slope)
    objs = []
    for s in (-1, 1):
        bm = bmesh.new(); bmesh.ops.create_cube(bm, size=1.0)
        bmesh.ops.scale(bm, vec=Vector((w + 2 * over, L, thick)), verts=bm.verts)
        uv = bm.loops.layers.uv.verify()
        for f in bm.faces:
            for l in f.loops:
                p = l.vert.co; l[uv].uv = (p.x / 2.0, p.y / 1.6)   # coppi: 10 file ogni 2 m, lungo la pendenza
        bmesh.ops.translate(bm, vec=Vector((0, -L / 2, -thick / 2)), verts=bm.verts)          # bordo alto sul colmo
        bmesh.ops.rotate(bm, cent=Vector((0, 0, 0)), matrix=Matrix.Rotation(slope, 3, 'X'), verts=bm.verts)
        if s > 0: bmesh.ops.rotate(bm, cent=Vector((0, 0, 0)), matrix=Matrix.Rotation(math.pi, 3, 'Z'), verts=bm.verts)
        bmesh.ops.translate(bm, vec=Vector((0, 0, h + rise + thick * 0.6)), verts=bm.verts)
        objs.append(obj_from_bm(bm, name, M['roof']))
    r = cyl(name + '_colmo', 0.12, w + 2 * over, (0, 0, h + rise + thick), M['roof'], 10, Matrix.Rotation(math.pi / 2, 3, 'Y'))
    uv_world(r, 0.6); objs.append(r)
    return objs

def walls(name, w, d, h, rise, mat, tile=3.0):
    """muri con i timpani: profilo a casetta estruso lungo x"""
    pts = [(-d / 2, 0), (d / 2, 0), (d / 2, h), (0, h + rise), (-d / 2, h)]
    o = prism(name, pts, w, (0, 0, 0), mat, axis='X')
    return o

def window(px, py, pz, facing, M, ww=0.9, wh=1.3, wall_t=0.0, shutter='shutter', open_=0.6, sill=True):
    """finestra con davanzale in pietra, vetro scuro e persiane aperte. facing: normale del muro (vettore xy)"""
    objs = []
    nx, ny = facing; tx, ty = -ny, nx
    rot = math.atan2(ny, nx)
    # vetro un po' rientrato
    objs.append(box('vetro', (0.04, ww, wh), (px + nx * 0.02, py + ny * 0.02, pz), M['glass'], rot))
    objs.append(box('telaio', (0.05, 0.06, wh), (px + nx * 0.03, py + ny * 0.03, pz), M['wood'], rot))
    # cornice in pietra
    for s in (-1, 1):
        objs.append(box('stipite', (0.08, 0.1, wh + 0.1), (px + tx * s * (ww / 2 + 0.05) + nx * 0.02, py + ty * s * (ww / 2 + 0.05) + ny * 0.02, pz), M['stone'], rot))
    objs.append(box('architrave', (0.1, ww + 0.3, 0.14), (px + nx * 0.03, py + ny * 0.03, pz + wh / 2 + 0.07), M['stone'], rot))
    if sill: objs.append(box('davanzale', (0.22, ww + 0.3, 0.08), (px + nx * 0.08, py + ny * 0.08, pz - wh / 2 - 0.04), M['stone'], rot))
    # persiane aperte, girate sui cardini
    for s in (-1, 1):
        a = rot + s * (math.pi / 2 - 0.25) * open_
        cx = px + tx * s * (ww / 2 + 0.1) + nx * 0.05; cy = py + ty * s * (ww / 2 + 0.1) + ny * 0.05
        half = ww / 2
        ox = cx + math.cos(a + math.pi / 2 * s) * 0 + (math.cos(rot) * 0.0)
        # centro della persiana: dal cardine verso fuori
        dirx, diry = math.cos(rot + s * (math.pi / 2)) , math.sin(rot + s * (math.pi / 2))
        ang = s * (1 - open_) * (math.pi / 2)
        dx = dirx * math.cos(ang) - diry * math.sin(ang); dy = dirx * math.sin(ang) + diry * math.cos(ang)
        sh = box('persiana', (0.04, half, wh), (cx + dx * half / 2 + nx * 0.03, cy + dy * half / 2 + ny * 0.03, pz), M[shutter], math.atan2(dy, dx) - math.pi / 2)
        objs.append(sh)
        # stecche
        for k in range(5):
            z = pz - wh / 2 + (k + 0.5) * wh / 5
            objs.append(box('stecca', (0.06, half * 0.9, 0.03), (cx + dx * half / 2 + nx * 0.05, cy + dy * half / 2 + ny * 0.05, z), M[shutter], math.atan2(dy, dx) - math.pi / 2))
    for o in objs: uv_world(o, 1.0)
    return objs

def door(px, py, facing, M, dw=1.1, dh=2.2, arch=False):
    nx, ny = facing; rot = math.atan2(ny, nx); tx, ty = -ny, nx
    objs = [box('porta', (0.06, dw, dh), (px + nx * 0.02, py + ny * 0.02, dh / 2), M['wood'], rot)]
    for s in (-1, 1): objs.append(box('stipite', (0.12, 0.16, dh + 0.1), (px + tx * s * (dw / 2 + 0.08) + nx * 0.03, py + ty * s * (dw / 2 + 0.08) + ny * 0.03, dh / 2), M['stone'], rot))
    if arch:
        a = cyl('arco', dw / 2 + 0.16, 0.14, (px + nx * 0.03, py + ny * 0.03, dh), M['stone'], 16, Matrix.Rotation(math.pi / 2, 3, 'X') @ Matrix.Rotation(rot, 3, 'Y') if False else None)
        a.rotation_euler = (math.pi / 2, 0, rot + math.pi / 2); objs.append(a)
    else:
        objs.append(box('architrave', (0.14, dw + 0.36, 0.18), (px + nx * 0.04, py + ny * 0.04, dh + 0.09), M['stone'], rot))
    objs.append(box('soglia', (0.5, dw + 0.4, 0.12), (px + nx * 0.2, py + ny * 0.2, 0.06), M['stone'], rot))
    for o in objs: uv_world(o, 1.0)
    return objs

def finish(name):
    """unisce tutto in un oggetto, triangoli contati, esporta GLB"""
    objs = [o for o in bpy.context.scene.objects if o.type == 'MESH']
    # stessa mappa UV per tutti, altrimenti unendo si perdono le coordinate delle texture
    for o in objs:
        if not o.data.uv_layers: o.data.uv_layers.new(name='UVMap')
        else: o.data.uv_layers[0].name = 'UVMap'
    for o in objs: o.select_set(True)
    bpy.context.view_layer.objects.active = objs[0]
    bpy.ops.object.transform_apply(location=False, rotation=True, scale=True)
    bpy.ops.object.join(); o = bpy.context.view_layer.objects.active; o.name = name
    bpy.ops.object.shade_flat()
    tris = sum(len(p.vertices) - 2 for p in o.data.polygons)
    path = os.path.join(OUT, name + '.glb')
    bpy.ops.export_scene.gltf(filepath=path, export_format='GLB', use_selection=True, export_image_format='NONE', export_apply=True)
    print('ESPORTATO', name, 'triangoli', tris, 'kB', os.path.getsize(path) // 1024)
    # file .blend da aprire con un doppio clic, e anteprima
    BL = os.path.expanduser('~/pista-tascabile/modelli-blender'); os.makedirs(os.path.join(BL, 'anteprime'), exist_ok=True)
    preview(o, os.path.join(BL, 'anteprime', name + '.png'))
    bpy.ops.wm.save_as_mainfile(filepath=os.path.join(BL, name + '.blend'))
    return o

def preview(o, path):
    sc = bpy.context.scene
    bb = [o.matrix_world @ Vector(c) for c in o.bound_box]
    lo = Vector((min(v.x for v in bb), min(v.y for v in bb), min(v.z for v in bb))); hi = Vector((max(v.x for v in bb), max(v.y for v in bb), max(v.z for v in bb)))
    c = (lo + hi) / 2; size = (hi - lo).length
    # terreno sotto, luce del sole e cielo chiaro
    g = box('terreno_anteprima', (size * 3, size * 3, 0.02), (c.x, c.y, -0.01), _mats.get('terra') or mats()['ground']); uv_world(g, 2.0)
    sun = bpy.data.lights.new('sole', 'SUN'); sun.energy = 4.0; sun.angle = 0.1
    so = bpy.data.objects.new('sole', sun); so.rotation_euler = (math.radians(50), 0, math.radians(35)); sc.collection.objects.link(so)
    w = bpy.data.worlds.new('cielo'); w.use_nodes = True; w.node_tree.nodes['Background'].inputs[0].default_value = (0.75, 0.85, 1.0, 1); w.node_tree.nodes['Background'].inputs[1].default_value = 0.8; sc.world = w
    cam = bpy.data.cameras.new('cam'); cam.lens = 50; co = bpy.data.objects.new('cam', cam); sc.collection.objects.link(co); sc.camera = co
    d = Vector((-1.0, -1.25, 0.85)).normalized() * size * 1.7
    co.location = c + d; co.rotation_euler = (-d).to_track_quat('-Z', 'Y').to_euler()
    sc.render.engine = 'CYCLES'; sc.cycles.samples = 24; sc.cycles.use_denoising = True; sc.cycles.transparent_max_bounces = 128; sc.cycles.max_bounces = 16
    sc.render.resolution_x = 640; sc.render.resolution_y = 480; sc.render.filepath = path
    sc.view_settings.view_transform = 'AgX'
    bpy.ops.render.render(write_still=True)
    bpy.data.objects.remove(g, do_unlink=True)

# ---------- case ----------
def casa(name, w, d, floors, wall_key, roof_rise, stairs=False, balcony=False, shutter='shutter', seed=0):
    reset(); M = mats()
    fh = 3.0; h = floors * fh + 0.3; rise = d / 2 * roof_rise
    wl = walls('muri', w, d, h, rise, M[wall_key]); uv_world(wl, 3.0 if wall_key != 'stone' else 2.0)
    # zoccolo in pietra
    if wall_key != 'stone':
        z = box('zoccolo', (w + 0.12, d + 0.12, 0.6), (0, 0, 0.3), M['stone']); uv_world(z, 2.0)
    gable_roof('tetto', w, d, h, rise, 0.45, M)
    # comignolo
    c = box('comignolo', (0.6, 0.6, 1.6), (w * 0.25, d * 0.12, h + rise * 0.6 + 0.6), M[wall_key]); uv_world(c, 2.0)
    box('cappello', (0.85, 0.85, 0.12), (w * 0.25, d * 0.12, h + rise * 0.6 + 1.45), M['roof'])
    # finestre sui due lati lunghi
    nwin = max(2, int(w / 2.4))
    for f in range(floors):
        zc = f * fh + 1.7
        for i in range(nwin):
            x = -w / 2 + (i + 0.5) * w / nwin
            for sy in (-1, 1):
                if f == 0 and sy == -1 and i == nwin // 2: continue
                window(x, sy * d / 2, zc, (0, sy), M, shutter=shutter, open_=0.5 + 0.4 * ((i + f + seed) % 2))
        # una finestra sui lati corti
        for sx in (-1, 1): window(sx * w / 2, 0, zc, (sx, 0), M, shutter=shutter)
    door(-w / 2 + (nwin // 2 + 0.5) * w / nwin, -d / 2, (0, -1), M, arch=(seed % 2 == 1))
    if stairs and floors >= 2:
        # scala esterna in pietra fino a una porta al primo piano
        for k in range(10):
            s = box('gradino', (0.9, 1.0, 0.3 * (k + 1)), (w / 2 - 0.6 - k * 0.32, d / 2 + 0.55, 0.15 * (k + 1)), M['stone']); uv_world(s, 2.0)
        door(w / 2 - 0.6 - 10 * 0.32 - 0.3, d / 2, (0, 1), M, dh=2.0)
        p = box('pianerottolo', (1.3, 1.0, 0.25), (w / 2 - 0.6 - 10 * 0.32 - 0.3, d / 2 + 0.55, fh + 0.05), M['stone']); uv_world(p, 2.0)
    if balcony and floors >= 2:
        bx = -w / 4
        s = box('balcone', (1.8, 0.9, 0.15), (bx, -d / 2 - 0.45, fh + 0.05), M['stone']); uv_world(s, 2.0)
        for k in range(10): cyl('ringhiera', 0.02, 0.95, (bx - 0.85 + k * 0.19, -d / 2 - 0.85, fh + 0.6), M['iron'], 6)
        box('corrimano', (1.8, 0.05, 0.05), (bx, -d / 2 - 0.85, fh + 1.08), M['iron'])
    # vasi di fiori sui davanzali? semplici cubetti verdi
    return finish(name)

def chiesa(name):
    reset(); M = mats()
    w, d, h = 13.0, 7.0, 7.5; rise = 2.4
    wl = walls('navata', w, d, h, rise, M['stone']); uv_world(wl, 2.0)
    gable_roof('tetto', w, d, h, rise, 0.4, M)
    # abside semicircolare sul retro
    ab = cyl('abside', d * 0.38, h * 0.8, (w / 2, 0, h * 0.4), M['stone'], 20); uv_world(ab, 2.0)
    cone = bpy.data.objects.new  # placeholder
    bm = bmesh.new(); bmesh.ops.create_cone(bm, cap_ends=True, segments=20, radius1=d * 0.42, radius2=0.1, depth=1.4)
    bmesh.ops.translate(bm, vec=Vector((w / 2, 0, h * 0.8 + 0.7)), verts=bm.verts); r = obj_from_bm(bm, 'tetto_abside', M['roof']); uv_roof(r)
    # facciata: portale ad arco, rosone, campanile a vela? -> campanile a torre
    door(-w / 2, 0, (-1, 0), M, dw=1.6, dh=3.0, arch=True)
    ro = cyl('rosone', 0.75, 0.2, (-w / 2 - 0.02, 0, h + 0.4), M['stone'], 24, Matrix.Rotation(math.pi / 2, 3, 'Y')); uv_world(ro, 1.0)
    cyl('rosone_vetro', 0.6, 0.24, (-w / 2 - 0.03, 0, h + 0.4), M['glass'], 24, Matrix.Rotation(math.pi / 2, 3, 'Y'))
    for i in range(3):
        for sy in (-1, 1): window(-w / 2 + 3 + i * 3.2, sy * d / 2, 4.2, (0, sy), M, ww=0.7, wh=2.0, shutter='shutter2', open_=0.0)
    # gradini davanti al portale
    for k in range(3):
        s = box('gradino', (1.2 - k * 0.35, 3.6 - k * 0.4, 0.18 * (k + 1)), (-w / 2 - 0.6 + k * 0.17, 0, 0.09 * (k + 1)), M['stone']); uv_world(s, 2.0)
    # campanile
    tw, th = 3.0, 16.0; tx, ty = w / 2 - 2.2, -d / 2 - tw / 2 + 0.4
    t = box('campanile', (tw, tw, th), (tx, ty, th / 2), M['stone']); uv_world(t, 2.0)
    for ax, ay in ((1, 0), (-1, 0), (0, 1), (0, -1)):
        c = box('cella', (tw * 0.9 if ay else 1.2, tw * 0.9 if ax else 1.2, 2.2), (tx + ax * tw / 2, ty + ay * tw / 2, th - 2.0), M['stone'])
        cut(t, c)
    uv_world(t, 2.0)
    box('campana', (0.9, 0.9, 1.0), (tx, ty, th - 2.1), M['bronze'])
    cor = box('cornice', (tw + 0.3, tw + 0.3, 0.3), (tx, ty, th), M['stone']); uv_world(cor, 2.0)
    bm = bmesh.new(); bmesh.ops.create_cone(bm, cap_ends=True, segments=4, radius1=tw * 0.82, radius2=0.05, depth=3.0)
    bmesh.ops.rotate(bm, cent=Vector((0, 0, 0)), matrix=Matrix.Rotation(math.pi / 4, 3, 'Z'), verts=bm.verts)
    bmesh.ops.translate(bm, vec=Vector((tx, ty, th + 1.65)), verts=bm.verts); p = obj_from_bm(bm, 'cuspide', M['roof']); uv_roof(p)
    box('croce_v', (0.12, 0.12, 1.6), (tx, ty, th + 3.9), M['iron'])
    box('croce_h', (0.12, 0.9, 0.12), (tx, ty, th + 4.2), M['iron'])
    return finish(name)

# ---------- oggetti di bordo pista ----------
def balla(name):
    reset(); M = mats(); straw = tex_mat('paglia', 'straw.jpg', None, 1.0, color=(1.0, 0.88, 0.6))
    b = box('balla', (1.0, 0.45, 0.4), (0, 0, 0.2), straw)
    b.name = 'balla'
    bev = b.modifiers.new('smusso', 'BEVEL'); bev.width = 0.05; bev.segments = 2
    bpy.context.view_layer.objects.active = b; bpy.ops.object.modifier_apply(modifier=bev.name); uv_world(b, 0.3)
    for x in (-0.25, 0.25): box('spago', (0.03, 0.47, 0.42), (x, 0, 0.2), tex_mat('spago', None, None, 0.9, color=(0.55, 0.42, 0.25)))
    return finish(name)

def gomme(name, red=False):
    reset(); M = mats()
    blk = tex_mat('gomma', None, None, 0.85, color=(0.03, 0.03, 0.03)); rd = tex_mat('gomma_rossa', None, None, 0.6, color=(0.7, 0.05, 0.05)); wh = tex_mat('gomma_bianca', None, None, 0.6, color=(0.9, 0.9, 0.9))
    for (x, y, n) in ((0, 0, 4), (0.62, 0, 3), (0.31, 0.55, 3)):
        for k in range(n):
            bm = bmesh.new(); bmesh.ops.create_cone(bm, cap_ends=False, segments=16, radius1=0.3, radius2=0.3, depth=0.2)
            o = obj_from_bm(bm, 'g', (rd if k % 2 else wh) if red else blk)
            o.location = (x, y, 0.1 + k * 0.2)
            m = o.modifiers.new('sol', 'SOLIDIFY'); m.thickness = 0.12
            bpy.context.view_layer.objects.active = o; bpy.ops.object.modifier_apply(modifier=m.name)
    return finish(name)

# ---------- alberi ----------
def blob(name, r, loc, mat, rnd, sub=2, squash=(1, 1, 1), noise=0.25):
    bm = bmesh.new(); bmesh.ops.create_icosphere(bm, subdivisions=sub, radius=r)
    for v in bm.verts:
        k = 1 + (rnd.random() - 0.5) * 2 * noise
        v.co = Vector((v.co.x * k * squash[0], v.co.y * k * squash[1], v.co.z * k * squash[2]))
    bmesh.ops.translate(bm, vec=Vector(loc), verts=bm.verts)
    return obj_from_bm(bm, name, mat)

def trunk(name, pts, r0, r1, mat, seg=7):
    """tronco piegato: cilindri da un punto all'altro, sempre più sottili"""
    objs = []
    for i in range(len(pts) - 1):
        a, b = Vector(pts[i]), Vector(pts[i + 1]); d = b - a; L = d.length
        t0, t1 = i / (len(pts) - 1), (i + 1) / (len(pts) - 1)
        bm = bmesh.new(); bmesh.ops.create_cone(bm, cap_ends=True, segments=seg, radius1=r0 + (r1 - r0) * t0, radius2=r0 + (r1 - r0) * t1, depth=L * 1.04)
        q = Vector((0, 0, 1)).rotation_difference(d.normalized())
        bmesh.ops.rotate(bm, cent=Vector((0, 0, 0)), matrix=q.to_matrix(), verts=bm.verts)
        bmesh.ops.translate(bm, vec=(a + b) / 2, verts=bm.verts)
        objs.append(obj_from_bm(bm, name, mat))
    return objs

def leaf_card_mat(kind):
    name = 'fogliame_' + kind
    if name in _mats: return _mats[name]
    m = bpy.data.materials.new(name); m.use_nodes = True; nt = m.node_tree; b = nt.nodes['Principled BSDF']
    t = nt.nodes.new('ShaderNodeTexImage'); t.image = bpy.data.images.load(os.path.join(ASSETS, 'foglie_%s.png' % kind))
    nt.links.new(t.outputs['Color'], b.inputs['Base Color']); nt.links.new(t.outputs['Alpha'], b.inputs['Alpha'])
    b.inputs['Roughness'].default_value = 0.8
    try: m.surface_render_method = 'DITHERED'
    except Exception: pass
    _mats[name] = m; return m

def cards(name, R, loc, mat, rnd, flat=1.0):
    """ciuffo di foglie: tre piani incrociati e uno orizzontale con la texture a buchi"""
    bm = bmesh.new(); uv = bm.loops.layers.uv.verify()
    base = rnd.random() * math.pi
    rots = [Matrix.Rotation(base + k * math.pi / 3, 3, 'Z') @ Matrix.Rotation(rnd.uniform(-0.4, 0.4), 3, 'X') for k in range(3)] + [Matrix.Rotation(math.pi / 2, 3, 'X')]
    for k, rm in enumerate(rots):
        sz = (R, R * (flat if k < 3 else 1))
        vs = [bm.verts.new(rm @ Vector((x * sz[0], 0, z * sz[1]))) for x, z in ((-1, -1), (1, -1), (1, 1), (-1, 1))]
        f = bm.faces.new(vs)
        for l, (u, v) in zip(f.loops, ((0, 0), (1, 0), (1, 1), (0, 1))): l[uv].uv = (u, v)
    bmesh.ops.translate(bm, vec=Vector(loc), verts=bm.verts)
    return obj_from_bm(bm, name, mat)

def leaf_mats(kind):
    if kind == 'cipresso': cols = [(0.08, 0.17, 0.08), (0.11, 0.22, 0.1), (0.14, 0.27, 0.12)]
    elif kind == 'ulivo': cols = [(0.25, 0.3, 0.17), (0.33, 0.38, 0.22), (0.42, 0.46, 0.3)]
    else: cols = [(0.1, 0.22, 0.09), (0.15, 0.3, 0.12), (0.2, 0.36, 0.15)]
    return [tex_mat('foglia_%s_%d' % (kind, i), None, None, 0.85, color=c) for i, c in enumerate(cols)]

def cipresso(name, seed):
    reset(); r = random.Random(seed); bark = tex_mat('corteccia', 'wood.jpg', 'wood_n.jpg', 0.9, color=(0.45, 0.33, 0.25)); L = leaf_mats('cipresso')
    H = r.uniform(10, 15); R = H * r.uniform(0.09, 0.12); C = leaf_card_mat('cipresso')
    trunk('tronco', [(0, 0, 0), (0, 0, 1.6)], 0.28, 0.22, bark)
    n = 46
    for i in range(n):
        t = i / (n - 1); z = 1.0 + t * (H - 1.4)
        prof = math.sin(math.pi * min(1, 0.15 + t * 0.95)) ** 0.8 * (1 - 0.6 * t)     # fuso: largo in basso, a punta in alto
        a = r.random() * 6.28; d = R * prof * 0.55
        rr = max(0.3, R * prof * r.uniform(0.75, 1.0))
        cards('foglie', rr, (math.cos(a) * d, math.sin(a) * d, z), C, r, 1.5)
        if i % 3 == 0: blob('anima', rr * 0.55, (math.cos(a) * d * 0.5, math.sin(a) * d * 0.5, z), L[0], r, 1, (1, 1, 1.6), 0.2)
    return finish(name)

def ulivo(name, seed):
    reset(); r = random.Random(seed); bark = tex_mat('corteccia', 'wood.jpg', 'wood_n.jpg', 0.9, color=(0.55, 0.48, 0.4)); L = leaf_mats('ulivo'); C = leaf_card_mat('ulivo')
    pts = [(0, 0, 0)]; x = y = 0
    for k in range(4):
        x += r.uniform(-0.35, 0.35); y += r.uniform(-0.35, 0.35); pts.append((x, y, 0.55 * (k + 1)))
    trunk('tronco', pts, 0.34, 0.2, bark)
    top = Vector(pts[-1])
    for b in range(4):
        a = b * 1.57 + r.uniform(-0.4, 0.4); e = top + Vector((math.cos(a) * 1.3, math.sin(a) * 1.3, r.uniform(0.5, 1.0)))
        trunk('ramo', [tuple(top), tuple(e)], 0.16, 0.07, bark, 5)
        for k in range(7):
            c = e + Vector((r.uniform(-0.9, 0.9), r.uniform(-0.9, 0.9), r.uniform(-0.3, 0.6)))
            cards('foglie', r.uniform(0.7, 1.0), tuple(c), C, r, 0.8)
            if k % 3 == 0: blob('anima', 0.4, tuple(c), L[0], r, 1, (1, 1, 0.7), 0.2)
    return finish(name)

def pino(name, seed):
    reset(); r = random.Random(seed); bark = tex_mat('corteccia', 'wood.jpg', 'wood_n.jpg', 0.9, color=(0.5, 0.35, 0.25)); L = leaf_mats('pino'); C = leaf_card_mat('pino')
    H = r.uniform(10, 14); lean = r.uniform(-0.8, 0.8)
    pts = [(lean * (k / 4) ** 2, 0, H * 0.8 * k / 4) for k in range(5)]
    trunk('tronco', pts, 0.35, 0.18, bark)
    top = Vector(pts[-1])
    for b in range(5):
        a = b * 1.256 + r.uniform(-0.3, 0.3); e = top + Vector((math.cos(a) * 2.2, math.sin(a) * 2.2, r.uniform(0.6, 1.4)))
        trunk('ramo', [tuple(top), tuple(e)], 0.14, 0.06, bark, 5)
    for k in range(34):
        a = r.random() * 6.28; d = r.uniform(0, 3.6)
        c = top + Vector((math.cos(a) * d, math.sin(a) * d, 1.3 + r.uniform(-0.3, 0.5) - d * 0.12))
        cards('foglie', r.uniform(1.1, 1.6), tuple(c), C, r, 0.5)
        if k % 3 == 0: blob('anima', 0.7, tuple(c), L[0], r, 1, (1, 1, 0.4), 0.2)
    return finish(name)

import random
def casa_var(name, seed):
    r = random.Random(seed)
    floors = r.choice([1, 2, 2, 2, 3])
    w = r.uniform(5.5, 9.5) if floors < 3 else r.uniform(5.0, 6.5)
    d = r.uniform(4.8, 6.5)
    wall = r.choice(['plaster', 'plaster', 'plaster2', 'plaster3', 'stone', 'stone'])
    return casa(name, w, d, floors, wall, r.uniform(0.45, 0.7), stairs=floors >= 2 and r.random() < 0.45,
                balcony=floors >= 2 and r.random() < 0.5, shutter=r.choice(['shutter', 'shutter', 'shutter2']), seed=seed)

if __name__ == '__main__':
    which = argv[2] if len(argv) > 2 else 'tutto'
    if which in ('tutto', 'case'):
        n = int(argv[3]) if len(argv) > 3 else 12
        for i in range(n): casa_var('casa_%02d' % (i + 1), 100 + i)
    if which in ('tutto', 'chiesa'): chiesa('chiesa_01')
    if which in ('tutto', 'alberi'):
        for i in range(3): cipresso('cipresso_%02d' % (i + 1), 200 + i)
        for i in range(3): ulivo('ulivo_%02d' % (i + 1), 300 + i)
        for i in range(2): pino('pino_%02d' % (i + 1), 400 + i)
    if which in ('tutto', 'oggetti'):
        balla('balla'); gomme('gomme'); gomme('gomme_bianco_rosse', red=True)

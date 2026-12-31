# -*- coding: utf-8 -*-
"""Archivio delle piste: una pagina per ogni pista del gioco pubblicato, nelle tre lingue.

I dati stanno in piste.json (forme copiate dal gioco: pezzi veri da 34,5 cm e curve da 30 gradi
con raggio 30 e 50 cm; per le città, la mezzeria delle vie vere). Qui si calcolano lunghezza,
ingombro, curve e una difficoltà stimata dalla forma, si disegna la mappa e si scrivono le pagine.
Lo chiama build.py:  piste.genera(modulo_build)
"""
import html
import json
import math
import os
import re

QUI = os.path.dirname(os.path.abspath(__file__))
DATI = json.load(open(os.path.join(QUI, "piste.json"), encoding="utf-8"))
LINGUE = ["it", "en", "de"]
CARTELLA = {"it": "piste", "en": "tracks", "de": "strecken"}
FILE = {"it": "pista-slot-car-{}", "en": "{}-slot-car-track", "de": "slotcar-strecke-{}"}
# reindirizzamento dai primi indirizzi (senza la parola cercata), usati per poche ore il 27/12/2026
VECCHI = {"it": r"RewriteRule ^(?!index\.html$)(?!pista-slot-car-)([a-z0-9-]+)\.html$ /it/piste/pista-slot-car-$1.html [R=301,L]",
          "en": r"RewriteRule ^(?!index\.html$)([a-z0-9-]+)(?<!-slot-car-track)\.html$ /en/tracks/$1-slot-car-track.html [R=301,L]",
          "de": r"RewriteRule ^(?!index\.html$)(?!slotcar-strecke-)([a-z0-9-]+)\.html$ /de/strecken/slotcar-strecke-$1.html [R=301,L]"}
# Dalla versione 0.52 il gioco ha solo le città: le piste a pezzi restano in piste.json ma non hanno più pagine.
# Le loro pagine vecchie vanno all'elenco con un 301 (vedi tolte()).
SOLO_CITTA = True
APERTE = ("pisa", "roma-san-pietro")  # dalla 0.81: nel browser le altre città si aprono con l'iscrizione; dalla 0.87 anche una alla volta, con un parere
RETT, R1, R2, A30, LARGA = 0.345, 0.30, 0.50, math.pi / 6, 0.198


def slug(s):
    s = s.lower().replace("'", "").replace("’", "")
    for a, b in (("ä", "ae"), ("ö", "oe"), ("ü", "ue"), ("ß", "ss"), ("à", "a"), ("è", "e"), ("é", "e"), ("ì", "i"), ("ò", "o"), ("ù", "u")):
        s = s.replace(a, b)
    return re.sub(r"[^a-z0-9]+", "-", s).strip("-")


def tolte(lg):
    """Regola 301 per le pagine delle piste tolte dal gioco: sia l'indirizzo corto sia quello con la parola cercata."""
    if not SOLO_CITTA:
        return ""
    i = LINGUE.index(lg)
    nomi = "|".join(sorted({slug(p["nomi"][i].replace(" - ", " ")) for p in DATI["pezzi"]}))
    modello = {"it": r"^(pista-slot-car-)?({})\.html$", "en": r"^({})(-slot-car-track)?\.html$", "de": r"^(slotcar-strecke-)?({})\.html$"}[lg]
    return "RewriteRule " + modello.format(nomi) + f" /{lg}/{CARTELLA[lg]}/ [R=301,L]\n"


def num(x, lg, dec=1):
    s = f"{x:.{dec}f}"
    return s if lg == "en" else s.replace(".", ",")


# ---------- geometria delle piste a pezzi (come SlotTrack.Step nel gioco) ----------
def percorri(seq):
    """Ritorna i tratti [(tipo, x0, z0, x1, z1, raggio, verso)] e le misure."""
    x = z = 0.0
    h = 0
    tratti = []
    for p in seq:
        a0 = h * A30
        if p in "LRlr":
            s = 1 if p in "Rr" else -1
            R = R1 if p in "LR" else R2
            cx, cz = x - math.sin(a0) * R * s, z + math.cos(a0) * R * s
            a1 = a0 + s * A30
            nx, nz = cx + math.sin(a1) * R * s, cz - math.cos(a1) * R * s
            tratti.append((p, x, z, nx, nz, R, s))
            x, z, h = nx, nz, (h + s) % 12
        else:
            nx, nz = x + math.cos(a0) * RETT, z + math.sin(a0) * RETT
            tratti.append((p, x, z, nx, nz, 0, 0))
            x, z = nx, nz
    return tratti


def misure_pezzi(seq):
    t = percorri(seq)
    n = len(seq)
    lung = sum(RETT if p not in "LRlr" else A30 * (R1 if p in "LR" else R2) for p in seq)
    strette = sum(1 for p in seq if p in "LR")
    larghe = sum(1 for p in seq if p in "lr")
    # rettilineo più lungo, contando che la pista è chiusa
    doppio = seq + seq
    dritto = mass = 0
    for p in doppio:
        dritto = dritto + 1 if p not in "LRlr" else 0
        mass = max(mass, min(dritto, n))
    # cambi di direzione (esse) e tornanti (almeno 150 gradi nello stesso verso)
    versi = [(1 if p in "Rr" else -1) for p in seq if p in "LRlr"]
    cambi = sum(1 for k in range(len(versi)) if versi[k] != versi[k - 1])
    tornanti = 0
    giro = 0
    verso = 0
    for p in doppio:
        if p in "LRlr":
            s = 1 if p in "Rr" else -1
            giro = giro + 1 if s == verso else 1
            verso = s
        else:
            if giro >= 5:
                tornanti += 1
            giro = 0
            verso = 0
    tornanti = (tornanti + 1) // 2
    xs = [q for a in t for q in (a[1], a[3])]
    zs = [q for a in t for q in (a[2], a[4])]
    return {"lunghezza": lung, "pezzi": n, "strette": strette, "larghe": larghe, "rettilineo": mass * RETT, "cambi": cambi,
            "tornanti": tornanti, "scambi": seq.count("X"), "ingombro": (max(xs) - min(xs) + LARGA + 0.1, max(zs) - min(zs) + LARGA + 0.1), "tratti": t}


def mappa_pezzi(t, classe="mappa"):
    t = [(a[0], a[1], -a[2], a[3], -a[4], a[5], -a[6]) for a in t]
    xs = [q for a in t for q in (a[1], a[3])]
    zs = [q for a in t for q in (a[2], a[4])]
    m = 0.22
    x0, z0, w, h = min(xs) - m, min(zs) - m, max(xs) - min(xs) + 2 * m, max(zs) - min(zs) + 2 * m
    d = f"M{t[0][1]:.3f} {t[0][2]:.3f}"
    for p, _, _, nx, nz, R, s in t:
        d += f"A{R:g} {R:g} 0 0 {1 if s > 0 else 0} {nx:.3f} {nz:.3f}" if R else f"L{nx:.3f} {nz:.3f}"
    d += "Z"
    return svg(x0, z0, w, h, d, t[0][1], t[0][2], 0.0, classe, 1.0)


def mappa_punti(p, classe="mappa"):
    xs, zs = p[0::2], [-v for v in p[1::2]]
    m = 0.7
    x0, z0, w, h = min(xs) - m, min(zs) - m, max(xs) - min(xs) + 2 * m, max(zs) - min(zs) + 2 * m
    d = "M" + "L".join(f"{xs[k]:.2f} {zs[k]:.2f}" for k in range(len(xs))) + "Z"
    ang = math.degrees(math.atan2(zs[1] - zs[0], xs[1] - xs[0]))
    return svg(x0, z0, w, h, d, xs[0], zs[0], ang, classe, 3.2)


def svg(x0, z0, w, h, d, px, pz, ang, classe, k):
    """Pista in pianta: asfalto, due corsie, linea di partenza. k = quanto ingrossare il tratto (le città sono lunghe)."""
    L = LARGA * k
    return (f'<svg class="{classe}" viewBox="{x0:.2f} {z0:.2f} {w:.2f} {h:.2f}" role="img" aria-hidden="true" preserveAspectRatio="xMidYMid meet">'
            f'<path d="{d}" fill="none" stroke="#3a4048" stroke-width="{L * 1.18:.3f}" stroke-linejoin="round"/>'
            f'<path d="{d}" fill="none" stroke="#23272d" stroke-width="{L:.3f}" stroke-linejoin="round"/>'
            f'<path d="{d}" fill="none" stroke="#ff6a2b" stroke-width="{L * 0.09:.3f}" stroke-linejoin="round" transform="translate(0 0)" stroke-dasharray="{L * 0.5:.3f} {L * 0.35:.3f}" opacity=".9"/>'
            f'<g transform="translate({px:.3f} {pz:.3f}) rotate({ang:.1f})"><rect x="{-L * 0.12:.3f}" y="{-L * 0.62:.3f}" width="{L * 0.24:.3f}" height="{L * 1.24:.3f}" fill="#fff"/>'
            f'<rect x="{-L * 0.12:.3f}" y="{-L * 0.62:.3f}" width="{L * 0.12:.3f}" height="{L * 0.31:.3f}" fill="#e53935"/><rect x="0" y="{-L * 0.31:.3f}" width="{L * 0.12:.3f}" height="{L * 0.31:.3f}" fill="#e53935"/>'
            f'<rect x="{-L * 0.12:.3f}" y="0" width="{L * 0.12:.3f}" height="{L * 0.31:.3f}" fill="#e53935"/><rect x="0" y="{L * 0.31:.3f}" width="{L * 0.12:.3f}" height="{L * 0.31:.3f}" fill="#e53935"/></g></svg>')


# ---------- testi ----------
TX = {
    "sezione": ("Piste", "Tracks", "Strecken"),
    "titolo_elenco": ("Le piste di Italy Slot Car: mappe, lunghezze e difficoltà", "Italy Slot Car tracks: maps, lengths and difficulty", "Die Strecken von Italy Slot Car: Pläne, Längen und Schwierigkeit"),
    "descr_elenco": ("Le {n} piste di Italy Slot Car: città italiane vere in scala 1:32, da Verona a Noto. Mappa del giro, lunghezza e difficoltà di ognuna.",
                     "The {n} Italy Slot Car tracks: real Italian cities at 1:32 scale, from Verona to Noto. Lap map, length and difficulty for each one.",
                     "Die {n} Strecken von Italy Slot Car: echte italienische Städte im Maßstab 1:32, von Verona bis Noto. Plan, Länge und Schwierigkeit jeder Runde."),
    "h1_elenco": ("Tutte le piste", "All the tracks", "Alle Strecken"),
    "intro_elenco": ("Qui trovi le {n} piste che sono nel gioco oggi, ognuna con la sua mappa. Sono tutte città italiane vere: le corsie seguono le strade reali, in scala 1:32. Dalla versione 0.52 il gioco corre solo nelle città.",
                     "Here are the {n} tracks in the game today, each with its map. They are all real Italian cities: the lanes follow the actual streets, at 1:32 scale. Since version 0.52 the game races in the cities only.",
                     "Hier findest du die {n} Strecken, die heute im Spiel sind, jede mit ihrem Plan. Alle sind echte italienische Städte: Die Spuren folgen den wirklichen Straßen, im Maßstab 1:32. Seit Version 0.52 fährt das Spiel nur noch in den Städten."),
    "g_citta": ("Città vere", "Real cities", "Echte Städte"),
    "g_citta_d": ("La pista è la strada vera della città, in scala 1:32.", "The track is the town's road, at 1:32 scale.", "Die Bahn ist die Straße des Ortes, im Maßstab 1:32."),
    "g_mondo": ("Piste del mondo", "World tracks", "Strecken der Welt"),
    "g_mondo_d": ("Ventiquattro tracciati, ognuno con il nome di un paese.", "Twenty-four layouts, each named after a country.", "Vierundzwanzig Kurse, jeder mit dem Namen eines Landes."),
    "g_base": ("Piste scuola", "School tracks", "Schulstrecken"),
    "g_base_d": ("Le prime cinque: ognuna insegna una cosa sola.", "The first five: each one teaches a single thing.", "Die ersten fünf: Jede lehrt genau eine Sache."),
    "lunghezza": ("Lunghezza", "Length", "Länge"),
    "difficolta": ("Difficoltà", "Difficulty", "Schwierigkeit"),
    "diff": (["Facile", "Media", "Difficile"], ["Easy", "Medium", "Hard"], ["Leicht", "Mittel", "Schwer"]),
    "spazio": ("Spazio sul tavolo", "Table space", "Platz auf dem Tisch"),
    "rettilineo": ("Rettilineo più lungo", "Longest straight", "Längste Gerade"),
    "curve": ("Pezzi di curva", "Curve pieces", "Kurventeile"),
    "curve_v": ("{s} stretti, {l} larghi", "{s} tight, {l} wide", "{s} eng, {l} weit"),
    "pezzi": ("Pezzi di pista", "Track pieces", "Bahnteile"),
    "vero": ("Nella realtà", "In real life", "In Wirklichkeit"),
    "scala": ("In scala 1:32", "At 1:32 scale", "Im Maßstab 1:32"),
    "gioca": ("Gioca questa pista", "Play this track", "Diese Strecke spielen"),
    "gioca_nota": ("Si apre il gioco nel browser: scegli {nome} dall'elenco delle piste.", "The game opens in your browser: pick {nome} from the track list.", "Das Spiel öffnet sich im Browser: Wähle {nome} in der Streckenliste."),
    "iscr_no": ("Questa città è aperta a tutti: si gioca senza iscriversi.", "This city is open to everyone: no sign-up needed.", "Diese Stadt ist für alle offen: ohne Anmeldung."),
    "iscr_si": ("Nel browser questa città si apre in due modi, gratis. Ti iscrivi con un soprannome e un'email da confermare, oppure con Google, e apri tutte le città. Oppure corri in una città già aperta, lasci un parere e scegli questa. Pisa e Roma San Pietro sono aperte a tutti.",
                "In the browser there are two free ways to open this city. Sign up with a nickname and an email to confirm, or with Google, and every city opens. Or race in a city that is already open, leave your opinion and pick this one. Pisa and Rome St Peter's are open to everyone.",
                "Im Browser öffnest du diese Stadt auf zwei Wegen, beide kostenlos. Du meldest dich mit Spitzname und E-Mail zum Bestätigen oder mit Google an und öffnest alle Städte. Oder du fährst in einer offenen Stadt, gibst deine Meinung ab und wählst diese hier. Pisa und Rom Petersplatz sind für alle offen."),
    "gioca_nota_c": ("Il gioco si apre nel browser direttamente a {nome}.", "The game opens in your browser straight in {nome}.", "Das Spiel öffnet sich im Browser direkt in {nome}."),
    "tutte": ("Tutte le piste", "All tracks", "Alle Strecken"),
    "prec": ("Pista precedente", "Previous track", "Vorherige Strecke"),
    "succ": ("Pista successiva", "Next track", "Nächste Strecke"),
    "numero": ("Pista {k} di {n}", "Track {k} of {n}", "Strecke {k} von {n}"),
    "home": ("Inizio", "Home", "Start"),
    "com_t": ("Com'è fatta", "The layout", "Der Aufbau"),
    "guida_t": ("Come affrontarla", "How to drive it", "So fährst du sie"),
    "stima": ("La difficoltà è stimata dalla forma: quante curve strette, quanti cambi di direzione, quanto è lungo il giro.",
              "Difficulty is estimated from the shape: how many tight corners, how many changes of direction, how long the lap is.",
              "Die Schwierigkeit ist aus der Form geschätzt: wie viele enge Kurven, wie viele Richtungswechsel, wie lang die Runde ist."),
    "stima_c": ("La difficoltà delle città è una nostra valutazione: vie strette e giro lungo.", "The difficulty of the cities is our own judgement: narrow streets and a long lap.", "Die Schwierigkeit der Städte ist unsere Einschätzung: enge Straßen und eine lange Runde."),
    "titolo_pista": ("Pista slot car {nome}: mappa, lunghezza e difficoltà", "{nome} slot car track: map, length and difficulty", "Slotcar-Strecke {nome}: Plan, Länge und Schwierigkeit"),
    "descr_pista": ("La pista {nome} di Italy Slot Car: {m} metri in scala 1:32, difficoltà {d}. Mappa del tracciato, curve, rettilineo più lungo e come guidarla.",
                    "The {nome} track in Italy Slot Car: {m} metres at 1:32 scale, difficulty {d}. Layout map, corners, longest straight and how to drive it.",
                    "Die Strecke {nome} in Italy Slot Car: {m} Meter im Maßstab 1:32, Schwierigkeit {d}. Streckenplan, Kurven, längste Gerade und Fahrtipps."),
    "descr_citta": ("La pista di {nome} in Italy Slot Car: {v} metri di strade vere, {m} in scala 1:32. Mappa del giro, le vie che percorre e come guidarla.",
                    "The {nome} track in Italy Slot Car: {v} metres of real streets, {m} at 1:32 scale. Lap map, the streets it follows and how to drive it.",
                    "Die Strecke {nome} in Italy Slot Car: {v} Meter echte Straßen, {m} im Maßstab 1:32. Streckenplan, die Straßen der Runde und Fahrtipps."),
    "classifica": ("Classifica di questa pista", "Leaderboard for this track", "Bestenliste dieser Strecke"),
    "sfida": ("Sfida della settimana", "Weekly challenge", "Challenge der Woche"),
    "alt_foto": ("{nome}: sagoma di cartone da una foto vera", "{nome}: cardboard cut-out made from a real photo", "{nome}: Pappfigur aus einem echten Foto"),
    "alt_foto_g": ("{nome} nel gioco", "{nome} in the game", "{nome} im Spiel"),
    "foto_di": ("Foto di", "Photo by", "Foto von"),
    "foto_nota": ("Le sagome delle città sono foto di Wikimedia Commons, ritagliate e ritoccate da noi nello stile del gioco e riusabili con la stessa licenza.",
                  "The city cut-outs are photos from Wikimedia Commons, cut out and retouched by us in the style of the game and reusable under the same licence.",
                  "Die Stadtfiguren sind Fotos von Wikimedia Commons, von uns ausgeschnitten und im Stil des Spiels bearbeitet und unter derselben Lizenz weiterverwendbar."),
    "foto_mod": ("ritagliata e ritoccata", "cut out and retouched", "ausgeschnitten und bearbeitet"),
    "alt_mappa": ("Mappa della pista {nome}", "Map of the {nome} track", "Plan der Strecke {nome}"),
}
ARTICOLI = {  # collegamenti agli articoli già online
    "curve": ("/it/articoli/come-guidare-slot-car-in-curva/", "/en/articles/how-to-drive-slot-car-through-corners/", "/de/artikel/slotcar-kurven-fahren/"),
    "nos": ("/it/articoli/nos-derapata-come-funziona/", "/en/articles/drift-nos-how-it-works/", "/de/artikel/nos-drift-so-funktioniert-es/"),
    "sestri": ("/it/articoli/sestri-levante-ricostruita-in-scala/", "/en/articles/sestri-levante-rebuilt-at-1-32-scale/", "/de/artikel/sestri-levante-nachgebaut-im-massstab/"),
    "pisa": ("/it/articoli/pista-slot-car-pisa/", "/en/articles/pisa-slot-car-track/", "/de/artikel/pisa-slotcar-strecke/"),
    "comandi": ("/it/articoli/comandi-tastiera-pista-tascabile/", "/en/articles/pocket-track-controls-keyboard/", "/de/artikel/taschenbahn-steuerung-tastatur/"),
}


# il giro delle città nuove, via per via (dalle schede del gioco)
GIRI = {
    "Verona": ("il Listone di Piazza Bra, il giro dell'Arena, Palazzo Barbieri, la Cittadella, corso Porta Nuova e il rientro dai Portoni della Bra",
               "the Listone in Piazza Bra, around the Arena, Palazzo Barbieri, the Cittadella, Corso Porta Nuova and back in through the Portoni della Bra",
               "der Listone an der Piazza Bra, rund um die Arena, Palazzo Barbieri, die Cittadella, Corso Porta Nuova und zurück durch die Portoni della Bra"),
    "Roma": ("Piazza Navona da Sant'Agnese alla Fontana del Nettuno, via Agonale, le Cinque Lune, San Luigi dei Francesi, dietro Palazzo Madama, la Sapienza e la corsia Agonale",
             "Piazza Navona from Sant'Agnese to the Fountain of Neptune, Via Agonale, Cinque Lune, San Luigi dei Francesi, behind Palazzo Madama, the Sapienza and the Corsia Agonale",
             "Piazza Navona von Sant'Agnese bis zum Neptunbrunnen, Via Agonale, Cinque Lune, San Luigi dei Francesi, hinter dem Palazzo Madama, die Sapienza und die Corsia Agonale"),
    "Bologna": ("Piazza Maggiore davanti a San Petronio, la Fontana del Nettuno, via Rizzoli, le Due Torri, la Mercanzia, via Castiglione, via Farini, piazza Galvani e l'Archiginnasio",
                "Piazza Maggiore in front of San Petronio, the Fountain of Neptune, Via Rizzoli, the Two Towers, the Mercanzia, Via Castiglione, Via Farini, Piazza Galvani and the Archiginnasio",
                "Piazza Maggiore vor San Petronio, der Neptunbrunnen, Via Rizzoli, die Zwei Türme, die Mercanzia, Via Castiglione, Via Farini, Piazza Galvani und das Archiginnasio"),
    "Sirmione": ("piazza Castello sotto la Rocca Scaligera, piazza Carducci, via Vittorio Emanuele, via Piana, via Catullo, viale Gennari nel parco, il lungolago tra gli ulivi e via Dante",
                 "Piazza Castello below the Scaliger Castle, Piazza Carducci, Via Vittorio Emanuele, Via Piana, Via Catullo, Viale Gennari through the park, the lakefront among the olive trees and Via Dante",
                 "Piazza Castello unter der Scaligerburg, Piazza Carducci, Via Vittorio Emanuele, Via Piana, Via Catullo, Viale Gennari durch den Park, die Seepromenade zwischen Olivenbäumen und Via Dante"),
    "Noto": ("corso Vittorio Emanuele fra la Cattedrale e Palazzo Ducezio, San Carlo, piazza XVI Maggio con San Domenico e il teatro, via Aurelio Saffi, via Spaventa dietro Palazzo Ducezio, via Ducezio, piazza Taranto, Porta Reale, San Francesco e Santa Chiara",
             "Corso Vittorio Emanuele between the Cathedral and Palazzo Ducezio, San Carlo, Piazza XVI Maggio with San Domenico and the theatre, Via Aurelio Saffi, Via Spaventa behind Palazzo Ducezio, Via Ducezio, Piazza Taranto, Porta Reale, San Francesco and Santa Chiara",
             "Corso Vittorio Emanuele zwischen Kathedrale und Palazzo Ducezio, San Carlo, Piazza XVI Maggio mit San Domenico und dem Theater, Via Aurelio Saffi, Via Spaventa hinter dem Palazzo Ducezio, Via Ducezio, Piazza Taranto, Porta Reale, San Francesco und Santa Chiara"),
    "Assisi": ("via San Francesco, via Merry del Val davanti al prato della Basilica superiore, vicolo Santa Margherita, Porta San Giacomo, via Metastasio, piazza Aluigi, via Aluigi e il ritorno in via San Francesco",
               "Via San Francesco, Via Merry del Val along the lawn of the Upper Basilica, Vicolo Santa Margherita, Porta San Giacomo, Via Metastasio, Piazza Aluigi, Via Aluigi and back to Via San Francesco",
               "Via San Francesco, Via Merry del Val an der Wiese der Oberkirche, Vicolo Santa Margherita, Porta San Giacomo, Via Metastasio, Piazza Aluigi, Via Aluigi und zurück zur Via San Francesco"),
    "Firenze": ("piazza San Giovanni e piazza del Duomo, via dei Calzaiuoli, piazza della Signoria, via Vacchereccia, via Por Santa Maria, il lungarno degli Acciaiuoli, via dei Tornabuoni, via degli Strozzi, piazza della Repubblica e via Roma",
                "Piazza San Giovanni and Piazza del Duomo, Via dei Calzaiuoli, Piazza della Signoria, Via Vacchereccia, Via Por Santa Maria, Lungarno degli Acciaiuoli, Via dei Tornabuoni, Via degli Strozzi, Piazza della Repubblica and Via Roma",
                "Piazza San Giovanni und Piazza del Duomo, Via dei Calzaiuoli, Piazza della Signoria, Via Vacchereccia, Via Por Santa Maria, Lungarno degli Acciaiuoli, Via dei Tornabuoni, Via degli Strozzi, Piazza della Repubblica und Via Roma"),
    "Roma San Pietro": ("piazza Pio XII davanti al colonnato, via della Conciliazione, largo Giovanni XXIII verso Castel Sant'Angelo, via San Pio X, Borgo Santo Spirito e largo degli Alicorni",
                        "Piazza Pio XII in front of the colonnade, Via della Conciliazione, Largo Giovanni XXIII towards Castel Sant'Angelo, Via San Pio X, Borgo Santo Spirito and Largo degli Alicorni",
                        "Piazza Pio XII vor den Kolonnaden, Via della Conciliazione, Largo Giovanni XXIII Richtung Engelsburg, Via San Pio X, Borgo Santo Spirito und Largo degli Alicorni"),
    "Milano": ("piazza del Duomo davanti alla Galleria, via Mengoni, via Santa Margherita, piazza della Scala, via Case Rotte, largo Mattioli, via Catena, piazza Meda, via San Paolo e corso Vittorio Emanuele II",
               "Piazza del Duomo in front of the Galleria, Via Mengoni, Via Santa Margherita, Piazza della Scala, Via Case Rotte, Largo Mattioli, Via Catena, Piazza Meda, Via San Paolo and Corso Vittorio Emanuele II",
               "Piazza del Duomo vor der Galleria, Via Mengoni, Via Santa Margherita, Piazza della Scala, Via Case Rotte, Largo Mattioli, Via Catena, Piazza Meda, Via San Paolo und Corso Vittorio Emanuele II"),
    "Napoli": ("via Santa Lucia, via Partenope sul lungomare davanti a Castel dell'Ovo, la Fontana del Gigante, via Nazario Sauro e le traverse del rione Santa Lucia",
               "Via Santa Lucia, Via Partenope on the seafront facing Castel dell'Ovo, the Fontana del Gigante, Via Nazario Sauro and the side streets of the Santa Lucia district",
               "Via Santa Lucia, Via Partenope an der Uferpromenade vor dem Castel dell'Ovo, die Fontana del Gigante, Via Nazario Sauro und die Seitenstraßen des Viertels Santa Lucia"),
}


def tx(k, lg):
    return TX[k][LINGUE.index(lg)]


def com_e_fatta(p, lg):
    """Frasi sulla forma, scritte dai numeri della pista."""
    i = LINGUE.index(lg)
    n = p["nomi"][i]
    m = p["m"]
    f = []
    f.append(("{n} misura {l} metri e si monta con {p} pezzi. Sul tavolo occupa circa {a} per {b} metri.",
              "{n} is {l} metres long and is built from {p} pieces. On a table it takes about {a} by {b} metres.",
              "{n} ist {l} Meter lang und besteht aus {p} Teilen. Auf dem Tisch braucht sie etwa {a} mal {b} Meter.")[i].format(
        n=n, l=num(m["lunghezza"], lg), p=m["pezzi"], a=num(m["ingombro"][0], lg), b=num(m["ingombro"][1], lg)))
    f.append(("Ha {s} pezzi di curva stretta, con raggio di 30 cm, e {l} di curva larga, con raggio di 50 cm.",
              "It has {s} tight curve pieces, with a 30 cm radius, and {l} wide ones, with a 50 cm radius.",
              "Sie hat {s} enge Kurventeile mit 30 cm Radius und {l} weite mit 50 cm Radius.")[i].format(s=m["strette"], l=m["larghe"]))
    f.append(("Il rettilineo più lungo è di {r} metri.", "The longest straight is {r} metres.", "Die längste Gerade misst {r} Meter.")[i].format(r=num(m["rettilineo"], lg, 2)))
    if m["cambi"] >= 2:
        f.append(("La pista cambia direzione {c} volte in un giro.", "The track changes direction {c} times a lap.", "Die Bahn wechselt {c}-mal pro Runde die Richtung.")[i].format(c=m["cambi"]))
    x = m["scambi"]
    f.append((("C'è un cambio di corsia." if x == 1 else "I cambi di corsia sono {x}."), ("There is one lane change." if x == 1 else "There are {x} lane changes."),
              ("Es gibt einen Spurwechsel." if x == 1 else "Es gibt {x} Spurwechsel."))[i].format(x=x))
    return " ".join(f)


def come_guidarla(p, lg):
    i = LINGUE.index(lg)
    m = p["m"]
    c, n = ARTICOLI["curve"][i], ARTICOLI["nos"][i]
    tratto = p["tratto"]
    testi = {
        "veloce": ("È una pista veloce. Tieni il gas nel rettilineo e alzalo appena prima della curva: qui il giro si fa con [la staccata]({c}). L'uscita sul rettilineo lungo è anche il posto giusto per [spendere il NOS]({n}).",
                   "This is a fast track. Hold the throttle down the straight and lift just before the corner: here the lap is made [under braking]({c}). The exit onto the long straight is also the right place to [spend your NOS]({n}).",
                   "Das ist eine schnelle Strecke. Bleib auf der Geraden am Gas und lupfe kurz vor der Kurve: Hier entsteht die Runde [beim Anbremsen]({c}). Der Ausgang auf die lange Gerade ist auch der richtige Ort, um [das NOS einzusetzen]({n})."),
        "tecnica": ("È una pista tecnica, piena di curve strette. Non cercare la velocità: cerca di non uscire mai. Entra piano e [riapri il gas poco alla volta]({c}), una curva dopo l'altra.",
                    "This is a technical track, full of tight corners. Do not chase speed: aim never to come off. Go in slowly and [feed the power back in gradually]({c}), one corner after another.",
                    "Das ist eine technische Strecke voller enger Kurven. Jage nicht dem Tempo nach: Ziel ist, nie rauszufliegen. Fahr langsam hinein und [gib nach und nach wieder Gas]({c}), Kurve für Kurve."),
        "esse": ("Qui contano i cambi di direzione. Nelle esse alza il gas prima della prima curva, perché la seconda arriva subito. Chi [tiene l'auto composta]({c}) guadagna a ogni passaggio.",
                 "Changes of direction are what count here. In the S-bends lift before the first corner, because the second comes right away. Whoever [keeps the car settled]({c}) gains every time.",
                 "Hier zählen die Richtungswechsel. In den S-Kurven gehst du vor der ersten Kurve vom Gas, denn die zweite kommt sofort. Wer [das Auto ruhig hält]({c}), gewinnt bei jeder Durchfahrt."),
        "scorrevole": ("È una pista scorrevole, con curve larghe. Tieni il gas a metà, senza strappi: qui si impara [la costanza]({c}) più che la frenata.",
                       "This is a flowing track, with wide corners. Keep the throttle around half, with no jerks: here you learn [consistency]({c}) more than braking.",
                       "Das ist eine flüssige Strecke mit weiten Kurven. Halte das Gas etwa auf halber Stellung, ohne Rucke: Hier lernst du [Gleichmäßigkeit]({c}) mehr als das Bremsen."),
        "lunga": ("È un giro lungo: più del tempo sul singolo passaggio conta non sbagliare mai. Trova [un ritmo che riesci a tenere]({c}) e alzalo solo quando fai tre giri puliti di fila.",
                  "This is a long lap: more than the time in any one section, what counts is never making a mistake. Find [a pace you can hold]({c}) and raise it only after three clean laps in a row.",
                  "Das ist eine lange Runde: Wichtiger als die Zeit in einem Abschnitt ist, keinen Fehler zu machen. Finde [ein Tempo, das du halten kannst]({c}), und steigere es erst nach drei sauberen Runden in Folge."),
    }
    return testi[tratto][i].format(c=c, n=n)


def link_md(s):
    s = re.sub(r"\[([^\]]+)\]\(([^)]+)\)", r'<a href="\2">\1</a>', s)
    return s


def prepara():
    """Calcola misure, tratto dominante e difficoltà di tutte le piste; ritorna la lista nell'ordine del gioco."""
    piste = []
    for p in ([] if SOLO_CITTA else DATI["pezzi"]):
        m = misure_pezzi(p["seq"])
        piste.append({"nomi": p["nomi"], "gruppo": p["gruppo"], "m": m, "mappa": mappa_pezzi(m["tratti"]), "mini": mappa_pezzi(m["tratti"], "mini")})
    # difficoltà: curve strette e cambi di direzione per metro, più la lunghezza; terzili tra le piste a pezzi
    def z(vals):
        if not vals:
            return []
        med = sum(vals) / len(vals)
        sd = (sum((v - med) ** 2 for v in vals) / len(vals)) ** 0.5 or 1
        return [(v - med) / sd for v in vals]
    zs = z([p["m"]["strette"] / p["m"]["lunghezza"] for p in piste])
    zc = z([p["m"]["cambi"] / p["m"]["lunghezza"] for p in piste])
    zl = z([p["m"]["lunghezza"] for p in piste])
    zr = z([p["m"]["rettilineo"] / p["m"]["lunghezza"] ** 0.5 for p in piste])
    zw = z([p["m"]["larghe"] / max(1, p["m"]["strette"] + p["m"]["larghe"]) for p in piste])
    punti = [0.45 * zs[k] + 0.3 * zc[k] + 0.25 * zl[k] for k in range(len(piste))]
    ordinati = sorted(punti) or [0]
    t1, t2 = ordinati[len(ordinati) // 3], ordinati[2 * len(ordinati) // 3]
    for k, p in enumerate(piste):
        p["diff"] = 0 if punti[k] < t1 else 1 if punti[k] < t2 else 2
        voti = {"veloce": zr[k], "tecnica": zs[k], "esse": zc[k], "scorrevole": zw[k], "lunga": zl[k]}
        p["tratto"] = max(voti, key=voti.get)
    # le città: forma libera, misure dalla strada vera
    citta = []
    for b in DATI["borghi"]:
        e = {"diff": 2 if b["lunghezza"] > 40 else 1, "art": {"Sestri Levante": "sestri", "Pisa": "pisa"}.get(b["nomi"][0]), "luogo": b["nomi"][0] == "Sestri Levante"}
        citta.append({"nomi": b["nomi"], "gruppo": "citta", "m": {"lunghezza": b["lunghezza"]}, "veri": b["veri"], "mappa": mappa_punti(b["punti"]),
                      "mini": mappa_punti(b["punti"], "mini"), "diff": e["diff"], "art": e["art"], "luogo": e["luogo"], "foto": b.get("foto")})
    for k, p in enumerate(piste + citta):
        p["preset"] = k  # numero della pista nel gioco; dalla 0.52 ci sono solo le città, nell'ordine di piste.json
        p["chiave"] = re.sub(r"[^a-z0-9]", "-", p["nomi"][0].lower()) + "-nos"  # come Cloud.Chiave nel gioco: raccolta dei tempi
    return citta + [p for p in piste if p["gruppo"] == "mondo"] + [p for p in piste if p["gruppo"] == "base"]


GARA = {"classifiche": {"it": "classifiche", "en": "leaderboards", "de": "bestenlisten"},
        "sfida": {"it": "sfida-della-settimana", "en": "weekly-challenge", "de": "wochen-challenge"}}  # come cms/PagineGara.php


# larghezza vera delle cartoline negli elenchi
MISURE = "(max-width: 700px) 42vw, (max-width: 900px) 344px, 258px"


def foto_citta(p, nome, lg, cls="citta-foto", misure=""):
    """La sagoma di cartone della città (foto di Wikimedia Commons ritagliata e ritoccata, CC BY-SA). Pisa per ora usa una nostra immagine del gioco."""
    f = p.get("foto")
    if f:
        return f'<img class="{cls}" src="/assets/img/citta/{f["file"]}.webp?i=1" srcset="/assets/img/citta/{f["file"]}-320.webp?i=1 320w, /assets/img/citta/{f["file"]}-480.webp?i=1 480w, /assets/img/citta/{f["file"]}.webp?i=1 800w" sizes="{misure or MISURE}" alt="{tx("alt_foto", lg).format(nome=nome)}" loading="lazy" decoding="async" width="800" height="430">'
    if p["nomi"][0] == "Pisa":
        return f'<img class="{cls} piena" src="/assets/img/pisa-strada-800.webp?i=4" srcset="/assets/img/pisa-strada-320.webp?i=4 320w, /assets/img/pisa-strada-480.webp?i=4 480w, /assets/img/pisa-strada-800.webp?i=4 800w" sizes="{misure or MISURE}" alt="{tx("alt_foto_g", lg).format(nome=nome)}" loading="lazy" decoding="async" width="800" height="450">'
    return ""


def credito(f, lg):
    """Riga di credito chiesta dalla licenza: autore, licenza, fonte, e che la foto è modificata."""
    return (f'{tx("foto_di", lg)} <a href="{f["pagina"]}" rel="noopener nofollow">{html.escape(f["autore"])}</a>, '
            f'<a href="{f["url_licenza"]}" rel="noopener nofollow license">{f["licenza"]}</a>')


def crediti_citta(lg, tutte):
    i = LINGUE.index(lg)
    voci = "; ".join(f'{html.escape(p["nomi"][i])}: {credito(p["foto"], lg)[len(tx("foto_di", lg)) + 1:]}' for p in tutte if p.get("foto"))
    return f'<p class="fonti crediti-foto">{tx("foto_nota", lg)} {voci}.</p>'


def sezione_citta(B, lg):
    """Per la prima pagina: le città vere con la loro mappa, ognuna collegata alla sua scheda."""
    i = LINGUE.index(lg)
    tutte = prepara()
    carte = ""
    for p in tutte:
        if p["gruppo"] != "citta":
            continue
        file = FILE[lg].format(slug(p["nomi"][i]))
        carte += (f'<a class="pista-scheda con-foto" href="{CARTELLA[lg]}/{file}.html">{foto_citta(p, B.esc(p["nomi"][i]), lg)}<span class="pista-nome">{B.esc(p["nomi"][i])}</span>'
                  f'<span class="pista-dati"><b>{p["veri"]} m</b><i>1:32 · {num(p["m"]["lunghezza"], lg)} m</i></span></a>')
    return (f'\n<section class="sezione" id="citta"><div class="contenitore"><div class="stretto centro"><p class="occhiello">{B.esc(B.t("cit_occhiello", lg))}</p>'
            f'<h2>{B.esc(B.t("cit_titolo", lg))}</h2><p class="guida">{B.esc(B.t("cit_testo", lg))}</p></div>'
            f'<div class="piste-griglia citta-griglia">{carte}</div><p class="centro"><a class="btn btn-vuoto" href="{CARTELLA[lg]}/">{B.esc(B.t("cit_tutte", lg).format(n=len(tutte)))}</a></p>{crediti_citta(lg, tutte)}</div></section>')


def genera(B):
    """B = modulo build.py (per testata, piede, impostazioni). Scrive le pagine e ritorna gli indirizzi per la mappa del sito."""
    import richiesta
    URL, CFG, esc, SITO = B.URL, B.CFG, B.esc, B.SITO
    piste = prepara()
    n = len(piste)
    mondo = sum(1 for p in piste if p["gruppo"] == "mondo")
    for p in piste:
        p["base"] = [slug(x.replace(" - ", " ")) for x in p["nomi"]]  # nome corto: lo usa /gioca/?pista=
        p["slug"] = [FILE[l].format(p["base"][q]) for q, l in enumerate(LINGUE)]  # indirizzo con la parola cercata
    indirizzi = []

    def assoluti(h, lg):
        h = h.replace('="../', '="/')
        return re.sub(r'(href|src)="(?!/|https?:|#|mailto:)([^"]*)"', lambda m: f'{m.group(1)}="/{lg}/{m.group(2).lstrip("./")}"', h)

    def testa(lg, titolo, descr, percorsi, extra=""):
        """percorsi: lingua -> percorso della stessa pagina (dopo il dominio)."""
        alt = "".join(f'\n  <link rel="alternate" hreflang="{l}" href="{URL}{percorsi[l]}">' for l in LINGUE)
        h = B.head(lg, titolo, descr, "index.html", f'\n  <link rel="stylesheet" href="/assets/css/piste.css?v={CFG["versione"]}">' + extra)
        h = re.sub(r'\n  <link rel="canonical"[^\n]*\n  <meta property="og:url"[^\n]*', f'\n  <link rel="canonical" href="{URL}{percorsi[lg]}">\n  <meta property="og:url" content="{URL}{percorsi[lg]}">', h)
        h = re.sub(r'(\n  <link rel="alternate" hreflang="[^\n]*)+', alt + f'\n  <link rel="alternate" hreflang="x-default" href="{URL}{percorsi["en"]}">', h, count=1)
        return assoluti(h, lg)

    def barra(lg, percorsi):
        h = assoluti(B.barra(lg, "__PAGINA__", home=False), lg)
        for l in LINGUE:
            h = h.replace(f'href="/{l}/__PAGINA__"', f'href="{percorsi[l]}"')
        return h

    def ld(d):
        return f'\n  <script type="application/ld+json">{json.dumps(d, ensure_ascii=False)}</script>'

    def briciole(lg, ultimo=None):
        v = [(tx("home", lg), f"/{lg}/"), (tx("sezione", lg), f"/{lg}/{CARTELLA[lg]}/" if ultimo else None)]
        if ultimo:
            v.append((ultimo, None))
        h = '<nav class="briciole" aria-label="breadcrumb"><ol>' + "".join(
            f'<li><a href="{u}">{esc(a)}</a></li>' if u else f'<li><span aria-current="page">{esc(a)}</span></li>' for a, u in v) + "</ol></nav>"
        return h, v

    def lungo(p, lg):
        return f'{num(p["m"]["lunghezza"], lg)} m'

    def scheda(p, lg):
        i = LINGUE.index(lg)
        return (f'<a class="pista-scheda" href="/{lg}/{CARTELLA[lg]}/{p["slug"][i]}.html">{p["mini"]}'
                f'<span class="pista-nome">{esc(p["nomi"][i])}</span>'
                f'<span class="pista-dati"><b>{lungo(p, lg)}</b><i class="diff d{p["diff"]}">{tx("diff", lg)[p["diff"]]}</i></span></a>')

    for lg in LINGUE:
        i = LINGUE.index(lg)
        cart = os.path.join(SITO, lg, CARTELLA[lg])
        os.makedirs(cart, exist_ok=True)
        for vecchio in os.listdir(cart):
            if vecchio.endswith(".html"):
                os.remove(os.path.join(cart, vecchio))
        open(os.path.join(cart, ".htaccess"), "w", encoding="utf-8").write("RewriteEngine On\n" + tolte(lg) + VECCHI[lg] + "\n")
        # ---- elenco ----
        perc = {l: f"/{l}/{CARTELLA[l]}/" for l in LINGUE}
        bh, bv = briciole(lg)
        elenco_ld = {"@context": "https://schema.org", "@type": "ItemList", "name": tx("h1_elenco", lg), "numberOfItems": n,
                     "itemListElement": [{"@type": "ListItem", "position": k + 1, "name": p["nomi"][i], "url": f'{URL}/{lg}/{CARTELLA[lg]}/{p["slug"][i]}.html'} for k, p in enumerate(piste)]}
        gruppi = ""
        for g in (("citta",) if SOLO_CITTA else ("citta", "mondo", "base")):
            gruppi += (f'<section class="piste-gruppo"><h2>{esc(tx("g_" + g, lg))}</h2><p class="guida">{esc(tx("g_" + g + "_d", lg))}</p>'
                       f'<div class="piste-griglia">{"".join(scheda(p, lg) for p in piste if p["gruppo"] == g)}</div></section>')
        html = "\n".join([
            testa(lg, f'{tx("titolo_elenco", lg)}', tx("descr_elenco", lg).format(n=n), perc, ld(elenco_ld)),
            '<body id="top" class="pagina-testo">', barra(lg, perc),
            f'<main class="contenitore piste">{bh}<h1>{esc(tx("h1_elenco", lg))}</h1><p class="guida piste-intro">{esc(tx("intro_elenco", lg).format(n=n))}</p>{gruppi}'
            f'<p class="piste-manca">{esc(richiesta.tx("invito", lg))} <a href="/{lg}/{richiesta.FILE[lg]}">{esc(richiesta.tx("voce", lg))} →</a></p>'
            f'<p class="fonti">{esc(tx("stima_c", lg))}</p></main>',
            assoluti(B.piede(lg), lg)])
        open(os.path.join(cart, "index.html"), "w", encoding="utf-8").write(html)
        indirizzi.append((perc[lg], perc))
        open(os.path.join(SITO, lg, richiesta.FILE[lg]), "w", encoding="utf-8").write(richiesta.pagina(B, lg, piste))

        # ---- una pagina per pista ----
        for k, p in enumerate(piste):
            nome = p["nomi"][i]
            perc = {l: f'/{l}/{CARTELLA[l]}/{p["slug"][LINGUE.index(l)]}.html' for l in LINGUE}
            bh, bv = briciole(lg, nome)
            diff = tx("diff", lg)[p["diff"]]
            m = p["m"]
            if p["gruppo"] == "citta":
                veri = p["veri"]
                dati = [(tx("vero", lg), f"{veri} m"), (tx("scala", lg), lungo(p, lg)), (tx("difficolta", lg), f'<i class="diff d{p["diff"]}">{diff}</i>'),
                        ]
                art = ARTICOLI[p["art"]][i] if p["art"] else ""
                luogo = f"/{lg}/sestri-levante.html"
                if p["nomi"][0] in GIRI:
                    com = ("{n} non è fatta di pezzi: le corsie seguono le strade vere della città, {v} metri che in scala 1:32 diventano {s}. Il giro: {g}. Edifici e distanze vengono dalle mappe e dai rilievi pubblici.",
                           "{n} is not built from pieces: the lanes follow the city's real streets, {v} metres that become {s} at 1:32 scale. The lap: {g}. Buildings and distances come from public maps and surveys.",
                           "{n} besteht nicht aus Bahnteilen: Die Spuren folgen den echten Straßen der Stadt, {v} Meter, die im Maßstab 1:32 zu {s} werden. Die Runde: {g}. Gebäude und Abstände stammen aus öffentlichen Karten und Vermessungen.")[i]
                    com = com.replace("{g}", GIRI[p["nomi"][0]][i])
                elif p["luogo"]:
                    com = ("{n} non è fatta di pezzi: le corsie seguono la strada vera del paese, {v} metri che in scala 1:32 diventano {s}. Il giro passa dal lungomare e dalle vie del centro. [Guarda il luogo]({l}) e leggi [come è stato ricostruito]({a}).",
                           "{n} is not built from pieces: the lanes follow the town's real road, {v} metres that become {s} at 1:32 scale. The lap runs along the seafront and through the lanes of the old town. [See the place]({l}) and read [how it was rebuilt]({a}).",
                           "{n} besteht nicht aus Bahnteilen: Die Spuren folgen der echten Straße des Ortes, {v} Meter, die im Maßstab 1:32 zu {s} werden. Die Runde führt über die Promenade und durch die Gassen der Altstadt. [Sieh dir den Ort an]({l}) und lies, [wie er nachgebaut wurde]({a}).")[i]
                else:
                    com = ("{n} non è fatta di pezzi: le corsie seguono le strade vere della città, {v} metri che in scala 1:32 diventano {s}. Il giro passa per Piazza del Duomo e per le due porte delle mura. Tutti i dettagli sono in [Pisa in scala 1:32]({a}).",
                           "{n} is not built from pieces: the lanes follow the city's real streets, {v} metres that become {s} at 1:32 scale. The lap runs through Piazza del Duomo and the two gates in the walls. All the details are in [Pisa at 1:32 scale]({a}).",
                           "{n} besteht nicht aus Bahnteilen: Die Spuren folgen den echten Straßen der Stadt, {v} Meter, die im Maßstab 1:32 zu {s} werden. Die Runde führt über die Piazza del Duomo und durch die beiden Tore der Stadtmauer. Alle Einzelheiten stehen in [Pisa im Maßstab 1:32]({a}).")[i]
                com = com.format(n=nome, v=veri, s=lungo(p, lg), l=luogo, a=art)
                guida = ("Le vie strette non perdonano: fai i primi giri piano e impara dove [alzare il gas]({c}). Dove la strada si apre puoi tenere una derapata e [caricare il NOS]({n}).",
                         "Narrow streets do not forgive: take the first laps slowly and learn where to [lift]({c}). Where the road opens up you can hold a slide and [charge the NOS]({n}).",
                         "Enge Straßen verzeihen nichts: Fahr die ersten Runden langsam und lerne, wo du [vom Gas gehst]({c}). Wo sich die Straße öffnet, kannst du einen Drift halten und [das NOS laden]({n}).")[i].format(c=ARTICOLI["curve"][i], n=ARTICOLI["nos"][i])
            else:
                dati = [(tx("lunghezza", lg), lungo(p, lg)), (tx("difficolta", lg), f'<i class="diff d{p["diff"]}">{diff}</i>'),
                        (tx("spazio", lg), f'{num(m["ingombro"][0], lg)} × {num(m["ingombro"][1], lg)} m'),
                        (tx("rettilineo", lg), f'{num(m["rettilineo"], lg, 2)} m'),
                        (tx("curve", lg), tx("curve_v", lg).format(s=m["strette"], l=m["larghe"])),
                        (tx("pezzi", lg), str(m["pezzi"]))]
                com = com_e_fatta(p, lg)
                guida = come_guidarla(p, lg)
            pre, suc = piste[k - 1], piste[(k + 1) % n]
            html = "\n".join([
                testa(lg, tx("titolo_pista", lg).format(nome=nome),
                      (tx("descr_citta", lg).format(nome=nome, v=p["veri"], m=num(m["lunghezza"], lg)) if p["gruppo"] == "citta" else
                       tx("descr_pista", lg).format(nome=nome, m=num(m["lunghezza"], lg), d=diff.lower() if lg != "de" else diff)), perc,
                      ld({"@context": "https://schema.org", "@type": "BreadcrumbList", "itemListElement": [
                          {"@type": "ListItem", "position": q + 1, "name": a, "item": URL + (u or perc[lg])} for q, (a, u) in enumerate(bv)]})),
                '<body id="top" class="pagina-testo">', barra(lg, perc),
                f'''<main class="contenitore piste pista">{bh}
<p class="occhiello">{esc(tx("numero", lg).format(k=k + 1, n=n))} · {esc(tx("g_" + p["gruppo"], lg))}</p>
<h1>{esc(nome)}</h1>
<div class="pista-corpo">
  <figure class="pista-mappa" aria-label="{esc(tx("alt_mappa", lg).format(nome=nome))}">{p["mappa"]}</figure>
  <div class="pista-lato">{(f'<figure class="pista-foto">{foto_citta(p, esc(nome), lg, misure="(max-width: 900px) 100vw, 480px")}<figcaption>{credito(p["foto"], lg)}, {tx("foto_mod", lg)}.</figcaption></figure>' if p.get("foto") else "")}
    <dl class="pista-numeri">{"".join(f"<div><dt>{esc(a)}</dt><dd>{b}</dd></div>" for a, b in dati)}</dl>
    <a class="btn btn-grande" href="/gioca/?pista={p["base"][0]}">{B.PLAY}{esc(tx("gioca", lg))}</a>
    {"" if p["gruppo"] == "citta" and p["base"][0] not in APERTE else f'<p class="pista-nota">{esc(tx("gioca_nota_c" if p["gruppo"] == "citta" else "gioca_nota", lg).format(nome=nome))}</p>'}
    {f'<p class="pista-nota">{esc(tx("iscr_no" if p["base"][0] in APERTE else "iscr_si", lg))}</p>' if p["gruppo"] == "citta" else ""}
    <p class="pista-vai"><a href="/{lg}/{GARA["classifiche"][lg]}/#{re.sub(r"-+", "-", p["chiave"][:-4]).strip("-")}">{esc(tx("classifica", lg))} →</a><a href="/{lg}/{GARA["sfida"][lg]}/">{esc(tx("sfida", lg))} →</a></p>
  </div>
</div>
<section class="pista-testo testo"><h2>{esc(tx("com_t", lg))}</h2><p>{link_md(esc(com))}</p>
<h2>{esc(tx("guida_t", lg))}</h2><p>{link_md(esc(guida))}</p></section>
<nav class="pista-vicine"><a href="/{lg}/{CARTELLA[lg]}/{pre["slug"][i]}.html"><small>← {esc(tx("prec", lg))}</small>{esc(pre["nomi"][i])}</a>
<a href="/{lg}/{CARTELLA[lg]}/">{esc(tx("tutte", lg))}</a>
<a href="/{lg}/{CARTELLA[lg]}/{suc["slug"][i]}.html"><small>{esc(tx("succ", lg))} →</small>{esc(suc["nomi"][i])}</a></nav>
<p class="fonti">{esc(tx("stima_c" if p["gruppo"] == "citta" else "stima", lg))}</p></main>''',
                assoluti(B.piede(lg), lg)])
            open(os.path.join(cart, p["slug"][i] + ".html"), "w", encoding="utf-8").write(html)
            indirizzi.append((perc[lg], perc))
    # dati per le pagine vive (classifiche e sfida della settimana), servite da PHP
    json.dump({"piste": [{"preset": p["preset"], "chiave": p["chiave"], "nomi": p["nomi"], "gruppo": p["gruppo"], "metri": round(p["m"]["lunghezza"], 1),
                          "diff": p["diff"], "file": p["slug"], "mini": p["mini"]} for p in sorted(piste, key=lambda q: q["preset"])],
               "ordine": [p["preset"] for p in piste], "cartella": CARTELLA, "auto": DATI["auto"]},
              open(os.path.join(SITO, "cms", "piste.json"), "w", encoding="utf-8"), ensure_ascii=False)
    return indirizzi

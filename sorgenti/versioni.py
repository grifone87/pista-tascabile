# -*- coding: utf-8 -*-
"""Stato delle piattaforme e cronologia delle versioni (pagina fissa, nelle tre lingue).

Per una versione nuova: aggiungere una voce IN CIMA a VERSIONI e alzare "versione" in config.json.
Scrivere solo quello che è davvero online nel gioco.
"""
FILE = {"it": "novita-e-versioni.html", "en": "version-history.html", "de": "versionsverlauf.html"}
GARA = {"classifiche": {"it": "classifiche", "en": "leaderboards", "de": "bestenlisten"},
        "sfida": {"it": "sfida-della-settimana", "en": "weekly-challenge", "de": "wochen-challenge"}}  # come cms/PagineGara.php
VOCI = {"classifiche": ("Classifiche", "Leaderboards", "Bestenlisten"), "sfida": ("Sfida", "Challenge", "Challenge"),
        "sfida_lungo": ("Sfida della settimana", "Weekly challenge", "Challenge der Woche"),
        "versioni": ("Novità e versioni", "Version history", "Versionsverlauf")}
TX = {
    "titolo": ("Pista Tascabile: novità, versioni e piattaforme", "Pocket Track: version history and platforms", "Taschenbahn: Versionsverlauf und Plattformen"),
    "descr": ("Lo stato di Pista Tascabile oggi e la cronologia delle versioni: cosa è online nel browser, cosa arriva su Android e Meta Quest 3, e cosa è cambiato a ogni versione.",
              "Where Pocket Track stands today and its version history: what is live in the browser, what is coming to Android and Meta Quest 3, and what changed in each version.",
              "Der Stand von Taschenbahn heute und der Versionsverlauf: was im Browser online ist, was für Android und Meta Quest 3 kommt und was sich mit jeder Version geändert hat."),
    "h1": ("Novità e versioni", "Version history", "Versionsverlauf"),
    "intro": ("Qui vedi dove si gioca oggi e cosa è cambiato, versione per versione. Scriviamo solo quello che è già online.",
              "Here you can see where to play today and what changed, version by version. We only list what is already live.",
              "Hier siehst du, wo man heute spielt und was sich geändert hat, Version für Version. Wir nennen nur, was schon online ist."),
    "stato_t": ("Dove si gioca oggi", "Where to play today", "Wo man heute spielt"),
    "browser": ("Browser", "Browser", "Browser"), "android": ("Android", "Android", "Android"), "quest": ("Meta Quest 3", "Meta Quest 3", "Meta Quest 3"),
    "attivo": ("Online · versione {v}", "Live · version {v}", "Online · Version {v}"),
    "arrivo": ("In arrivo", "Coming soon", "Demnächst"),
    "browser_d": ("Gratis, senza installare nulla, da computer.", "Free, nothing to install, on a computer.", "Kostenlos, ohne Installation, am Computer."),
    "android_d": ("L'app per telefono è in preparazione.", "The phone app is in the works.", "Die App fürs Handy ist in Arbeit."),
    "quest_d": ("La pista sul tavolo di casa, nel visore.", "The track on your own table, in the headset.", "Die Bahn auf dem eigenen Tisch, im Headset."),
    "gioca": ("Gioca nel browser", "Play in the browser", "Im Browser spielen"),
    "crono_t": ("Cronologia", "History", "Verlauf"),
    "versione": ("Versione", "Version", "Version"),
    "attuale": ("attuale", "current", "aktuell"),
    "leggi": ("Leggi l'articolo", "Read the article", "Artikel lesen"),
    "piede": ("Browser: online, versione {v} · Android: in arrivo · Meta Quest 3: in arrivo", "Browser: live, version {v} · Android: coming soon · Meta Quest 3: coming soon",
              "Browser: online, Version {v} · Android: demnächst · Meta Quest 3: demnächst"),
}
DATE = {"2026-12-26": ("26 dicembre 2026", "26 December 2026", "26. Dezember 2026")}
VERSIONI = [
    {"n": "48", "data": "2026-12-26", "punti": [
        ("La fisica è uguale su tutti i dispositivi: l'auto esce nello stesso punto a qualsiasi velocità dello schermo.", "Physics are the same on every device: the car comes off at the same point whatever the screen's refresh rate.", "Die Physik ist auf allen Geräten gleich: Das Auto fliegt an derselben Stelle ab, egal wie schnell der Bildschirm ist."),
        ("Comandi alla pari tra tastiera, telefono e visore.", "Controls on equal terms across keyboard, phone and headset.", "Steuerung auf Augenhöhe zwischen Tastatur, Handy und Headset."),
        ("Vibrazione graduata: senti la spinta, il cordolo e il limite che si avvicina. Nel browser funziona sui telefoni Android.", "Graded vibration: you feel the push, the kerb and the limit getting closer. In the browser it works on Android phones.", "Abgestufte Vibration: Du spürst den Schub, den Randstein und die nahende Grenze. Im Browser funktioniert sie auf Android-Handys."),
        ("Online: le auto degli amici si muovono fluide e le auto si toccano davvero.", "Online: your friends' cars move smoothly and cars really make contact.", "Online: Die Autos der Freunde bewegen sich flüssig, und die Autos berühren sich wirklich."),
    ]},
    {"n": "47", "data": "2026-12-26", "art": ("/it/articoli/novita-versione-47/", "/en/articles/whats-new-version-47/", "/de/artikel/neu-in-version-47/"), "punti": [
        ("Corrente che sale: nelle prove libere l'auto va più forte quando fai giri puliti.", "Rising power: in free practice the car gets faster as you put in clean laps.", "Steigender Strom: Im freien Training wird das Auto schneller, wenn du saubere Runden fährst."),
        ("Una lezione per ogni pista: una riga che dice cosa insegna.", "A lesson for every track: one line that says what it teaches.", "Eine Lektion für jede Strecke: eine Zeile, die sagt, was sie lehrt."),
        ("La sfida del maestro: lasci un giro da battere e mandi il collegamento a un amico.", "The master's challenge: leave a lap to beat and send the link to a friend.", "Das Meister-Duell: Du hinterlässt eine Runde zum Schlagen und schickst den Link einem Freund."),
    ]},
    {"n": "46", "data": "2026-12-26", "art": ("/it/articoli/nos-derapata-come-funziona/", "/en/articles/drift-nos-how-it-works/", "/de/artikel/nos-drift-so-funktioniert-es/"), "punti": [
        ("Pisa: la seconda città vera, 1353 metri di strade in scala 1:32.", "Pisa: the second real city, 1,353 metres of streets at 1:32 scale.", "Pisa: die zweite echte Stadt, 1353 Meter Straßen im Maßstab 1:32."),
        ("NOS: si carica tenendo la derapata e si spende in rettilineo.", "NOS: you charge it by holding a slide and spend it on the straight.", "NOS: Du lädst es, indem du den Drift hältst, und setzt es auf der Geraden ein."),
        ("Classifiche nuove: con il NOS i tempi ripartono da zero.", "New leaderboards: with NOS, times start again from zero.", "Neue Bestenlisten: Mit dem NOS beginnen die Zeiten wieder bei null."),
    ]},
    {"n": "45", "data": "2026-12-26", "punti": [
        ("Si parte sempre dalla vista dall'alto, con tutta la pista libera da scritte e riquadri.", "You always start from the top view, with the whole track clear of text and panels.", "Du startest immer in der Ansicht von oben, die ganze Bahn frei von Texten und Feldern."),
        ("Scritte più piccole, con i giri che mancano sempre in vista.", "Smaller on-screen text, with the laps remaining always in view.", "Kleinere Anzeigen, die verbleibenden Runden immer im Blick."),
        ("La pista sul mare prende il nuovo stile, con il paese intorno.", "The seaside track gets the new look, with the village around it.", "Die Strecke am Meer bekommt den neuen Stil, mit dem Dorf drumherum."),
    ]},
]


def pagina(B, lg):
    i = B.LINGUE.index(lg)
    esc, CFG = B.esc, B.CFG
    x = lambda k: TX[k][i]
    stato = "".join(
        f'<div class="stato {"on" if on else ""}"><h3>{esc(x(k))}</h3><p class="stato-etichetta">{esc(x("attivo").format(v=CFG["versione"]) if on else x("arrivo"))}</p><p>{esc(x(k + "_d"))}</p>'
        + (f'<a class="btn btn-piccolo" href="{B.GIOCA}">{esc(x("gioca"))}</a>' if on else "") + "</div>"
        for k, on in (("browser", True), ("android", False), ("quest", False)))
    crono = ""
    for n, v in enumerate(VERSIONI):
        art = f'<p><a href="{v["art"][i]}">{esc(x("leggi"))}</a></p>' if v.get("art") else ""
        crono += (f'<article class="versione" id="v{v["n"]}"><h3>{esc(x("versione"))} {v["n"]}{f" <i class=\"diff d0\">{esc(x("attuale"))}</i>" if n == 0 else ""}</h3>'
                  f'<p class="versione-data"><time datetime="{v["data"]}">{esc(DATE[v["data"]][i])}</time></p><ul>{"".join(f"<li>{esc(p[i])}</li>" for p in v["punti"])}</ul>{art}</article>')
    extra = f'\n  <link rel="stylesheet" href="../assets/css/piste.css?v={CFG["versione"]}">'
    return "\n".join([
        B.head(lg, x("titolo"), x("descr"), FILE[lg], extra).replace(f'/{lg}/{FILE[lg]}', f'/{lg}/{FILE[lg]}'),
        '<body id="top" class="pagina-testo">', B.barra(lg, "__VERSIONI__", home=False),
        f'<main class="contenitore piste versioni"><h1>{esc(x("h1"))}</h1><p class="guida piste-intro">{esc(x("intro"))}</p>'
        f'<section class="piste-gruppo"><h2>{esc(x("stato_t"))}</h2><div class="stati">{stato}</div></section>'
        f'<section class="piste-gruppo"><h2>{esc(x("crono_t"))}</h2>{crono}</section></main>',
        B.piede(lg)])

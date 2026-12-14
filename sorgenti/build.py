#!/usr/bin/env python3
"""Genera il sito statico di Pista Tascabile in it/en/de.

Uso:  python3 sorgenti/build.py      (dalla cartella del sito)
Scrive index.html (scelta lingua), it/, en/, de/ con index.html e privacy.html.
Nessuna libreria esterna: basta Python 3.
"""
import html, json, os, re, sys

QUI = os.path.dirname(os.path.abspath(__file__))
SITO = os.path.dirname(QUI)
sys.path.insert(0, QUI)
from testi import T  # noqa: E402

LINGUE = ["it", "en", "de"]
NOMI_LINGUA = {"it": "Italiano", "en": "English", "de": "Deutsch"}
CFG = json.load(open(os.path.join(QUI, "config.json"), encoding="utf-8"))


def t(chiave, lg):
    return T[chiave][LINGUE.index(lg)]


def esc(s):
    return html.escape(s, quote=True)


# ---------- markdown minimo per la privacy ----------
def inline(s):
    s = esc(s)
    s = re.sub(r"\*\*(.+?)\*\*", r"<strong>\1</strong>", s)
    s = re.sub(r"(?<![\w*])\*(.+?)\*(?!\w)", r"<em>\1</em>", s)
    s = re.sub(r"\[([^\]]+)\](?!\()", r'<mark class="da-fare">[\1]</mark>', s)
    s = re.sub(r"(www\.[a-z0-9.-]+\.[a-z]{2,})", r'<a href="https://\1" rel="noopener">\1</a>', s)
    return s


def md(testo):
    righe = testo.splitlines()
    out, i = [], 0
    while i < len(righe):
        r = righe[i].rstrip()
        if not r:
            i += 1
            continue
        m = re.match(r"(#{1,6})\s+(.*)", r)
        if m:
            liv = len(m.group(1))
            out.append(f"<h{liv}>{inline(m.group(2))}</h{liv}>")
            i += 1
            continue
        if r.startswith("|"):
            tab = []
            while i < len(righe) and righe[i].strip().startswith("|"):
                celle = [c.strip() for c in righe[i].strip().strip("|").split("|")]
                if not all(re.fullmatch(r":?-+:?", c) for c in celle):
                    tab.append(celle)
                i += 1
            h = "".join(f"<th>{inline(c)}</th>" for c in tab[0])
            corpo = "".join("<tr>" + "".join(f'<td data-l="{esc(tab[0][k])}">{inline(c)}</td>' for k, c in enumerate(rr)) + "</tr>" for rr in tab[1:])
            out.append(f'<div class="tabella"><table><thead><tr>{h}</tr></thead><tbody>{corpo}</tbody></table></div>')
            continue
        if re.match(r"[-*]\s+", r):
            voci = []
            while i < len(righe) and re.match(r"\s*[-*]\s+", righe[i]):
                voci.append(re.sub(r"^\s*[-*]\s+", "", righe[i]))
                i += 1
            out.append("<ul>" + "".join(f"<li>{inline(v)}</li>" for v in voci) + "</ul>")
            continue
        par = []
        while i < len(righe) and righe[i].strip() and not re.match(r"(#|\||[-*]\s)", righe[i].strip()):
            par.append(righe[i].strip())
            i += 1
        out.append(f"<p>{inline(' '.join(par))}</p>")
    return "\n".join(out)


def privacy_html(lg):
    # testi copiati da pista-tascabile-store (thread "pagina store e privacy")
    f = os.path.join(QUI, "privacy", f"privacy_{lg}.md")
    testo = open(f, encoding="utf-8").read()
    # tolgo il titolo interno "## Informativa privacy in ..." e tengo il resto
    testo = re.sub(r"^## .*\n", "", testo, count=1)
    # la riga in corsivo "Bozza ..." diventa un avviso
    m = re.match(r"\s*\*(.+?)\*\s*\n", testo)
    avviso = ""
    if m:
        avviso = f'<p class="avviso">{inline(m.group(1))}</p>'
        testo = testo[m.end():]
    testo = re.sub(r"^### ", "## ", testo, flags=re.M)
    corpo = md(testo)
    corpo = corpo.replace("<h2>", "<h1>", 1).replace("</h2>", "</h1>", 1)
    return avviso + corpo


# ---------- pezzi comuni ----------
LOGO = ('<svg class="logo" viewBox="0 0 64 64" aria-hidden="true">'
        '<rect width="64" height="64" rx="15" fill="#16191d"/>'
        '<rect x="9" y="17" width="46" height="30" rx="15" fill="none" stroke="#2f343b" stroke-width="12"/>'
        '<rect x="9" y="17" width="46" height="30" rx="15" fill="none" stroke="#ff6a2b" stroke-width="2.2" stroke-dasharray="0" />'
        '<rect x="15" y="23" width="34" height="18" rx="9" fill="none" stroke="#ffc23d" stroke-width="2.2"/>'
        '<path d="M25 11h14" stroke="#fff" stroke-width="4" stroke-dasharray="3.5 3.5"/>'
        '</svg>')


def loc(nome, lg):
    """Se esiste l'immagine nella lingua (nome-en-1600.webp) usa quella."""
    if lg != "it" and os.path.exists(os.path.join(SITO, "assets", "img", f"{nome}-{lg}-1600.webp")):
        return f"{nome}-{lg}"
    return nome


def figura(nome, alt, cls="", grande=True, carica="lazy"):
    return (f'<img class="{cls}" src="../assets/img/{nome}-1600.webp?i=3" '
            f'srcset="../assets/img/{nome}-800.webp?i=3 800w, ../assets/img/{nome}-1600.webp?i=3 1600w" '
            f'sizes="{"(max-width: 900px) 100vw, 60vw" if grande else "(max-width: 700px) 100vw, 33vw"}" '
            f'alt="{esc(alt)}" loading="{carica}" decoding="async">')


def head(lg, titolo, descr, pagina):
    alt = "\n".join(f'  <link rel="alternate" hreflang="{l}" href="../{l}/{pagina}">' for l in LINGUE)
    return f"""<!DOCTYPE html>
<html lang="{lg}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{esc(titolo)}</title>
  <meta name="description" content="{esc(descr)}">
  <meta name="theme-color" content="#0f1113">
{alt}
  <link rel="alternate" hreflang="x-default" href="../">
  <meta property="og:type" content="website">
  <meta property="og:title" content="{esc(titolo)}">
  <meta property="og:description" content="{esc(descr)}">
  <meta property="og:image" content="../assets/img/og.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="../assets/logo.svg" type="image/svg+xml">
  <link rel="preload" href="../assets/fonts/barlow-condensed-latin-800-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="../assets/css/sito.css?v={CFG['versione']}">
  <script>try{{localStorage.setItem('lingua','{lg}')}}catch(e){{}}</script>
</head>"""


CORRENTE = ' aria-current="true"'


def barra(lg, pagina, home=True):
    pre = "" if home else "index.html"
    voci = [("gioco", "nav_gioco"), ("vetrina", "nav_caratteristiche"), ("immagini", "nav_immagini"),
            ("piattaforme", "nav_piattaforme"), ("domande", "nav_faq")]
    link = "".join(f'<a href="{pre}#{a}">{esc(t(k, lg))}</a>' for a, k in voci)
    lingue = "".join(
        f'<a href="../{l}/{pagina}" hreflang="{l}" lang="{l}"{CORRENTE if l == lg else ""}>{l.upper()}</a>'
        for l in LINGUE)
    return f"""
<header class="barra" id="barra">
  <div class="barra-in">
    <a class="marchio" href="{pre or './'}#top">{LOGO}<span>{esc(t('nome', lg))}</span></a>
    <nav class="voci" aria-label="menu">{link}</nav>
    <div class="destra">
      <div class="lingue" role="group" aria-label="{esc(t('lingua', lg))}">{lingue}</div>
      <a class="btn btn-piccolo" href="{pre}#scarica">{esc(t('nav_scarica', lg))}</a>
      <button class="hamburger" aria-label="menu" aria-expanded="false"><span></span><span></span></button>
    </div>
  </div>
</header>"""


def piede(lg):
    return f"""
<footer class="piede">
  <div class="cordolo" aria-hidden="true"></div>
  <div class="contenitore piede-in">
    <div>
      <a class="marchio" href="index.html#top">{LOGO}<span>{esc(t('nome', lg))}</span></a>
      <p>{esc(t('piede_testo', lg))}</p>
    </div>
    <div class="piede-link">
      <a href="privacy.html">{esc(t('privacy', lg))}</a>
      <span class="lingue-piede">{" · ".join(f'<a href="../{l}/index.html" lang="{l}">{NOMI_LINGUA[l]}</a>' for l in LINGUE)}</span>
      <small>© 2026 {esc(t('nome', lg))} · {esc(t('dl_versione', lg))} {CFG['versione']} · {esc(t('piede_meta', lg))}</small>
    </div>
  </div>
</footer>
<script src="../assets/js/sito.js?v={CFG['versione']}" defer></script>
</body>
</html>"""


# ---------- pagina principale ----------
VETRINA = [("v1", "auto-gialla"), ("v2", "costruttore"), ("v3", "telemetria"), ("v4", "telefono-inseguimento")]
GALLERIA = ["pista-esse", "rettilineo", "auto-blu", "telefono-basso", "pista-lunga", "abitacolo", "telefono-menu"]
ICONE = {
    "f1": '<circle cx="16" cy="16" r="12"/><circle cx="16" cy="17" r="3"/><path d="M4.5 14c4-1.5 7.5-2 11.5-2s7.5.5 11.5 2M16 20v8"/>',
    "f2": '<path d="M10 18V8a2 2 0 0 1 4 0v8m0-2V6a2 2 0 0 1 4 0v10m0-6a2 2 0 0 1 4 0v8c0 5-3 9-8 9s-7-2-9-6l-3-5a2 2 0 0 1 3-2l3 3"/>',
    "f3": '<path d="M4 12a3 3 0 0 1 3-3h18a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3h-5l-2-3h-4l-2 3H7a3 3 0 0 1-3-3z"/><circle cx="11" cy="16" r="2.5"/><circle cx="21" cy="16" r="2.5"/>',
    "f4": '<rect x="6" y="4" width="20" height="24" rx="3"/><path d="M6 12h20M6 20h20"/>',
    "f5": '<circle cx="14" cy="14" r="8"/><path d="M20 20l7 7M11 14h6M14 11v6"/>',
    "f6": '<path d="M4 20l3-7c1-2 2-3 4-3h10c2 0 3 1 4 3l3 7v4H4z"/><circle cx="10" cy="24" r="2.5"/><circle cx="22" cy="24" r="2.5"/>',
}
SPUNTA = '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10.5l4 4 8-9" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>'


def pagina_home(lg):
    p = []
    p.append(head(lg, t("titolo_pagina", lg), t("descrizione", lg), "index.html"))
    p.append('<body id="top">')
    p.append(barra(lg, "index.html"))
    stats = "".join(f'<div class="stat"><b>{t(f"stat{n}_n", lg)}</b><span>{esc(t(f"stat{n}_t", lg))}</span></div>' for n in range(1, 5))
    p.append(f"""
<main>
<section class="hero">
  {figura('pista-esse', t('img_pista-esse', lg), 'hero-img', True, 'eager')}
  <div class="hero-velo"></div>
  <div class="contenitore hero-in">
    <p class="occhiello">{esc(t('hero_occhiello', lg))}</p>
    <h1><span class="hero-nome">{esc(t('nome', lg))}</span>{t('hero_titolo', lg)}</h1>
    <p class="hero-testo">{esc(t('hero_testo', lg))}</p>
    <div class="azioni">
      <a class="btn" href="#scarica">{esc(t('cta_scarica', lg))}</a>
      <a class="btn btn-vuoto" href="#immagini">{esc(t('cta_immagini', lg))}</a>
    </div>
  </div>
  <div class="corsie" aria-hidden="true"><i></i><i></i></div>
</section>
<div class="stats contenitore">{stats}</div>
""")
    passi = "".join(f'<li><span class="num">{n}</span><h3>{esc(t(f"passo{n}_t", lg))}</h3><p>{esc(t(f"passo{n}_d", lg))}</p></li>' for n in (1, 2, 3))
    p.append(f"""
<section class="sezione" id="gioco">
  <div class="contenitore stretto centro">
    <p class="occhiello">{esc(t('gioco_occhiello', lg))}</p>
    <h2>{esc(t('gioco_titolo', lg))}</h2>
    <p class="guida">{esc(t('gioco_testo', lg))}</p>
  </div>
  <ol class="contenitore passi">{passi}</ol>
</section>
<section class="sezione scura" id="vetrina">""")
    for k, (v, img) in enumerate(VETRINA):
        punti = "".join(f"<li>{SPUNTA}{esc(x)}</li>" for x in t(f"{v}_punti", lg))
        p.append(f"""
  <article class="riga contenitore{' inversa' if k % 2 else ''}">
    <figure class="riga-img"><a href="../assets/img/{loc(img, lg)}-1600.webp?i=3" data-galleria="v" data-didascalia="{esc(t('img_' + img, lg))}">{figura(loc(img, lg), t('img_' + img, lg))}</a></figure>
    <div class="riga-testo">
      <p class="occhiello">{esc(t(v + '_occhiello', lg))}</p>
      <h2>{esc(t(v + '_titolo', lg))}</h2>
      <p>{esc(t(v + '_testo', lg))}</p>
      <ul class="spunte">{punti}</ul>
    </div>
  </article>""")
    carte = "".join(f'<li class="carta"><svg viewBox="0 0 32 32" aria-hidden="true">{ICONE[f]}</svg><h3>{esc(t(f + "_t", lg))}</h3><p>{esc(t(f + "_d", lg))}</p></li>' for f in ICONE)
    p.append(f"""
</section>
<section class="sezione" id="caratteristiche">
  <div class="contenitore stretto centro">
    <p class="occhiello">{esc(t('car_occhiello', lg))}</p>
    <h2>{esc(t('car_titolo', lg))}</h2>
  </div>
  <ul class="contenitore carte">{carte}</ul>
</section>""")
    gal = "".join(
        f'<a class="g{i}" href="../assets/img/{loc(g, lg)}-1600.webp?i=3" data-galleria="g" data-didascalia="{esc(t("img_" + g, lg))}">{figura(loc(g, lg), t("img_" + g, lg), "", False)}<span>{esc(t("img_" + g, lg))}</span></a>'
        for i, g in enumerate(GALLERIA))
    p.append(f"""
<section class="sezione scura" id="immagini">
  <div class="contenitore stretto centro">
    <p class="occhiello">{esc(t('gal_occhiello', lg))}</p>
    <h2>{esc(t('gal_titolo', lg))}</h2>
    <p class="guida">{esc(t('gal_nota', lg))}</p>
  </div>
  <div class="contenitore galleria">{gal}</div>
</section>""")

    def piattaforma(cl, tt, sub, punti, img):
        li = "".join(f"<li>{SPUNTA}{esc(x)}</li>" for x in t(punti, lg))
        return f"""<article class="pia {cl}">
      <div class="pia-img">{figura(loc(img, lg), t('img_' + img, lg), '', False)}</div>
      <div class="pia-testo"><p class="occhiello">{esc(t(sub, lg))}</p><h3>{esc(t(tt, lg))}</h3><ul class="spunte">{li}</ul></div>
    </article>"""
    p.append(f"""
<section class="sezione" id="piattaforme">
  <div class="contenitore stretto centro">
    <p class="occhiello">{esc(t('pia_occhiello', lg))}</p>
    <h2>{esc(t('pia_titolo', lg))}</h2>
  </div>
  <div class="contenitore pias">
    {piattaforma('quest', 'quest_t', 'quest_sub', 'quest_punti', 'chinato')}
    {piattaforma('tel', 'tel_t', 'tel_sub', 'tel_punti', 'telefono-alto')}
  </div>
</section>""")

    aperto = CFG["download_aperto"]

    def bottone(url, dim):
        if aperto:
            return (f'<a class="btn" href="{esc(url)}" download>{esc(t("dl_btn", lg))}</a>'
                    f'<small>{esc(t("dl_versione", lg))} {CFG["versione"]} · APK {esc(dim)}</small>')
        return f'<span class="btn btn-spento" aria-disabled="true">{esc(t("dl_presto", lg))}</span>'
    passi_q = "".join(f"<li>{esc(x)}</li>" for x in t("inst_quest", lg))
    passi_t = "".join(f"<li>{esc(x)}</li>" for x in t("inst_tel", lg))
    # pulsante "Gioca nel browser": compare solo se config.json ha gioco_web
    web = ""
    if CFG.get("gioco_web"):
        web = (f'<div class="contenitore web-gioca"><div><h3>{esc(t("dl_web", lg))}</h3><p>{esc(t("dl_web_nota", lg))}</p></div>'
               f'<a class="btn btn-vuoto" href="{esc(CFG["gioco_web"])}">{esc(t("dl_web_btn", lg))}</a></div>')
    nota = "" if aperto else f'<p class="nota">{esc(t("dl_nota_presto", lg))}</p>'
    p.append(f"""
<section class="sezione scarica" id="scarica">
  <div class="cordolo" aria-hidden="true"></div>
  <div class="contenitore stretto centro">
    <p class="occhiello">{esc(t('dl_occhiello', lg))}</p>
    <h2>{esc(t('dl_titolo', lg))}</h2>
    <p class="guida">{esc(t('dl_testo', lg))}</p>
  </div>
  <div class="contenitore dls">
    <div class="dl">
      <svg viewBox="0 0 48 32" aria-hidden="true"><path d="M6 6h36a4 4 0 0 1 4 4v12a4 4 0 0 1-4 4H32l-4-5h-8l-4 5H6a4 4 0 0 1-4-4V10a4 4 0 0 1 4-4z"/></svg>
      <h3>{esc(t('dl_quest', lg))}</h3>
      {bottone(CFG['apk_quest'], CFG['dimensione_quest'])}
      <details><summary>{esc(t('inst_titolo', lg))}</summary><ol>{passi_q}</ol></details>
    </div>
    <div class="dl">
      <svg viewBox="0 0 48 32" aria-hidden="true"><rect x="16" y="1" width="16" height="30" rx="3"/><path d="M22 27h4"/></svg>
      <h3>{esc(t('dl_tel', lg))}</h3>
      {bottone(CFG['apk_telefono'], CFG['dimensione_telefono'])}
      <details><summary>{esc(t('inst_titolo', lg))}</summary><ol>{passi_t}</ol></details>
    </div>
  </div>
  {web}
  <div class="contenitore stretto centro">{nota}</div>
</section>""")
    domande = "".join(f"<details><summary>{esc(d)}</summary><p>{esc(r)}</p></details>" for d, r in t("faq", lg))
    p.append(f"""
<section class="sezione" id="domande">
  <div class="contenitore stretto">
    <p class="occhiello centro">{esc(t('faq_occhiello', lg))}</p>
    <h2 class="centro">{esc(t('faq_titolo', lg))}</h2>
    <div class="faq">{domande}</div>
  </div>
</section>
</main>""")
    p.append(piede(lg))
    return "\n".join(p)


def pagina_privacy(lg):
    p = [head(lg, f"{t('privacy', lg)} · {t('nome', lg)}", t("descrizione", lg), "privacy.html"),
         '<body id="top" class="pagina-testo">', barra(lg, "privacy.html", home=False),
         f'<main class="contenitore stretto testo"><a class="indietro" href="index.html">← {esc(t("torna", lg))}</a>',
         privacy_html(lg), "</main>", piede(lg)]
    return "\n".join(p)


RADICE = """<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pista Tascabile · Pocket Track · Taschenbahn</title>
<meta name="description" content="Pista Tascabile: simulatore di pista elettrica 1:32 per Meta Quest 3 e Android.">
<link rel="alternate" hreflang="it" href="it/">
<link rel="alternate" hreflang="en" href="en/">
<link rel="alternate" hreflang="de" href="de/">
<link rel="icon" href="assets/logo.svg" type="image/svg+xml">
<script>
(function(){var l;try{l=localStorage.getItem('lingua')}catch(e){}
if(!l){var n=(navigator.languages&&navigator.languages[0]||navigator.language||'en').slice(0,2).toLowerCase();l=n==='it'?'it':n==='de'?'de':'en';}
location.replace(l+'/'+location.hash);})();
</script>
<style>body{background:#0f1113;color:#eee;font:16px system-ui;display:grid;place-items:center;min-height:100vh;margin:0}a{color:#ffc23d;margin:0 .6em}</style>
</head>
<body><p><a href="it/">Italiano</a><a href="en/">English</a><a href="de/">Deutsch</a></p></body>
</html>
"""


def main():
    for lg in LINGUE:
        os.makedirs(os.path.join(SITO, lg), exist_ok=True)
        open(os.path.join(SITO, lg, "index.html"), "w", encoding="utf-8").write(pagina_home(lg))
        open(os.path.join(SITO, lg, "privacy.html"), "w", encoding="utf-8").write(pagina_privacy(lg))
    open(os.path.join(SITO, "index.html"), "w", encoding="utf-8").write(RADICE)
    open(os.path.join(SITO, "assets", "logo.svg"), "w", encoding="utf-8").write(
        LOGO.replace('class="logo" ', 'xmlns="http://www.w3.org/2000/svg" ').replace(' aria-hidden="true"', ""))
    json.dump({"versione": CFG["versione"], "data": CFG["data"]},
              open(os.path.join(SITO, "versione.json"), "w"), ensure_ascii=False)
    print("ok:", ", ".join(LINGUE))


if __name__ == "__main__":
    main()

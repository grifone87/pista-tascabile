#!/usr/bin/env python3
"""Genera il sito statico di Italy Slot Car in it/en/de.

Uso:  python3 sorgenti/build.py      (dalla cartella del sito)
Scrive index.html (scelta lingua), it/, en/, de/ con index.html e privacy.html.
Nessuna libreria esterna: basta Python 3.
"""
import html, json, os, re, sys

QUI = os.path.dirname(os.path.abspath(__file__))
SITO = os.path.dirname(QUI)
sys.path.insert(0, QUI)
from testi import T  # noqa: E402
import piste  # noqa: E402
import consenso  # noqa: E402
import versioni  # noqa: E402
import social  # noqa: E402
import parere  # noqa: E402
import richiesta  # noqa: E402
import ricerche  # noqa: E402
import avvisami  # noqa: E402
import misure  # noqa: E402
import cloudflare  # noqa: E402
import scarica  # noqa: E402

LINGUE = ["it", "en", "de"]
BOT_AI = ["GPTBot", "OAI-SearchBot", "ChatGPT-User", "ClaudeBot", "Claude-User", "Claude-SearchBot", "PerplexityBot", "Perplexity-User",
          "Google-Extended", "Applebot", "Applebot-Extended", "CCBot", "cohere-ai", "meta-externalagent"]
NOMI_LINGUA = {"it": "Italiano", "en": "English", "de": "Deutsch"}
CFG = json.load(open(os.path.join(QUI, "config.json"), encoding="utf-8"))
STILE = f"{CFG['versione']}.{CFG.get('ritocco', 0)}"  # alzare "ritocco" quando cambiano CSS o JS a parità di versione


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
    s = re.sub(r"\b((?:privacy|info)@italyslotcar\.com)\b", r'<a href="mailto:\1">\1</a>', s)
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
    testo = scarica.inizio(sys.modules[__name__], lg, cloudflare.aggiungi(open(f, encoding="utf-8").read(), lg, CFG))
    # tolgo il titolo interno "## Informativa privacy in ..." e tengo il resto
    testo = re.sub(r"^## .*\n", "", testo, count=1)
    # la riga in corsivo "Bozza ..." diventa un avviso
    m = re.match(r"\s*\*(.+?)\*\s*\n", testo)
    avviso = ""
    if m:
        avviso = f'<p class="avviso">{inline(m.group(1))}</p>'
        testo = testo[m.end():]
    # la sezione sui cookie viene da consenso.py (cambia se le misure di visita sono accese) e sta prima di "I tuoi diritti"
    titoli = [m.start() for m in re.finditer(r"^### ", testo, flags=re.M)]
    dove = titoli[-2] if len(titoli) >= 2 else len(testo)
    testo = testo[:dove] + parere.PRIVACY[lg] + "\n\n" + richiesta.PRIVACY[lg] + "\n\n" + avvisami.PRIVACY[lg] + "\n\n" + (scarica.privacy(sys.modules[__name__], lg) + "\n\n" if scarica.attivo(sys.modules[__name__]) else "") + (misure.PRIVACY[lg] + "\n\n" if CFG.get("misure") else "") + consenso.sezione(lg, CFG.get("ga4")) + "\n" + testo[dove:]
    testo = re.sub(r"^### ", "## ", testo, flags=re.M)
    corpo = md(testo)
    titolo_cookie = md(consenso.BASE[lg].split("\n")[0].replace("### ", "## ")).strip()
    assert titolo_cookie in corpo, titolo_cookie
    corpo = corpo.replace(titolo_cookie, titolo_cookie.replace("<h2>", '<h2 id="cookie">', 1), 1)
    for ancora, modulo in (("pareri", parere), ("citta", richiesta), ("avvisami", avvisami)) + ((("misure", misure),) if CFG.get("misure") else ()):
        tit = md(modulo.PRIVACY[lg].split("\n")[0].replace("### ", "## ")).strip()
        assert tit in corpo, tit
        corpo = corpo.replace(tit, tit.replace("<h2>", f'<h2 id="{ancora}">', 1), 1)
    if scarica.attivo(sys.modules[__name__]):
        tit = md(scarica._TIT[lg].replace("### ", "## ")).strip()
        assert tit in corpo, tit
        corpo = corpo.replace(tit, tit.replace("<h2>", '<h2 id="scarica">', 1), 1)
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
    # misure vere: riga a due colonne fino a 632 px, galleria fino a 593 px
    return (f'<img class="{cls}" src="../assets/img/{nome}-1600.webp?i=4" '
            f'srcset="../assets/img/{nome}-800.webp?i=4 800w, ../assets/img/{nome}-1280.webp?i=4 1280w, ../assets/img/{nome}-1600.webp?i=4 1600w" '
            f'sizes="{"100vw" if carica == "eager" else "(max-width: 900px) 100vw, (max-width: 1340px) 47vw, 632px" if grande else "(max-width: 700px) 100vw, (max-width: 1200px) 33vw, 400px"}" '
            f'alt="{esc(alt)}" loading="{carica}"{' fetchpriority="high"' if carica == "eager" else ""} decoding="async">')


URL = CFG.get("url_sito", "").rstrip("/")
OG_LOCALE = {"it": "it_IT", "en": "en_US", "de": "de_DE"}


def ass(percorso):
    """Indirizzo assoluto se config.json ha url_sito, altrimenti relativo alla pagina."""
    return f"{URL}/{percorso}" if URL else f"../{percorso}"


def stile_in_pagina(h):
    """Prima pagina: gli stili stanno dentro l'HTML, cosi' il testo compare senza aspettare altri file."""
    def dentro(m):
        c = open(os.path.join(SITO, "assets", "css", m.group(1)), encoding="utf-8").read()
        c = re.sub(r"/\*.*?\*/", "", c, flags=re.S).replace("url(../fonts/", "url(../assets/fonts/")
        return "<style>" + re.sub(r"\n\s*", "\n", c).strip() + "</style>"
    return re.sub(r'<link rel="stylesheet" href="\.\./assets/css/([a-z]+\.css)[^"]*">', dentro, h)


def head(lg, titolo, descr, pagina, extra=""):
    pg = "" if pagina == "index.html" else pagina
    alt = "\n".join(f'  <link rel="alternate" hreflang="{l}" href="{ass(l + "/" + pg)}">' for l in LINGUE)
    canon = f'\n  <link rel="canonical" href="{URL}/{lg}/{pg}">\n  <meta property="og:url" content="{URL}/{lg}/{pg}">' if URL else ""
    return f"""<!DOCTYPE html>
<html lang="{lg}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{esc(titolo)}</title>
  <meta name="description" content="{esc(descr)}">
  <meta name="theme-color" content="#0f1113">{canon}
{alt}
  <link rel="alternate" hreflang="x-default" href="{ass('en/' + pg)}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="{esc(t('nome', lg))}">
  <meta property="og:locale" content="{OG_LOCALE[lg]}">
  <meta property="og:title" content="{esc(titolo)}">
  <meta property="og:description" content="{esc(descr)}">
  <meta property="og:image" content="{ass('assets/img/og.jpg')}">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="../assets/logo.svg" type="image/svg+xml">
  <link rel="preload" href="../assets/fonts/barlow-condensed-latin-800-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="../assets/css/sito.css?v={STILE}">
  <script>try{{localStorage.setItem('lingua','{lg}')}}catch(e){{}}</script>{extra}
</head>"""


def dati_gioco(lg):
    d = {"@context": "https://schema.org", "@type": "VideoGame", "name": t("nome", lg),
         "alternateName": [x for x in T["nome"] if x != t("nome", lg)],
         "description": t("descrizione", lg), "genre": ["Racing", "Simulation"],
         "gamePlatform": ["Web browser", "Android", "Meta Quest 3"], "applicationCategory": "Game",
         "operatingSystem": "Web, Android", "inLanguage": LINGUE, "softwareVersion": CFG["versione"],
         "playMode": ["SinglePlayer", "MultiPlayer"],
         "offers": {"@type": "Offer", "price": "0", "priceCurrency": "EUR"}}
    if URL:
        d["url"] = f"{URL}/{lg}/"
        d["image"] = f"{URL}/assets/img/og.jpg"
    d["publisher"] = {"@type": "Organization", "name": t("nome", lg), "url": f"{URL}/", "email": CFG["email"],
                      "contactPoint": {"@type": "ContactPoint", "contactType": "customer support", "email": CFG["email"], "availableLanguage": LINGUE}}
    if social.profili(CFG):
        d["sameAs"] = [u for _, u in social.profili(CFG)]
    return f'\n  <script type="application/ld+json">{json.dumps(d, ensure_ascii=False)}</script>'


def dati_faq(lg):
    faq = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [
        {"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in t("faq", lg)]}
    return f'\n  <script type="application/ld+json">{json.dumps(faq, ensure_ascii=False)}</script>'


SEZIONE = {"it": "articoli", "en": "articles", "de": "artikel"}
GUIDE = {"it": "Guide", "en": "Guides", "de": "Guides"}
GUIDE_LUNGO = {"it": "Guide e novità", "en": "Guides and news", "de": "Guides und Neuigkeiten"}
SCRIVICI = {"it": "Scrivici", "en": "Contact us", "de": "Schreib uns"}
CORRENTE = ' aria-current="true"'
GIOCA = CFG.get("gioco_web") or "index.html#piattaforme"
# pagina "Come si gioca": tutto quello che non serve in prima pagina (dal 27/12/2026 la prima pagina ha metà delle parole)
COME = {"it": "come-si-gioca-slot-car.html", "en": "how-to-play-slot-car-game.html", "de": "slotcar-spiel-so-gehts.html"}
IN_PRIMA = ("vm", "v2", "v5")   # le tre righe con immagine che restano in prima pagina


def barra(lg, pagina, home=True):
    pre = "" if home else "index.html"
    # voci che dicono dove portano (27/12/2026): Le città, Come si gioca, Dove si gioca, Classifiche, Sfida della settimana, Guide
    q = LINGUE.index(lg)
    link = f'<a href="{piste.CARTELLA[lg]}/">{esc(t("nav_citta", lg))}</a>'
    link += f'<a href="{COME[lg]}">{esc(t("nav_come", lg))}</a>'
    link += f'<a href="{pre}#piattaforme">{esc(t("nav_dove", lg))}</a>'
    link += f'<a href="{versioni.GARA["classifiche"][lg]}/">{esc(versioni.VOCI["classifiche"][q])}</a>'
    link += f'<a href="{versioni.GARA["sfida"][lg]}/">{esc(versioni.VOCI["sfida_lungo"][q])}</a>'
    link += f'<a href="{SEZIONE[lg]}/">{esc(GUIDE[lg])}</a>'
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
      <a class="btn btn-piccolo" href="{GIOCA}">{esc(t('ico_ora', lg))}</a>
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
      <a class="marchio" href="index.html#top">{LOGO}<span>{esc(t('nome', lg))}<sup class="tm">™</sup></span></a>
      <p>{esc(t('piede_testo', lg))}</p>
      <p class="fonti">{esc(t('piede_fonti', lg))}</p>
      <p class="fonti">{esc(t('piede_diritti', lg))}</p>
      {social.blocco_piede(t, lg, CFG, f"{URL}/{lg}/")}
    </div>
    <div class="piede-link">
      <a href="{ricerche.FILE['gioco'][lg]}">{esc(ricerche.VOCE['gioco'][LINGUE.index(lg)])}</a>
      <a href="{COME[lg]}">{esc(t('nav_come', lg))}</a>
      <a href="{ricerche.FILE['disegna'][lg]}">{esc(ricerche.VOCE['disegna'][LINGUE.index(lg)])}</a>
      <a href="{t('ses_file', lg)}">{esc(t('nav_luoghi', lg))}</a>
      <a href="{piste.CARTELLA[lg]}/">{esc(piste.tx("h1_elenco", lg))}</a>{f'<a href="{scarica.FILE[lg]}">{esc(scarica.TX["voce"][LINGUE.index(lg)])}</a>' if scarica.attivo(sys.modules[__name__]) else ""}
      <a href="{richiesta.FILE[lg]}">{esc(richiesta.tx("voce", lg))}</a>
      <a href="{versioni.GARA["classifiche"][lg]}/">{esc(versioni.VOCI["classifiche"][LINGUE.index(lg)])}</a>
      <a href="{versioni.GARA["sfida"][lg]}/">{esc(versioni.VOCI["sfida_lungo"][LINGUE.index(lg)])}</a>
      <a href="{SEZIONE[lg]}/">{esc(GUIDE_LUNGO[lg])}</a>
      <a href="{versioni.FILE[lg]}">{esc(versioni.VOCI["versioni"][LINGUE.index(lg)])}</a>
      <a href="{parere.FILE[lg]}">{esc(parere.TX["voce"][LINGUE.index(lg)])}</a>
      <a href="mailto:{CFG['email']}">{SCRIVICI[lg]}: {CFG['email']}</a>
      <a href="privacy.html">{esc(t('privacy', lg))}</a>
      <span class="lingue-piede">{" · ".join(f'<a href="../{l}/index.html" lang="{l}">{NOMI_LINGUA[l]}</a>' for l in LINGUE)}</span>
      <small class="stato-piede">{esc(versioni.TX["piede"][LINGUE.index(lg)].format(v=CFG['versione']))}</small>
      <small>© 2026 {esc(t('nome', lg))}™ – {esc(t('piede_riservati', lg))} · {esc(t('dl_versione', lg))} {CFG['versione']} · {esc(t('piede_meta', lg))}</small>
    </div>
  </div>
</footer>
<script src="../assets/js/sito.js?v={STILE}" defer></script>{f'''
<script src="../assets/js/consenso.js?v={STILE}" defer></script>''' if CFG.get("ga4") else ""}
</body>
</html>"""


# ---------- avviso per chi apre dal telefono ----------
def pagina_telefono(lg):
    indirizzo = f"{URL}/gioca/" if URL else GIOCA
    aperto = scarica.attivo(sys.modules[__name__])
    if aperto:
        app = (f'<a class="btn btn-grande" href="{scarica.FILE[lg]}#android">{esc(t("dl_btn", lg))}</a>'
               f'<p class="tel-nota">{esc(t("dl_versione", lg))} {CFG["scarica"]["versione"]} · {round(CFG["scarica"]["android"]["byte"] / 1e6)} MB</p>'
               f'<p class="tel-nota">{esc(t("tel_app_aperta", lg))}</p>')
    else:
        app = f'<span class="btn btn-spento">{esc(t("dl_presto", lg))}</span><p class="tel-nota">{esc(t("tel_app_presto", lg))}</p>'
    punti = "".join(f"<li>{SPUNTA}{esc(x)}</li>" for x in t("tel_punti", lg))
    # finché l'app non si scarica, il browser del telefono resta una scelta in evidenza
    if aperto:
        comunque = f'<p class="leggi"><a href="{GIOCA}" data-diretto>{esc(t("tel_comunque", lg))} →</a></p>'
    else:
        comunque = f'<p class="tel-comunque"><a class="btn btn-vuoto" href="{GIOCA}" data-diretto>{esc(t("tel_comunque", lg))}</a></p>'
    extra = '\n  <meta name="robots" content="noindex, follow">'
    return "\n".join([head(lg, t("tel_titolo_pagina", lg), t("tel_testo", lg), "telefono.html", extra),
                      '<body id="top" class="pagina-testo">', barra(lg, "telefono.html", home=False), f"""
<main class="contenitore stretto tel">
  <p class="occhiello">{esc(t('tel_occhiello', lg))}</p>
  <h1>{esc(t('tel_h1', lg))}</h1>
  <p class="guida">{esc(t('tel_testo', lg))}</p>
  <section class="tel-carta tel-app">
    <h2>{I_TEL}{esc(t('tel_app_t', lg))}</h2>
    <ul class="tel-punti">{punti}</ul>
    {app}
    <p class="tel-nota tel-iphone" hidden>{esc(t('tel_iphone', lg))}</p>
  </section>
  <section class="tel-carta">
    <h2>{I_WEB}{esc(t('tel_pc_t', lg))}</h2>
    <p>{esc(t('tel_pc_d', lg))}</p>
    <div class="tel-copia"><input type="text" readonly value="{indirizzo}" aria-label="{esc(t('tel_pc_t', lg))}"><button class="btn btn-piccolo" type="button" data-copia="{indirizzo}" data-fatto="{esc(t('tel_copiato', lg))}">{esc(t('tel_copia', lg))}</button></div>
    <p><button class="btn btn-vuoto btn-piccolo" type="button" data-invia="{indirizzo}" data-titolo="{esc(t('nome', lg))}" hidden>{esc(t('tel_invia', lg))}</button></p>
  </section>
  {avvisami.banner(sys.modules[__name__], lg)}
  {comunque}
</main>""", piede(lg)])


# ---------- pagina principale ----------
VETRINA = [("vm", "menu-italia"), ("v1", "sestri-baia"), ("v2", "sestri-tv"), ("vs", "scuola-italia"), ("v3", "sestri-mappa"), ("vp", "pilota-crea"), ("v4", "noto-strada"), ("v5", "verona-alto")]
GALLERIA = ["sestri-lungomare", "sestri-tramonto", "roma-gara", "sestri-basilica", "bologna-portici", "bologna-abitacolo", "sestri-rotonda"]
ICONE = {
    "f1": '<path d="M9 5h14v7a7 7 0 0 1-14 0z"/><path d="M9 7H5c0 4 2 6 5 6M23 7h4c0 4-2 6-5 6M16 19v5M11 27h10"/>',
    "f2": '<path d="M20 5a6 6 0 0 0-5.600 8.200L5 22.600 9.400 27l9.400-9.400A6 6 0 0 0 27 12l-4 4-4-1-1-4 4-4a6 6 0 0 0-2-2z"/>',
    "f3": '<circle cx="16" cy="18" r="10"/><path d="M16 18l5-5M13 4h6M16 4v4"/>',
    "f4": '<rect x="6" y="4" width="20" height="24" rx="3"/><path d="M6 12h20M6 20h20"/>',
    "f5": '<path d="M4 12a3 3 0 0 1 3-3h18a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3h-5l-2-3h-4l-2 3H7a3 3 0 0 1-3-3z"/><circle cx="11" cy="16" r="2.500"/><circle cx="21" cy="16" r="2.500"/>',
    "f6": '<path d="M4 24c5 0 5-14 12-14s7 14 12 14"/><path d="M4 28h24M10 20v8M22 20v8"/>',
}
PLAY = '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M6 4l11 6-11 6z" fill="currentColor"/></svg>'
I_WEB = '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="3" y="6" width="26" height="17" rx="2.500"/><path d="M11 28h10M16 23v5M3 11h26"/></svg>'
ICONA_VISORE = '<svg viewBox="0 0 32 32" aria-hidden="true">' + ICONE["f5"] + '</svg>'
I_TEL = '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="9" y="3" width="14" height="26" rx="3"/><path d="M14 25h4"/></svg>'
I_QUEST = '<svg viewBox="0 0 32 32" aria-hidden="true"><path d="M4 12a3 3 0 0 1 3-3h18a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3h-5l-2-3h-4l-2 3H7a3 3 0 0 1-3-3z"/></svg>'
I_ONLINE = '<svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="12"/><path d="M4 16h24M16 4c4 3.500 4 20.500 0 24M16 4c-4 3.500-4 20.500 0 24"/></svg>'
SPUNTA = '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10.5l4 4 8-9" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>'


def ritrovi(lg):
    """Tre porte verso i posti dove i giocatori tornano: sfida, classifiche, guide."""
    voci = [(f'{versioni.GARA["sfida"][lg]}/', "rit1"), (f'{versioni.GARA["classifiche"][lg]}/', "rit2"), (f"{SEZIONE[lg]}/", "rit3")]
    carte = "".join(f'<a class="carta ritrovo" href="{u}"><h3>{esc(t(k + "_t", lg))}</h3><p>{esc(t(k + "_d", lg))}</p><span>→</span></a>' for u, k in voci)
    return f'\n<section class="sezione ritrovi"><div class="contenitore"><h2 class="centro">{esc(t("rit_titolo", lg))}</h2><div class="carte tre">{carte}</div></div></section>'


def _pezzi(lg):
    """Le sezioni della vecchia prima pagina lunga, divise per nome: le usano la prima pagina e "Come si gioca"."""
    import re
    h = _tutto(lg)
    corpo = h[h.index("<main>") + 6:h.index("</main>")]
    pezzi = {}
    for blocco in re.split(r"\n(?=<section )", corpo):
        m = re.match(r'<section class="([^"]*)"(?: id="([^"]*)")?', blocco)
        if not m:
            continue
        nome = m.group(2) or m.group(1).split()[-1]
        if nome == "hero":
            blocco, stats = blocco.split('<div class="stats', 1)
            pezzi["stats"] = '<div class="stats' + stats
        pezzi[nome] = blocco
    righe = re.findall(r'\n  <article class="riga.*?</article>', pezzi["vetrina"], flags=re.S)
    assert len(righe) == len(VETRINA) and {"hero", "gioco", "citta", "caratteristiche", "in-arrivo", "immagini", "piattaforme", "scarica", "chi", "ritrovi", "domande"} <= set(pezzi), sorted(pezzi)

    def vetrina(quali):
        fuori = []
        for (v, _), r in zip(VETRINA, righe):
            if (v in IN_PRIMA) == quali:
                r = re.sub(r'<article class="riga contenitore(?: inversa)?"', f'<article class="riga contenitore{" inversa" if len(fuori) % 2 else ""}"', r, count=1)
                fuori.append(r)
        return '<section class="sezione scura" id="vetrina">' + "".join(fuori) + "\n</section>"
    pezzi["vetrina_prima"], pezzi["vetrina_resto"] = vetrina(True), vetrina(False)
    return pezzi


def pagina_home(lg):
    """Prima pagina corta: cos'è, tasto Gioca, tre immagini, le città, dove si gioca. Il resto sta in "Come si gioca"."""
    z = _pezzi(lg)
    altro = (f'\n<section class="sezione altro"><div class="contenitore stretto centro"><h2>{esc(t("altro_titolo", lg))}</h2>'
             f'<p class="guida">{esc(t("altro_testo", lg))}</p><p><a class="btn btn-vuoto" href="{COME[lg]}">{esc(t("nav_come", lg))} →</a></p></div></section>')
    return "\n".join([
        stile_in_pagina(head(lg, t("titolo_pagina", lg), t("descrizione", lg), "index.html",
             f'\n  <link rel="stylesheet" href="../assets/css/piste.css?v={STILE}">' + dati_gioco(lg))),
        '<body id="top">', barra(lg, "index.html"), "<main>",
        z["hero"], z["stats"], avvisami.banner(sys.modules[__name__], lg), z["vetrina_prima"], z["citta"], z["piattaforme"], altro, z["ritrovi"], "</main>", piede(lg)])


def pagina_come(lg):
    """Come si gioca: i tre passi, guida, viste, scuola, pilota, caratteristiche, immagini, domande."""
    import re
    z = _pezzi(lg)
    testa = z["gioco"].replace("<h2>", "<h1>", 1).replace("</h2>", "</h1>", 1)
    testa = testa.replace(f'<p class="occhiello">{esc(t("gioco_occhiello", lg))}</p>', f'<p class="occhiello">{esc(t("nav_come", lg))}</p>', 1)
    h = "\n".join([
        head(lg, t("come_titolo_pagina", lg), t("come_descr", lg), "__COME__",
             f'\n  <link rel="stylesheet" href="../assets/css/piste.css?v={STILE}">' + dati_faq(lg)),
        '<body id="top" class="pagina-come">', barra(lg, "__COME__", home=False), "<main>",
        testa, z["vetrina_resto"], z["caratteristiche"], z["immagini"], z["in-arrivo"], z["scarica"], z["chi"], z.get("community", ""), z["domande"],
        f'<p class="centro gioca-fondo"><a class="btn btn-grande" href="{GIOCA}">{PLAY}{esc(t("cta_gioca", lg))}</a> <a class="btn btn-vuoto" href="{parere.FILE[lg]}">{esc(parere.TX["voce"][LINGUE.index(lg)])}</a></p>', "</main>", piede(lg)])
    for l in LINGUE:
        h = h.replace(f"{URL}/{l}/__COME__", f"{URL}/{l}/{COME[l]}").replace(f'href="../{l}/__COME__"', f'href="../{l}/{COME[l]}"')
    assert "__COME__" not in h
    return h


def _tutto(lg):
    p = []
    p.append(head(lg, t("titolo_pagina", lg), t("descrizione", lg), "index.html",
                  f'\n  <link rel="stylesheet" href="../assets/css/piste.css?v={STILE}">' + dati_gioco(lg)))
    p.append('<body id="top">')
    p.append(barra(lg, "index.html"))
    stats = "".join(f'<div class="stat"><b>{t(f"stat{n}_n", lg)}</b><span>{esc(t(f"stat{n}_t", lg))}</span></div>' for n in range(1, 5))
    p.append(f"""
<main>
<section class="hero">
  {figura('sestri-alto', t('img_sestri-alto', lg), 'hero-img', True, 'eager')}
  <div class="hero-velo"></div>
  <div class="contenitore hero-in">
    <p class="occhiello">{esc(t('hero_occhiello', lg))}</p>
    <h1><span class="hero-nome">{esc(t('nome', lg))}</span>{t('hero_titolo', lg)}</h1>
    <p class="hero-testo">{esc(t('hero_testo', lg))}</p>
    <div class="azioni">
      <a class="btn btn-grande" href="{GIOCA}">{PLAY}{esc(t('cta_gioca', lg))}</a>
      <a class="btn btn-vuoto" href="{COME[lg]}">{esc(t('nav_come', lg))}</a>
    </div>
    <ul class="dove">
      <li class="si"><a href="{GIOCA}">{I_WEB}<span><b>{esc(t('ico_web', lg))}</b>{esc(t('ico_ora', lg))}</span></a></li>
      {'<li><a href="' + scarica.FILE[lg] + '#android">' if scarica.attivo(sys.modules[__name__]) else '<li class="presto">'}{I_TEL}<span><b>{esc(t('ico_tel', lg))}</b>{esc(t('dl_presto', lg))}</span>{'</a>' if scarica.attivo(sys.modules[__name__]) else ''}</li>
      {'<li><a href="' + scarica.FILE[lg] + '#quest">' if scarica.attivo(sys.modules[__name__]) else '<li class="presto">'}{I_QUEST}<span><b>{esc(t('ico_quest', lg))}</b>{esc(t('dl_presto', lg))}</span>{'</a>' if scarica.attivo(sys.modules[__name__]) else ''}</li>
      <li class="si"><a href="{GIOCA}">{I_ONLINE}<span><b>Online</b>{esc(t('ico_online', lg))}</span></a></li>
    </ul>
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
  <h2 class="solo-voce">{esc(t("nav_come", lg))}</h2>
  <ol class="contenitore passi">{passi}</ol>
</section>
<section class="sezione scura" id="vetrina">""")
    for k, (v, img) in enumerate(VETRINA):
        punti = "".join(f"<li>{SPUNTA}{esc(x)}</li>" for x in t(f"{v}_punti", lg))
        p.append(f"""
  <article class="riga contenitore{' inversa' if k % 2 else ''}">
    <figure class="riga-img"><a href="../assets/img/{loc(img, lg)}-1600.webp?i=4" data-galleria="v" data-didascalia="{esc(t('img_' + img, lg))}">{figura(loc(img, lg), t('img_' + img, lg))}</a></figure>
    <div class="riga-testo">
      <p class="occhiello">{esc(t(v + '_occhiello', lg))}</p>
      <h2>{esc(t(v + '_titolo', lg))}</h2>
      <p>{esc(t(v + '_testo', lg))}</p>
      <ul class="spunte">{punti}</ul>{f'<p class="leggi"><a href="{t("ses_file", lg)}">{esc(t("v1_link", lg))} →</a></p>' if v == "v1" else ""}
    </div>
  </article>""")
    carte = "".join(f'<li class="carta"><svg viewBox="0 0 32 32" aria-hidden="true">{ICONE[f]}</svg><h3>{esc(t(f + "_t", lg))}</h3><p>{esc(t(f + "_d", lg))}</p></li>' for f in ICONE)
    p.append(f"""
</section>{piste.sezione_citta(sys.modules[__name__], lg)}
<section class="sezione" id="caratteristiche">
  <div class="contenitore stretto centro">
    <p class="occhiello">{esc(t('car_occhiello', lg))}</p>
    <h2>{esc(t('car_titolo', lg))}</h2>
  </div>
  <ul class="contenitore carte">{carte}</ul>
</section>
<section class="sezione arrivo" id="in-arrivo">
  <div class="contenitore arrivo-in">
    <figure>{figura('pisa-strada', t('img_pisa-strada', lg))}</figure>
    <div>
      <p class="occhiello">{esc(t('arr_occhiello', lg))}</p>
      <h2>{esc(t('arr_titolo', lg))}</h2>
      <dl>{"".join(f'<dt>{esc(t(f"arr{n}_t", lg))}</dt><dd>{esc(t(f"arr{n}_d", lg))}</dd>' for n in (1, 2, 3))}</dl>
    </div>
  </div>
</section>""")
    gal = "".join(
        f'<a class="g{i}" href="../assets/img/{loc(g, lg)}-1600.webp?i=4" data-galleria="g" data-didascalia="{esc(t("img_" + g, lg))}">{figura(loc(g, lg), "", "", False)}<span>{esc(t("img_" + g, lg))}</span></a>'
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
    {piattaforma('web', 'web_t', 'web_sub', 'web_punti', 'sestri-tv')}
    {piattaforma('tel', 'tel_t', 'tel_sub', 'tel_punti', 'bologna-portici')}
    {piattaforma('quest', 'quest_t', 'quest_sub', 'quest_punti', 'bologna-abitacolo')}
  </div>
</section>""")

    aperto = scarica.attivo(sys.modules[__name__])

    def bottone(app):
        if aperto:
            return (f'<a class="btn" href="{scarica.FILE[lg]}#{app}">{esc(t("dl_btn", lg))}</a>'
                    f'<small>{esc(t("dl_versione", lg))} {CFG["scarica"]["versione"]} · {round(CFG["scarica"][app]["byte"] / 1e6)} MB</small>')
        return f'<span class="btn btn-spento" aria-disabled="true">{esc(t("dl_presto", lg))}</span>'
    # pulsante "Gioca nel browser": compare solo se config.json ha gioco_web
    web = ""
    if CFG.get("gioco_web"):
        web = (f'<div class="contenitore web-gioca">{I_WEB}<div><h3>{esc(t("dl_web", lg))}</h3><p>{esc(t("dl_web_nota", lg).format(v=CFG["versione"]))}</p></div>'
               f'<a class="btn btn-grande" href="{esc(CFG["gioco_web"])}">{PLAY}{esc(t("cta_gioca", lg))}</a></div>')
    nota = "" if aperto else f'<p class="nota">{esc(t("dl_nota_presto", lg))}</p>'
    p.append(f"""
<section class="sezione scarica" id="scarica">
  <div class="cordolo" aria-hidden="true"></div>
  <div class="contenitore stretto centro">
    <p class="occhiello">{esc(t('dl_occhiello', lg))}</p>
    <h2>{esc(t('dl_titolo', lg))}</h2>
    <p class="guida">{esc(t('dl_testo', lg))}</p>
  </div>
  {web}
  <div class="contenitore dls">
    <div class="dl">
      <svg viewBox="0 0 48 32" aria-hidden="true"><path d="M6 6h36a4 4 0 0 1 4 4v12a4 4 0 0 1-4 4H32l-4-5h-8l-4 5H6a4 4 0 0 1-4-4V10a4 4 0 0 1 4-4z"/></svg>
      <h3>{esc(t('dl_quest', lg))}</h3>
      {bottone('quest')}
    </div>
    <div class="dl">
      <svg viewBox="0 0 48 32" aria-hidden="true"><rect x="16" y="1" width="16" height="30" rx="3"/><path d="M22 27h4"/></svg>
      <h3>{esc(t('dl_tel', lg))}</h3>
      {bottone('android')}
    </div>
  </div>
  <div class="contenitore stretto centro">{nota}</div>{avvisami.banner(sys.modules[__name__], lg)}
</section>""")
    domande = "".join(f"<details><summary>{esc(d)}</summary><p>{esc(r)}</p></details>" for d, r in t("faq", lg))
    p.append(f"""
<section class="sezione scura chi" id="chi">
  <div class="contenitore stretto centro">
    <p class="occhiello">{esc(t('chi_occhiello', lg))}</p>
    <h2>{esc(t('chi_titolo', lg))}</h2>
    <p class="guida">{esc(t('chi_testo', lg))}</p>
  </div>
</section>{social.sezione_home(t, lg, CFG, f"{URL}/{lg}/")}{ritrovi(lg)}
<section class="sezione scura" id="domande">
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
    p = [head(lg, f"{t('privacy', lg)} · {t('nome', lg)}", t("privacy_descr", lg), "privacy.html"),
         '<body id="top" class="pagina-testo">', barra(lg, "privacy.html", home=False),
         f'<main class="contenitore stretto testo"><a class="indietro" href="index.html">← {esc(t("torna", lg))}</a>',
         privacy_html(lg), "</main>", piede(lg)]
    return "\n".join(p)


def pagina_versioni(lg):
    """Stato delle piattaforme e cronologia: gli indirizzi cambiano per lingua, quindi canonical e lingue vanno corretti."""
    h = versioni.pagina(sys.modules[__name__], lg)
    for l in LINGUE:
        h = h.replace(f'{URL}/{l}/{versioni.FILE[lg]}', f'{URL}/{l}/{versioni.FILE[l]}').replace(f'href="../{l}/__VERSIONI__"', f'href="../{l}/{versioni.FILE[l]}"')
    return h


def pagina_sestri(lg):
    f = t("ses_file", lg)
    luogo = {"@context": "https://schema.org", "@type": "Article", "headline": t("ses_h1", lg),
             "description": t("ses_descr", lg), "inLanguage": lg, "dateModified": CFG["data"],
             "about": {"@type": "Place", "name": "Sestri Levante", "address": {"@type": "PostalAddress", "addressRegion": "Liguria", "addressCountry": "IT"}}}
    if URL:
        luogo["image"] = f"{URL}/assets/img/sestri-alto-1600.webp"
        luogo["mainEntityOfPage"] = f"{URL}/{lg}/{f}"
    extra = f'\n  <script type="application/ld+json">{json.dumps(luogo, ensure_ascii=False)}</script>'
    blocchi = "".join(f"""
  <article class="riga contenitore{' inversa' if k % 2 else ''}">
    <figure class="riga-img"><a href="../assets/img/{loc(img, lg)}-1600.webp?i=4" data-galleria="s" data-didascalia="{esc(t('img_' + img, lg))}">{figura(loc(img, lg), t('img_' + img, lg))}</a></figure>
    <div class="riga-testo"><h2>{esc(t(f'ses_s{k + 1}_t', lg))}</h2><p>{esc(t(f'ses_s{k + 1}_d', lg))}</p></div>
  </article>""" for k, img in enumerate(["sestri-mappa", "sestri-basilica", "sestri-lungomare"]))
    return "\n".join([head(lg, t("ses_titolo_pagina", lg), t("ses_descr", lg), f, extra), '<body id="top">', barra(lg, f, home=False), f"""
<main>
<section class="hero hero-basso">
  {figura('sestri-baia', t('img_sestri-baia', lg), 'hero-img', True, 'eager')}
  <div class="hero-velo"></div>
  <div class="contenitore hero-in">
    <p class="occhiello">{esc(t('ses_occhiello', lg))}</p>
    <h1>{esc(t('ses_h1', lg))}</h1>
    <p class="hero-testo">{esc(t('ses_intro', lg))}</p>
    <div class="azioni"><a class="btn btn-grande" href="{GIOCA}">{PLAY}{esc(t('cta_gioca', lg))}</a></div>
  </div>
</section>
<section class="sezione scura">{blocchi}
</section>
<section class="sezione">
  <div class="contenitore stretto centro">
    <h2>{esc(t('ses_cta_t', lg))}</h2>
    <p class="guida">{esc(t('ses_cta_d', lg))}</p>
    <div class="azioni centrate"><a class="btn btn-grande" href="{GIOCA}">{PLAY}{esc(t('cta_gioca', lg))}</a><a class="btn btn-vuoto" href="index.html">{esc(t('torna', lg))}</a></div>
    <p class="fonti">{esc(t('piede_fonti', lg))}</p>
  </div>
</section>
</main>""", piede(lg)])


RADICE = """<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Italy Slot Car</title>
<meta name="description" content="Italy Slot Car: gioco di slot car in scala 1:32 sulle strade vere di dodici città italiane. Gratis nel browser, presto su Android e Meta Quest 3.">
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




def parti_cms():
    """Testata e piede con indirizzi assoluti, per le pagine degli articoli servite da PHP (cms/)."""
    import re
    fuori = {}
    for lg in LINGUE:
        def assoluti(h, lg=lg):
            h = h.replace('="../', '="/')
            return re.sub(r'(href|src)="(?!/|https?:|#|mailto:)([^"]*)"', lambda m: f'{m.group(1)}="/{lg}/{m.group(2).lstrip("./")}"', h)
        fuori[lg] = {
            "barra": assoluti(barra(lg, "__PAGINA__", home=False)),
            "piede": assoluti(piede(lg)),
            "nome": t("nome", lg),
            "gioca": t("ico_ora", lg),
        }
    return {"url": URL, "versione": STILE, "lingue": LINGUE, "sezione": SEZIONE, "parti": fuori}


def main():
    qui_b = sys.modules[__name__]
    scarica.accendi(qui_b, T, versioni.TX, ricerche.GIOCO, avvisami.TX)
    json.dump(CFG["scarica"] if scarica.attivo(qui_b) else {"modo": "spento"}, open(os.path.join(SITO, "cms", "scarica.json"), "w", encoding="utf-8"), indent=1)
    for lg in LINGUE:
        os.makedirs(os.path.join(SITO, lg), exist_ok=True)
        open(os.path.join(SITO, lg, "index.html"), "w", encoding="utf-8").write(pagina_home(lg))
        open(os.path.join(SITO, lg, COME[lg]), "w", encoding="utf-8").write(pagina_come(lg))
        open(os.path.join(SITO, lg, "privacy.html"), "w", encoding="utf-8").write(pagina_privacy(lg))
        open(os.path.join(SITO, lg, "telefono.html"), "w", encoding="utf-8").write(pagina_telefono(lg))
        open(os.path.join(SITO, lg, avvisami.FILE[lg]), "w", encoding="utf-8").write(avvisami.pagina(sys.modules[__name__], lg))
        if scarica.attivo(qui_b):
            open(os.path.join(SITO, lg, scarica.FILE[lg]), "w", encoding="utf-8").write(scarica.pagina(qui_b, lg))
        open(os.path.join(SITO, lg, parere.FILE[lg]), "w", encoding="utf-8").write(parere.pagina(sys.modules[__name__], lg))
        open(os.path.join(SITO, lg, versioni.FILE[lg]), "w", encoding="utf-8").write(pagina_versioni(lg))
        ricerche.scrivi(sys.modules[__name__], lg)
        open(os.path.join(SITO, lg, t("ses_file", lg)), "w", encoding="utf-8").write(pagina_sestri(lg))
    open(os.path.join(SITO, "index.html"), "w", encoding="utf-8").write(RADICE)
    consenso.scrivi(os.path.join(SITO, "assets", "js", "consenso.js"), CFG.get("ga4"))
    open(os.path.join(SITO, "assets", "logo.svg"), "w", encoding="utf-8").write(
        LOGO.replace('class="logo" ', 'xmlns="http://www.w3.org/2000/svg" ').replace(' aria-hidden="true"', ""))
    json.dump({"versione": CFG["versione"], "data": CFG["data"]},
              open(os.path.join(SITO, "versione.json"), "w"), ensure_ascii=False)
    if URL:
        pagine = ["", "sestri-levante.html", "privacy.html"]
        righe = []
        for pg in pagine:
            for lg in LINGUE:
                alt = "".join(f'<xhtml:link rel="alternate" hreflang="{l}" href="{URL}/{l}/{pg}"/>' for l in LINGUE)
                righe.append(f"<url><loc>{URL}/{lg}/{pg}</loc><lastmod>{CFG['data']}</lastmod>{alt}</url>")
        fisse = [{l: f"/{l}/{ricerche.FILE[k][l]}" for l in LINGUE} for k in ("gioco", "disegna")] + [{l: f"/{l}/{COME[l]}" for l in LINGUE}, {l: f"/{l}/{versioni.FILE[l]}" for l in LINGUE}, {l: f"/{l}/{parere.FILE[l]}" for l in LINGUE}, {l: f"/{l}/{richiesta.FILE[l]}" for l in LINGUE}] + ([{l: f"/{l}/{avvisami.FILE[l]}" for l in LINGUE}] if avvisami.attivo(sys.modules[__name__]) else []) + ([{l: f"/{l}/{scarica.FILE[l]}" for l in LINGUE}] if scarica.attivo(qui_b) else []) + [{l: f"/{l}/{versioni.GARA[k][l]}/" for l in LINGUE} for k in ("classifiche", "sfida")]
        for qui, tutte in [(v[l], v) for v in fisse for l in LINGUE] + piste.genera(sys.modules[__name__]):
            alt = "".join(f'<xhtml:link rel="alternate" hreflang="{l}" href="{URL}{tutte[l]}"/>' for l in LINGUE)
            righe.append(f"<url><loc>{URL}{qui}</loc><lastmod>{CFG['data']}</lastmod>{alt}</url>")
        righe.append(f"<url><loc>{URL}/gioca/</loc><lastmod>{CFG['data']}</lastmod></url>")
        open(os.path.join(SITO, "sitemap.xml"), "w", encoding="utf-8").write(
            '<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">\n'
            + "\n".join(righe) + "\n</urlset>\n")
        open(os.path.join(SITO, "robots.txt"), "w", encoding="utf-8").write(
            # chi ha un gruppo suo non legge quello di "*": per questo i divieti sono ripetuti
            "User-agent: *\nAllow: /\nDisallow: /gioco-web/\nDisallow: /adminV1/\n\n# Assistenti e motori AI: benvenuti\n"
            + "".join(f"User-agent: {b}\n" for b in BOT_AI) + "Allow: /\nDisallow: /gioco-web/\nDisallow: /adminV1/\n\n"
            "# Scarica molto e non porta visitatori (come su duepassisestrilevante.it)\nUser-agent: Bytespider\nDisallow: /\n\n"
            f"Sitemap: {URL}/sitemap.xml\nSitemap: {URL}/sitemap-articoli.php\n")
    os.makedirs(os.path.join(SITO, "cms"), exist_ok=True)
    json.dump(parti_cms(), open(os.path.join(SITO, "cms", "parti.json"), "w", encoding="utf-8"), ensure_ascii=False)
    print("ok:", ", ".join(LINGUE))


if __name__ == "__main__":
    main()

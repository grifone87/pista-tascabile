"""Pagina "Scarica le app" (Android e Meta Quest 3). Si comanda da config.json, voce "scarica":
  modo "spento": niente pagina, i testi restano "in arrivo". "iscrizione": serve un'email confermata o Google. "aperto": scarica chiunque.
  versione, android/quest: {file, byte, sha256}. Dove stanno i file lo decide il server (config/locale.php "r2", oppure "base" qui).
Accendendola cambiano da soli anche i testi delle altre pagine (accendi)."""
FILE = {"it": "scarica-gioco-slot-car.html", "en": "download-slot-car-game.html", "de": "slotcar-spiel-download.html"}
APP = ("android", "quest")
TX = {
    "titolo": ("Scarica il gioco di slot car per Android e Quest 3 · Italy Slot Car", "Download the slot car game for Android and Quest 3 · Italy Slot Car", "Slotcar-Spiel für Android und Quest 3 laden · Italy Slot Car"),
    "descr": ("Scarica gratis Italy Slot Car per telefono Android e Meta Quest 3: dodici città italiane in scala 1:32. Peso, requisiti e come si installa, passo per passo.",
              "Download Italy Slot Car free for Android phones and Meta Quest 3: twelve Italian cities at 1:32 scale. File size, requirements and how to install it.",
              "Lade Italy Slot Car kostenlos für Android-Handys und Meta Quest 3: zwölf italienische Städte im Maßstab 1:32. Dateigröße, Voraussetzungen und Installation."),
    "h1": ("Scarica Italy Slot Car", "Download Italy Slot Car", "Italy Slot Car herunterladen"),
    "intro": ("Le dodici città su telefono Android e su Meta Quest 3, gratis. È una versione di prova: il file si scarica da qui, non da uno store.",
              "All twelve cities on Android phones and Meta Quest 3, for free. This is a test version: the file comes from here, not from a store.",
              "Alle zwölf Städte auf Android-Handys und Meta Quest 3, kostenlos. Es ist eine Testversion: Die Datei kommt von hier, nicht aus einem Store."),
    "acc_t": ("Prima iscriviti, è gratis", "Sign up first, it's free", "Melde dich zuerst an, es ist kostenlos"),
    "acc_d": ("Usa la stessa email del gioco, se sei già iscritto. L'email serve solo a darti il file: niente pubblicità.",
              "If you have already signed up, use the same email as in the game. We need it only to give you the file: no advertising.",
              "Wenn du schon angemeldet bist, nimm die E-Mail aus dem Spiel. Wir brauchen sie nur, um dir die Datei zu geben: keine Werbung."),
    "eta": ("Ho almeno 14 anni, oppure un genitore è d'accordo e questa è la sua email.", "I am at least 16, or a parent has agreed and this is their email.", "Ich bin mindestens 16, oder ein Elternteil ist einverstanden und das ist dessen E-Mail."),
    "google": ("Continua con Google", "Continue with Google", "Weiter mit Google"),
    "oppure": ("oppure", "or", "oder"),
    "email": ("La tua email", "Your email", "Deine E-Mail"),
    "manda": ("Mandami il link", "Send me the link", "Link schicken"),
    "posta": ("Guarda la posta: ti abbiamo mandato un link. Aprilo su questo dispositivo e torni qui. Se non lo vedi, cerca nella posta indesiderata.",
              "Check your inbox: we sent you a link. Open it on this device and you will come back here. If you can't see it, check your spam folder.",
              "Schau in dein Postfach: Wir haben dir einen Link geschickt. Öffne ihn auf diesem Gerät, dann kommst du hierher zurück. Nichts da? Schau im Spam-Ordner nach."),
    "conferma": ("Scrivi l'email a cui è arrivato il link e premi di nuovo.", "Enter the email that received the link and press again.", "Gib die E-Mail ein, an die der Link ging, und drücke noch einmal."),
    "entra": ("Conferma", "Confirm", "Bestätigen"),
    "dentro": ("Fatto. Ora scegli il tuo dispositivo.", "Done. Now pick your device.", "Fertig. Wähle jetzt dein Gerät."),
    "prima": ("Iscriviti qui sopra per scaricare.", "Sign up above to download.", "Melde dich oben an, um herunterzuladen."),
    "privacy": ("Cosa salviamo", "What we store", "Was wir speichern"),
    "android": ("Telefono Android", "Android phone", "Android-Handy"),
    "quest": ("Meta Quest 3", "Meta Quest 3", "Meta Quest 3"),
    "b_android": ("Scarica per Android", "Download for Android", "Für Android laden"),
    "b_quest": ("Scarica per Quest 3", "Download for Quest 3", "Für Quest 3 laden"),
    "dati": ("Versione {v} · {mb} MB", "Version {v} · {mb} MB", "Version {v} · {mb} MB"),
    "serve_android": ("Android 8 o successivo. Meglio con il Wi-Fi. Tieni liberi 1,5 GB.", "Android 8 or later. Wi-Fi recommended. Keep 1.5 GB free.", "Android 8 oder neuer. Am besten im WLAN. Halte 1,5 GB Speicher frei."),
    "serve_quest": ("Quest 3, un computer Windows o Mac e un cavo USB-C per i dati. Tieni liberi 1,5 GB.", "Quest 3, a Windows or Mac computer and a USB-C data cable. Keep 1.5 GB free.", "Quest 3, ein Windows- oder Mac-Computer und ein USB-C-Datenkabel. Halte 1,5 GB Speicher frei."),
    "come_android": ("Come si installa sul telefono", "How to install it on your phone", "So installierst du es auf dem Handy"),
    "p_android": (["Apri questa pagina dal telefono e scarica il file.",
                   "Aprilo. Android chiede di autorizzare le app da questa fonte: tocca Impostazioni, consenti al browser e torna indietro.",
                   "Tocca Installa. Se Play Protect propone un controllo, lascialo fare.",
                   "Apri Italy Slot Car. Per sicurezza puoi togliere di nuovo l'autorizzazione al browser."],
                  ["Open this page on your phone and download the file.",
                   "Open it. Android asks you to allow apps from this source: tap Settings, allow your browser and go back.",
                   "Tap Install. If Play Protect offers a scan, let it run.",
                   "Open Italy Slot Car. To be safe, you can switch the browser permission off again."],
                  ["Öffne diese Seite auf dem Handy und lade die Datei.",
                   "Öffne sie. Android fragt, ob Apps aus dieser Quelle erlaubt sind: Tippe auf Einstellungen, erlaube es deinem Browser und geh zurück.",
                   "Tippe auf Installieren. Wenn Play Protect eine Prüfung anbietet, lass sie laufen.",
                   "Öffne Italy Slot Car. Zur Sicherheit kannst du dem Browser die Erlaubnis danach wieder entziehen."]),
    "come_quest": ("Come si installa sul Quest 3", "How to install it on Quest 3", "So installierst du es auf der Quest 3"),
    "avviso_quest": ("È un'installazione per esperti. Meta chiede un account sviluppatore verificato e almeno 18 anni. Se non fa per te, gioca nel browser.",
                     "This one is for experienced users. Meta requires a verified developer account and a minimum age of 18. If that is not for you, play in your browser.",
                     "Das ist etwas für Erfahrene. Meta verlangt ein verifiziertes Entwicklerkonto und ein Mindestalter von 18 Jahren. Wenn das nichts für dich ist, spiel im Browser."),
    "p_quest": (["Crea un account sviluppatore Meta, che è gratuito, ed entra in un'organizzazione o creane una.",
                 "Nell'app Meta Horizon del telefono apri le impostazioni del visore e accendi Modalità sviluppatore.",
                 "Sul computer installa Meta Quest Developer Hub, collega il visore con il cavo e accetta il debug USB nel visore.",
                 "Scarica il file sul computer e installalo dal gestore dei dispositivi di Meta Quest Developer Hub.",
                 "Nel visore apri Libreria, poi Origini sconosciute, poi Italy Slot Car."],
                ["Create a Meta developer account, which is free, and join or create an organisation.",
                 "In the Meta Horizon app on your phone, open the headset settings and turn on Developer Mode.",
                 "On your computer, install Meta Quest Developer Hub, connect the headset with the cable and accept USB debugging in the headset.",
                 "Download the file on the computer and install it from the device manager in Meta Quest Developer Hub.",
                 "In the headset open Library, then Unknown Sources, then Italy Slot Car."],
                ["Erstelle ein kostenloses Meta-Entwicklerkonto und tritt einer Organisation bei oder gründe eine.",
                 "Öffne in der Meta-Horizon-App auf dem Handy die Einstellungen der Brille und schalte den Entwicklermodus ein.",
                 "Installiere am Computer Meta Quest Developer Hub, verbinde die Brille mit dem Kabel und erlaube in der Brille das USB-Debugging.",
                 "Lade die Datei auf den Computer und installiere sie über die Geräteverwaltung von Meta Quest Developer Hub.",
                 "Öffne in der Brille die Bibliothek, dann Unbekannte Quellen, dann Italy Slot Car."]),
    "impronta": ("Impronta SHA-256, per controllare che il file sia il nostro", "SHA-256 checksum, to verify the file is ours", "SHA-256-Prüfsumme, um zu prüfen, dass die Datei von uns ist"),
    "nuove": ("Le versioni nuove escono qui: scarichi il file e lo installi sopra quello vecchio.", "New versions are published here: download the file and install it over the old one.", "Neue Versionen erscheinen hier: Datei laden und über die alte installieren."),
    "errore": ("Non ci siamo riusciti. Riprova tra poco.", "That didn't work. Please try again shortly.", "Das hat nicht geklappt. Versuch es gleich noch einmal."),
    "limite": ("Hai già scaricato molte volte oggi. Riprova domani.", "You have already downloaded many times today. Try again tomorrow.", "Du hast heute schon oft heruntergeladen. Versuch es morgen wieder."),
    "popup": ("Il browser ha bloccato la finestra di Google: permetti i popup e riprova.", "Your browser blocked the Google window: allow pop-ups and try again.", "Der Browser hat das Google-Fenster blockiert: Erlaube Pop-ups und versuch es noch einmal."),
    "manca": ("Spunta prima la casella dell'età.", "Tick the age box first.", "Setze zuerst das Häkchen beim Alter."),
    "scade": ("Il link è scaduto o è già stato usato. Chiedine uno nuovo.", "This link has expired or was already used. Ask for a new one.", "Dieser Link ist abgelaufen oder wurde schon benutzt. Fordere einen neuen an."),
    "prova": ("Versione di prova {v}", "Test version {v}", "Testversion {v}"),
    "voce": ("Scarica le app", "Download the apps", "Apps herunterladen"),
    "nojs": ("Per scaricare serve JavaScript.", "Downloading needs JavaScript.", "Zum Herunterladen wird JavaScript benötigt."),
}
# Solo con modo "iscrizione". __CHI__ = fornitore dei file (DOVE).
_COMUNE = {
    "it": "Quando scarichi un'app, il nostro server aggiunge uno al totale del giorno, diviso per app e lingua. {chi}",
    "en": "When you download an app, our server adds one to the day's total, split by app and language. {chi}",
    "de": "Wenn du eine App lädst, erhöht unser Server die Tagessumme um eins, getrennt nach App und Sprache. {chi}",
}
_CHI = {
    "r2": {"it": "Il file arriva dai server di Cloudflare (Cloudflare, Inc.), che riceve il tuo indirizzo IP e i dati tecnici della richiesta, come il tipo di browser e l'ora, ma non la tua email. Lavora per nostro conto e può trattare dati anche fuori dall'Unione Europea, con le garanzie previste dal GDPR (EU-US Data Privacy Framework e clausole contrattuali standard).",
           "en": "The file comes from the servers of Cloudflare (Cloudflare, Inc.), which receives your IP address and the technical data of the request, such as the browser type and the time, but not your email. It works on our behalf and may process data outside the European Union, with the safeguards required by the GDPR (EU-US Data Privacy Framework and standard contractual clauses).",
           "de": "Die Datei kommt von den Servern von Cloudflare (Cloudflare, Inc.). Cloudflare erhält deine IP-Adresse und die technischen Daten der Anfrage, etwa Browsertyp und Uhrzeit, aber nicht deine E-Mail. Es arbeitet in unserem Auftrag und kann Daten auch außerhalb der Europäischen Union verarbeiten, mit den von der DSGVO vorgesehenen Garantien (EU-US Data Privacy Framework und Standardvertragsklauseln)."},
    "github": {"it": "Il file arriva dai server di GitHub (GitHub, Inc.), che riceve il tuo indirizzo IP e i dati tecnici della richiesta, come il tipo di browser e l'ora, e li tratta secondo la propria informativa. La tua email non gli arriva.",
               "en": "The file comes from the servers of GitHub (GitHub, Inc.), which receives your IP address and the technical data of the request, such as the browser type and the time, and handles them under its own privacy statement. It does not receive your email.",
               "de": "Die Datei kommt von den Servern von GitHub (GitHub, Inc.). GitHub erhält deine IP-Adresse und die technischen Daten der Anfrage, etwa Browsertyp und Uhrzeit, und verarbeitet sie nach seiner eigenen Datenschutzerklärung. Deine E-Mail erhält es nicht."},
}
_ISCR = {
    "it": """Per scaricare le app ti iscrivi con un'email da confermare o con Google, come nel gioco: è lo stesso accesso, gestito da Google Firebase. L'email serve a darti il file che chiedi (art. 6, par. 1, lett. b GDPR); non la mettiamo in nessun elenco e non registriamo chi scarica cosa. Se hai meno di 14 anni, l'email deve essere quella di un genitore che è d'accordo. Se vuoi togliere l'accesso, usa "Elimina il mio accesso" nella [pagina di accesso](../entra/?lg=it&togli=1).""",
    "en": """To download the apps you sign up with an email to confirm or with Google, as in the game: it is the same sign-in, run by Google Firebase. We use the email to give you the file you ask for (Art. 6(1)(b) GDPR); we put it on no list and do not record who downloads what. If you are under 16, the email must be that of a parent who has agreed. To remove your sign-in, use "Delete my sign-in" on the [sign-in page](../entra/?lg=en&togli=1).""",
    "de": """Um die Apps zu laden, meldest du dich wie im Spiel mit einer E-Mail zum Bestätigen oder mit Google an: Es ist derselbe Zugang, betrieben von Google Firebase. Wir nutzen die E-Mail, um dir die gewünschte Datei zu geben (Art. 6 Abs. 1 Buchst. b DSGVO); wir setzen sie auf keine Liste und halten nicht fest, wer was lädt. Wenn du unter 16 bist, muss es die E-Mail eines Elternteils sein, der einverstanden ist. Zum Entfernen nutzt du "Meinen Zugang löschen" auf der [Anmeldeseite](../entra/?lg=de&togli=1).""",
}
_TIT = {"it": "### Scaricare le app", "en": "### Downloading the apps", "de": "### Die Apps herunterladen"}

# Testi delle altre pagine che dicono "in arrivo": (prima, dopo). accendi() li cambia e si ferma se uno non c'è più.
CAMBI = (
    ("Android e Meta Quest 3 in arrivo", "App per Android e Meta Quest 3"),
    ("Android and Meta Quest 3 coming soon", "Apps for Android and Meta Quest 3"),
    ("Android und Meta Quest 3 demnächst", "Apps für Android und Meta Quest 3"),
    ("Gratis nel browser, in arrivo su Android e Quest 3.", "Gratis nel browser, su Android e su Quest 3."),
    ("Free in your browser, coming to Android and Quest 3.", "Free in your browser, on Android and on Quest 3."),
    ("Kostenlos im Browser, bald für Android und Quest 3.", "Kostenlos im Browser, für Android und für Quest 3."),
    ("La versione completa è in arrivo per Meta Quest 3 e Android.", "Ci sono anche le app per Android e Meta Quest 3, sempre in versione di prova."),
    ("The full version is coming to Meta Quest 3 and Android.", "There are apps for Android and Meta Quest 3 too, also as test versions."),
    ("Die Vollversion kommt für Meta Quest 3 und Android.", "Es gibt auch Apps für Android und Meta Quest 3, ebenfalls als Testversion."),
    ("Le app per telefono Android e Meta Quest 3 arriveranno più avanti.", "Se vuoi, puoi scaricare le app per telefono Android e Meta Quest 3."),
    ("Apps for Android phones and Meta Quest 3 will follow later.", "If you like, you can download the apps for Android phones and Meta Quest 3."),
    ("Apps für Android-Handys und Meta Quest 3 folgen später.", "Wenn du magst, kannst du die Apps für Android-Handys und Meta Quest 3 laden."),
    ("Nel browser si gioca solo dal computer, con la tastiera. L’app per Android e quella per Meta Quest 3 sono in arrivo.", "Sì, con l’app per Android. Nel browser si gioca meglio su computer, con la tastiera. C’è anche l’app per Meta Quest 3."),
    ("Not in the phone’s browser: you play on a computer with a keyboard. Apps for Android and Meta Quest 3 are on the way.", "Yes, with the Android app. In the browser it plays best on a computer with a keyboard. There is an app for Meta Quest 3 too."),
    ("Nicht im Handy-Browser: Du spielst am Computer mit Tastatur. Die Apps für Android und Meta Quest 3 kommen noch.", "Ja, mit der Android-App. Im Browser spielst du am besten am Computer mit Tastatur. Es gibt auch eine App für Meta Quest 3."),
    ("cosa arriva su Android e Meta Quest 3", "quali app ci sono per Android e Meta Quest 3"),
    ("what is coming to Android and Meta Quest 3", "which apps there are for Android and Meta Quest 3"),
    ("was für Android und Quest 3 kommt", "welche Apps es für Android und Quest 3 gibt"),
    ("L'app per telefono è in preparazione.", "Dodici città, gratis. Si scarica da questo sito."),
    ("The phone app is in the works.", "Twelve cities, for free. Download it from this site."),
    ("Die App fürs Handy ist in Arbeit.", "Zwölf Städte, kostenlos. Du lädst sie von dieser Website."),
    ("Italy Slot Car arriva su Android e Meta Quest 3.", "Italy Slot Car è anche un'app per Android e Meta Quest 3."),
    ("Italy Slot Car is coming to Android and Meta Quest 3.", "Italy Slot Car is also an app for Android and Meta Quest 3."),
    ("Italy Slot Car kommt auf Android und Meta Quest 3.", "Italy Slot Car gibt es auch als App für Android und Meta Quest 3."),
    ("Android: in arrivo · Meta Quest 3: in arrivo", "Android: {a} · Meta Quest 3: {a}"),
    ("Android: coming soon · Meta Quest 3: coming soon", "Android: {a} · Meta Quest 3: {a}"),
    ("Android: demnächst · Meta Quest 3: demnächst", "Android: {a} · Meta Quest 3: {a}"),
)


def modo(B):
    m = (B.CFG.get("scarica") or {}).get("modo", "spento")
    assert m in ("spento", "iscrizione", "aperto"), m
    return m


def attivo(B):
    return modo(B) != "spento"


def accendi(B, *dizionari):
    """Cambia "in arrivo" in tutti i testi. Va chiamata una volta, prima di scrivere le pagine."""
    if not attivo(B):
        return
    s = B.CFG["scarica"]
    for a in APP:
        assert s[a]["file"].endswith(".apk") and s[a]["byte"] > 1e6 and len(s[a]["sha256"]) == 64, a
    versioni_tx = dizionari[1]
    dizionari[0]["dl_presto"] = tuple(TX["voce"])
    versioni_tx["arrivo"] = tuple(TX["prova"][i].format(v=s["versione"]) for i in range(3))
    visti = set()

    def cambia(x):
        if isinstance(x, str):
            for k, (prima, dopo) in enumerate(CAMBI):
                if prima in x:
                    visti.add(k)
                    x = x.replace(prima, dopo.replace("{a}", s["versione"]))
            return x
        if isinstance(x, dict):
            return {k: cambia(v) for k, v in x.items()}
        return type(x)(cambia(v) for v in x) if isinstance(x, (list, tuple)) else x
    for d in dizionari:
        d.update(cambia(dict(d)))
    assert len(visti) == len(CAMBI), [CAMBI[k][0] for k in range(len(CAMBI)) if k not in visti]


# Prima riga dell'informativa: vale anche per le app
_INIZIO = {"it": ("le app per telefoni Android e per il visore Meta Quest 3 sono in arrivo.", "le app per telefoni Android e per il visore Meta Quest 3 si scaricano dal sito in versione di prova."),
           "en": ("the apps for Android phones and the Meta Quest 3 headset are coming soon.", "test versions of the apps for Android phones and the Meta Quest 3 headset can be downloaded from the site."),
           "de": ("die Apps für Android-Handys und das Headset Meta Quest 3 folgen bald.", "die Apps für Android-Handys und das Headset Meta Quest 3 lädst du als Testversion von der Website.")}


def inizio(B, lg, testo):
    if not attivo(B):
        return testo
    assert testo.count(_INIZIO[lg][0]) == 1, lg
    return testo.replace(*_INIZIO[lg])


def privacy(B, lg):
    s = B.CFG["scarica"]
    chi = _COMUNE[lg].format(chi=_CHI["github" if s.get("base") else "r2"][lg])
    return _TIT[lg] + "\n\n" + (_ISCR[lg] + "\n\n" if modo(B) == "iscrizione" else "") + chi


def pagina(B, lg):
    i = B.LINGUE.index(lg)
    x = lambda k: B.esc(TX[k][i])
    s, m = B.CFG["scarica"], modo(B)
    dati = " ".join(f'data-{k}="{x(k)}"' for k in ("errore", "limite", "popup", "manca", "posta", "conferma", "entra", "dentro", "prima", "scade"))
    accesso = "" if m == "aperto" else f"""
<form id="s-accesso" class="s-accesso" novalidate><h2>{x("acc_t")}</h2><p>{x("acc_d")} <a href="privacy.html#scarica">{x("privacy")}</a></p>
  <label class="spunta"><input type="checkbox" name="eta"> <span>{x("eta")}</span></label>
  <button class="btn btn-grande" type="button" data-google>{x("google")}</button>
  <p class="s-oppure">{x("oppure")}</p>
  <label class="cosa" for="s-email">{x("email")}</label><input id="s-email" name="email" type="email" autocomplete="email" maxlength="190">
  <button class="btn btn-vuoto" type="submit">{x("manda")}</button>
  <noscript><p>{x("nojs")}</p></noscript>
</form>"""
    carte = ""
    for a, icona in (("android", B.I_TEL), ("quest", B.ICONA_VISORE)):
        d = s[a]
        info = TX["dati"][i].format(v=s["versione"], mb=round(d["byte"] / 1e6))
        tasto = (f'<a class="btn btn-grande" rel="nofollow" href="../conta/scarica.php?app={a}&amp;l={lg}">{x("b_" + a)}</a>' if m == "aperto"
                 else f'<button class="btn btn-grande" type="button" data-app="{a}" disabled>{x("b_" + a)}</button>')
        passi = "".join(f"<li>{B.esc(p)}</li>" for p in TX["p_" + a][i])
        carte += f"""
<section class="s-carta" id="{a}"><h2>{icona}{x(a)}</h2>
  <p class="s-info"><strong>{B.esc(info)}</strong><br>{x("serve_" + a)}</p>
  {tasto}
  <h3>{x("come_" + a)}</h3>{f'<p class="s-avviso">{x("avviso_quest")}</p>' if a == "quest" else ""}<ol>{passi}</ol>
  <details><summary>{x("impronta")}</summary><code>{B.esc(d["sha256"])}</code></details></section>"""
    js = "" if m == "aperto" else f'\n<script type="module" src="../assets/js/scarica.js?v={B.STILE}"></script>'
    extra = f'\n  <link rel="stylesheet" href="../assets/css/parere.css?v={B.STILE}">'
    h = "\n".join([
        B.head(lg, TX["titolo"][i], TX["descr"][i], "__SCARICA__", extra),
        '<body id="top" class="pagina-testo">', B.barra(lg, "__SCARICA__", home=False),
        f"""<main class="contenitore stretto parere scarica-app" {dati}>
<h1>{x("h1")}</h1>
<p class="guida">{x("intro")}</p>{accesso}
<p class="p-esito" role="alert"></p>
<div class="s-carte">{carte}
</div>
<p class="p-aiuto">{x("nuove")}</p>
<p><a class="btn btn-vuoto" href="{B.GIOCA}">{B.esc(B.t("cta_gioca", lg))}</a></p>
</main>{js}""", B.piede(lg)])
    for l in B.LINGUE:
        h = h.replace(f"{B.URL}/{l}/__SCARICA__", f"{B.URL}/{l}/{FILE[l]}").replace(f'href="../{l}/__SCARICA__"', f'href="../{l}/{FILE[l]}"')
    assert "__SCARICA__" not in h
    return h

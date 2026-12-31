"""Pagina "Il tuo parere": tre faccine e una riga facoltativa, senza email né nome.
Invia a /conta/parere.php; si legge in adminV1/pareri.php. Il gioco può aprirla con ?da=gioco."""
FILE = {"it": "parere-gioco-slot-car.html", "en": "slot-car-game-feedback.html", "de": "slotcar-spiel-feedback.html"}
TX = {
    "voce": ("Il tuo parere", "Your feedback", "Deine Meinung"),
    "titolo": ("Il tuo parere sul gioco di slot car · Italy Slot Car", "Slot car game feedback · Italy Slot Car", "Feedback zum Slotcar-Spiel · Italy Slot Car"),
    "descr": ("Hai provato Italy Slot Car? Dicci com'è andata: tre faccine e, se vuoi, una riga. Bastano dieci secondi, senza iscrizione, senza nome e senza email.",
              "Have you tried Italy Slot Car? Tell us how it went: three faces and, if you like, one line. It takes ten seconds, with no sign-up, no name and no email.",
              "Hast du Italy Slot Car ausprobiert? Sag uns, wie es war: drei Gesichter und, wenn du magst, eine Zeile. Zehn Sekunden, ohne Anmeldung, Namen oder E-Mail."),
    "h1": ("Ti è piaciuto il gioco?", "Did you like the game?", "Hat dir das Spiel gefallen?"),
    "intro": ("Il gioco cambia quasi ogni giorno e i pareri ci aiutano a scegliere cosa sistemare per primo. Non servono nome né email.",
              "The game changes almost every day, and your feedback helps us choose what to fix first. No name or email needed.",
              "Das Spiel ändert sich fast täglich, und deine Meinung hilft uns zu entscheiden, was zuerst drankommt. Name und E-Mail sind nicht nötig."),
    "v3": ("Sì, molto", "Yes, a lot", "Ja, sehr"),
    "v2": ("Così così", "So-so", "Geht so"),
    "v1": ("No", "No", "Nein"),
    "cosa": ("Cosa cambieresti?", "What would you change?", "Was würdest du ändern?"),
    "fac": ("facoltativo", "optional", "freiwillig"),
    "aiuto": ("Non scrivere nomi, email o numeri di telefono.", "Please don't write names, emails or phone numbers.", "Bitte keine Namen, E-Mail-Adressen oder Telefonnummern schreiben."),
    "invia": ("Invia il parere", "Send feedback", "Meinung senden"),
    "scegli": ("Scegli prima una faccina.", "Pick a face first.", "Wähle zuerst ein Gesicht."),
    "grazie": ("Grazie, ricevuto!", "Thanks, got it!", "Danke, angekommen!"),
    "grazie_d": ("Lo leggiamo insieme agli altri pareri. Le novità di ogni versione le trovi nella cronologia.",
                 "We read it together with all the other feedback. What's new in each version is in the version history.",
                 "Wir lesen sie zusammen mit den anderen. Was sich in jeder Version ändert, steht im Versionsverlauf."),
    "errore": ("L'invio non è riuscito. Riprova tra poco.", "It wasn't sent. Please try again shortly.", "Das Senden hat nicht geklappt. Versuch es gleich noch einmal."),
    "link": ("Togli i collegamenti dal testo e riprova.", "Remove the links from the text and try again.", "Entferne die Links aus dem Text und versuch es noch einmal."),
    "mai": ("Non hai ancora giocato?", "Haven't played yet?", "Noch nicht gespielt?"),
    "privacy": ("Cosa salviamo", "What we store", "Was wir speichern"),
    "nojs": ("Per inviare il parere serve JavaScript.", "Sending feedback needs JavaScript.", "Zum Senden wird JavaScript benötigt."),
}
BOCCA = {3: "M15 28q9 10 18 0", 2: "M16 31h16", 1: "M15 34q9-10 18 0"}


def faccia(v):
    return (f'<svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="20"/><circle class="occhio" cx="17" cy="20" r="2.4"/>'
            f'<circle class="occhio" cx="31" cy="20" r="2.4"/><path d="{BOCCA[v]}"/></svg>')


def pagina(B, lg):
    i = B.LINGUE.index(lg)
    esc, x = B.esc, lambda k: B.esc(TX[k][i])
    import versioni
    facce = "".join(f'<label class="faccia f{v}"><input type="radio" name="voto" value="{v}">{faccia(v)}<span>{x("v" + str(v))}</span></label>' for v in (3, 2, 1))
    extra = f'\n  <link rel="stylesheet" href="../assets/css/parere.css?v={B.STILE}">'
    h = "\n".join([
        B.head(lg, TX["titolo"][i], TX["descr"][i], "__PARERE__", extra),
        '<body id="top" class="pagina-testo">', B.barra(lg, "__PARERE__", home=False),
        f"""<main class="contenitore stretto parere">
<h1>{x("h1")}</h1>
<p class="guida">{x("intro")}</p>
<form id="parere" data-scegli="{x("scegli")}" data-errore="{x("errore")}" data-link="{x("link")}" novalidate>
  <fieldset><legend class="nascosto">{x("h1")}</legend><div class="facce">{facce}</div></fieldset>
  <label class="cosa" for="p-testo">{x("cosa")} <small>({x("fac")})</small></label>
  <textarea id="p-testo" name="testo" rows="3" maxlength="600" aria-describedby="p-aiuto"></textarea>
  <p class="p-aiuto" id="p-aiuto">{x("aiuto")} <a href="privacy.html#pareri">{x("privacy")}</a></p>
  <p class="nascosto" aria-hidden="true"><input type="text" name="sito" tabindex="-1" autocomplete="off"></p>
  <p class="p-esito" role="alert"></p>
  <button class="btn btn-grande" type="submit">{x("invia")}</button>
  <noscript><p>{x("nojs")}</p></noscript>
</form>
<div class="p-grazie" hidden tabindex="-1"><h2>{x("grazie")}</h2><p>{x("grazie_d")}</p><p><a class="btn btn-vuoto" href="{versioni.FILE[lg]}">{esc(versioni.VOCI["versioni"][i])}</a></p></div>
<p class="p-mai">{x("mai")} <a href="{B.GIOCA}">{esc(B.t("cta_gioca", lg))}</a></p>
</main>
<script src="../assets/js/parere.js?v={B.STILE}" defer></script>""", B.piede(lg)])
    for l in B.LINGUE:
        h = h.replace(f"{B.URL}/{l}/__PARERE__", f"{B.URL}/{l}/{FILE[l]}").replace(f'href="../{l}/__PARERE__"', f'href="../{l}/{FILE[l]}"')
    assert "__PARERE__" not in h
    return h


PRIVACY = {
    "it": """### I pareri che ci mandi

Nella pagina "Il tuo parere" puoi scegliere una faccina e scrivere, se vuoi, una riga. Salviamo la faccina, il testo, il giorno, la lingua, il tipo di dispositivo (computer, telefono o visore) e se arrivi dal gioco o dal sito. Non chiediamo nome né email e insieme al parere non registriamo l'indirizzo IP: per questo non possiamo sapere chi l'ha scritto. Ti chiediamo di non mettere dati personali nel testo; se li troviamo, cancelliamo il parere.

Nel gioco puoi lasciare un parere anche su una città in cui hai corso: per ogni città ne apri un'altra senza iscriverti. In questo caso salviamo la città, il voto (bella, così così o da rifare), cosa sistemeresti, il testo se lo scrivi, il giorno, la lingua, il tipo di dispositivo e la versione del gioco. Anche qui niente nome, email o indirizzo IP insieme al parere. Quali città hai aperto lo ricorda solo il tuo browser: se ne cancelli i dati, tornano chiuse.

I pareri li legge solo chi gestisce il gioco, servono a migliorarlo e si cancellano dopo dodici mesi.""",
    "en": """### The feedback you send us

On the "Your feedback" page you can pick a face and, if you like, write one line. We store the face, the text, the day, the language, the type of device (computer, phone or headset) and whether you came from the game or the site. We ask for no name or email, and we do not record the IP address with your feedback, so we cannot tell who wrote it. Please do not put personal data in the text; if we find any, we delete that feedback.

In the game you can also leave an opinion on a city you have raced in: each city lets you open another one without signing up. In that case we store the city, your rating (great, so-so or needs redoing), what you would fix, the text if you write one, the day, the language, the type of device and the game version. Here too, no name, email or IP address is stored with the opinion. Only your browser remembers which cities you have opened: if you clear its data, they close again.

Only the people who run the game read it, it is used to improve the game, and it is deleted after twelve months.""",
    "de": """### Die Meinungen, die du uns schickst

Auf der Seite "Deine Meinung" kannst du ein Gesicht wählen und, wenn du magst, eine Zeile schreiben. Wir speichern das Gesicht, den Text, den Tag, die Sprache, den Gerätetyp (Computer, Handy oder Headset) und ob du aus dem Spiel oder von der Website kommst. Wir fragen weder nach Namen noch nach E-Mail und speichern zur Meinung keine IP-Adresse: Deshalb können wir nicht wissen, wer sie geschrieben hat. Bitte schreibe keine personenbezogenen Daten in den Text; finden wir welche, löschen wir die Meinung.

Im Spiel kannst du auch deine Meinung zu einer Stadt abgeben, in der du gefahren bist: Für jede Stadt öffnest du eine weitere ohne Anmeldung. Dabei speichern wir die Stadt, die Bewertung (schön, geht so oder überarbeiten), was du verbessern würdest, den Text, falls du einen schreibst, den Tag, die Sprache, den Gerätetyp und die Spielversion. Auch hier speichern wir zur Meinung weder Namen noch E-Mail oder IP-Adresse. Welche Städte du geöffnet hast, merkt sich nur dein Browser: Löschst du seine Daten, sind sie wieder geschlossen.

Nur die Betreiber des Spiels lesen sie, sie dienen der Verbesserung des Spiels und werden nach zwölf Monaten gelöscht.""",
}

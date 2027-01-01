"""Pagina "Prova le app per primo": iscrizione con Google, avviso quando esce una versione di prova.
Invia a /conta/avvisami.php; elenco in adminV1/avvisami.php. Finché config.json ha "avvisami": false
la pagina non è collegata né indicizzata e i banner non compaiono."""
FILE = {"it": "prova-app-slot-car.html", "en": "test-slot-car-app.html", "de": "slotcar-app-testen.html"}
TX = {
    "titolo": ("Prova l'app di slot car per primo · Italy Slot Car", "Be first to test the slot car app · Italy Slot Car", "Slotcar-App als Erster testen · Italy Slot Car"),
    "descr": ("Italy Slot Car arriva su Android e Meta Quest 3. Iscriviti con Google: ti mandiamo un'email quando esce una versione da provare. Niente pubblicità.",
              "Italy Slot Car is coming to Android and Meta Quest 3. Sign up with Google and we email you when there is a version to test. No advertising.",
              "Italy Slot Car kommt auf Android und Meta Quest 3. Melde dich mit Google an: Du bekommst eine E-Mail, wenn es eine Testversion gibt. Keine Werbung."),
    "b_t": ("Vuoi provare l'app per primo?", "Want to test the app first?", "Willst du die App als Erster testen?"),
    "b_d": ("Lascia l'email: ti scriviamo quando esce una versione per Android o Quest 3.", "Leave your email: we write when a version for Android or Quest 3 is ready.", "Hinterlass deine E-Mail: Wir schreiben dir, wenn eine Version für Android oder Quest 3 da ist."),
    "b_b": ("Avvisami", "Notify me", "Benachrichtigen"),
    "h1": ("Prova l'app per primo", "Be first to test the app", "Teste die App als Erster"),
    "intro": ("Ti mandiamo un'email quando esce una versione da provare. Nient'altro: niente pubblicità, e ti togli quando vuoi.",
              "We email you when there is a version to test. Nothing else: no advertising, and you can leave whenever you like.",
              "Wir schreiben dir, wenn es eine Version zum Testen gibt. Sonst nichts: keine Werbung, und du kannst dich jederzeit abmelden."),
    "dove": ("Dove vuoi provarla?", "Where do you want to test it?", "Worauf willst du testen?"),
    "eta": ("Ho almeno 14 anni.", "I am at least 16 years old, or a parent has agreed.", "Ich bin mindestens 16 Jahre alt oder habe die Erlaubnis meiner Eltern."),
    "ok": ("Voglio ricevere l'email quando esce una versione da provare.", "I want an email when there is a version to test.", "Ich möchte eine E-Mail bekommen, wenn es eine Testversion gibt."),
    "google": ("Iscriviti con Google", "Sign up with Google", "Mit Google anmelden"),
    "aiuto": ("Usa l'account del Play Store: per le prove su Android serve quello.", "Use your Play Store account: Android tests need that one.", "Nimm das Konto aus dem Play Store: Für Android-Tests wird es gebraucht."),
    "privacy": ("Cosa salviamo", "What we store", "Was wir speichern"),
    "via": ("Ti sei già iscritto? Togli la mia email", "Already signed up? Remove my email", "Schon angemeldet? Meine E-Mail entfernen"),
    "manca": ("Scegli almeno un dispositivo e spunta le due caselle.", "Pick at least one device and tick both boxes.", "Wähle mindestens ein Gerät und setze beide Häkchen."),
    "fatto": ("Sei nell'elenco!", "You're on the list!", "Du bist auf der Liste!"),
    "fatto_d": ("Ti scriviamo appena c'è qualcosa da provare. Intanto puoi giocare dal computer.", "We will write as soon as there is something to test. Meanwhile you can play on a computer.", "Wir schreiben dir, sobald es etwas zu testen gibt. Bis dahin kannst du am Computer spielen."),
    "tolto": ("Email tolta", "Email removed", "E-Mail entfernt"),
    "tolto_d": ("Non sei più nell'elenco e il tuo indirizzo è stato cancellato.", "You are no longer on the list and your address has been deleted.", "Du stehst nicht mehr auf der Liste, und deine Adresse wurde gelöscht."),
    "errore": ("Non ci siamo riusciti. Riprova tra poco.", "That didn't work. Please try again shortly.", "Das hat nicht geklappt. Versuch es gleich noch einmal."),
    "popup": ("Il browser ha bloccato la finestra di Google: permetti i popup e riprova.", "Your browser blocked the Google window: allow pop-ups and try again.", "Der Browser hat das Google-Fenster blockiert: Erlaube Pop-ups und versuch es noch einmal."),
    "pr_t": ("Lo teniamo da parte per te", "We are keeping this for you", "Das heben wir für dich auf"),
    "pr_sp": ("Spazzole", "Brushes", "Bürsten"),
    "pr_dono": ("Cerchi Pisa", "Pisa wheels", "Pisa-Felgen"),
    "pr_stelle": ("stelle su 3", "stars out of 3", "von 3 Sternen"),
    "pr_d": ("Iscriviti qui sotto e lo ritrovi nell'app, quando entri con lo stesso account Google.", "Sign up below and it will be in the app when you sign in with the same Google account.", "Melde dich unten an: In der App bekommst du es, wenn du dich mit demselben Google-Konto anmeldest."),
    "pr_ok": ("Il tuo premio è al sicuro: lo ritrovi nell'app, entrando con lo stesso account Google. Ti scriviamo quando esce.", "Your prize is safe: you will find it in the app when you sign in with the same Google account. We will write when it is out.", "Dein Preis ist gesichert: Du findest ihn in der App, wenn du dich mit demselben Google-Konto anmeldest. Wir schreiben dir, sobald sie da ist."),
    "nojs": ("Per iscriverti serve JavaScript.", "Signing up needs JavaScript.", "Zum Anmelden wird JavaScript benötigt."),
}
PRIVACY = {
    "it": """### Avviso per provare le app

Se ti iscrivi nella pagina "Prova l'app per primo" salviamo l'indirizzo email del tuo account Google, i dispositivi che hai scelto, la lingua, la data e il testo a cui hai detto sì. Nome e foto dell'account Google non li salviamo. Usiamo l'email solo per scriverti quando esce una versione da provare; se la prova passa da Google Play o dal negozio di Meta, aggiungiamo il tuo indirizzo all'elenco di chi può scaricarla. La base è il tuo consenso (articolo 6, paragrafo 1, lettera a del GDPR). Ti togli quando vuoi dalla stessa pagina o dal collegamento in fondo a ogni email: l'indirizzo viene cancellato subito dal nostro elenco. In ogni caso lo cancelliamo dopo 24 mesi.

Puoi chiedere l’avviso anche nel gioco, quando ti iscrivi, con una casella separata. È facoltativa, parte spenta e le città si aprono lo stesso se la lasci vuota. In questo caso salviamo l’email con cui ti iscrivi, dopo che l’hai confermata. Per toglierti usa il collegamento in fondo a ogni email o scrivi a privacy@italyslotcar.com.

Se arrivi dalla prova del gioco sul telefono, insieme all'iscrizione salviamo anche le Spazzole vinte, il dono trovato e le stelle, per darteli nell'app quando entri con la stessa email. Si cancellano insieme alla tua iscrizione.""",
    "en": """### Notice for testing the apps

If you sign up on the "Be first to test the app" page we store your Google account's email address, the devices you picked, the language, the date and the text you agreed to. We do not store the name or photo of your Google account. We use the email only to write to you when there is a version to test; if the test runs through Google Play or the Meta store, we add your address to the list of people who can download it. The basis is your consent (Article 6(1)(a) GDPR). You can leave whenever you like from the same page or from the link at the bottom of every email: the address is deleted from our list right away. In any case we delete it after 24 months.

You can also ask for the notice in the game, when you sign up, with a separate box. It is optional, starts unticked, and the cities open just the same if you leave it empty. In this case we store the email you sign up with, after you have confirmed it. To leave, use the link at the bottom of every email or write to privacy@italyslotcar.com.

If you come from the trial of the game on your phone, we also store with your sign-up the Brushes you won, the gift you found and your stars, so we can give them to you in the app when you sign in with the same email. They are deleted together with your sign-up.""",
    "de": """### Benachrichtigung zum Testen der Apps

Wenn du dich auf der Seite "Teste die App als Erster" anmeldest, speichern wir die E-Mail-Adresse deines Google-Kontos, die gewählten Geräte, die Sprache, das Datum und den Text, dem du zugestimmt hast. Name und Foto deines Google-Kontos speichern wir nicht. Wir nutzen die E-Mail nur, um dir zu schreiben, wenn es eine Testversion gibt; läuft der Test über Google Play oder den Meta-Store, tragen wir deine Adresse in die Liste derer ein, die sie laden dürfen. Grundlage ist deine Einwilligung (Artikel 6 Absatz 1 Buchstabe a DSGVO). Du kannst dich jederzeit auf derselben Seite oder über den Link am Ende jeder E-Mail abmelden: Die Adresse wird sofort aus unserer Liste gelöscht. In jedem Fall löschen wir sie nach 24 Monaten.

Du kannst die Benachrichtigung auch im Spiel bei der Anmeldung über ein eigenes Kästchen anfordern. Sie ist freiwillig, das Kästchen ist anfangs leer, und die Städte öffnen sich auch ohne. In diesem Fall speichern wir die E-Mail, mit der du dich anmeldest, nachdem du sie bestätigt hast. Zum Abmelden nutzt du den Link am Ende jeder E-Mail oder schreibst an privacy@italyslotcar.com.

Wenn du von der Spielprobe auf dem Handy kommst, speichern wir mit deiner Anmeldung auch die gewonnenen Bürsten, das gefundene Geschenk und die Sterne, um sie dir in der App zu geben, wenn du dich mit derselben E-Mail anmeldest. Sie werden zusammen mit deiner Anmeldung gelöscht.""",
}


def attivo(B):
    return bool(B.CFG.get("avvisami"))


def banner(B, lg):
    if not attivo(B):
        return ""
    x = lambda k: B.esc(TX[k][B.LINGUE.index(lg)])
    return f"""
<aside class="avvisami contenitore" aria-label="{x('b_t')}"><div>{B.I_TEL}<p><strong>{x('b_t')}</strong> {x('b_d')}</p></div><a class="btn btn-piccolo" href="{FILE[lg]}">{x('b_b')}</a></aside>"""


def pagina(B, lg):
    i = B.LINGUE.index(lg)
    x = lambda k: B.esc(TX[k][i])
    extra = f'\n  <link rel="stylesheet" href="../assets/css/parere.css?v={B.STILE}">' + ("" if attivo(B) else '\n  <meta name="robots" content="noindex">')
    dati = " ".join(f'data-{k}="{x(k)}"' for k in ("manca", "errore", "popup", "fatto", "fatto_d", "tolto", "tolto_d", "pr_ok"))
    h = "\n".join([
        B.head(lg, TX["titolo"][i], TX["descr"][i], "__AVVISAMI__", extra),
        '<body id="top" class="pagina-testo">', B.barra(lg, "__AVVISAMI__", home=False),
        f"""<main class="contenitore stretto parere">
<h1>{x("h1")}</h1>
<p class="guida">{x("intro")}</p>
<section class="a-premio" id="premio" hidden data-sp="{x("pr_sp")}" data-dono="{x("pr_dono")}" data-stelle="{x("pr_stelle")}"><h2>{x("pr_t")}</h2><ul></ul><p>{x("pr_d")}</p></section>
<form id="avvisami" {dati} novalidate>
  <fieldset><legend>{x("dove")}</legend><div class="facce due">
    <label class="faccia"><input type="checkbox" name="d" value="android">{B.I_TEL}<span>Android</span></label>
    <label class="faccia"><input type="checkbox" name="d" value="quest">{B.ICONA_VISORE}<span>Meta Quest 3</span></label></div></fieldset>
  <label class="spunta"><input type="checkbox" name="eta"> <span>{x("eta")}</span></label>
  <label class="spunta"><input type="checkbox" name="ok"> <span>{x("ok")}</span></label>
  <p class="p-esito" role="alert"></p>
  <button class="btn btn-grande" type="submit">{x("google")}</button>
  <p class="p-aiuto">{x("aiuto")} <a href="privacy.html#avvisami">{x("privacy")}</a></p>
  <p class="p-aiuto"><button class="come-link" type="button" data-via>{x("via")}</button></p>
  <noscript><p>{x("nojs")}</p></noscript>
</form>
<div class="p-grazie" hidden tabindex="-1"><h2></h2><p></p><p><a class="btn btn-vuoto" href="{B.GIOCA}">{B.esc(B.t("cta_gioca", lg))}</a></p></div>
</main>
<script type="module" src="../assets/js/avvisami.js?v={B.STILE}"></script>""", B.piede(lg)])
    for l in B.LINGUE:
        h = h.replace(f"{B.URL}/{l}/__AVVISAMI__", f"{B.URL}/{l}/{FILE[l]}").replace(f'href="../{l}/__AVVISAMI__"', f'href="../{l}/{FILE[l]}"')
    assert "__AVVISAMI__" not in h
    return h

"""Pagina "Richiedi la tua città" (idea di Matteo, 30/12/2026): si scrive una città italiana, senza nome né email.
Invia a /conta/citta.php; le più richieste si leggono in adminV1/citta.php. Non promettere mai che una città verrà fatta."""
import json

import piste

FILE = {"it": "richiedi-la-tua-citta.html", "en": "request-your-city.html", "de": "wunschstadt-vorschlagen.html"}
# solo suggerimenti mentre si scrive: si può mandare qualunque città
SUGGERITE = ("Agrigento Alberobello Alessandria Amalfi Ancona Aosta Arezzo Ascoli Piceno,Asti Bari Bergamo Bolzano Brescia Cagliari Camogli Capri Caserta Catania Catanzaro Cefalù Chieti "
             "Como Cortina d'Ampezzo,Cosenza Cremona Cuneo Ferrara Foggia Genova Gubbio Imperia L'Aquila La Spezia,Lecce Livorno Lucca Mantova Matera Messina Modena Montepulciano Monza Novara Orvieto Ostuni "
             "Padova Palermo Parma Pavia Perugia Pescara Piacenza Portofino Positano Potenza Ragusa Rapallo Ravenna Reggio Calabria,Reggio Emilia,Rimini Salerno San Gimignano,Sanremo Sassari Savona Siena Siracusa Sorrento "
             "Spoleto Taormina Taranto Terni Torino Trapani Trento Treviso Trieste Tropea Udine Urbino Varese Venezia Vicenza Viterbo Volterra")
COMPOSTI = ("Ascoli Piceno", "Cortina d'Ampezzo", "La Spezia", "Reggio Calabria", "Reggio Emilia", "San Gimignano")


def suggerite():
    s = SUGGERITE.replace(",", " ")
    for c in COMPOSTI:
        s = s.replace(c, c.replace(" ", "_"))
    return [x.replace("_", " ") for x in s.split()]


TX = {
    "voce": ("Richiedi la tua città", "Request your city", "Wunschstadt vorschlagen"),
    "titolo": ("Richiedi la tua città nel gioco di slot car · Italy Slot Car", "Request your city in the slot car game · Italy Slot Car", "Wunschstadt für das Slotcar-Spiel · Italy Slot Car"),
    "descr": ("Quale città italiana vorresti nel gioco di slot car? Scrivila qui: guardiamo le più richieste quando scegliamo le prossime. Senza nome e senza email.",
              "Which Italian city would you like in the slot car game? Tell us here: we look at the most requested ones when choosing the next. No name, no email.",
              "Welche italienische Stadt wünschst du dir im Slotcar-Spiel? Schreib sie hier: Bei der Auswahl der nächsten schauen wir auf die häufigsten Wünsche."),
    "h1": ("Richiedi la tua città", "Request your city", "Schlag deine Wunschstadt vor"),
    "intro": ("Su quale città italiana vorresti correre? Scrivila qui. Quando scegliamo le prossime, guardiamo quelle più richieste.",
              "Which Italian city would you like to race in? Write it here. When we choose the next ones, we look at the most requested.",
              "In welcher italienischen Stadt möchtest du fahren? Schreib sie hier. Bei der Auswahl der nächsten Städte schauen wir auf die häufigsten Wünsche."),
    "campo": ("Città o paese", "City or town", "Stadt oder Ort"),
    "aiuto": ("Se il nome è poco noto, aggiungi la provincia. Non servono nome né email.", "If the place is not well known, add the province. No name or email needed.", "Bei weniger bekannten Orten ergänze die Provinz. Name und E-Mail sind nicht nötig."),
    "invia": ("Invia la richiesta", "Send request", "Wunsch senden"),
    "vuoto": ("Scrivi il nome di una città, solo lettere.", "Write the name of a city, letters only.", "Schreib den Namen einer Stadt, nur Buchstaben."),
    "limite": ("Per oggi hai già mandato abbastanza richieste. Torna domani.", "That's enough requests for today. Come back tomorrow.", "Für heute sind es genug Wünsche. Komm morgen wieder."),
    "errore": ("L'invio non è riuscito. Riprova tra poco.", "It wasn't sent. Please try again shortly.", "Das Senden hat nicht geklappt. Versuch es gleich noch einmal."),
    "gia": ("C'è già nel gioco:", "It's already in the game:", "Die gibt es schon im Spiel:"),
    "grazie": ("Grazie, segnata!", "Thanks, noted!", "Danke, notiert!"),
    "grazie_d": ("Abbiamo aggiunto la tua richiesta alle altre. Intanto puoi correre nelle città che ci sono già.", "We've added your request to the others. In the meantime you can race in the cities already there.", "Dein Wunsch steht jetzt bei den anderen. Bis dahin kannst du in den Städten fahren, die es schon gibt."),
    "altra": ("Richiedi un'altra città", "Request another city", "Noch eine Stadt vorschlagen"),
    "come_t": ("Come scegliamo le città", "How we choose the cities", "Wie wir die Städte auswählen"),
    "come": ("Ricostruiamo le strade vere, con le loro salite, in scala 1:32. Per farlo bene servono tre cose: una mappa precisa delle vie, un rilievo pubblico delle altezze e un giro di strade che si chiuda ad anello, largo abbastanza per due corsie.",
             "We rebuild the real streets, slopes included, at 1:32 scale. To do it well we need three things: an accurate street map, a public height survey and a loop of streets wide enough for two lanes.",
             "Wir bauen die echten Straßen samt Steigungen im Maßstab 1:32 nach. Dafür brauchen wir drei Dinge: eine genaue Straßenkarte, eine öffentliche Höhenvermessung und eine Runde aus Straßen, die breit genug für zwei Spuren sind."),
    "come2": ("Per questo non possiamo promettere che la tua città ci sarà. Se manca una di queste cose, preferiamo aspettare piuttosto che inventarla.",
              "So we can't promise your city will be added. If one of these is missing, we would rather wait than make it up.",
              "Deshalb können wir nicht versprechen, dass deine Stadt kommt. Fehlt eines davon, warten wir lieber, als etwas zu erfinden."),
    "ora_t": ("Le città già nel gioco", "Cities already in the game", "Diese Städte gibt es schon"),
    "privacy": ("Cosa salviamo", "What we store", "Was wir speichern"),
    "nojs": ("Per inviare la richiesta serve JavaScript.", "Sending a request needs JavaScript.", "Zum Senden wird JavaScript benötigt."),
    "invito": ("Manca la tua città?", "Is your city missing?", "Fehlt deine Stadt?"),
}


def tx(k, lg):
    return TX[k][("it", "en", "de").index(lg)]


def pagina(B, lg, citta):
    """citta = le piste del gioco: [{"nomi": [it, en, de], "slug": [...]}]"""
    i = B.LINGUE.index(lg)
    esc, x = B.esc, lambda k: B.esc(TX[k][i])
    url = lambda p: f"{piste.CARTELLA[lg]}/{p['slug'][i]}.html"
    presenti = {}
    for p in citta:
        for n in p["nomi"]:
            presenti[n] = [p["nomi"][i], url(p)]
    presenti["Sestri"] = presenti["Sestri Levante"]
    extra = f'\n  <link rel="stylesheet" href="../assets/css/parere.css?v={B.STILE}">'
    h = "\n".join([
        B.head(lg, TX["titolo"][i], TX["descr"][i], "__CITTA__", extra),
        '<body id="top" class="pagina-testo">', B.barra(lg, "__CITTA__", home=False),
        f"""<main class="contenitore stretto parere">
<h1>{x("h1")}</h1>
<p class="guida">{x("intro")}</p>
<form id="citta" data-vuoto="{x("vuoto")}" data-errore="{x("errore")}" data-limite="{x("limite")}" data-gia="{x("gia")}" novalidate>
  <label class="cosa" for="c-nome">{x("campo")}</label>
  <input id="c-nome" name="citta" type="text" maxlength="60" list="c-elenco" autocomplete="off" autocapitalize="words" required aria-describedby="c-aiuto c-esito">
  <datalist id="c-elenco">{"".join(f'<option value="{esc(c)}"></option>' for c in suggerite())}</datalist>
  <p class="p-aiuto" id="c-aiuto">{x("aiuto")} <a href="privacy.html#citta">{x("privacy")}</a></p>
  <p class="nascosto" aria-hidden="true"><input type="text" name="sito" tabindex="-1" autocomplete="off"></p>
  <p class="p-esito" id="c-esito" role="alert"></p>
  <button class="btn btn-grande" type="submit">{x("invia")}</button>
  <noscript><p>{x("nojs")}</p></noscript>
</form>
<div class="p-grazie" hidden tabindex="-1"><h2>{x("grazie")}</h2><p>{x("grazie_d")}</p><p class="p-tasti"><a class="btn" href="{B.GIOCA}">{esc(B.t("cta_gioca", lg))}</a> <button class="btn btn-vuoto" type="button">{x("altra")}</button></p></div>
<section class="testo c-come"><h2>{x("come_t")}</h2><p>{x("come")}</p><p>{x("come2")}</p>
<h2>{x("ora_t")}</h2><p class="c-ora">{" · ".join(f'<a href="{url(p)}">{esc(p["nomi"][i])}</a>' for p in citta)}</p></section>
</main>
<script type="application/json" id="c-presenti">{json.dumps(presenti, ensure_ascii=False)}</script>
<script src="../assets/js/citta.js?v={B.STILE}" defer></script>""", B.piede(lg)])
    for l in B.LINGUE:
        h = h.replace(f"{B.URL}/{l}/__CITTA__", f"{B.URL}/{l}/{FILE[l]}").replace(f'href="../{l}/__CITTA__"', f'href="../{l}/{FILE[l]}"')
    assert "__CITTA__" not in h
    return h


PRIVACY = {
    "it": """### Le città che ci chiedi

Nella pagina "Richiedi la tua città" scrivi il nome di una città. Salviamo il nome che hai scritto, il giorno e la lingua della pagina. Non chiediamo nome né email e insieme alla richiesta non registriamo l'indirizzo IP: per questo non possiamo sapere chi l'ha mandata. Come per i conteggi e i pareri, c'è un limite di invii al giorno. Le richieste servono a scegliere le prossime città e si cancellano dopo 24 mesi.

Se sei iscritto, nel gioco puoi anche votare la prossima città fra quelle in elenco. Il nostro server aggiunge uno al totale di quella città, diviso per giorno e lingua, e non salva chi ha votato. Che hai già votato lo ricorda solo il tuo dispositivo. Anche questi totali si cancellano dopo 24 mesi.""",
    "en": """### The cities you request

On the "Request your city" page you write the name of a city. We store the name you wrote, the day and the language of the page. We ask for no name or email, and we do not record the IP address with your request, so we cannot tell who sent it. As with counts and feedback, there is a daily limit on how many you can send. Requests help us choose the next cities and are deleted after 24 months.

If you have signed up, you can also vote in the game for the next city from a list. Our server adds one to that city's total, split by day and language, and does not store who voted. Only your device remembers that you have voted. These totals are deleted after 24 months too.""",
    "de": """### Die Städte, die du dir wünschst

Auf der Seite "Wunschstadt vorschlagen" schreibst du den Namen einer Stadt. Wir speichern den Namen, den Tag und die Sprache der Seite. Wir fragen weder nach deinem Namen noch nach deiner E-Mail und speichern zum Wunsch keine IP-Adresse: Deshalb können wir nicht wissen, wer ihn geschickt hat. Wie bei Zählungen und Meinungen gibt es ein Tageslimit. Die Wünsche helfen uns, die nächsten Städte auszuwählen, und werden nach 24 Monaten gelöscht.

Wenn du angemeldet bist, kannst du im Spiel auch aus einer Liste für die nächste Stadt stimmen. Unser Server erhöht die Summe dieser Stadt um eins, getrennt nach Tag und Sprache, und speichert nicht, wer abgestimmt hat. Dass du schon abgestimmt hast, merkt sich nur dein Gerät. Auch diese Summen werden nach 24 Monaten gelöscht.""",
}

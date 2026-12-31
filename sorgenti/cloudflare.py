"""Cloudflare come fornitore nella privacy: file del gioco da R2 (file.italyslotcar.com) e DNS del dominio. Entra in "Fornitori che ci aiutano" con "cloudflare": true in config.json.
ACCENDERE SOLO quando il thread che fa il passaggio scrive che è attivo. Fonti lette il 29/12/2026: cloudflare.com/cloudflare-customer-dpa (v6.4, 3/4/2026: responsabile del trattamento, Data Privacy Framework, clausole standard),
developers.cloudflare.com/r2/reference/data-location, .../cloudflare-cookies. Se si accende Bot Fight Mode sul dominio arriva il cookie __cf_bm: il testo andrebbe cambiato."""
VOCE = {
"it": "- **Cloudflare** (Cloudflare, Inc.): consegna i file del gioco nel browser dai suoi server, così si scaricano più in fretta, e gestisce i nomi del nostro dominio (DNS). Quando apri il gioco il tuo browser si collega anche a file.italyslotcar.com e Cloudflare riceve l'indirizzo IP e i dati tecnici della richiesta, come il tipo di browser, il file chiesto e l'ora. In questo passaggio non riceve soprannome, email o progressi. Lavora per nostro conto e può trattare dati anche fuori dall'Unione Europea, soprattutto negli Stati Uniti, con le garanzie previste dal GDPR (EU-US Data Privacy Framework e, dove serve, clausole contrattuali standard).",
"en": "- **Cloudflare** (Cloudflare, Inc.): delivers the browser game's files from its servers, so they download faster, and manages our domain names (DNS). When you open the game, your browser also connects to file.italyslotcar.com and Cloudflare receives your IP address and the technical data of the request, such as the browser type, the file requested and the time. In this step it does not receive your nickname, email or progress. It works on our behalf and may process data outside the European Union, mainly in the United States, with the safeguards required by the GDPR (EU-US Data Privacy Framework and, where needed, standard contractual clauses).",
"de": "- **Cloudflare** (Cloudflare, Inc.): liefert die Dateien des Browserspiels von seinen Servern, damit sie schneller laden, und verwaltet die Namen unserer Domain (DNS). Wenn du das Spiel öffnest, verbindet sich dein Browser auch mit file.italyslotcar.com, und Cloudflare erhält deine IP-Adresse und die technischen Daten der Anfrage, etwa Browsertyp, angeforderte Datei und Uhrzeit. Spitzname, E-Mail und Fortschritt erhält es dabei nicht. Es arbeitet in unserem Auftrag und kann Daten auch außerhalb der Europäischen Union verarbeiten, vor allem in den USA, mit den von der DSGVO vorgesehenen Garantien (EU-US Data Privacy Framework und, wo nötig, Standardvertragsklauseln).",
}


def aggiungi(testo, lg, cfg):
    if not cfg.get("cloudflare"):
        return testo
    segno = "- **Google Analytics** (Google Ireland Ltd)"
    assert testo.count(segno) == 1, lg
    return testo.replace(segno, VOCE[lg] + "\n" + segno)

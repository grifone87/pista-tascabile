"""Misure anonime del gioco (conteggi ed errori), dalla versione 0.76. Entra nella privacy solo con "misure": true in config.json.
Testo di partenza: pista-tascabile-unity/misure/privacy_aggiunte.md. ACCENDERE SOLO dopo il sì di Matteo al testo, e PRIMA che esca la 0.76."""
PRIVACY = {
"it": """### Misure anonime nel gioco

Per capire dove il gioco è difficile da cominciare e dove si rompe raccogliamo due cose, senza salvare chi sei.

- **Conteggi.** Contiamo quante volte succedono sette cose: il gioco viene aperto per la prima volta, parte la prima gara, finisce il primo giro, finisce la seconda gara, qualcuno resta almeno tre minuti, torna il giorno dopo, condivide o invita per la prima volta. Sul server restano solo sette numeri per ogni giorno.
- **Errori del gioco.** Quando il gioco incontra un errore del programma ci manda il testo tecnico dell'errore, il numero di versione, la città in cui stavi correndo, il tipo di apparecchio (browser, Android o visore) e l'ora. Prima di mandarlo il gioco toglie percorsi di file, indirizzi ed email. Al massimo 8 al giorno per apparecchio. Li cancelliamo entro 90 giorni.

Insieme a conteggi ed errori non salviamo nome, soprannome, email, codice del profilo o del dispositivo. L'invio passa da Google Firebase, che controlla che arrivi dal gioco. Per non contarti due volte il gioco tiene un segno sul tuo dispositivo. La base è il nostro legittimo interesse a far funzionare e migliorare il gioco (articolo 6, paragrafo 1, lettera f del GDPR). Puoi spegnere tutto nel gioco: Opzioni, "Conteggi anonimi".
""",
"en": """### Anonymous measurements in the game

To understand where the game is hard to get into and where it breaks we collect two things, without storing who you are.

- **Counts.** We count how often seven things happen: the game is opened for the first time, the first race starts, the first lap is finished, the second race is finished, someone stays at least three minutes, comes back the next day, shares or invites for the first time. The server keeps only seven numbers per day.
- **Game errors.** When the game hits a program error it sends us the technical error text, the version number, the city you were racing in, the kind of device (browser, Android or headset) and the time. Before sending, the game removes file paths, addresses and emails. At most 8 per day per device. We delete them within 90 days.

With counts and errors we do not store a name, nickname, email, profile code or device code. They are sent through Google Firebase, which checks that they come from the game. So that you are not counted twice, the game keeps a mark on your device. The legal basis is our legitimate interest in keeping the game working and improving it (Article 6(1)(f) GDPR). You can switch everything off in the game: Options, "Anonymous counts".
""",
"de": """### Anonyme Messungen im Spiel

Um zu verstehen, wo der Einstieg ins Spiel schwerfällt und wo es Fehler hat, erfassen wir zwei Dinge, ohne zu speichern, wer du bist.

- **Zählung.** Wir zählen, wie oft sieben Dinge passieren: Das Spiel wird zum ersten Mal geöffnet, das erste Rennen startet, die erste Runde wird beendet, das zweite Rennen wird beendet, jemand bleibt mindestens drei Minuten, kommt am nächsten Tag wieder, teilt oder lädt zum ersten Mal ein. Auf dem Server bleiben nur sieben Zahlen pro Tag.
- **Spielfehler.** Wenn im Spiel ein Programmfehler auftritt, sendet es uns den technischen Fehlertext, die Versionsnummer, die Stadt, in der du gefahren bist, die Geräteart (Browser, Android oder Headset) und die Uhrzeit. Vor dem Senden entfernt das Spiel Dateipfade, Adressen und E-Mails. Höchstens 8 pro Tag und Gerät. Wir löschen sie innerhalb von 90 Tagen.

Zusammen mit Zählung und Fehlern speichern wir weder Name, Spitzname, E-Mail noch Profil- oder Gerätekennung. Gesendet wird über Google Firebase, das prüft, ob die Daten aus dem Spiel kommen. Damit du nicht doppelt gezählt wirst, merkt sich das Spiel das auf deinem Gerät. Rechtsgrundlage ist unser berechtigtes Interesse, das Spiel am Laufen zu halten und zu verbessern (Artikel 6 Absatz 1 Buchstabe f DSGVO). Du kannst alles im Spiel ausschalten: Optionen, "Anonyme Zählung".
""",
}

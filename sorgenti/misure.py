"""Misure anonime del gioco (conteggi ed errori), dalla versione 0.76. Entra nella privacy con "misure": true in config.json.
Testo approvato da Matteo il 29/12/2026 ("Ok privacy"), copiato parola per parola da pista-tascabile-unity/misure/privacy_aggiunte.md: solo il titolo è staccato dal primo capoverso. L'ora aggiunta col suo sì sulla card (18:49 UTC); i 90 giorni con lo stesso sì, dopo il TTL di Firestore su errori/scade creato da lui."""
PRIVACY = {
"it": """### Misure senza nome

Per capire dove il gioco è difficile da cominciare e dove si rompe raccogliamo tre cose, senza sapere chi sei.

- *Conteggi.* Contiamo quante volte succedono sette cose: il gioco viene aperto per la prima volta, parte la prima gara, finisce il primo giro, finisce la seconda gara, qualcuno resta almeno tre minuti, torna il giorno dopo, condivide o invita per la prima volta. Sul nostro server restano solo sette numeri per ogni giorno.
- *Errori del gioco.* Quando il gioco incontra un errore del programma ci manda il testo tecnico dell'errore, il numero di versione, la città in cui stavi correndo, il tipo di apparecchio (browser, Android o visore) e l'ora. Prima di mandarlo il gioco toglie percorsi di file, indirizzi ed email. Al massimo 8 al giorno per apparecchio. Ogni errore si cancella da solo dopo 90 giorni.
- *Riassunto delle gare.* Quando finisci o lasci una gara contro il computer il gioco ci manda com'è andata: versione, tipo di apparecchio, città, categoria dell'auto, numero di giri, tempi e distacco a ogni giro, uscite di strada con il punto e la durata, posto in classifica, comando e aiuto alla guida usati, com'era regolata la gara, se è la prima dopo un'installazione, la tua risposta a "Com'era?" se la dai e quanto il gioco era fluido. Salviamo solo il giorno, non l'ora né l'indirizzo IP. Lo usiamo per migliorare il gioco, anche con l'aiuto di strumenti di intelligenza artificiale che leggono questi numeri, e lo cancelliamo dopo 12 mesi.

In nessun caso mandiamo nome, soprannome, email, codice del profilo o del dispositivo. Per non contarti due volte il gioco tiene un segno sul tuo dispositivo. Puoi spegnere tutto nel gioco: Opzioni, "Conteggi anonimi".
""",
"en": """### Anonymous measurements

To understand where the game is hard to get into and where it breaks we collect three things, without knowing who you are.

- *Counts.* We count how often seven things happen: the game is opened for the first time, the first race starts, the first lap is finished, the second race is finished, someone stays at least three minutes, comes back the next day, shares or invites for the first time. Our server keeps only seven numbers per day.
- *Game errors.* When the game hits a program error it sends us the technical error text, the version number, the city you were racing in, the kind of device (browser, Android or headset) and the time. Before sending, the game removes file paths, addresses and emails. At most 8 per day per device. Each error is deleted automatically after 90 days.
- *Race summaries.* When you finish or leave a race against the computer, the game sends us how it went: version, kind of device, city, car category, number of laps, times and gap on each lap, where and for how long you went off the track, finishing position, the controls and driving aid you used, how the race was set up, whether it is the first one after an installation, your rating of the race if you give one and how smoothly the game ran. We store only the day, not the time or your IP address. We use it to improve the game, also with the help of artificial intelligence tools that read these numbers, and delete it after 12 months.

In no case do we send a name, nickname, email, profile code or device code. So that you are not counted twice, the game keeps a mark on your device. You can switch everything off in the game: Options, "Anonymous counts".
""",
"de": """### Anonyme Messungen

Um zu verstehen, wo der Einstieg ins Spiel schwerfällt und wo es Fehler hat, erfassen wir drei Dinge, ohne zu wissen, wer du bist.

- *Zählung.* Wir zählen, wie oft sieben Dinge passieren: Das Spiel wird zum ersten Mal geöffnet, das erste Rennen startet, die erste Runde wird beendet, das zweite Rennen wird beendet, jemand bleibt mindestens drei Minuten, kommt am nächsten Tag wieder, teilt oder lädt zum ersten Mal ein. Auf unserem Server bleiben nur sieben Zahlen pro Tag.
- *Spielfehler.* Wenn im Spiel ein Programmfehler auftritt, sendet es uns den technischen Fehlertext, die Versionsnummer, die Stadt, in der du gefahren bist, die Geräteart (Browser, Android oder Headset) und die Uhrzeit. Vor dem Senden entfernt das Spiel Dateipfade, Adressen und E-Mails. Höchstens 8 pro Tag und Gerät. Jeder Fehler wird nach 90 Tagen automatisch gelöscht.
- *Rennübersicht.* Wenn du ein Rennen gegen den Computer beendest oder verlässt, sendet uns das Spiel, wie es gelaufen ist: Version, Geräteart, Stadt, Fahrzeugklasse, Rundenzahl, Zeiten und Abstand in jeder Runde, wo und wie lange du von der Strecke abgekommen bist, Platzierung, Steuerung und Fahrhilfe, wie das Rennen eingestellt war, ob es das erste nach einer Installation ist, deine Bewertung des Rennens, wenn du eine abgibst, und wie flüssig das Spiel lief. Wir speichern nur den Tag, nicht die Uhrzeit oder deine IP-Adresse. Wir nutzen die Daten, um das Spiel zu verbessern, auch mit Hilfe von Werkzeugen der künstlichen Intelligenz, die diese Zahlen lesen, und löschen sie nach 12 Monaten.

In keinem Fall senden wir Name, Spitzname, E-Mail, Profil- oder Gerätekennung. Damit du nicht doppelt gezählt wirst, merkt sich das Spiel das auf deinem Gerät. Du kannst alles im Spiel ausschalten: Optionen, "Anonyme Zählung".
""",
}

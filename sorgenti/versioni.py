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
    "titolo": ("Italy Slot Car: novità, versioni e piattaforme", "Italy Slot Car: version history and platforms", "Italy Slot Car: Versionsverlauf und Plattformen"),
    "descr": ("Lo stato di Italy Slot Car oggi e la cronologia delle versioni: cosa è online nel browser, cosa arriva su Android e Meta Quest 3, e cosa è cambiato a ogni versione.",
              "Where Italy Slot Car stands today and its version history: what is live in the browser, what is coming to Android and Meta Quest 3, and what changed in each version.",
              "Der Stand von Italy Slot Car heute und der Versionsverlauf: was im Browser online ist, was für Android und Quest 3 kommt und was sich je Version geändert hat."),
    "h1": ("Novità e versioni", "Version history", "Versionsverlauf"),
    "intro": ("Qui vedi dove si gioca oggi e cosa è cambiato, versione per versione. Scriviamo solo quello che è già online.",
              "Here you can see where to play today and what changed, version by version. We only list what is already live.",
              "Hier siehst du, wo man heute spielt und was sich geändert hat, Version für Version. Wir nennen nur, was schon online ist."),
    "stato_t": ("Dove si gioca oggi", "Where to play today", "Wo man heute spielt"),
    "browser": ("Browser", "Browser", "Browser"), "android": ("Android", "Android", "Android"), "quest": ("Meta Quest 3", "Meta Quest 3", "Meta Quest 3"),
    "attivo": ("Playtest Alpha · versione {v}", "Playtest Alpha · version {v}", "Playtest Alpha · Version {v}"),
    "arrivo": ("In arrivo", "Coming soon", "Demnächst"),
    "browser_d": ("Versione di prova, gratis e senza installare nulla. La versione completa è in arrivo per Meta Quest 3 e Android.", "Test version, free and with nothing to install. The full version is coming to Meta Quest 3 and Android.", "Testversion, kostenlos und ohne Installation. Die Vollversion kommt für Meta Quest 3 und Android."),
    "android_d": ("L'app per telefono è in preparazione.", "The phone app is in the works.", "Die App fürs Handy ist in Arbeit."),
    "quest_d": ("La pista sul tavolo di casa, nel visore.", "The track on your own table, in the headset.", "Die Bahn auf dem eigenen Tisch, im Headset."),
    "gioca": ("Gioca nel browser", "Play in the browser", "Im Browser spielen"),
    "crono_t": ("Cronologia", "History", "Verlauf"),
    "versione": ("Versione", "Version", "Version"),
    "attuale": ("attuale", "current", "aktuell"),
    "leggi": ("Leggi l'articolo", "Read the article", "Artikel lesen"),
    "piede": ("Browser: Playtest Alpha {v} · Android: in arrivo · Meta Quest 3: in arrivo", "Browser: Playtest Alpha {v} · Android: coming soon · Meta Quest 3: coming soon",
              "Browser: Playtest Alpha {v} · Android: demnächst · Meta Quest 3: demnächst"),
}
DATE = {"2026-12-26": ("26 dicembre 2026", "26 December 2026", "26. Dezember 2026"), "2026-12-27": ("27 dicembre 2026", "27 December 2026", "27. Dezember 2026"), "2026-12-28": ("28 dicembre 2026", "28 December 2026", "28. Dezember 2026"), "2026-12-29": ("29 dicembre 2026", "29 December 2026", "29. Dezember 2026"), "2026-12-30": ("30 dicembre 2026", "30 December 2026", "30. Dezember 2026"), "2026-12-31": ("31 dicembre 2026", "31 December 2026", "31. Dezember 2026"), "2027-01-01": ("1 gennaio 2027", "1 January 2027", "1. Januar 2027"), "2027-01-02": ("2 gennaio 2027", "2 January 2027", "2. Januar 2027")}
VERSIONI = [
    {"n": "0.102", "data": "2027-01-02", "punti": [
        ("Stile nuovo in tutto il gioco: menu, mappa, gara e fine gara.", "A new look for the whole game: menus, map, race and end of race.", "Neuer Look im ganzen Spiel: Menüs, Karte, Rennen und Rennende."),
        ("La voce Piste apre sempre la mappa d'Italia.", "The Tracks button always opens the map of Italy.", "Der Menüpunkt Strecken öffnet immer die Italienkarte."),
        ("In pausa c'è il tasto RIPRENDI per tornare subito in gara.", "The pause menu has a RESUME button that takes you straight back to the race.", "In der Pause bringt dich die Taste WEITER sofort zurück ins Rennen."),
    ]},
    {"n": "0.101", "data": "2027-01-02", "punti": [
        ("Un primo giro nuovo per chi comincia, con Nonno Gino che ti accompagna a Pisa.", "A new first lap for beginners, with Nonno Gino guiding you around Pisa.", "Eine neue erste Runde für Einsteiger: Nonno Gino begleitet dich durch Pisa."),
        ("All'arrivo nel gioco trovi un solo tasto, GIOCA, e parti subito.", "When you arrive in the game there is a single PLAY button, and off you go.", "Beim Start gibt es nur eine Taste, SPIELEN, und schon geht es los."),
        ("Le auto hanno i colori dei loro disegni.", "The cars now have the colours of their drawings.", "Die Autos haben jetzt die Farben ihrer Zeichnungen."),
    ]},
    {"n": "0.100", "data": "2027-01-02", "punti": [
        ("Dopo ogni gara vedi la piantina della pista con le tue curve, una per una.", "After every race you see a plan of the track with your corners, one by one.", "Nach jedem Rennen siehst du einen Plan der Strecke mit deinen Kurven, eine nach der anderen."),
        ("Poi torna la mappa d'Italia, con la città in cui hai appena corso e la prossima.", "Then the map of Italy comes back, with the city you have just raced in and the next one.", "Danach kommt die Italienkarte zurück, mit der Stadt, in der du gerade gefahren bist, und der nächsten."),
    ]},
    {"n": "0.99", "data": "2027-01-02", "punti": [
        ("Nonno Gino commenta la gara con le sue frasi, scritte sullo schermo mentre corri.", "Nonno Gino comments on the race with his own lines, shown on screen while you drive.", "Nonno Gino kommentiert das Rennen mit seinen Sprüchen, die beim Fahren auf dem Bildschirm stehen."),
        ("In curva ricevi un voto su come sei entrato.", "In the corners you get a rating for how you entered.", "In den Kurven bekommst du eine Note dafür, wie du hineingefahren bist."),
        ("Opzioni riordinate e rumore del motore meno forte.", "Tidier options and a quieter engine sound.", "Aufgeräumte Optionen und ein leiseres Motorgeräusch."),
    ]},
    {"n": "0.97", "data": "2027-01-01", "punti": [
        ("Garage rifatto come un banco da lavoro, con quattro schede: Modelli, Assetto, Officina e Carrozzeria.", "The garage is now a workbench with four sections: cars, setup, workshop and bodywork.", "Die Garage ist jetzt eine Werkbank mit vier Bereichen: Modelle, Abstimmung, Werkstatt und Karosserie."),
        ("84 oggetti da collezione ridisegnati in 3D.", "84 collectables redrawn in 3D.", "84 Sammelobjekte in 3D neu gestaltet."),
        ("Le bandiere storiche delle città lungo la pista e sul gagliardetto dell'auto.", "The cities' historic flags along the track and on the car's pennant.", "Die historischen Flaggen der Städte an der Strecke und auf dem Wimpel des Autos."),
        ("Primo caricamento più leggero: 136 MB invece di 187.", "Lighter first load: 136 MB instead of 187.", "Weniger Daten beim ersten Laden: 136 statt 187 MB."),
    ]},
    {"n": "0.96", "data": "2027-01-01", "punti": [
        ("Scheda Oggi: tre carte con cosa fare, e un tasto che ti porta subito in pista.", "Today page: three cards with what to do, and a button that takes you straight to the track.", "Seite Heute: drei Karten mit dem, was ansteht, und eine Taste, die dich direkt auf die Strecke bringt."),
        ("Benvenuto in quattro passi per chi entra la prima volta.", "A four-step welcome for first-time players.", "Begrüßung in vier Schritten für alle, die zum ersten Mal spielen."),
        ("Prima delle curve strette si accendono gli stop rossi sull'auto.", "Red brake lights come on before tight corners.", "Vor engen Kurven leuchten am Auto die roten Bremslichter."),
        ("Il dono trovato in pista cade con un'animazione, e se esci di strada lo perdi.", "The gift you find on the track drops in with an animation, and you lose it if you leave the road.", "Das Geschenk auf der Strecke fällt jetzt mit einer Animation herab, und du verlierst es, wenn du von der Straße abkommst."),
        ("Coppe più lunghe, da 4 e 5 giri. La gara veloce online è da 5.", "Longer cups, over 4 and 5 laps. The quick online race is 5 laps.", "Längere Pokalrennen über 4 und 5 Runden. Das schnelle Online-Rennen geht über 5."),
        ("Sulla mappa i nomi delle città aperte sono sempre scritti.", "The names of open cities are always shown on the map.", "Die Namen der offenen Städte stehen jetzt immer auf der Karte."),
    ]},
    {"n": "0.95", "data": "2027-01-01", "punti": [
        ("Nel duello contro il fantasma il tasto GARA! ti dice subito cosa fare: se manca il tuo giro da battere, lo registri e poi parti.", "In the duel against the ghost, the race button tells you what to do: if there is no lap of yours to beat yet, you record one and then start.", "Im Duell gegen das Geisterauto sagt dir die Renntaste sofort, was zu tun ist: Fehlt noch eine eigene Runde zum Schlagen, fährst du sie ein und startest dann."),
        ("Dalla schermata dei comandi si torna al menu con un tasto.", "One button takes you from the controls screen back to the menu.", "Von der Seite mit der Steuerung kommst du mit einer Taste zurück ins Menü."),
        ("I doni sulla pista hanno un avviso, una scatola ben visibile e un punto sulla mappina.", "Gifts on the track come with an alert, an easy-to-see box and a dot on the mini-map.", "Geschenke auf der Strecke haben einen Hinweis, eine gut sichtbare Kiste und einen Punkt auf der Minikarte."),
    ]},
    {"n": "0.94", "data": "2027-01-01", "punti": [
        ("Quando gli altri hanno finito, dalla pausa puoi terminare la gara.", "Once the others have finished, you can end the race from the pause menu.", "Wenn die anderen im Ziel sind, kannst du das Rennen im Pausenmenü beenden."),
    ]},
    {"n": "0.93", "data": "2026-12-31", "punti": [
        ("Le gare online con gli amici sono aperte dal primo ingresso. Se hai il codice di una stanza, lo scrivi direttamente sulla mappa.", "Online races with friends are open from your first visit. If you have a room code, type it straight on the map.", "Online-Rennen mit Freunden sind ab dem ersten Besuch offen. Hast du einen Raumcode, gibst du ihn direkt auf der Karte ein."),
        ("Se la rete cade durante il caricamento, il gioco riprende da solo oppure mostra il tasto Riprova.", "If the connection drops while loading, the game resumes by itself or shows a Retry button.", "Bricht die Verbindung beim Laden ab, macht das Spiel von selbst weiter oder zeigt eine Taste zum Wiederholen."),
    ]},
    {"n": "0.92", "data": "2026-12-31", "punti": [
        ("Quando l'auto rientra in pista e a fine gara, la telecamera non passa più attraverso le case.", "When the car returns to the track and at the end of a race, the camera no longer passes through houses.", "Wenn das Auto auf die Strecke zurückkehrt und am Rennende fährt die Kamera nicht mehr durch Häuser."),
    ]},
    {"n": "0.91", "data": "2026-12-31", "punti": [
        ("Il giro guidato arriva fino al traguardo.", "The guided lap now runs all the way to the finish line.", "Die geführte Runde geht jetzt bis ins Ziel."),
    ]},
    {"n": "0.90", "data": "2026-12-31", "punti": [
        ("Al primo ingresso puoi fare il giro guidato con Nonno Gino: circa due minuti a Pisa per imparare i comandi.", "On your first visit you can take the guided lap with Nonno Gino: about two minutes in Pisa to learn the controls.", "Beim ersten Besuch kannst du die geführte Runde mit Nonno Gino fahren: etwa zwei Minuten in Pisa, um die Steuerung zu lernen."),
        ("Mentre guidi leggi il nome della via vera. Lungo la pista ci sono cartelloni con i cibi del posto.", "As you drive you see the name of the real street. Billboards along the track show local food.", "Beim Fahren siehst du den Namen der echten Straße. Plakate an der Strecke zeigen Spezialitäten aus der Gegend."),
        ("Pioggia a scelta, dalla voce Meteo, con la strada bagnata. Di sera e di notte si accendono le finestre.", "Optional rain, under Weather, with a wet road. Windows light up in the evening and at night.", "Regen nach Wunsch, unter Wetter, mit nasser Straße. Abends und nachts leuchten die Fenster."),
        ("Duello contro il pilota appena più veloce di te.", "Duel against the driver just ahead of your time.", "Duell gegen den Fahrer, der knapp schneller ist als du."),
        ("Menu con scritte più grandi, e i megabyte scaricati sotto la percentuale.", "Larger text in the menu, and the megabytes downloaded shown below the percentage.", "Größere Schrift im Menü, und die geladenen Megabyte unter der Prozentzahl."),
    ]},
    {"n": "0.88", "data": "2026-12-31", "punti": [
        ("Sestri Levante, Bologna, Noto, Assisi, Roma e Roma San Pietro rifinite: porte, negozi, finestre e pietre come nelle città più curate.", "Sestri Levante, Bologna, Noto, Assisi, Rome and Rome St Peter's refined: doors, shops, windows and stonework to match the most detailed cities.", "Sestri Levante, Bologna, Noto, Assisi, Rom und Rom Petersplatz verfeinert: Türen, Läden, Fenster und Steine wie in den am besten ausgearbeiteten Städten."),
        ("L'Arno a Firenze ha le onde.", "The Arno in Florence now has waves.", "Der Arno in Florenz hat jetzt Wellen."),
        ("La vista dall'alto resta sempre sopra l'auto, anche nei vicoli.", "The top view always stays above the car, even in narrow streets.", "Die Ansicht von oben bleibt immer über dem Auto, auch in engen Gassen."),
    ]},
    {"n": "0.87", "data": "2026-12-31", "punti": [
        ("Sulla mappa le città chiuse sono grigie con il lucchetto. Pisa e Roma San Pietro sono aperte a tutti.", "On the map, locked cities are grey with a padlock. Pisa and Rome St Peter's are open to everyone.", "Auf der Karte sind geschlossene Städte grau und haben ein Schloss. Pisa und Rom Petersplatz sind für alle offen."),
        ("Senza iscriverti: finisci una gara, lascia un parere e scegli una città da aprire. Con l'iscrizione le apri tutte.", "Without signing up: finish a race, leave your opinion and pick a city to open. Sign up and they all open.", "Ohne Anmeldung: Beende ein Rennen, gib deine Meinung ab und wähle eine Stadt zum Öffnen. Mit der Anmeldung öffnest du alle."),
        ("Se sei iscritto voti la prossima città fra Torino, Cortina e Palermo.", "Registered players vote for the next city: Turin, Cortina or Palermo.", "Angemeldete Spieler stimmen über die nächste Stadt ab: Turin, Cortina oder Palermo."),
        ("Premi che scendono col paracadute sulla pista, e la nuova gara Festa.", "Prizes that parachute down onto the track, and the new Party race.", "Preise, die am Fallschirm auf die Strecke schweben, und das neue Party-Rennen."),
        ("Ogni gara parte dalla vista di inseguimento.", "Every race starts in the chase view.", "Jedes Rennen startet in der Verfolgeransicht."),
        ("Mappa d'Italia più brillante, con una base sotto ogni città.", "A brighter map of Italy, with a base under each city.", "Eine leuchtendere Italienkarte, mit einem Sockel unter jeder Stadt."),
    ]},
    {"n": "0.86", "data": "2026-12-31", "punti": [
        ("Napoli ha un giro nuovo nel rione Santa Lucia, con una classifica nuova.", "Naples has a new lap in the Santa Lucia district, with a new leaderboard.", "Neapel hat eine neue Runde im Viertel Santa Lucia, mit einer neuen Bestenliste."),
        ("La vista d'inseguimento resta nei vicoli invece di salire sui tetti.", "The chase view stays in the narrow streets instead of climbing above the roofs.", "Die Verfolgerkamera bleibt in den Gassen, statt über die Dächer zu steigen."),
        ("Nella vista dall'alto gli alberi non coprono più l'auto.", "In the top view, trees no longer hide the car.", "In der Ansicht von oben verdecken Bäume das Auto nicht mehr."),
    ]},
    {"n": "0.85", "data": "2026-12-30", "punti": [
        ("A Milano e Roma San Pietro i palazzi che avevano fianchi lisci ora hanno le finestre, e a Milano il marciapiede arriva fino alla strada.", "In Milan and Rome St Peter's, buildings that had blank sides now have windows, and in Milan the pavement reaches the road.", "In Mailand und Rom Petersplatz haben Gebäude mit bisher glatten Seiten jetzt Fenster, und in Mailand reicht der Gehweg bis an die Straße."),
        ("La regia TV cambia inquadratura prima di perdere l'auto.", "The TV view changes shot before it loses the car.", "Die TV-Regie wechselt die Einstellung, bevor sie das Auto verliert."),
        ("La vista d'inseguimento sta in mezzo alla strada, più lontana dai muri.", "The chase view stays in the middle of the road, further from the walls.", "Die Verfolgerkamera bleibt in der Straßenmitte, weiter weg von den Wänden."),
    ]},
    {"n": "0.84", "data": "2026-12-30", "punti": [
        ("La telecamera non finisce più dentro la giostra di Firenze e tiene conto di chioschi, fontane e basamenti.", "The camera no longer ends up inside the Florence carousel, and it takes kiosks, fountains and plinths into account.", "Die Kamera landet nicht mehr im Karussell von Florenz und berücksichtigt Kioske, Brunnen und Sockel."),
        ("La regia TV sta più lontana da pali e cartelli, e nelle riprese ravvicinate l'auto resta in vista più a lungo.", "The TV view keeps further away from poles and signs, and in close-ups the car stays in view for longer.", "Die TV-Regie hält mehr Abstand zu Masten und Schildern, und bei Nahaufnahmen bleibt das Auto länger im Bild."),
        ("L'auto fantasma sparisce quando è davanti alla telecamera.", "The ghost car disappears when it is right in front of the camera.", "Das Geisterauto verschwindet, wenn es direkt vor der Kamera ist."),
    ]},
    {"n": "0.83", "data": "2026-12-30", "punti": [
        ("Regia TV più calma: le telecamere seguono l'auto più a lungo e lo zoom è più morbido.", "Calmer TV view: the cameras follow the car for longer and the zoom is smoother.", "Ruhigere TV-Regie: Die Kameras folgen dem Auto länger, und der Zoom ist weicher."),
        ("Vista d'inseguimento più pulita nei vicoli.", "Cleaner chase view in narrow streets.", "Sauberere Verfolgerkamera in engen Gassen."),
        ("In salita, dall'abitacolo si vede la strada.", "Going uphill, the cockpit view now looks at the road.", "Bergauf blickt die Cockpit-Ansicht jetzt auf die Straße."),
    ]},
    {"n": "0.82", "data": "2026-12-30", "punti": [
        ("Il fantasma non copre più lo schermo, e bandiere e alberi si fanno da parte vicino alla telecamera.", "The ghost car no longer covers the screen, and flags and trees move out of the way near the camera.", "Das Geisterauto verdeckt den Bildschirm nicht mehr, und Fahnen und Bäume machen vor der Kamera Platz."),
        ("La vista d'inseguimento resta nella via quasi ovunque, invece di salire sopra i tetti.", "The chase view stays in the street almost everywhere instead of rising above the roofs.", "Die Verfolgerkamera bleibt fast überall in der Straße, statt über die Dächer zu steigen."),
        ("La regia TV sceglie il punto da cui l'auto si vede meglio.", "The TV view picks the spot where you see the car best.", "Die TV-Regie wählt die Stelle, von der man das Auto am besten sieht."),
    ]},
    {"n": "0.81", "data": "2026-12-30", "punti": [
        ("Nel browser Pisa e Roma San Pietro sono aperte a tutti. Le altre dieci città si aprono con l'iscrizione gratuita: un soprannome e un'email da confermare, oppure Google. Sotto i 14 anni serve l'email di un genitore.", "In the browser, Pisa and Rome St Peter's are open to everyone. The other ten cities open with a free sign-up: a nickname and an email to confirm, or Google. Under 16 we need a parent's email.", "Im Browser sind Pisa und Rom Petersplatz für alle offen. Die anderen zehn Städte öffnen sich mit der kostenlosen Anmeldung: ein Spitzname und eine E-Mail zum Bestätigen oder Google. Unter 16 brauchen wir die E-Mail eines Elternteils."),
        ("Gara a eliminazione: chi esce per primo ora è in fondo alla classifica.", "Elimination race: whoever goes out first is now last in the results.", "Ausscheidungsrennen: Wer zuerst ausscheidet, steht jetzt am Ende der Wertung."),
    ]},
    {"n": "0.80", "data": "2026-12-30", "punti": [
        ("Nel browser il costruttore «La mia pista» è aperto a tutti dal primo livello, e un collegamento può aprirlo con una pista già caricata.", "In the browser the \"My track\" builder is now open to everyone from level one, and a link can open it with a layout already loaded.", "Im Browser ist der Baukasten „Meine Strecke“ jetzt für alle ab Level eins offen, und ein Link kann ihn mit einer fertigen Strecke öffnen."),
        ("Mentre costruisci, la città non copre più la pista.", "While you build, the city no longer covers the track.", "Beim Bauen verdeckt die Stadt die Strecke nicht mehr."),
        ("Muri chiari meno abbagliati e bandiere che non coprono la vista.", "Light walls are less glaring and flags no longer block the view.", "Helle Mauern blenden weniger, und Fahnen verdecken die Sicht nicht mehr."),
    ]},
    {"n": "0.79", "data": "2026-12-30", "punti": [
        ("Cielo aperto fino all'orizzonte al posto dei rami: di giorno, al tramonto e di notte.", "Open sky all the way to the horizon instead of branches: by day, at sunset and at night.", "Freier Himmel bis zum Horizont statt der Äste: am Tag, bei Sonnenuntergang und in der Nacht."),
        ("Facciate più ricche in dieci città.", "Richer building fronts in ten cities.", "Reichere Fassaden in zehn Städten."),
        ("Cambiare città è più chiaro: il tasto è in cima a «Gioca» e lo ritrovi a fine gara.", "Changing city is clearer: the button is at the top of the play menu and at the end of each race.", "Der Städtewechsel ist klarer: Die Taste steht oben im Spielmenü und am Ende jedes Rennens."),
    ]},
    {"n": "0.77", "data": "2026-12-29", "punti": [
        ("Nelle Opzioni puoi spegnere i «Conteggi anonimi» anche nel browser.", "You can now switch off \"Anonymous counts\" in Options in the browser too.", "In den Optionen kannst du die „Anonyme Zählung“ jetzt auch im Browser ausschalten."),
    ]},
    {"n": "0.76", "data": "2026-12-29", "punti": [
        ("Il gioco nel browser ora si chiama Playtest Alpha: lo leggi sulla mappa e durante il caricamento.", "The browser game is now called Playtest Alpha: you see it on the map and while loading.", "Das Browserspiel heißt jetzt Playtest Alpha: Du siehst es auf der Karte und beim Laden."),
        ("Guida ai tasti prima della gara. Con «Non mostrare più» sparisce, e la riapri dalle Opzioni con «Rivedi i comandi».", "A guide to the controls before the race. You can hide it for good and open it again from Options.", "Eine Anleitung zur Steuerung vor dem Rennen. Du kannst sie dauerhaft ausblenden und in den Optionen wieder öffnen."),
        ("Profilo in due pagine: «Pilota e amici» e «Passaporto d'Italia».", "Your profile now has two pages: one for your driver and friends, one for your passport of Italy.", "Dein Profil hat jetzt zwei Seiten: eine für Fahrer und Freunde, eine für deinen Italien-Pass."),
        ("Conteggi ed errori del gioco inviati senza nome, per capire dove migliorarlo. I dettagli sono nella pagina Privacy.", "Counts and game errors are sent without names, so we know what to improve. Details are on the Privacy page.", "Zählungen und Spielfehler werden ohne Namen gesendet, damit wir wissen, was besser werden muss. Einzelheiten stehen auf der Datenschutzseite."),
    ]},
    {"n": "0.75", "data": "2026-12-29", "punti": [
        ("Dal sito il gioco si apre nella lingua della pagina: italiano, inglese o tedesco. La lingua scelta nelle Opzioni resta sempre la tua.", "Opened from the site, the game starts in the language of the page: Italian, English or German. The language you pick in Options always wins.", "Von der Website aus startet das Spiel in der Sprache der Seite: Italienisch, Englisch oder Deutsch. Die in den Optionen gewählte Sprache hat immer Vorrang."),
        ("Motore delle auto meno spinto.", "Car motors toned down.", "Motoren der Autos etwas gezähmt."),
    ]},
    {"n": "0.74", "data": "2026-12-29", "punti": [
        ("Sulla mappa d'Italia una fascia gialla ti dice chi ha battuto il tuo tempo o chi ti ha invitato, con il tasto «Rispondi».", "On the map of Italy a yellow band tells you who beat your time or who invited you, with a \"Reply\" button.", "Auf der Italienkarte zeigt ein gelbes Band, wer deine Zeit geschlagen oder dich eingeladen hat, mit der Taste „Antworten“."),
        ("Quando sfidi un amico vedi se sta ancora scaricando la città.", "When you challenge a friend you can see if they are still downloading the city.", "Wenn du einen Freund herausforderst, siehst du, ob er die Stadt noch herunterlädt."),
    ]},
    {"n": "0.73", "data": "2026-12-29", "punti": [
        ("Primo scarico più leggero: da 459 a 193 MB. Le città arrivano una alla volta quando le scegli (da 26 a 41 MB l'una) e poi restano nel browser.", "A lighter first download: from 459 down to 193 MB. Cities now arrive one at a time when you pick them (26 to 41 MB each) and then stay in the browser.", "Leichterer erster Download: von 459 auf 193 MB. Die Städte kommen einzeln, wenn du sie wählst (je 26 bis 41 MB), und bleiben dann im Browser."),
        ("Nelle sfide «Annulla» riporta all'elenco.", "In challenges, \"Cancel\" takes you back to the list.", "Bei Herausforderungen führt „Abbrechen“ zurück zur Liste."),
    ]},
    {"n": "0.72", "data": "2026-12-28", "punti": [
        ("La sfida di un amico compare ovunque (mappa, menu, profilo, Amici) in pochi secondi.", "A friend's challenge now shows up everywhere (map, menu, profile, Friends) within seconds.", "Die Herausforderung eines Freundes erscheint in wenigen Sekunden überall (Karte, Menü, Profil, Freunde)."),
        ("Caricamento con la percentuale; dalla seconda visita il gioco non si riscarica.", "Loading shows a percentage; from the second visit the game is not downloaded again.", "Ladeanzeige mit Prozent; ab dem zweiten Besuch wird das Spiel nicht erneut heruntergeladen."),
    ]},
    {"n": "0.71", "data": "2026-12-28", "punti": [
        ("Correzioni: l'auto uscita di pista non entra più con uno spigolo nel terreno.", "Fixes: a car that has left the track no longer digs a corner into the ground.", "Korrekturen: Ein Auto neben der Bahn taucht nicht mehr mit einer Ecke in den Boden ein."),
    ]},
    {"n": "0.70", "data": "2026-12-28", "punti": [
        ("Quando apri il gioco, se sei iscritto vedi chi ha battuto il tuo tempo in una città: con «Rispondi» corri subito contro quel giro.", "When you open the game, registered players see who beat their time in a city: \"Reply\" puts you straight on track against that lap.", "Beim Öffnen des Spiels sehen angemeldete Spieler, wer ihre Zeit in einer Stadt geschlagen hat: Mit „Antworten“ fährst du sofort gegen diese Runde."),
    ]},
    {"n": "0.69", "data": "2026-12-28", "punti": [
        ("La telecamera dietro l'auto non viene più coperta dagli ostacoli stretti.", "The chase camera is no longer blocked by narrow obstacles.", "Die Kamera hinter dem Auto wird nicht mehr von schmalen Hindernissen verdeckt."),
        ("Le telecamere non finiscono più dentro le chiome degli alberi.", "Cameras no longer end up inside the tree crowns.", "Die Kameras landen nicht mehr in den Baumkronen."),
    ]},
    {"n": "0.67", "data": "2026-12-28", "punti": [
        ("Riviste tutte le uscite di curva: l'auto resta sempre sopra la strada e fuori dai muri, e dall'acqua rientra subito.", "Every corner exit reworked: the car always stays above the road and out of the walls, and comes straight back from the water.", "Alle Abflüge in den Kurven überarbeitet: Das Auto bleibt immer über der Straße und außerhalb der Mauern und kommt aus dem Wasser sofort zurück."),
        ("Dopo un'uscita vedi quanto tempo hai perso.", "After going off you see how much time you lost.", "Nach einem Abflug siehst du, wie viel Zeit du verloren hast."),
    ]},
    {"n": "0.66", "data": "2026-12-28", "punti": [
        ("Menu a schermo intero e benvenuto in sei pagine per chi entra la prima volta.", "Full-screen menu and a six-page welcome for first-time players.", "Menü im Vollbild und eine Begrüßung in sechs Seiten für neue Spieler."),
        ("Cartolina «Condividi» dopo la gara e «Invita un amico»: 100 Spazzole in premio a tutti e due.", "A \"Share\" postcard after the race and \"Invite a friend\": a 100 Brushes reward for both of you.", "Postkarte „Teilen“ nach dem Rennen und „Freund einladen“: 100 Bürsten als Prämie für beide."),
        ("Negozio dei pezzi, dal livello 4.", "Parts shop, from level 4.", "Teileladen, ab Level 4."),
        ("In partenza la griglia cambia a ogni gara e c'è un amico da battere.", "The starting grid now changes every race and there is a friend to beat.", "Die Startaufstellung wechselt bei jedem Rennen, und es gibt einen Freund zum Schlagen."),
        ("Le dodici città rifatte: tetti delle case più bassi lungo il giro, muri di sostegno e, a Firenze, il ponte Santa Trinita.", "All twelve cities rebuilt: lower rooftops along the lap, retaining walls and, in Florence, the Santa Trinita bridge.", "Alle zwölf Städte neu gebaut: niedrigere Dächer an der Runde, Stützmauern und in Florenz die Brücke Santa Trinita."),
        ("L'auto che esce di pista non finisce più sotto terra.", "A car that leaves the track no longer ends up below ground.", "Ein Auto, das von der Bahn fliegt, landet nicht mehr unter der Erde."),
    ]},
    {"n": "0.61", "data": "2026-12-28", "punti": [
        ("Nelle dodici città le case senza nome lungo il giro sono più basse, così la pista si vede sempre. Chiese, torri e palazzi storici restano alle altezze vere.", "In all twelve cities the unnamed houses along the lap are lower, so the track is always in view. Churches, towers and historic buildings keep their real heights.", "In allen zwölf Städten sind die namenlosen Häuser an der Runde niedriger, damit die Bahn immer sichtbar bleibt. Kirchen, Türme und historische Gebäude behalten ihre echten Höhen."),
        ("Più dettagli sui monumenti.", "More detail on the monuments.", "Mehr Details an den Monumenten."),
        ("Schermo più pulito in gara e nuova opzione «Guida pura».", "A cleaner screen while racing and a new \"Pure driving\" option.", "Aufgeräumter Bildschirm im Rennen und neue Option „Pures Fahren“."),
        ("Nelle gare online si parte tutti insieme.", "Online races now start for everyone at the same moment.", "In Online-Rennen starten jetzt alle gleichzeitig."),
        ("Primo giro guidato più corto.", "A shorter guided first lap.", "Kürzere geführte erste Runde."),
    ]},
    {"n": "0.60", "data": "2026-12-28", "punti": [
        ("Sestri Levante rifatta con le salite vere: giro nuovo di 1183 metri, da viale Rimembranza a piazza Matteotti, con la Curva delle due baie.", "Sestri Levante rebuilt with its real slopes: a new 1,183-metre lap from Viale Rimembranza to Piazza Matteotti, with the Two Bays Corner.", "Sestri Levante mit den echten Steigungen neu gebaut: neue Runde von 1183 Metern, von der Viale Rimembranza zur Piazza Matteotti, mit der Kurve der zwei Buchten."),
        ("La classifica di Sestri Levante riparte da zero.", "The Sestri Levante leaderboard restarts from zero.", "Die Bestenliste von Sestri Levante beginnt bei null."),
        ("Alberi con chiome a fronde in tutte le dodici città.", "Trees with leafy crowns in all twelve cities.", "Bäume mit Laubkronen in allen zwölf Städten."),
    ]},
    {"n": "0.59", "data": "2026-12-27", "punti": [
        ("Quattro città nuove: Firenze, Roma San Pietro, Milano e Napoli. Le città sono dodici.", "Four new cities: Florence, Rome St Peter's, Milan and Naples. That makes twelve.", "Vier neue Städte: Florenz, Rom Petersplatz, Mailand und Neapel. Damit sind es zwölf."),
        ("La mappa d'Italia del menu è anche in inglese e tedesco.", "The map of Italy in the menu is now in English and German too.", "Die Italienkarte im Menü gibt es jetzt auch auf Englisch und Deutsch."),
        ("Curve famose: in ogni città una curva ha il suo nome.", "Famous corners: in every city one corner has its own name.", "Berühmte Kurven: In jeder Stadt trägt eine Kurve ihren Namen."),
        ("Staffetta in famiglia: ci si passa il comando sullo stesso schermo.", "Family relay: you hand over the controls on the same screen.", "Familienstaffel: Man gibt die Steuerung am selben Bildschirm weiter."),
    ]},
    {"n": "0.58", "data": "2026-12-27", "punti": [
        ("Il primo giro guidato si fa nella città che scegli, non più su una pista di prova. Chi sa già guidare lo salta con un tasto.", "The guided first lap now takes place in the city you choose, no longer on a practice track. If you already know how to drive, one button skips it.", "Die geführte erste Runde findet jetzt in der Stadt statt, die du wählst, nicht mehr auf einer Übungsbahn. Wer schon fahren kann, überspringt sie mit einer Taste."),
        ("Durante il caricamento compaiono curiosità vere sulla città.", "While the game loads you see true facts about the city.", "Beim Laden erscheinen echte Fakten über die Stadt."),
    ]},
    {"n": "0.57", "data": "2026-12-27", "punti": [
        ("Corro per la mia città: scegli una città e ogni giro pulito le porta un punto nella classifica del mese.", "Race for your city: pick a city and every clean lap brings it a point in the monthly ranking.", "Fahre für deine Stadt: Wähle eine Stadt, und jede saubere Runde bringt ihr einen Punkt in der Monatswertung."),
        ("Impresa comune della settimana: i giri puliti di tutti si sommano verso un traguardo.", "Weekly team goal: everyone's clean laps add up towards one target.", "Gemeinsames Wochenziel: Die sauberen Runden aller zählen auf ein Ziel hin."),
        ("Varianti del giro: contromano e di notte.", "Lap variants: reverse direction and night.", "Rundenvarianten: gegen die Fahrtrichtung und bei Nacht."),
        ("Il pubblico reagisce a sorpassi e uscite; un avviso ti dice quando stai per uscire.", "The crowd reacts to overtakes and crashes; a warning tells you when you are about to come off.", "Das Publikum reagiert auf Überholmanöver und Abflüge; ein Hinweis warnt dich kurz vor dem Abflug."),
        ("Tre prove di specialità nella scuola piloti e nuovi particolari sui monumenti.", "Three speciality tests in the driving school and new details on the monuments.", "Drei Spezialprüfungen in der Fahrschule und neue Details an den Monumenten."),
    ]},
    {"n": "0.56", "data": "2026-12-27", "punti": [
        ("Salite e discese vere a Pisa, Verona, Roma, Bologna, Sirmione, Noto e Assisi: le strade seguono le quote reali.", "Real climbs and descents in Pisa, Verona, Rome, Bologna, Sirmione, Noto and Assisi: the streets follow the real elevations.", "Echte Steigungen und Gefälle in Pisa, Verona, Rom, Bologna, Sirmione, Noto und Assisi: Die Straßen folgen den echten Höhen."),
        ("L'auto sente la pendenza: in salita spinge meno, sui dossi si alleggerisce.", "The car feels the slope: it pulls less uphill and goes light over crests.", "Das Auto spürt die Neigung: Bergauf zieht es weniger, über Kuppen wird es leicht."),
        ("In queste sette città le classifiche ripartono da zero. Sestri Levante tiene i suoi tempi.", "In these seven cities the leaderboards restart from zero. Sestri Levante keeps its times.", "In diesen sieben Städten beginnen die Bestenlisten bei null. Sestri Levante behält seine Zeiten."),
        ("Il gioco si chiama Italy Slot Car in tutte le sue scritte.", "The game is now called Italy Slot Car everywhere in its texts.", "Das Spiel heißt jetzt überall Italy Slot Car."),
    ]},
    {"n": "0.55", "data": "2026-12-27", "punti": [
        ("Gioco più fluido in tutte le città, anche con il pubblico lungo le strade.", "Smoother play in every city, even with crowds along the streets.", "Flüssigeres Spiel in allen Städten, auch mit Publikum an den Straßen."),
    ]},
    {"n": "0.54", "data": "2026-12-27", "punti": [
        ("Musica e suoni anche nel browser.", "Music and sound in the browser too.", "Musik und Sound jetzt auch im Browser."),
        ("Le 25 auto sono state rifatte da zero: forme nuove, livree e sponsor inventati.", "All 25 cars have been rebuilt from scratch: new shapes, with invented liveries and sponsors.", "Alle 25 Autos wurden von Grund auf neu gebaut: neue Formen, mit erfundenen Lackierungen und Sponsoren."),
        ("Profilo giocatore: crei il tuo pilota, con casco, tuta e numero, e vedi come guidi.", "Player profile: create your driver, with helmet, suit and number, and see how you drive.", "Spielerprofil: Erstelle deinen Fahrer mit Helm, Anzug und Nummer und sieh, wie du fährst."),
    ]},
    {"n": "0.53", "data": "2026-12-27", "punti": [
        ("Il gioco si apre con la mappa d'Italia: scegli la città da lì.", "The game opens on a map of Italy: pick your city from there.", "Das Spiel beginnt mit der Italienkarte: Wähle dort deine Stadt."),
        ("Sulla mappa le città sono sagome di cartone ritagliate da foto vere, con autori e licenze nella pagina Crediti del gioco.", "On the map the cities are cardboard cut-outs made from real photos, with authors and licences on the game's Credits page.", "Auf der Karte stehen die Städte als Pappfiguren aus echten Fotos, mit Urhebern und Lizenzen auf der Credits-Seite des Spiels."),
        ("Dal sito, \"Gioca questa pista\" salta la mappa e parte subito in città.", "From the site, \"Play this track\" skips the map and starts right in the city.", "Von der Website aus überspringt \"Diese Strecke spielen\" die Karte und startet direkt in der Stadt."),
    ]},
    {"n": "0.52", "data": "2026-12-27", "punti": [
        ("Solo città italiane vere: le piste sono otto, da Sestri Levante a Noto. Le piste da tavolo non ci sono più. Resta \"La mia pista\", quella che costruisci tu.",
         "Real Italian cities only: there are eight tracks, from Sestri Levante to Noto. The tabletop tracks are gone. \"My track\", the one you build yourself, stays.",
         "Nur noch echte italienische Städte: Es gibt acht Strecken, von Sestri Levante bis Noto. Die Tischstrecken sind entfallen. \"Meine Strecke\", die du selbst baust, bleibt."),
        ("Si parte da Pisa. Scuola piloti e campionati si corrono nelle città.", "You start in Pisa. Driving school and championships are raced in the cities.", "Du startest in Pisa. Fahrschule und Meisterschaften werden in den Städten gefahren."),
        ("La sfida della settimana sceglie fra le otto città.", "The weekly challenge picks from the eight cities.", "Die Wochen-Challenge wählt aus den acht Städten."),
        ("Amici: li aggiungi con un codice, vedi chi è online e li sfidi. C'è anche la sfida a caso: se nessuno è libero corri contro il giro registrato di un altro giocatore, e il gioco te lo dice.",
         "Friends: add them with a code, see who is online and challenge them. There is a random match too: if nobody is free you race another player's recorded lap, and the game tells you so.",
         "Freunde: per Code hinzufügen, sehen, wer online ist, und herausfordern. Dazu das Zufallsduell: Ist niemand frei, fährst du gegen die aufgezeichnete Runde eines anderen Spielers, und das Spiel sagt es dir."),
        ("Se la rete cade, il gioco non si ferma più.", "If the connection drops, the game no longer stops.", "Fällt die Verbindung aus, bleibt das Spiel nicht mehr stehen."),
    ]},
    {"n": "0.51", "data": "2026-12-27", "punti": [
        ("Ogni città si apre con un indirizzo: dal sito, \"Gioca questa pista\" ti porta dritto in pista.", "Every city opens from a link: on the site, \"Play this track\" takes you straight onto the track.", "Jede Stadt öffnet sich per Link: Auf der Website bringt dich \"Diese Strecke spielen\" direkt auf die Bahn."),
        ("Sfida della settimana: il tempo sui tre giri va in classifica, visibile a tutti anche sul sito.", "Weekly challenge: your three-lap time goes on the leaderboard, visible to everyone and on the site too.", "Wochen-Challenge: Deine Zeit über drei Runden kommt in die Bestenliste, für alle sichtbar, auch auf der Website."),
        ("Nelle città l'assetto dell'auto è uguale per tutti: conta solo come guidi.", "In the cities the car setup is the same for everyone: only your driving counts.", "In den Städten ist die Abstimmung für alle gleich: Es zählt nur, wie du fährst."),
        ("Accesso con Google più corto: il tuo primo nome diventa il soprannome di partenza, e lo puoi cambiare subito.", "Shorter Google sign-in: your first name becomes your starting nickname, and you can change it right away.", "Kürzere Google-Anmeldung: Dein Vorname wird zum ersten Spitznamen, und du kannst ihn sofort ändern."),
    ]},
    {"n": "50", "data": "2026-12-27", "punti": [
        ("Sei città nuove, ricostruite sulle strade vere: Verona, Roma (Piazza Navona), Bologna, Sirmione, Noto e Assisi. Con Sestri Levante e Pisa le città sono otto.",
         "Six new cities, rebuilt on their real streets: Verona, Rome (Piazza Navona), Bologna, Sirmione, Noto and Assisi. With Sestri Levante and Pisa that makes eight.",
         "Sechs neue Städte, auf ihren echten Straßen nachgebaut: Verona, Rom (Piazza Navona), Bologna, Sirmione, Noto und Assisi. Mit Sestri Levante und Pisa sind es acht."),
        ("Le piste sono 37 e la sfida della settimana sceglie fra tutte.", "There are now 37 tracks, and the weekly challenge picks from all of them.", "Es gibt jetzt 37 Strecken, und die Wochen-Challenge wählt aus allen."),
        ("Modelli e materiali più curati su tutte le piste.", "More refined models and materials on every track.", "Sorgfältigere Modelle und Materialien auf allen Strecken."),
        ("Il gioco nel browser ora pesa circa 318 MB al primo caricamento.", "The browser game now weighs about 318 MB on first load.", "Das Browserspiel ist beim ersten Laden jetzt etwa 318 MB groß."),
    ]},
    {"n": "49", "data": "2026-12-27", "punti": [
        ("Schermata d'ingresso: giochi subito, oppure entri con Google o con un soprannome.", "Opening screen: play right away, or sign in with Google or a nickname.", "Startbildschirm: sofort spielen oder mit Google oder einem Spitznamen anmelden."),
        ("Fine gara nuova, con la telecamera che gira attorno all'auto.", "New end of race, with the camera circling the car.", "Neues Rennende, mit der Kamera, die um das Auto kreist."),
        ("Traguardo su misura: un tempo o una serie di giri puliti calcolati sui tuoi giri.", "A goal made for you: a lap time or a run of clean laps worked out from your own laps.", "Ein Ziel nach Maß: eine Rundenzeit oder eine Serie sauberer Runden, berechnet aus deinen Runden."),
        ("Il fantasma di te stesso: corri contro il tuo primo giorno o contro i mesi passati.", "Your own ghost: race against your first day or against past months.", "Dein eigener Geist: Fahr gegen deinen ersten Tag oder gegen vergangene Monate."),
        ("In classifica entra chi ha scelto un soprannome: i tempi fatti prima partono tutti insieme al momento dell'iscrizione.", "Players who pick a nickname enter the leaderboards: times set earlier are all sent when you sign up.", "In die Bestenlisten kommt, wer einen Spitznamen wählt: Früher gefahrene Zeiten werden bei der Anmeldung alle gesendet."),
    ]},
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

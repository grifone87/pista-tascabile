<?php
declare(strict_types=1);
/** Articoli: come iniziare nel browser, come scegliamo le città, novità della versione 47 (it/en/de). */
return function (Database $db, Articoli $articoli): string {
    $quando = '2026-12-26 19:00:00';
    $lista = [];

    // ---------------------------------------------------------------- iniziare
    $g = ['gruppo' => 'iniziare-browser', 'immagine' => '/assets/img/sestri-lungomare-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'gioco-slot-car-online-gratis',
        'titolo' => 'Gioco di slot car online gratis: come iniziare in cinque minuti',
        'titolo_seo' => 'Gioco slot car online gratis: come iniziare subito',
        'descrizione' => 'Pista Tascabile è un gioco di slot car online gratis, nel browser e senza installare niente. Cosa serve, cosa fare al primo avvio e da quale pista cominciare.',
        'parola_chiave' => 'gioco di slot car online',
        'sommario' => 'Un gioco di slot car online, gratis, che parte dal browser del computer: niente da scaricare a mano, niente account obbligatorio. Ecco i primi cinque minuti, passo per passo.',
        'immagine_alt' => 'Il lungomare di Sestri Levante in scala 1:32 con la pista elettrica',
        'corpo' => <<<'MD'
Pista Tascabile è un gioco di slot car online che si apre nel browser. È gratis, non ha pubblicità e non chiede di installare niente. Ti servono un computer e cinque minuti.

## Cosa serve

- Un computer con un browser recente: Chrome, Edge, Firefox o Safari.
- Una tastiera.
- Una connessione decente per il primo avvio: il gioco scarica circa 130 MB. Dalla seconda volta parte molto più in fretta.

Telefono e visore arriveranno con le loro app. Per ora si gioca da computer.

## Primo avvio

1. Apri [la pagina del gioco](/gioca/) e aspetta che finisca di preparare la pista.
2. Il gioco parte nella lingua del tuo dispositivo: italiano, inglese o tedesco. Si cambia dalle Opzioni.
3. Scegli una pista e un’auto. Se non sai quale, il gioco te ne consiglia tre.
4. Guarda il semaforo e tieni premuto W.

Non serve registrarsi. Il soprannome lo scegli quando vuoi comparire nelle classifiche, e l’email è facoltativa.

## Da quale pista cominciare

Comincia da [Sestri Levante](/it/sestri-levante.html). Ha un lungomare veloce dove prendere confidenza con il gas e un centro stretto dove imparare a frenare. E se conosci il paese, è un piacere riconoscere dove sei.

Poi passa a [Pisa](/it/articoli/pista-slot-car-pisa/), più larga e veloce.

## I primi tre giri

Il primo giro fallo piano, senza uscire mai. Sembra un consiglio da poco, ma è il modo più veloce di imparare una pista.

Dal secondo giro accendi l’aiuto frenata: una striscia colorata sulla corsia ti dice dove alzare il gas. Al terzo, prova a ritardare di poco ogni frenata.

Se esci, premi Spazio e riparti. Capita a tutti: su una pista elettrica si esce.

## Cosa leggere dopo

- [I comandi](/it/articoli/comandi-tastiera-pista-tascabile/): i sei tasti e le viste.
- [Come guidare in curva](/it/articoli/come-guidare-slot-car-in-curva/): la regola che fa il tempo.
- [Cos’è una slot car](/it/articoli/cos-e-una-slot-car/), se non ne hai mai avuta una.

## Con gli amici

Si può giocare online fino a cinque nella stessa stanza virtuale, anche da dispositivi diversi.

Pronto? [Apri il gioco](/gioca/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'free-online-slot-car-game',
        'titolo' => 'Free online slot car game: how to get started in five minutes',
        'titolo_seo' => 'Free online slot car game: get started in minutes',
        'descrizione' => 'Pocket Track is a free online slot car game that runs in your browser, nothing to install. What you need, what to do first and which track to start on.',
        'parola_chiave' => 'online slot car game',
        'sommario' => 'An online slot car game, free, that starts from your computer’s browser: nothing to download by hand, no account required. Here are the first five minutes, step by step.',
        'immagine_alt' => 'The Sestri Levante seafront at 1:32 scale with the slot car track',
        'corpo' => <<<'MD'
Pocket Track is an online slot car game that opens in your browser. It is free, has no ads and asks you to install nothing. You need a computer and five minutes.

## What you need

- A computer with a recent browser: Chrome, Edge, Firefox or Safari.
- A keyboard.
- A decent connection for the first launch: the game downloads about 130 MB. From the second time on it starts much faster.

Phone and headset will get their own apps. For now you play on a computer.

## First launch

1. Open [the game page](/gioca/) and wait for it to finish preparing the track.
2. The game starts in your device language: Italian, English or German. You can change it in Options.
3. Choose a track and a car. If you are not sure, the game suggests three.
4. Watch the lights and hold W.

You do not need to sign up. You pick a nickname when you want to appear on the leaderboards, and email is optional.

## Which track to start on

Start with [Sestri Levante](/en/sestri-levante.html). It has a fast seafront for getting used to the throttle and a tight old town for learning to slow down. And if you know the place, it is a pleasure to recognise where you are.

Then move on to [Pisa](/en/articles/pisa-slot-car-track/), wider and faster.

## Your first three laps

Drive the first lap slowly, without coming off once. It sounds like small advice, but it is the fastest way to learn a track.

From the second lap, switch on the braking aid: a coloured strip on the lane tells you where to lift. On the third, try braking a little later each time.

If you come off, press Space and go again. It happens to everyone: on a slot car track, cars come off.

## What to read next

- [The controls](/en/articles/pocket-track-controls-keyboard/): the six keys and the views.
- [How to drive through corners](/en/articles/how-to-drive-slot-car-through-corners/): the rule that makes lap time.
- [What is a slot car](/en/articles/what-is-a-slot-car/), if you have never had one.

## With friends

You can play online with up to five in the same virtual room, even on different devices.

Ready? [Open the game](/gioca/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'slotcar-spiel-online-kostenlos',
        'titolo' => 'Slotcar-Spiel online kostenlos: In fünf Minuten startklar',
        'titolo_seo' => 'Slotcar-Spiel online kostenlos: in 5 Minuten starten',
        'descrizione' => 'Taschenbahn ist ein kostenloses Slotcar-Spiel online, direkt im Browser, ohne Installation. Was du brauchst und mit welcher Bahn du am besten anfängst.',
        'parola_chiave' => 'Slotcar-Spiel online',
        'sommario' => 'Ein Slotcar-Spiel online, kostenlos, das im Browser am Computer startet: nichts von Hand herunterladen, kein Konto nötig. Die ersten fünf Minuten, Schritt für Schritt.',
        'immagine_alt' => 'Die Uferpromenade von Sestri Levante im Maßstab 1:32 mit der Autorennbahn',
        'corpo' => <<<'MD'
Taschenbahn ist ein Slotcar-Spiel online, das sich im Browser öffnet. Es ist kostenlos, hat keine Werbung und verlangt keine Installation. Du brauchst einen Computer und fünf Minuten.

## Was du brauchst

- Einen Computer mit aktuellem Browser: Chrome, Edge, Firefox oder Safari.
- Eine Tastatur.
- Eine ordentliche Verbindung für den ersten Start: Das Spiel lädt etwa 130 MB. Ab dem zweiten Mal geht es deutlich schneller.

Handy und Brille bekommen eigene Apps. Im Moment spielt man am Computer.

## Der erste Start

1. Öffne [die Spielseite](/gioca/) und warte, bis die Bahn vorbereitet ist.
2. Das Spiel startet in der Sprache deines Geräts: Italienisch, Englisch oder Deutsch. Ändern kannst du sie in den Optionen.
3. Wähle eine Bahn und ein Auto. Wenn du unsicher bist, schlägt dir das Spiel drei vor.
4. Achte auf die Ampel und halte W gedrückt.

Eine Anmeldung ist nicht nötig. Einen Spitznamen wählst du, wenn du in den Bestenlisten stehen willst, und die E-Mail ist freiwillig.

## Mit welcher Bahn anfangen

Fang mit [Sestri Levante](/de/sestri-levante.html) an. Dort gibt es eine schnelle Uferpromenade, um ein Gefühl fürs Gas zu bekommen, und eine enge Altstadt, um das Bremsen zu lernen. Und wer den Ort kennt, erkennt gern wieder, wo er gerade ist.

Danach geht es nach [Pisa](/de/artikel/pisa-slotcar-strecke/), breiter und schneller.

## Die ersten drei Runden

Fahre die erste Runde langsam, ohne ein einziges Mal rauszufliegen. Das klingt nach wenig, ist aber der schnellste Weg, eine Bahn zu lernen.

Ab der zweiten Runde schaltest du die Bremshilfe ein: Ein farbiger Streifen auf der Spur zeigt, wo du vom Gas gehst. In der dritten versuchst du, jedes Mal etwas später zu bremsen.

Wenn du rausfliegst, drück die Leertaste und fahr weiter. Das passiert allen: Auf einer Autorennbahn fliegt man raus.

## Was du danach lesen kannst

- [Die Steuerung](/de/artikel/taschenbahn-steuerung-tastatur/): die sechs Tasten und die Kameras.
- [Kurven fahren](/de/artikel/slotcar-kurven-fahren/): die Regel, die die Rundenzeit macht.
- [Was ist ein Slotcar](/de/artikel/was-ist-ein-slotcar/), falls du nie eines hattest.

## Mit Freunden

Online können bis zu fünf im selben virtuellen Raum fahren, auch mit verschiedenen Geräten.

Bereit? [Öffne das Spiel](/gioca/).
MD,
    ];

    // ---------------------------------------------------------------- come scegliamo le città
    $g = ['gruppo' => 'scelta-citta', 'immagine' => '/assets/img/sestri-basilica-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'citta-italiane-in-miniatura',
        'titolo' => 'Città italiane in miniatura: come scegliamo i luoghi delle piste',
        'titolo_seo' => 'Città italiane in miniatura: come scegliamo i luoghi',
        'descrizione' => 'Non tutte le città italiane in miniatura si possono fare bene. Le tre regole con cui scegliamo i luoghi di Pista Tascabile e cosa controlliamo prima.',
        'parola_chiave' => 'città italiane in miniatura',
        'sommario' => 'Le città italiane in miniatura di Pista Tascabile non sono scelte per il nome. Entra nel gioco solo un luogo che si può ricostruire con le case, le distanze e i monumenti al loro posto.',
        'immagine_alt' => 'La basilica di Sestri Levante ricostruita in scala 1:32 lungo la pista',
        'corpo' => <<<'MD'
Fare città italiane in miniatura è facile da promettere. Basta un nome famoso, due palazzi che lo ricordano e un circuito qualunque. Noi abbiamo deciso di fare il contrario: poche città, ma vere. Queste sono le regole che ci siamo dati per [Pista Tascabile](/it/).

## Regola 1: si deve poter essere fedeli

Un luogo entra nel gioco solo se abbiamo i dati per ricostruirlo: la pianta delle strade e un rilievo delle altezze abbastanza preciso. Per l’Italia usiamo le mappe di OpenStreetMap e il rilievo laser pubblico a 1 metro, dove esiste.

Dove il rilievo manca, aspettiamo. Preferiamo una città in meno a una città fatta a occhio.

## Regola 2: case, distanze e proporzioni al loro posto

Fedele vuol dire tre cose precise.

- **Le distanze sono quelle vere**, divise per 32. A [Sestri Levante](/it/sestri-levante.html) 897 metri di strada diventano 28 metri di pista. A [Pisa](/it/articoli/pista-slot-car-pisa/) 1353 metri diventano 42.
- **Ogni edificio sta dove sta davvero**, con la sua altezza.
- **Una chiesa non diventa mai una casa.** Ogni luogo di culto e ogni monumento della mappa ha un suo modello. Un controllo automatico confronta il modello con il rilievo e ferma il lavoro se qualcosa non torna.

## Regola 3: si deve riconoscere

Chi c’è stato deve poter dire "qui ci sono passato". Per questo scegliamo luoghi con una forma che resta in mente: due baie e un istmo, una piazza con i suoi monumenti, una porta nelle mura.

## Cosa inventiamo, e lo diciamo

Le insegne di negozi, bar e ristoranti sono inventate. Auto e livree sono originali, senza marchi veri.

Quando ritocchiamo qualcosa lo scriviamo. A Sestri alcune case sono più basse del vero, perché la pista si veda dall’alto. A Pisa il varco delle porte è un po’ più largo. Il resto è come nella realtà, e raccontiamo il metodo in [come abbiamo ricostruito Sestri Levante](/it/articoli/sestri-levante-ricostruita-in-scala/).

## Perché tanta cura per una pista elettrica

Perché una curva vera è più bella di una inventata. Ha una ragione: una casa da girare, un lungomare da seguire, una porta da infilare. Si guida meglio una strada che ha un senso.

E perché una pista in scala 1:32 lunga 28 metri in casa non ci sta. In un gioco sì.

## Le prossime città

Altre città italiane arriveranno, una alla volta, solo quando passano queste tre regole. Intanto le prime due sono online: [aprile nel browser](/gioca/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'italian-cities-in-miniature',
        'titolo' => 'Italian cities in miniature: how we choose the places for our tracks',
        'titolo_seo' => 'Italian cities in miniature: how we choose places',
        'descrizione' => 'Not every Italian city can be built well in miniature. The three rules we use to choose places for Pocket Track, and what we check before releasing them.',
        'parola_chiave' => 'Italian cities in miniature',
        'sommario' => 'The Italian cities in miniature in Pocket Track are not chosen for their name. A place only enters the game if it can be rebuilt with houses, distances and monuments where they belong.',
        'immagine_alt' => 'The basilica of Sestri Levante rebuilt at 1:32 scale beside the track',
        'corpo' => <<<'MD'
Italian cities in miniature are easy to promise. A famous name, two buildings that hint at it and any old circuit will do. We decided to go the other way: few cities, but real ones. These are the rules we set for [Pocket Track](/en/).

## Rule 1: it must be possible to be faithful

A place only enters the game if we have the data to rebuild it: the street plan and a height survey that is precise enough. For Italy we use OpenStreetMap and the public 1-metre laser survey, where it exists.

Where the survey is missing, we wait. We would rather have one city fewer than one drawn by eye.

## Rule 2: houses, distances and proportions where they belong

Faithful means three precise things.

- **Distances are the real ones**, divided by 32. In [Sestri Levante](/en/sestri-levante.html) 897 metres of road become 28 metres of track. In [Pisa](/en/articles/pisa-slot-car-track/) 1,353 metres become 42.
- **Every building stands where it really stands**, at its own height.
- **A church never becomes a house.** Every place of worship and every monument on the map has its own model. An automatic check compares the model with the survey and stops the work if something does not match.

## Rule 3: you must be able to recognise it

Anyone who has been there should be able to say "I walked through here". So we choose places with a shape that stays in the mind: two bays and an isthmus, a square with its monuments, a gate in the walls.

## What we invent, and we say so

The signs of shops, cafés and restaurants are invented. Cars and liveries are original, with no real brands.

When we adjust something, we write it down. In Sestri some houses are lower than the real ones, so the track can be seen from above. In Pisa the opening of the gates is a little wider. The rest is as in real life, and we describe the method in [how we rebuilt Sestri Levante](/en/articles/sestri-levante-rebuilt-at-1-32-scale/).

## Why so much care for a slot car track

Because a real corner is better than an invented one. It has a reason: a house to go round, a seafront to follow, a gate to thread. A road that makes sense is better to drive.

And because a 28-metre track at 1:32 scale does not fit in a house. In a game it does.

## The next cities

More Italian cities will come, one at a time, only when they pass these three rules. Meanwhile the first two are online: [open them in your browser](/gioca/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'italienische-staedte-in-miniatur',
        'titolo' => 'Italienische Städte in Miniatur: So wählen wir die Orte unserer Bahnen',
        'titolo_seo' => 'Italienische Städte in Miniatur: So wählen wir aus',
        'descrizione' => 'Nicht jede italienische Stadt lässt sich in Miniatur gut nachbauen. Drei Regeln, nach denen wir die Orte für Taschenbahn wählen, und was wir prüfen.',
        'parola_chiave' => 'italienische Städte in Miniatur',
        'sommario' => 'Die italienischen Städte in Miniatur in Taschenbahn werden nicht nach dem Namen ausgewählt. Ins Spiel kommt nur ein Ort, der sich mit Häusern, Abständen und Bauwerken an ihrem Platz nachbauen lässt.',
        'immagine_alt' => 'Die Basilika von Sestri Levante im Maßstab 1:32 an der Bahn',
        'corpo' => <<<'MD'
Italienische Städte in Miniatur sind leicht versprochen. Ein berühmter Name, zwei Gebäude, die daran erinnern, und irgendein Kurs genügen. Wir machen es umgekehrt: wenige Städte, aber echte. Das sind die Regeln, die wir uns für [Taschenbahn](/de/) gegeben haben.

## Regel 1: Originaltreue muss möglich sein

Ein Ort kommt nur ins Spiel, wenn wir die Daten für den Nachbau haben: den Straßenplan und eine Höhenvermessung, die genau genug ist. Für Italien nutzen wir OpenStreetMap und die öffentliche Laservermessung mit 1 Meter Auflösung, wo es sie gibt.

Wo die Vermessung fehlt, warten wir. Lieber eine Stadt weniger als eine nach Augenmaß.

## Regel 2: Häuser, Abstände und Proportionen an ihrem Platz

Originalgetreu heißt drei genaue Dinge.

- **Die Abstände sind die echten**, geteilt durch 32. In [Sestri Levante](/de/sestri-levante.html) werden aus 897 Metern Straße 28 Meter Bahn. In [Pisa](/de/artikel/pisa-slotcar-strecke/) aus 1353 Metern 42.
- **Jedes Gebäude steht dort, wo es wirklich steht**, in seiner Höhe.
- **Eine Kirche wird nie zu einem Haus.** Jedes Gotteshaus und jedes Bauwerk der Karte hat sein eigenes Modell. Eine automatische Prüfung vergleicht Modell und Vermessung und hält die Arbeit an, wenn etwas nicht stimmt.

## Regel 3: Man muss den Ort wiedererkennen

Wer dort war, soll sagen können: "Hier bin ich entlanggegangen." Deshalb wählen wir Orte mit einer Form, die im Kopf bleibt: zwei Buchten und eine Landenge, ein Platz mit seinen Bauwerken, ein Tor in der Stadtmauer.

## Was wir erfinden, und das sagen wir

Die Schilder von Läden, Bars und Restaurants sind erfunden. Autos und Designs sind eigene Entwürfe, ohne echte Marken.

Wenn wir etwas anpassen, schreiben wir es auf. In Sestri sind einige Häuser niedriger als im Original, damit man die Bahn von oben sieht. In Pisa ist die Durchfahrt der Tore etwas breiter. Der Rest ist wie in Wirklichkeit, und die Methode beschreiben wir in [So haben wir Sestri Levante nachgebaut](/de/artikel/sestri-levante-nachgebaut-im-massstab/).

## Warum so viel Sorgfalt für eine Autorennbahn

Weil eine echte Kurve schöner ist als eine erfundene. Sie hat einen Grund: ein Haus, um das man herumfährt, eine Promenade, der man folgt, ein Tor, das man trifft. Eine Straße mit Sinn fährt sich besser.

Und weil eine 28 Meter lange Bahn im Maßstab 1:32 in keine Wohnung passt. In ein Spiel schon.

## Die nächsten Städte

Weitere italienische Städte kommen, eine nach der anderen, nur wenn sie diese drei Regeln erfüllen. Die ersten beiden sind schon online: [öffne sie im Browser](/gioca/).
MD,
    ];

    // ---------------------------------------------------------------- novità 47
    $g = ['gruppo' => 'novita-47', 'immagine' => '/assets/img/sestri-tramonto-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'novita-versione-47',
        'titolo' => 'Pista Tascabile versione 47: corrente che sale, lezioni e sfida del maestro',
        'titolo_seo' => 'Pista Tascabile 47: tutte le novità della versione',
        'descrizione' => 'Le novità di Pista Tascabile versione 47: corrente che sale con i giri puliti, una lezione per ogni pista, la sfida del maestro e tre preparazioni.',
        'parola_chiave' => 'Pista Tascabile versione 47',
        'sommario' => 'Pista Tascabile versione 47 è online nel browser. Porta cinque novità pensate per chi impara: il gioco diventa più difficile solo quando sei pronto, e puoi lasciare un giro da battere a un amico.',
        'immagine_alt' => 'Sestri Levante al tramonto in scala 1:32, con la pista tra le case',
        'corpo' => <<<'MD'
Pista Tascabile versione 47 è online da oggi nella [versione browser](/gioca/). Dopo [Pisa e il NOS](/it/articoli/nos-derapata-come-funziona/) della 46, questa versione guarda a come si impara: cinque novità, tutte per rendere più bello il gesto che conta, dosare il gas in curva.

## Corrente che sale

Nelle prove libere la corrente non è più fissa. Parte bassa e sale da sola quando guidi bene.

- Ogni tre giri puliti di fila sale di un livello, fino a 10.
- Dopo due uscite senza un giro pulito in mezzo scende di uno, mai sotto 5.

Così l’auto va sempre un po’ più forte di quanto sei abituato, ma mai troppo. Chi finisce ora il primo giro guidato la trova già accesa. Gli altri la accendono in fondo alla pagina Gara.

## Una lezione per ogni pista

Arrivando su una pista leggi una riga che dice cosa insegna: dove si perde tempo, quale curva decide il giro. Le lezioni compaiono anche tra le piste consigliate, così scegli sapendo cosa ti aspetta.

## La sfida del maestro

Con "Lascia un giro da battere" il gioco copia un collegamento da mandare a chi vuoi. Chi lo apre trova la sfida nella schermata Oggi, con un’auto di serie in prestito, uguale per tutti.

Se l’allievo vince, ti rimanda un codice corto di risposta. Non serve un server e nel codice non c’è nessun nome.

## Tre preparazioni

Ogni auto ora ha tre preparazioni: leggera, di serie e incollata. Abbiamo anche ribilanciato gli assetti. Prima una combinazione vinceva sempre, con circa il 5% di vantaggio al giro. Adesso la scelta dipende dalla pista e da come guidi.

## Premi più giusti

Le Spazzole, la moneta del gioco, dipendono dal livello degli avversari rispetto al tuo. Battere avversari più forti rende di più, vincere facile rende meno. Dopo due vittorie il gioco ti propone il livello successivo.

## A Pisa, regia migliore

Nella vista televisiva di [Pisa](/it/articoli/pista-slot-car-pisa/) la regia segue meglio l’auto e i lampioni non coprono più le telecamere.

## Come provarla

Non devi aggiornare niente: [apri il gioco](/gioca/) e hai già la 47. Se è la prima volta, parti da [come iniziare](/it/articoli/gioco-slot-car-online-gratis/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'whats-new-version-47',
        'titolo' => 'Pocket Track version 47: rising power, track lessons and the master’s challenge',
        'titolo_seo' => 'Pocket Track version 47: everything that is new',
        'descrizione' => 'What is new in Pocket Track version 47: power that rises with clean laps, a lesson for every track, the master’s challenge and three preparations.',
        'parola_chiave' => 'Pocket Track version 47',
        'sommario' => 'Pocket Track version 47 is online in the browser. It brings five changes made for learners: the game gets harder only when you are ready, and you can leave a lap for a friend to beat.',
        'immagine_alt' => 'Sestri Levante at sunset at 1:32 scale, with the track between the houses',
        'corpo' => <<<'MD'
Pocket Track version 47 is online from today in the [browser version](/gioca/). After [Pisa and NOS](/en/articles/drift-nos-how-it-works/) in version 46, this one looks at how people learn: five changes, all to make the one movement that counts more enjoyable, feeding the throttle through a corner.

## Rising power

In free practice the power is no longer fixed. It starts low and goes up by itself when you drive well.

- Every three clean laps in a row it goes up one level, to a maximum of 10.
- After two crashes without a clean lap in between it drops by one, never below 5.

So the car is always a little faster than you are used to, but never too much. Anyone finishing the first guided lap now finds it already on. Everyone else can switch it on at the bottom of the race page.

## A lesson for every track

When you arrive at a track you read one line saying what it teaches: where time is lost, which corner decides the lap. The lessons also appear among the suggested tracks, so you choose knowing what to expect.

## The master’s challenge

You can now leave a lap for someone to beat: the game copies a link to send to anyone you like. Whoever opens it finds the challenge waiting on the day’s screen, with a stock car on loan, the same for everyone.

If the pupil wins, they send you back a short reply code. No server is needed and there is no name in the code.

## Three preparations

Every car now has three preparations, from light to fully stuck down. We also rebalanced the setups. Before, one combination always won, by about 5% a lap. Now the choice depends on the track and on how you drive.

## Fairer rewards

The in-game currency you earn depends on your rivals’ level compared with yours. Beating stronger rivals pays more, easy wins pay less. After two wins the game suggests the next level.

## Better TV direction in Pisa

In the TV view of [Pisa](/en/articles/pisa-slot-car-track/) the direction follows the car better and street lamps no longer block the cameras.

## How to try it

There is nothing to update: [open the game](/gioca/) and you already have version 47. If it is your first time, begin with [getting started](/en/articles/free-online-slot-car-game/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'neu-in-version-47',
        'titolo' => 'Taschenbahn Version 47: steigender Strom, Lektionen und die Meister-Herausforderung',
        'titolo_seo' => 'Taschenbahn Version 47: alle Neuerungen im Überblick',
        'descrizione' => 'Neu in Taschenbahn Version 47: Strom, der mit sauberen Runden steigt, eine Lektion für jede Bahn, die Meister-Herausforderung und drei Abstimmungen.',
        'parola_chiave' => 'Taschenbahn Version 47',
        'sommario' => 'Taschenbahn Version 47 ist im Browser online. Sie bringt fünf Neuerungen für alle, die lernen: Das Spiel wird erst schwieriger, wenn du so weit bist, und du kannst Freunden eine Runde zum Schlagen hinterlassen.',
        'immagine_alt' => 'Sestri Levante bei Sonnenuntergang im Maßstab 1:32, die Bahn zwischen den Häusern',
        'corpo' => <<<'MD'
Taschenbahn Version 47 ist seit heute in der [Browser-Version](/gioca/) online. Nach [Pisa und dem NOS](/de/artikel/nos-drift-so-funktioniert-es/) in Version 46 geht es diesmal ums Lernen: fünf Neuerungen, die alle die eine Bewegung schöner machen, auf die es ankommt, das Gas in der Kurve zu dosieren.

## Steigender Strom

Im freien Training ist der Strom nicht mehr fest. Er beginnt niedrig und steigt von allein, wenn du gut fährst.

- Nach je drei sauberen Runden in Folge steigt er um eine Stufe, bis höchstens 10.
- Nach zwei Abflügen ohne saubere Runde dazwischen sinkt er um eine, nie unter 5.

So ist das Auto immer ein wenig schneller, als du es gewohnt bist, aber nie zu viel. Wer jetzt die erste geführte Runde beendet, hat ihn schon eingeschaltet. Alle anderen schalten ihn unten auf der Rennseite ein.

## Eine Lektion für jede Bahn

Wenn du auf eine Bahn kommst, liest du eine Zeile dazu, was sie lehrt: wo man Zeit verliert, welche Kurve die Runde entscheidet. Die Lektionen stehen auch bei den empfohlenen Bahnen, so weißt du vorher, was dich erwartet.

## Die Meister-Herausforderung

Du kannst jetzt eine Runde zum Schlagen hinterlassen: Das Spiel kopiert einen Link, den du verschicken kannst. Wer ihn öffnet, findet die Herausforderung auf dem Tagesbildschirm, mit einem geliehenen Serienauto, für alle gleich.

Gewinnt der Schüler, schickt er dir einen kurzen Antwortcode zurück. Ein Server ist nicht nötig, und im Code steht kein Name.

## Drei Abstimmungen

Jedes Auto hat jetzt drei Abstimmungen, von leicht bis fest auf der Bahn klebend. Außerdem haben wir die Setups neu ausbalanciert. Früher gewann immer dieselbe Kombination, mit etwa 5 % Vorsprung pro Runde. Jetzt hängt die Wahl von der Bahn und von deinem Fahrstil ab.

## Fairere Prämien

Die Währung, die du im Spiel verdienst, richtet sich nach dem Niveau der Gegner im Vergleich zu deinem. Stärkere Gegner zu schlagen bringt mehr, leichte Siege bringen weniger. Nach zwei Siegen schlägt dir das Spiel die nächste Stufe vor.

## Bessere TV-Regie in Pisa

In der TV-Ansicht von [Pisa](/de/artikel/pisa-slotcar-strecke/) folgt die Regie dem Auto besser, und Laternen verdecken die Kameras nicht mehr.

## So probierst du sie aus

Du musst nichts aktualisieren: [Öffne das Spiel](/gioca/), und du hast schon Version 47. Beim ersten Mal starte mit [dem Einstieg](/de/artikel/slotcar-spiel-online-kostenlos/).
MD,
    ];

    $esiti = [];
    foreach ($lista as $a) {
        $esiti[] = Aggiorna::articolo($articoli, $a);
    }
    return implode('; ', $esiti);
};

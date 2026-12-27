<?php
declare(strict_types=1);
/**
 * Tre argomenti approvati da Matteo il 27/12/2026 (card "Partire con i temi degli articoli"):
 * i giochi di slot car oggi (it/en/de), l'auto che esce sempre di pista (it/en/de), glossario (it/de).
 * I dati sugli altri giochi vengono dalle loro pagine ufficiali, lette a dicembre 2026.
 */
return function (Database $db, Articoli $articoli): string {
    $quando = '2026-12-27 17:30:00';
    $lista = [];

    // ---------------------------------------------------------------- giochi di slot car
    $g = ['gruppo' => 'giochi-slot-car', 'immagine' => '/assets/img/roma-gara-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'migliori-giochi-slot-car',
        'titolo' => 'I migliori giochi di slot car per browser, PC e visore',
        'titolo_seo' => 'Migliori giochi di slot car per browser, PC e visore',
        'descrizione' => 'Sei giochi di slot car a confronto: dove si giocano, quanto costano e cosa offrono. Browser, telefono, PC e visore, con dati presi dalle pagine ufficiali.',
        'parola_chiave' => 'giochi di slot car',
        'sommario' => 'Chi cerca un gioco di pista elettrica trova ancora articoli di dieci anni fa. Ecco cosa si può giocare davvero oggi, dispositivo per dispositivo, noi compresi.',
        'immagine_alt' => 'Slot car in gara a Roma nel gioco Italy Slot Car',
        'corpo' => <<<'MD'
I giochi di slot car sono pochi, e quasi tutti nati negli ultimi due anni. Li abbiamo messi in fila per dispositivo. Uno è il nostro, quindi siamo di parte: per questo degli altri riportiamo solo ciò che dichiarano le loro pagine ufficiali, lette a dicembre 2026.

## In breve

| Gioco | Dove si gioca | Prezzo | In due parole |
|---|---|---|---|
| Italy Slot Car | Browser, da computer | Gratis | Otto città italiane vere in scala 1:32 |
| SlotRace.io | Browser, anche da telefono | Gratis | Si parte subito, senza account |
| Mobialia Slot Racing | Browser e Android | Gratis | Circuiti da gara e costruttore di piste |
| Slot Car Simulator | PC Windows | 3,99 $ | Costruttore di circuiti, solo mouse |
| Slotline | PC Windows | 7,99 $ | Gioco di crescita, non di guida pura |
| Slot Car VR | Visori Meta Quest | A pagamento | La pista montata in salotto |

## Nel browser, gratis

**Italy Slot Car** è il nostro gioco. Le piste non stanno su un tavolo: sono le strade di otto città italiane ricostruite in scala 1:32, da Sestri Levante a Noto. Si guida con un solo comando, il gas, e se esageri in curva esci. Ci sono le classifiche con i tempi veri, una [sfida della settimana](/it/sfida-della-settimana/) uguale per tutti e le gare con gli amici. È in italiano, inglese e tedesco. Limiti di oggi: è pensato per il computer, pesa oltre 300 MB al primo avvio e le app per Android e Meta Quest 3 sono ancora in arrivo.

**SlotRace.io** si descrive come un gioco di slot car 3D gratuito nel browser, senza scaricare nulla e senza account. Dichiara 11 piste, prove a tempo, gare contro avversari guidati dal computer e un campionato. Si gioca anche da telefono e tablet, tenendo premuto sullo schermo. La gara online fino a quattro piloti è annunciata come in arrivo.

**Mobialia Slot Racing** richiama le piste elettriche degli anni Ottanta e Novanta. Si gioca nel browser e su Android. Propone circuiti ispirati ai Gran Premi, piste a quattro corsie, giri della morte e un costruttore con cui disegnare i propri tracciati e condividerli. I tempi finiscono in classifiche mondiali.

## Su PC

**Slot Car Simulator** è uscito su Steam il 27 marzo 2026 e costa 3,99 dollari. Dichiara 18 auto in miniatura, gare con fino a 16 avversari e un costruttore di circuiti. Si comanda solo con il mouse. È in inglese e giapponese, per Windows.

**Slotline** è uscito su Steam a dicembre 2026 a 7,99 dollari. Attenzione al genere: è un gioco di crescita, in cui guadagni punti a ogni giro e li spendi in pezzi, piste e automatismi. Chi cerca la sola guida lo troverà diverso dagli altri. È in inglese, per Windows.

## Con il visore

**Slot Car VR** è uscito a dicembre 2024 per i visori Meta Quest. Usa la realtà mista: costruisci la pista dentro la tua stanza, pezzo per pezzo, e ci corri sopra. Dichiara gare online e con chi è nella stessa stanza. Al lancio costava 9,99 dollari, con aumento annunciato a 14,99.

## Quale scegliere

- **Vuoi provare in un minuto**: SlotRace.io o Italy Slot Car, basta aprire la pagina.
- **Ti piace costruire la pista**: Mobialia nel browser, Slot Car Simulator su PC, Slot Car VR con il visore.
- **Vuoi luoghi veri**: Italy Slot Car, perché ogni pista è una [città italiana](/it/piste/) con le sue vie.
- **Giochi dal telefono**: SlotRace.io e Mobialia.

Prezzi e contenuti cambiano: prima di comprare guarda la pagina ufficiale del gioco.

Se non hai mai guidato una slot car, comincia da [cos’è una slot car](/it/articoli/cos-e-una-slot-car/). Poi [apri il gioco](/gioca/) e prova la prima curva.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'best-slot-car-games',
        'titolo' => 'The best slot car games for browser, PC and VR headset',
        'titolo_seo' => 'Best slot car games for browser, PC and VR headset',
        'descrizione' => 'Six slot car games compared: where you play them, what they cost and what they offer. Browser, phone, PC and headset, with facts from the official pages.',
        'parola_chiave' => 'slot car games',
        'sommario' => 'Slot car video games are few, and most are recent. Here is what you can actually play today, device by device, including our own.',
        'immagine_alt' => 'Slot cars racing in Rome in the game Italy Slot Car',
        'corpo' => <<<'MD'
There are only a handful of slot car video games, and most appeared in the last two years. We have lined them up by device. One of them is ours, so we are biased: for the others we only repeat what their official pages state, as read in December 2026.

## At a glance

| Game | Where you play | Price | In a few words |
|---|---|---|---|
| Italy Slot Car | Browser, on a computer | Free | Eight real Italian towns at 1:32 scale |
| SlotRace.io | Browser, phones too | Free | Instant start, no account |
| Mobialia Slot Racing | Browser and Android | Free | Race circuits and a track editor |
| Slot Car Simulator | Windows PC | $3.99 | Circuit editor, mouse only |
| Slotline | Windows PC | $7.99 | An incremental game, not pure driving |
| Slot Car VR | Meta Quest headsets | Paid | The track built in your living room |

## In the browser, free

**Italy Slot Car** is our game. The tracks do not sit on a table: they are the streets of eight Italian towns rebuilt at 1:32 scale, from Sestri Levante to Noto. You drive with one control, the throttle, and too much speed in a corner sends you off. There are leaderboards with real times, a [weekly challenge](/en/weekly-challenge/) that is the same for everyone, and races with friends. It is in English, Italian and German. Today's limits: it is made for computers, the first load is over 300 MB, and the Android and Meta Quest 3 apps are still on the way.

**SlotRace.io** describes itself as a free 3D slot car racing game in your browser, with no download and no account. It lists 11 tracks, time attack, races against computer rivals and a championship. It also plays on phones and tablets by pressing and holding the screen. Online racing for up to four drivers is listed as coming soon.

**Mobialia Slot Racing** recalls the slot car sets of the Eighties and Nineties. It runs in the browser and on Android. It offers circuits inspired by Grand Prix venues, four-lane layouts, loops, and an editor to design your own tracks and share them. Times go into worldwide leaderboards.

## On PC

**Slot Car Simulator** came out on Steam on 27 March 2026 and costs $3.99. It lists 18 miniature cars, races with up to 16 computer cars and a circuit editor. It is controlled with the mouse only. English and Japanese, for Windows.

**Slotline** came out on Steam in December 2026 at $7.99. Mind the genre: it is an incremental game, where each lap earns points that you spend on parts, tracks and automation. If you only want to drive, it will feel different from the others. English, for Windows.

## With a headset

**Slot Car VR** was released in December 2024 for Meta Quest headsets. It uses mixed reality: you build the track inside your own room, piece by piece, and race on it. It lists online races and races with people in the same room. It launched at $9.99, with an announced rise to $14.99.

## Which one to pick

- **You want to try in a minute**: SlotRace.io or Italy Slot Car, just open the page.
- **You like building tracks**: Mobialia in the browser, Slot Car Simulator on PC, Slot Car VR with a headset.
- **You want real places**: Italy Slot Car, because every track is an [Italian town](/en/tracks/) with its own streets.
- **You play on a phone**: SlotRace.io and Mobialia.

Prices and content change: check the game's official page before you buy.

If you have never driven a slot car, start with [what a slot car is](/en/articles/what-is-a-slot-car/). Then [open the game](/gioca/) and try the first corner.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'beste-slotcar-spiele',
        'titolo' => 'Die besten Slotcar-Spiele für Browser, PC und VR-Brille',
        'titolo_seo' => 'Slotcar-Spiele: die besten für Browser, PC und Brille',
        'descrizione' => 'Sechs Slotcar-Spiele im Vergleich: wo man sie spielt, was sie kosten und was sie bieten. Browser, Handy, PC und Brille, mit Angaben von den offiziellen Seiten.',
        'parola_chiave' => 'Slotcar Spiele',
        'sommario' => 'Slotcar-Spiele gibt es nur wenige, und die meisten sind neu. Hier steht, was man heute wirklich spielen kann, Gerät für Gerät, unser eigenes eingeschlossen.',
        'immagine_alt' => 'Slotcars im Rennen in Rom im Spiel Italy Slot Car',
        'corpo' => <<<'MD'
Videospiele mit Autorennbahn gibt es nur eine Handvoll, die meisten sind in den letzten zwei Jahren erschienen. Wir haben sie nach Gerät sortiert. Eines davon ist unseres, wir sind also parteiisch: Bei den anderen geben wir nur wieder, was auf ihren offiziellen Seiten steht, gelesen im Dezember 2026.

## Auf einen Blick

| Spiel | Wo man spielt | Preis | Kurz gesagt |
|---|---|---|---|
| Italy Slot Car | Browser, am Computer | Kostenlos | Acht echte italienische Orte im Maßstab 1:32 |
| SlotRace.io | Browser, auch am Handy | Kostenlos | Sofort los, ohne Konto |
| Mobialia Slot Racing | Browser und Android | Kostenlos | Rennstrecken und Streckeneditor |
| Slot Car Simulator | Windows-PC | 3,99 $ | Streckeneditor, nur mit der Maus |
| Slotline | Windows-PC | 7,99 $ | Aufbauspiel, kein reines Fahren |
| Slot Car VR | Meta-Quest-Brillen | Kostenpflichtig | Die Bahn im eigenen Wohnzimmer |

## Im Browser, kostenlos

**Italy Slot Car** ist unser Spiel. Die Bahnen stehen nicht auf einem Tisch: Es sind die Straßen von acht italienischen Orten, nachgebaut im Maßstab 1:32, von Sestri Levante bis Noto. Gefahren wird mit einer einzigen Taste, dem Gas, und wer in der Kurve übertreibt, fliegt ab. Es gibt Bestenlisten mit echten Zeiten, eine [Wochen-Challenge](/de/wochen-challenge/), die für alle gleich ist, und Rennen mit Freunden. Sprachen: Deutsch, Englisch, Italienisch. Die Grenzen von heute: Es ist für den Computer gedacht, lädt beim ersten Start über 300 MB, und die Apps für Android und Meta Quest 3 kommen erst noch.

**SlotRace.io** beschreibt sich als kostenloses 3D-Slotcar-Spiel im Browser, ohne Download und ohne Konto. Genannt werden 11 Strecken, Zeitfahren, Rennen gegen Computergegner und eine Meisterschaft. Es läuft auch auf Handy und Tablet, man hält den Finger auf den Bildschirm. Online-Rennen für bis zu vier Fahrer sind als „bald“ angekündigt.

**Mobialia Slot Racing** erinnert an die Autorennbahnen der Achtziger und Neunziger. Es läuft im Browser und auf Android. Es bietet Strecken nach dem Vorbild von Grand-Prix-Kursen, vierspurige Bahnen, Loopings und einen Editor, mit dem man eigene Strecken baut und teilt. Die Zeiten landen in weltweiten Bestenlisten.

## Am PC

**Slot Car Simulator** ist am 27. März 2026 auf Steam erschienen und kostet 3,99 Dollar. Genannt werden 18 Miniaturautos, Rennen mit bis zu 16 Computerautos und ein Streckeneditor. Gesteuert wird nur mit der Maus. Englisch und Japanisch, für Windows.

**Slotline** ist im Dezember 2026 auf Steam erschienen, für 7,99 Dollar. Achtung beim Genre: Es ist ein Aufbauspiel, bei dem jede Runde Punkte bringt, die man in Teile, Strecken und Automatik steckt. Wer nur fahren will, erlebt hier etwas anderes als bei den übrigen. Englisch, für Windows.

## Mit der Brille

**Slot Car VR** ist im Dezember 2024 für Meta-Quest-Brillen erschienen. Es nutzt Mixed Reality: Man baut die Bahn Stück für Stück im eigenen Zimmer auf und fährt darauf. Genannt werden Online-Rennen und Rennen mit Leuten im selben Raum. Zum Start kostete es 9,99 Dollar, angekündigt war eine Erhöhung auf 14,99.

## Welches passt zu dir

- **In einer Minute ausprobieren**: SlotRace.io oder Italy Slot Car, Seite öffnen genügt.
- **Du baust gern Strecken**: Mobialia im Browser, Slot Car Simulator am PC, Slot Car VR mit der Brille.
- **Du willst echte Orte**: Italy Slot Car, denn jede Strecke ist ein [italienischer Ort](/de/strecken/) mit seinen Straßen.
- **Du spielst am Handy**: SlotRace.io und Mobialia.

Preise und Inhalte ändern sich: Schau vor dem Kauf auf die offizielle Seite des Spiels.

Wenn du noch nie ein Slotcar gefahren bist, beginne mit [Was ist ein Slotcar](/de/artikel/was-ist-ein-slotcar/). Dann [öffne das Spiel](/gioca/) und probiere die erste Kurve.
MD,
    ];

    // ---------------------------------------------------------------- l'auto esce sempre di pista
    $g = ['gruppo' => 'slot-car-esce-di-pista', 'immagine' => '/assets/img/verona-alto-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'slot-car-esce-di-pista-cause-rimedi',
        'titolo' => 'La macchinina esce sempre di pista: cause e rimedi',
        'titolo_seo' => 'La slot car esce sempre di pista: cause e rimedi',
        'descrizione' => 'Se l’auto della pista elettrica esce a ogni curva non è sempre colpa di chi guida. Otto controlli su gomme, spazzole, guida, magnete e pista, in ordine.',
        'parola_chiave' => 'slot car esce di pista',
        'sommario' => 'Prima di dare la colpa al pilota guarda l’auto e la pista. Quasi sempre il difetto è piccolo e si sistema in pochi minuti, senza comprare nulla.',
        'immagine_alt' => 'Pista slot car vista dall’alto con le auto in curva',
        'corpo' => <<<'MD'
Un’auto che esce ogni tanto è normale: fa parte del gioco. Un’auto che esce sempre, anche andando piano, ha un difetto. Qui trovi i controlli da fare, dal più frequente al più raro. Parliamo di auto e pista: per la tecnica di guida c’è [come guidare una slot car in curva](/it/articoli/come-guidare-slot-car-in-curva/).

## Prima prova: è l’auto o è la pista?

Fai due prove semplici.

- **Esce sempre nello stesso punto**, con qualsiasi auto: guarda la pista in quel punto.
- **Esce ovunque**, mentre un’altra auto sulla stessa corsia sta in pista: guarda l’auto.

## Controlli sull’auto

**1. Le gomme posteriori.** Sono la prima causa. La polvere le rende lisce come vetro. Passaci sopra del nastro adesivo per togliere lo sporco, oppure un panno appena umido. Se sono dure, screpolate o ovali vanno cambiate.

**2. Le spazzole.** Sono le due treccine di metallo sotto il muso che prendono corrente. Devono essere pulite, morbide e appoggiate piatte sulle lamine, leggermente aperte a ventaglio. Se sono troppo piegate verso il basso sollevano il muso e la guida esce dalla fessura.

**3. La guida.** È il perno che entra nella fessura. Deve girare libera a destra e a sinistra e tornare dritta. Se è consumata, storta o non scende fino in fondo, l’auto esce all’ingresso di ogni curva.

**4. Il magnete.** Molte auto ne hanno uno sotto il telaio, che le tiene attaccate alle lamine. Se manca, o se si è spostato, la stessa auto diventa molto più difficile. Non è un guasto, ma va saputo: senza magnete bisogna frenare prima.

**5. Assali e ruote.** Fai rotolare l’auto su un piano. Se saltella, un assale è storto o una ruota non è tonda. Controlla anche che le ruote non tocchino la carrozzeria.

**6. Viti e peso.** Una carrozzeria che balla sposta il peso a ogni curva. Stringi le viti, poi allentale di mezzo giro: è la regolazione più usata. Le auto alte e leggere si ribaltano prima; un po’ di peso basso, vicino alla guida, aiuta.

## Controlli sulla pista

**7. Le giunzioni.** Passa un dito sulle unioni tra i pezzi. Uno scalino nella fessura o nelle lamine fa saltare la guida. I pezzi devono essere incastrati fino in fondo e appoggiati su un piano: sul tappeto la pista si imbarca.

**8. Lamine e fessura.** Le lamine sporche o ossidate danno corrente a scatti: l’auto rallenta e riparte di colpo proprio in curva. Puliscile con un panno asciutto. Togli peli e briciole dalla fessura.

## Se è tutto a posto

Allora è la velocità. Le curve strette vogliono meno gas di quanto sembra, e la curva dopo un lungo rettilineo è quella che inganna di più.

Per allenare l’occhio senza raccogliere l’auto ogni volta c’è [Italy Slot Car](/gioca/): stessa regola, un solo comando, e quando esci riparti subito. La [scuola piloti](/it/come-si-gioca-slot-car.html) insegna una cosa alla volta.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'slot-car-keeps-coming-off-track',
        'titolo' => 'Slot car keeps coming off the track: causes and fixes',
        'titolo_seo' => 'Slot car keeps coming off the track: causes and fixes',
        'descrizione' => 'When a slot car flies off at every corner it is not always the driver. Eight checks on tyres, braids, guide, magnet and track, in the order to try them.',
        'parola_chiave' => 'slot car keeps coming off track',
        'sommario' => 'Before blaming the driver, look at the car and the track. The fault is usually small and takes a few minutes to fix, without buying anything.',
        'immagine_alt' => 'Slot car track seen from above with cars in a corner',
        'corpo' => <<<'MD'
A car that comes off now and then is normal: it is part of the game. A car that comes off all the time, even at low speed, has a fault. Here are the checks to make, from the most common to the rarest. This page is about the car and the track: for driving technique see [how to drive a slot car through corners](/en/articles/how-to-drive-slot-car-through-corners/).

## First test: is it the car or the track?

Two simple tests.

- **It always comes off at the same spot**, whatever the car: look at the track there.
- **It comes off everywhere**, while another car stays on in the same lane: look at the car.

## Checks on the car

**1. Rear tyres.** The number one cause. Dust makes them as slippery as glass. Roll them over sticky tape to lift the dirt, or wipe them with a barely damp cloth. If they are hard, cracked or out of round, replace them.

**2. Braids.** These are the two small metal strips under the nose that pick up power. They must be clean, soft and lying flat on the rails, fanned out slightly. If they are bent down too far they lift the nose and the guide comes out of the slot.

**3. The guide.** The blade that sits in the slot. It must swing freely left and right and come back straight. If it is worn, bent or does not reach the bottom, the car leaves at the entry of every corner.

**4. The magnet.** Many cars have one under the chassis that pulls them onto the rails. If it is missing or has moved, the same car becomes much harder to drive. That is not a fault, but you need to know: without a magnet you brake earlier.

**5. Axles and wheels.** Roll the car on a flat surface. If it hops, an axle is bent or a wheel is not round. Also check that the wheels do not rub on the body.

**6. Screws and weight.** A body that rattles shifts the weight in every corner. Tighten the screws, then back them off half a turn: it is the most common setting. Tall, light cars tip over sooner; a little weight low down, near the guide, helps.

## Checks on the track

**7. The joints.** Run a finger over the joins between pieces. A step in the slot or in the rails makes the guide jump. Pieces must be pushed fully together and rest on a flat surface: on carpet the track warps.

**8. Rails and slot.** Dirty or oxidised rails give power in bursts: the car slows and then surges right in the corner. Wipe them with a dry cloth. Clear fluff and crumbs out of the slot.

## If everything checks out

Then it is speed. Tight corners want less throttle than you think, and the corner after a long straight is the one that fools you most.

To train your eye without picking the car up every time there is [Italy Slot Car](/gioca/): same rule, one control, and when you come off you restart at once. The [driving school](/en/how-to-play-slot-car-game.html) teaches one thing at a time.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'slotcar-fliegt-aus-der-bahn',
        'titolo' => 'Slotcar fliegt ständig aus der Bahn: Ursachen und Abhilfe',
        'titolo_seo' => 'Slotcar fliegt ständig aus der Bahn: Ursachen, Tipps',
        'descrizione' => 'Wenn das Auto der Autorennbahn in jeder Kurve abfliegt, liegt es nicht immer am Fahrer. Acht Prüfungen an Reifen, Schleifern, Leitkiel, Magnet und Bahn.',
        'parola_chiave' => 'Slotcar fliegt aus der Bahn',
        'sommario' => 'Bevor der Fahrer schuld ist, lohnt ein Blick auf Auto und Bahn. Meist ist der Fehler klein und in wenigen Minuten behoben, ohne etwas zu kaufen.',
        'immagine_alt' => 'Slotcar-Bahn von oben mit Autos in der Kurve',
        'corpo' => <<<'MD'
Ein Auto, das ab und zu abfliegt, ist normal: Das gehört zum Spiel. Ein Auto, das ständig abfliegt, auch bei wenig Tempo, hat einen Fehler. Hier stehen die Prüfungen, von der häufigsten zur seltensten Ursache. Es geht um Auto und Bahn: Zur Fahrtechnik gibt es [Slotcar in Kurven fahren](/de/artikel/slotcar-kurven-fahren/).

## Erster Test: Auto oder Bahn?

Zwei einfache Proben.

- **Es fliegt immer an derselben Stelle ab**, egal mit welchem Auto: Sieh dir die Bahn dort an.
- **Es fliegt überall ab**, während ein anderes Auto auf derselben Spur bleibt: Sieh dir das Auto an.

## Prüfungen am Auto

**1. Hinterreifen.** Die häufigste Ursache. Staub macht sie glatt wie Glas. Rolle sie über Klebeband, um den Schmutz abzunehmen, oder wische sie mit einem kaum feuchten Tuch ab. Sind sie hart, rissig oder unrund, gehören sie getauscht.

**2. Schleifer.** Das sind die beiden kleinen Metalllitzen unter der Nase, die den Strom abnehmen. Sie müssen sauber und weich sein, flach auf den Stromleitern liegen und leicht aufgefächert sein. Sind sie zu weit nach unten gebogen, heben sie die Nase an und der Leitkiel rutscht aus der Führung.

**3. Leitkiel.** Der Stift, der in der Führungsnut läuft. Er muss sich frei nach links und rechts drehen und gerade zurückkommen. Ist er abgenutzt, verbogen oder reicht nicht bis zum Grund, fliegt das Auto an jedem Kurveneingang ab.

**4. Magnet.** Viele Autos haben einen unter dem Chassis, der sie auf die Stromleiter zieht. Fehlt er oder ist er verrutscht, fährt sich dasselbe Auto viel schwieriger. Das ist kein Defekt, aber man muss es wissen: Ohne Magnet bremst man früher.

**5. Achsen und Räder.** Rolle das Auto über eine ebene Fläche. Hoppelt es, ist eine Achse krumm oder ein Rad unrund. Prüfe auch, dass die Räder nicht an der Karosserie schleifen.

**6. Schrauben und Gewicht.** Eine klappernde Karosserie verlagert in jeder Kurve das Gewicht. Zieh die Schrauben fest und löse sie dann eine halbe Umdrehung: Das ist die üblichste Einstellung. Hohe, leichte Autos kippen früher; etwas Gewicht weit unten, nahe am Leitkiel, hilft.

## Prüfungen an der Bahn

**7. Die Stöße.** Fahre mit dem Finger über die Übergänge zwischen den Schienen. Eine Stufe in der Nut oder an den Stromleitern lässt den Leitkiel springen. Die Teile müssen ganz zusammengesteckt sein und eben aufliegen: Auf Teppich verzieht sich die Bahn.

**8. Stromleiter und Nut.** Schmutzige oder angelaufene Stromleiter geben den Strom ruckweise ab: Das Auto wird langsamer und schießt dann genau in der Kurve los. Wische sie mit einem trockenen Tuch ab. Hol Fusseln und Krümel aus der Nut.

## Wenn alles in Ordnung ist

Dann ist es das Tempo. Enge Kurven vertragen weniger Gas, als man denkt, und die Kurve nach einer langen Geraden täuscht am meisten.

Um das Auge zu schulen, ohne jedes Mal das Auto aufzuheben, gibt es [Italy Slot Car](/gioca/): dieselbe Regel, eine Taste, und nach dem Abflug geht es sofort weiter. Die [Fahrschule](/de/slotcar-spiel-so-gehts.html) bringt eine Sache nach der anderen bei.
MD,
    ];

    // ---------------------------------------------------------------- glossario (it, de)
    $g = ['gruppo' => 'glossario-slot-car', 'immagine' => '/assets/img/bologna-abitacolo-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'glossario-slot-car',
        'titolo' => 'Glossario delle slot car: le parole della pista elettrica',
        'titolo_seo' => 'Glossario slot car: le parole della pista elettrica',
        'descrizione' => 'Guida, spazzole, magnete, deslot, analogico e digitale: 24 parole delle slot car e della pista elettrica spiegate in una riga, dalla A alla Z.',
        'parola_chiave' => 'glossario slot car',
        'sommario' => 'Le parole che senti attorno a una pista elettrica, spiegate in breve e in ordine alfabetico. Alla fine trovi anche quelle che usiamo nel gioco.',
        'immagine_alt' => 'Vista dall’abitacolo di una slot car a Bologna',
        'corpo' => <<<'MD'
Chi si avvicina alle slot car incontra parole italiane, inglesi e di officina mescolate insieme. Qui sono in ordine alfabetico, una riga ciascuna.

## Le parole della pista elettrica

- **Analogico**: il sistema classico. Un’auto per corsia, e il pulsante regola la corrente di quella corsia.
- **Assale**: l’asticella di metallo che porta due ruote. Se è storto l’auto saltella.
- **Autofrenante**: si dice dell’auto che rallenta da sola appena lasci il pulsante, perché il motore fa da freno.
- **Cambio corsia**: pezzo di pista dei sistemi digitali che permette di passare da una corsia all’altra.
- **Carrozzeria**: il guscio dell’auto, fissato al telaio con le viti.
- **Commissario**: chi, in gara, rimette in pista le auto uscite.
- **Cordolo**: il bordo esterno aggiunto alle curve per dare spazio alla coda che scivola.
- **Corona**: l’ingranaggio grande sull’assale posteriore. Lavora insieme al pignone.
- **Corsia**: la fessura con le sue due lamine, cioè la strada di un’auto.
- **Deslot**: parola inglese per l’uscita di pista, quando la guida salta fuori dalla fessura.
- **Digitale**: sistema in cui più auto corrono sulla stessa corsia e possono cambiarla, grazie a un circuito elettronico a bordo.
- **Fessura**: il solco della pista dove entra la guida. In inglese *slot*, da cui il nome.
- **Guida**: il perno sotto il muso che entra nella fessura. Detta anche pick-up.
- **Lamine**: le due strisce di metallo ai lati della fessura che portano la corrente.
- **Magnete**: calamita sotto il telaio che tiene l’auto attaccata alle lamine. Senza, si guida di più e si esce prima.
- **Pignone**: l’ingranaggio piccolo sull’albero del motore.
- **Pulsante**: il comando che tieni in mano. Più premi, più corrente arriva.
- **Rapporto**: il numero di denti della corona diviso per quelli del pignone. Decide se l’auto è più pronta o più veloce.
- **Rettilineo**: il pezzo di pista dritto.
- **Scala**: quanto è più piccola l’auto rispetto a quella vera. La più diffusa è 1:32. Vedi [le scale delle slot car](/it/articoli/scale-slot-car-1-32-1-24-1-43/).
- **Spazzole**: le treccine di metallo sotto il muso che strisciano sulle lamine. Dette anche trecce.
- **Telaio**: la base dell’auto, dove stanno motore, assali e guida.
- **Trasformatore**: l’alimentatore che porta la corrente di casa alla bassa tensione della pista.
- **Trazione**: quanta presa hanno le gomme posteriori. Cala con la polvere.

## Le parole di Italy Slot Car

- **Derapata**: la coda che scivola in curva, tenuta con il controsterzo. Nel gioco carica il NOS.
- **NOS**: una spinta in più da spendere subito. La spiega [NOS dalla derapata](/it/articoli/nos-derapata-come-funziona/).
- **Scuola piloti**: le prove brevi che insegnano una cosa alla volta, con le patenti.
- **Sfida della settimana**: una città e un’auto uguali per tutti, tre giri, una [classifica](/it/sfida-della-settimana/).

Per vedere queste parole in azione [apri il gioco](/gioca/). Se un’auto vera ti esce sempre, i controlli sono in [la macchinina esce sempre di pista](/it/articoli/slot-car-esce-di-pista-cause-rimedi/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'slotcar-lexikon',
        'titolo' => 'Slotcar-Lexikon: die Begriffe der Autorennbahn von A bis Z',
        'titolo_seo' => 'Slotcar-Lexikon: Begriffe der Autorennbahn, A bis Z',
        'descrizione' => 'Leitkiel, Schleifer, Magnet, Abflug, analog und digital: 24 Begriffe rund um Slotcar und Autorennbahn, jeweils in einer Zeile erklärt, von A bis Z.',
        'parola_chiave' => 'Slotcar Lexikon',
        'sommario' => 'Die Wörter, die man an einer Autorennbahn hört, kurz erklärt und alphabetisch geordnet. Am Ende stehen auch die Begriffe aus dem Spiel.',
        'immagine_alt' => 'Blick aus dem Cockpit eines Slotcars in Bologna',
        'corpo' => <<<'MD'
Wer mit Slotcars anfängt, trifft auf deutsche, englische und Werkstattwörter durcheinander. Hier stehen sie alphabetisch, je eine Zeile.

## Die Begriffe der Autorennbahn

- **Abflug**: Das Auto verlässt die Bahn, weil der Leitkiel aus der Nut springt. Englisch *deslot*.
- **Achse**: der Metallstab, der zwei Räder trägt. Ist sie krumm, hoppelt das Auto.
- **Analog**: das klassische System. Ein Auto pro Spur, der Handregler steuert den Strom dieser Spur.
- **Chassis**: die Bodenplatte des Autos mit Motor, Achsen und Leitkiel.
- **Digital**: System, bei dem mehrere Autos auf derselben Spur fahren und sie wechseln können, dank Elektronik im Auto.
- **Einsetzer**: wer im Rennen abgeflogene Autos wieder auf die Bahn stellt.
- **Führungsnut**: die Rille in der Bahn, in der der Leitkiel läuft. Englisch *slot*, daher der Name.
- **Gerade**: das gerade Bahnstück.
- **Grip**: wie gut die Hinterreifen haften. Staub nimmt ihn weg.
- **Handregler**: der Regler in der Hand. Je weiter man drückt, desto mehr Strom fließt.
- **Karosserie**: die Hülle des Autos, mit Schrauben am Chassis befestigt.
- **Leitkiel**: der Stift unter der Nase, der in der Führungsnut läuft.
- **Magnet**: sitzt unter dem Chassis und zieht das Auto auf die Stromleiter. Ohne ihn fährt man mehr selbst und fliegt früher ab.
- **Maßstab**: wie viel kleiner das Auto als das Vorbild ist. Am weitesten verbreitet ist 1:32. Siehe [Slotcar-Maßstäbe](/de/artikel/slotcar-massstaebe-1-32-1-24-1-43/).
- **Motorbremse**: Das Auto wird von selbst langsamer, sobald man den Regler loslässt, weil der Motor bremst.
- **Randstreifen**: der zusätzliche Außenrand in Kurven, der dem rutschenden Heck Platz gibt.
- **Ritzel**: das kleine Zahnrad auf der Motorwelle.
- **Schleifer**: die Metalllitzen unter der Nase, die über die Stromleiter gleiten.
- **Spur**: die Nut mit ihren zwei Stromleitern, also die Fahrbahn eines Autos.
- **Spurwechsel**: Bahnstück der Digitalsysteme, an dem man die Spur wechseln kann. Auch Weiche genannt.
- **Stromleiter**: die zwei Metallstreifen neben der Nut, die den Strom führen.
- **Trafo**: das Netzteil, das den Hausstrom auf die niedrige Spannung der Bahn bringt.
- **Übersetzung**: Zähne des Achszahnrads geteilt durch die Zähne des Ritzels. Sie entscheidet, ob das Auto spritziger oder schneller ist.
- **Zahnrad**: hier das große Rad auf der Hinterachse. Es greift in das Ritzel.

## Die Begriffe von Italy Slot Car

- **Drift**: das rutschende Heck in der Kurve, mit Gegenlenken gehalten. Im Spiel lädt er das NOS.
- **NOS**: ein Extraschub, den man sofort einsetzt. Erklärt in [NOS aus dem Drift](/de/artikel/nos-drift-so-funktioniert-es/).
- **Fahrschule**: kurze Prüfungen, die eine Sache nach der anderen beibringen, mit Führerscheinen.
- **Wochen-Challenge**: ein Ort und ein Auto für alle gleich, drei Runden, eine [Bestenliste](/de/wochen-challenge/).

Um die Begriffe in Aktion zu sehen, [öffne das Spiel](/gioca/). Fliegt dein echtes Auto ständig ab, stehen die Prüfungen in [Slotcar fliegt ständig aus der Bahn](/de/artikel/slotcar-fliegt-aus-der-bahn/).
MD,
    ];

    $esiti = [];
    foreach ($lista as $a) {
        $esiti[] = Aggiorna::articolo($articoli, $a);
    }
    return implode('; ', $esiti);
};

<?php
declare(strict_types=1);
/** Articoli: Pisa, NOS dalla derapata, come è stata ricostruita Sestri Levante (it/en/de). */
return function (Database $db, Articoli $articoli): string {
    $quando = '2026-12-26 19:00:00';
    $lista = [];

    // ---------------------------------------------------------------- Pisa
    $pisa = ['gruppo' => 'pisa-pista', 'immagine' => '/assets/img/pisa-strada-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $pisa + [
        'lingua' => 'it', 'slug' => 'pista-slot-car-pisa',
        'titolo' => 'Pisa in scala 1:32: la pista slot car tra le vie vere della città',
        'titolo_seo' => 'Pista slot car a Pisa: le vie vere in scala 1:32',
        'descrizione' => 'La seconda città di Pista Tascabile è Pisa: 1353 metri di vie vere attorno a Piazza del Duomo, ricostruite in scala 1:32. Ecco il tracciato e come si guida.',
        'parola_chiave' => 'pista slot car',
        'sommario' => 'Dopo Sestri Levante arriva Pisa. La pista slot car passa per Piazza del Duomo e per le due porte delle mura, su 1353 metri di strade vere ricostruite in scala 1:32.',
        'immagine_alt' => 'Una via di Pisa ricostruita in scala 1:32 con la pista elettrica nell’asfalto',
        'corpo' => <<<'MD'
La pista slot car di Pisa è la seconda città di [Pista Tascabile](/it/), dopo Sestri Levante. Non è un circuito inventato con un nome famoso sopra: le corsie corrono nell’asfalto delle strade vere, e intorno ci sono le case, le mura e i monumenti al loro posto.

## Il tracciato: 1353 metri veri

Il giro misura 1353 metri nella realtà. In scala 1:32 diventano poco più di 42 metri di pista, un tavolo che in casa non entrerebbe mai.

Il percorso tocca i luoghi che chi è stato a Pisa riconosce:

- Piazza del Duomo, con il passaggio tra la Torre e il Duomo
- via Maffi e Porta San Ranierino
- via Contessa Matilde, lungo le mura
- largo Cocco Griffi e via Cammeo
- Porta Nuova, da cui si rientra in piazza

## Quanto è fedele

Le strade vengono da OpenStreetMap. Le altezze di case e monumenti vengono dal rilievo laser pubblico a 1 metro. Prima di mettere la città nel gioco, un controllo automatico confronta il modello con il rilievo: se una chiesa fosse finita al posto di una casa qualunque, il lavoro si ferma.

Abbiamo fatto solo due ritocchi, e li diciamo. Il varco delle due porte è largo 7 metri, perché le corsie affiancate ne chiedono qualcuno in più del vero. E il terreno è in piano: nella realtà c’è un dislivello di circa un metro e mezzo.

## Come si guida a Pisa

Pisa è più larga e veloce di [Sestri Levante](/it/sestri-levante.html). La curva più stretta ha un raggio di poco più di sei metri veri, quindi i tratti lenti sono pochi e si paga caro ogni ingresso sbagliato.

Le due porte sono i punti dove si decide il giro: arrivi forte, il passaggio è stretto e subito dopo la strada gira. Vale la regola di sempre, [frenare prima e non dentro la curva](/it/articoli/come-guidare-slot-car-in-curva/).

## Provala

Pisa è nel gioco dalla versione 46. [Apri Pista Tascabile nel browser](/gioca/), scegli la città e fai i primi giri piano. È gratis e non si installa niente.
MD,
    ];
    $lista[] = $pisa + [
        'lingua' => 'en', 'slug' => 'pisa-slot-car-track',
        'titolo' => 'Pisa at 1:32 scale: a slot car track on the city’s real streets',
        'titolo_seo' => 'Pisa slot car track: real streets at 1:32 scale',
        'descrizione' => 'The second city in Pocket Track is Pisa: 1,353 metres of real streets around Piazza del Duomo, rebuilt at 1:32 scale. The layout and how to drive it.',
        'parola_chiave' => 'slot car track',
        'sommario' => 'After Sestri Levante comes Pisa. The slot car track runs through Piazza del Duomo and the two gates in the city walls, on 1,353 metres of real streets rebuilt at 1:32 scale.',
        'immagine_alt' => 'A street in Pisa rebuilt at 1:32 scale with the slot car track set into the asphalt',
        'corpo' => <<<'MD'
The Pisa slot car track is the second city in [Pocket Track](/en/), after Sestri Levante. It is not a made-up circuit with a famous name on top: the lanes run in the asphalt of the real streets, with the houses, the walls and the monuments where they belong.

## The layout: 1,353 real metres

One lap is 1,353 metres long in real life. At 1:32 scale that becomes just over 42 metres of track, a table that would never fit in a house.

The route passes places anyone who has been to Pisa will recognise:

- Piazza del Duomo, with the passage between the Tower and the Cathedral
- Via Maffi and Porta San Ranierino
- Via Contessa Matilde, along the walls
- Largo Cocco Griffi and Via Cammeo
- Porta Nuova, which brings you back into the square

## How faithful it is

The streets come from OpenStreetMap. The heights of houses and monuments come from the public 1-metre laser survey. Before the city goes into the game, an automatic check compares the model with the survey: if a church had ended up as an ordinary house, the work stops.

We made only two adjustments, and we say so. The opening of the two gates is 7 metres wide, because side-by-side lanes need a little more than the real thing. And the ground is flat: in reality there is a height difference of about a metre and a half.

## How Pisa drives

Pisa is wider and faster than [Sestri Levante](/en/sestri-levante.html). The tightest corner has a radius of just over six real metres, so there are few slow sections and every bad entry costs a lot.

The two gates decide the lap: you arrive fast, the gap is narrow and the road turns right after. The usual rule applies: [slow down before the corner, not in it](/en/articles/how-to-drive-slot-car-through-corners/).

## Try it

Pisa has been in the game since version 46. [Open Pocket Track in your browser](/gioca/), choose the city and take the first laps slowly. It is free and there is nothing to install.
MD,
    ];
    $lista[] = $pisa + [
        'lingua' => 'de', 'slug' => 'pisa-slotcar-strecke',
        'titolo' => 'Pisa im Maßstab 1:32: Slotcar-Strecke auf den echten Straßen der Stadt',
        'titolo_seo' => 'Slotcar-Strecke Pisa: echte Straßen im Maßstab 1:32',
        'descrizione' => 'Die zweite Stadt in Taschenbahn ist Pisa: 1353 Meter echte Straßen rund um die Piazza del Duomo, nachgebaut im Maßstab 1:32. Die Strecke und wie man sie fährt.',
        'parola_chiave' => 'Slotcar-Strecke',
        'sommario' => 'Nach Sestri Levante kommt Pisa. Die Slotcar-Strecke führt über die Piazza del Duomo und durch zwei Tore der Stadtmauer, auf 1353 Metern echter Straßen im Maßstab 1:32.',
        'immagine_alt' => 'Eine Straße in Pisa im Maßstab 1:32 mit der Autorennbahn im Asphalt',
        'corpo' => <<<'MD'
Die Slotcar-Strecke von Pisa ist die zweite Stadt in [Taschenbahn](/de/), nach Sestri Levante. Sie ist kein erfundener Kurs mit berühmtem Namen: Die Spuren liegen im Asphalt der echten Straßen, und ringsum stehen Häuser, Stadtmauer und Bauwerke an ihrem Platz.

## Die Strecke: 1353 echte Meter

Eine Runde ist in Wirklichkeit 1353 Meter lang. Im Maßstab 1:32 werden daraus gut 42 Meter Bahn, ein Tisch, der in keine Wohnung passen würde.

Die Route führt an Orten vorbei, die jeder Pisa-Besucher wiedererkennt:

- Piazza del Duomo, mit der Durchfahrt zwischen Turm und Dom
- Via Maffi und Porta San Ranierino
- Via Contessa Matilde, an der Stadtmauer entlang
- Largo Cocco Griffi und Via Cammeo
- Porta Nuova, durch die es zurück auf den Platz geht

## Wie originalgetreu sie ist

Die Straßen stammen aus OpenStreetMap. Die Höhen von Häusern und Bauwerken stammen aus der öffentlichen Laservermessung mit 1 Meter Auflösung. Bevor die Stadt ins Spiel kommt, vergleicht eine automatische Prüfung das Modell mit der Vermessung: Wäre eine Kirche als gewöhnliches Haus gelandet, bleibt die Arbeit stehen.

Nur zwei Dinge haben wir angepasst, und wir sagen es. Die Durchfahrt der beiden Tore ist 7 Meter breit, weil die Spuren nebeneinander etwas mehr brauchen als das Original. Und das Gelände ist eben: In Wirklichkeit gibt es einen Höhenunterschied von etwa anderthalb Metern.

## So fährt sich Pisa

Pisa ist breiter und schneller als [Sestri Levante](/de/sestri-levante.html). Die engste Kurve hat einen Radius von gut sechs echten Metern, langsame Abschnitte gibt es also kaum, und jeder verpatzte Kurveneingang kostet viel.

Die beiden Tore entscheiden die Runde: Du kommst schnell an, die Durchfahrt ist eng und direkt danach biegt die Straße ab. Es gilt die alte Regel: [vor der Kurve bremsen, nicht in der Kurve](/de/artikel/slotcar-kurven-fahren/).

## Ausprobieren

Pisa ist seit Version 46 im Spiel. [Öffne Taschenbahn im Browser](/gioca/), wähle die Stadt und fahre die ersten Runden langsam. Kostenlos und ohne Installation.
MD,
    ];

    // ---------------------------------------------------------------- NOS
    $nos = ['gruppo' => 'nos-derapata', 'immagine' => '/assets/img/mare-gara-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $nos + [
        'lingua' => 'it', 'slug' => 'nos-derapata-come-funziona',
        'titolo' => 'NOS dalla derapata: come funziona e quando conviene usarlo',
        'titolo_seo' => 'NOS dalla derapata: come funziona e quando usarlo',
        'descrizione' => 'In Pista Tascabile il NOS si carica derapando e si spende subito. Quanto costa una derapata, quanto rende la spinta e dove usarla senza uscire di pista.',
        'parola_chiave' => 'NOS',
        'sommario' => 'Il NOS di Pista Tascabile non si compra e non si trova per strada: lo carichi tu, tenendo la derapata. Abbiamo fatto i conti su trenta piste per capire quando conviene davvero.',
        'immagine_alt' => 'Auto in gara su una pista elettrica in riva al mare',
        'corpo' => <<<'MD'
Il NOS è arrivato in [Pista Tascabile](/it/) con la versione 46. È una spinta in più, ma non è un regalo: te la guadagni derapando, e se la usi male finisci fuori.

## Come si carica

Sopra l’auto c’è un numero. Sale mentre tieni una derapata con il controsterzo, cioè quando la coda scappa e tu la governi invece di perderla. Più la tieni bene, più carichi.

Il NOS non si mette da parte per il giro dopo. Si spende subito, appena lo hai.

## Quanto costa una derapata

Qui c’è il punto che lo rende interessante. Derapare, da solo, fa perdere tempo. Abbiamo provato trenta piste con quattro auto e piloti automatici:

- una derapata leggera costa circa l’1% sul giro
- una derapata forte costa circa il 4%
- tenerla con il controsterzo vale circa il 3,5% rispetto a non fare niente

Quindi senza NOS il giro pulito vince, come su una pista elettrica vera.

## Quando conviene

Con il NOS usato bene, la derapata leggera batte il miglior giro pulito di circa mezzo punto percentuale. È poco, ed è giusto così: è un premio per chi guida bene, non una scorciatoia.

Usato male è un disastro. Nei nostri conti, chi lo preme appena può, senza guardare dove si trova, esce tra 15 e 24 volte ogni dieci giri.

Tre regole pratiche:

1. Spendilo all’uscita di una curva lenta, quando l’auto è già dritta.
2. Mai prima di una curva: arrivi troppo forte e non c’è modo di fermarsi.
3. Se la derapata ti sta portando fuori, salva l’auto e lascia perdere la carica.

## Tempi e classifiche

I tempi fatti con il NOS stanno in classifiche separate da quelli di prima, così i vecchi record restano confrontabili. Nelle prove della scuola piloti il NOS è spento: lì si impara a [dosare il gas in curva](/it/articoli/come-guidare-slot-car-in-curva/).

## Provalo

[Apri il gioco nel browser](/gioca/) e cerca una pista con un tornante seguito da un rettilineo: è il posto migliore per capire quanto rende. Una buona scelta è [Pisa](/it/articoli/pista-slot-car-pisa/), dopo le due porte.
MD,
    ];
    $lista[] = $nos + [
        'lingua' => 'en', 'slug' => 'drift-nos-how-it-works',
        'titolo' => 'Drift-charged NOS: how it works and when it pays off',
        'titolo_seo' => 'Drift-charged NOS: how it works and when to use it',
        'descrizione' => 'In Pocket Track you charge NOS by sliding and spend it right away. What a slide costs, what the boost gives back and where to use it without crashing.',
        'parola_chiave' => 'NOS',
        'sommario' => 'The NOS in Pocket Track is not bought and not picked up on the road: you charge it yourself by holding a slide. We ran the numbers on thirty tracks to see when it really pays off.',
        'immagine_alt' => 'Cars racing on a slot car track by the sea',
        'corpo' => <<<'MD'
NOS arrived in [Pocket Track](/en/) with version 46. It is an extra push, but it is not a gift: you earn it by sliding, and if you use it badly you end up off the track.

## How you charge it

There is a number above the car. It goes up while you hold a slide with opposite lock, that is, when the tail steps out and you control it instead of losing it. The better you hold it, the more you charge.

NOS cannot be saved for the next lap. You spend it right away, as soon as you have it.

## What a slide costs

This is what makes it interesting. Sliding by itself loses time. We tested thirty tracks with four cars and automatic drivers:

- a light slide costs about 1% of the lap
- a big slide costs about 4%
- holding it with opposite lock is worth about 3.5% compared with doing nothing

So without NOS the clean lap wins, just as on a real slot car track.

## When it pays off

With NOS used well, a light slide beats the best clean lap by about half a percent. That is small, and it should be: it is a reward for driving well, not a shortcut.

Used badly it is a disaster. In our numbers, a driver who hits it the moment it is available, without looking where they are, comes off between 15 and 24 times every ten laps.

Three practical rules:

1. Spend it at the exit of a slow corner, when the car is already straight.
2. Never before a corner: you arrive too fast and there is no way to stop.
3. If the slide is taking you off, save the car and forget the charge.

## Times and leaderboards

Times set with NOS go in leaderboards separate from the earlier ones, so old records stay comparable. In the driving school tests NOS is switched off: that is where you learn to [feed the throttle through corners](/en/articles/how-to-drive-slot-car-through-corners/).

## Try it

[Open the game in your browser](/gioca/) and look for a track with a hairpin followed by a straight: it is the best place to see what the boost is worth. A good choice is [Pisa](/en/articles/pisa-slot-car-track/), after the two gates.
MD,
    ];
    $lista[] = $nos + [
        'lingua' => 'de', 'slug' => 'nos-drift-so-funktioniert-es',
        'titolo' => 'NOS aus dem Drift: So funktioniert es und wann es sich lohnt',
        'titolo_seo' => 'NOS aus dem Drift: So funktioniert es, so nutzt du es',
        'descrizione' => 'In Taschenbahn lädst du das NOS im Drift und setzt es sofort ein. Was ein Drift kostet, was der Schub bringt und wo du ihn nutzt, ohne rauszufliegen.',
        'parola_chiave' => 'NOS',
        'sommario' => 'Das NOS in Taschenbahn kauft man nicht und sammelt es nicht ein: Du lädst es selbst, indem du den Drift hältst. Wir haben auf dreißig Bahnen nachgerechnet, wann es sich wirklich lohnt.',
        'immagine_alt' => 'Autos im Rennen auf einer Autorennbahn am Meer',
        'corpo' => <<<'MD'
Das NOS kam mit Version 46 in [Taschenbahn](/de/). Es ist ein zusätzlicher Schub, aber kein Geschenk: Du verdienst es dir im Drift, und wer es falsch einsetzt, fliegt von der Bahn.

## So lädst du es

Über dem Auto steht eine Zahl. Sie steigt, solange du einen Drift mit Gegenlenken hältst, also wenn das Heck ausbricht und du es kontrollierst, statt es zu verlieren. Je sauberer du ihn hältst, desto mehr lädst du.

Das NOS lässt sich nicht für die nächste Runde aufheben. Du setzt es sofort ein, sobald du es hast.

## Was ein Drift kostet

Genau das macht es interessant. Driften allein kostet Zeit. Wir haben dreißig Bahnen mit vier Autos und automatischen Fahrern getestet:

- ein leichter Drift kostet etwa 1 % der Rundenzeit
- ein starker Drift kostet etwa 4 %
- ihn mit Gegenlenken zu halten bringt etwa 3,5 % gegenüber Nichtstun

Ohne NOS gewinnt also die saubere Runde, wie auf einer echten Autorennbahn.

## Wann es sich lohnt

Gut eingesetzt schlägt der leichte Drift mit NOS die beste saubere Runde um etwa ein halbes Prozent. Das ist wenig, und so soll es sein: eine Belohnung für gutes Fahren, keine Abkürzung.

Falsch eingesetzt ist es ein Desaster. In unseren Rechnungen fliegt ein Fahrer, der sofort drückt, ohne auf die Stelle zu achten, in zehn Runden 15- bis 24-mal raus.

Drei praktische Regeln:

1. Setze es am Ausgang einer langsamen Kurve ein, wenn das Auto schon gerade steht.
2. Nie vor einer Kurve: Du kommst zu schnell an und kannst nicht mehr bremsen.
3. Wenn dich der Drift von der Bahn trägt, rette das Auto und vergiss die Ladung.

## Zeiten und Bestenlisten

Zeiten mit NOS stehen in eigenen Bestenlisten, getrennt von den früheren, damit alte Rekorde vergleichbar bleiben. In den Prüfungen der Fahrschule ist das NOS aus: Dort lernst du, [das Gas in der Kurve zu dosieren](/de/artikel/slotcar-kurven-fahren/).

## Ausprobieren

[Öffne das Spiel im Browser](/gioca/) und suche eine Bahn mit einer Kehre vor einer Geraden: Dort merkst du am besten, was der Schub bringt. Eine gute Wahl ist [Pisa](/de/artikel/pisa-slotcar-strecke/), nach den beiden Toren.
MD,
    ];

    // ---------------------------------------------------------------- Sestri: come è nata
    $ses = ['gruppo' => 'sestri-ricostruzione', 'immagine' => '/assets/img/sestri-alto-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $ses + [
        'lingua' => 'it', 'slug' => 'sestri-levante-ricostruita-in-scala',
        'titolo' => 'Come abbiamo ricostruito Sestri Levante in scala 1:32',
        'titolo_seo' => 'Sestri Levante in scala 1:32: come è stata ricostruita',
        'descrizione' => 'Strade da OpenStreetMap, palazzi dal rilievo laser a 1 metro, 897 metri di pista tra lungomare e centro. Ecco come è nata Sestri Levante in scala 1:32.',
        'parola_chiave' => 'Sestri Levante in scala',
        'sommario' => 'Sestri Levante in scala 1:32 non è disegnata a occhio. Le vie vengono dalle mappe aperte, le case da un rilievo laser fatto dall’aereo. Qui raccontiamo come si passa dai dati a un paese su cui correre.',
        'immagine_alt' => 'Sestri Levante vista dall’alto in scala 1:32, con la pista che corre tra le case',
        'corpo' => <<<'MD'
Sestri Levante in scala 1:32 è il primo luogo vero di [Pista Tascabile](/it/). L’idea era semplice da dire e lunga da fare: la pista elettrica non sta su un tavolo, sta nella strada del paese, e il paese deve essere quello.

## Le strade: la mappa di tutti

La pianta di vie, piazze e marciapiedi viene da OpenStreetMap, la mappa libera costruita dai volontari. Da lì arrivano anche le sagome delle case. È il motivo per cui in fondo a ogni pagina trovi il credito ai suoi autori.

## Le case: un rilievo laser dall’aereo

Una pianta non dice quanto è alta una casa. Per quello abbiamo usato il rilievo LiDAR a 1 metro del Ministero dell’Ambiente, pubblicato sul Geoportale Nazionale: un aereo misura con il laser la quota del terreno e dei tetti, un punto ogni metro.

Sestri sta in sei riquadri di quel rilievo. Per ogni edificio abbiamo letto la quota del suolo, l’altezza della gronda e la forma delle falde del tetto. Su 654 case, 627 hanno preso la loro altezza vera in questo modo.

## Il terreno e il mare

Le due baie, l’istmo e l’attacco della penisola seguono il modello del terreno. Dove il laser non arriva, cioè sul mare, comincia l’acqua.

## La pista: 897 metri tra lungomare e centro

Il giro misura 897 metri veri, che in scala diventano 28 metri di pista. Passa dal lungomare, veloce, e dalle vie del centro, strette. La curva più chiusa ha un raggio di poco più di cinque metri veri: è lì che [si impara a frenare prima](/it/articoli/come-guidare-slot-car-in-curva/).

## Dove ci siamo presi una libertà

Per onestà, due cose non sono come nella realtà.

La prima: alcune case sono più basse del vero. Dall’alto i palazzi del centro coprivano la pista, e in un gioco di pista elettrica la pista si deve vedere sempre.

La seconda: le insegne dei negozi e dei locali sono inventate. I luoghi sono veri, i nomi no.

Gli edifici che tutti riconoscono, come la Basilica di Santa Maria di Nazareth, sono modellati a parte, uno per uno.

## La vita in strada

Un paese vuoto non sembra un paese. Per le vie ci sono circa duecento persone, i tavolini dei bar, il mercato e gli alberi, tutti in scala: una persona è alta cinque centimetri e mezzo.

## Guarda con i tuoi occhi

La [pagina di Sestri Levante](/it/sestri-levante.html) mostra la mappa del tracciato e i punti che si riconoscono. Poi [apri il gioco nel browser](/gioca/) e fai un giro: se conosci il paese, vedrai dove sei.
MD,
    ];
    $lista[] = $ses + [
        'lingua' => 'en', 'slug' => 'sestri-levante-rebuilt-at-1-32-scale',
        'titolo' => 'How we rebuilt Sestri Levante at 1:32 scale',
        'titolo_seo' => 'Sestri Levante at 1:32 scale: how it was rebuilt',
        'descrizione' => 'Streets from OpenStreetMap, buildings from a 1-metre laser survey, 897 metres of track by the sea. How Sestri Levante was built at 1:32 scale.',
        'parola_chiave' => 'Sestri Levante at 1:32 scale',
        'sommario' => 'Sestri Levante at 1:32 scale was not drawn by eye. The streets come from open maps, the houses from a laser survey flown by plane. Here is how data becomes a town you can race through.',
        'immagine_alt' => 'Sestri Levante seen from above at 1:32 scale, with the track running between the houses',
        'corpo' => <<<'MD'
Sestri Levante at 1:32 scale is the first real place in [Pocket Track](/en/). The idea was simple to say and long to do: the slot car track does not sit on a table, it sits in the town’s road, and the town has to be the real one.

## The streets: everybody’s map

The plan of streets, squares and pavements comes from OpenStreetMap, the free map built by volunteers. The outlines of the houses come from there too. That is why every page carries a credit to its contributors.

## The houses: a laser survey from the air

A plan does not tell you how tall a house is. For that we used the 1-metre LiDAR survey of the Italian Ministry of the Environment, published on the national geoportal: a plane measures the height of the ground and of the roofs with a laser, one point every metre.

Sestri covers six tiles of that survey. For each building we read the ground level, the height of the eaves and the shape of the roof pitches. Out of 654 houses, 627 got their real height this way.

## The land and the sea

The two bays, the isthmus and the start of the peninsula follow the terrain model. Where the laser gives nothing back, over the sea, the water begins.

## The track: 897 metres along the seafront and old town

One lap is 897 real metres, which at scale become 28 metres of track. It runs along the seafront, fast, and through the lanes of the old town, narrow. The tightest corner has a radius of just over five real metres: that is where you [learn to slow down early](/en/articles/how-to-drive-slot-car-through-corners/).

## Where we took a liberty

To be honest, two things are not as in real life.

First: some houses are lower than the real ones. From above, the buildings in the centre hid the track, and in a slot car game the track must always be visible.

Second: the signs of shops and cafés are invented. The places are real, the names are not.

The buildings everyone recognises, such as the Basilica of Santa Maria di Nazareth, are modelled separately, one by one.

## Life in the streets

An empty town does not look like a town. The streets hold about two hundred people, café tables, the market and the trees, all to scale: a person is five and a half centimetres tall.

## See for yourself

The [Sestri Levante page](/en/sestri-levante.html) shows the track map and the spots you can recognise. Then [open the game in your browser](/gioca/) and take a lap: if you know the town, you will know where you are.
MD,
    ];
    $lista[] = $ses + [
        'lingua' => 'de', 'slug' => 'sestri-levante-nachgebaut-im-massstab',
        'titolo' => 'So haben wir Sestri Levante im Maßstab 1:32 nachgebaut',
        'titolo_seo' => 'Sestri Levante im Maßstab 1:32: So entstand der Ort',
        'descrizione' => 'Straßen aus OpenStreetMap, Gebäude aus der Laservermessung, 897 Meter Bahn zwischen Promenade und Altstadt. So entstand Sestri Levante in 1:32.',
        'parola_chiave' => 'Sestri Levante im Maßstab',
        'sommario' => 'Sestri Levante im Maßstab 1:32 ist nicht nach Augenmaß gezeichnet. Die Straßen stammen aus offenen Karten, die Häuser aus einer Laservermessung per Flugzeug. So wird aus Daten ein Ort, durch den man Rennen fährt.',
        'immagine_alt' => 'Sestri Levante von oben im Maßstab 1:32, die Bahn verläuft zwischen den Häusern',
        'corpo' => <<<'MD'
Sestri Levante im Maßstab 1:32 ist der erste echte Ort in [Taschenbahn](/de/). Die Idee war schnell gesagt und lange Arbeit: Die Autorennbahn steht nicht auf einem Tisch, sie liegt in der Straße des Ortes, und der Ort muss der echte sein.

## Die Straßen: die Karte von allen

Der Plan von Straßen, Plätzen und Gehwegen stammt aus OpenStreetMap, der freien Karte, die Freiwillige erstellen. Von dort kommen auch die Grundrisse der Häuser. Deshalb steht auf jeder Seite der Hinweis auf ihre Mitwirkenden.

## Die Häuser: Laservermessung aus der Luft

Ein Grundriss sagt nicht, wie hoch ein Haus ist. Dafür haben wir die LiDAR-Vermessung des italienischen Umweltministeriums mit 1 Meter Auflösung genutzt, veröffentlicht im nationalen Geoportal: Ein Flugzeug misst mit dem Laser die Höhe von Gelände und Dächern, ein Punkt pro Meter.

Sestri liegt auf sechs Kacheln dieser Vermessung. Für jedes Gebäude haben wir die Geländehöhe, die Traufhöhe und die Form der Dachflächen ausgelesen. Von 654 Häusern haben 627 so ihre echte Höhe bekommen.

## Gelände und Meer

Die beiden Buchten, die Landenge und der Ansatz der Halbinsel folgen dem Geländemodell. Wo der Laser nichts zurückgibt, über dem Meer, beginnt das Wasser.

## Die Bahn: 897 Meter zwischen Promenade und Altstadt

Eine Runde misst 897 echte Meter, im Maßstab sind das 28 Meter Bahn. Sie führt über die schnelle Uferpromenade und durch die engen Gassen der Altstadt. Die engste Kurve hat einen Radius von gut fünf echten Metern: Dort [lernt man, früh vom Gas zu gehen](/de/artikel/slotcar-kurven-fahren/).

## Wo wir uns eine Freiheit genommen haben

Ehrlich gesagt sind zwei Dinge anders als in Wirklichkeit.

Erstens: Einige Häuser sind niedriger als im Original. Von oben verdeckten die Gebäude im Zentrum die Bahn, und in einem Rennbahnspiel muss die Bahn immer zu sehen sein.

Zweitens: Die Schilder von Läden und Lokalen sind erfunden. Die Orte sind echt, die Namen nicht.

Die Gebäude, die jeder wiedererkennt, etwa die Basilika Santa Maria di Nazareth, sind einzeln von Hand modelliert.

## Leben auf der Straße

Ein leerer Ort wirkt nicht wie ein Ort. In den Straßen stehen rund zweihundert Menschen, Cafétische, der Markt und Bäume, alles im Maßstab: Ein Mensch ist fünfeinhalb Zentimeter groß.

## Sieh selbst

Die [Seite über Sestri Levante](/de/sestri-levante.html) zeigt den Streckenplan und die Stellen, die man wiedererkennt. Dann [öffne das Spiel im Browser](/gioca/) und fahre eine Runde: Wer den Ort kennt, weiß sofort, wo er ist.
MD,
    ];

    $esiti = [];
    foreach ($lista as $a) {
        $esiti[] = Aggiorna::articolo($articoli, $a);
    }
    return implode('; ', $esiti);
};

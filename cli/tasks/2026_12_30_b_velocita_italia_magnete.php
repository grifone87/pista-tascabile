<?php
declare(strict_types=1);
/**
 * Tre articoli programmati (lunedì, mercoledì, venerdì; sì di Matteo del 30/12/2026 al ritmo di tre a settimana), it/en/de.
 * Fonti lette a dicembre 2026: Università di Waikato 2014 (velocità misurate), Guinness World Records, prova senza magnete
 * di un negozio inglese di modellismo, pagine ufficiali dei giochi. Una data futura = l'articolo esce da solo a quell'ora.
 */
return function (Database $db, Articoli $articoli): string {
    $lista = [];

    // ------------------------------------------------ velocità in scala: mercoledì 30/12
    $g = ['gruppo' => 'velocita-slot-car', 'immagine' => '/assets/img/sestri-tv-1600.webp', 'pubblicato_il' => '2026-12-30 08:00:00'];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'velocita-slot-car-scala-1-32',
        'titolo' => 'Quanto va veloce una slot car? La velocità in scala 1:32',
        'titolo_seo' => 'Velocità di una slot car: quanto fa in scala 1:32',
        'descrizione' => 'Una slot car 1:32 tocca circa 4 metri al secondo: 14 km/h veri, oltre 450 in scala. La formula, la tabella e come misurare la tua auto in un minuto.',
        'parola_chiave' => 'velocità slot car',
        'sommario' => 'Sul tavolo sembra un proiettile, ma va piano come una bicicletta. Ecco i numeri veri, quelli in scala e il modo per misurare la tua auto.',
        'immagine_alt' => 'Slot car in curva a Sestri Levante vista dalla telecamera a bordo pista',
        'corpo' => <<<'MD'
La velocità di una slot car in scala 1:32 arriva a circa 4 metri al secondo, cioè 14 km/h. Moltiplicata per la scala diventa più di 450 km/h: ecco perché sul tavolo sembra volare.

## I numeri misurati

L’Università di Waikato, in Nuova Zelanda, nel 2014 ha provato le auto di tre sistemi digitali in vendita. Con le ruote libere, fuori dalla pista, la velocità massima misurata andava da 3,6 a 4,6 metri al secondo ([lo studio, in inglese](https://researchcommons.waikato.ac.nz/bitstreams/8c2ad971-954f-4761-a27e-f13327b9e065/download)). In gara si va più piano, perché ci sono curve, attrito e poco rettilineo.

All’altro estremo c’è il [record del Guinness](https://www.guinnessworldrecords.com/world-records/fastest-slot-car): nel 2008, in Inghilterra, una slot car 1:32 ha raggiunto quasi 50 km/h veri. In scala fanno 1.583 km/h.

## Come si calcola la velocità in scala

Prendi i metri al secondo e moltiplica per 115,2. Il numero viene da 3,6, che trasforma i metri al secondo in km/h, per 32, che è la scala.

| Velocità vera | In km/h | In scala 1:32 |
|---|---|---|
| 0,87 m/s | 3,1 | 100 km/h |
| 1 m/s | 3,6 | 115 km/h |
| 2 m/s | 7,2 | 230 km/h |
| 3 m/s | 10,8 | 346 km/h |
| 4 m/s | 14,4 | 461 km/h |

Con le altre scale cambia solo l’ultimo numero: per la 1:24 si moltiplica per 86,4, per la 1:43 per 154,8. Le differenze tra i formati sono in [scale delle slot car](/it/articoli/scale-slot-car-1-32-1-24-1-43/).

## Misura la tua auto in un minuto

1. Misura la lunghezza di un giro lungo la fessura, in metri.
2. Cronometra dieci giri puliti e dividi per dieci.
3. Dividi i metri per i secondi: è la tua velocità media.
4. Moltiplica per 115,2 per averla in scala 1:32.

Un esempio: un giro di 6 metri in 4 secondi fa 1,5 metri al secondo, cioè 173 km/h in scala. Su una pista piccola è già un buon passo.

## Perché sembra più veloce di un’auto vera

La scala rimpicciolisce l’auto, non la forza di gravità. Una slot car pesa spesso meno di un etto e prende velocità in pochissimo spazio: in proporzione, un’auto vera non ci riesce. Per questo la differenza la fa la frenata prima della curva, non la punta: lo spieghiamo in [come guidare in curva](/it/articoli/come-guidare-slot-car-in-curva/).

## Nel nostro gioco

In Italy Slot Car le auto hanno velocità massime vicine a quelle vere: da 2,7 a poco più di 4 metri al secondo, secondo il modello. Le piste sono strade italiane in scala 1:32. Il giro di [Sestri Levante](/it/sestri-levante.html) misura 37 metri in scala, quasi 1,2 chilometri nella realtà. Puoi [provarlo nel browser](/gioca/), gratis.

## Domande frequenti

### Quanti km/h fa una slot car?

Una slot car 1:32 di serie arriva a circa 13-16 km/h veri con le ruote libere. In pista, tra una curva e l’altra, la media è molto più bassa.

### Che cosa vuol dire velocità in scala?

È la velocità che avrebbe un’auto vera se tutto fosse ingrandito nella stessa proporzione. In scala 1:32 si moltiplica per 32 la velocità del modello.

### Qual è la slot car più veloce del mondo?

Il Guinness riporta 1.583 km/h in scala, circa 50 km/h veri, ottenuti nel 2008 con un modello 1:32 su un rettilineo di circa 50 metri.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'how-fast-are-slot-cars-scale-speed',
        'titolo' => 'How fast do slot cars go? Real speed and scale speed at 1:32',
        'titolo_seo' => 'How fast are slot cars? Real and scale speed at 1:32',
        'descrizione' => 'A 1:32 slot car tops out at about 4 metres per second: 9 mph for real, close to 290 mph in scale. The formula, a table and how to time your own car.',
        'parola_chiave' => 'how fast are slot cars',
        'sommario' => 'On the table it looks like a bullet, yet it moves at cycling pace. Here are the real figures, the scale figures and a way to measure your own car.',
        'immagine_alt' => 'Slot car cornering in Sestri Levante seen from the trackside camera',
        'corpo' => <<<'MD'
How fast are slot cars? A 1:32 car reaches about 4 metres per second, which is 9 mph (14 km/h). Multiply by the scale and you get close to 290 mph, which is why it seems to fly around the table.

## What has been measured

In 2014 the University of Waikato in New Zealand tested cars from three digital systems on sale at the time. With the wheels spinning freely, off the track, top speed ranged from 3.6 to 4.6 metres per second ([read the study](https://researchcommons.waikato.ac.nz/bitstreams/8c2ad971-954f-4761-a27e-f13327b9e065/download)). In a race you go slower, because of corners, friction and short straights.

At the other end sits the [Guinness World Record](https://www.guinnessworldrecords.com/world-records/fastest-slot-car): in 2008, in England, a 1:32 slot car reached 30.94 mph for real. In scale that is 983 mph.

## How to work out scale speed

Scale speed is the real speed multiplied by the scale. At 1:32, metres per second times 71.6 gives scale mph, and times 115.2 gives scale km/h.

| Real speed | In mph | At 1:32 scale |
|---|---|---|
| 1 m/s | 2.2 | 72 mph |
| 1.4 m/s | 3.1 | 100 mph |
| 2 m/s | 4.5 | 143 mph |
| 3 m/s | 6.7 | 215 mph |
| 4 m/s | 8.9 | 286 mph |

For other scales, multiply the real speed by 24 or by 43 instead of 32. See [slot car scales compared](/en/articles/slot-car-scales-1-32-1-24-1-43/) for how the formats differ.

## Measure your own car in a minute

1. Measure one lap along the slot, in metres (one foot is 0.305 m).
2. Time ten clean laps and divide by ten.
3. Divide metres by seconds: that is your average speed.
4. Multiply by 71.6 for scale mph at 1:32.

An example: a 6-metre lap in 4 seconds is 1.5 metres per second, or 107 mph in scale. On a small layout that is already a good pace.

## Why it looks faster than a real car

The scale shrinks the car, not gravity. A slot car often weighs under 100 grams and picks up speed in very little space: in proportion, no road car can match it. That is why braking before the corner matters more than top speed: we explain it in [how to drive through corners](/en/articles/how-to-drive-slot-car-through-corners/).

## In our game

In Italy Slot Car the cars have top speeds close to the real thing: from 2.7 to just over 4 metres per second, depending on the model. The tracks are Italian streets at 1:32. One lap of [Sestri Levante](/en/sestri-levante.html) is 37 metres in scale, almost 1.2 kilometres in reality. You can [try it in your browser](/gioca/) for free.

## Frequently asked questions

### How many mph does a slot car do?

A standard 1:32 slot car reaches roughly 8 to 10 mph with the wheels spinning freely. On track, between one corner and the next, the average is much lower.

### What does scale speed mean?

It is the speed a full-size car would have if everything were enlarged by the same proportion. At 1:32 you multiply the model's speed by 32.

### What is the fastest slot car in the world?

Guinness World Records lists 983 scale mph, about 31 mph for real, set in 2008 by a 1:32 model over a distance of 165 feet.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'slotcar-geschwindigkeit-massstab-1-32',
        'titolo' => 'Wie schnell ist ein Slotcar? Geschwindigkeit im Maßstab 1:32',
        'titolo_seo' => 'Slotcar-Geschwindigkeit: so schnell ist Maßstab 1:32',
        'descrizione' => 'Ein Slotcar in 1:32 schafft rund 4 Meter pro Sekunde: echte 14 km/h, im Maßstab über 450. Mit Formel, Tabelle und Anleitung zum Messen für dein Auto.',
        'parola_chiave' => 'Slotcar Geschwindigkeit',
        'sommario' => 'Auf dem Tisch wirkt es wie ein Geschoss, dabei fährt es so schnell wie ein Fahrrad. Hier stehen die echten Zahlen, die im Maßstab und wie du selbst misst.',
        'immagine_alt' => 'Slotcar in der Kurve in Sestri Levante, gesehen von der Kamera am Streckenrand',
        'corpo' => <<<'MD'
Die Slotcar-Geschwindigkeit im Maßstab 1:32 liegt bei höchstens etwa 4 Metern pro Sekunde, also 14 km/h. Mit dem Maßstab multipliziert sind das über 450 km/h. Deshalb sieht es auf dem Tisch so rasant aus.

## Was gemessen wurde

Die Universität Waikato in Neuseeland hat 2014 Autos von drei digitalen Systemen getestet, die damals im Handel waren. Mit frei drehenden Rädern, neben der Bahn, lag die Höchstgeschwindigkeit zwischen 3,6 und 4,6 Metern pro Sekunde ([zur Studie, auf Englisch](https://researchcommons.waikato.ac.nz/bitstreams/8c2ad971-954f-4761-a27e-f13327b9e065/download)). Im Rennen ist man langsamer: Kurven, Reibung und kurze Geraden bremsen.

Am anderen Ende steht der [Guinness-Rekord](https://www.guinnessworldrecords.com/world-records/fastest-slot-car): 2008 erreichte in England ein Slotcar in 1:32 echte 50 km/h. Im Maßstab sind das 1.583 km/h.

## So rechnest du die Geschwindigkeit im Maßstab aus

Nimm die Meter pro Sekunde mal 115,2. Die Zahl ergibt sich aus 3,6 (Umrechnung in km/h) mal 32 (Maßstab).

| Echte Geschwindigkeit | In km/h | Im Maßstab 1:32 |
|---|---|---|
| 0,87 m/s | 3,1 | 100 km/h |
| 1 m/s | 3,6 | 115 km/h |
| 2 m/s | 7,2 | 230 km/h |
| 3 m/s | 10,8 | 346 km/h |
| 4 m/s | 14,4 | 461 km/h |

Bei anderen Maßstäben ändert sich nur der Faktor: 86,4 für 1:24 und 154,8 für 1:43. Mehr dazu in [Slotcar-Maßstäbe im Vergleich](/de/artikel/slotcar-massstaebe-1-32-1-24-1-43/).

## Miss dein Auto in einer Minute

1. Miss die Länge einer Runde entlang des Schlitzes in Metern.
2. Stoppe zehn saubere Runden und teile durch zehn.
3. Teile die Meter durch die Sekunden: Das ist dein Durchschnitt.
4. Mal 115,2 ergibt die Geschwindigkeit im Maßstab 1:32.

Ein Beispiel: Eine Runde von 6 Metern in 4 Sekunden sind 1,5 Meter pro Sekunde, im Maßstab 173 km/h. Auf einer kleinen Bahn ist das schon flott.

## Warum es schneller wirkt als ein echtes Auto

Der Maßstab verkleinert das Auto, nicht die Schwerkraft. Ein Slotcar wiegt oft weniger als 100 Gramm und beschleunigt auf kürzester Strecke. Im Verhältnis schafft das kein echtes Auto. Darum zählt das Bremsen vor der Kurve mehr als die Spitze, wie wir in [Slotcar-Kurven richtig fahren](/de/artikel/slotcar-kurven-fahren/) erklären.

## In unserem Spiel

In Italy Slot Car liegen die Höchstgeschwindigkeiten nahe an echten Slotcars: je nach Modell von 2,7 bis gut 4 Meter pro Sekunde. Gefahren wird auf italienischen Straßen in 1:32. Eine Runde in [Sestri Levante](/de/sestri-levante.html) ist im Maßstab 37 Meter lang, in Wirklichkeit fast 1,2 Kilometer. Du kannst es kostenlos [im Browser ausprobieren](/gioca/).

## Häufige Fragen

### Wie viel km/h fährt ein Slotcar?

Ein normales Slotcar in 1:32 erreicht mit frei drehenden Rädern etwa 13 bis 16 km/h. Auf der Bahn ist der Durchschnitt wegen der Kurven viel niedriger.

### Was bedeutet Geschwindigkeit im Maßstab?

Es ist das Tempo, das ein echtes Auto hätte, wenn alles im gleichen Verhältnis vergrößert wäre. Bei 1:32 nimmt man die Geschwindigkeit des Modells mal 32.

### Welches ist das schnellste Slotcar der Welt?

Guinness nennt 1.583 km/h im Maßstab, echte 50 km/h. Aufgestellt wurde der Rekord 2008 mit einem Modell in 1:32 auf einer Strecke von rund 50 Metern.
MD,
    ];

    // ------------------------------------------------ giochi ambientati in Italia: venerdì 1/1
    $g = ['gruppo' => 'giochi-guida-italia', 'immagine' => '/assets/img/bologna-portici-1600.webp', 'pubblicato_il' => '2027-01-01 08:00:00'];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'giochi-di-guida-ambientati-in-italia',
        'titolo' => 'Giochi di guida ambientati in Italia: cinque da provare',
        'titolo_seo' => 'Giochi di guida ambientati in Italia: 5 da provare',
        'descrizione' => 'Cinque giochi di guida ambientati in Italia, dalla Via Aurelia ai portici di Bologna: cosa offrono, quanto costano e dove si giocano. Più uno in arrivo.',
        'parola_chiave' => 'giochi di guida ambientati in Italia',
        'sommario' => 'Autostrade, sterrati sardi, circuiti storici e vie di città: ecco dove si guida davvero in Italia, con dati presi dalle pagine ufficiali.',
        'immagine_alt' => 'Slot car tra i portici di Bologna nel gioco Italy Slot Car',
        'corpo' => <<<'MD'
I giochi di guida ambientati in Italia sono pochi e molto diversi tra loro. Ne abbiamo scelti cinque che si possono giocare oggi. Uno è il nostro, quindi siamo di parte: degli altri riportiamo quello che dicono le pagine ufficiali, lette a dicembre 2026.

## In breve

| Gioco | L’Italia che trovi | Dove | Prezzo |
|---|---|---|---|
| Italy Slot Car | Dodici città vere in scala 1:32 | Browser | Gratis |
| Euro Truck Simulator 2: Italia | 22 città in camion, fino a Palermo | PC, Mac, Linux | 17,99 $, più il gioco base |
| Wheels of Aurelia | La Via Aurelia negli anni Settanta | PC, Mac, Linux | 14,99 $ |
| art of rally | Gli sterrati della Sardegna | PC, Mac, Linux | 24,99 $ |
| Assetto Corsa EVO | I circuiti di Monza e Imola | PC | 39,99 $ |

I prezzi sono quelli pieni su Steam, in dollari. Durante i saldi scendono spesso.

## Girare l’Italia in lungo: Euro Truck Simulator 2

L’espansione [Italia](https://store.steampowered.com/app/558244/Euro_Truck_Simulator_2__Italia/) aggiunge al simulatore di camion 11.500 chilometri di strade di gioco e 22 città, tra cui Roma, Napoli e Palermo. Ci sono le cave di marmo di Carrara e le acciaierie di Taranto. Serve il gioco base. Il ritmo è quello di un viaggio di lavoro, non di una gara.

## Un viaggio da ascoltare: Wheels of Aurelia

[Wheels of Aurelia](https://store.steampowered.com/app/508740) è un racconto al volante. Lella percorre la costa tirrenica sulla Via Aurelia, negli anni Settanta, e parla con chi incontra. Una partita dura circa quindici minuti e i finali sono sedici. Qui contano le scelte più della guida.

## Sterrato in Sardegna: art of rally

[art of rally](https://store.steampowered.com/app/550320) guarda le auto dall’alto, con una grafica essenziale e colorata. La carriera ha 91 prove in sette luoghi e uno è la Sardegna. Sembra un giocattolo, ma l’auto scivola sul serio e va guidata con pazienza.

## In circuito: Assetto Corsa EVO

[Assetto Corsa EVO](https://store.steampowered.com/app/3058630/Assetto_Corsa_EVO/) è un simulatore fatto da uno studio italiano. Tra i circuiti ci sono Monza e Imola. È in accesso anticipato, quindi ancora in lavorazione, e dà il meglio con un volante.

## Le città in miniatura: Italy Slot Car

Nel nostro gioco guidi una slot car sulle strade vere di [dodici città italiane](/it/piste/), ricostruite in scala 1:32: i portici di Bologna, il lungarno di Firenze, le salite di Assisi. Il comando che conta è uno, il gas. È gratis e si apre [nel browser](/gioca/). Le app per Android e Meta Quest 3 sono in arrivo.

## In arrivo e introvabili

**GTItaly** vuole riprodurre tutta l’Italia in scala reale. È un progetto indipendente ancora in sviluppo e, a dicembre 2026, non ha una data ufficiale di uscita.

**Forza Horizon 2**, ambientato tra il sud della Francia e il nord Italia, non è più in vendita in digitale dal 2018. Si trova solo usato, su disco.

## Quale scegliere

- **Vuoi rilassarti**: Euro Truck Simulator 2.
- **Ti piacciono le storie**: Wheels of Aurelia.
- **Cerchi una sfida di guida**: art of rally o Assetto Corsa EVO.
- **Vuoi provare subito, senza installare**: Italy Slot Car.

Se ti interessano solo le piste elettriche, leggi [i migliori giochi di slot car](/it/articoli/migliori-giochi-slot-car/).

## Domande frequenti

### C’è un gioco di guida con tutta l’Italia?

Il più vicino è Euro Truck Simulator 2 con l’espansione Italia: 22 città, da Roma a Palermo, ma con distanze accorciate. Una mappa a grandezza reale è l’obiettivo di GTItaly, ancora in sviluppo.

### Quale gioco ambientato in Italia è gratis?

Italy Slot Car si gioca gratis nel browser, senza installare nulla. Gli altri giochi di questo elenco sono a pagamento.

### Forza Horizon 2 si può ancora comprare?

Non in digitale: è stato tolto dal negozio Xbox il 30 settembre 2018. Restano le copie su disco, usate.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'driving-games-set-in-italy',
        'titolo' => 'Driving games set in Italy: five you can play today',
        'titolo_seo' => 'Driving games set in Italy: 5 you can play today',
        'descrizione' => 'Five driving games set in Italy, from the Via Aurelia to the porticoes of Bologna: what they offer, what they cost and where to play. Plus one on the way.',
        'parola_chiave' => 'driving games set in Italy',
        'sommario' => 'Motorways, Sardinian gravel, historic circuits and city streets: where you can really drive in Italy, with facts from the official pages.',
        'immagine_alt' => 'Slot car among the porticoes of Bologna in the game Italy Slot Car',
        'corpo' => <<<'MD'
Driving games set in Italy are few, and no two are alike. We picked five you can play today. One of them is ours, so we are biased: for the others we repeat what their official pages say, as read in December 2026.

## At a glance

| Game | The Italy you get | Where | Price |
|---|---|---|---|
| Italy Slot Car | Twelve real cities at 1:32 scale | Browser | Free |
| Euro Truck Simulator 2: Italia | 22 cities by truck, down to Palermo | PC, Mac, Linux | $17.99, plus the base game |
| Wheels of Aurelia | The Via Aurelia in the Seventies | PC, Mac, Linux | $14.99 |
| art of rally | The gravel roads of Sardinia | PC, Mac, Linux | $24.99 |
| Assetto Corsa EVO | The Monza and Imola circuits | PC | $39.99 |

Prices are the full Steam prices in US dollars. They often drop during sales.

## The long way round: Euro Truck Simulator 2

The [Italia expansion](https://store.steampowered.com/app/558244/Euro_Truck_Simulator_2__Italia/) adds 11,500 kilometres of in-game roads and 22 cities to the truck simulator, including Rome, Naples and Palermo. You will find the marble quarries of Carrara and the steelworks of Taranto. The base game is required. The pace is that of a working trip, not a race.

## A road trip to listen to: Wheels of Aurelia

[Wheels of Aurelia](https://store.steampowered.com/app/508740) is a story told at the wheel. Lella follows the western coast along the Via Aurelia in the Seventies and talks to the people she meets. A run lasts about fifteen minutes, and there are sixteen endings. Choices count for more than driving.

## Gravel in Sardinia: art of rally

[art of rally](https://store.steampowered.com/app/550320) looks at the cars from above, in a clean and colourful style. Career mode has 91 stages in seven locations, and Sardinia is one of them. It looks like a toy, but the cars really slide and need patience.

## On the circuit: Assetto Corsa EVO

[Assetto Corsa EVO](https://store.steampowered.com/app/3058630/Assetto_Corsa_EVO/) is a simulator made by an Italian studio. Its circuits include Monza and Imola. It is in early access, so still being built, and it is at its best with a steering wheel.

## Cities in miniature: Italy Slot Car

In our game you drive a slot car on the real streets of [twelve Italian cities](/en/tracks/), rebuilt at 1:32 scale: the porticoes of Bologna, the riverside in Florence, the climbs of Assisi. The control that matters is the throttle. It is free and opens [in your browser](/gioca/). The Android and Meta Quest 3 apps are on the way.

## Coming up, and hard to find

**GTItaly** aims to recreate the whole of Italy at full scale. It is an independent project still in development and, as of December 2026, has no official release date.

**Forza Horizon 2**, set in southern France and northern Italy, has been off sale digitally since 2018. You can only find it second-hand on disc.

## Which one to pick

- **You want to unwind**: Euro Truck Simulator 2.
- **You like stories**: Wheels of Aurelia.
- **You want a driving challenge**: art of rally or Assetto Corsa EVO.
- **You want to start now, with nothing to install**: Italy Slot Car.

If slot cars are what you are after, read [the best slot car games](/en/articles/best-slot-car-games/).

## Frequently asked questions

### Is there a driving game with the whole of Italy?

The closest is Euro Truck Simulator 2 with the Italia expansion: 22 cities, from Rome to Palermo, with shortened distances. A full-size map is the goal of GTItaly, which is still in development.

### Which game set in Italy is free?

Italy Slot Car is free to play in your browser, with nothing to install. The other games on this list are paid.

### Can you still buy Forza Horizon 2?

Not digitally: it was removed from the Xbox store on 30 September 2018. Only second-hand discs remain.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'rennspiele-in-italien',
        'titolo' => 'Rennspiele und Fahrspiele in Italien: fünf zum Ausprobieren',
        'titolo_seo' => 'Rennspiele in Italien: 5 Fahrspiele zum Ausprobieren',
        'descrizione' => 'Fünf Fahr- und Rennspiele in Italien, von der Via Aurelia bis zu den Arkaden von Bologna: was sie bieten, was sie kosten und wo man sie spielt.',
        'parola_chiave' => 'Rennspiele in Italien',
        'sommario' => 'Autobahnen, sardischer Schotter, historische Rennstrecken und Altstadtgassen: Hier fährst du wirklich durch Italien. Mit Angaben von den offiziellen Seiten.',
        'immagine_alt' => 'Slotcar unter den Arkaden von Bologna im Spiel Italy Slot Car',
        'corpo' => <<<'MD'
Rennspiele in Italien gibt es nur wenige, und keines gleicht dem anderen. Wir haben fünf ausgesucht, die man heute spielen kann. Eines ist unseres, wir sind also parteiisch: Bei den anderen geben wir wieder, was auf den offiziellen Seiten steht, gelesen im Dezember 2026.

## Auf einen Blick

| Spiel | Welches Italien | Wo | Preis |
|---|---|---|---|
| Italy Slot Car | Zwölf echte Städte im Maßstab 1:32 | Browser | Kostenlos |
| Euro Truck Simulator 2: Italia | 22 Städte im Lkw, bis nach Palermo | PC, Mac, Linux | 17,99 $, plus Hauptspiel |
| Wheels of Aurelia | Die Via Aurelia in den Siebzigern | PC, Mac, Linux | 14,99 $ |
| art of rally | Sardiniens Schotterpisten | PC, Mac, Linux | 24,99 $ |
| Assetto Corsa EVO | Die Strecken von Monza und Imola | PC | 39,99 $ |

Die Preise sind die vollen Steam-Preise in US-Dollar. In Sale-Zeiten sind sie oft niedriger.

## Einmal quer durchs Land: Euro Truck Simulator 2

Die Erweiterung [Italia](https://store.steampowered.com/app/558244/Euro_Truck_Simulator_2__Italia/) bringt 11.500 Kilometer Straßen im Spiel und 22 Städte in den Lkw-Simulator, darunter Rom, Neapel und Palermo. Dazu kommen die Marmorbrüche von Carrara und das Stahlwerk von Tarent. Das Hauptspiel ist nötig. Das Tempo ist das einer Dienstfahrt, nicht das eines Rennens.

## Eine Fahrt zum Zuhören: Wheels of Aurelia

[Wheels of Aurelia](https://store.steampowered.com/app/508740) ist eine Geschichte am Steuer. Lella fährt in den Siebzigern auf der Via Aurelia die Westküste entlang und spricht mit den Menschen, die sie trifft. Ein Durchgang dauert etwa fünfzehn Minuten, es gibt sechzehn Enden. Entscheidungen zählen mehr als Fahrkunst.

## Schotter auf Sardinien: art of rally

[art of rally](https://store.steampowered.com/app/550320) zeigt die Autos von oben, in klarer, bunter Grafik. Die Karriere hat 91 Etappen an sieben Orten, einer davon ist Sardinien. Es sieht aus wie Spielzeug, aber die Autos rutschen wirklich und verlangen Geduld.

## Auf der Rennstrecke: Assetto Corsa EVO

[Assetto Corsa EVO](https://store.steampowered.com/app/3058630/Assetto_Corsa_EVO/) ist ein Simulator von einem italienischen Studio. Zu den Strecken gehören Monza und Imola. Er ist im Early Access, also noch in Arbeit, und macht mit einem Lenkrad am meisten Spaß.

## Städte in Miniatur: Italy Slot Car

In unserem Spiel fährst du ein Slotcar auf den echten Straßen von [zwölf italienischen Städten](/de/strecken/), nachgebaut im Maßstab 1:32: die Arkaden von Bologna, das Arno-Ufer in Florenz, die Steigungen von Assisi. Worauf es ankommt, ist das Gas. Das Spiel ist kostenlos und läuft [im Browser](/gioca/). Die Apps für Android und Meta Quest 3 kommen noch.

## Bald da, und kaum noch zu finden

**GTItaly** will ganz Italien in Originalgröße nachbauen. Es ist ein unabhängiges Projekt in Entwicklung und hat im Dezember 2026 noch keinen offiziellen Termin.

**Forza Horizon 2** spielt in Südfrankreich und Norditalien, ist digital aber seit 2018 nicht mehr erhältlich. Es gibt nur noch gebrauchte Discs.

## Welches passt zu dir

- **Du willst entspannen**: Euro Truck Simulator 2.
- **Du magst Geschichten**: Wheels of Aurelia.
- **Du suchst eine fahrerische Aufgabe**: art of rally oder Assetto Corsa EVO.
- **Du willst sofort los, ohne Installation**: Italy Slot Car.

Dich interessieren nur Autorennbahnen? Dann lies [die besten Slotcar-Spiele](/de/artikel/beste-slotcar-spiele/).

## Häufige Fragen

### Gibt es ein Fahrspiel mit ganz Italien?

Am nächsten kommt Euro Truck Simulator 2 mit der Erweiterung Italia: 22 Städte, von Rom bis Palermo, mit verkürzten Entfernungen. Eine Karte in Originalgröße ist das Ziel von GTItaly, das noch entwickelt wird.

### Welches Spiel in Italien ist kostenlos?

Italy Slot Car spielst du kostenlos im Browser, ohne Installation. Die anderen Spiele dieser Liste kosten Geld.

### Kann man Forza Horizon 2 noch kaufen?

Digital nicht mehr: Es wurde am 30. September 2018 aus dem Xbox-Store genommen. Übrig sind gebrauchte Discs.
MD,
    ];

    // ------------------------------------------------ senza magnete: lunedì 4/1
    $g = ['gruppo' => 'slot-car-senza-magnete', 'immagine' => '/assets/img/noto-strada-1600.webp', 'pubblicato_il' => '2027-01-04 08:00:00'];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'slot-car-senza-magnete',
        'titolo' => 'Slot car senza magnete: come guidarla e metterla a punto',
        'titolo_seo' => 'Slot car senza magnete: guida e messa a punto',
        'descrizione' => 'Togliere il magnete a una slot car cambia tutto: più lenta in curva, ma più viva. Cosa succede, come spostare i pesi, che gomme usare e come si guida.',
        'parola_chiave' => 'slot car senza magnete',
        'sommario' => 'Senza magnete l’auto è più lenta e molto più divertente. Ecco cosa cambia davvero, con i numeri di una prova, e come rimetterla in equilibrio.',
        'immagine_alt' => 'Slot car tra i palazzi di Noto nel gioco Italy Slot Car',
        'corpo' => <<<'MD'
Una slot car senza magnete è più lenta in curva, ma avvisa prima di uscire: la coda scivola e tu puoi ancora riprenderla. Per questo molti club corrono così. Togliere la calamita però non basta, poi l’auto va rimessa in equilibrio.

## Cosa fa il magnete

Sotto il telaio di molte auto c’è una piccola calamita che le attira verso le lamine d’acciaio della pista. Aggiunge aderenza senza aggiungere peso. L’effetto cala in fretta con la distanza, quindi anche mezzo millimetro in più si sente. Se la pista ha il nastro di rame al posto dell’acciaio, il magnete non serve a nulla.

Il difetto è che il limite arriva all’improvviso. L’auto resta incollata, poi vola via senza preavviso.

## Quanto si perde: una prova con i numeri

Un negozio inglese di modellismo ha fatto girare la stessa auto per due minuti su una pista corta e tortuosa, prima con il magnete e poi senza ([la prova, in inglese](https://blog.jadlamracingmodels.com/?p=4725)).

| Assetto | Giri in due minuti |
|---|---|
| Con il magnete | 26 |
| Senza magnete, gomme di serie | 20 |
| Senza magnete, gomme e pesi sistemati | 21 |

Circa un quinto dei giri in meno. Chi ha fatto la prova racconta però che, trovato il ritmo, la guida diventa più fluida e c’è più spazio per correggere le scivolate.

## Come si toglie

1. Stacca l’auto dalla pista e guarda se il magnete è fissato con una vite o incastrato.
2. Se è incastrato, piega con delicatezza il fondo finché un lato si libera. Non fare leva con un cacciavite: la plastica si crepa.
3. Conservalo: per tornare indietro basta rimetterlo.

## Come rimetterla in equilibrio

- **Gomme posteriori**: sono la cosa più importante. Pulite, tonde e morbide. Se l’auto saltella in rettilineo, spesso sono loro.
- **Se si ribalta**: aggiungi un po’ di peso al centro, il più in basso possibile.
- **Se va dritta o la guida esce dalla fessura**: aggiungi peso davanti, vicino alla guida.
- **Se la coda scappa troppo**: prima controlla le gomme, poi aggiungi un po’ di peso in basso ai lati, vicino all’asse posteriore.

Nella prova di prima l’auto finita pesava 93 grammi, con il 55% dietro e il 45% davanti. Sono bastati pochi grammi per volta. Fissa bene ogni peso: uno che si stacca può fare un corto circuito.

## Come si guida

Frena prima di quanto faresti di solito. Entra piano, lascia che l’auto si appoggi e riapri il gas in modo graduale. Una piccola scivolata va bene, una grande fa perdere tempo. Se è troppo nervosa, abbassa la potenza dell’alimentatore o del comando: è il modo più semplice per imparare.

La tecnica è la stessa che spieghiamo in [come guidare una slot car in curva](/it/articoli/come-guidare-slot-car-in-curva/). Se invece l’auto esce sempre, passa da [cause e rimedi](/it/articoli/slot-car-esce-di-pista-cause-rimedi/).

## Allenare la mano senza toccare l’auto

In [Italy Slot Car](/gioca/), nel browser, conta soprattutto il gas: se esageri la coda parte, se insisti sei fuori. È un buon posto per abituarsi a sentire il limite prima di smontare qualcosa. Per cominciare va bene [Noto](/it/piste/pista-slot-car-noto.html).

## Domande frequenti

### È meglio correre con o senza magnete?

Con il magnete si va più forte e si comincia più facilmente. Senza si guida di più e gli errori si vedono arrivare. Per i bambini conviene partire con il magnete.

### Togliere il magnete rovina la slot car?

No, se non si forza la plastica. Il magnete si può rimettere quando vuoi.

### Quanto peso bisogna aggiungere?

Pochi grammi per volta, provando a ogni aggiunta. Non c’è un valore giusto per tutte: dipende da auto, gomme e pista.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'slot-car-racing-without-magnets',
        'titolo' => 'Slot car racing without magnets: how to drive and tune',
        'titolo_seo' => 'Slot car racing without magnets: driving and tuning',
        'descrizione' => 'Taking the magnet out of a slot car changes everything: slower in corners, but alive. What happens, where to put weight, which tyres and how to drive it.',
        'parola_chiave' => 'slot car without magnets',
        'sommario' => 'Without a magnet the car is slower and a lot more fun. Here is what really changes, with figures from a test, and how to get the balance back.',
        'immagine_alt' => 'Slot car among the palaces of Noto in the game Italy Slot Car',
        'corpo' => <<<'MD'
A slot car without magnets is slower through corners, but it warns you before it leaves: the tail slides and you can still catch it. That is why many clubs race this way. Removing the magnet is only half the job, though. The car then needs its balance back.

## What the magnet does

Under many cars sits a small magnet that pulls them towards the steel rails of the track. It adds grip without adding weight. The pull drops quickly with distance, so even half a millimetre makes a difference. On a track with copper tape instead of steel, the magnet does nothing at all.

The drawback is that the limit comes out of nowhere. The car stays glued down, then flies off without a hint.

## What you lose: a test with figures

A British model shop ran the same car for two minutes on a short, twisty layout, first with the magnet and then without ([read the test](https://blog.jadlamracingmodels.com/?p=4725)).

| Set-up | Laps in two minutes |
|---|---|
| With the magnet | 26 |
| No magnet, standard tyres | 20 |
| No magnet, tyres and weight sorted | 21 |

That is about a fifth fewer laps. The tester also reports that, once you find a rhythm, driving becomes smoother and there is more room to catch a slide.

## How to take it out

1. Lift the car off the track and check whether the magnet is held by a screw or clipped in.
2. If it is clipped in, gently flex the underpan until one side comes free. Do not lever it with a screwdriver, the plastic cracks.
3. Keep it: going back is just a matter of putting it in again.

## How to get the balance back

- **Rear tyres**: the most important part. Clean, round and soft. If the car hops down the straight, they are often the reason.
- **It tips over**: add a little weight in the middle, as low as you can.
- **It runs straight on or the guide pops out**: add weight at the front, near the guide.
- **The tail steps out too much**: check the tyres first, then add a little weight low down at the sides, near the rear axle.

In the test above the finished car weighed 93 grams, with 55% at the rear and 45% at the front. A few grams at a time were enough. Fix every weight firmly, because a loose one can cause a short circuit.

## How to drive it

Brake earlier than you normally would. Go in slowly, let the car settle and bring the throttle back gradually. A small slide is fine, a big one costs time. If the car is too nervous, turn down the power at the supply or the controller: it is the easiest way to learn.

The technique is the one we describe in [how to drive a slot car through corners](/en/articles/how-to-drive-slot-car-through-corners/). If the car leaves the track every time, go through [causes and fixes](/en/articles/slot-car-keeps-coming-off-track/).

## Train your hand without touching the car

In [Italy Slot Car](/gioca/), in your browser, it is all about the throttle: overdo it and the tail steps out, keep going and you are off. It is a good place to get a feel for the limit before you take anything apart. [Noto](/en/tracks/noto-slot-car-track.html) is a good first track.

## Frequently asked questions

### Is it better to race with or without magnets?

With a magnet you go faster and it is easier to start. Without one you drive more, and you see mistakes coming. For children, start with the magnet.

### Does removing the magnet damage the slot car?

Not if you avoid forcing the plastic. You can put the magnet back whenever you like.

### How much weight should I add?

A few grams at a time, testing after each step. There is no single right figure: it depends on the car, the tyres and the track.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'slotcar-ohne-magnet-fahren',
        'titolo' => 'Slotcar ohne Magnet: richtig fahren und abstimmen',
        'titolo_seo' => 'Slotcar ohne Magnet: richtig fahren und abstimmen',
        'descrizione' => 'Ein Slotcar ohne Magnet ist in Kurven langsamer, aber lebendiger. Was sich ändert, wohin die Gewichte gehören, welche Reifen helfen und wie man fährt.',
        'parola_chiave' => 'Slotcar ohne Magnet',
        'sommario' => 'Ohne Magnet ist das Auto langsamer und macht viel mehr Spaß. Was sich wirklich ändert, mit Zahlen aus einem Test, und wie das Gleichgewicht zurückkommt.',
        'immagine_alt' => 'Slotcar zwischen den Palästen von Noto im Spiel Italy Slot Car',
        'corpo' => <<<'MD'
Ein Slotcar ohne Magnet ist in der Kurve langsamer, warnt aber vor dem Abflug: Das Heck rutscht, und du kannst es noch einfangen. Deshalb fahren viele Clubs so. Den Magneten herauszunehmen reicht allerdings nicht, danach muss das Auto neu abgestimmt werden.

## Was der Magnet macht

Unter vielen Autos sitzt ein kleiner Magnet, der sie zu den Stahlschienen der Bahn zieht. Er bringt Haftung ohne zusätzliches Gewicht. Die Kraft lässt mit dem Abstand schnell nach, schon ein halber Millimeter ist zu spüren. Liegt auf der Bahn Kupferband statt Stahl, bewirkt der Magnet gar nichts.

Der Nachteil: Die Grenze kommt aus dem Nichts. Das Auto klebt, und dann fliegt es ohne Vorwarnung ab.

## Was man verliert: ein Test mit Zahlen

Ein britischer Modellbauladen ließ dasselbe Auto zwei Minuten lang auf einer kurzen, kurvigen Bahn fahren, erst mit Magnet, dann ohne ([zum Test, auf Englisch](https://blog.jadlamracingmodels.com/?p=4725)).

| Abstimmung | Runden in zwei Minuten |
|---|---|
| Mit Magnet | 26 |
| Ohne Magnet, Serienreifen | 20 |
| Ohne Magnet, Reifen und Gewicht angepasst | 21 |

Das ist etwa ein Fünftel weniger. Der Tester berichtet aber auch, dass das Fahren flüssiger wird, sobald man den Rhythmus hat, und dass mehr Raum bleibt, um Rutscher abzufangen.

## So nimmst du ihn heraus

1. Nimm das Auto von der Bahn und sieh nach, ob der Magnet verschraubt oder eingeklemmt ist.
2. Ist er eingeklemmt, biege den Boden vorsichtig, bis eine Seite frei wird. Nicht mit dem Schraubendreher hebeln, sonst reißt der Kunststoff.
3. Heb ihn auf: Zurück geht es, indem du ihn wieder einsetzt.

## So kommt das Gleichgewicht zurück

- **Hinterreifen**: das Wichtigste. Sauber, rund und weich. Hüpft das Auto auf der Geraden, liegt es oft an ihnen.
- **Es kippt**: etwas Gewicht in die Mitte, so tief wie möglich.
- **Es schiebt geradeaus oder der Leitkiel springt heraus**: Gewicht nach vorn, nahe an den Leitkiel.
- **Das Heck bricht zu stark aus**: erst die Reifen prüfen, dann etwas Gewicht tief an den Seiten anbringen, nahe an der Hinterachse.

Im Test wog das fertige Auto 93 Gramm, 55 % hinten und 45 % vorn. Wenige Gramm auf einmal genügten. Befestige jedes Gewicht gut, denn ein loses kann einen Kurzschluss auslösen.

## So fährst du es

Brems früher als gewohnt. Fahr langsam hinein, lass das Auto zur Ruhe kommen und gib dann nach und nach Gas. Ein kleiner Rutscher ist in Ordnung, ein großer kostet Zeit. Ist das Auto zu nervös, senke die Leistung am Netzteil oder am Regler: So lernt man es am leichtesten.

Die Technik ist dieselbe wie in [Slotcar-Kurven richtig fahren](/de/artikel/slotcar-kurven-fahren/). Fliegt das Auto ständig ab, hilft [Ursachen und Abhilfe](/de/artikel/slotcar-fliegt-aus-der-bahn/).

## Das Gefühl üben, ohne zu schrauben

In [Italy Slot Car](/gioca/) kommt es im Browser vor allem auf das Gas an: Bei zu viel Tempo kommt das Heck, bei noch mehr bist du draußen. Ein guter Ort, um die Grenze kennenzulernen, bevor du etwas zerlegst. Für den Anfang eignet sich [Noto](/de/strecken/slotcar-strecke-noto.html).

## Häufige Fragen

### Ist es besser, mit oder ohne Magnet zu fahren?

Mit Magnet ist man schneller und lernt leichter. Ohne Magnet fährt man bewusster und sieht Fehler kommen. Kinder fangen am besten mit Magnet an.

### Schadet es dem Slotcar, den Magneten zu entfernen?

Nein, solange du den Kunststoff nicht mit Gewalt biegst. Du kannst den Magneten jederzeit wieder einsetzen.

### Wie viel Gewicht soll ich hinzufügen?

Wenige Gramm auf einmal und nach jedem Schritt testen. Einen Wert für alle gibt es nicht: Er hängt von Auto, Reifen und Bahn ab.
MD,
    ];

    $esiti = [];
    foreach ($lista as $a) {
        $esiti[] = Aggiorna::articolo($articoli, $a);
    }
    return implode('; ', $esiti);
};

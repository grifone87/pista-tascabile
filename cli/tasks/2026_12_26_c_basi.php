<?php
declare(strict_types=1);
/** Articoli di base: cos'è una slot car, le scale, i comandi da tastiera (it/en/de). */
return function (Database $db, Articoli $articoli): string {
    $quando = '2026-12-26 19:00:00';
    $lista = [];

    // ---------------------------------------------------------------- cos'è una slot car
    $g = ['gruppo' => 'cos-e-slot-car', 'immagine' => '/assets/img/mare-tv-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'cos-e-una-slot-car',
        'titolo' => 'Cos’è una slot car e come funziona una pista elettrica',
        'titolo_seo' => 'Cos’è una slot car: come funziona la pista elettrica',
        'descrizione' => 'Una slot car è un’auto in miniatura guidata da una fessura nella pista e mossa dalla corrente. Come funziona, perché esce in curva e come provarla nel browser.',
        'parola_chiave' => 'slot car',
        'sommario' => 'Una slot car è l’auto delle piste elettriche: corre in una fessura, prende corrente dalla pista e la comandi con un solo pulsante. Sembra un giocattolo, si guida come uno sport.',
        'immagine_alt' => 'Auto slot car in gara viste dalla telecamera a bordo pista',
        'corpo' => <<<'MD'
Una slot car è un’automobile in miniatura che corre su una pista elettrica. Il nome viene dall’inglese *slot*, fessura: sotto il muso l’auto ha una piccola guida che entra in un solco della pista e la tiene in corsia. In Italia la chiamiamo da sempre pista elettrica, o pista delle macchinine.

## Come funziona

Ai lati della fessura corrono due lamine di metallo. Portano corrente a bassa tensione. Sotto l’auto ci sono due spazzole che strisciano sulle lamine e alimentano un motorino elettrico.

Tu hai in mano un pulsante. Più lo premi, più corrente arriva al motore e più l’auto va forte. Quando lo lasci, la corrente si ferma e il motore fa da freno.

Tutto qui. Non c’è volante, perché la corsia la tiene la fessura.

## Perché allora è difficile

Perché la guida tiene l’auto in corsia solo fino a un certo punto. Se arrivi in curva troppo forte, la guida esce dal solco e l’auto vola via. Se riapri troppo presto, la coda scappa.

Guidare bene una slot car vuol dire sapere, curva per curva, quanto gas dare. È un gesto solo, ma fatto al momento giusto. Lo spieghiamo in [come guidare una slot car in curva](/it/articoli/come-guidare-slot-car-in-curva/).

## Le parti di una slot car

- **Guida**: il perno sotto il muso che entra nella fessura.
- **Spazzole**: i contatti che prendono corrente dalla pista.
- **Motore**: piccolo, elettrico, molto pronto.
- **Gomme posteriori**: da loro dipende quanta velocità tieni in curva.
- **Magnete**: su molte auto aiuta a restare in pista. Toglierlo rende la guida più difficile e più vera.

## Quanto è grande

La misura più diffusa è la scala 1:32: un’auto è lunga circa 15 centimetri. Esistono anche scale più grandi e più piccole, le trovi in [le scale delle slot car](/it/articoli/scale-slot-car-1-32-1-24-1-43/).

## Provarla senza montare una pista

[Pista Tascabile](/it/) è un gioco di slot car in scala 1:32 con la stessa logica: un solo comando, il gas. La differenza è che la pista non sta su un tavolo ma nelle strade vere di [Sestri Levante](/it/sestri-levante.html) e di Pisa. Si gioca [nel browser](/gioca/), gratis.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'what-is-a-slot-car',
        'titolo' => 'What is a slot car and how does a slot car track work?',
        'titolo_seo' => 'What is a slot car? How slot car tracks work',
        'descrizione' => 'A slot car is a model car guided by a groove in the track and powered through it. How it works, why it comes off in corners and how to try one in a browser.',
        'parola_chiave' => 'slot car',
        'sommario' => 'A slot car runs in a groove, takes its power from the track and is driven with a single trigger. It looks like a toy and drives like a sport.',
        'immagine_alt' => 'Slot cars racing seen from a trackside camera',
        'corpo' => <<<'MD'
A slot car is a model car that races on an electric track. The name comes from the slot: under its nose the car has a small guide that sits in a groove in the track and keeps it in its lane.

## How it works

Two metal rails run along the sides of the slot. They carry low-voltage current. Under the car, two braids rub on the rails and feed a small electric motor.

You hold a controller with a trigger. The more you squeeze, the more current reaches the motor and the faster the car goes. When you let go, the current stops and the motor acts as a brake.

That is all. There is no steering wheel, because the slot holds the lane.

## So why is it hard?

Because the guide only keeps the car in its lane up to a point. Arrive at a corner too fast and the guide pops out of the slot and the car flies off. Get back on the power too early and the tail slides.

Driving a slot car well means knowing, corner by corner, how much throttle to give. It is one movement, made at the right moment. We explain it in [how to drive a slot car through corners](/en/articles/how-to-drive-slot-car-through-corners/).

## The parts of a slot car

- **Guide**: the pin under the nose that sits in the slot.
- **Braids**: the contacts that pick up current from the track.
- **Motor**: small, electric and very responsive.
- **Rear tyres**: they decide how much speed you can carry through a corner.
- **Magnet**: on many cars it helps keep the car on the track. Taking it out makes driving harder and more real.

## How big is it?

The most common size is 1:32 scale: a car is about 15 centimetres long. There are larger and smaller scales too, covered in [slot car scales](/en/articles/slot-car-scales-1-32-1-24-1-43/).

## Trying one without building a track

[Pocket Track](/en/) is a 1:32 slot car game with the same logic: one control, the throttle. The difference is that the track is not on a table but in the real streets of [Sestri Levante](/en/sestri-levante.html) and Pisa. It plays [in your browser](/gioca/), free.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'was-ist-ein-slotcar',
        'titolo' => 'Was ist ein Slotcar und wie funktioniert eine Autorennbahn?',
        'titolo_seo' => 'Was ist ein Slotcar? So funktioniert die Autorennbahn',
        'descrizione' => 'Ein Slotcar ist ein Modellauto, das in einem Schlitz geführt und über die Bahn mit Strom versorgt wird. Wie es funktioniert und warum es in Kurven rausfliegt.',
        'parola_chiave' => 'Slotcar',
        'sommario' => 'Ein Slotcar fährt in einem Schlitz, holt sich den Strom aus der Bahn und wird mit einem einzigen Regler gefahren. Es sieht aus wie Spielzeug und fährt sich wie ein Sport.',
        'immagine_alt' => 'Slotcars im Rennen aus der Kamera am Streckenrand',
        'corpo' => <<<'MD'
Ein Slotcar ist ein Modellauto für die Autorennbahn. Der Name kommt vom englischen *slot*, Schlitz: Unter der Front sitzt ein kleiner Leitkiel, der in einer Rille der Bahn läuft und das Auto in der Spur hält.

## So funktioniert es

Links und rechts vom Schlitz verlaufen zwei Metallschienen. Sie führen Strom mit niedriger Spannung. Unter dem Auto schleifen zwei Kontakte auf den Schienen und versorgen einen kleinen Elektromotor.

In der Hand hältst du einen Handregler. Je weiter du drückst, desto mehr Strom erreicht den Motor und desto schneller fährt das Auto. Lässt du los, ist der Strom weg und der Motor bremst.

Das ist alles. Ein Lenkrad gibt es nicht, denn die Spur hält der Schlitz.

## Warum ist es dann schwierig?

Weil der Leitkiel das Auto nur bis zu einem gewissen Punkt in der Spur hält. Kommst du zu schnell in die Kurve, springt der Kiel aus dem Schlitz und das Auto fliegt ab. Gibst du zu früh wieder Gas, bricht das Heck aus.

Gut Slotcar fahren heißt, für jede Kurve zu wissen, wie viel Gas sie verträgt. Es ist eine einzige Bewegung, aber im richtigen Moment. Wie das geht, steht in [Slotcar fahren: Kurven meistern](/de/artikel/slotcar-kurven-fahren/).

## Die Teile eines Slotcars

- **Leitkiel**: der Zapfen unter der Front, der im Schlitz läuft.
- **Schleifer**: die Kontakte, die den Strom von der Bahn abnehmen.
- **Motor**: klein, elektrisch und sehr reaktionsschnell.
- **Hinterreifen**: Sie bestimmen, wie viel Tempo du durch die Kurve mitnimmst.
- **Magnet**: Bei vielen Autos hilft er, auf der Bahn zu bleiben. Ohne ihn wird das Fahren schwieriger und echter.

## Wie groß ist es?

Am verbreitetsten ist der Maßstab 1:32: Ein Auto ist etwa 15 Zentimeter lang. Es gibt auch größere und kleinere Maßstäbe, mehr dazu in [Slotcar-Maßstäbe](/de/artikel/slotcar-massstaebe-1-32-1-24-1-43/).

## Ausprobieren, ohne eine Bahn aufzubauen

[Taschenbahn](/de/) ist ein Slotcar-Spiel im Maßstab 1:32 mit derselben Logik: ein Regler, das Gas. Der Unterschied: Die Bahn steht nicht auf dem Tisch, sondern liegt in den echten Straßen von [Sestri Levante](/de/sestri-levante.html) und Pisa. Es läuft [im Browser](/gioca/), kostenlos.
MD,
    ];

    // ---------------------------------------------------------------- scale
    $g = ['gruppo' => 'scale-slot-car', 'immagine' => '/assets/img/mare-alto-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'scale-slot-car-1-32-1-24-1-43',
        'titolo' => 'Le scale delle slot car: 1:32, 1:24, 1:43 e H0 a confronto',
        'titolo_seo' => 'Scale slot car: 1:32, 1:24, 1:43 e H0 a confronto',
        'descrizione' => 'Quale scala scegliere per una pista elettrica? Dimensioni delle auto, spazio che serve e per chi è adatta ogni scala slot car: 1:24, 1:32, 1:43 e H0.',
        'parola_chiave' => 'scale slot car',
        'sommario' => 'Le scale delle slot car dicono quanto è piccola l’auto rispetto a quella vera, e quindi quanto spazio ti serve in casa. Ecco le quattro più diffuse, con misure e differenze.',
        'immagine_alt' => 'Una pista elettrica in scala 1:32 vista dall’alto, con case e strada sul mare',
        'corpo' => <<<'MD'
Le scale delle slot car indicano il rapporto tra il modello e l’auto vera. In scala 1:32, un centimetro del modello vale 32 centimetri nella realtà. Da questo numero dipendono le dimensioni dell’auto, la larghezza della pista e lo spazio che devi trovare in casa.

## Le quattro scale più diffuse

- **1:24**: la più grande. Un’auto è lunga circa 18-20 centimetri. Dettagli bellissimi, ma servono piste larghe e stanze dedicate. È la scala di molti club.
- **1:32**: la più diffusa. Un’auto misura circa 13-16 centimetri. È il compromesso migliore tra dettaglio, guida e spazio.
- **1:43**: più piccola, con auto di circa 10 centimetri. Entra in una cameretta ed è spesso la prima pista dei bambini.
- **H0**: la più piccola, con auto di 6-7 centimetri. Circuiti lunghi in pochissimo spazio, guida molto rapida.

## Quanto spazio serve

Conta soprattutto il raggio delle curve. Più l’auto è grande, più la curva deve essere larga perché si guidi bene.

In 1:32 un rettilineo tipico è lungo circa 35 centimetri e una pista a due corsie è larga circa 20. Un circuito divertente occupa facilmente un tavolo da tre metri per uno e mezzo. In 1:24 serve quasi il doppio. In 1:43 e H0 basta il pavimento di una stanza piccola.

## Come cambia la guida

Le auto grandi sono più pesanti e più stabili: perdonano di più e si vedono lavorare. Le piccole sono nervose e veloci in proporzione, e gli errori arrivano prima.

La regola però è la stessa in tutte le scale: [in curva si dosa il gas](/it/articoli/come-guidare-slot-car-in-curva/). Chi impara su una scala porta l’abitudine sulle altre.

## Perché abbiamo scelto la 1:32

[Pista Tascabile](/it/) è in scala 1:32 vera. È la scala che la maggior parte delle persone ha conosciuto da piccola, e ha un vantaggio: in 1:32 una persona è alta cinque centimetri e mezzo e una strada di paese diventa una pista della larghezza giusta.

Per questo abbiamo potuto mettere le corsie nelle vie vere di [Sestri Levante](/it/sestri-levante.html): 897 metri di strada diventano 28 metri di pista. Su un tavolo non ci starebbero. In un gioco sì.

Se vuoi partire dalle basi, leggi [cos’è una slot car](/it/articoli/cos-e-una-slot-car/). Se vuoi guidare subito, [apri il gioco nel browser](/gioca/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'slot-car-scales-1-32-1-24-1-43',
        'titolo' => 'Slot car scales compared: 1:32, 1:24, 1:43 and HO',
        'titolo_seo' => 'Slot car scales compared: 1:32, 1:24, 1:43 and HO',
        'descrizione' => 'Which slot car scale should you choose? Car sizes, the space you need and who each scale suits: 1:24, 1:32, 1:43 and HO side by side.',
        'parola_chiave' => 'slot car scales',
        'sommario' => 'Slot car scales tell you how small the car is compared with the real one, and so how much room you need at home. Here are the four most common, with sizes and differences.',
        'immagine_alt' => 'A 1:32 scale slot car track seen from above, with houses and a road by the sea',
        'corpo' => <<<'MD'
Slot car scales give the ratio between the model and the real car. At 1:32 scale, one centimetre on the model is 32 centimetres in real life. That number decides the size of the car, the width of the track and the space you have to find at home.

## The four most common scales

- **1:24**: the largest. A car is about 18 to 20 centimetres long. Beautiful detail, but it needs wide tracks and a dedicated room. It is the scale of many clubs.
- **1:32**: the most common. A car is about 13 to 16 centimetres. The best balance of detail, driving and space.
- **1:43**: smaller, with cars of about 10 centimetres. It fits in a bedroom and is often a child’s first set.
- **HO**: the smallest, with cars of 6 to 7 centimetres. Long circuits in very little space, very quick driving.

## How much space you need

What matters most is the radius of the corners. The bigger the car, the wider the corner has to be for it to drive well.

At 1:32 a typical straight is about 35 centimetres long and a two-lane track is about 20 wide. A fun circuit easily fills a table of three metres by one and a half. At 1:24 you need almost twice that. At 1:43 and HO the floor of a small room is enough.

## How the driving changes

Big cars are heavier and more stable: they forgive more and you can watch them work. Small ones are nervous and fast for their size, and mistakes come sooner.

The rule is the same at every scale, though: [you feed the throttle through corners](/en/articles/how-to-drive-slot-car-through-corners/). What you learn on one scale carries over to the others.

## Why we chose 1:32

[Pocket Track](/en/) is true 1:32 scale. It is the scale most people met as children, and it has one advantage: at 1:32 a person is five and a half centimetres tall and a village street becomes a track of the right width.

That is how we could put the lanes in the real streets of [Sestri Levante](/en/sestri-levante.html): 897 metres of road become 28 metres of track. That would never fit on a table. In a game it does.

To start from the basics, read [what is a slot car](/en/articles/what-is-a-slot-car/). To drive right now, [open the game in your browser](/gioca/).
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'slotcar-massstaebe-1-32-1-24-1-43',
        'titolo' => 'Slotcar-Maßstäbe im Vergleich: 1:32, 1:24, 1:43 und H0',
        'titolo_seo' => 'Slotcar-Maßstäbe im Vergleich: 1:32, 1:24, 1:43, H0',
        'descrizione' => 'Welcher Maßstab passt zur eigenen Autorennbahn? Größe der Autos, Platzbedarf und für wen sich 1:24, 1:32, 1:43 und H0 eignen, im direkten Vergleich.',
        'parola_chiave' => 'Slotcar-Maßstäbe',
        'sommario' => 'Slotcar-Maßstäbe sagen, wie klein das Auto im Vergleich zum Original ist, und damit, wie viel Platz du zu Hause brauchst. Die vier gängigsten mit Maßen und Unterschieden.',
        'immagine_alt' => 'Eine Autorennbahn im Maßstab 1:32 von oben, mit Häusern und Straße am Meer',
        'corpo' => <<<'MD'
Slotcar-Maßstäbe geben das Verhältnis zwischen Modell und echtem Auto an. Im Maßstab 1:32 entspricht ein Zentimeter am Modell 32 Zentimetern in Wirklichkeit. Von dieser Zahl hängen die Größe des Autos, die Breite der Bahn und der Platz ab, den du zu Hause brauchst.

## Die vier gängigsten Maßstäbe

- **1:24**: der größte. Ein Auto ist etwa 18 bis 20 Zentimeter lang. Wunderschöne Details, aber breite Bahnen und ein eigener Raum sind nötig. Der Maßstab vieler Clubs.
- **1:32**: der verbreitetste. Ein Auto misst etwa 13 bis 16 Zentimeter. Der beste Kompromiss aus Detail, Fahrgefühl und Platz.
- **1:43**: kleiner, mit Autos von etwa 10 Zentimetern. Passt ins Kinderzimmer und ist oft die erste Bahn.
- **H0**: der kleinste, mit Autos von 6 bis 7 Zentimetern. Lange Kurse auf sehr wenig Fläche, sehr flinkes Fahren.

## Wie viel Platz du brauchst

Entscheidend ist vor allem der Kurvenradius. Je größer das Auto, desto weiter muss die Kurve sein, damit es sich gut fährt.

In 1:32 ist eine typische Gerade etwa 35 Zentimeter lang und eine zweispurige Bahn etwa 20 breit. Ein unterhaltsamer Kurs füllt leicht einen Tisch von drei mal anderthalb Metern. In 1:24 brauchst du fast das Doppelte. Für 1:43 und H0 reicht der Boden eines kleinen Zimmers.

## Wie sich das Fahren ändert

Große Autos sind schwerer und stabiler: Sie verzeihen mehr, und man sieht sie arbeiten. Kleine sind nervös und für ihre Größe schnell, Fehler kommen früher.

Die Regel bleibt in jedem Maßstab gleich: [In der Kurve wird das Gas dosiert](/de/artikel/slotcar-kurven-fahren/). Was du in einem Maßstab lernst, nimmst du in die anderen mit.

## Warum wir 1:32 gewählt haben

[Taschenbahn](/de/) ist im echten Maßstab 1:32 gebaut. Es ist der Maßstab, den die meisten aus der Kindheit kennen, und er hat einen Vorteil: In 1:32 ist ein Mensch fünfeinhalb Zentimeter groß, und eine Dorfstraße wird zu einer Bahn in der richtigen Breite.

So konnten wir die Spuren in die echten Straßen von [Sestri Levante](/de/sestri-levante.html) legen: Aus 897 Metern Straße werden 28 Meter Bahn. Auf einen Tisch passt das nicht. In ein Spiel schon.

Für die Grundlagen lies [Was ist ein Slotcar](/de/artikel/was-ist-ein-slotcar/). Zum Losfahren [öffne das Spiel im Browser](/gioca/).
MD,
    ];

    // ---------------------------------------------------------------- comandi
    $g = ['gruppo' => 'comandi-tastiera', 'immagine' => '/assets/img/mare-abitacolo-1600.webp', 'pubblicato_il' => $quando];
    $lista[] = $g + [
        'lingua' => 'it', 'slug' => 'comandi-tastiera-pista-tascabile',
        'titolo' => 'I comandi di Pista Tascabile: tastiera, viste e aiuti alla guida',
        'titolo_seo' => 'Comandi di Pista Tascabile: tastiera, viste e aiuti',
        'descrizione' => 'I comandi di Pista Tascabile nel browser: W gas, S freno, A e D controsterzo, C corsia, Spazio rimette in pista, V cambia vista. E gli aiuti per chi inizia.',
        'parola_chiave' => 'comandi di Pista Tascabile',
        'sommario' => 'I comandi di Pista Tascabile si imparano in un minuto: sei tasti in tutto. Qui trovi a cosa serve ciascuno, quali viste puoi usare e quali aiuti accendere per i primi giri.',
        'immagine_alt' => 'La pista vista dall’abitacolo dell’auto, con i comandi a schermo',
        'corpo' => <<<'MD'
I comandi di Pista Tascabile sono pochi, come su una pista elettrica vera: lì hai un pulsante solo. Nel browser, sulla tastiera, diventano sei tasti. Li trovi sempre scritti in basso sullo schermo durante la gara.

## I sei tasti

- **W: gas.** Tienilo premuto e la corrente sale poco alla volta. Un colpetto dà poco gas, una pressione lunga lo dà tutto.
- **S: freno.** Per fermare l’auto più in fretta di quanto faccia da sola.
- **A e D: controsterzo.** Servono solo quando la coda scappa, per tenere la derapata.
- **C: corsia.** Cambia corsia nei punti della pista dove è possibile.
- **Spazio: rimetti in pista.** Dopo un’uscita riporta l’auto sulla corsia.
- **V: vista.** Passa da una telecamera all’altra.

## Il gas è tutto

Su sei tasti, uno conta più degli altri cinque messi insieme. Il tempo sul giro si fa con il W: quanto lo tieni, quando lo lasci, quando lo riprendi. Gli altri servono a rimediare.

Se è la prima volta, leggi [come guidare una slot car in curva](/it/articoli/come-guidare-slot-car-in-curva/): in tre minuti hai la regola che serve.

## Le viste

La gara comincia sempre dalla vista che mostra tutta la pista dall’alto, così capisci subito com’è fatta. Con V puoi passare alle altre: la telecamera che segue l’auto, quella in stile televisivo a bordo pista e l’abitacolo.

Dall’alto si impara il tracciato. Da vicino ci si diverte di più. Molti fanno le prove dall’alto e la gara da vicino.

## Gli aiuti per chi comincia

- **Aiuto frenata**: una striscia verde, gialla e rossa sulla corsia ti dice dove alzare il gas. Quando non ti serve più, spegnila.
- **Aiuto gas**: con la tastiera taglia un po’ di corrente quando stai esagerando. Ha più livelli, e si può togliere.
- **Scuola piloti**: prove brevi, una cosa alla volta, con le medaglie.

## Derapata e NOS

A e D aprono la parte più spettacolare del gioco. Tenere una derapata carica il NOS, una spinta da spendere subito. Come e quando conviene lo trovi in [NOS dalla derapata](/it/articoli/nos-derapata-come-funziona/).

## Su telefono e visore

Per ora il gioco è online nel browser, su computer. Le app per telefoni Android e per Meta Quest 3 sono in arrivo: lì il gas sarà sotto il pollice o sul grilletto del controller.

[Apri il gioco](/gioca/) e prova: i tasti restano scritti sullo schermo.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'en', 'slug' => 'pocket-track-controls-keyboard',
        'titolo' => 'Pocket Track controls: keyboard, camera views and driving aids',
        'titolo_seo' => 'Pocket Track controls: keyboard, views and aids',
        'descrizione' => 'All the Pocket Track controls in the browser: W throttle, S brake, A and D counter-steer, C lane, Space resets the car, V changes view. Plus aids for beginners.',
        'parola_chiave' => 'Pocket Track controls',
        'sommario' => 'The Pocket Track controls take a minute to learn: six keys in all. Here is what each one does, which camera views you can use and which aids to switch on for your first laps.',
        'immagine_alt' => 'The track seen from the car’s cockpit, with the controls on screen',
        'corpo' => <<<'MD'
The Pocket Track controls are few, just as on a real slot car track, where you have a single trigger. In the browser, on a keyboard, that becomes six keys. They stay written at the bottom of the screen during the race.

## The six keys

- **W: throttle.** Hold it and the power builds gradually. A tap gives a little, a long press gives it all.
- **S: brake.** To stop the car faster than it would by itself.
- **A and D: counter-steer.** Only needed when the tail steps out, to hold the slide.
- **C: lane.** Changes lane at the points of the track where that is possible.
- **Space: back on track.** After a crash it puts the car back in its lane.
- **V: view.** Switches from one camera to the next.

## The throttle is everything

Of the six keys, one matters more than the other five together. Lap time is made with W: how long you hold it, when you lift, when you get back on it. The rest is for recovering.

If this is your first time, read [how to drive a slot car through corners](/en/articles/how-to-drive-slot-car-through-corners/): three minutes and you have the rule you need.

## The views

A race always starts from the view that shows the whole track from above, so you see its shape at once. With V you can move to the others: the camera that follows the car, the TV-style trackside camera and the cockpit.

From above you learn the layout. Up close it is more fun. Many people practise from above and race up close.

## Aids for beginners

- **Braking aid**: a green, yellow and red strip on the lane tells you where to lift. Switch it off once you no longer need it.
- **Throttle help**: on a keyboard it trims a little power when you are overdoing it. It has several levels and can be turned off.
- **Driving school**: short tests, one thing at a time, with medals.

## Slides and NOS

A and D open up the most spectacular part of the game. Holding a slide charges the NOS, a push you spend right away. How and when it pays off is in [drift-charged NOS](/en/articles/drift-nos-how-it-works/).

## On phone and headset

For now the game is online in the browser, on a computer. Apps for Android phones and Meta Quest 3 are coming: there the throttle will be under your thumb or on the controller trigger.

[Open the game](/gioca/) and try: the keys stay written on the screen.
MD,
    ];
    $lista[] = $g + [
        'lingua' => 'de', 'slug' => 'taschenbahn-steuerung-tastatur',
        'titolo' => 'Die Steuerung von Taschenbahn: Tastatur, Kameras und Fahrhilfen',
        'titolo_seo' => 'Taschenbahn Steuerung: Tastatur, Kameras, Fahrhilfen',
        'descrizione' => 'Die Steuerung von Taschenbahn im Browser: W Gas, S Bremse, A und D gegenlenken, C Spur, Leertaste setzt zurück, V wechselt die Kamera. Plus Fahrhilfen.',
        'parola_chiave' => 'Steuerung von Taschenbahn',
        'sommario' => 'Die Steuerung von Taschenbahn lernst du in einer Minute: sechs Tasten insgesamt. Hier steht, was jede macht, welche Kameras es gibt und welche Hilfen sich für die ersten Runden lohnen.',
        'immagine_alt' => 'Die Bahn aus dem Cockpit des Autos, mit der Steuerung auf dem Bildschirm',
        'corpo' => <<<'MD'
Die Steuerung von Taschenbahn ist knapp gehalten, wie auf einer echten Autorennbahn, wo du nur einen Regler hast. Im Browser, an der Tastatur, werden daraus sechs Tasten. Sie stehen während des Rennens immer unten auf dem Bildschirm.

## Die sechs Tasten

- **W: Gas.** Halte die Taste, und der Strom baut sich allmählich auf. Ein kurzer Druck gibt wenig, ein langer alles.
- **S: Bremse.** Bringt das Auto schneller zum Stehen, als es das von allein täte.
- **A und D: gegenlenken.** Nur nötig, wenn das Heck ausbricht, um den Drift zu halten.
- **C: Spur.** Wechselt die Spur an den Stellen der Bahn, an denen das geht.
- **Leertaste: zurück auf die Bahn.** Setzt das Auto nach einem Abflug wieder in die Spur.
- **V: Kamera.** Schaltet von einer Ansicht zur nächsten.

## Das Gas ist alles

Von den sechs Tasten zählt eine mehr als die anderen fünf zusammen. Die Rundenzeit entsteht mit W: wie lange du hältst, wann du lupfst, wann du wieder Gas gibst. Der Rest dient zum Retten.

Wenn es dein erstes Mal ist, lies [Slotcar fahren: Kurven meistern](/de/artikel/slotcar-kurven-fahren/): In drei Minuten hast du die Regel, die du brauchst.

## Die Kameras

Ein Rennen beginnt immer in der Ansicht, die die ganze Bahn von oben zeigt, so erkennst du sofort ihre Form. Mit V wechselst du zu den anderen: zur Kamera, die dem Auto folgt, zur TV-Kamera am Streckenrand und ins Cockpit.

Von oben lernst du die Strecke. Aus der Nähe macht es mehr Spaß. Viele trainieren von oben und fahren das Rennen aus der Nähe.

## Hilfen für Einsteiger

- **Bremshilfe**: Ein grüner, gelber und roter Streifen auf der Spur zeigt, wo du vom Gas gehst. Schalte sie ab, sobald du sie nicht mehr brauchst.
- **Gashilfe**: An der Tastatur nimmt sie etwas Strom weg, wenn du übertreibst. Sie hat mehrere Stufen und lässt sich ausschalten.
- **Fahrschule**: kurze Prüfungen, eine Sache nach der anderen, mit Medaillen.

## Drift und NOS

A und D öffnen den spektakulärsten Teil des Spiels. Ein gehaltener Drift lädt das NOS, einen Schub, den du sofort einsetzt. Wie und wann sich das lohnt, steht in [NOS aus dem Drift](/de/artikel/nos-drift-so-funktioniert-es/).

## Auf Handy und Brille

Im Moment ist das Spiel im Browser online, am Computer. Apps für Android-Handys und Meta Quest 3 folgen: Dort liegt das Gas unter dem Daumen oder am Abzug des Controllers.

[Öffne das Spiel](/gioca/) und probiere es aus: Die Tasten stehen auf dem Bildschirm.
MD,
    ];

    $esiti = [];
    foreach ($lista as $a) {
        $esiti[] = Aggiorna::articolo($articoli, $a);
    }
    return implode('; ', $esiti);
};

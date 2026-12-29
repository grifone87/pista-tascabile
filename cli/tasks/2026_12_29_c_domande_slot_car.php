<?php
declare(strict_types=1);

/** 29/12/2026: sezione "Domande frequenti" in fondo a "Cos'è una slot car" (it/en/de), con i dati strutturati FAQPage. */
return function (Database $db, Articoli $articoli): string {
    $testi = [
        ['it', 'cos-e-una-slot-car', '## Domande frequenti', <<<'MD'
## Domande frequenti

### Che differenza c’è tra una slot car e una macchinina telecomandata?

La slot car corre in una fessura della pista e prende la corrente da lì: tu decidi solo la velocità. L’auto telecomandata ha la batteria a bordo, si muove dove vuoi e la sterzi tu.

### Quanto è grande una slot car?

Nella scala più diffusa, la 1:32, è lunga circa 15 centimetri. Esistono anche scale più grandi, come la 1:24, e più piccole, come la 1:43.

### Perché una slot car esce di pista?

Quasi sempre perché entra in curva troppo forte: la guida esce dalla fessura e l’auto vola via. Si rimedia lasciando il gas prima della curva e riaprendo quando l’auto è di nuovo dritta.

### Si può provare una slot car senza comprare una pista?

Sì. Italy Slot Car è un gioco gratuito che si apre [nel browser](/gioca/): un solo comando, il gas, e piste ricavate dalle strade vere di dodici città italiane.
MD],
        ['en', 'what-is-a-slot-car', '## Frequently asked questions', <<<'MD'
## Frequently asked questions

### What is the difference between a slot car and an RC car?

A slot car runs in a groove in the track and takes its power from it, so you only control the speed. A radio-controlled car carries its own battery, goes wherever you like and you do the steering.

### How big is a slot car?

At 1:32, the most common scale, a slot car is about 15 centimetres (6 inches) long. There are larger scales, such as 1:24, and smaller ones, such as 1:43.

### Why does a slot car come off the track?

Almost always because it enters a corner too fast: the guide pops out of the slot and the car flies off. The cure is to lift before the corner and get back on the power once the car is straight again.

### Can I try slot car racing without buying a track?

Yes. Italy Slot Car is a free game that opens [in your browser](/gioca/): one control, the throttle, and tracks taken from the real streets of twelve Italian cities.
MD],
        ['de', 'was-ist-ein-slotcar', '## Häufige Fragen', <<<'MD'
## Häufige Fragen

### Was ist der Unterschied zwischen einem Slotcar und einem ferngesteuerten Auto?

Ein Slotcar fährt in einem Schlitz der Bahn und bekommt von dort seinen Strom: Du bestimmst nur das Tempo. Ein ferngesteuertes Auto hat seinen Akku an Bord, fährt überall hin, und du lenkst selbst.

### Wie groß ist ein Slotcar?

Im verbreitetsten Maßstab 1:32 ist es etwa 15 Zentimeter lang. Es gibt auch größere Maßstäbe wie 1:24 und kleinere wie 1:43.

### Warum fliegt ein Slotcar aus der Bahn?

Fast immer, weil es zu schnell in die Kurve fährt: Der Leitkiel springt aus dem Schlitz und das Auto fliegt ab. Abhilfe: vor der Kurve vom Gas gehen und erst wieder beschleunigen, wenn das Auto gerade steht.

### Kann man Slotcars ausprobieren, ohne eine Bahn zu kaufen?

Ja. Italy Slot Car ist ein kostenloses Spiel, das [im Browser](/gioca/) startet: ein einziger Regler, das Gas, und Strecken nach den echten Straßen von zwölf italienischen Städten.
MD],
    ];
    $n = 0;
    foreach ($testi as [$lg, $slug, $titolo, $blocco]) {
        $n += $db->esegui("UPDATE articoli SET corpo = CONCAT(TRIM(TRAILING '\n' FROM corpo), :b), aggiornato_il = :q WHERE lingua = :l AND slug = :s AND corpo NOT LIKE :c",
            ['b' => "\n\n" . $blocco, 'q' => date('Y-m-d H:i:s'), 'l' => $lg, 's' => $slug, 'c' => '%' . $titolo . '%'])->rowCount();
    }
    return "domande frequenti: $n articoli";
};

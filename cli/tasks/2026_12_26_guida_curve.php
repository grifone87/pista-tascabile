<?php
declare(strict_types=1);
/**
 * Primo articolo: come si guida in curva, nelle tre lingue (stesso gruppo = hreflang).
 * I task girano una volta sola: per correggere un articolo gia' pubblicato si usa
 * l'area riservata oppure un task nuovo.
 */
return function (Database $db, Articoli $articoli): string {
    $comune = ['gruppo' => 'guida-curve', 'immagine' => '/assets/img/sestri-tv-1600.webp', 'pubblicato_il' => '2026-12-26 12:00:00'];
    $esiti = [];

    $esiti[] = Aggiorna::articolo($articoli, $comune + [
        'lingua' => 'it',
        'slug' => 'come-guidare-slot-car-in-curva',
        'titolo' => 'Come guidare una slot car in curva senza uscire di pista',
        'titolo_seo' => 'Come guidare una slot car in curva senza uscire',
        'descrizione' => 'Su una pista elettrica 1:32 si vince dosando il gas in curva. Quando frenare, quando riaprire e come tenere la derapata in Pista Tascabile.',
        'parola_chiave' => 'slot car in curva',
        'sommario' => 'Su una pista elettrica non c’è il volante: c’è solo il gas. Per questo ogni curva è una scelta, e chi la sbaglia finisce fuori. Ecco come si guida una slot car in curva, con gli esempi di Pista Tascabile.',
        'immagine_alt' => 'Due auto in gara sulle vie di Sestri Levante viste dalla telecamera TV',
        'corpo' => <<<'MD'
Guidare una slot car in curva vuol dire fare una cosa sola, ma farla bene: dosare il gas. L’auto segue la corsia da sola, quindi non devi sterzare. Devi decidere quanta corrente darle, e quando. Troppa, e la coda parte e l’auto esce. Troppo poca, e l’avversario ti passa.

In [Pista Tascabile](/it/) le auto sono in scala 1:32 e si comportano come quelle di una pista elettrica vera. Quello che impari qui vale anche sul tavolo di casa.

## Perché una slot car esce in curva

Un’auto slot è leggera e ha un motore molto pronto. In rettilineo puoi tenere il gas tutto aperto. In curva la forza che la spinge verso l’esterno cresce in fretta con la velocità: basta poco in più e le gomme non tengono.

Ci sono due modi di uscire. Il primo è entrare troppo forte: l’auto va dritta e lascia la corsia. Il secondo è riaprire il gas troppo presto a metà curva: la coda scappa e l’auto si gira.

## Frena prima, non dentro

La regola più utile è anche la più semplice: rallenta prima della curva, quando l’auto è ancora dritta.

- Sul rettilineo tieni il gas aperto fino al punto di frenata.
- Alza il gas un attimo prima dell’ingresso. Le slot car frenano da sole quando togli corrente.
- Entra con un filo di gas, quanto basta per tenere l’auto in tensione.

Se alzi il gas quando sei già in curva, è tardi. L’auto ha già troppa velocità.

## Riapri piano, poi tutto

A metà curva comincia a riaprire, poco alla volta. Quando vedi l’uscita e l’auto si raddrizza, dai tutto. Il tempo sul giro si fa qui: chi esce più forte è più veloce per tutto il rettilineo che segue.

Dal computer il gas è il tasto W, che sale in modo progressivo. S frena e la barra spaziatrice rimette l’auto in pista dopo un’uscita. Sul telefono c’è un comando del gas sotto il pollice.

## La derapata: bella, ma costa

Quando la coda parte puoi tenerla con il controsterzo, con i tasti A e D. Una derapata tenuta bene è spettacolare e ti salva da un’uscita. Però costa tempo: il giro pulito resta quasi sempre il più veloce.

Dalla versione 46 la derapata serve anche a un’altra cosa. Carica il NOS, una spinta in più da spendere subito. Usata all’uscita di una curva lenta fa guadagnare. Usata nel posto sbagliato ti porta fuori.

## Ogni curva è diversa

Le curve larghe si fanno quasi in pieno. I tornanti stretti vogliono pazienza. Sulle strade di [Sestri Levante](/it/sestri-levante.html) trovi tutte e due: il lungomare veloce e le vie strette del centro, ricostruite sulle misure vere del paese.

Tre consigli per imparare una pista nuova:

1. Fai i primi giri piano, senza mai uscire.
2. Alza il ritmo una curva alla volta.
3. Quando esci, ricorda dove: la prossima volta alza il gas un metro prima.

## Prova subito

Il modo migliore per capire è provare. [Pista Tascabile si gioca nel browser](/gioca/), gratis e senza installare niente. Se hai un dubbio su comandi e dispositivi, guarda le [domande frequenti](/it/index.html#domande).
MD,
    ]);

    $esiti[] = Aggiorna::articolo($articoli, $comune + [
        'lingua' => 'en',
        'slug' => 'how-to-drive-slot-car-through-corners',
        'titolo' => 'How to drive a slot car through corners without crashing',
        'titolo_seo' => 'How to drive a slot car through corners cleanly',
        'descrizione' => 'On a 1:32 slot car track you win by feeding the throttle through corners. When to lift, when to get back on it and how to hold a slide in Pocket Track.',
        'parola_chiave' => 'slot car through corners',
        'sommario' => 'A slot car track has no steering wheel, only a throttle. That makes every corner a decision, and a wrong one puts you off the track. Here is how to drive a slot car through corners, with examples from Pocket Track.',
        'immagine_alt' => 'Two cars racing on the streets of Sestri Levante seen from the TV camera',
        'corpo' => <<<'MD'
Driving a slot car through corners comes down to one thing done well: feeding the throttle. The car follows its lane by itself, so there is no steering. You decide how much power it gets, and when. Too much and the tail steps out and the car leaves the track. Too little and your rival drives past.

In [Pocket Track](/en/) the cars are 1:32 scale and behave like the ones on a real slot car set. What you learn here works on the table at home too.

## Why a slot car comes off in a corner

A slot car is light and its motor reacts instantly. On a straight you can hold the throttle wide open. In a corner the force pushing the car outwards grows quickly with speed: a little too much and the tyres let go.

There are two ways to come off. The first is going in too fast: the car runs straight on and leaves its lane. The second is getting back on the power too early mid-corner: the tail slides and the car spins.

## Slow down before the corner, not in it

The most useful rule is also the simplest: lose speed before the corner, while the car is still straight.

- On the straight, keep the throttle open up to your braking point.
- Lift just before turn-in. Slot cars brake by themselves when the power is cut.
- Enter with a touch of throttle, just enough to keep the car settled.

If you lift when you are already in the corner, it is too late. The car is carrying too much speed.

## Back on the power gently, then all of it

From mid-corner start feeding the power back in, a little at a time. Once you can see the exit and the car straightens, give it everything. This is where lap time is made: a faster exit means more speed along the whole straight that follows.

On a computer the throttle is the W key, and it builds progressively. S brakes and the space bar puts the car back on the track after a crash. On a phone there is a throttle control under your thumb.

## Sliding: spectacular, but it costs time

When the tail steps out you can hold it with opposite lock, using the A and D keys. A well-held slide looks great and saves you from a crash. It does cost time, though: the clean lap is almost always the fastest one.

Since version 46 a slide does something else as well. It charges the NOS, an extra push you spend right away. Used at the exit of a slow corner, it gains time. Used in the wrong place, it throws you off.

## Every corner is different

Wide corners are taken almost flat out. Tight hairpins need patience. The streets of [Sestri Levante](/en/sestri-levante.html) have both: the fast seafront and the narrow lanes of the old town, rebuilt from the real measurements of the place.

Three tips for learning a new track:

1. Drive the first laps slowly, without coming off once.
2. Raise the pace one corner at a time.
3. When you do come off, remember where: next time lift a metre earlier.

## Try it now

The best way to understand is to try. [Pocket Track plays in your browser](/gioca/), free and with nothing to install. If you have a question about controls or devices, see the [frequently asked questions](/en/index.html#domande).
MD,
    ]);

    $esiti[] = Aggiorna::articolo($articoli, $comune + [
        'lingua' => 'de',
        'slug' => 'slotcar-kurven-fahren',
        'titolo' => 'Slotcar fahren: So kommst du durch die Kurven, ohne rauszufliegen',
        'titolo_seo' => 'Slotcar fahren: Kurven meistern, ohne rauszufliegen',
        'descrizione' => 'Auf der Autorennbahn 1:32 gewinnt, wer in der Kurve das Gas dosiert. Wann du lupfst, wann du wieder beschleunigst und wie du in Taschenbahn den Drift hältst.',
        'parola_chiave' => 'Slotcar fahren',
        'sommario' => 'Eine Autorennbahn hat kein Lenkrad, nur einen Gasregler. Deshalb ist jede Kurve eine Entscheidung, und wer falsch entscheidet, fliegt raus. So fährst du ein Slotcar durch die Kurven, mit Beispielen aus Taschenbahn.',
        'immagine_alt' => 'Zwei Autos im Rennen auf den Straßen von Sestri Levante aus der TV-Kamera',
        'corpo' => <<<'MD'
Slotcar fahren heißt in der Kurve vor allem eines: das Gas dosieren. Das Auto folgt seiner Spur von allein, lenken musst du nicht. Du entscheidest, wie viel Strom es bekommt und wann. Zu viel, und das Heck bricht aus und das Auto fliegt von der Bahn. Zu wenig, und der Gegner zieht vorbei.

In [Taschenbahn](/de/) sind die Autos im Maßstab 1:32 gebaut und verhalten sich wie auf einer echten Autorennbahn. Was du hier lernst, gilt auch auf der Bahn zu Hause.

## Warum ein Slotcar in der Kurve rausfliegt

Ein Slotcar ist leicht und sein Motor reagiert sofort. Auf der Geraden kannst du voll auf dem Gas bleiben. In der Kurve wächst die Kraft nach außen schnell mit dem Tempo: ein wenig zu viel, und die Reifen halten nicht mehr.

Es gibt zwei Arten rauszufliegen. Die erste ist ein zu schneller Kurveneingang: Das Auto fährt geradeaus und verlässt die Spur. Die zweite ist zu frühes Gasgeben mitten in der Kurve: Das Heck rutscht weg und das Auto dreht sich.

## Vor der Kurve bremsen, nicht in der Kurve

Die nützlichste Regel ist auch die einfachste: Nimm das Tempo vor der Kurve heraus, solange das Auto noch gerade steht.

- Auf der Geraden bleibst du bis zum Bremspunkt auf dem Gas.
- Kurz vor dem Einlenken gehst du vom Gas. Slotcars bremsen von allein, sobald der Strom weg ist.
- Fahre mit ganz wenig Gas hinein, gerade so viel, dass das Auto ruhig bleibt.

Wenn du erst in der Kurve vom Gas gehst, ist es zu spät. Das Auto ist dann schon zu schnell.

## Sanft wieder ans Gas, dann voll

Ab der Kurvenmitte gibst du wieder Gas, Stück für Stück. Sobald du den Ausgang siehst und das Auto gerade wird, gibst du alles. Hier entsteht die Rundenzeit: Wer schneller aus der Kurve kommt, ist auf der ganzen folgenden Geraden schneller.

Am Computer ist das Gas die Taste W, es baut sich allmählich auf. S bremst, und die Leertaste setzt das Auto nach einem Abflug wieder auf die Bahn. Auf dem Handy liegt der Gasregler unter dem Daumen.

## Der Drift: schön, aber er kostet Zeit

Wenn das Heck ausbricht, kannst du es mit Gegenlenken halten, mit den Tasten A und D. Ein sauber gehaltener Drift sieht großartig aus und rettet dich vor dem Abflug. Er kostet aber Zeit: Die saubere Runde ist fast immer die schnellste.

Seit Version 46 hat der Drift noch einen Zweck. Er lädt das NOS, einen zusätzlichen Schub, den du sofort einsetzt. Am Ausgang einer langsamen Kurve bringt er Zeit. An der falschen Stelle wirft er dich von der Bahn.

## Jede Kurve ist anders

Weite Kurven fährst du fast voll. Enge Kehren brauchen Geduld. Auf den Straßen von [Sestri Levante](/de/sestri-levante.html) findest du beides: die schnelle Uferpromenade und die engen Gassen der Altstadt, nachgebaut nach den echten Maßen des Ortes.

Drei Tipps, um eine neue Bahn zu lernen:

1. Fahre die ersten Runden langsam, ohne ein einziges Mal rauszufliegen.
2. Steigere das Tempo Kurve für Kurve.
3. Wenn du rausfliegst, merke dir die Stelle: Beim nächsten Mal gehst du einen Meter früher vom Gas.

## Jetzt ausprobieren

Am besten verstehst du es beim Fahren. [Taschenbahn läuft im Browser](/gioca/), kostenlos und ohne Installation. Fragen zu Steuerung und Geräten beantworten die [häufigen Fragen](/de/index.html#domande).
MD,
    ]);

    return implode('; ', $esiti);
};

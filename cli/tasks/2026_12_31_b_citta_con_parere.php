<?php
declare(strict_types=1);
/** Con la 0.87 le città chiuse si aprono anche una alla volta, lasciando un parere: l'articolo "come iniziare" lo spiega. */
return function (Database $db, Articoli $articoli): string {
    foreach ([
        ['it', 'gioco-slot-car-online-gratis', 'Le altre dieci città si aprono con l’iscrizione, gratuita: un soprannome e un’email da confermare, oppure l’accesso con Google. Sotto i 14 anni serve l’email di un genitore.', 'Le altre dieci si aprono in due modi. Con l’iscrizione gratuita le apri tutte: un soprannome e un’email da confermare, oppure l’accesso con Google; sotto i 14 anni serve l’email di un genitore. Senza iscriverti ne apri una alla volta: corri in una città, lascia un parere e scegli la prossima.'],
        ['en', 'free-online-slot-car-game', 'The other ten cities open when you sign up, which is free: a nickname and an email to confirm, or Google. Under 16 we need a parent’s email.', 'The other ten open in two ways. A free sign-up opens them all: a nickname and an email to confirm, or Google; under 16 we need a parent’s email. Without signing up you open one at a time: race in a city, leave your opinion and pick the next one.'],
        ['de', 'slotcar-spiel-online-kostenlos', 'Die anderen zehn Städte öffnen sich mit der kostenlosen Anmeldung: ein Spitzname und eine E-Mail zum Bestätigen oder Google. Unter 16 brauchen wir die E-Mail eines Elternteils.', 'Die anderen zehn öffnest du auf zwei Wegen. Mit der kostenlosen Anmeldung alle auf einmal: ein Spitzname und eine E-Mail zum Bestätigen oder Google; unter 16 brauchen wir die E-Mail eines Elternteils. Ohne Anmeldung eine nach der anderen: in einer Stadt fahren, Meinung abgeben und die nächste wählen.'],
        ['it', 'gioco-slot-car-online-gratis', 'Poi iscriviti e passa a [Sestri Levante]', 'Poi apri [Sestri Levante]'],
        ['en', 'free-online-slot-car-game', 'Then sign up and move on to [Sestri Levante]', 'Then open [Sestri Levante]'],
        ['de', 'slotcar-spiel-online-kostenlos', 'Dann meldest du dich an und fährst nach [Sestri Levante](/de/sestri-levante.html).', 'Dann öffnest du [Sestri Levante](/de/sestri-levante.html).'],
    ] as [$lingua, $slug, $prima, $dopo]) {
        $a = $articoli->perSlug($lingua, $slug, true) ?? throw new RuntimeException("manca $lingua/$slug");
        if (str_contains($a['corpo'], $dopo)) {
            continue;
        }
        $corpo = str_replace($prima, $dopo, $a['corpo'], $quante);
        if ($quante !== 1) {
            throw new RuntimeException("$lingua/$slug: testo trovato $quante volte");
        }
        $db->esegui('UPDATE articoli SET corpo = :c, aggiornato_il = :ora WHERE id = :id', ['c' => $corpo, 'ora' => date('Y-m-d H:i:s'), 'id' => (int)$a['id']]);
    }
    return 'articolo "come iniziare" aggiornato in tre lingue';
};

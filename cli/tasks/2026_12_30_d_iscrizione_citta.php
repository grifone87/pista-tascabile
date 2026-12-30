<?php
declare(strict_types=1);
/**
 * Con la 0.81 del browser: Pisa e Roma San Pietro aperte a tutti, le altre città con l'iscrizione (scelta di Matteo).
 * L'articolo "come iniziare" diceva che non serve registrarsi e consigliava di partire da Sestri Levante: ora parte da Pisa.
 */
return function (Database $db, Articoli $articoli): string {
    $cambi = [
        ['it', 'gioco-slot-car-online-gratis', [
            ['Non serve registrarsi. Il soprannome lo scegli quando vuoi comparire nelle classifiche, e l’email è facoltativa.', 'A Pisa e a Roma San Pietro si gioca senza registrarsi. Le altre dieci città si aprono con l’iscrizione, gratuita: un soprannome e un’email da confermare, oppure l’accesso con Google. Sotto i 14 anni serve l’email di un genitore.'],
            ['Comincia da [Sestri Levante](/it/sestri-levante.html). Ha un lungomare', 'Comincia da [Pisa](/it/articoli/pista-slot-car-pisa/): è larga, veloce e aperta a tutti.' . "\n\n" . 'Poi iscriviti e passa a [Sestri Levante](/it/sestri-levante.html). Ha un lungomare'],
            ["\n\n" . 'Poi passa a [Pisa](/it/articoli/pista-slot-car-pisa/), più larga e veloce.', ''],
        ]],
        ['en', 'free-online-slot-car-game', [
            ['You do not need to sign up. You pick a nickname when you want to appear on the leaderboards, and email is optional.', 'You can play in Pisa and Rome St Peter’s without signing up. The other ten cities open when you sign up, which is free: a nickname and an email to confirm, or Google. Under 16 we need a parent’s email.'],
            ['Start with [Sestri Levante](/en/sestri-levante.html). It has', 'Start with [Pisa](/en/articles/pisa-slot-car-track/): it is wide, fast and open to everyone.' . "\n\n" . 'Then sign up and move on to [Sestri Levante](/en/sestri-levante.html). It has'],
            ["\n\n" . 'Then move on to [Pisa](/en/articles/pisa-slot-car-track/), wider and faster.', ''],
        ]],
        ['de', 'slotcar-spiel-online-kostenlos', [
            ['Eine Anmeldung ist nicht nötig. Einen Spitznamen wählst du, wenn du in den Bestenlisten stehen willst, und die E-Mail ist freiwillig.', 'In Pisa und Rom Petersplatz spielst du ohne Anmeldung. Die anderen zehn Städte öffnen sich mit der kostenlosen Anmeldung: ein Spitzname und eine E-Mail zum Bestätigen oder Google. Unter 16 brauchen wir die E-Mail eines Elternteils.'],
            ['Fang mit [Sestri Levante](/de/sestri-levante.html) an. Dort gibt es', 'Fang mit [Pisa](/de/artikel/pisa-slotcar-strecke/) an: breit, schnell und für alle offen.' . "\n\n" . 'Dann meldest du dich an und fährst nach [Sestri Levante](/de/sestri-levante.html). Dort gibt es'],
            ["\n\n" . 'Danach geht es nach [Pisa](/de/artikel/pisa-slotcar-strecke/), breiter und schneller.', ''],
        ]],
    ];
    foreach ($cambi as [$lingua, $slug, $testi]) {
        $a = $articoli->perSlug($lingua, $slug, true) ?? throw new RuntimeException("manca $lingua/$slug");
        $corpo = $a['corpo'];
        foreach ($testi as [$prima, $dopo]) {
            if (substr_count($corpo, $prima) !== 1) {
                throw new RuntimeException("$lingua/$slug: testo non trovato: " . substr(trim($prima), 0, 50));
            }
            $corpo = str_replace($prima, $dopo, $corpo);
        }
        $nuovi[] = [(int)$a['id'], $corpo];
    }
    foreach ($nuovi as [$id, $corpo]) { // solo se tutti e tre i testi tornano
        $db->esegui('UPDATE articoli SET corpo = :c, aggiornato_il = :ora WHERE id = :id', ['c' => $corpo, 'ora' => date('Y-m-d H:i:s'), 'id' => $id]);
    }
    return 'articolo "come iniziare" aggiornato in tre lingue';
};

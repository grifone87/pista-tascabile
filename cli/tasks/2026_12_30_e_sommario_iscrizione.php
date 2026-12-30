<?php
declare(strict_types=1);
/** Con la 0.81 una parte delle città chiede l'iscrizione: il sommario dell'articolo "come iniziare" non può più dire "nessun account". */
return function (Database $db, Articoli $articoli): string {
    $n = 0;
    foreach ([
        ['it', 'gioco-slot-car-online-gratis', 'niente account obbligatorio.', 'e due città si provano senza iscriversi.'],
        ['en', 'free-online-slot-car-game', 'no account required.', 'and two cities to try without signing up.'],
        ['de', 'slotcar-spiel-online-kostenlos', 'kein Konto nötig.', 'zwei Städte kannst du ohne Anmeldung ausprobieren.'],
    ] as [$lingua, $slug, $prima, $dopo]) {
        $a = $articoli->perSlug($lingua, $slug, true) ?? throw new RuntimeException("manca $lingua/$slug");
        $nuovo = str_replace($prima, $dopo, $a['sommario'], $quante);
        if ($quante !== 1 && !str_contains($a['sommario'], $dopo)) {
            throw new RuntimeException("$lingua/$slug: sommario diverso");
        }
        $db->esegui('UPDATE articoli SET sommario = :s, aggiornato_il = :ora WHERE id = :id', ['s' => $nuovo, 'ora' => date('Y-m-d H:i:s'), 'id' => (int)$a['id']]);
        $n++;
    }
    // l'articolo sul magnete (esce il 4/1) consigliava Noto per cominciare: ora chiede l'iscrizione, Pisa no
    foreach ([
        ['it', 'slot-car-senza-magnete', 'Per cominciare va bene [Noto](/it/piste/pista-slot-car-noto.html).', 'Per cominciare va bene [Pisa](/it/piste/pista-slot-car-pisa.html), aperta a tutti senza iscrizione.'],
        ['en', 'slot-car-racing-without-magnets', '[Noto](/en/tracks/noto-slot-car-track.html) is a good first track.', '[Pisa](/en/tracks/pisa-slot-car-track.html) is a good first track, open without signing up.'],
        ['de', 'slotcar-ohne-magnet-fahren', 'Für den Anfang eignet sich [Noto](/de/strecken/slotcar-strecke-noto.html).', 'Für den Anfang eignet sich [Pisa](/de/strecken/slotcar-strecke-pisa.html), ohne Anmeldung offen.'],
    ] as [$lingua, $slug, $prima, $dopo]) {
        $a = $articoli->perSlug($lingua, $slug, true) ?? throw new RuntimeException("manca $lingua/$slug");
        $corpo = str_replace($prima, $dopo, $a['corpo'], $quante);
        if ($quante !== 1 && !str_contains($a['corpo'], $dopo)) {
            throw new RuntimeException("$lingua/$slug: testo non trovato");
        }
        $db->esegui('UPDATE articoli SET corpo = :c, aggiornato_il = :ora WHERE id = :id', ['c' => $corpo, 'ora' => date('Y-m-d H:i:s'), 'id' => (int)$a['id']]);
    }
    return "sommario corretto in $n lingue";
};

<?php
declare(strict_types=1);
/**
 * Piano SEO approvato da Matteo il 30/12/2026, punti 2 e 5, sui tre articoli ancora non usciti:
 * in italiano "macchinine" e "pista elettrica" accanto a "slot car"; le domande vere di Google fra le domande frequenti.
 * Gli articoli gia' online non si toccano.
 */
return function (Database $db, Articoli $articoli): string {
    $cambi = [
        ['it', 'velocita-slot-car-scala-1-32', [
            'titolo' => 'Quanto vanno veloci le macchinine della pista elettrica? La velocità in scala 1:32',
            'titolo_seo' => 'Pista macchinine: quanto è veloce una slot car 1:32',
        ], [
            ['La velocità di una slot car in scala 1:32 arriva a circa 4 metri al secondo, cioè 14 km/h.', 'La velocità di una slot car, la macchinina della pista elettrica, arriva in scala 1:32 a circa 4 metri al secondo, cioè 14 km/h.'],
        ]],
        ['en', 'how-fast-are-slot-cars-scale-speed', [], [
            ['### How many mph does a slot car do?', '### How fast does a slot car go?'],
        ]],
        ['de', 'slotcar-geschwindigkeit-massstab-1-32', [], [
            ["### Was bedeutet Geschwindigkeit im Maßstab?", "### Wie schnell fährt ein Auto auf der Carrera Bahn?\n\nÄhnlich schnell wie andere Slotcars in dieser Größe: im Test liefen Autos von drei digitalen Heimsystemen mit frei drehenden Rädern 13 bis 16 km/h. Zwischen den Kurven einer Heimbahn ist es deutlich weniger. Carrera ist eine Marke eines anderen Unternehmens, mit dem wir nichts zu tun haben.\n\n### Was bedeutet Geschwindigkeit im Maßstab?"],
        ]],
        ['it', 'giochi-di-guida-ambientati-in-italia', [], [
            ['Nel nostro gioco guidi una slot car sulle strade vere', 'Nel nostro [gioco di pista macchinine](/it/gioco-pista-macchinine-online.html) guidi una slot car sulle strade vere'],
        ]],
        ['en', 'driving-games-set-in-italy', [], [
            ['In our game you drive a slot car on the real streets', 'In our [slot car racing game](/en/slot-car-racing-game.html) you drive on the real streets'],
        ]],
        ['de', 'rennspiele-in-italien', [], [
            ['In unserem Spiel fährst du ein Slotcar', 'In unserem [Autorennbahn Spiel](/de/autorennbahn-spiel-online.html) fährst du ein Slotcar'],
        ]],
        ['it', 'slot-car-senza-magnete', [
            'titolo' => 'Slot car senza magnete: come guidare le macchinine della pista elettrica',
            'titolo_seo' => 'Pista elettrica macchinine: guidare senza magnete',
        ], [
            ['Una slot car senza magnete è più lenta in curva,', 'Una slot car senza magnete, la macchinina della pista elettrica a cui togli la calamita, è più lenta in curva,'],
        ]],
        ['en', 'slot-car-racing-without-magnets', [], [
            ['### Is it better to race with or without magnets?', "### Is there any skill to slot cars?\n\nYes, and without a magnet you notice it at once: you have to brake at the right point, feel the slide and bring the power back gently.\n\n### Is it better to race with or without magnets?"],
        ]],
    ];
    $fatti = [];
    foreach ($cambi as [$lingua, $slug, $campi, $testi]) {
        $a = $articoli->perSlug($lingua, $slug, true) ?? throw new RuntimeException("manca $lingua/$slug");
        $corpo = $a['corpo'];
        foreach ($testi as [$prima, $dopo]) {
            if (str_contains($corpo, $dopo)) {
                continue;
            }
            if (substr_count($corpo, $prima) !== 1) {
                throw new RuntimeException("$lingua/$slug: testo non trovato: " . substr($prima, 0, 50));
            }
            $corpo = str_replace($prima, $dopo, $corpo);
        }
        $campi['corpo'] = $corpo;
        $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($campi)));
        $db->esegui("UPDATE articoli SET $set, aggiornato_il = :ora WHERE id = :id", $campi + ['ora' => date('Y-m-d H:i:s'), 'id' => (int)$a['id']]);
        $fatti[] = "$lingua/$slug";
    }
    return 'aggiornati ' . implode(', ', $fatti);
};

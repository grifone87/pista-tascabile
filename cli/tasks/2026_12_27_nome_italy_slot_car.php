<?php
declare(strict_types=1);

/**
 * 27/12/2026: il gioco si chiama Italy Slot Car in tutte le lingue (prima Pista Tascabile, Pocket Track, Taschenbahn).
 * Cambia il nome nei testi degli articoli gia' nel database, senza toccare gli indirizzi, e sostituisce le
 * copertine della vecchia pista sul mare (tolta dal gioco) con immagini delle citta'.
 */
return function (Database $db, Articoli $articoli): string {
    $n = 0;
    foreach (['titolo', 'titolo_seo', 'descrizione', 'sommario', 'corpo', 'immagine_alt'] as $c) {
        $n += $db->esegui("UPDATE articoli SET `$c` = REPLACE(REPLACE(REPLACE(`$c`, 'Pista Tascabile', 'Italy Slot Car'), 'Pocket Track', 'Italy Slot Car'), 'Taschenbahn', 'Italy Slot Car')
            WHERE `$c` LIKE '%Pista Tascabile%' OR `$c` LIKE '%Pocket Track%' OR `$c` LIKE '%Taschenbahn%'")->rowCount();
    }
    $f = 0;
    foreach (['mare-gara' => 'roma-gara', 'mare-tv' => 'bologna-portici', 'mare-alto' => 'verona-alto', 'mare-abitacolo' => 'bologna-abitacolo', 'mare-colline' => 'noto-strada'] as $da => $a) {
        $f += $db->esegui('UPDATE articoli SET immagine = REPLACE(immagine, :da, :a) WHERE immagine LIKE :come', ['da' => $da, 'a' => $a, 'come' => '%' . $da . '%'])->rowCount();
    }
    return "nome cambiato in $n campi, $f copertine sostituite";
};

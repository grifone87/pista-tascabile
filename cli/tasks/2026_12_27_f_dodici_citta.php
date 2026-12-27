<?php
declare(strict_types=1);

/**
 * 27/12/2026, versione 0.59: le città sono dodici. Corregge il numero nell'articolo sui giochi di slot car
 * (gli articoli più vecchi raccontano le versioni di allora e restano come sono).
 */
return function (Database $db, Articoli $articoli): string {
    $cambi = [
        'Otto città italiane vere in scala 1:32' => 'Dodici città italiane vere in scala 1:32',
        'le strade di otto città italiane ricostruite in scala 1:32, da Sestri Levante a Noto' => 'le strade di dodici città italiane ricostruite in scala 1:32, da Milano a Noto',
        'Eight real Italian towns at 1:32 scale' => 'Twelve real Italian cities at 1:32 scale',
        'the streets of eight Italian towns rebuilt at 1:32 scale, from Sestri Levante to Noto' => 'the streets of twelve Italian cities rebuilt at 1:32 scale, from Milan to Noto',
        'Acht echte italienische Orte im Maßstab 1:32' => 'Zwölf echte italienische Städte im Maßstab 1:32',
        'die Straßen von acht italienischen Orten, nachgebaut im Maßstab 1:32, von Sestri Levante bis Noto' => 'die Straßen von zwölf italienischen Städten, nachgebaut im Maßstab 1:32, von Mailand bis Noto',
    ];
    $n = 0;
    foreach ($cambi as $da => $a) {
        $n += $db->esegui("UPDATE articoli SET corpo = REPLACE(corpo, :da, :a) WHERE gruppo = 'giochi-slot-car' AND corpo LIKE :come", ['da' => $da, 'a' => $a, 'come' => '%' . $da . '%'])->rowCount();
    }
    return "dodici città: $n correzioni";
};

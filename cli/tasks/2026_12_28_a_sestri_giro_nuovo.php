<?php
declare(strict_types=1);

/**
 * 28/12/2026, versione 0.60: Sestri Levante ha un giro nuovo di 1183 metri veri (37 in scala 1:32).
 * Corregge le misure del giro negli articoli che le citano.
 */
return function (Database $db, Articoli $articoli): string {
    $cambi = [
        '897 metri di pista tra lungomare e centro' => '1183 metri di pista tra lungomare e centro',
        '897 metri tra lungomare e centro' => '1183 metri tra lungomare e centro',
        '897 metri veri, che in scala diventano 28 metri di pista' => '1183 metri veri, che in scala diventano 37 metri di pista',
        '897 metri di strada diventano 28 metri di pista' => '1183 metri di strada diventano 37 metri di pista',
        'in scala 1:32 lunga 28 metri' => 'in scala 1:32 lunga 37 metri',
        '897 metres of track by the sea' => '1,183 metres of track by the sea',
        '897 metres along the seafront and old town' => '1,183 metres along the seafront and old town',
        '897 real metres, which at scale become 28 metres of track' => '1,183 real metres, which at scale become 37 metres of track',
        '897 metres of road become 28 metres of track' => '1,183 metres of road become 37 metres of track',
        'a 28-metre track' => 'a 37-metre track',
        '897 Meter Bahn zwischen Promenade und Altstadt' => '1183 Meter Bahn zwischen Promenade und Altstadt',
        '897 Meter zwischen Promenade und Altstadt' => '1183 Meter zwischen Promenade und Altstadt',
        '897 echte Meter, im Maßstab sind das 28 Meter Bahn' => '1183 echte Meter, im Maßstab sind das 37 Meter Bahn',
        'Aus 897 Metern Straße werden 28 Meter Bahn' => 'Aus 1183 Metern Straße werden 37 Meter Bahn',
        'werden aus 897 Metern Straße 28 Meter Bahn' => 'werden aus 1183 Metern Straße 37 Meter Bahn',
        'eine 28 Meter lange Bahn' => 'eine 37 Meter lange Bahn',
    ];
    $n = 0;
    foreach ($cambi as $da => $a) {
        foreach (['corpo', 'descrizione'] as $campo) {
            $n += $db->esegui("UPDATE articoli SET $campo = REPLACE($campo, :da, :a) WHERE $campo LIKE :come", ['da' => $da, 'a' => $a, 'come' => '%' . $da . '%'])->rowCount();
        }
    }
    return "giro nuovo di Sestri: $n correzioni";
};

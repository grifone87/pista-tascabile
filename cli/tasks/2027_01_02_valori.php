<?php
// fa girare le migration: crea valori_gioco e valori_in_uso
return fn(Database $db, Articoli $a): string => 'valori_in_uso ' . ($db->tabellaEsiste('valori_in_uso') ? 'ok' : 'manca');

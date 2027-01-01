<?php
// fa girare le migration: crea la tabella gare_fatte
return fn(Database $db, Articoli $a): string => 'gare_fatte ' . ($db->tabellaEsiste('gare_fatte') ? 'ok' : 'manca');

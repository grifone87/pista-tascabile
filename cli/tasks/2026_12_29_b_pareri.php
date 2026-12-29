<?php
declare(strict_types=1);

/** 29/12/2026: la tabella pareri la crea la migration; questo task fa partire l'aggiornamento e lo registra. */
return function (Database $db, Articoli $articoli): string {
    return $db->tabellaEsiste('pareri') ? 'pareri pronti' : throw new RuntimeException('manca la tabella pareri');
};

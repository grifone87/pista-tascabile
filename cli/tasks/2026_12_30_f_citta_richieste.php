<?php
declare(strict_types=1);

/** 30/12/2026: la tabella la crea la migration; questo task fa partire l'aggiornamento e lo registra. */
return function (Database $db, Articoli $articoli): string {
    return $db->tabellaEsiste('citta_richieste') ? 'richieste di città pronte' : throw new RuntimeException('manca la tabella citta_richieste');
};

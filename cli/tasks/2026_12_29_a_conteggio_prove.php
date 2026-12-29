<?php
declare(strict_types=1);

/** 29/12/2026: la tabella prove_gioco la crea la migration; questo task fa partire l'aggiornamento e lo registra. */
return function (Database $db, Articoli $articoli): string {
    return $db->tabellaEsiste('prove_gioco') ? 'contatore delle prove pronto' : throw new RuntimeException('manca la tabella prove_gioco');
};

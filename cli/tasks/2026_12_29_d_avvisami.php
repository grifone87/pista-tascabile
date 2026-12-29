<?php
declare(strict_types=1);

/** 29/12/2026: la tabella avvisami la crea la migration; questo task fa partire l'aggiornamento e lo registra. */
return function (Database $db, Articoli $articoli): string {
    return $db->tabellaEsiste('avvisami') ? 'elenco avvisami pronto' : throw new RuntimeException('manca la tabella avvisami');
};

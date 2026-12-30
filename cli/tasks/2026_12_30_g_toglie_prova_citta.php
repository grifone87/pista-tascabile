<?php
declare(strict_types=1);

/** 30/12/2026: toglie la richiesta "Prova tecnica" mandata da noi per controllare la pagina "Richiedi la tua città" sul sito vero. */
return function (Database $db, Articoli $articoli): string {
    $db->esegui("DELETE FROM citta_richieste WHERE chiave = 'prova tecnica'");
    return 'tolta la nostra prova';
};

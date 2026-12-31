<?php
declare(strict_types=1);
require_once __DIR__ . '/../../cms/Pareri.php';
/** 0.87: dal gioco arrivano pareri su una singola città, con cosa sistemare e versione. Una riga senza città è un parere sul gioco intero. */
return function (Database $db, Articoli $articoli): string {
    if (Pareri::perCitta($db)) {
        return 'colonne già presenti';
    }
    $db->pdo()->exec("ALTER TABLE pareri
        ADD COLUMN citta VARCHAR(40) NOT NULL DEFAULT '',
        ADD COLUMN cosa VARCHAR(12) NOT NULL DEFAULT '',
        ADD COLUMN versione VARCHAR(12) NOT NULL DEFAULT '',
        ADD KEY citta (citta, voto)");
    return 'pareri: aggiunte città, cosa sistemare e versione';
};

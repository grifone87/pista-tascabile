<?php
declare(strict_types=1);

/**
 * Matteo, 29/12/2026: "ok dobbiamo togliere le nostre prove". Le prove del gioco e le letture degli articoli ripartono
 * da zero: le nostre non si distinguono dalle altre. I totali di prima restano in prove_gioco_prima e letture_prima.
 * Per tornare indietro: sommare le due copie alle tabelle vive.
 */
return function (Database $db, Articoli $articoli): string {
    $pdo = $db->pdo();
    // prove: scambio in un colpo solo, nessun conteggio si perde a meta'
    if (!$db->tabellaEsiste('prove_gioco_prima')) {
        $pdo->exec('DROP TABLE IF EXISTS prove_gioco_nuova');
        $pdo->exec('CREATE TABLE prove_gioco_nuova LIKE prove_gioco');
        $pdo->exec('RENAME TABLE prove_gioco TO prove_gioco_prima, prove_gioco_nuova TO prove_gioco');
    }
    $prove = (int)$db->valore('SELECT COALESCE(SUM(n), 0) FROM prove_gioco_prima');

    // letture: copia e sottrazione insieme, cosi' una lettura arrivata nel mezzo resta contata
    $pdo->exec('CREATE TABLE IF NOT EXISTS letture_prima (articolo_id INT UNSIGNED NOT NULL PRIMARY KEY, viste INT UNSIGNED NOT NULL) ENGINE=InnoDB');
    if ((int)$db->valore('SELECT COUNT(*) FROM letture_prima') === 0) {
        $pdo->beginTransaction();
        try {
            $pdo->exec('INSERT INTO letture_prima (articolo_id, viste) SELECT id, viste FROM articoli');
            $pdo->exec('UPDATE articoli a JOIN letture_prima p ON p.articolo_id = a.id SET a.viste = a.viste - p.viste, a.aggiornato_il = a.aggiornato_il');
            $pdo->commit();
        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }
    $letture = (int)$db->valore('SELECT COALESCE(SUM(viste), 0) FROM letture_prima');
    return "conteggi da zero; copia salvata: $prove segnali del gioco, $letture letture";
};

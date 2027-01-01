<?php
declare(strict_types=1);
/**
 * Valori che il gioco legge all'avvio. GET: {"n":3,"v":{"2":0.995,"10":0.1}}; i valori che mancano sono quelli del gioco.
 * {"n":0,"v":{}} = nessuna tabella. Il gioco scarta tutta la tabella se un valore è fuori dai suoi limiti, e senza risposta usa i suoi valori.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/ValoriGioco.php';
intestazioni_sicurezza();
header('X-Robots-Tag: noindex');
header('Content-Type: application/json; charset=utf-8');
$n = 0;
$v = null;
try {
    if (db() !== null && db()->tabellaEsiste('valori_in_uso')) {
        $n = ValoriGioco::inUso(db());
        $v = ValoriGioco::leggi(db(), $n);
    }
} catch (Throwable $ex) {
    error_log('[valori] ' . $ex->getMessage());
}
header('Cache-Control: no-cache');
echo json_encode(['n' => $v === null ? 0 : $n, 'v' => (object)($v ?? [])]);

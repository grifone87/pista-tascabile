<?php
declare(strict_types=1);
/**
 * Riceve le richieste della pagina "Richiedi la tua città" (assets/js/citta.js).
 * Salva nome della città, giorno e lingua: mai nome, email o indirizzo IP.
 * Risposte: 204 salvata, 400 non sembra una città, 429 troppe richieste oggi, 503 database assente.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/CittaRichieste.php';
require_once __DIR__ . '/../cms/Limite.php';
intestazioni_sicurezza();
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$esci = function (int $codice): never {
    http_response_code($codice);
    exit;
};
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    $esci(405);
}
$origine = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
$mio = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
if (!$origine || $origine !== $mio || preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget/i', $_SERVER['HTTP_USER_AGENT'] ?? 'bot')) {
    $esci(403);
}
$d = json_decode((string)file_get_contents('php://input', false, null, 0, 2000), true);
$citta = is_array($d) && is_string($d['c'] ?? null) ? CittaRichieste::pulisci($d['c']) : null;
if ($citta === null) {
    $esci(400);
}
// casella nascosta riempita o invio in meno di un secondo: è un programma, si risponde come se fosse andata
if (($d['sito'] ?? '') !== '' || (int)($d['ms'] ?? 0) < 1000) {
    $esci(204);
}
if (!Limite::passa('citta', 5)) { // cosi' uno solo non puo' decidere la classifica
    $esci(429);
}
if (db() === null || !db()->tabellaEsiste('citta_richieste')) {
    $esci(503);
}
try {
    $esci(CittaRichieste::salva(db(), $citta, in_array($d['l'] ?? '', cfg('lingue'), true) ? $d['l'] : '') ? 204 : 429);
} catch (Throwable $ex) {
    error_log('[citta] ' . $ex->getMessage());
    $esci(503);
}

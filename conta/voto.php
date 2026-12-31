<?php
declare(strict_types=1);
/**
 * Voto per la prossima città, mandato dal gioco a chi è iscritto (dalla 0.87).
 * GET: {"voti":{"torino":0,...}} con le città di VotiCitta::CITTA.
 * POST {"citta":"torino","l":"it","da":"gioco","sito":""}: aggiunge uno al totale del giorno, senza salvare chi ha votato.
 * Risposte al POST: 204 contato, 400 città non in elenco, 429 troppi voti oggi dallo stesso visitatore, 503 database assente.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/VotiCitta.php';
require_once __DIR__ . '/../cms/Limite.php';
intestazioni_sicurezza();
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$esci = function (int $codice): never {
    http_response_code($codice);
    exit;
};
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
if ($metodo !== 'POST' && $metodo !== 'GET') {
    header('Allow: GET, POST');
    $esci(405);
}
$citta = '';
if ($metodo === 'POST') {
    $origine = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
    $mio = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
    if (!$origine || $origine !== $mio || preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget/i', $_SERVER['HTTP_USER_AGENT'] ?? 'bot')) {
        $esci(403);
    }
    $d = json_decode((string)file_get_contents('php://input', false, null, 0, 1000), true);
    $citta = is_array($d) && is_string($d['citta'] ?? null) ? $d['citta'] : '';
    if (!isset(VotiCitta::CITTA[$citta])) {
        $esci(400);
    }
    if (($d['sito'] ?? '') !== '') { // casella nascosta riempita: è un programma
        $esci(204);
    }
}
try {
    if (db() === null || !db()->tabellaEsiste('voti_citta')) {
        $esci(503);
    }
    if ($metodo === 'GET') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['voti' => VotiCitta::totali(db())]);
        exit;
    }
    // il gioco manda un voto per profilo; tre, perché da una casa sola possono giocare in più persone
    if (!Limite::passa('voto', 3)) {
        $esci(429);
    }
    VotiCitta::salva(db(), $citta, in_array($d['l'] ?? '', cfg('lingue'), true) ? $d['l'] : '');
    $esci(204);
} catch (Throwable $ex) {
    error_log('[voto] ' . $ex->getMessage());
    $esci(503);
}

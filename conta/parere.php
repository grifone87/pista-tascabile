<?php
declare(strict_types=1);
/**
 * Riceve i pareri della pagina "Il tuo parere" (assets/js/parere.js).
 * Salva faccina, testo facoltativo, giorno, lingua, dispositivo e provenienza: mai nome, email o indirizzo IP.
 * Risposte: 204 salvato, 422 il testo contiene collegamenti, 429 troppi pareri oggi, 503 database assente.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/Pareri.php';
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
$agente = $_SERVER['HTTP_USER_AGENT'] ?? 'bot';
$origine = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
$mio = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
if (!$origine || $origine !== $mio || preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget/i', $agente)) {
    $esci(403);
}
$d = json_decode((string)file_get_contents('php://input', false, null, 0, 8000), true);
$voto = is_array($d) ? ($d['v'] ?? null) : null;
if (!in_array($voto, [1, 2, 3], true) || !is_string($d['t'] ?? '')) {
    $esci(400);
}
// casella nascosta riempita o invio in meno di un secondo: è un programma, si risponde come se fosse andato
if (($d['sito'] ?? '') !== '' || (int)($d['ms'] ?? 0) < 1000) {
    $esci(204);
}
$testo = Pareri::pulisci($d['t'] ?? '');
if (Pareri::haCollegamenti($testo)) {
    $esci(422);
}
if (!Limite::passa('parere', 10)) { // cosi' uno solo non puo' riempire i 300 posti del giorno
    $esci(429);
}
if (db() === null) {
    $esci(503);
}
try {
    $esci(Pareri::salva(db(), $voto, $testo, [
        'lingua' => in_array($d['l'] ?? '', cfg('lingue'), true) ? $d['l'] : '',
        'dispositivo' => preg_match('/Quest|OculusBrowser|Pico/i', $agente) ? 'visore' : (preg_match('/Android|iPhone|iPad|iPod|Mobile/i', $agente) ? 'telefono' : 'computer'),
        'da' => ($d['da'] ?? '') === 'gioco' ? 'gioco' : 'sito',
    ]) ? 204 : 429);
} catch (Throwable $ex) {
    error_log('[parere] ' . $ex->getMessage());
    $esci(503);
}

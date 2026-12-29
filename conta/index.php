<?php
declare(strict_types=1);
/**
 * Contatore delle prove del gioco nel browser (assets/js/prove.js). Aggiunge uno al totale del giorno:
 * niente cookie, niente indirizzo IP, nessun codice della persona o del dispositivo.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/Limite.php';
intestazioni_sicurezza();
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
http_response_code(204);
header('X-Conta: no');
$agente = $_SERVER['HTTP_USER_AGENT'] ?? 'bot';
$origine = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
$mio = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
if (!$origine || $origine !== $mio || preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget|headless/i', $agente)) {
    exit;
}
if (!Limite::passa('conta', 600)) { // una scuola o una casa intera ci sta larga, un programma no
    header('X-Conta: limite');
    exit;
}
$d = json_decode((string)file_get_contents('php://input', false, null, 0, 500), true);
$evento = is_array($d) ? ($d['e'] ?? '') : '';
if (!in_array($evento, ['apre', 'pronto', 'gara'], true) || db() === null) {
    exit;
}
// solo le citta' del gioco (cms/piste.json, chiave senza "-nos"): un nome inventato conta come gara senza citta'
$citta = is_string($d['c'] ?? null) ? preg_replace('/-nos$/', '', $d['c']) : '';
$note = array_map(static fn(array $p): string => preg_replace('/-nos$/', '', (string)$p['chiave']),
    json_decode((string)@file_get_contents(CMS_RADICE . '/cms/piste.json'), true)['piste'] ?? []);
$citta = in_array($citta, $note, true) ? $citta : '';
$lingua = in_array($d['l'] ?? '', cfg('lingue'), true) ? $d['l'] : '';
$dispositivo = preg_match('/Quest|OculusBrowser|Pico/i', $agente) ? 'visore' : (preg_match('/Android|iPhone|iPad|iPod|Mobile/i', $agente) ? 'telefono' : 'computer');
try {
    db()->esegui(
        'INSERT INTO prove_gioco (giorno, evento, citta, lingua, dispositivo, n) VALUES (:g, :e, :c, :l, :d, 1) ON DUPLICATE KEY UPDATE n = n + 1',
        ['g' => date('Y-m-d'), 'e' => $evento, 'c' => $citta, 'l' => $lingua, 'd' => $dispositivo]
    );
    header('X-Conta: si'); // per controllare da fuori che il totale sia salito
} catch (Throwable $ex) {
    error_log('[conta] ' . $ex->getMessage());
}

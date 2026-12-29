<?php
declare(strict_types=1);
/**
 * Contatore delle prove del gioco nel browser (assets/js/prove.js). Aggiunge uno al totale del giorno:
 * niente cookie, niente indirizzo IP, nessun codice della persona o del dispositivo.
 */
require_once __DIR__ . '/../cms/avvio.php';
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
$d = json_decode((string)file_get_contents('php://input', false, null, 0, 500), true);
$evento = is_array($d) ? ($d['e'] ?? '') : '';
if (!in_array($evento, ['apre', 'pronto', 'gara'], true) || db() === null) {
    exit;
}
$citta = is_string($d['c'] ?? null) && preg_match('/^[a-z0-9-]{1,40}$/', $d['c']) ? $d['c'] : '';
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

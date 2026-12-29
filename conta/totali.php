<?php
declare(strict_types=1);
/**
 * Totali del sito in JSON per il report del mattino. Risponde solo alla GitHub Action del repository privato (cms/GitHubOidc.php).
 * Solo numeri complessivi: niente email, pareri o dati di persone.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/GitHubOidc.php';
intestazioni_sicurezza();
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
header('Content-Type: application/json; charset=utf-8');

// intestazione propria: con PHP-FPM "Authorization" puo' non arrivare
$jwt = (string)($_SERVER['HTTP_X_TOKEN_GITHUB'] ?? '');
try {
    GitHubOidc::verifica($jwt);
} catch (Throwable $ex) {
    if ($jwt !== '') {
        error_log('[totali] ' . $ex->getMessage());
    }
    http_response_code(403);
    exit('{"errore":"non ammesso"}');
}
$db = db();
if ($db === null) {
    http_response_code(503);
    exit('{"errore":"database non disponibile"}');
}
$giorni = max(1, min(120, (int)($_GET['giorni'] ?? 35)));
$da = date('Y-m-d', strtotime('-' . ($giorni - 1) . ' days'));
try {
    echo json_encode([
        'generato' => date('c'),
        'fuso' => 'Europe/Rome',
        'da' => $da,
        // null finche' non sono state tolte le nostre prove; il giorno indicato e' quindi parziale
        'si_conta_dal' => $db->valore("SELECT MAX(eseguito_il) FROM deploy_tasks WHERE nome LIKE '%\\_azzera\\_nostre\\_prove'") ?: null,
        'prove' => array_map(fn($r) => ['n' => (int)$r['n']] + $r,
            $db->righe('SELECT giorno, evento, citta, lingua, dispositivo, n FROM prove_gioco WHERE giorno >= :da ORDER BY giorno, evento, citta, lingua, dispositivo', ['da' => $da])),
        // letture: totale dall'inizio del conteggio, non del giorno
        'letture' => array_map(fn($r) => ['viste' => (int)$r['viste']] + $r,
            $db->righe("SELECT lingua, slug, titolo, viste FROM articoli WHERE stato = 'pubblicato' ORDER BY viste DESC, lingua, slug")),
        // iscritti all'avviso per le app: solo quanti sono
        'iscritti_avviso' => $db->tabellaEsiste('avvisami') ? (int)$db->valore('SELECT COUNT(*) FROM avvisami') : null,
        'robot' => array_map(fn($r) => ['n' => (int)$r['n']] + $r,
            $db->righe('SELECT giorno, robot, n FROM passaggi_robot WHERE giorno >= :da ORDER BY giorno, robot', ['da' => $da])),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
} catch (Throwable $ex) {
    error_log('[totali] ' . $ex->getMessage());
    http_response_code(500);
    echo '{"errore":"lettura non riuscita"}';
}

<?php
declare(strict_types=1);
/**
 * Iscrizione all'avviso per le versioni di prova (assets/js/avvisami.js).
 * POST JSON {token, azione: iscrivi|togli, d: [android, quest], eta, ok, l, da}: l'email è quella verificata da Firebase (con Google, o col link di conferma per chi si iscrive nel gioco), mai quella scritta a mano.
 * da = "gioco": il sì viene dalla casella facoltativa del gioco, che ha un testo suo (Avvisami::TESTO_GIOCO).
 * premio = {sp, dono, stelle}: quello vinto nell'assaggio sul telefono, tenuto da parte per l'app (cms/DoniAttesa.php, conta/dono.php).
 * GET ?via=<chiave>: collegamento in fondo alle email; chiede conferma e poi cancella.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/Accesso.php';
require_once __DIR__ . '/../cms/Avvisami.php';
intestazioni_sicurezza(true);

$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$chiave = (string)($_GET['via'] ?? '');
if (preg_match('/^[0-9a-f]{32}$/', $chiave)) {
    $fatto = false;
    if ($metodo === 'POST' && db() !== null && db()->tabellaEsiste('avvisami')) { // un clic automatico di chi controlla i collegamenti non deve cancellare
        Avvisami::togliConChiave(db(), $chiave);
        $fatto = true;
    }
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Italy Slot Car</title><link rel="stylesheet" href="/assets/css/sito.css"></head><body class="pagina-testo"><main class="contenitore stretto testo"><h1>Italy Slot Car</h1>'
        . ($fatto ? '<p>Email tolta dall’elenco. · Email removed from the list. · E-Mail aus der Liste entfernt.</p>'
            : '<form method="post"><p>Vuoi togliere la tua email dall’elenco? · Remove your email from the list? · E-Mail aus der Liste entfernen?</p><button class="btn">OK</button></form>')
        . '</main></body></html>';
    exit;
}
$esci = function (int $codice): never {
    http_response_code($codice);
    exit;
};
if ($metodo !== 'POST') {
    header('Allow: POST');
    $esci(405);
}
$origine = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
if (!$origine || $origine !== parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
    $esci(403);
}
$d = json_decode((string)file_get_contents('php://input', false, null, 0, 8000), true);
$azione = is_array($d) ? ($d['azione'] ?? '') : '';
$dove = is_array($d['d'] ?? null) ? array_values(array_intersect(['android', 'quest'], $d['d'])) : [];
if (!in_array($azione, ['iscrivi', 'togli'], true) || !is_string($d['token'] ?? null)
    || ($azione === 'iscrivi' && (!$dove || ($d['eta'] ?? false) !== true || ($d['ok'] ?? false) !== true))) {
    $esci(400);
}
if (db() === null || !db()->tabellaEsiste('avvisami')) {
    $esci(503);
}
try {
    $dati = Accesso::verificaToken($d['token']);
} catch (Throwable $ex) {
    $esci(401);
}
$email = strtolower(trim((string)($dati['email'] ?? '')));
if (($dati['email_verified'] ?? false) !== true || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $esci(401);
}
try {
    if ($azione === 'togli') {
        Avvisami::togli(db(), $email);
    } else {
        Avvisami::iscrivi(db(), $email, $dove, in_array($d['l'] ?? '', cfg('lingue'), true) ? $d['l'] : 'it', ($d['da'] ?? '') === 'gioco');
        $premio = DoniAttesa::leggi($d['premio'] ?? null);
        if ($premio && db()->tabellaEsiste('doni_attesa')) {
            DoniAttesa::salva(db(), $email, $premio);
        }
    }
    $esci(204);
} catch (Throwable $ex) {
    error_log('[avvisami] ' . $ex->getMessage());
    $esci(503);
}

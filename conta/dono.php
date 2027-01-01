<?php
declare(strict_types=1);
/**
 * L'app ritira il premio tenuto da parte con la lista d'attesa (assaggio sul telefono).
 * POST JSON {token}                 -> 200 {"spazzole":120,"dono":"cerchi-pisa","stelle":3} oppure 204 se non c'è niente.
 * POST JSON {token, azione:"preso"} -> 204: da mandare DOPO aver salvato il premio nel profilo; da lì in poi non si ritira più.
 * token = ID token di Firebase del giocatore, con email verificata (la stessa della lista). L'app non manda Origin: qui non si chiede.
 * Altre risposte: 400 richiesta sbagliata, 401 accesso non valido, 405, 503.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/Accesso.php';
require_once __DIR__ . '/../cms/DoniAttesa.php';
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
$d = json_decode((string)file_get_contents('php://input', false, null, 0, 8000), true);
if (!is_array($d) || !is_string($d['token'] ?? null) || !in_array($d['azione'] ?? '', ['', 'preso'], true)) {
    $esci(400);
}
if (db() === null || !db()->tabellaEsiste('doni_attesa')) {
    $esci(503);
}
try {
    $chi = Accesso::verificaToken($d['token']);
} catch (Throwable $ex) {
    $esci(401);
}
$email = strtolower(trim((string)($chi['email'] ?? '')));
if (($chi['email_verified'] ?? false) !== true || $email === '') {
    $esci(401);
}
try {
    if (($d['azione'] ?? '') === 'preso') {
        DoniAttesa::ritirato(db(), $email);
        $esci(204);
    }
    $p = DoniAttesa::daRitirare(db(), $email) ?? $esci(204);
} catch (Throwable $ex) {
    error_log('[dono] ' . $ex->getMessage());
    $esci(503);
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($p);

<?php
declare(strict_types=1);
/**
 * Riceve i pareri della pagina "Il tuo parere" (assets/js/parere.js) e, dalla 0.87, quelli su una singola citta' mandati dal gioco.
 * Salva faccina, testo facoltativo, giorno, lingua, dispositivo e provenienza: mai nome, email o indirizzo IP.
 * Dal gioco, in piu': "citta" (chiave di cms/piste.json, con o senza "-nos"), "cosa" (una di Pareri::COSA, facoltativa) e "ver" ("0.87").
 * Con "citta" il voto vale 3 bella, 2 cosi' cosi', 1 da rifare, e il testo si ferma a 300 caratteri.
 * Le app non mandano Origin: per loro "da":"gioco" è obbligatorio, e "p" ("android" o "quest") dice il dispositivo.
 * Risposte: 204 salvato, 400 campi sbagliati, 422 il testo contiene collegamenti, 429 troppi pareri oggi, 503 database assente.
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
$d = json_decode((string)file_get_contents('php://input', false, null, 0, 8000), true);
if (!Limite::ammessa(is_array($d) ? $d : null)) {
    $esci(403);
}
$voto = is_array($d) ? ($d['v'] ?? null) : null;
if (!in_array($voto, [1, 2, 3], true) || !is_string($d['t'] ?? '')) {
    $esci(400);
}
$citta = '';
$cosa = '';
$versione = '';
if (($d['citta'] ?? '') !== '') {
    $citta = is_string($d['citta']) ? Pareri::citta($d['citta']) : '';
    $cosa = $d['cosa'] ?? '';
    if ($citta === '' || !($cosa === '' || (is_string($cosa) && isset(Pareri::COSA[$cosa])))) {
        $esci(400);
    }
    $versione = is_string($d['ver'] ?? null) && preg_match('/^\d{1,2}\.\d{1,3}(\.\d{1,3})?$/D', $d['ver']) ? $d['ver'] : '';
}
// casella nascosta riempita o invio in meno di un secondo: è un programma, si risponde come se fosse andato
if (($d['sito'] ?? '') !== '' || (int)($d['ms'] ?? 0) < 1000) {
    $esci(204);
}
$testo = Pareri::pulisci($d['t'] ?? '', $citta !== '' ? 300 : 600);
if (Pareri::haCollegamenti($testo)) {
    $esci(422);
}
// un limite a testa, cosi' uno solo non riempie i posti del giorno; le citta' sono dodici, quindi li' sta piu' largo
if (!($citta !== '' ? Limite::passa('parere_citta', 20) : Limite::passa('parere', 10))) {
    $esci(429);
}
if (db() === null) {
    $esci(503);
}
try {
    $esci(Pareri::salva(db(), $voto, $testo, [
        'lingua' => in_array($d['l'] ?? '', cfg('lingue'), true) ? $d['l'] : '',
        'dispositivo' => ['android' => 'telefono', 'quest' => 'visore'][is_string($d['p'] ?? null) ? $d['p'] : ''] ?? (preg_match('/Quest|OculusBrowser|Pico/i', $agente) ? 'visore' : (preg_match('/Android|iPhone|iPad|iPod|Mobile/i', $agente) ? 'telefono' : 'computer')),
        'da' => ($d['da'] ?? '') === 'gioco' ? 'gioco' : 'sito',
        'citta' => $citta,
        'cosa' => $cosa,
        'versione' => $versione,
    ]) ? 204 : 429);
} catch (Throwable $ex) {
    error_log('[parere] ' . $ex->getMessage());
    $esci(503);
}

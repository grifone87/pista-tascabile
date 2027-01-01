<?php
declare(strict_types=1);
/**
 * Riassunto anonimo di una gara contro il computer, mandato dal gioco a fine gara (browser, Android, Quest). Serve a migliorare il gioco.
 * Il gioco non lo manda se "Conteggi anonimi" è spento o se c'è il segno noncontare.
 * POST JSON, al massimo 6 KB, solo numeri interi:
 *   {"f":1, "v":"0.99", "p":"browser|android|quest", "c":"sestri-levante", "cat":"gt", "g":10, "posto":1, "fps":60,
 *    "t":[[tempo del giocatore, tempo dell'altra auto, distacco al traguardo], ...],   una riga per giro, in millesimi; distacco positivo = giocatore davanti; 0 = tempo mancante
 *    "u":[uscite del giocatore, uscite dell'altra auto], "k":[da 1 a 12 numeri di regolazione della gara]}
 * Formato 2 ("f":2), in più:
 *    ogni riga di "t" ha un quarto numero, i millesimi passati fuori pista in quel giro;
 *    "x":[[giro, punto della pista da 0 a 1000], ...] un'uscita per riga (al massimo 100), "com":"tasti" comando usato (lettere minuscole), "ai":0-9 livello di aiuto alla guida,
 *    "pr":1 se è la prima gara dopo un'installazione, "la":1 se la gara è stata lasciata (allora "posto" può essere 0 e "t" vuoto),
 *    "voto": 3 bella, 2 così così, 1 da rifare, 0 o assente se non risponde, "ta": numero della tabella di regolazione in uso, 0 o assente se è quella del gioco.
 * Niente nome, soprannome, email, codice del profilo o del dispositivo: i campi in più si buttano. Si salva il giorno, non l'ora né l'indirizzo IP.
 * Risposte: 204 salvata, 400 formato sbagliato, 429 troppe oggi, 503 database assente. Il gioco non riprova e non avvisa.
 * GET ?dopo=<id>: elenco per l'analisi, solo per la GitHub Action del repository privato (cms/GitHubOidc.php), come conta/totali.php.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/GareFatte.php';
require_once __DIR__ . '/../cms/Limite.php';
require_once __DIR__ . '/../cms/GitHubOidc.php';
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
if ($metodo === 'GET') {
    try {
        GitHubOidc::verifica((string)($_SERVER['HTTP_X_TOKEN_GITHUB'] ?? ''));
    } catch (Throwable) {
        $esci(403);
    }
} else {
    $corpo = (string)file_get_contents('php://input', false, null, 0, 6001);
    $gara = strlen($corpo) > 6000 ? null : GareFatte::leggi(json_decode($corpo, true));
    if ($gara === null) {
        $esci(400);
    }
}
try {
    if (db() === null || !db()->tabellaEsiste('gare_fatte')) {
        $esci(503);
    }
    if ($metodo === 'GET') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['gare' => GareFatte::elenco(db(), max(0, (int)($_GET['dopo'] ?? 0)))]);
        exit;
    }
    // largo: da una casa o da una scuola possono giocare in tanti
    $esci(Limite::passa('gara', 300) && GareFatte::salva(db(), $gara) ? 204 : 429);
} catch (Throwable $ex) {
    error_log('[gara] ' . $ex->getMessage());
    $esci(503);
}

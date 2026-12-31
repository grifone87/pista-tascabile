<?php
declare(strict_types=1);
/**
 * Dà il file delle app (pagina "Scarica le app").
 * modo "iscrizione": POST JSON {token, app: android|quest, eta: true, l} -> 200 {"url": ...}. Il token è di Firebase, con email confermata; non si salva niente di chi scarica.
 * modo "aperto": GET ?app=android&l=it -> 302 verso il file.
 * Risposte: 400 campi sbagliati, 401 accesso non valido, 404 pagina spenta, 429 troppi scaricamenti oggi, 503 magazzino non configurato.
 */
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/Accesso.php';
require_once __DIR__ . '/../cms/Limite.php';
require_once __DIR__ . '/../cms/Scarica.php';
intestazioni_sicurezza();
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$esci = function (int $codice): never {
    http_response_code($codice);
    exit;
};
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && isset($_GET['stato'])) { // per controllare il magazzino da fuori, anche a pagina spenta
    Limite::passa('scarica_stato', 20) || $esci(429);
    header('Content-Type: text/plain; charset=utf-8');
    echo Scarica::stato();
    exit;
}
$dati = Scarica::dati() ?? $esci(404);
$aperto = $dati['modo'] === 'aperto';
if (($_SERVER['REQUEST_METHOD'] ?? '') !== ($aperto ? 'GET' : 'POST')) {
    header('Allow: ' . ($aperto ? 'GET' : 'POST'));
    $esci(405);
}
if ($aperto) {
    $d = $_GET;
} else {
    $origine = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
    if (!$origine || $origine !== parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
        $esci(403);
    }
    $d = json_decode((string)file_get_contents('php://input', false, null, 0, 8000), true);
}
$app = is_array($d) ? ($d['app'] ?? '') : '';
if (!in_array($app, ['android', 'quest'], true) || (!$aperto && (($d['eta'] ?? false) !== true || !is_string($d['token'] ?? null)))) {
    $esci(400);
}
if (!$aperto) {
    try {
        $chi = Accesso::verificaToken($d['token']);
    } catch (Throwable $ex) {
        $esci(401);
    }
    if (($chi['email_verified'] ?? false) !== true || ($chi['email'] ?? '') === '') {
        $esci(401);
    }
}
$url = Scarica::indirizzo($dati, $app) ?? $esci(503);
if (!Limite::passa('scarica', 20)) {
    $esci(429);
}
Scarica::conta(db(), $app, (string)$dati['versione'], in_array($d['l'] ?? '', cfg('lingue'), true) ? $d['l'] : '');
if ($aperto) {
    header('Location: ' . $url, true, 302);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['url' => $url], JSON_UNESCAPED_SLASHES);

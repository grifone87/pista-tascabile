<?php
declare(strict_types=1);
/**
 * Pagine pubbliche degli articoli: elenco e articolo singolo.
 * Ci si arriva da {lingua}/{sezione}/index.php, che imposta $LINGUA.
 */
require_once __DIR__ . '/avvio.php';
require_once __DIR__ . '/Pagine.php';

$lingua = in_array($LINGUA ?? '', cfg('lingue'), true) ? $LINGUA : 'it';
intestazioni_sicurezza();
header('Content-Type: text/html; charset=utf-8');

$percorso = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$base = '/' . $lingua . '/' . cfg('sezione')[$lingua] . '/';
$pos = strpos($percorso, $base);
$resto = $pos === false ? '' : trim(substr($percorso, $pos + strlen($base)), '/');
if ($resto === 'index.php') {
    $resto = '';
}
$art = articoli();
$pronto = $art !== null && $art->pronto();

if ($resto === '') {
    // l'indirizzo dell'elenco finisce sempre con la barra
    if ($pos !== false && !str_ends_with($percorso, '/')) {
        header('Location: ' . url_articolo($lingua), true, 301);
        exit;
    }
    $pagina = max(1, (int)($_GET['p'] ?? 1));
    echo Pagine::elenco($lingua, $pronto ? $art : null, $pagina);
    exit;
}

if (!preg_match('/^[a-z0-9-]{1,120}$/', $resto)) {
    http_response_code(404);
    echo Pagine::nonTrovato($lingua);
    exit;
}
$a = $pronto ? $art->perSlug($lingua, $resto) : null;
if ($a === null) {
    http_response_code(404);
    echo Pagine::nonTrovato($lingua);
    exit;
}
if (!str_ends_with($percorso, '/')) {
    header('Location: ' . url_articolo($lingua, $a['slug']), true, 301);
    exit;
}
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', strtotime($a['aggiornato_il'])) . ' GMT');
echo Pagine::articolo($a, $art);
if (!preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget/i', $_SERVER['HTTP_USER_AGENT'] ?? 'bot')) {
    $art->contaVista((int)$a['id']);
}

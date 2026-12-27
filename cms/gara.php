<?php
declare(strict_types=1);
/**
 * Pagine vive: classifiche e sfida della settimana.
 * Ci si arriva da {lingua}/{cartella}/index.php, che imposta $LINGUA e $PAGINA.
 */
require_once __DIR__ . '/avvio.php';
require_once __DIR__ . '/Pagine.php';
require_once __DIR__ . '/Gara.php';
require_once __DIR__ . '/PagineGara.php';

$lingua = in_array($LINGUA ?? '', cfg('lingue'), true) ? $LINGUA : 'it';
$pagina = ($PAGINA ?? '') === 'sfida' ? 'sfida' : 'classifiche';
intestazioni_sicurezza();
header('Content-Type: text/html; charset=utf-8');
$percorso = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$giusto = '/' . $lingua . '/' . PagineGara::CARTELLA[$pagina][$lingua] . '/';
if ($percorso !== $giusto && $percorso !== $giusto . 'index.php') {
    if (rtrim($percorso, '/') === rtrim($giusto, '/')) {
        header('Location: ' . PagineGara::url($pagina, $lingua), true, 301);
        exit;
    }
    http_response_code(404);
    echo Pagine::nonTrovato($lingua);
    exit;
}
header('Cache-Control: public, max-age=300');
echo $pagina === 'sfida' ? PagineGara::sfida($lingua) : PagineGara::classifiche($lingua);

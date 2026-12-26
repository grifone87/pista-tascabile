<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
require_once __DIR__ . '/../cms/Pagine.php';
Accesso::richiedi();
$art = articoli();
$a = $art && $art->pronto() ? $art->perId((int)($_GET['id'] ?? 0)) : null;
if ($a === null) {
    http_response_code(404);
    exit('Articolo non trovato.');
}
header('Content-Type: text/html; charset=utf-8');
echo Pagine::articolo($a, $art, true);

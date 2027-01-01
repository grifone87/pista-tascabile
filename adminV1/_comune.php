<?php
declare(strict_types=1);
/** Parti comuni dell'area riservata. Non si apre da solo. */
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../cms/avvio.php';
require_once __DIR__ . '/../cms/Accesso.php';
require_once __DIR__ . '/../cms/Aggiorna.php';

function adm_testa(string $titolo, ?array $utente = null, string $attiva = ''): string
{
    $voci = ['index.php' => 'Riepilogo', 'pareri.php' => 'Pareri', 'avvisami.php' => 'Vogliono provare', 'citta.php' => 'Città richieste', 'valori.php' => 'Valori del gioco', 'articoli.php' => 'Articoli', 'articolo.php' => 'Nuovo articolo'];
    $menu = '';
    if ($utente) {
        foreach ($voci as $f => $n) {
            $menu .= '<a href="/adminV1/' . $f . '"' . ($attiva === $f ? ' aria-current="page"' : '') . '>' . e($n) . '</a>';
        }
        $menu .= '<form method="post" action="/adminV1/esci.php">' . Accesso::campoCsrf() . '<button class="link">Esci (' . e($utente['email']) . ')</button></form>';
    }
    return '<!DOCTYPE html><html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow"><title>' . e($titolo) . ' · Area riservata</title>
<link rel="icon" href="/assets/logo.svg" type="image/svg+xml"><link rel="stylesheet" href="/adminV1/admin.css?v=1"></head><body>
<header class="adm-barra"><a class="adm-marchio" href="/adminV1/index.php"><img src="/assets/logo.svg" alt="" width="30" height="30"> Italy Slot Car <small>area riservata</small></a><nav>' . $menu . '</nav></header><main class="adm">';
}

function adm_piede(): string
{
    // segna questo browser come "redazione": le sue visite agli articoli non contano come letture
    return '</main><script>try{localStorage.setItem("pt_redazione","1")}catch(e){}</script></body></html>';
}

function adm_avviso(string $testo, string $tipo = 'ok'): string
{
    return '<p class="avviso ' . $tipo . '" role="status">' . e($testo) . '</p>';
}

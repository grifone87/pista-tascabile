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

// Rete di sicurezza se il cron non gira: quando nel repository ci sono task non ancora
// applicati al database, la prima visita all'elenco li applica (uno alla volta, con blocco).
if ($resto === '' && db() !== null) {
    try {
        $nFile = count(glob(CMS_RADICE . '/cli/tasks/*.php') ?: []);
        $nFatti = $pronto && db()->tabellaEsiste('deploy_tasks') ? (int)db()->valore("SELECT COUNT(*) FROM deploy_tasks WHERE tipo = 'task'") : -1;
        if ($nFatti < $nFile) {
            $blocco = @fopen(sys_get_temp_dir() . '/pt_aggiorna_' . md5(__DIR__) . '.lock', 'c');
            if ($blocco && flock($blocco, LOCK_EX | LOCK_NB)) {
                require_once __DIR__ . '/Aggiorna.php';
                @set_time_limit(60);
                $esito = Aggiorna::esegui(db());
                foreach ($esito['errori'] as $er) {
                    error_log('[cms] task: ' . $er);
                }
                flock($blocco, LOCK_UN);
                $pronto = $art !== null && $art->pronto();
            }
        }
    } catch (Throwable $ex) {
        error_log('[cms] aggiornamento non riuscito: ' . $ex->getMessage());
    }
}

// passaggi dei robot AI e dei motori sulle pagine degli articoli: solo totali del giorno (si leggono nel Riepilogo)
if (db() !== null && preg_match('/GPTBot|OAI-SearchBot|ChatGPT-User|ClaudeBot|Claude-User|Claude-SearchBot|PerplexityBot|Perplexity-User|Googlebot|bingbot|Applebot|meta-externalagent|CCBot/i', $_SERVER['HTTP_USER_AGENT'] ?? '', $mb)) {
    try {
        db()->esegui('INSERT INTO passaggi_robot (giorno, robot, n) VALUES (:g, :r, 1) ON DUPLICATE KEY UPDATE n = n + 1', ['g' => date('Y-m-d'), 'r' => strtolower($mb[0])]);
    } catch (Throwable $ex) {
        error_log('[cms] passaggi_robot: ' . $ex->getMessage());
    }
}

if ($resto === '') {
    // l'indirizzo dell'elenco finisce sempre con la barra
    if ($pos !== false && !str_ends_with($percorso, '/')) {
        header('Location: ' . url_articolo($lingua), true, 301);
        exit;
    }
    $pagina = max(1, (int)($_GET['p'] ?? 1));
    echo Pagine::elenco($lingua, $pronto ? $art : null, $pagina);
    // articoli programmati appena usciti: l'avviso ai motori parte dopo aver risposto a chi visita
    if ($pronto && db()->tabellaEsiste('indexnow_pings')) {
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }
        $blocco = @fopen(sys_get_temp_dir() . '/pt_ping_' . md5(__DIR__) . '.lock', 'c');
        if ($blocco && flock($blocco, LOCK_EX | LOCK_NB)) {
            try {
                Ping::usciti(db());
            } catch (Throwable $ex) {
                error_log('[cms] avviso programmati: ' . $ex->getMessage());
            }
            flock($blocco, LOCK_UN);
        }
    }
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
// Lettura: la segnala il browser di una persona dopo qualche secondo sulla pagina (vedi Pagine::articolo).
// Bot, motori di ricerca e controlli automatici non eseguono lo script, quindi non contano.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_SERVER['HTTP_X_LETTURA'] ?? '') === '1' && !preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget|headless/i', $_SERVER['HTTP_USER_AGENT'] ?? 'bot')) {
        $art->contaVista((int)$a['id']);
    }
    http_response_code(204);
    exit;
}
if (!str_ends_with($percorso, '/')) {
    header('Location: ' . url_articolo($lingua, $a['slug']), true, 301);
    exit;
}
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', strtotime($a['aggiornato_il'])) . ' GMT');
echo Pagine::articolo($a, $art);

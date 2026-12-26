<?php
declare(strict_types=1);
/**
 * Dopo ogni deploy: applica al database migration e task non ancora eseguiti.
 * Idempotente, pensato per il cron di Plesk (vedi docs/infrastruttura.md).
 *
 *   php cli/post-deploy.php            applica quello che manca
 *   php cli/post-deploy.php --dry-run  elenca cosa verrebbe eseguito
 *   php cli/post-deploy.php --list     storico dei task applicati
 *   php cli/post-deploy.php --quiet    per il cron: stampa solo se accade qualcosa
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../cms/avvio.php';
require __DIR__ . '/../cms/Aggiorna.php';

$arg = array_slice($argv, 1);
$quiet = in_array('--quiet', $arg, true);
$db = db();
if ($db === null) {
    if (!$quiet) {
        fwrite(STDERR, "Database non configurato o non raggiungibile (config/locale.php).\n");
    }
    exit($quiet ? 0 : 1);
}
if (in_array('--list', $arg, true)) {
    if (!$db->tabellaEsiste('deploy_tasks')) {
        echo "Nessun task eseguito.\n";
        exit(0);
    }
    foreach ($db->righe('SELECT * FROM deploy_tasks ORDER BY eseguito_il') as $r) {
        echo "{$r['eseguito_il']}  {$r['nome']}  {$r['esito']}\n";
    }
    exit(0);
}
$r = Aggiorna::esegui($db, in_array('--dry-run', $arg, true));
foreach ($r['in_attesa'] as $n) {
    echo "in attesa: $n\n";
}
foreach ($r['fatti'] as $n) {
    echo "fatto: $n\n";
}
foreach ($r['errori'] as $n) {
    fwrite(STDERR, "ERRORE: $n\n");
}
if (!$quiet && !$r['in_attesa'] && !$r['fatti'] && !$r['errori']) {
    echo "Niente da fare.\n";
}
exit($r['errori'] ? 1 : 0);

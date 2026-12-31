<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
require_once __DIR__ . '/../cms/Pareri.php';
$utente = Accesso::richiedi();
$db = db();
$pronto = $db !== null && $db->tabellaEsiste('pareri');
$avviso = '';
if ($pronto && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    Accesso::controllaCsrf();
    $db->esegui('DELETE FROM pareri WHERE id = :i', ['i' => (int)($_POST['cancella'] ?? 0)]);
    $avviso = adm_avviso('Parere cancellato.');
}
echo adm_testa('Pareri', $utente, 'pareri.php');
echo '<h1>Pareri dei giocatori</h1>' . $avviso;
if (!$pronto) {
    echo adm_avviso('La tabella dei pareri non c\'è ancora: apri il Riepilogo una volta.', 'errore') . adm_piede();
    exit;
}
Pareri::cancellaVecchi($db);
$conCitta = Pareri::perCitta($db);
$citta = Pareri::nomiCitta();
$scelta = $conCitta && is_string($_GET['citta'] ?? null) && isset($citta[$_GET['citta']]) ? $_GET['citta'] : '';
$soloGioco = $conCitta ? " WHERE citta = ''" : '';
$nomi = [3 => 'Sì, molto', 2 => 'Così così', 1 => 'No'];
$nomiCitta = [3 => 'Bella', 2 => 'Così così', 1 => 'Da rifare'];
$tot = [3 => 0, 2 => 0, 1 => 0];
foreach ($db->righe("SELECT voto, COUNT(*) AS n FROM pareri$soloGioco GROUP BY voto") as $r) {
    $tot[(int)$r['voto']] = (int)$r['n'];
}
$per = [];
foreach ($conCitta ? $db->righe("SELECT citta, voto, cosa, COUNT(*) AS n FROM pareri WHERE citta <> '' GROUP BY citta, voto, cosa") : [] as $r) {
    $p = $per[$r['citta']] ?? ['n' => 0, 'voti' => [3 => 0, 2 => 0, 1 => 0], 'cosa' => []];
    $p['n'] += (int)$r['n'];
    $p['voti'][(int)$r['voto']] += (int)$r['n'];
    if ($r['cosa'] !== '') {
        $p['cosa'][$r['cosa']] = ($p['cosa'][$r['cosa']] ?? 0) + (int)$r['n'];
    }
    $per[$r['citta']] = $p;
}
// prima le citta' con piu' "da rifare"
uasort($per, static fn(array $a, array $b): int => [$b['voti'][1], $b['n']] <=> [$a['voti'][1], $a['n']]);
$righe = $scelta !== ''
    ? $db->righe('SELECT * FROM pareri WHERE citta = :c ORDER BY id DESC LIMIT 200', ['c' => $scelta])
    : $db->righe('SELECT * FROM pareri ORDER BY id DESC LIMIT 200');
?>
<h2>Il gioco in generale</h2>
<div class="carte">
<?php foreach ($nomi as $v => $n): ?>  <div class="carta"><b><?= $tot[$v] ?></b><span><?= e($n) ?></span></div>
<?php endforeach; ?></div>
<h2>Città per città</h2>
<p class="aiuto">Arrivano dal gioco, da chi ha corso in quella città. In cima quelle con più «da rifare».</p>
<div class="tabella"><table><tr><th>Città</th><th>Pareri</th><th>Bella</th><th>Così così</th><th>Da rifare</th><th>Cosa sistemare</th></tr>
<?php foreach ($per as $c => $p): arsort($p['cosa']); ?>
  <tr><td><a href="?citta=<?= e((string)$c) ?>#elenco"><?= e($citta[$c] ?? (string)$c) ?></a></td><td><?= $p['n'] ?></td><td><?= $p['voti'][3] ?></td><td><?= $p['voti'][2] ?></td><td><?= $p['voti'][1] ?></td>
  <td><?= e(implode(', ', array_map(static fn(string $k, int $n): string => (Pareri::COSA[$k] ?? $k) . ' ' . $n, array_keys($p['cosa']), $p['cosa']))) ?></td></tr>
<?php endforeach; if (!$per): ?><tr><td colspan="6" class="aiuto">Ancora nessun parere su una città.</td></tr><?php endif; ?>
</table></div>
<h2 id="elenco"><?= $scelta !== '' ? 'Pareri su ' . e($citta[$scelta]) : 'Tutti i pareri' ?></h2>
<?php if ($scelta !== ''): ?><p><a href="pareri.php#elenco">Mostra tutti</a></p>
<?php endif; ?>
<div class="tabella"><table><tr><th>Giorno</th><th>Su cosa</th><th>Voto</th><th>Cosa sistemare</th><th>Da dove</th><th></th></tr>
<?php foreach ($righe as $r): $c = (string)($r['citta'] ?? ''); $k = (string)($r['cosa'] ?? ''); ?>
  <tr><td><?= e($r['giorno']) ?></td><td><?= e($c !== '' ? ($citta[$c] ?? $c) : 'Il gioco') ?></td><td><?= e(($c !== '' ? $nomiCitta : $nomi)[(int)$r['voto']] ?? '') ?></td><td style="overflow-wrap:anywhere"><?= $k !== '' ? '<b>' . e(Pareri::COSA[$k] ?? $k) . '</b> ' : '' ?><?= $r['testo'] !== '' ? e($r['testo']) : ($k === '' ? '<span class="aiuto">solo voto</span>' : '') ?></td><td class="aiuto"><?= e(implode(', ', array_filter([$r['da'], $r['versione'] ?? '', $r['dispositivo'], $r['lingua']], static fn(string $x): bool => $x !== ''))) ?></td>
  <td><form method="post"><?= Accesso::campoCsrf() ?><button class="link" name="cancella" value="<?= (int)$r['id'] ?>">Cancella</button></form></td></tr>
<?php endforeach; if (!$righe): ?><tr><td colspan="6" class="aiuto">Ancora nessun parere.</td></tr><?php endif; ?>
</table></div>
<p class="aiuto">Sono anonimi e si cancellano da soli dopo dodici mesi. Se in un testo trovi nomi, email o numeri di telefono, cancellalo. Si vedono gli ultimi 200.</p>
<?= adm_piede() ?>

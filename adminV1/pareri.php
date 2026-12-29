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
$nomi = [3 => 'Sì, molto', 2 => 'Così così', 1 => 'No'];
$tot = [3 => 0, 2 => 0, 1 => 0];
foreach ($db->righe('SELECT voto, COUNT(*) AS n FROM pareri GROUP BY voto') as $r) {
    $tot[(int)$r['voto']] = (int)$r['n'];
}
$righe = $db->righe('SELECT * FROM pareri ORDER BY id DESC LIMIT 200');
?>
<div class="carte">
<?php foreach ($nomi as $v => $n): ?>  <div class="carta"><b><?= $tot[$v] ?></b><span><?= e($n) ?></span></div>
<?php endforeach; ?></div>
<div class="tabella"><table><tr><th>Giorno</th><th>Gli è piaciuto?</th><th>Cosa cambierebbe</th><th>Da dove</th><th></th></tr>
<?php foreach ($righe as $r): ?>
  <tr><td><?= e($r['giorno']) ?></td><td><?= e($nomi[(int)$r['voto']] ?? '') ?></td><td><?= $r['testo'] !== '' ? e($r['testo']) : '<span class="aiuto">solo faccina</span>' ?></td><td class="aiuto"><?= e($r['da'] . ', ' . $r['dispositivo'] . ', ' . $r['lingua']) ?></td>
  <td><form method="post"><?= Accesso::campoCsrf() ?><button class="link" name="cancella" value="<?= (int)$r['id'] ?>">Cancella</button></form></td></tr>
<?php endforeach; if (!$righe): ?><tr><td colspan="5" class="aiuto">Ancora nessun parere.</td></tr><?php endif; ?>
</table></div>
<p class="aiuto">Sono anonimi e si cancellano da soli dopo dodici mesi. Se in un testo trovi nomi, email o numeri di telefono, cancellalo. Si vedono gli ultimi 200.</p>
<?= adm_piede() ?>

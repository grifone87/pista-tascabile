<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
require_once __DIR__ . '/../cms/Avvisami.php';
$utente = Accesso::richiedi();
$db = db();
$pronto = $db !== null && $db->tabellaEsiste('avvisami');
$avviso = '';
if ($pronto && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    Accesso::controllaCsrf();
    Avvisami::togli($db, (string)($_POST['togli'] ?? ''));
    $avviso = adm_avviso('Iscritto cancellato.');
}
echo adm_testa('Vogliono provare le app', $utente, 'avvisami.php');
echo '<h1>Vogliono provare le app</h1>' . $avviso;
if (!$pronto) {
    echo adm_avviso('La tabella non c\'è ancora: apri il Riepilogo una volta.', 'errore') . adm_piede();
    exit;
}
Avvisami::cancellaVecchi($db);
$righe = $db->righe('SELECT * FROM avvisami ORDER BY iscritto_il DESC');
$solo = fn(string $k) => array_column(array_filter($righe, fn($r) => (int)$r[$k] === 1), 'email');
?>
<div class="carte">
  <div class="carta"><b><?= count($righe) ?></b><span>iscritti</span></div>
  <div class="carta"><b><?= count($solo('android')) ?></b><span>per Android</span></div>
  <div class="carta"><b><?= count($solo('quest')) ?></b><span>per Quest 3</span></div>
</div>
<?php foreach (['android' => 'Android (da incollare nell’elenco dei tester di Google Play)', 'quest' => 'Quest 3'] as $k => $n): if ($solo($k)): ?>
<p><label>Indirizzi <?= e($n) ?><br><textarea readonly rows="3" style="width:100%" onclick="this.select()"><?= e(implode(', ', $solo($k))) ?></textarea></label></p>
<?php endif; endforeach; ?>
<div class="tabella"><table><tr><th>Iscritto il</th><th>Email</th><th>Dove</th><th>Lingua</th><th>Da</th><th></th></tr>
<?php foreach ($righe as $r): ?>
  <tr><td><?= e(substr($r['iscritto_il'], 0, 16)) ?></td><td><?= e($r['email']) ?></td><td><?= e(implode(', ', array_filter([(int)$r['android'] ? 'Android' : '', (int)$r['quest'] ? 'Quest 3' : '']))) ?></td><td><?= e($r['lingua']) ?></td><td><?= $r['testo'] === Avvisami::TESTO_GIOCO ? 'gioco' : 'sito' ?></td>
  <td><form method="post"><?= Accesso::campoCsrf() ?><button class="link" name="togli" value="<?= e($r['email']) ?>">Cancella</button></form></td></tr>
<?php endforeach; if (!$righe): ?><tr><td colspan="6" class="aiuto">Ancora nessuno.</td></tr><?php endif; ?>
</table></div>
<p class="aiuto">Hanno detto sì solo agli avvisi sulle versioni di prova: niente altre email. Se scrivi a mano, metti gli indirizzi in copia nascosta (Ccn).</p>
<?= adm_piede() ?>

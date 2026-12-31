<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
require_once __DIR__ . '/../cms/CittaRichieste.php';
require_once __DIR__ . '/../cms/VotiCitta.php';
$utente = Accesso::richiedi();
$db = db();
$pronto = $db !== null && $db->tabellaEsiste('citta_richieste');
$avviso = '';
if ($pronto && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    Accesso::controllaCsrf();
    $db->esegui('DELETE FROM citta_richieste WHERE chiave = :c', ['c' => (string)($_POST['cancella'] ?? '')]);
    $avviso = adm_avviso('Richieste cancellate.');
}
echo adm_testa('Città richieste', $utente, 'citta.php');
echo '<h1>Città richieste</h1>' . $avviso;
if (!$pronto) {
    echo adm_avviso('La tabella non c\'è ancora: apri il Riepilogo una volta.', 'errore') . adm_piede();
    exit;
}
CittaRichieste::cancellaVecchie($db);
$righe = CittaRichieste::elenco($db);
$voti = $db->tabellaEsiste('voti_citta') ? VotiCitta::totali($db) : [];
arsort($voti);
?>
<?php if ($voti): ?><h2>Voti dal gioco</h2>
<div class="carte">
<?php foreach ($voti as $c => $n): ?>  <div class="carta"><b><?= $n ?></b><span><?= e(VotiCitta::CITTA[$c]) ?></span></div>
<?php endforeach; ?></div>
<p class="aiuto">Vota solo chi è iscritto, scegliendo fra queste città. Sono totali: non si sa chi ha votato.</p>
<h2>Richieste dal sito</h2>
<?php endif; ?>
<div class="carte">
  <div class="carta"><b><?= (int)$db->valore('SELECT COUNT(*) FROM citta_richieste') ?></b><span>richieste</span></div>
  <div class="carta"><b><?= count($righe) ?></b><span>città diverse</span></div>
</div>
<div class="tabella"><table><tr><th>Città</th><th>Richieste</th><th>Ultima</th><th>Lingue</th><th></th></tr>
<?php foreach ($righe as $r): ?>
  <tr><td><?= e($r['citta']) ?></td><td><b><?= (int)$r['n'] ?></b></td><td><?= e($r['ultima']) ?></td><td class="aiuto"><?= e((string)$r['lingue']) ?></td>
  <td><form method="post"><?= Accesso::campoCsrf() ?><button class="link" name="cancella" value="<?= e($r['chiave']) ?>">Cancella</button></form></td></tr>
<?php endforeach; if (!$righe): ?><tr><td colspan="5" class="aiuto">Ancora nessuna richiesta.</td></tr><?php endif; ?>
</table></div>
<p class="aiuto">Sono anonime: ogni visitatore può mandarne al massimo cinque al giorno, e si cancellano dopo 24 mesi. Maiuscole, accenti e nomi stranieri (Venice, Venedig) contano come la stessa città.</p>
<?= adm_piede() ?>

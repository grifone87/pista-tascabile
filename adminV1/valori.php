<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
require_once __DIR__ . '/../cms/ValoriGioco.php';
$utente = Accesso::richiedi();
$db = db();
$pronto = $db !== null && $db->tabellaEsiste('valori_in_uso');
$avviso = '';
if ($pronto && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    Accesso::controllaCsrf();
    $n = (int)($_POST['usa'] ?? -1);
    $avviso = $n >= 0 && ValoriGioco::usa($db, $n)
        ? adm_avviso($n ? "Tabella $n in uso: vale dalla prossima apertura del gioco." : 'Il gioco torna ai suoi valori dalla prossima apertura.')
        : adm_avviso('Tabella non valida: non ho cambiato niente.', 'errore');
}
echo adm_testa('Valori del gioco', $utente, 'valori.php');
echo '<h1>Valori del gioco</h1>' . $avviso;
if (!$pronto) {
    echo adm_avviso('La tabella non c\'è ancora: apri il Riepilogo una volta.', 'errore') . adm_piede();
    exit;
}
$uso = ValoriGioco::inUso($db);
$righe = $db->righe('SELECT * FROM valori_gioco ORDER BY n DESC');
$num = fn($x) => str_replace('.', ',', (string)$x);
$tasto = fn(int $n, string $t) => '<form method="post">' . Accesso::campoCsrf() . '<button class="btn" name="usa" value="' . $n . '">' . e($t) . '</button></form>';
?>
<p><?= $uso ? 'In uso: <b>tabella ' . $uso . '</b>' : 'In uso: <b>i valori scritti nel gioco</b>' ?></p>
<?= $uso ? $tasto(0, 'Torna ai valori del gioco') : '' ?>
<?php foreach ($righe as $r): $n = (int)$r['n']; $v = json_decode($r['valori'], true); ?>
<div class="carta" style="margin-top:16px">
  <h2 style="margin-top:0">Tabella <?= $n ?><?= $n === $uso ? ' · in uso' : '' ?></h2>
  <p class="aiuto">Proposta il <?= e(date('d/m/Y H:i', strtotime($r['creato_il']))) ?></p>
  <p><?= e($r['nota']) ?></p>
  <p><?= implode('<br>', array_map(fn($k, $x) => e("valore $k: " . (isset(ValoriGioco::NEL_GIOCO[$k]) ? $num(ValoriGioco::NEL_GIOCO[$k]) : 'spento') . ' → ' . $num($x)), array_keys($v), $v)) ?></p>
  <?= $n === $uso ? '' : $tasto($n, 'Usa questa') ?>
</div>
<?php endforeach; if (!$righe): ?><p>Ancora nessuna proposta.</p><?php endif; ?>
<p class="aiuto">Le proposte non cambiano niente finché non tocchi "Usa questa". Per tornare indietro tocca la tabella di prima.</p>
<?= adm_piede() ?>

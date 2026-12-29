<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
$utente = Accesso::richiedi();
$art = articoli();
$lingua = in_array($_GET['lingua'] ?? '', cfg('lingue'), true) ? $_GET['lingua'] : null;

echo adm_testa('Articoli', $utente, 'articoli.php');
echo '<h1>Articoli</h1>';
if (isset($_GET['eliminato'])) {
    echo adm_avviso('Articolo eliminato.');
}
if ($art === null || !$art->pronto()) {
    echo adm_avviso('Il database non è pronto: apri il Riepilogo per vedere cosa manca.', 'errore') . adm_piede();
    exit;
}
echo '<div class="filtri"><a href="articoli.php"' . ($lingua === null ? ' aria-current="true"' : '') . '>Tutte le lingue</a>';
foreach (cfg('lingue') as $l) {
    echo '<a href="articoli.php?lingua=' . $l . '"' . ($lingua === $l ? ' aria-current="true"' : '') . '>' . strtoupper($l) . '</a>';
}
echo '<a class="btn" style="margin-left:auto" href="articolo.php">Nuovo articolo</a></div>';
$righe = $art->tutti($lingua);
?>
<div class="tabella"><table>
<tr><th>Titolo</th><th>Lingua</th><th>Stato</th><th>Pubblicato</th><th>Letture</th><th></th></tr>
<?php foreach ($righe as $a): $pub = $a['stato'] === 'pubblicato'; $prog = $pub && $a['pubblicato_il'] > date('Y-m-d H:i:s'); ?>
<tr>
  <td><a href="articolo.php?id=<?= (int)$a['id'] ?>"><?= e($a['titolo']) ?></a><br><span class="aiuto">/<?= e($a['lingua'] . '/' . cfg('sezione')[$a['lingua']] . '/' . $a['slug']) ?>/</span></td>
  <td><?= strtoupper(e($a['lingua'])) ?></td>
  <td><span class="stato <?= $pub && !$prog ? 'si' : 'forse' ?>"><?= $prog ? 'programmato' : ($pub ? 'pubblicato' : 'bozza') ?></span></td>
  <td><?= e(substr((string)$a['pubblicato_il'], 0, 16)) ?></td>
  <td><?= (int)$a['viste'] ?></td>
  <td><?= $pub ? '<a href="' . e(url_articolo($a['lingua'], $a['slug'])) . '">Apri</a>' : '<a href="anteprima.php?id=' . (int)$a['id'] . '">Anteprima</a>' ?></td>
</tr>
<?php endforeach; if (!$righe): ?><tr><td colspan="6" class="aiuto">Ancora nessun articolo.</td></tr><?php endif; ?>
</table></div>
<?= adm_piede() ?>

<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
$utente = Accesso::richiedi();

$db = db();
$messaggi = [];
if ($db !== null) {
    // come il cron: porta il database allo stato del repository (migration e task mancanti)
    $r = Aggiorna::esegui($db);
    foreach ($r['fatti'] as $f) {
        $messaggi[] = adm_avviso('Eseguito: ' . $f);
    }
    foreach ($r['errori'] as $f) {
        $messaggi[] = adm_avviso('Errore: ' . $f, 'errore');
    }
}
$art = articoli();
$pronto = $art !== null && $art->pronto();

echo adm_testa('Riepilogo', $utente, 'index.php');
echo '<h1>Riepilogo</h1>' . implode('', $messaggi);
if ($db === null) {
    echo adm_avviso('Il database non è configurato o non risponde: controlla config/locale.php sul server.', 'errore');
}
$conta = fn(string $sql) => $pronto ? (int)$db->valore($sql) : 0;
// da quando si conta senza le nostre prove (task a_azzera_nostre_prove)
$da = $pronto ? (string)$db->valore("SELECT MAX(eseguito_il) FROM deploy_tasks WHERE nome LIKE '%_azzera_nostre_prove'") : '';
$da = $da !== '' ? date('d/m/Y, H:i', strtotime($da)) : '';
?>
<div class="carte">
  <div class="carta"><b><?= $conta("SELECT COUNT(*) FROM articoli WHERE stato = 'pubblicato' AND pubblicato_il <= '" . date('Y-m-d H:i:s') . "'") ?></b><span>articoli pubblicati</span></div>
  <div class="carta"><b><?= $conta("SELECT COUNT(*) FROM articoli WHERE stato = 'pubblicato' AND pubblicato_il > '" . date('Y-m-d H:i:s') . "'") ?></b><span>articoli programmati</span></div>
  <div class="carta"><b><?= $conta("SELECT COUNT(*) FROM articoli WHERE stato <> 'pubblicato'") ?></b><span>bozze</span></div>
  <div class="carta"><b><?= $conta('SELECT COALESCE(SUM(viste), 0) FROM articoli') ?></b><span>letture contate dal sito<?= $da !== '' ? ' dal ' . e($da) : '' ?></span></div>
  <div class="carta"><b><?= $conta('SELECT COUNT(*) FROM indexnow_pings') ?></b><span>avvisi ai motori di ricerca</span></div>
</div>

<?php if ($pronto && $db->tabellaEsiste('prove_gioco')):
    $giorni = $db->righe("SELECT giorno, SUM(IF(evento='apre',n,0)) AS apre, SUM(IF(evento='pronto',n,0)) AS pronto, SUM(IF(evento='gara',n,0)) AS gara,
        SUM(IF(evento='apre' AND dispositivo='telefono',n,0)) AS tel FROM prove_gioco GROUP BY giorno ORDER BY giorno DESC LIMIT 14");
    $citta = $db->righe("SELECT citta, SUM(n) AS n FROM prove_gioco WHERE evento='gara' AND citta <> '' AND giorno >= :da GROUP BY citta ORDER BY n DESC", ['da' => date('Y-m-d', strtotime('-29 days'))]); ?>
<h2>Prove del gioco nel browser</h2>
<div class="tabella"><table><tr><th>Giorno</th><th>Gioco aperto</th><th>di cui da telefono</th><th>Gioco caricato</th><th>Gare partite</th></tr>
<?php foreach ($giorni as $g): ?>
  <tr><td><?= e($g['giorno']) ?></td><td><?= (int)$g['apre'] ?></td><td><?= (int)$g['tel'] ?></td><td><?= (int)$g['pronto'] ?></td><td><?= (int)$g['gara'] ?></td></tr>
<?php endforeach; if (!$giorni): ?><tr><td colspan="5" class="aiuto">Ancora nessuna prova contata.</td></tr><?php endif; ?>
</table></div>
<p class="aiuto"><?php if ($da !== ''): ?><b>Si conta dal <?= e($da) ?></b>, quando i totali sono ripartiti da zero per togliere le nostre prove. <?php endif; ?>Conta ogni apertura, non le persone: chi apre il gioco tre volte vale tre. Le prove fatte da questo browser non si contano. Per escludere anche telefono e visore, apri lì una volta <b>italyslotcar.com/it/?noncontare=1</b> (si annulla con <b>?noncontare=0</b>).<?php if ($citta): ?> Città più scelte in 30 giorni: <?= e(implode(', ', array_map(fn($c) => $c['citta'] . ' ' . (int)$c['n'], $citta))) ?>.<?php endif; ?></p>
<?php endif; ?>

<?php if ($pronto && $db->tabellaEsiste('passaggi_robot')):
    $robot = $db->righe('SELECT robot, SUM(n) AS n, MAX(giorno) AS ultimo FROM passaggi_robot WHERE giorno >= :da GROUP BY robot ORDER BY n DESC', ['da' => date('Y-m-d', strtotime('-27 days'))]); ?>
<h2>Robot dei motori e delle AI (28 giorni)</h2>
<div class="tabella"><table><tr><th>Robot</th><th>Pagine lette</th><th>Ultima volta</th></tr>
<?php foreach ($robot as $r): ?>
  <tr><td><?= e($r['robot']) ?></td><td><?= (int)$r['n'] ?></td><td><?= e($r['ultimo']) ?></td></tr>
<?php endforeach; if (!$robot): ?><tr><td colspan="3" class="aiuto">Ancora nessuno.</td></tr><?php endif; ?>
</table></div>
<p class="aiuto">Conta solo gli articoli, non le pagine fisse. Il nome lo dichiara il robot: qualcuno può fingersi un altro.</p>
<?php endif; ?>

<h2>Stato dei collegamenti</h2>
<div class="tabella"><table>
  <tr><td>Database</td><td><span class="stato <?= $pronto ? 'si' : 'no' ?>"><?= $pronto ? 'collegato' : 'non pronto' ?></span></td><td class="aiuto">Articoli, registro dei task e degli avvisi.</td></tr>
  <tr><td>Accesso</td><td><span class="stato si">attivo</span></td><td class="aiuto">Firebase, <?= count(Accesso::ammessi()) ?> account autorizzati. La sessione dura 2 ore.</td></tr>
  <tr><td>IndexNow</td><td><span class="stato <?= cfg('indexnow') !== '' ? 'si' : 'no' ?>"><?= cfg('indexnow') !== '' ? 'attivo' : 'manca la chiave' ?></span></td><td class="aiuto">A ogni pubblicazione il sito avvisa Bing e gli altri motori che usano IndexNow. Google legge la mappa del sito.</td></tr>
  <tr><td>Mappa del sito</td><td><span class="stato si">attiva</span></td><td class="aiuto"><a href="/sitemap.xml">sitemap.xml</a> (pagine fisse) e <a href="/sitemap-articoli.php">sitemap-articoli.php</a> (articoli).</td></tr>
  <tr><td>Search Console</td><td><span class="stato forse">fuori dal sito</span></td><td class="aiuto">I dati arrivano ogni giorno nel ramo <code>seo-data</code> del repository (GitHub Action). Registro degli esperimenti: <code>docs/seo-log.md</code>.</td></tr>
</table></div>

<?php if ($pronto): ?>
<h2>Ultimi avvisi ai motori di ricerca</h2>
<div class="tabella"><table><tr><th>Quando</th><th>Pagina</th><th>Risposta</th></tr>
<?php $righe = $db->righe('SELECT * FROM indexnow_pings ORDER BY id DESC LIMIT 8');
foreach ($righe as $p): ?>
  <tr><td><?= e($p['quando']) ?></td><td><?= e($p['url']) ?></td><td><span class="stato <?= in_array((int)$p['codice'], [200, 202], true) ? 'si' : 'no' ?>"><?= (int)$p['codice'] ?></span></td></tr>
<?php endforeach; if (!$righe): ?><tr><td colspan="3" class="aiuto">Ancora nessuno.</td></tr><?php endif; ?>
</table></div>

<h2>Task applicati al database</h2>
<div class="tabella"><table><tr><th>Quando</th><th>Task</th><th>Esito</th></tr>
<?php $righe = $db->righe('SELECT * FROM deploy_tasks ORDER BY eseguito_il DESC LIMIT 8');
foreach ($righe as $p): ?>
  <tr><td><?= e($p['eseguito_il']) ?></td><td><?= e($p['nome']) ?></td><td><?= e($p['esito']) ?></td></tr>
<?php endforeach; if (!$righe): ?><tr><td colspan="3" class="aiuto">Ancora nessuno.</td></tr><?php endif; ?>
</table></div>
<?php endif; ?>
<?= adm_piede() ?>

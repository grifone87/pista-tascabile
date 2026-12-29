<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
$utente = Accesso::richiedi();
$art = articoli();
if ($art === null || !$art->pronto()) {
    echo adm_testa('Articolo', $utente) . adm_avviso('Il database non è pronto: apri il Riepilogo per vedere cosa manca.', 'errore') . adm_piede();
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$a = $id ? $art->perId($id) : null;
if ($id && $a === null) {
    http_response_code(404);
    echo adm_testa('Articolo', $utente) . adm_avviso('Articolo non trovato.', 'errore') . adm_piede();
    exit;
}
$a ??= array_fill_keys(Articoli::CAMPI, '') + ['lingua' => 'it', 'stato' => 'bozza'];
$a['lingua'] = $a['lingua'] ?: (in_array($_GET['lingua'] ?? '', cfg('lingue'), true) ? $_GET['lingua'] : 'it');
$a['gruppo'] = $a['gruppo'] ?: Markdown::slug((string)($_GET['gruppo'] ?? ''));
$avvisi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Accesso::controllaCsrf();
    $azione = (string)($_POST['azione'] ?? 'salva');
    if ($azione === 'elimina' && $id) {
        $art->elimina($id);
        Ping::indexNow([url_articolo($a['lingua'], $a['slug']), url_articolo($a['lingua'])]);
        header('Location: /adminV1/articoli.php?eliminato=1');
        exit;
    }
    $dati = $_POST;
    $dati['stato'] = $azione === 'pubblica' ? 'pubblicato' : ($azione === 'bozza' ? 'bozza' : ($a['stato'] ?: 'bozza'));
    [$p, $errori] = $art->prepara($dati, $id);
    if ($errori) {
        $a = array_merge($a, array_map(fn($v) => (string)$v, $p));
        foreach ($errori as $er) {
            $avvisi .= adm_avviso($er, 'errore');
        }
    } else {
        $vecchio = $id ? url_articolo($a['lingua'], $a['slug']) : null;
        $id = $art->salva($p, $id);
        $q = 'salvato=1';
        if ($p['stato'] === 'pubblicato' && $p['pubblicato_il'] <= date('Y-m-d H:i:s')) { // i programmati si avvisano all'uscita
            $nuovo = url_articolo($p['lingua'], $p['slug']);
            $r = Ping::indexNow(array_filter([$nuovo, url_articolo($p['lingua']), $vecchio !== $nuovo ? $vecchio : null]));
            $q .= '&ping=' . ($r['ok'] ? 'ok' : (int)$r['codice']);
        }
        header('Location: /adminV1/articolo.php?id=' . $id . '&' . $q);
        exit;
    }
}
if (isset($_GET['salvato'])) {
    $avvisi .= adm_avviso('Salvato.' . (isset($_GET['ping']) ? ($_GET['ping'] === 'ok' ? ' Motori di ricerca avvisati.' : ' Avviso ai motori di ricerca non riuscito (codice ' . (int)$_GET['ping'] . '): riprova salvando di nuovo.') : ''),
        isset($_GET['ping']) && $_GET['ping'] !== 'ok' ? 'nota' : 'ok');
}

$pubblicato = ($a['stato'] ?? '') === 'pubblicato';
$immagini = array_map(fn($f) => '/assets/img/' . basename($f), glob(CMS_RADICE . '/assets/img/*-1600.webp') ?: []);
$fratelli = $id ? array_filter(db()->righe('SELECT id, lingua, titolo, stato FROM articoli WHERE gruppo = :g AND id <> :id', ['g' => $a['gruppo'], 'id' => $id])) : [];
$campo = fn(string $n) => e((string)($a[$n] ?? ''));

echo adm_testa($id ? 'Modifica articolo' : 'Nuovo articolo', $utente, $id ? '' : 'articolo.php');
echo '<h1>' . ($id ? 'Modifica articolo' : 'Nuovo articolo') . ' <span class="stato ' . ($pubblicato ? 'si' : 'forse') . '">' . ($pubblicato ? 'pubblicato' : 'bozza') . '</span></h1>' . $avvisi;
?>
<form method="post" class="editor" id="modulo">
<div>
  <?= Accesso::campoCsrf() ?>
  <div class="tre">
    <div><label for="lingua">Lingua</label><select id="lingua" name="lingua"><?php foreach (cfg('lingue') as $l): ?><option value="<?= $l ?>"<?= $a['lingua'] === $l ? ' selected' : '' ?>><?= strtoupper($l) ?></option><?php endforeach; ?></select></div>
    <div><label for="slug">Indirizzo <small>(vuoto = dal titolo)</small></label><input type="text" id="slug" name="slug" value="<?= $campo('slug') ?>" maxlength="80" placeholder="come-si-guida-in-curva"></div>
    <div><label for="gruppo">Gruppo traduzioni <small>(uguale nelle tre lingue)</small></label><input type="text" id="gruppo" name="gruppo" value="<?= $campo('gruppo') ?>" maxlength="80"></div>
  </div>
  <label for="titolo">Titolo della pagina (H1)</label><input type="text" id="titolo" name="titolo" value="<?= $campo('titolo') ?>" maxlength="200" required>
  <label for="titolo_seo">Titolo per Google <span class="conta" data-per="titolo_seo" data-min="40" data-max="60"></span><small> vuoto = il titolo qui sopra. Il nome del gioco viene aggiunto dal sito.</small></label><input type="text" id="titolo_seo" name="titolo_seo" value="<?= $campo('titolo_seo') ?>" maxlength="200">
  <label for="descrizione">Descrizione per Google <span class="conta" data-per="descrizione" data-min="120" data-max="160"></span></label><textarea id="descrizione" name="descrizione" maxlength="320" style="min-height:74px"><?= $campo('descrizione') ?></textarea>
  <label for="parola_chiave">Ricerca a cui risponde <small>(parola chiave principale, serve solo ai controlli qui a destra)</small></label><input type="text" id="parola_chiave" name="parola_chiave" value="<?= $campo('parola_chiave') ?>" maxlength="120">
  <label for="sommario">Sommario <small>(in cima all’articolo e nelle schede dell’elenco)</small></label><textarea id="sommario" name="sommario" maxlength="600" style="min-height:90px"><?= $campo('sommario') ?></textarea>
  <div class="due">
    <div><label for="immagine">Immagine di copertina</label><input type="text" id="immagine" name="immagine" value="<?= $campo('immagine') ?>" list="immagini" placeholder="/assets/img/sestri-alto-1600.webp"><datalist id="immagini"><?php foreach ($immagini as $i): ?><option value="<?= e($i) ?>"><?php endforeach; ?></datalist></div>
    <div><label for="immagine_alt">Descrizione dell’immagine</label><input type="text" id="immagine_alt" name="immagine_alt" value="<?= $campo('immagine_alt') ?>" maxlength="255"></div>
  </div>
  <label for="corpo">Testo <small>Markdown: ## titolo, ### sottotitolo, **grassetto**, *corsivo*, - elenco, [testo](/it/sestri-levante.html), ![descrizione](/assets/img/nome-1600.webp)</small></label>
  <textarea class="corpo" id="corpo" name="corpo"><?= $campo('corpo') ?></textarea>
  <label for="pubblicato_il">Data di pubblicazione <small>(vuota = adesso; futura = esce a quell’ora)</small></label>
  <input type="datetime-local" id="pubblicato_il" name="pubblicato_il" value="<?= e(!empty($a['pubblicato_il']) ? date('Y-m-d\TH:i', strtotime((string)$a['pubblicato_il'])) : '') ?>" style="max-width:260px">
  <div class="azioni">
    <button class="btn" name="azione" value="pubblica"><?= $pubblicato ? 'Salva e aggiorna online' : 'Pubblica' ?></button>
    <button class="btn secondo" name="azione" value="bozza"><?= $pubblicato ? 'Riporta a bozza' : 'Salva bozza' ?></button>
    <?php if ($id): ?><a class="btn secondo" href="anteprima.php?id=<?= $id ?>" target="_blank" rel="noopener">Anteprima</a>
    <button class="btn rosso" name="azione" value="elimina" onclick="return confirm('Eliminare questo articolo? Non si può annullare.')">Elimina</button><?php endif; ?>
  </div>
</div>
<aside class="lato">
  <h2>Controlli SEO</h2>
  <ul id="controlli"></ul>
  <p class="aiuto">Regole complete in <code>docs/on-page-seo.md</code>.</p>
  <?php if ($id): ?><h2 style="margin-top:1.4em">Traduzioni</h2><ul style="list-style:none;padding:0;margin:0;font-size:.9rem">
    <?php foreach ($fratelli as $f): ?><li style="padding:.2em 0"><a href="articolo.php?id=<?= (int)$f['id'] ?>"><?= strtoupper(e($f['lingua'])) ?></a> <?= e($f['titolo']) ?> <span class="aiuto">(<?= e($f['stato']) ?>)</span></li><?php endforeach; ?>
    <?php foreach (array_diff(cfg('lingue'), [$a['lingua']], array_column($fratelli, 'lingua')) as $l): ?><li style="padding:.2em 0"><a href="articolo.php?lingua=<?= $l ?>&amp;gruppo=<?= e(rawurlencode($a['gruppo'])) ?>">Aggiungi <?= strtoupper($l) ?></a></li><?php endforeach; ?>
  </ul><?php endif; ?>
</aside>
</form>
<script>
(function () {
  var q = function (id) { return document.getElementById(id); };
  var norm = function (s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); };
  function aggiorna() {
    document.querySelectorAll('.conta').forEach(function (c) {
      var n = q(c.dataset.per).value.length;
      c.textContent = n + ' caratteri (ideale ' + c.dataset.min + '-' + c.dataset.max + ')';
      c.classList.toggle('fuori', n > 0 && (n < +c.dataset.min || n > +c.dataset.max));
    });
    var corpo = q('corpo').value, titolo = q('titolo_seo').value || q('titolo').value, descr = q('descrizione').value, chiave = norm(q('parola_chiave').value.trim());
    var parole = (corpo.replace(/[#*>\[\]()!_-]+/g, ' ').match(/\S+/g) || []).length;
    var h2 = (corpo.match(/^##\s+/gm) || []).length;
    var inizio = norm(corpo.split(/\s+/).slice(0, 100).join(' '));
    var interni = (corpo.match(/\]\(\/[^)]*\)/g) || []).filter(function (l) { return !/^\]\(\/assets\//.test(l); }).length;
    var immagini = corpo.match(/!\[([^\]]*)\]\(/g) || [];
    var voci = [
      [titolo.length >= 40 && titolo.length <= 60, 'Titolo per Google tra 40 e 60 caratteri (' + titolo.length + ')'],
      [descr.length >= 120 && descr.length <= 160, 'Descrizione tra 120 e 160 caratteri (' + descr.length + ')'],
      [!chiave || norm(titolo).indexOf(chiave) > -1, 'La ricerca compare nel titolo'],
      [!chiave || inizio.indexOf(chiave) > -1, 'La ricerca compare nelle prime 100 parole'],
      [parole >= 600, 'Almeno 600 parole (' + parole + ')'],
      [h2 >= 3, 'Almeno 3 titoli ## (' + h2 + ')'],
      [interni >= 2, 'Almeno 2 link ad altre pagine del sito (' + interni + ')'],
      [q('immagine').value !== '' && q('immagine_alt').value !== '', 'Copertina con descrizione'],
      [immagini.every(function (i) { return !/^!\[\]/.test(i); }), 'Ogni immagine nel testo ha la descrizione'],
      [q('sommario').value.length >= 80, 'Sommario di almeno 80 caratteri']
    ];
    q('controlli').innerHTML = voci.map(function (v) { return '<li class="' + (v[0] ? 'si' : 'no') + '">' + v[1] + '</li>'; }).join('');
  }
  q('modulo').addEventListener('input', aggiorna);
  aggiorna();
})();
</script>
<?= adm_piede() ?>

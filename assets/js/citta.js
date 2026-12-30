// Italy Slot Car · "Richiedi la tua città". Non salva niente sul dispositivo.
(function () {
  var f = document.getElementById('citta'); if (!f) return;
  var campo = f.citta, esito = f.querySelector('.p-esito'), tasto = f.querySelector('button'), grazie = document.querySelector('.p-grazie'), inizio = Date.now();
  function chiave(s) { return s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z]+/g, ' ').trim(); }
  var dati = JSON.parse(document.getElementById('c-presenti').textContent), presenti = {};
  Object.keys(dati).forEach(function (n) { presenti[chiave(n)] = dati[n]; });
  function errore(t) { esito.textContent = t; campo.setAttribute('aria-invalid', 'true'); campo.focus(); }
  campo.addEventListener('input', function () { esito.textContent = ''; campo.removeAttribute('aria-invalid'); });
  f.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var c = campo.value.replace(/[’`´]/g, "'").replace(/\s+/g, ' ').trim(), k = chiave(c), gia = presenti[k];
    if (k.length < 2 || !/^[A-Za-z\u00C0-\u024F' .,()\/-]+$/.test(c)) { errore(f.dataset.vuoto); return; }
    if (gia) {
      esito.textContent = f.dataset.gia + ' ';
      var a = document.createElement('a'); a.href = gia[1]; a.textContent = gia[0]; esito.appendChild(a); return;
    }
    tasto.disabled = true; esito.textContent = '';
    fetch('/conta/citta.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({
      c: c, l: document.documentElement.lang, sito: f.sito.value, ms: Date.now() - inizio }) })
      .then(function (r) {
        tasto.disabled = false;
        if (r.status === 400) { errore(f.dataset.vuoto); return; }
        if (r.status === 429) { esito.textContent = f.dataset.limite; return; }
        if (!r.ok) throw 0;
        f.hidden = true; grazie.hidden = false; grazie.focus();
        if (window.ptMisura) window.ptMisura('citta_richiesta', {});
      }).catch(function () { esito.textContent = f.dataset.errore; tasto.disabled = false; });
  });
  grazie.querySelector('button').addEventListener('click', function () { grazie.hidden = true; f.hidden = false; campo.value = ''; campo.focus(); });
})();

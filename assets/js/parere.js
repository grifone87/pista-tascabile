// Italy Slot Car · invio del parere (faccina e riga facoltativa). Non salva niente sul dispositivo.
(function () {
  var f = document.getElementById('parere'); if (!f) return;
  var esito = f.querySelector('.p-esito'), tasto = f.querySelector('button'), grazie = document.querySelector('.p-grazie'), inizio = Date.now();
  var da = /[?&]da=gioco\b/.test(location.search) ? 'gioco' : 'sito';
  f.addEventListener('input', function () { esito.textContent = ''; });
  f.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var v = f.querySelector('input[name=voto]:checked');
    if (!v) { esito.textContent = f.dataset.scegli; f.querySelector('input[name=voto]').focus(); return; }
    tasto.disabled = true; esito.textContent = '';
    fetch('/conta/parere.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({
      v: +v.value, t: f.testo.value, l: document.documentElement.lang, da: da, sito: f.sito.value, ms: Date.now() - inizio }) })
      .then(function (r) {
        if (r.status === 422) { esito.textContent = f.dataset.link; tasto.disabled = false; return; }
        if (!r.ok) throw 0;
        f.hidden = true; grazie.hidden = false; grazie.focus();
        if (window.ptMisura) window.ptMisura('parere_inviato', { voto: +v.value, da: da });
      }).catch(function () { esito.textContent = f.dataset.errore; tasto.disabled = false; });
  });
})();

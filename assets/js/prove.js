// Italy Slot Car · conta le prove del gioco nel browser (29/12/2026, chiesto da Matteo: "vorrei che contasse ogni prova").
// Manda a /conta/ solo totali: gioco aperto, gioco caricato, gara partita. Non legge e non salva niente sul dispositivo per contare.
// Con il consenso già dato sul sito parte anche Google Analytics; qui il riquadro del consenso non compare mai.
(function () {
  if (navigator.webdriver || /[?&](subito|prova-)/.test(location.search)) return; // prove automatiche
  try { if (localStorage.getItem('pt_redazione')) { window.contaProva = function () {}; return; } } catch (x) {} // browser di chi lavora al sito (area riservata o ?noncontare=1)
  var q = new URLSearchParams(location.search), lg = (document.documentElement.lang || '').slice(0, 2);
  function manda(e, c) {
    var d = JSON.stringify({ e: e, c: c || '', l: lg });
    try { if (!navigator.sendBeacon || !navigator.sendBeacon('/conta/index.php', d)) fetch('/conta/index.php', { method: 'POST', body: d, keepalive: true }).catch(function () {}); } catch (x) {}
    if (e !== 'apre' && window.ptMisura) window.ptMisura(e === 'gara' ? 'gara_partita' : 'gioco_caricato', c ? { citta: c } : {});
  }
  window.PT_CONSENSO_MUTO = true;
  var s = document.createElement('script'); s.src = '/assets/js/consenso.js'; s.async = true; document.head.appendChild(s);

  manda('apre');
  // "unity" è la variabile della pagina del gioco: si riempie quando il gioco è partito
  var giro = setInterval(function () {
    try { if (typeof unity === 'undefined' || !unity) return; } catch (x) { return; }
    clearInterval(giro); manda('pronto');
    if (q.get('pista')) manda('gara', pulita(q.get('pista')));
  }, 1000);
  function pulita(k) { return String(k == null ? '' : k).toLowerCase().replace(/[^a-z0-9-]/g, '').slice(0, 40); }
  // gara scelta dalla mappa d'Italia; il gioco può chiamare anche window.contaProva('citta') a ogni partenza
  var daGioco = false;
  window.addEventListener('message', function (ev) {
    if (daGioco || ev.origin !== location.origin) return;
    var m = ev.data || {}; if (m.tipo === 'apri' || m.tipo === 'rispondi') manda('gara', m.tipo === 'apri' ? pulita(m.k) : '');
  });
  window.contaProva = function (citta) { daGioco = true; manda('gara', pulita(citta)); };
})();

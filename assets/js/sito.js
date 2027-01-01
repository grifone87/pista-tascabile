// Italy Slot Car · sito: barra, menu mobile, entrate morbide, galleria a schermo intero
(function () {
  var barra = document.getElementById('barra');
  // barra piena dopo 40 px: lo dice un segno in cima alla pagina, senza leggere lo scorrimento (non costringe a ricalcolare)
  var segno = document.createElement('i');
  segno.style.cssText = 'position:absolute;top:0;left:0;width:1px;height:40px;pointer-events:none'; segno.setAttribute('aria-hidden', 'true');
  document.body.appendChild(segno);
  if ('IntersectionObserver' in window) new IntersectionObserver(function (es) { barra.classList.toggle('piena', !es[es.length - 1].isIntersecting); }).observe(segno);
  else window.addEventListener('scroll', function () { barra.classList.toggle('piena', window.scrollY > 40); }, { passive: true });

  var ham = barra.querySelector('.hamburger');
  ham.addEventListener('click', function () {
    var a = barra.classList.toggle('aperto'); ham.setAttribute('aria-expanded', a);
  });
  barra.querySelectorAll('.voci a').forEach(function (l) {
    l.addEventListener('click', function () { barra.classList.remove('aperto'); ham.setAttribute('aria-expanded', false); });
  });

  // dal telefono non si gioca nel browser (Matteo, 1/1/2027): i pulsanti "Gioca" portano alla lista d'attesa. Chi scrive /gioca/ a mano lo ferma .htaccess
  var ua = navigator.userAgent || '';
  var telefono = (/Android|iPhone|iPod|iPad/i.test(ua) || (/Macintosh/.test(ua) && navigator.maxTouchPoints > 1)) && !/Quest|OculusBrowser|Pico/i.test(ua);
  if (telefono) {
    var lg = (document.documentElement.lang || 'en').slice(0, 2);
    document.querySelectorAll('a[href]').forEach(function (l) {
      if (/(^|\/)gioca\/(\?|#|$)/.test(l.getAttribute('href'))) l.setAttribute('href', '/' + lg + '/telefono.html');
    });
    if (!/Android/i.test(ua)) {
      document.querySelectorAll('.tel-iphone').forEach(function (e) { e.hidden = false; });
      document.querySelectorAll('.tel-app .btn, .tel-app .tel-nota:not(.tel-iphone)').forEach(function (e) { e.hidden = true; });
    }
  }
  // il gioco parte nella lingua della pagina: gli indirizzi scritti nelle pagine restano /gioca/, qui si aggiunge ?lg=
  var lingua = (document.documentElement.lang || '').slice(0, 2);
  if (/^(it|en|de)$/.test(lingua)) document.querySelectorAll('a[href*="/gioca/"]').forEach(function (l) {
    var u = new URL(l.getAttribute('href'), location.href);
    if (u.origin === location.origin && !u.searchParams.has('lg')) { u.searchParams.set('lg', lingua); l.setAttribute('href', u.pathname + u.search + u.hash); }
  });
  // obiettivi di Analytics (ptMisura sta in consenso.js e manda qualcosa solo dopo "Accetta")
  function misura(nome, dati) { if (window.ptMisura) window.ptMisura(nome, dati); }
  var via = location.pathname, tipo = /\/(articoli|articles|artikel)\//.test(via) ? 'articolo' : /\/(piste|tracks|strecken)\//.test(via) ? 'citta'
    : /\/(classifiche|leaderboards|bestenlisten|sfida-della-settimana|weekly-challenge|wochen-challenge)\//.test(via) ? 'gara' : /^\/(it|en|de)\/(index\.html)?$/.test(via) ? 'home' : 'altro';
  document.addEventListener('click', function (ev) {
    var l = ev.target.closest && ev.target.closest('a, [data-copia-pagina]'); if (!l) return;
    var h = l.getAttribute('href') || '';
    if (l.hasAttribute('data-condividi') || l.hasAttribute('data-copia-pagina')) misura('condivisione', { tipo_pagina: tipo });
    else if (/\/gioca\/|\/telefono\.html$/.test(h) && !/^\.\.\/(it|en|de)\//.test(h)) misura('clic_gioca', { tipo_pagina: tipo, citta: (/[?&]pista=([a-z0-9-]+)/.exec(h) || [])[1] || '' });
  }, true);
  // articolo letto: fondo del testo raggiunto e almeno 20 secondi con la pagina in vista
  var testoArt = tipo === 'articolo' && document.querySelector('main.art > article');
  if (testoArt) {
    var visti = 0, orologio = setInterval(function () {
      if (document.visibilityState === 'visible') visti++;
      if (visti >= 20 && fondo) { clearInterval(orologio); misura('articolo_letto', { tipo_pagina: tipo }); }
    }, 1000), fondo = false;
    var guarda = function () { if (testoArt.getBoundingClientRect().bottom <= innerHeight * 1.15) { fondo = true; window.removeEventListener('scroll', guarda); } };
    window.addEventListener('scroll', guarda, { passive: true }); guarda();
  }
  document.querySelectorAll('[data-copia]').forEach(function (b) {
    b.addEventListener('click', function () {
      var campo = b.parentNode.querySelector('input'), testo = b.textContent;
      function fatto() { b.textContent = b.dataset.fatto; setTimeout(function () { b.textContent = testo; }, 1800); }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(b.dataset.copia).then(fatto, function () { campo.select(); });
      } else { campo.select(); try { document.execCommand('copy'); fatto(); } catch (e) {} }
    });
  });
  // condivisione: vale per la pagina aperta, senza parametri né ancore
  var canonico = document.querySelector('link[rel="canonical"]');
  var pagina = canonico ? canonico.href : location.origin + location.pathname;
  document.querySelectorAll('[data-condividi]').forEach(function (l) {
    l.href = l.dataset.condividi.replace('{u}', encodeURIComponent(pagina));
  });
  document.querySelectorAll('[data-copia-pagina]').forEach(function (b) {
    var scritta = b.querySelector('span'), prima = scritta.textContent;
    b.addEventListener('click', function () {
      function esito(testo, ms) { scritta.textContent = testo; setTimeout(function () { scritta.textContent = prima; }, ms); }
      function aMano() { esito(pagina, 8000); }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(pagina).then(function () { esito(b.dataset.fatto, 1800); }, aMano);
      } else aMano();
    });
  });
  document.querySelectorAll('[data-invia]').forEach(function (b) {
    if (!navigator.share) return;
    b.hidden = false;
    b.addEventListener('click', function () { navigator.share({ title: b.dataset.titolo, url: b.dataset.invia }).catch(function () {}); });
  });

  // entrate morbide
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('vista'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.passi li, .riga, .carta, .galleria a, .pia, .dl, .faq details').forEach(function (el, i) {
      el.classList.add('appare'); el.style.transitionDelay = (i % 3) * 80 + 'ms'; io.observe(el);
    });
  }

  // galleria a schermo intero
  var voci = Array.prototype.slice.call(document.querySelectorAll('[data-galleria]'));
  if (!voci.length) return;
  var lb = document.createElement('div');
  lb.className = 'lb'; lb.setAttribute('role', 'dialog'); lb.setAttribute('aria-modal', 'true');
  lb.innerHTML = '<button class="chiudi" aria-label="×">×</button><button class="prec" aria-label="‹">‹</button>' +
    '<button class="succ" aria-label="›">›</button><img alt=""><p></p>';
  document.body.appendChild(lb);
  var img = lb.querySelector('img'), cap = lb.querySelector('p'), gruppo = [], i = 0, ultimo = null;
  function mostra(n) {
    i = (n + gruppo.length) % gruppo.length;
    img.src = gruppo[i].getAttribute('href'); img.alt = cap.textContent = gruppo[i].dataset.didascalia || '';
  }
  function apri(a) {
    ultimo = a;
    gruppo = voci.filter(function (v) { return v.dataset.galleria === a.dataset.galleria; });
    mostra(gruppo.indexOf(a)); lb.classList.add('su'); document.body.style.overflow = 'hidden';
    lb.querySelector('.chiudi').focus();
  }
  function chiudi() { lb.classList.remove('su'); document.body.style.overflow = ''; if (ultimo) ultimo.focus(); }
  voci.forEach(function (a) { a.addEventListener('click', function (e) { e.preventDefault(); apri(a); }); });
  lb.querySelector('.chiudi').onclick = chiudi;
  lb.querySelector('.prec').onclick = function () { mostra(i - 1); };
  lb.querySelector('.succ').onclick = function () { mostra(i + 1); };
  lb.addEventListener('click', function (e) { if (e.target === lb) chiudi(); });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('su')) return;
    if (e.key === 'Escape') chiudi();
    if (e.key === 'ArrowLeft') mostra(i - 1);
    if (e.key === 'ArrowRight') mostra(i + 1);
  });
  var x0 = null;
  lb.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', function (e) {
    if (x0 === null) return; var d = e.changedTouches[0].clientX - x0; x0 = null;
    if (Math.abs(d) > 50) mostra(i + (d < 0 ? 1 : -1));
  });
})();

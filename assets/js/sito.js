// Pista Tascabile · sito: barra, menu mobile, entrate morbide, galleria a schermo intero
(function () {
  var barra = document.getElementById('barra');
  function suScroll() { barra.classList.toggle('piena', window.scrollY > 40); }
  window.addEventListener('scroll', suScroll, { passive: true }); suScroll();

  var ham = barra.querySelector('.hamburger');
  ham.addEventListener('click', function () {
    var a = barra.classList.toggle('aperto'); ham.setAttribute('aria-expanded', a);
  });
  barra.querySelectorAll('.voci a').forEach(function (l) {
    l.addEventListener('click', function () { barra.classList.remove('aperto'); ham.setAttribute('aria-expanded', false); });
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

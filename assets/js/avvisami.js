// Italy Slot Car · iscrizione all'avviso per le versioni di prova. L'accesso Google serve solo a verificare l'email.
// I file di Google si caricano al primo tocco sul modulo, non prima.
const f = document.getElementById('avvisami'), D = f.dataset, esito = f.querySelector('.p-esito'), grazie = document.querySelector('.p-grazie');
const V = 'https://www.gstatic.com/firebasejs/13.5.1/', KEY = 'AIzaSyAUlbdeClEFojqt4ij1RhIK2siLOAP_zaE';
// dall'assaggio sul telefono: ?da=assaggio&sp=120&dono=cerchi-pisa&stelle=3. Gli stessi limiti li rimette il server (cms/DoniAttesa.php)
const q = new URLSearchParams(location.search), num = (k, max) => Math.max(0, Math.min(max, parseInt(q.get(k), 10) || 0));
let premio = null;
if (q.get('da') === 'assaggio') {
  const p = { sp: num('sp', 120), dono: q.get('dono') === 'cerchi-pisa' ? 'cerchi-pisa' : '', stelle: num('stelle', 3) };
  if (p.sp || p.dono) {
    premio = p;
    const c = document.getElementById('premio'), T = c.dataset;
    [p.dono && T.dono, p.sp && p.sp + ' ' + T.sp, p.stelle && p.stelle + ' ' + T.stelle].filter(Boolean).forEach(t => { const l = document.createElement('li'); l.textContent = t; c.querySelector('ul').append(l); });
    c.hidden = false;
    if (/Android/i.test(navigator.userAgent)) f.querySelector('input[value=android]').checked = true;
  }
}
let pronto = null, A, auth;
function carica() {
  return pronto ??= Promise.all([import(V + 'firebase-app.js'), import(V + 'firebase-auth.js')]).then(([a, m]) => {
    A = m; auth = m.initializeAuth(a.initializeApp({ apiKey: KEY, authDomain: 'italyslotcar.com', projectId: 'progettominicorse' }),
      { persistence: m.inMemoryPersistence, popupRedirectResolver: m.browserPopupRedirectResolver });
    auth.languageCode = document.documentElement.lang;
  }).catch(e => { pronto = null; throw e; });
}
f.addEventListener('pointerdown', () => carica().catch(() => {}), { once: true });
f.addEventListener('focusin', () => carica().catch(() => {}), { once: true });
f.addEventListener('change', () => { esito.textContent = ''; });
function occupato(si) { f.querySelectorAll('button').forEach(b => { b.disabled = si; }); }
async function invia(corpo, titolo, testo) {
  occupato(true); esito.textContent = '';
  try {
    if (!auth) await carica();
    const g = new A.GoogleAuthProvider(); g.setCustomParameters({ prompt: 'select_account' });
    const c = await A.signInWithPopup(auth, g), token = await c.user.getIdToken();
    // chi non ha un profilo nel gioco non deve lasciare un accesso vuoto in giro
    const nuovo = (A.getAdditionalUserInfo(c) || {}).isNewUser;
    let r;
    try {
      r = await fetch('/conta/avvisami.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ token, l: document.documentElement.lang, ...corpo }) });
    } finally { await (nuovo ? A.deleteUser(c.user) : A.signOut(auth)).catch(() => {}); }
    if (!r.ok) throw new Error('server ' + r.status);
    grazie.querySelector('h2').textContent = titolo; grazie.querySelector('p').textContent = testo;
    // dal telefono il tasto "Gioca" porterebbe di nuovo alla lista d'attesa
    const via = grazie.querySelector('a'); if (/telefono\.html$/.test(via.getAttribute('href'))) via.parentNode.hidden = true;
    const carta = document.getElementById('premio'); if (carta) carta.hidden = true;
    f.hidden = true; grazie.hidden = false; grazie.focus();
    if (corpo.azione === 'iscrivi' && window.ptMisura) window.ptMisura('avviso_app', { dispositivi: corpo.d.join('+') });
  } catch (e) {
    const c = String(e && e.code || '');
    if (!/popup-closed|cancelled-popup/.test(c)) esito.textContent = /popup-blocked/.test(c) ? D.popup : D.errore;
  }
  occupato(false);
}
f.addEventListener('submit', ev => {
  ev.preventDefault();
  const d = [...f.querySelectorAll('input[name=d]:checked')].map(x => x.value);
  if (!d.length || !f.eta.checked || !f.ok.checked) { esito.textContent = D.manca; return; }
  invia({ azione: 'iscrivi', d, eta: true, ok: true, ...(premio && { premio }) }, D.fatto, premio ? D.pr_ok : D.fatto_d);
});
f.querySelector('[data-via]').addEventListener('click', () => invia({ azione: 'togli' }, D.tolto, D.tolto_d));

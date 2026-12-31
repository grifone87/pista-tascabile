// Italy Slot Car · scaricamento delle app dopo l'iscrizione. Google Firebase si carica al primo tocco (o se si arriva dal link nell'email).
const M = document.querySelector('.scarica-app'), D = M.dataset, f = document.getElementById('s-accesso'), esito = M.querySelector('.p-esito');
const V = 'https://www.gstatic.com/firebasejs/13.5.1/', KEY = 'AIzaSyAUlbdeClEFojqt4ij1RhIK2siLOAP_zaE', L = document.documentElement.lang;
const tasti = [...M.querySelectorAll('[data-app]')], Q = new URLSearchParams(location.search), dalLink = Q.get('mode') === 'signIn' && Q.has('oobCode');
let pronto = null, A, auth, utente = null;
function carica() {
  return pronto ??= Promise.all([import(V + 'firebase-app.js'), import(V + 'firebase-auth.js')]).then(([a, m]) => {
    A = m; auth = m.initializeAuth(a.initializeApp({ apiKey: KEY, authDomain: 'italyslotcar.com', projectId: 'progettominicorse' }),
      { persistence: m.inMemoryPersistence, popupRedirectResolver: m.browserPopupRedirectResolver });
    auth.languageCode = L;
  }).catch(e => { pronto = null; throw e; });
}
const scrivi = t => { esito.textContent = t; };
function occupato(si) { M.querySelectorAll('button').forEach(b => { b.disabled = si || (b.dataset.app && !utente); }); }
async function fai(cosa) {
  occupato(true); scrivi('');
  try { if (!auth) await carica(); await cosa(); } catch (e) {
    const c = String(e && e.code || e && e.message || '');
    if (!/popup-closed|cancelled-popup/.test(c)) scrivi(/popup-blocked/.test(c) ? D.popup : /action-code/.test(c) ? D.scade : /429/.test(c) ? D.limite : D.errore);
  }
  occupato(false);
}
function entrato(cred) {
  utente = cred.user; f.hidden = true; scrivi(D.dentro);
  if (dalLink) { history.replaceState(null, '', location.pathname); try { localStorage.removeItem('pt_scarica'); } catch (e) { /* niente */ } }
  setTimeout(() => tasti[/Quest/i.test(navigator.userAgent) ? 1 : 0].focus());
}
f.addEventListener('pointerdown', () => carica().catch(() => {}), { once: true });
f.querySelector('[data-google]').addEventListener('click', () => {
  if (!f.eta.checked) return scrivi(D.manca);
  fai(async () => { const g = new A.GoogleAuthProvider(); g.setCustomParameters({ prompt: 'select_account' }); entrato(await A.signInWithPopup(auth, g)); });
});
f.addEventListener('submit', ev => {
  ev.preventDefault();
  const m = f.email.value.trim();
  if (!f.eta.checked) return scrivi(D.manca);
  if (!m || !f.email.checkValidity()) return f.email.focus();
  fai(async () => {
    if (dalLink) { entrato(await A.signInWithEmailLink(auth, m, location.href)); return; }
    await A.sendSignInLinkToEmail(auth, m, { url: location.origin + location.pathname, handleCodeInApp: true });
    try { localStorage.setItem('pt_scarica', m); } catch (e) { /* si riscrive a mano */ }
    scrivi(D.posta);
  });
});
for (const b of tasti) b.addEventListener('click', () => fai(async () => {
  const r = await fetch('/conta/scarica.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ token: await utente.getIdToken(), app: b.dataset.app, eta: true, l: L }) });
  if (!r.ok) throw new Error('server ' + r.status);
  if (window.ptMisura) window.ptMisura('scarica_app', { app: b.dataset.app });
  location.href = (await r.json()).url;
}));
if (dalLink) { // tornato dal link nell'email: serve riscrivere l'indirizzo solo se il browser è un altro
  carica().catch(() => {});
  try { f.email.value = localStorage.getItem('pt_scarica') || ''; } catch (e) { /* niente */ }
  f.querySelector('[type=submit]').textContent = D.entra; scrivi(D.conferma); f.email.focus();
} else scrivi(D.prima);

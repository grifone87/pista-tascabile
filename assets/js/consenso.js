// Italy Slot Car · consenso ai cookie di misura. Generato da sorgenti/consenso.py: non modificare a mano.
(function(){
  var ID="G-6K1RYKFKPG",T={"it": {"t": "Possiamo contare le visite?", "d": "Usiamo Google Analytics per capire quali pagine servono, solo se accetti. Senza il tuo sì non parte niente e il sito funziona uguale.", "si": "Accetta", "no": "Rifiuta", "p": "Privacy e cookie", "pref": "Preferenze cookie"}, "en": {"t": "May we count visits?", "d": "We use Google Analytics to learn which pages are useful, only if you accept. Without your yes nothing starts and the site works the same.", "si": "Accept", "no": "Reject", "p": "Privacy and cookies", "pref": "Cookie preferences"}, "de": {"t": "Dürfen wir Besuche zählen?", "d": "Wir nutzen Google Analytics, um zu sehen, welche Seiten nützlich sind, nur wenn du zustimmst. Ohne dein Ja startet nichts und die Seite funktioniert genauso.", "si": "Akzeptieren", "no": "Ablehnen", "p": "Datenschutz und Cookies", "pref": "Cookie-Einstellungen"}},K='pt_consenso',MESI6=180*864e5;
  // browser di chi lavora al sito: segnato dall'area riservata o da ?noncontare=1 (si toglie con ?noncontare=0). Niente misure, nessun riquadro.
  var fuori=false,NC=(location.search.match(/[?&]noncontare=([01])/)||[])[1];
  try{if(NC==='1')localStorage.setItem('pt_redazione','1');if(NC==='0')localStorage.removeItem('pt_redazione');fuori=!!localStorage.getItem('pt_redazione')}catch(e){}
  if(NC){var dillo=function(){var n=document.createElement('p');n.setAttribute('role','status');n.style.cssText='position:fixed;left:16px;right:16px;bottom:16px;z-index:10000;max-width:560px;margin:0 auto;background:#ffc23d;color:#16191d;border-radius:14px;padding:14px 18px;font:700 1rem/1.4 Inter,system-ui,sans-serif';
    n.textContent=fuori?'Fatto: le visite e le prove di questo browser non vengono più contate.':'Questo browser viene contato come gli altri.';document.body.appendChild(n);setTimeout(function(){n.remove()},9000)};
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',dillo);else dillo()}
  if(!ID)return;
  var lg=(document.documentElement.lang||'it').slice(0,2);var t=T[lg]||T.it;
  window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}window.gtag=gtag;
  gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied'});
  function leggi(){try{var o=JSON.parse(localStorage.getItem(K)||'null');if(o&&Date.now()-o.q<MESI6)return o.v}catch(e){}return null}
  function scrivi(v){try{localStorage.setItem(K,JSON.stringify({v:v,q:Date.now()}))}catch(e){}}
  var partito=false;
  function parti(){if(partito)return;partito=true;gtag('consent','update',{analytics_storage:'granted'});
    // id "GTM-...": il tag Google con il suo contenitore (come lo dà la pagina "Configurare un tag Google"); id "G-...": solo Analytics
    var gtm=ID.indexOf('GTM-')===0;
    var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/'+(gtm?'gtm.js':'gtag/js')+'?id='+encodeURIComponent(ID);document.head.appendChild(s);
    gtag('js',new Date());if(!gtm)gtag('config',ID,{allow_google_signals:false,allow_ad_personalization_signals:false})}
  function togli(){document.cookie.split(';').forEach(function(c){var n=c.split('=')[0].trim();if(n.indexOf('_ga')===0){
    var h=location.hostname;[h,'.'+h,'.'+h.split('.').slice(-2).join('.')].forEach(function(d){document.cookie=n+'=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/;domain='+d});
    document.cookie=n+'=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/'}})}
  // eventi per gli obiettivi: partono solo dopo il consenso, altrimenti non resta traccia di niente
  window.ptMisura=function(nome,dati){if(partito)gtag('event',nome,dati||{})};
  var box=null;
  function chiudi(){if(box){box.remove();box=null}}
  function mostra(){if(box)return;
    if(!document.getElementById('pt-consenso-stile')){var st=document.createElement('style');st.id='pt-consenso-stile';st.textContent=
      '.pt-consenso{position:fixed;left:16px;right:16px;bottom:16px;z-index:9999;max-width:560px;margin:0 auto;background:#16191d;color:#f2f2f0;border:1px solid #3a4048;border-radius:16px;padding:18px 20px;box-shadow:0 18px 50px rgba(0,0,0,.55);font:400 .95rem/1.5 Inter,system-ui,sans-serif}'+
      '.pt-consenso h2{font:800 1.15rem/1.25 Inter,system-ui,sans-serif!important;margin:0 0 6px!important;text-transform:none!important;letter-spacing:0!important;color:#f2f2f0}.pt-consenso p{margin:0 0 14px;color:#c9ccd1}'+
      '.pt-consenso div{display:flex;gap:10px;flex-wrap:wrap;align-items:center}.pt-consenso button{flex:1 1 140px;min-height:44px;padding:10px 16px;border-radius:999px;border:2px solid #ffc23d;background:transparent;color:#f2f2f0;font:700 .95rem/1 Inter,system-ui,sans-serif;cursor:pointer}'+
      '.pt-consenso button:hover,.pt-consenso button:focus-visible{background:#ffc23d;color:#16191d}.pt-consenso a{color:#c9ccd1;font-size:.85rem;flex:1 1 100%}';
      document.head.appendChild(st)}
    box=document.createElement('section');box.className='pt-consenso';box.setAttribute('role','dialog');box.setAttribute('aria-label',t.t);
    var h=document.createElement('h2');h.textContent=t.t;var p=document.createElement('p');p.textContent=t.d;var r=document.createElement('div');
    var no=document.createElement('button');no.type='button';no.textContent=t.no;no.setAttribute('data-consenso','no');
    var si=document.createElement('button');si.type='button';si.textContent=t.si;si.setAttribute('data-consenso','si');
    var a=document.createElement('a');a.href='/'+lg+'/privacy.html#cookie';a.textContent=t.p;
    no.onclick=function(){var prima=leggi();scrivi('no');chiudi();if(prima==='si'||partito){togli();location.reload()}};
    si.onclick=function(){scrivi('si');chiudi();parti()};
    r.appendChild(no);r.appendChild(si);r.appendChild(a);box.appendChild(h);box.appendChild(p);box.appendChild(r);document.body.appendChild(box)}
  function avvia(){var v=leggi();if(fuori)togli();else if(v==='si')parti();else if(v===null&&!window.PT_CONSENSO_MUTO)mostra();
    var piede=document.querySelector('.piede-link');if(piede&&!piede.querySelector('[data-consenso-pref]')){var l=document.createElement('a');l.href='#';l.textContent=t.pref;l.setAttribute('data-consenso-pref','1');
      l.onclick=function(e){e.preventDefault();mostra()};var pr=piede.querySelector('a[href$="privacy.html"]');if(pr&&pr.nextSibling)piede.insertBefore(l,pr.nextSibling);else piede.appendChild(l)}}
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',avvia);else avvia();
})();

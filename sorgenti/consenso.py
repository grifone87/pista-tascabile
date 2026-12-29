"""Consenso ai cookie di misura e Google Analytics 4 (27/12/2026, chiesto da Matteo: "voglio anche analytics", "scelta corretta dei banner").

Regole seguite (linee guida del Garante del 2021): niente parte prima della scelta; "Rifiuta" e "Accetta" hanno
lo stesso peso; nessun consenso dedotto dallo scorrere; la scelta si può cambiare sempre dal piede della pagina;
si richiede di nuovo dopo sei mesi. Tutto resta spento finché config.json non ha "ga4": id di misura G-... oppure id del tag Google GTM-... (27/12: in uso l'ID di misurazione del flusso, G-6K1RYKFKPG; il tag GTM-5DFCRP3S da solo non diceva a quale flusso mandare i dati).
Scrive assets/js/consenso.js e dà a build.py la sezione "Cookie" della privacy.
"""
import json

TESTI = {
    "it": {"t": "Possiamo contare le visite?", "d": "Usiamo Google Analytics per capire quali pagine servono, solo se accetti. Senza il tuo sì non parte niente e il sito funziona uguale.",
           "si": "Accetta", "no": "Rifiuta", "p": "Privacy e cookie", "pref": "Preferenze cookie"},
    "en": {"t": "May we count visits?", "d": "We use Google Analytics to learn which pages are useful, only if you accept. Without your yes nothing starts and the site works the same.",
           "si": "Accept", "no": "Reject", "p": "Privacy and cookies", "pref": "Cookie preferences"},
    "de": {"t": "Dürfen wir Besuche zählen?", "d": "Wir nutzen Google Analytics, um zu sehen, welche Seiten nützlich sind, nur wenn du zustimmst. Ohne dein Ja startet nichts und die Seite funktioniert genauso.",
           "si": "Akzeptieren", "no": "Ablehnen", "p": "Datenschutz und Cookies", "pref": "Cookie-Einstellungen"},
}

JS = r"""// Italy Slot Car · consenso ai cookie di misura. Generato da sorgenti/consenso.py: non modificare a mano.
(function(){
  var ID=__ID__,T=__TESTI__,K='pt_consenso',MESI6=180*864e5;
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
"""


def scrivi(percorso, ga4):
    open(percorso, "w", encoding="utf-8").write(JS.replace("__ID__", json.dumps(ga4 or "")).replace("__TESTI__", json.dumps(TESTI, ensure_ascii=False)))


# Sezione della privacy, in markdown (titolo di terzo livello come le altre). {#cookie} non serve: l'ancora la mette build.py.
BASE = {
    "it": """### Cookie e dati salvati nel tuo browser

Il sito salva nel tuo browser solo quello che serve a funzionare: la lingua scelta, un segno per contare una sola volta per visita la lettura di un articolo e, se ci sono le misure di visita, la tua risposta sul consenso. Sono dati tecnici: restano sul tuo dispositivo e non servono a riconoscerti. Il gioco nel browser e la pagina di accesso salvano il tuo profilo e l'accesso, come descritto sopra. Per non riscaricarli a ogni visita, il gioco tiene nel browser anche i propri file: non contengono dati personali e vengono sostituiti quando esce una versione nuova.

**Quante volte si gioca.** Quando apri il gioco nel browser, quando finisce di caricarsi e quando parte una gara, il nostro server aggiunge uno al totale del giorno, diviso per città, lingua e tipo di dispositivo (computer, telefono o visore). Sono solo totali: per contare non salviamo niente sul tuo dispositivo e insieme al totale non registriamo indirizzo IP, nome o codici.

Non usiamo cookie di pubblicità né di profilazione.""",
    "en": """### Cookies and data stored in your browser

The site stores in your browser only what it needs to work: your chosen language, a marker so that reading an article is counted once per visit and, where visit measurement exists, your consent answer. These are technical data: they stay on your device and are not used to recognise you. The browser game and the sign-in page store your profile and sign-in, as described above. So that they are not downloaded again on every visit, the game also keeps its own files in the browser: they hold no personal data and are replaced when a new version comes out.

**How often the game is played.** When you open the browser game, when it finishes loading and when a race starts, our server adds one to the day's total, split by city, language and type of device (computer, phone or headset). These are totals only: to count, we store nothing on your device, and we record no IP address, name or code with the totals.

We use no advertising or profiling cookies.""",
    "de": """### Cookies und im Browser gespeicherte Daten

Die Website speichert in deinem Browser nur, was sie zum Funktionieren braucht: die gewählte Sprache, eine Markierung, damit das Lesen eines Artikels nur einmal pro Besuch gezählt wird, und, sofern Besuche gemessen werden, deine Antwort zur Einwilligung. Das sind technische Daten: Sie bleiben auf deinem Gerät und dienen nicht dazu, dich wiederzuerkennen. Das Browserspiel und die Anmeldeseite speichern dein Profil und deine Anmeldung, wie oben beschrieben. Damit sie nicht bei jedem Besuch neu geladen werden, behält das Spiel auch seine eigenen Dateien im Browser: Sie enthalten keine personenbezogenen Daten und werden ersetzt, wenn eine neue Version erscheint.

**Wie oft gespielt wird.** Wenn du das Browserspiel öffnest, wenn es fertig geladen ist und wenn ein Rennen startet, erhöht unser Server die Tagessumme um eins, getrennt nach Stadt, Sprache und Gerätetyp (Computer, Handy oder Headset). Es sind nur Summen: Zum Zählen speichern wir nichts auf deinem Gerät und erfassen zu den Summen weder IP-Adresse noch Namen oder Kennungen.

Wir verwenden keine Werbe- oder Profiling-Cookies.""",
}
SENZA = {
    "it": "Oggi il sito non usa strumenti di misura delle visite di terzi.",
    "en": "Today the site uses no third-party visit measurement tools.",
    "de": "Derzeit nutzt die Website keine Besuchsmessung durch Dritte.",
}
CON = {
    "it": """**Misure di visita (Google Analytics 4).** Solo se premi "Accetta" nel riquadro che compare alla prima visita, il sito carica il tag di Google con Google Analytics 4, servizi di Google Ireland Limited. Serve a sapere quante persone visitano le pagine, da quale paese e tipo di dispositivo, e da dove arrivano. La base è il tuo consenso (articolo 6, paragrafo 1, lettera a del GDPR). Finché non accetti, il servizio non viene caricato e non salva nessun cookie. "Rifiuta" vale quanto "Accetta" e il sito funziona allo stesso modo.

- Cookie usati: `_ga` e `_ga_<numero>`, durata fino a 2 anni.
- I consensi per la pubblicità e per la personalizzazione degli annunci restano sempre negati; Google non riceve da noi né nome né email.
- I dati possono essere trattati anche negli Stati Uniti da Google LLC, che aderisce al Data Privacy Framework tra Unione europea e Stati Uniti.
- I dati legati al singolo visitatore si cancellano dopo 2 mesi; restano solo i numeri d'insieme.
- Per cambiare idea in qualsiasi momento: "Preferenze cookie" in fondo a ogni pagina. La domanda torna comunque dopo sei mesi.

Oltre alle pagine viste misuriamo alcuni passi: il clic su "Gioca", un articolo letto fino in fondo, una condivisione, il gioco caricato e una gara partita. Nel gioco aperto dal browser Google Analytics parte solo se hai già premuto "Accetta" sul sito; le app non lo usano.""",
    "en": """**Visit measurement (Google Analytics 4).** Only if you press "Accept" in the box shown on your first visit does the site load the Google tag with Google Analytics 4, services of Google Ireland Limited. It tells us how many people visit the pages, from which country and kind of device, and where they come from. The legal basis is your consent (Article 6(1)(a) GDPR). Until you accept, the service is not loaded and stores no cookie. "Reject" carries the same weight as "Accept" and the site works the same way.

- Cookies used: `_ga` and `_ga_<number>`, lasting up to 2 years.
- Consent for advertising and for ad personalisation always stays denied; Google receives neither your name nor your email from us.
- Data may also be processed in the United States by Google LLC, which participates in the EU-US Data Privacy Framework.
- Data tied to an individual visitor are deleted after 2 months; only aggregate figures remain.
- To change your mind at any time: "Cookie preferences" at the bottom of every page. The question comes back after six months in any case.

Besides page views we measure a few steps: a click on "Play", an article read to the end, a share, the game loaded and a race started. In the browser game Google Analytics starts only if you have already pressed "Accept" on the site; the apps do not use it.""",
    "de": """**Besuchsmessung (Google Analytics 4).** Nur wenn du im Fenster beim ersten Besuch auf "Akzeptieren" drückst, lädt die Website das Google-Tag mit Google Analytics 4, Dienste der Google Ireland Limited. Er zeigt uns, wie viele Menschen die Seiten besuchen, aus welchem Land und mit welcher Art von Gerät, und woher sie kommen. Rechtsgrundlage ist deine Einwilligung (Art. 6 Abs. 1 lit. a DSGVO). Solange du nicht zustimmst, wird der Dienst nicht geladen und setzt kein Cookie. "Ablehnen" wiegt genauso viel wie "Akzeptieren", und die Website funktioniert genauso.

- Verwendete Cookies: `_ga` und `_ga_<Nummer>`, Laufzeit bis zu 2 Jahre.
- Die Einwilligungen für Werbung und personalisierte Anzeigen bleiben immer verweigert; Google erhält von uns weder Namen noch E-Mail.
- Die Daten können auch in den USA von Google LLC verarbeitet werden, die am EU-US Data Privacy Framework teilnimmt.
- Daten zu einzelnen Besuchern werden nach 2 Monaten gelöscht; es bleiben nur Gesamtzahlen.
- Deine Entscheidung kannst du jederzeit ändern: "Cookie-Einstellungen" am Ende jeder Seite. Nach sechs Monaten fragen wir ohnehin erneut.

Neben Seitenaufrufen messen wir einige Schritte: den Klick auf "Spielen", einen zu Ende gelesenen Artikel, das Teilen, das geladene Spiel und ein gestartetes Rennen. Im Browserspiel startet Google Analytics nur, wenn du auf der Website bereits "Akzeptieren" gedrückt hast; die Apps nutzen es nicht.""",
}


def sezione(lg, ga4):
    return BASE[lg] + "\n\n" + (CON[lg] if ga4 else SENZA[lg]) + "\n"

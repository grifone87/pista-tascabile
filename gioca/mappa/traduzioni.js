// Mappa d'Italia in inglese e tedesco. Le scritte restano in italiano nella pagina (come L.cs nel gioco): questo file le traduce a video.
// Lingua: quella che il gioco manda nello stato (lingua: it/en/de); finché non arriva, quella del browser (né italiano né tedesco = inglese).
// Aggiungere una scritta: una riga in D (testo esatto) oppure in P (modello con numeri o nomi). Una scritta che non è qui resta in italiano, senza errori.
(function () {
  'use strict';
  const D = {
    // titoli e strisce
    'Scegli la città dove correre': ['Choose the city to race in', 'Wähle die Stadt für dein Rennen'],
    'Le 12 prove seguono la pista, da Sestri a Sirmione': ['The 12 tests follow the track, from Sestri to Sirmione', 'Die 12 Prüfungen folgen der Strecke, von Sestri bis Sirmione'],
    'Una città a settimana, uguale per tutti': ['One city a week, the same for everyone', 'Jede Woche eine Stadt, für alle gleich'],
    'Scegli la città e trova una stanza': ['Choose the city and find a room', 'Wähle die Stadt und finde einen Raum'],
    'La tua Italia': ['Your Italy', 'Dein Italien'], 'La prossima': ['Next up', 'Als Nächstes'], 'la prossima': ['next up', 'als Nächstes'], 'appena corsa': ['just raced', 'gerade gefahren'], 'Hai corso a': ['You raced in', 'Du bist gefahren in'], 'CORRI!': ['RACE!', 'LOS!'], 'ANCORA': ['AGAIN', 'NOCHMAL'],
    'Tocca GIOCA: parte appena pronto': ['Tap PLAY: it starts when ready', 'Tippe SPIELEN: startet, sobald bereit'],
    'Il tuo primo giro': ['Your first lap', 'Deine erste Runde'], 'Un giro solo, insieme a Nonno Gino.': ['Just one lap, together with Grandpa Gino.', 'Nur eine Runde, zusammen mit Opa Gino.'], 'Dosa il gas, resta in pista, batti tutti.': ['Feather the throttle, stay on track, beat everyone.', 'Dosiere das Gas, bleib auf der Bahn, schlag alle.'], 'GIOCA': ['PLAY', 'SPIELEN'], 'Ho già un profilo': ['I already have a profile', 'Ich habe schon ein Profil'],
    'Riparti da': ['Start again from', 'Weiter in'], 'È la prima volta?': ['First time here?', 'Zum ersten Mal hier?'], 'Giro guidato con Nonno Gino': ['Guided lap with Grandpa Gino', 'Geführte Runde mit Opa Gino'], 'Il gioco sta ancora arrivando: scegli, parte da solo': ['The game is still loading: choose, it starts by itself', 'Das Spiel lädt noch: wähle, es startet von selbst'], 'GUIDAMI': ['GUIDE ME', 'STARTEN'], 'Subito in gara': ['Straight to the race', 'Direkt ins Rennen'], 'La prossima prova': ['Your next test', 'Deine nächste Prüfung'], 'Sfida della settimana': ['Weekly challenge', 'Wochen-Challenge'],
    'Gioca con un amico': ['Play with a friend', 'Spiel mit einem Freund'], 'Crea la stanza e manda il codice': ['Create the room and send the code', 'Erstelle den Raum und schick den Code'],
    'GARA!': ['RACE!', 'RENNEN!'], 'PROVA!': ['TEST!', 'PRÜFUNG!'], 'SFIDA!': ['CHALLENGE!', 'CHALLENGE!'], 'CREA': ['CREATE', 'ERSTELLEN'],
    'Gara': ['Race', 'Rennen'], 'Scuola': ['School', 'Schule'], 'Sfida': ['Challenge', 'Challenge'],
    'Italia': ['Italy', 'Italien'], 'Piste': ['Tracks', 'Strecken'], 'Gioca': ['Play', 'Spielen'], 'La gara di oggi, la carriera, la scuola e l\'online.': ['Today\'s race, career, school and online.', 'Das heutige Rennen, Karriere, Schule und Online.'], 'La mia pista': ['My track', 'Meine Strecke'], 'Profilo': ['Profile', 'Profil'], 'Crea profilo': ['Create profile', 'Profil anlegen'], 'Opzioni': ['Options', 'Optionen'],
    'nuova': ['new', 'neu'], '1 prova': ['1 test', '1 Prüfung'], 'questa settimana': ['this week', 'diese Woche'], 'stanze': ['rooms', 'Räume'],
    // scheda della città
    'Assetto uguale per tutti: conta solo come guidi.': ['Same setup for everyone: only your driving counts.', 'Gleiches Setup für alle: Es zählt nur, wie du fährst.'],
    'Prove libere': ['Practice', 'Freies Training'], 'Allenati': ['Practise', 'Trainieren'], 'Entra': ['Join', 'Beitreten'], 'Ho capito': ['Got it', 'Verstanden'], 'Mappa': ['Map', 'Karte'],
    'Medaglia da prendere': ['Medal to win', 'Medaille zu holen'],
    'Qui le prove della scuola arrivano più avanti.': ['School tests will come here later.', 'Die Prüfungen der Schule kommen hier später.'],
    'Il tuo tempo: ancora da fare.': ['Your time: still to set.', 'Deine Zeit: noch offen.'],
    'Crea una stanza e manda il codice agli amici. Se il codice lo hai ricevuto tu, tocca «Ho un codice».': ['Create a room and send the code to your friends. If someone sent you a code, tap “I have a code”.', 'Erstelle einen Raum und schick den Code an deine Freunde. Hast du einen Code bekommen, tippe auf „Ich habe einen Code“.'], 'Ho un codice': ['I have a code', 'Ich habe einen Code'],
    'Primi giri': ['First laps', 'Erste Runden'],
    'chiusa': ['locked', 'gesperrt'], 'Questa città è ancora chiusa': ['This city is still locked', 'Diese Stadt ist noch gesperrt'],
    'Hai già lasciato un parere: puoi aprirla adesso.': ['You already gave feedback: you can open it now.', 'Du hast schon Feedback gegeben: Du kannst sie jetzt öffnen.'],
    'Inizia da': ['Start from', 'Starte in'], 'SBLOCCA TUTTO': ['UNLOCK ALL', 'FREISCHALTEN'], 'Iscriviti gratis e sblocchi': ['Sign up free and unlock', 'Gratis anmelden und freischalten'],
    'Tutte e dodici le città, subito': ['All twelve cities, right away', 'Alle zwölf Städte, sofort'], 'Il voto per la prossima città': ['Your vote for the next city', 'Deine Stimme für die nächste Stadt'],
    'Il tuo tempo in classifica contro tutti': ['Your time on the leaderboard against everyone', 'Deine Zeit in der Bestenliste gegen alle'], 'Il distintivo di Pilota fondatore': ['The Founding driver badge', 'Das Abzeichen Gründungsfahrer'],
    'I progressi salvati su ogni dispositivo': ['Progress saved on every device', 'Fortschritt auf jedem Gerät gespeichert'],
    'Oppure': ['Or', 'Oder'], 'Lascia il parere': ['Give feedback', 'Feedback geben'], 'Oppure gioca': ['Or just play', 'Oder spiel einfach'], 'APRI LA CITTÀ': ['OPEN THE CITY', 'STADT ÖFFNEN'], 'Aprile tutte': ['Open them all', 'Alle öffnen'],
    'con iscrizione': ['with sign-up', 'mit Anmeldung'], 'ISCRIVITI': ['SIGN UP', 'ANMELDEN'],
    "Questa città si apre con l'iscrizione: soprannome ed email, oppure Google.": ['Sign up to open this city: nickname and email, or Google.', 'Diese Stadt öffnet sich mit der Anmeldung: Spitzname und E-Mail oder Google.'],
    'Pisa e Roma San Pietro sono sempre aperte.': ["Pisa and Rome St Peter's are always open.", 'Pisa und Rom Petersplatz sind immer offen.'],
    // avvisi
    'Torna alla mappa': ['Back to the map', 'Zurück zur Karte'], 'Monto la pista…': ['Building the track…', 'Die Strecke wird aufgebaut…'],
    'La mappa 3D non parte su questo dispositivo. Prova con un altro browser.': ["The 3D map won't start on this device. Try another browser.", 'Die 3D-Karte startet auf diesem Gerät nicht. Versuch es mit einem anderen Browser.'],
    'Il gioco si sta ancora caricando: tra poco si apre.': ['The game is still loading: it will open shortly.', 'Das Spiel lädt noch: Gleich geht es auf.'],
    "Mappa d'Italia in rilievo con la pista che collega le città": ['Relief map of Italy with the track linking the cities', 'Reliefkarte Italiens mit der Strecke, die die Städte verbindet'],
    'Il codice della stanza': ['The room code', 'Der Raum-Code'], 'Te lo manda chi ha creato la stanza.': ['You get it from whoever created the room.', 'Du bekommst ihn von der Person, die den Raum erstellt hat.'], 'Controlla il codice: sono almeno 6 lettere e numeri.': ['Check the code: it has at least 6 letters and numbers.', 'Prüfe den Code: mindestens 6 Buchstaben und Zahlen.'], 'Annulla': ['Cancel', 'Abbrechen'], 'ENTRA': ['JOIN', 'BEITRETEN'],
    'Cosa vuoi fare': ['What do you want to do', 'Was möchtest du tun'], 'Caricamento': ['Loading', 'Laden'], 'Chiudi': ['Close', 'Schließen'],
    // crediti (nomi, autori e licenze restano come sono)
    'Crediti': ['Credits', 'Credits'], 'Foto delle città': ['City photos', 'Fotos der Städte'], 'foto': ['photo', 'Foto'],
    'Coste: Natural Earth · Rilievo: Mapzen Terrain Tiles (AWS) · Città: © OpenStreetMap contributors ·': ['Coastlines: Natural Earth · Terrain: Mapzen Terrain Tiles (AWS) · Cities: © OpenStreetMap contributors ·', 'Küsten: Natural Earth · Gelände: Mapzen Terrain Tiles (AWS) · Städte: © OpenStreetMap contributors ·'],
    'Pianta delle città: © OpenStreetMap contributors (': ['City plans: © OpenStreetMap contributors (', 'Stadtpläne: © OpenStreetMap contributors ('],
    ') · Rilievo: TINITALY/01, INGV (CC BY 4.0) · Edifici e terreno: LiDAR 1 m, MASE (CC BY 4.0)': [') · Terrain: TINITALY/01, INGV (CC BY 4.0) · Buildings and ground: LiDAR 1 m, MASE (CC BY 4.0)', ') · Gelände: TINITALY/01, INGV (CC BY 4.0) · Gebäude und Boden: LiDAR 1 m, MASE (CC BY 4.0)'],
    'Mappa d’Italia: coste Natural Earth (pubblico dominio) · rilievo': ['Map of Italy: coastlines Natural Earth (public domain) · terrain', 'Italienkarte: Küsten Natural Earth (gemeinfrei) · Gelände'],
    'su AWS · three.js (MIT) · Nunito e Barlow Condensed (OFL)': ['on AWS · three.js (MIT) · Nunito and Barlow Condensed (OFL)', 'auf AWS · three.js (MIT) · Nunito und Barlow Condensed (OFL)'],
    'Foto da Wikimedia Commons, ritoccate da noi in stile cartone. Le versioni ritoccate restano con la stessa licenza.': ['Photos from Wikimedia Commons, retouched by us in a cardboard cut-out style. The retouched versions keep the same licence.', 'Fotos von Wikimedia Commons, von uns im Pappfiguren-Stil bearbeitet. Die bearbeiteten Fassungen behalten dieselbe Lizenz.'],
    // città e regioni
    'Roma': ['Rome', 'Rom'], 'Roma San Pietro': ["Rome St Peter's", 'Rom Petersdom'], 'Firenze': ['Florence', 'Florenz'], 'Milano': ['Milan', 'Mailand'], 'Napoli': ['Naples', 'Neapel'], 'Torino': ['Turin', 'Turin'],
    'Toscana': ['Tuscany', 'Toskana'], 'Lombardia': ['Lombardy', 'Lombardei'], 'Sicilia': ['Sicily', 'Sizilien'], 'Lazio': ['Lazio', 'Latium'], 'Umbria': ['Umbria', 'Umbrien'], 'Liguria': ['Liguria', 'Ligurien'], 'Veneto': ['Veneto', 'Venetien'], 'Campania': ['Campania', 'Kampanien'], 'Piemonte': ['Piedmont', 'Piemont'],
    // patenti (come in L.cs)
    'Allievo': ['Rookie', 'Anfänger'], 'Pilota': ['Driver', 'Fahrer'], 'Esperto': ['Expert', 'Experte'], 'Collaudatore': ['Test driver', 'Testfahrer'],
    // la frase della scheda di ogni città
    'Una lingua di terra fra due baie: si corre sul lungomare, con la spiaggia di fianco.': ['A strip of land between two bays: you race along the seafront, with the beach beside you.', 'Eine Landzunge zwischen zwei Buchten: Gefahren wird an der Uferpromenade, der Strand gleich daneben.'],
    'La Torre pende di circa 4 gradi. La strada le passa ai piedi: la tua auto, invece, deve restare dritta.': ['The Tower leans about 4 degrees. The road runs past its foot: your car, though, has to stay straight.', 'Der Turm neigt sich um rund 4 Grad. Die Straße führt an seinem Fuß vorbei: Dein Auto aber muss gerade bleiben.'],
    'Piazza Navona ha la forma dello stadio di Domiziano, dove si gareggiava già quasi duemila anni fa.': ['Piazza Navona has the shape of the Stadium of Domitian, where people were already competing almost two thousand years ago.', 'Die Piazza Navona hat die Form des Domitian-Stadions, in dem schon vor fast zweitausend Jahren Wettkämpfe stattfanden.'],
    'Rasa al suolo dal terremoto del 1693 e ricostruita tutta in pietra color miele.': ['Razed by the 1693 earthquake and rebuilt entirely in honey-coloured stone.', 'Vom Erdbeben 1693 dem Erdboden gleichgemacht und ganz aus honigfarbenem Stein wiederaufgebaut.'],
    'La basilica di San Francesco guarda la valle dal Duecento. Il giro le passa davanti alla facciata.': ['The Basilica of St Francis has looked over the valley since the 13th century. The lap passes in front of its façade.', 'Die Basilika San Francesco blickt seit dem 13. Jahrhundert über das Tal. Die Runde führt an ihrer Fassade vorbei.'],
    'La torre degli Asinelli è alta 97 metri: nel plastico in scala 1:32 supera i tre metri.': ['The Asinelli tower is 97 metres tall: in the 1:32 scale model it stands over three metres.', 'Der Asinelli-Turm ist 97 Meter hoch: Im Modell im Maßstab 1:32 misst er über drei Meter.'],
    "L'Arena ha circa duemila anni e si usa ancora. Il giro la costeggia su piazza Bra.": ['The Arena is about two thousand years old and still in use. The lap runs alongside it on Piazza Bra.', 'Die Arena ist rund zweitausend Jahre alt und wird noch genutzt. Die Runde führt auf der Piazza Bra an ihr entlang.'],
    'Una penisola sottile nel lago di Garda, con un castello che ha il porto dentro le mura.': ['A slender peninsula in Lake Garda, with a castle that has its harbour inside the walls.', 'Eine schmale Halbinsel im Gardasee, mit einer Burg, deren Hafen innerhalb der Mauern liegt.'],
    'Dal Duomo a piazza della Signoria, poi il lungarno con il Ponte Vecchio di fianco e ritorno da via dei Tornabuoni.': ['From the Duomo to Piazza della Signoria, then along the Arno with the Ponte Vecchio beside you, and back via Via dei Tornabuoni.', 'Vom Dom zur Piazza della Signoria, dann am Arno entlang mit dem Ponte Vecchio daneben und zurück über die Via dei Tornabuoni.'],
    "Si parte davanti al colonnato, si scende per via della Conciliazione verso Castel Sant'Angelo e si torna per Borgo Santo Spirito.": ["You start in front of the colonnade, head down Via della Conciliazione towards Castel Sant'Angelo and come back along Borgo Santo Spirito.", 'Start vor den Kolonnaden, dann die Via della Conciliazione hinunter zur Engelsburg und zurück über den Borgo Santo Spirito.'],
    'Piazza del Duomo davanti alla Galleria, piazza della Scala e ritorno per corso Vittorio Emanuele II.': ['Piazza del Duomo in front of the Galleria, Piazza della Scala and back along Corso Vittorio Emanuele II.', 'Piazza del Duomo vor der Galleria, Piazza della Scala und zurück über den Corso Vittorio Emanuele II.'],
    "Il rione Santa Lucia: via Partenope davanti a Castel dell'Ovo, la Fontana del Gigante e tante curve fra le case.": ["The Santa Lucia quarter: Via Partenope in front of Castel dell'Ovo, the Giant's Fountain and lots of corners between the houses.", "Das Viertel Santa Lucia: Via Partenope vor dem Castel dell'Ovo, der Gigantenbrunnen und viele Kurven zwischen den Häusern."],
  };
  const DIFF = { facile: ['easy', 'leicht'], media: ['medium', 'mittel'], impegnativa: ['demanding', 'anspruchsvoll'] };
  const d = (s, l) => (D[s] ? D[s][l] : s);                                   // una parola dal dizionario, se c'è
  const num = (s, l) => (l === 0 ? s.replace(/\./g, ',') : s);               // 1.353 -> 1,353 in inglese
  const gradi = (s, l) => s.split(/ ed? /).map(x => d(x, l)).join(l ? ' und ' : ' and ');
  // modelli: [espressione, (pezzi, l) => testo]   l: 0 inglese, 1 tedesco
  const P = [
    [/^(\d+) città su (\d+)$/, (m, l) => [`${m[1]} of ${m[2]} cities`, `${m[1]} von ${m[2]} Städten`][l]],
    [/^Ancora (.+)$/, (m, l) => [`${d(m[1], l)} again`, `Nochmal ${d(m[1], l)}`][l]],
    [/^appena corsa · (\d+)°$/, (m, l) => [`just raced · P${m[1]}`, `gerade gefahren · ${m[1]}.`][l]],
    [/^: finisci una gara a (.+), lascia un parere e apri una città a scelta\.$/, (m, l) => [`: finish a race in ${d(m[1], l)}, give feedback and open a city of your choice.`, `: Beende ein Rennen in ${d(m[1], l)}, gib Feedback und öffne eine Stadt deiner Wahl.`][l]],
    [/^: hai già corso a (.+)\. Lascia un parere e apri una città a scelta\.$/, (m, l) => [`: you have already raced in ${d(m[1], l)}. Give feedback and open a city of your choice.`, `: Du bist schon in ${d(m[1], l)} gefahren. Gib Feedback und öffne eine Stadt deiner Wahl.`][l]],
    [/^Due minuti a (.+) per imparare i comandi$/, (m, l) => [`Two minutes in ${d(m[1], l)} to learn the controls`, `Zwei Minuten in ${d(m[1], l)}, um die Steuerung zu lernen`][l]],
    [/^Corri a (.+)$/, (m, l) => [`Race in ${d(m[1], l)}`, `Fahr in ${d(m[1], l)}`][l]],
    [/^(.+), un avversario\. Il tuo giro migliore: ancora da fare\.$/, (m, l) => [`${m[1]}, one opponent. Your best lap: still to set.`, `${m[1]}, ein Gegner. Deine beste Runde: noch offen.`][l]],
    [/^(.+), un avversario$/, (m, l) => [`${m[1]}, one opponent`, `${m[1]}, ein Gegner`][l]],
    [/^(\d+) prove$/, (m, l) => [`${m[1]} tests`, `${m[1]} Prüfungen`][l]],
    [/^(.*), patente (.+)$/, (m, l) => (m[1] ? d(m[1], l) + ', ' : '') + [`${m[2]} licence`, `Führerschein ${m[2]}`][l]],
    [/^Patente (.+)$/, (m, l) => [`Licence: ${gradi(m[1], l)}`, `Führerschein: ${gradi(m[1], l)}`][l]],
    [/^(\d+) giri da soli(?: con la (.+))?, fino a domenica$/, (m, l) => [`${m[1]} laps on your own${m[2] ? ' in the ' + m[2] : ''}, until Sunday`, `${m[1]} Runden allein${m[2] ? ' mit dem ' + m[2] : ''}, bis Sonntag`][l]],
    [/^(\d+) giri da soli, stessa auto e stesso assetto per tutti\. Chiude domenica a mezzanotte\.$/, (m, l) => [`${m[1]} laps on your own, same car and same setup for everyone. Closes Sunday at midnight.`, `${m[1]} Runden allein, gleiches Auto und gleiches Setup für alle. Endet Sonntag um Mitternacht.`][l]],
    [/^La sfida di questa settimana è a (.+)\. Qui puoi allenarti: prima o poi tocca anche a questa città\.$/, (m, l) => [`This week's challenge is in ${d(m[1], l)}. You can practise here: sooner or later it will be this city's turn.`, `Die Challenge dieser Woche ist in ${d(m[1], l)}. Hier kannst du trainieren: Früher oder später ist auch diese Stadt dran.`][l]],
    [/^Giro di (\d+) m in scala 1:32, ([\d.]+) m dal vero\.(?: Difficoltà (facile|media|impegnativa)\.)?$/, (m, l) => [`Lap of ${m[1]} m at 1:32 scale, ${num(m[2], l)} m in real life.${m[3] ? ' Difficulty: ' + DIFF[m[3]][l] + '.' : ''}`, `Runde von ${m[1]} m im Maßstab 1:32, ${m[2]} m in echt.${m[3] ? ' Schwierigkeit: ' + DIFF[m[3]][l] + '.' : ''}`][l]],
    [/^Foto: (.+), Wikimedia Commons\. Ritoccata\.$/, (m, l) => [`Photo: ${m[1]}, Wikimedia Commons. Retouched.`, `Foto: ${m[1]}, Wikimedia Commons. Bearbeitet.`][l]],
    [/^Scarico il gioco… (\d+)%$/, (m, l) => [`Downloading the game… ${m[1]}%`, `Das Spiel wird geladen… ${m[1]}%`][l]],
    [/^([^:]+): (.+, CC [^,]+,)$/, (m, l) => `${d(m[1], l)}: ${m[2]}`],                      // riga dell'elenco delle foto nei crediti
  ];
  const codice = s => { s = String(s || '').slice(0, 2).toLowerCase(); return s === 'it' ? 0 : s === 'de' ? 2 : 1; };
  let L = codice(navigator.language || 'en');
  function tr(s) {
    if (!L) return s; const k = s.trim(); if (!k || k.length > 260) return s; let r;
    if (Object.prototype.hasOwnProperty.call(D, k)) r = D[k][L - 1]; else for (const [e, f] of P) { const m = k.match(e); if (m) { r = f(m, L - 1); break; } }
    return r == null || r === k ? s : s.replace(k, () => r);
  }
  const ATTR = ['aria-label', 'title', 'alt'], testi = new WeakMap(), attr = new WeakMap(); let cambiato = false;
  // ogni nodo ricorda il suo testo italiano: così si può cambiare lingua senza ricaricare
  function nodo(n) { const p = n.parentNode; if (!p || p.nodeName === 'SCRIPT' || p.nodeName === 'STYLE') return; const o = testi.get(n), it = o && o.out === n.nodeValue ? o.it : n.nodeValue, out = tr(it); testi.set(n, { it, out }); if (out !== n.nodeValue) { n.nodeValue = out; cambiato = true; } }
  function attributi(e) { let o = attr.get(e); for (const a of ATTR) { if (!e.hasAttribute(a)) continue; const v = e.getAttribute(a); if (!o) attr.set(e, o = {}); const q = o[a], it = q && q.out === v ? q.it : v, out = tr(it); o[a] = { it, out }; if (out !== v) e.setAttribute(a, out); } }
  function ramo(r) { if (r.nodeType === 3) { nodo(r); return; } if (r.nodeType !== 1) return; attributi(r); const w = document.createTreeWalker(r, NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT); for (let n = w.nextNode(); n; n = w.nextNode()) n.nodeType === 3 ? nodo(n) : attributi(n); }
  // la pillola che segna Gara/Scuola/Sfida/Online è stata misurata sulle scritte italiane: la rimisuro
  function pillola() { const x = document.querySelector('#modi button[aria-pressed="true"]'), b = document.querySelector('#modi b'); if (x && b) { b.style.width = x.offsetWidth + 'px'; b.style.transform = `translateX(${x.offsetLeft}px)`; } }
  function tutto() { document.documentElement.lang = ['it', 'en', 'de'][L]; ramo(document.body); pillola(); oss.takeRecords(); }
  const oss = new MutationObserver(l => { cambiato = false; for (const m of l) { if (m.type === 'characterData') nodo(m.target); else if (m.type === 'attributes') attributi(m.target); else for (const n of m.addedNodes) ramo(n); } if (cambiato) pillola(); });
  function avvia() { oss.observe(document.body, { subtree: true, childList: true, characterData: true, attributes: true, attributeFilter: ATTR }); tutto(); }
  window.addEventListener('message', e => { const m = e.data || {}; if (m.tipo !== 'stato') return; try { const l = JSON.parse(m.s).lingua; if (l && codice(l) !== L) { L = codice(l); setTimeout(tutto, 0); } } catch (x) {} });
  window.TRADUZIONI = { lingua: () => L, imposta: l => { L = codice(l); tutto(); }, tr, D, P };
  if (document.body) avvia(); else document.addEventListener('DOMContentLoaded', avvia);
})();

# -*- coding: utf-8 -*-
"""Due pagine nate dalle ricerche vere (piano SEO approvato da Matteo il 30/12/2026):
"gioco" = il gioco col nome che la gente cerca; "disegna" = disegnatore di piste, stesse regole e stesso codice del gioco.
Le marche si citano solo nel testo, come paragone: mai nei titoli. Le chiama build.py.
APERTO_IN_GIOCO: metterlo a True solo quando il costruttore nel browser è aperto dal primo livello e /gioca/?pista=PT-... funziona."""
import json

import piste
import testi

APERTO_IN_GIOCO = True  # dalla 0.80 (30/12/2026)
OTTO = "XSLLllLLULLLUrrrDrRRRRrrDl"  # trovato provando: chiuso, con 6 cm di ponte, controllato con le regole del gioco
LINGUE = ["it", "en", "de"]
FILE = {
    "gioco": {"it": "gioco-pista-macchinine-online.html", "en": "slot-car-racing-game.html", "de": "autorennbahn-spiel-online.html"},
    "disegna": {"it": "disegnare-pista-macchinine.html", "en": "slot-car-track-layouts.html", "de": "autorennbahn-streckenplaner.html"},
}
VOCE = {"gioco": ("Gioco pista macchinine", "Slot car racing game", "Autorennbahn Spiel"),
        "disegna": ("Disegna la tua pista", "Track layout planner", "Streckenplaner")}

GIOCO = {
    "it": {
        "titolo": "Gioco pista macchinine online: gratis nel browser",
        "descr": "La pista elettrica delle macchinine diventa un gioco online: dodici città italiane vere in scala 1:32, un solo comando, il gas. Gratis e senza installare nulla.",
        "h1": "Gioco pista macchinine online",
        "intro": "La pista elettrica di quando eri piccolo, sulle strade vere di dodici città italiane. Apri il browser, premi il gas e molla prima della curva.",
        "s1": "Come si gioca", "tasti_t": "I comandi", "tasti": [("W", "gas"), ("S", "freno"), ("A e D", "controsterzo, quando parte la coda"), ("C", "cambio corsia"), ("Spazio", "rimette l’auto in pista")],
        "passi": ["Apri il gioco e scegli una città sulla mappa d’Italia.", "Scegli l’auto e quanti avversari vuoi.", "Gas sul dritto, piede leggero in curva. Chi tiene sempre giù finisce fuori."],
        "s2": "La pista elettrica, con una città attorno",
        "p2": ["Le macchinine corrono in una fessura, come sulle piste elettriche vere: lo sterzo non c’è, conta quanto gas dai. Gli appassionati le chiamano slot car, dall’inglese slot, fessura. Le slot machine non c’entrano niente.",
               "La differenza è il tavolo. Qui la pista passa sul lungomare di Sestri Levante, sotto i portici di Bologna, tra i palazzi di Noto. Le vie seguono la pianta vera, ridotta in scala 1:32: trentadue volte più piccola."],
        "s3": "Cosa puoi fare",
        "punti": ["Gare contro avversari guidati dal computer, da soli o online con altri quattro amici.", "Una scuola piloti che parte dalle basi.", "Una sfida diversa ogni settimana, con la classifica.", "Un garage dove regolare rapporto, gomme e peso."],
        "leggi": "Per cominciare bene", "link": [("articoli/come-guidare-slot-car-in-curva/", "Come guidare in curva senza uscire"), ("articoli/cos-e-una-slot-car/", "Cos’è una slot car"), ("@disegna", "Disegna la tua pista macchinine")],
        "citta": "Scegli la città",
        "faq_t": "Domande frequenti",
        "faq": [("Il gioco della pista macchinine è gratis?", "Sì. Si gioca gratis nel browser, senza installare nulla e senza pubblicità. È un Playtest Alpha, cioè una versione di prova che migliora di continuo."),
                testi._FAQ_ISCRIVI[0],
                ("Funziona sul telefono?", "Nel browser si gioca solo dal computer, con la tastiera. L’app per Android e quella per Meta Quest 3 sono in arrivo."),
                ("Serve essere bravi?", "Per partire no, basta un tasto. Per andare forte sì: vince chi frena al punto giusto, non chi tiene sempre il gas premuto."),
                ("È adatto ai bambini?", "Sì, non ci sono violenza né pubblicità. La scuola piloti e l’aiuto alla frenata accompagnano chi comincia."),
                ("Posso costruire una pista mia?", "Sì. Con il disegnatore di questo sito monti rettilinei, curve, salite e ponti e vedi subito quanto spazio serve in casa.")]},
    "en": {
        "titolo": "Slot Car Racing Game: play free online, no download",
        "descr": "A slot car racing game that runs in your browser: twelve real Italian cities at 1:32 scale and one control, the throttle. Free, no ads, nothing to install.",
        "h1": "Slot Car Racing Game",
        "intro": "Slot car racing on the real streets of twelve Italian cities. Open your browser, squeeze the throttle and lift before the corner.",
        "s1": "How to play", "tasti_t": "Controls", "tasti": [("W", "throttle"), ("S", "brake"), ("A and D", "counter-steer when the tail slides"), ("C", "change lane"), ("Space", "put the car back on track")],
        "passi": ["Open the game and pick a city on the map of Italy.", "Choose your car and how many rivals you want.", "Full throttle on the straights, gentle in the corners. Keep it pinned and you will fly off."],
        "s2": "A slot car track with a city around it",
        "p2": ["The cars run in a slot, just like the electric race sets many of us had at home. There is no steering wheel: what matters is how much power you give, and when you take it away.",
               "What changes is the table. Here the track follows the seafront in Sestri Levante, the porticoes of Bologna and the baroque streets of Noto. The streets keep their real layout, shrunk to 1:32 scale: thirty-two times smaller."],
        "s3": "What you can do",
        "punti": ["Race computer drivers on your own, or up to four friends online.", "Learn the basics in the driving school.", "Take on a new challenge every week, with a leaderboard.", "Tune gearing, tyres and weight in the garage."],
        "leggi": "Get off to a good start", "link": [("articles/how-to-drive-slot-car-through-corners/", "How to take corners without flying off"), ("articles/what-is-a-slot-car/", "What is a slot car?"), ("@disegna", "Plan your own slot car track layout")],
        "citta": "Pick your city",
        "faq_t": "Frequently asked questions",
        "faq": [("Is this slot car racing game free?", "Yes. It is free to play in your browser, with nothing to install and no ads. It is a Playtest Alpha, a test version that keeps improving."),
                testi._FAQ_ISCRIVI[1],
                ("Can I play it on my phone?", "Not in the phone’s browser: you play on a computer with a keyboard. Apps for Android and Meta Quest 3 are on the way."),
                ("Is there any skill to slot cars?", "Yes, plenty. Anyone can hold the throttle down. The fast drivers are the ones who brake at the right point, stay smooth and still finish every lap on the track."),
                ("Can I race against friends?", "Yes. Up to five players can race online in the same room."),
                ("Can I build my own track?", "Yes. The planner on this site lets you put together straights, curves, ramps and bridges, and shows how much floor space you need.")]},
    "de": {
        "titolo": "Autorennbahn Spiel online: kostenlos im Browser spielen",
        "descr": "Das Autorennbahn Spiel für den Browser: zwölf echte italienische Städte im Maßstab 1:32 und nur ein Regler, das Gas. Kostenlos, ohne Werbung und Installation.",
        "h1": "Autorennbahn Spiel online",
        "intro": "Die Autorennbahn aus dem Kinderzimmer, auf den echten Straßen von zwölf italienischen Städten. Browser öffnen, Gas geben und vor der Kurve lupfen.",
        "s1": "So wird gespielt", "tasti_t": "Steuerung", "tasti": [("W", "Gas"), ("S", "Bremse"), ("A und D", "Gegenlenken, wenn das Heck kommt"), ("C", "Spurwechsel"), ("Leertaste", "Auto zurück auf die Bahn setzen")],
        "passi": ["Öffne das Spiel und wähle eine Stadt auf der Italienkarte.", "Such dir ein Auto aus und bestimme, wie viele Gegner mitfahren.", "Vollgas auf der Geraden, Gefühl in der Kurve. Wer den Finger nie hebt, fliegt ab."],
        "s2": "Eine Rennbahn mit einer Stadt drumherum",
        "p2": ["Wer mit einer Carrera Bahn aufgewachsen ist, kennt das Prinzip: Das Auto fährt in einem Schlitz, gelenkt wird nicht. Es zählt nur, wie viel Strom du gibst und wann du ihn wegnimmst.",
               "Neu ist die Umgebung. Hier führt die Bahn an der Uferpromenade von Sestri Levante entlang, durch die Arkaden von Bologna und zwischen den Palästen von Noto hindurch. Die Straßen folgen dem echten Stadtplan im Maßstab 1:32, also zweiunddreißigmal kleiner."],
        "s3": "Was dich erwartet",
        "punti": ["Rennen gegen Computergegner oder online mit bis zu vier Freunden.", "Eine Fahrschule, die bei den Grundlagen anfängt.", "Jede Woche eine neue Challenge mit Bestenliste.", "Eine Werkstatt, in der du Übersetzung, Reifen und Gewicht einstellst."],
        "leggi": "Gut in Fahrt kommen", "link": [("artikel/slotcar-kurven-fahren/", "Kurven fahren, ohne abzufliegen"), ("artikel/was-ist-ein-slotcar/", "Was ist ein Slotcar?"), ("@disegna", "Eigene Strecke mit dem Streckenplaner bauen")],
        "citta": "Wähle deine Stadt",
        "faq_t": "Häufige Fragen",
        "faq": [("Ist das Autorennbahn Spiel kostenlos?", "Ja. Du spielst kostenlos im Browser, ohne Installation und ohne Werbung. Es ist ein Playtest Alpha, also eine Testversion, die laufend besser wird."),
                testi._FAQ_ISCRIVI[2],
                ("Läuft es auf dem Handy?", "Nicht im Handy-Browser: Du spielst am Computer mit Tastatur. Die Apps für Android und Meta Quest 3 kommen noch."),
                ("Hat das Spiel etwas mit Carrera zu tun?", "Nein. Carrera ist eine Marke eines anderen Unternehmens. Wir nennen den Namen nur, weil viele die Autorennbahn so kennen. Autos und Strecken im Spiel sind unsere eigenen."),
                ("Was heißt Slotcar auf Deutsch?", "Slot heißt Schlitz, ein Slotcar ist also ein Auto, das in einem Schlitz fährt. Im Alltag sagt man meist einfach Autorennbahn."),
                ("Kann ich eine eigene Strecke bauen?", "Ja. Mit dem Streckenplaner auf dieser Seite setzt du Geraden, Kurven, Rampen und Brücken zusammen und siehst sofort, wie viel Platz du brauchst.")]},
}

DISEGNA = {
    "it": {
        "titolo": "Disegnare una pista macchinine: programma gratis online",
        "descr": "Disegna la tua pista elettrica per macchinine: aggiungi rettilinei, curve e ponti, e vedi subito lunghezza e spazio in casa. Gratis, con sei tracciati pronti.",
        "h1": "Disegna la tua pista macchinine",
        "intro": "Aggiungi un pezzo alla volta: il disegno ti dice quanto è lunga la pista e quanto spazio occupa. È gratis e non serve iscriversi.",
        "usa_t": "Come si usa", "usa": ["Tocca un pezzo per aggiungerlo in fondo al tracciato. La freccia arancione mostra dove prosegue la pista.", "Per un ponte metti due salite, passa sopra l’altro tratto e poi due discese.", "Quando sei vicino alla partenza, «Chiudi da sola» trova i pezzi che mancano.", "«Copia il collegamento» salva la pista in un indirizzo: riaprilo quando vuoi o mandalo a un amico."],
        "mis_t": "Le misure dei pezzi", "mis_h": ("Pezzo", "Misura"),
        "mis": [("Rettilineo e cambio corsia", "34,5 cm"), ("Curva stretta", "30 gradi, raggio 30 cm: ne servono 12 per un cerchio"), ("Curva larga", "30 gradi, raggio 50 cm: ne servono 12 per un cerchio"), ("Salita e discesa", "34,5 cm, 3 cm di dislivello"), ("Larghezza della pista", "19,8 cm, due corsie")],
        "mis_n": "I raggi sono misurati al centro della pista. Ogni marca ha le sue misure: prima di comprare, confronta questi numeri con quelli dei tuoi pezzi.",
        "tra_t": "Sei tracciati pronti", "tra_p": "Aprine uno e modificalo. Lo spazio comprende i bordi della pista, non lo spazio per muoversi attorno.",
        "tra": ["Ovale", "Ovale largo", "Gomito", "Esse", "Grande giro", "Otto con ponte"], "apri": "Apri nel disegno", "riga": "{m} m, {n} pezzi, spazio {a} × {b} m",
        "con_t": "Tre consigli per un tracciato che diverte", "con": ["Metti il rettilineo più lungo prima di una curva stretta: è lì che si frena e si sorpassa.", "Prova un otto con il ponte. In un anello la corsia esterna è sempre un po’ più lunga, nell’otto le due corsie si pareggiano.", "Lascia un bordo libero all’esterno delle curve: è da lì che le auto escono."],
        "gio_t": "Dal disegno al gioco", "gio": "Il disegno usa gli stessi pezzi e le stesse regole del costruttore «La mia pista» di Italy Slot Car. Copia il codice, incollalo nel costruttore del gioco e guida sulla tua pista. Nel gioco il costruttore si apre al livello 6.",
        "gio_ap": "Il disegno usa gli stessi pezzi e le stesse regole del costruttore «La mia pista» di Italy Slot Car. Premi «Guida su questa pista» e il gioco si apre con il tuo tracciato. Poi tocca «Prova in pista» e parti.",
        "guida": "Guida su questa pista",
        "faq_t": "Domande frequenti",
        "faq": [("Quanto spazio serve per una pista elettrica di macchinine?", "Un ovale semplice in scala 1:32 sta in circa {ov} metri. Per curve in più conviene partire da almeno 2 per 2 metri e lasciare un po’ di spazio attorno."),
                ("Il programma va bene per i pezzi che ho in casa?", "Va bene se hanno le misure scritte in questa pagina. Con pezzi diversi il disegno ti dà un’idea della forma, ma le misure cambiano."),
                ("Posso stampare la pista?", "Sì. Il tasto «Stampa» manda in stampa il disegno con l’elenco dei pezzi."),
                ("Serve registrarsi?", "No. Il disegno resta nel tuo browser e non viene mandato a nessuno. Per tenerlo, copia il collegamento.")]},
    "en": {
        "titolo": "Slot car track layouts: free online track planner",
        "descr": "Plan slot car track layouts online: add straights, curves and bridges and see length and floor space as you go. Free, with six ready-made layouts to start from.",
        "h1": "Slot car track layouts: plan your own",
        "intro": "Add one piece at a time and the planner shows how long your track is and how much space it takes. It is free and there is no sign-up.",
        "usa_t": "How to use the planner", "usa": ["Tap a piece to add it to the end of the track. The orange arrow shows where the track goes next.", "For a bridge, add two ramps up, cross over the other section, then two ramps down.", "Once you are near the start, “Close the loop” finds the missing pieces.", "“Copy link” saves the layout in a web address: open it again later or send it to a friend."],
        "mis_t": "Piece sizes", "mis_h": ("Piece", "Size"),
        "mis": [("Straight and lane change", "34.5 cm (13.6 in)"), ("Tight curve", "30 degrees, 30 cm (11.8 in) radius: 12 make a circle"), ("Wide curve", "30 degrees, 50 cm (19.7 in) radius: 12 make a circle"), ("Ramp up and ramp down", "34.5 cm long, 3 cm (1.2 in) of height"), ("Track width", "19.8 cm (7.8 in), two lanes")],
        "mis_n": "Radii are measured at the centre of the track. Every brand has its own sizes, so compare these figures with your own pieces before you buy.",
        "tra_t": "Six slot car track layouts to start from", "tra_p": "Open one and change it. The space includes the edges of the track, not the room you need to walk around it.",
        "tra": ["Oval", "Wide oval", "Elbow", "S-bend", "Grand loop", "Figure eight with bridge"], "apri": "Open in the planner", "riga": "{m} m ({f} ft), {n} pieces, {a} × {b} m of space",
        "con_t": "Three tips for a layout that stays fun", "con": ["Put your longest straight before a tight corner: that is where braking and overtaking happen.", "Try a figure eight with a bridge. On a plain loop the outside lane is always a little longer; on a figure eight the two lanes even out.", "Leave a border on the outside of the corners: that is where the cars come off."],
        "gio_t": "From the planner to the game", "gio": "The planner uses the same pieces and the same rules as “My track”, the builder in Italy Slot Car. Copy the code, paste it into the builder in the game and drive your own layout. In the game the builder opens at level 6.",
        "gio_ap": "The planner uses the same pieces and the same rules as “My track”, the builder in Italy Slot Car. Press “Drive this track” and the game opens with your layout. Then tap “Try on track” and go.",
        "guida": "Drive this track",
        "faq_t": "Frequently asked questions",
        "faq": [("How much space do you need for a slot car track?", "A simple 1:32 oval fits in about {ov} metres. If you want more corners, start from at least 2 by 2 metres and leave some room around it."),
                ("Does the planner match the track I already own?", "It does if your pieces have the sizes listed on this page. With other pieces it still gives you an idea of the shape, but the measurements will differ."),
                ("Can I print my layout?", "Yes. The “Print” button prints the drawing together with the list of pieces."),
                ("Do I need an account?", "No. The drawing stays in your browser and is not sent to anyone. To keep it, copy the link.")]},
    "de": {
        "titolo": "Streckenplaner für die Autorennbahn: kostenlos online",
        "descr": "Streckenplaner für deine Autorennbahn: Geraden, Kurven und Brücken zusammensetzen, Länge und Platzbedarf sofort sehen. Kostenlos, ohne Anmeldung, mit 6 Layouts.",
        "h1": "Streckenplaner für die Autorennbahn",
        "intro": "Setz ein Teil nach dem anderen an. Der Planer zeigt dir, wie lang die Strecke wird und wie viel Platz sie braucht. Kostenlos und ohne Anmeldung.",
        "usa_t": "So funktioniert der Streckenplaner", "usa": ["Tippe auf ein Teil, um es ans Ende der Strecke zu setzen. Der orange Pfeil zeigt, wo es weitergeht.", "Für eine Brücke: zwei Rampen hoch, über das andere Stück fahren, dann zwei Rampen runter.", "In der Nähe des Starts findet „Strecke schließen“ die fehlenden Teile.", "„Link kopieren“ speichert die Strecke in einer Adresse: später wieder öffnen oder an Freunde schicken."],
        "mis_t": "Die Maße der Teile", "mis_h": ("Teil", "Maß"),
        "mis": [("Gerade und Spurwechsel", "34,5 cm"), ("Enge Kurve", "30 Grad, Radius 30 cm: 12 Stück ergeben einen Kreis"), ("Weite Kurve", "30 Grad, Radius 50 cm: 12 Stück ergeben einen Kreis"), ("Rampe hoch und runter", "34,5 cm lang, 3 cm Höhe"), ("Breite der Bahn", "19,8 cm, zwei Spuren")],
        "mis_n": "Die Radien sind in der Mitte der Bahn gemessen. Jede Marke hat eigene Maße: Vergleiche die Zahlen vor dem Kauf mit deinen Schienen.",
        "tra_t": "Sechs fertige Strecken zum Weiterbauen", "tra_p": "Öffne eine und ändere sie. Der Platzbedarf enthält die Ränder der Bahn, nicht den Platz zum Herumlaufen.",
        "tra": ["Oval", "Weites Oval", "Ellbogen", "S-Kurve", "Große Runde", "Acht mit Brücke"], "apri": "Im Planer öffnen", "riga": "{m} m, {n} Teile, Platz {a} × {b} m",
        "con_t": "Drei Tipps für eine Strecke, die Spaß macht", "con": ["Leg die längste Gerade vor eine enge Kurve: Dort wird gebremst und überholt.", "Probier eine Acht mit Brücke. Bei einer einfachen Runde ist die Außenspur immer etwas länger, bei der Acht gleichen sich beide Spuren aus.", "Lass außen an den Kurven einen Rand frei: Dort fliegen die Autos ab."],
        "gio_t": "Vom Plan ins Spiel", "gio": "Der Planer nutzt dieselben Teile und dieselben Regeln wie „Meine Strecke“, der Baukasten in Italy Slot Car. Kopiere den Code, füge ihn im Baukasten des Spiels ein und fahr auf deiner eigenen Strecke. Im Spiel öffnet sich der Baukasten ab Level 6.",
        "gio_ap": "Der Planer nutzt dieselben Teile und dieselben Regeln wie „Meine Strecke“, der Baukasten in Italy Slot Car. Mit „Diese Strecke fahren“ öffnet sich das Spiel mit deiner Strecke. Dann tippst du auf „Auf der Strecke testen“ und fährst los.",
        "guida": "Diese Strecke fahren",
        "faq_t": "Häufige Fragen",
        "faq": [("Kann ich damit eine Carrera Bahn planen?", "Der Planer rechnet mit den Maßen auf dieser Seite: Geraden von 34,5 cm und Kurven mit 30 Grad. Stimmen sie mit deinen Schienen überein, passt der Plan. Wir sind unabhängig und gehören nicht zu Carrera."),
                ("Wie viel Platz braucht eine Autorennbahn?", "Ein einfaches Oval in 1:32 passt auf etwa {ov} Meter. Für mehr Kurven solltest du mit mindestens 2 mal 2 Metern planen und etwas Platz rundherum lassen."),
                ("Kann ich den Plan ausdrucken?", "Ja. Mit „Drucken“ bekommst du die Zeichnung samt Teileliste."),
                ("Muss ich mich anmelden?", "Nein. Die Zeichnung bleibt in deinem Browser und wird an niemanden geschickt. Zum Aufheben kopierst du den Link.")]},
}

# tasti e messaggi del disegnatore
TASTI = {
    "it": {"pezzi": "Pezzi", "azioni": "Tracciato", "p": [("S", "Rettilineo"), ("X", "Cambio corsia"), ("L", "Curva a sinistra"), ("R", "Curva a destra"), ("l", "Larga a sinistra"), ("r", "Larga a destra"), ("U", "Salita"), ("D", "Discesa")],
           "togli": "Togli l’ultimo", "chiudi": "Chiudi da sola", "capo": "Da capo", "stampa": "Stampa", "cod": "Codice della pista", "apri": "Apri codice", "link": "Copia il collegamento",
           "lung": "di lunghezza", "spazio": "di spazio", "n": "pezzi", "nojs": "Per disegnare serve JavaScript.",
           "js": {"S": "rettilinei", "X": "cambi corsia", "LR": "curve strette", "lr": "curve larghe", "U": "salite", "D": "discese", "chiusa": "Pista chiusa", "ape": "pista aperta", "aperta": "Pista aperta: la partenza è a {m} m", "fatta": "Pista chiusa! Copia il collegamento per tenerla.",
                  "gia": "La pista è già chiusa: togli l’ultimo pezzo per cambiarla.", "troppi": "Hai raggiunto il numero massimo di pezzi.", "terra": "Sei già a terra.", "alto": "Più in alto di 18 cm non si può.", "tocca": "Lì non ci sta: tocca un altro tratto. Passaci sopra con due salite.",
                  "giu": "Prima torna a terra con le discese.", "nochiude": "Non trovo una chiusura corta: aggiungi qualche pezzo verso la partenza.", "chiuso": "Pista chiusa con {n} pezzi in più.", "copiato": "Collegamento copiato.", "codno": "Codice non valido: controlla le lettere.", "aria": "Disegno della pista: {n} pezzi, {m} metri, {s}"}},
    "en": {"pezzi": "Pieces", "azioni": "Layout", "p": [("S", "Straight"), ("X", "Lane change"), ("L", "Left curve"), ("R", "Right curve"), ("l", "Wide left"), ("r", "Wide right"), ("U", "Ramp up"), ("D", "Ramp down")],
           "togli": "Remove last", "chiudi": "Close the loop", "capo": "Start over", "stampa": "Print", "cod": "Track code", "apri": "Open code", "link": "Copy link",
           "lung": "long", "spazio": "of space", "n": "pieces", "nojs": "The planner needs JavaScript.",
           "js": {"S": "straights", "X": "lane changes", "LR": "tight curves", "lr": "wide curves", "U": "ramps up", "D": "ramps down", "chiusa": "Track closed", "ape": "open track", "aperta": "Open track: the start is {m} m away", "fatta": "Track closed! Copy the link to keep it.",
                  "gia": "The track is already closed: remove the last piece to change it.", "troppi": "You have reached the maximum number of pieces.", "terra": "You are already at ground level.", "alto": "18 cm is as high as it goes.", "tocca": "It does not fit there: it touches another section. Go over it with two ramps up.",
                  "giu": "Come back down to the ground first.", "nochiude": "No short way to close it: add a few pieces towards the start.", "chiuso": "Track closed with {n} more pieces.", "copiato": "Link copied.", "codno": "That code is not valid: check the letters.", "aria": "Track drawing: {n} pieces, {m} metres, {s}"}},
    "de": {"pezzi": "Teile", "azioni": "Strecke", "p": [("S", "Gerade"), ("X", "Spurwechsel"), ("L", "Linkskurve"), ("R", "Rechtskurve"), ("l", "Weit links"), ("r", "Weit rechts"), ("U", "Rampe hoch"), ("D", "Rampe runter")],
           "togli": "Letztes entfernen", "chiudi": "Strecke schließen", "capo": "Neu beginnen", "stampa": "Drucken", "cod": "Streckencode", "apri": "Code öffnen", "link": "Link kopieren",
           "lung": "Länge", "spazio": "Platz", "n": "Teile", "nojs": "Der Streckenplaner braucht JavaScript.",
           "js": {"S": "Geraden", "X": "Spurwechsel", "LR": "enge Kurven", "lr": "weite Kurven", "U": "Rampen hoch", "D": "Rampen runter", "chiusa": "Strecke geschlossen", "ape": "offene Strecke", "aperta": "Offene Strecke: Bis zum Start sind es {m} m", "fatta": "Strecke geschlossen! Kopiere den Link, um sie zu behalten.",
                  "gia": "Die Strecke ist schon geschlossen: Entferne das letzte Teil, um sie zu ändern.", "troppi": "Mehr Teile gehen nicht.", "terra": "Du bist schon am Boden.", "alto": "Höher als 18 cm geht es nicht.", "tocca": "Das passt nicht: Es berührt ein anderes Stück. Fahr mit zwei Rampen darüber.",
                  "giu": "Fahr zuerst mit den Rampen wieder nach unten.", "nochiude": "Kein kurzer Weg zum Start: Setz noch ein paar Teile in seine Richtung.", "chiuso": "Mit {n} weiteren Teilen geschlossen.", "copiato": "Link kopiert.", "codno": "Der Code stimmt nicht: Prüfe die Buchstaben.", "aria": "Zeichnung der Strecke: {n} Teile, {m} Meter, {s}"}},
}


def codice(seq):
    """Come CodicePista.Codifica nel gioco."""
    pezzi, alfa = "SXUDLRlr", "23456789ABCDEFGHJKLMNPQRSTUVWXYZ"
    b, s = format(len(seq), "08b"), len(seq)
    for c in seq:
        k = pezzi.index(c)
        b += format(k, "03b")
        s = (s * 31 + k + 7) & 255
    b += format(s, "08b")
    b += "0" * (-len(b) % 5)
    return "PT" + "".join(("-" if (i // 5) % 4 == 0 else "") + alfa[int(b[i:i + 5], 2)] for i in range(0, len(b), 5))


def _faq(B, d, sost):
    voci = [(q, a.format(**sost) if "{" in a else a) for q, a in d["faq"]]
    dati = {"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [{"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in voci]}
    return ("".join(f"<details><summary>{B.esc(q)}</summary><p>{B.esc(a)}</p></details>" for q, a in voci),
            f'\n  <script type="application/ld+json">{json.dumps(dati, ensure_ascii=False)}</script>')


def _fine(B, h, quale):
    for l in B.LINGUE:
        h = h.replace(f"{B.URL}/{l}/__PAG__", f"{B.URL}/{l}/{FILE[quale][l]}").replace(f'href="../{l}/__PAG__"', f'href="../{l}/{FILE[quale][l]}"')
    assert "__PAG__" not in h
    return h


def _css(B, *nomi):
    return "".join(f'\n  <link rel="stylesheet" href="../assets/css/{n}.css?v={B.STILE}">' for n in nomi)


def pagina_gioco(B, lg):
    d, esc = GIOCO[lg], B.esc
    faq, dati = _faq(B, d, {})
    ol = "".join(f"<li>{esc(x)}</li>" for x in d["passi"])
    tasti = "".join(f"<tr><th scope=\"row\">{esc(a)}</th><td>{esc(b)}</td></tr>" for a, b in d["tasti"])
    link = "".join(f'<li><a href="{FILE["disegna"][lg] if u == "@disegna" else u}">{esc(x)}</a></li>' for u, x in d["link"])
    citta = B._pezzi(lg)["citta"]
    gioca = f'<a class="btn btn-grande" href="{B.GIOCA}">{B.PLAY}{esc(B.t("cta_gioca", lg))}</a>'
    h = "\n".join([B.head(lg, d["titolo"], d["descr"], "__PAG__", _css(B, "piste", "disegna") + B.dati_gioco(lg) + dati),
        '<body id="top">', B.barra(lg, "__PAG__", home=False), f"""
<main>
<section class="hero hero-basso">
  {B.figura('italia-pista', B.t('img_italia-pista', lg), 'hero-img', True, 'eager')}
  <div class="hero-velo"></div>
  <div class="contenitore hero-in">
    <h1>{esc(d["h1"])}</h1>
    <p class="hero-testo">{esc(d["intro"])}</p>
    <div class="azioni">{gioca}</div>
  </div>
</section>
<section class="sezione"><div class="contenitore stretto testo">
<h2>{esc(d["s1"])}</h2>
<ol>{ol}</ol>
<h3>{esc(d["tasti_t"])}</h3>
<div class="tabella"><table><tbody>{tasti}</tbody></table></div>
<h2>{esc(d["s2"])}</h2>
{"".join(f"<p>{esc(x)}</p>" for x in d["p2"])}
<h2>{esc(d["s3"])}</h2>
<ul>{"".join(f"<li>{esc(x)}</li>" for x in d["punti"])}</ul>
<h2>{esc(d["leggi"])}</h2>
<ul>{link}</ul>
</div></section>{citta}
<section class="sezione scura" id="domande"><div class="contenitore stretto">
<h2 class="centro">{esc(d["faq_t"])}</h2>
<div class="faq">{faq}</div>
<p class="centro gioca-fondo">{gioca}</p>
</div></section>
</main>""", B.piede(lg)])
    return _fine(B, h, "gioco")


def pagina_disegna(B, lg):
    d, k, esc = DISEGNA[lg], TASTI[lg], B.esc
    num = lambda v, n=1: piste.num(v, lg, n)
    carte, ov = "", ""
    for nome, p in zip(d["tra"], piste.DATI["pezzi"][:5] + [{"seq": OTTO}]):
        m = piste.misure_pezzi(p["seq"])
        a, b = _box(p["seq"])
        ov = ov or f"{num(a)} × {num(b)}"
        dritti = [(t[0], t[1], -t[2], t[3], -t[4], t[5], -t[6]) for t in m["tratti"]]  # mappa_pezzi ribalta: qui il verso è quello del disegno
        c = codice(p["seq"])
        riga = d["riga"].format(m=num(m["lunghezza"]), f=num(m["lunghezza"] / 0.3048, 0), n=m["pezzi"], a=num(a), b=num(b))
        carte += (f'<li>{piste.mappa_pezzi(dritti)}<h3>{esc(nome)}</h3><p>{esc(riga)}</p><a href="#{c}" data-pista="{c}" aria-label="{esc(d["apri"])}: {esc(nome)}">{esc(d["apri"])}</a></li>')
    faq, dati = _faq(B, d, {"ov": ov})
    app = {"@context": "https://schema.org", "@type": "WebApplication", "name": d["h1"], "description": d["descr"], "url": f"{B.URL}/{lg}/{FILE['disegna'][lg]}", "applicationCategory": "DesignApplication",
           "operatingSystem": "Web", "browserRequirements": "JavaScript", "inLanguage": lg, "isAccessibleForFree": True, "offers": {"@type": "Offer", "price": "0", "priceCurrency": "EUR"}, "publisher": {"@type": "Organization", "name": B.t("nome", lg), "url": f"{B.URL}/"}}
    dati += f'\n  <script type="application/ld+json">{json.dumps(app, ensure_ascii=False)}</script>'
    pz = "".join(f'<button type="button" data-p="{c}">{esc(n)}</button>' for c, n in k["p"])
    gioca = f'<a class="btn btn-grande d-guida" href="{B.GIOCA}">{B.PLAY}{esc(d["guida"] if APERTO_IN_GIOCO else B.t("cta_gioca", lg))}</a>'
    el = lambda voci, t="ul": f"<{t}>" + "".join(f"<li>{esc(x)}</li>" for x in voci) + f"</{t}>"
    h = "\n".join([B.head(lg, d["titolo"], d["descr"], "__PAG__", _css(B, "piste", "disegna") + dati),
        '<body id="top" class="pagina-testo">', B.barra(lg, "__PAG__", home=False), f"""
<main class="contenitore testo pag-seo">
<h1>{esc(d["h1"])}</h1>
<p class="guida">{esc(d["intro"])}</p>
<noscript><p class="avviso">{esc(k["nojs"])}</p></noscript>
<section class="disegna" id="disegna" aria-label="{esc(d["h1"])}" hidden>
  <div>
    <svg class="d-pista" role="img" preserveAspectRatio="xMidYMid meet"></svg>
    <ul class="d-num"><li><b class="d-lung"></b>{esc(k["lung"])}</li><li><b class="d-spazio"></b>{esc(k["spazio"])}</li><li><b class="d-n"></b>{esc(k["n"])}</li></ul>
    <p class="d-stato" tabindex="-1"></p>
    <p class="d-msg" role="status"></p>
    <ul class="d-lista"></ul>
  </div>
  <div class="d-tasti">
    <h2>{esc(k["pezzi"])}</h2>{pz}
    <h2>{esc(k["azioni"])}</h2>
    <button type="button" class="forte" data-f="chiudi">{esc(k["chiudi"])}</button><button type="button" data-f="togli">{esc(k["togli"])}</button>
    <button type="button" data-f="capo">{esc(k["capo"])}</button><button type="button" data-f="stampa">{esc(k["stampa"])}</button>
  </div>
  <div class="d-codice"><label>{esc(k["cod"])}<input class="d-cod" type="text" autocomplete="off" spellcheck="false"></label><button type="button" data-f="apri">{esc(k["apri"])}</button><button type="button" data-f="link" class="forte">{esc(k["link"])}</button>{f'<a class="btn d-guida" href="{B.GIOCA}">{B.PLAY}{esc(d["guida"])}</a>' if APERTO_IN_GIOCO else ""}</div>
</section>
<script type="application/json" id="disegna-testi">{json.dumps(k["js"], ensure_ascii=False)}</script>
<h2>{esc(d["usa_t"])}</h2>
{el(d["usa"], "ol")}
<h2 id="tracciati">{esc(d["tra_t"])}</h2>
<p>{esc(d["tra_p"])}</p>
<ul class="tracciati">{carte}</ul>
<h2>{esc(d["mis_t"])}</h2>
<div class="tabella"><table><thead><tr>{"".join(f'<th scope="col">{esc(x)}</th>' for x in d["mis_h"])}</tr></thead><tbody>{"".join(f"<tr><td>{esc(a)}</td><td>{esc(b)}</td></tr>" for a, b in d["mis"])}</tbody></table></div>
<p>{esc(d["mis_n"])}</p>
<h2>{esc(d["con_t"])}</h2>
{el(d["con"])}
<h2>{esc(d["gio_t"])}</h2>
<p>{esc(d["gio_ap"] if APERTO_IN_GIOCO else d["gio"])}</p>
<p class="d-azioni">{gioca} <a class="btn btn-vuoto" href="{FILE["gioco"][lg]}">{esc(VOCE["gioco"][B.LINGUE.index(lg)])}</a></p>
<h2 id="domande">{esc(d["faq_t"])}</h2>
<div class="faq">{faq}</div>
</main>
<script src="../assets/js/disegna.js?v={B.STILE}" defer></script>""", B.piede(lg)])
    return _fine(B, h, "disegna")


def _box(seq):
    """Ingombro vero, con la larghezza della pista: campiona anche dentro le curve, come il disegnatore."""
    import math
    xs, zs, x, z, h = [0.0], [0.0], 0.0, 0.0, 0
    for p in seq:
        a = h * piste.A30
        if p in "LRlr":
            s, r = (1 if p in "Rr" else -1), (piste.R1 if p in "LR" else piste.R2)
            cx, cz = x - math.sin(a) * r * s, z + math.cos(a) * r * s
            for i in range(1, 11):
                b = a + s * piste.A30 * i / 10
                xs.append(cx + math.sin(b) * r * s)
                zs.append(cz - math.cos(b) * r * s)
            x, z, h = xs[-1], zs[-1], (h + s) % 12
        else:
            x, z = x + math.cos(a) * piste.RETT, z + math.sin(a) * piste.RETT
            xs.append(x)
            zs.append(z)
    return max(xs) - min(xs) + piste.LARGA, max(zs) - min(zs) + piste.LARGA


def scrivi(B, lg):
    import os
    for quale, fa in (("gioco", pagina_gioco), ("disegna", pagina_disegna)):
        open(os.path.join(B.SITO, lg, FILE[quale][lg]), "w", encoding="utf-8").write(fa(B, lg))

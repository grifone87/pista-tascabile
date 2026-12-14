# Sito di Pista Tascabile

Sito statico in italiano, inglese e tedesco. Nessun programma da installare per servirlo.

- `index.html` sceglie la lingua (quella salvata o quella del browser) e porta a `it/`, `en/` o `de/`.
- Le pagine si generano con `python3 sorgenti/build.py` (solo Python 3, nessuna libreria).
- Testi: `sorgenti/testi.py`. Impostazioni: `sorgenti/config.json` (versione, download aperto sì/no, indirizzi APK).
- Privacy: `sorgenti/privacy/privacy_{it,en,de}.md` (testi del thread store e privacy). Le parti tra [ ] sono da completare.
- Immagini: `assets/img/*-800.webp` e `*-1600.webp`. Font Barlow Condensed e Inter ospitati qui (licenza OFL), niente Google Fonts.
- Gli APK NON vanno nel repo: si caricano come allegati di una Release GitHub di questo repo con i nomi in config.json.
- `gioco-web/` è la vecchia versione web del gioco (Three.js). `sw.js` in radice spegne il suo vecchio service worker.
- Per mostrare "Gioca nel browser" metti l'indirizzo in `gioco_web` di config.json e rigenera.

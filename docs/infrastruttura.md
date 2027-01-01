# Infrastruttura di italyslotcar.com

Stessa impostazione di duepassisestrilevante.it (tranne Cloudflare, per ora): pagine
fisse generate, articoli in un database gestiti da un'area riservata, avviso ai motori
di ricerca a ogni pubblicazione, dati di Search Console scaricati ogni giorno e un
registro degli esperimenti SEO.

```
chat -> commit + push su main -> Plesk copia i file -> cron applica i task al database -> sito aggiornato
                                                     -> GitHub Action avvisa i motori di ricerca
```

## Cosa c'e' e dove

| Pezzo | Dove | Note |
|---|---|---|
| Pagine fisse (home, Sestri Levante, privacy) | `sorgenti/build.py` -> `it/ en/ de/` | HTML statico, tre lingue |
| Gioco nel browser | `gioca/` | lo aggiorna il lavoro sul gioco; qui non si tocca |
| Articoli (pagine pubbliche) | `it/articoli/`, `en/articles/`, `de/artikel/` -> `cms/fronte.php` | PHP + database |
| Area riservata | `adminV1/` | accesso con Google tramite Firebase |
| Codice comune | `cms/` | non raggiungibile dal web |
| Dati riservati | `config/locale.php` | solo sul server, mai nel repository |
| Database: struttura e contenuti da git | `cli/migrations/`, `cli/tasks/`, `cli/post-deploy.php` | come su Due Passi |
| Mappe del sito | `sitemap.xml` (pagine fisse), `sitemap-articoli.php` (articoli) | tutte e due in `robots.txt` |
| IndexNow | `<chiave>.txt` nella radice, `cms/Ping.php`, `.github/workflows/dopo-il-deploy.yml` | la chiave e' pubblica per definizione |
| Search Console | `.github/workflows/gsc-export.yml` -> ramo `seo-data` | vedi `search-console-api.md` |
| Registro SEO | `docs/seo-log.md` | un intervento = una pagina, verifica a 28 giorni |
| Regole per gli articoli | `docs/on-page-seo.md` | |

Il repository e' **pubblico**: per questo nessuna password, chiave privata o indirizzo
email sta nei file. Tutto cio' che e' riservato vive in `config/locale.php` sul server
oppure nei Secret di GitHub.

## Cosa serve sul server (una volta sola)

1. **PHP 8.1 o piu' recente** attivo per il dominio (Plesk -> Domini -> italyslotcar.com -> PHP),
   con le estensioni `pdo_mysql`, `curl`, `openssl`, `mbstring`.
2. **Database**: Plesk -> Database -> Aggiungi database. Annota nome, utente e password.
3. **File dei dati riservati**: Plesk -> File -> `httpdocs/config/`, copia `locale.esempio.php`
   in `locale.php` e compila database, progetto Firebase ed elenco di chi puo' entrare.
4. **Firebase** (Console -> Authentication):
   - Metodo di accesso -> attiva **Google**;
   - Impostazioni -> Domini autorizzati -> aggiungi `italyslotcar.com`.
5. **Cron**: Plesk -> Operazioni pianificate -> Aggiungi, ogni 5 minuti:
   `/opt/plesk/php/8.3/bin/php httpdocs/cli/post-deploy.php --quiet`
   (stesso comando usato su Due Passi; il percorso di PHP dipende dalla versione scelta).
6. Apri `https://italyslotcar.com/adminV1/` ed entra con Google.

Il cron crea le tabelle e pubblica gli articoli messi in `cli/tasks/`. Anche senza
cron, le stesse operazioni partono ogni volta che si apre il Riepilogo dell'area riservata.

## Pubblicare un articolo

- **Dall'area riservata**: Nuovo articolo -> scrivi -> Pubblica. Il sito avvisa subito i motori
  di ricerca e l'articolo entra nella mappa del sito. Le traduzioni si collegano con lo
  stesso "gruppo" (il pannello lo propone da solo con "Aggiungi EN / DE").
- **Da git** (quello che fa Claude dalla chat): un file in `cli/tasks/AAAA_MM_GG_nome.php`
  che ritorna una funzione; vedi `cli/tasks/2026_12_26_guida_curve.php`. Ogni task gira una
  volta sola: per correggere un articolo gia' online si usa il pannello o un task nuovo.

Il testo e' in Markdown ridotto (titoli, elenchi, grassetto, link, immagini). L'HTML libero
non e' ammesso: viene mostrato come testo. Le immagini sono file del sito sotto `/assets/`:
per aggiungerne una nuova va messa nel repository.

## Sicurezza

- Entra solo un account Google con email verificata e presente nell'elenco `admin`.
  Elenco vuoto = non entra nessuno.
- Il token di Firebase viene verificato sul server (firma, progetto, scadenza); la sessione
  dura 2 ore, il cookie vale solo per `/adminV1/`, ogni modifica richiede un codice anti-CSRF.
- `cms/`, `cli/`, `config/`, `docs/` sono chiuse al web da `.htaccess`.
- Se il database non risponde, le pagine degli articoli mostrano "in arrivo" e il resto del
  sito, gioco compreso, non ne risente.

## Non ancora replicato da Due Passi

- **Cloudflare**: rimandato per scelta.
- **Generazione degli articoli con l'AI e coda di pubblicazione**: serve una chiave API a
  pagamento; si aggiunge quando la sezione articoli e' avviata.
- **Google Analytics / Tag Manager**: richiede il banner dei cookie e un aggiornamento della
  privacy; per ora si misura con Search Console e con le letture contate dal sito.
- **Caricamento di immagini dal pannello**: per ora le immagini passano da git.

## Classifiche e sfida della settimana

- Pagine vive servite da PHP: `{it/classifiche, en/leaderboards, de/bestenlisten}/` e `{it/sfida-della-settimana, en/weekly-challenge, de/wochen-challenge}/` (ognuna ha `index.php` + `.htaccess`, il codice è in `cms/gara.php`, `cms/Gara.php`, `cms/PagineGara.php`).
- I tempi sono quelli veri del gioco: Firestore del progetto del gioco, raccolta `record/{pista}-nos/tempi`. Il sito entra come un giocatore anonimo con la chiave web pubblica che sta in `config/locale.php` (`firebase.apiKey`, `firebase.projectId`) e tiene i tempi da parte per dieci minuti in un file temporaneo del server. Nessun tempo è scritto a mano: se la lettura non riesce la pagina lo dice.
- Pista e auto della sfida: stesso conto del gioco (classe `Sfida` in `Stelle.cs`: numeri casuali di .NET con seme `settimana * 7919`). Se il gioco cambia l'elenco delle piste o delle auto, rifare `sorgenti/piste.json` e `python3 sorgenti/build.py`, che riscrive `cms/piste.json`.
- Albo: tabella `sfida_albo` (creata da sola). Alla prima visita dopo la mezzanotte di domenica (ora italiana) si scrive il giro più veloce della settimana chiusa sulla pista della sfida. Il tempo sui tre giri della sfida per ora resta sul dispositivo del giocatore: quando il gioco lo manderà al server, l'albo potrà usare quello.
- Stato delle piattaforme e cronologia: `sorgenti/versioni.py` (pagina `novita-e-versioni.html` e riga nel piede). A ogni versione nuova aggiungere una voce in cima.

## Google Analytics e consenso (27/12/2026)

Acceso dal 27/12/2026 con `"ga4": "G-6K1RYKFKPG" (ID di misurazione del flusso web italyslotcar; prima prova con GTM-5DFCRP3S)` in `sorgenti/config.json` (id del tag Google dato da Matteo; vale anche un id di misura `G-...`). Con il valore vuoto tutto resta spento. Con l'id, `build.py` aggiunge a ogni pagina `assets/js/consenso.js` (generato da `sorgenti/consenso.py`): riquadro con "Rifiuta" e "Accetta" alla pari, niente verso Google prima del sì, scelta salvata nel browser per sei mesi, voce "Preferenze cookie" nel piede per cambiarla. La sezione "Cookie" della privacy cambia testo da sola. Il gioco (`/gioca/`) e l'area riservata non lo caricano. In Analytics lasciare la conservazione dei dati a 2 mesi e i segnali Google spenti, come dice la privacy.

### Obiettivi (29/12/2026)
Eventi mandati ad Analytics solo dopo il consenso (`window.ptMisura` in consenso.js):
- `clic_gioca`: clic su un collegamento al gioco (`tipo_pagina`: articolo, citta, gara, home, altro; `citta`)
- `articolo_letto`: fondo dell'articolo raggiunto e almeno 20 secondi in vista
- `condivisione`: tasti di condivisione
- `gioco_caricato`, `gara_partita` (`citta`): dal gioco nel browser, assets/js/prove.js
In Analytics vanno segnati come eventi chiave (Amministrazione -> Eventi chiave).

### Non contare chi lavora al sito (29/12/2026)
Il segno `pt_redazione` nel browser esclude da letture degli articoli, prove del gioco e Analytics. Lo mette l'area riservata, oppure una pagina qualunque aperta con `?noncontare=1` (si toglie con `?noncontare=0`; aprendo l'area riservata torna).

## Pareri dei giocatori (29/12/2026)

Pagina `sorgenti/parere.py` (tre lingue, tre faccine e una riga facoltativa) → `assets/js/parere.js` → `conta/parere.php` → tabella `pareri` (`cms/Pareri.php`). Si leggono e si cancellano in `adminV1/pareri.php`. Nessun nome, email o indirizzo IP; cancellazione automatica dopo dodici mesi; al massimo 300 al giorno; testi con collegamenti rifiutati. Il gioco può aprire la pagina con `?da=gioco`. Evento di Analytics, solo dopo il consenso: `parere_inviato` (voto, da).

## Avviso per provare le app (29/12/2026)

`sorgenti/avvisami.py` → `assets/js/avvisami.js` → `conta/avvisami.php` → tabella `avvisami` (`cms/Avvisami.php`), elenco in `adminV1/avvisami.php`. L'email è quella verificata da Google (token controllato dal server). Interruttore: `"avvisami"` in `sorgenti/config.json` (acceso dal 30/12/2026). Spento, la pagina esiste ma è noindex e non collegata; acceso, compaiono i banner (prima pagina, "Come si gioca", pagina del telefono) e la pagina entra nella sitemap. Ogni email mandata agli iscritti deve avere in fondo `https://italyslotcar.com/conta/avvisami.php?via=<chiave>`. Se cambia il testo del consenso, cambiare anche `Avvisami::TESTO`. Dalla 0.81 il sì può arrivare anche dal gioco (`da: "gioco"`, dopo la conferma dell'email): si salva con `Avvisami::TESTO_GIOCO`, e in elenco si legge "gioco". Se cambia la frase della casella nel gioco, cambiare quella costante.

Premio dell'assaggio sul telefono: la pagina letta con `?da=assaggio&sp=0..120&dono=cerchi-pisa&stelle=0..3` mostra il premio e lo salva con l'iscrizione nella tabella `doni_attesa` (`cms/DoniAttesa.php`). L'app lo ritira con `conta/dono.php` (formato in testa al file). Togliersi dalla lista lo cancella.

### Richiedi la tua città (30/12/2026)
`sorgenti/richiesta.py` → `assets/js/citta.js` → `conta/citta.php` → tabella `citta_richieste` (`cms/CittaRichieste.php`), elenco in `adminV1/citta.php`. Si salvano solo nome della città, giorno e lingua; al massimo 5 richieste al giorno per visitatore; cancellazione dopo 24 mesi. Una città già nel gioco non si invia: la pagina porta alla sua scheda. Non promettere mai che una città verrà fatta. Evento di Analytics, solo dopo il consenso: `citta_richiesta`, senza il nome.

### Protezioni (30/12/2026)
- `.htaccess` in radice: chiude al web `sorgenti/`, `modelli-blender/`, `gioco-web/`, `.github/` e i file di lavoro; mette nosniff, Referrer-Policy e X-Frame-Options (non su `/__/`, che serve all'accesso Google). HSTS lo mette Plesk.
- `cms/Limite.php`: al giorno e per visitatore al massimo 600 invii a `conta/index.php` e 10 pareri, senza salvare l'IP. `X-Conta: limite` = tetto raggiunto. Le città contate sono solo quelle di `cms/piste.json`.
- `conta/totali.php`: totali in JSON per il report del mattino. Entra solo la GitHub Action del repository privato (id in `cms/GitHubOidc.php`), riconosciuta dal token OIDC: nessun segreto da custodire.

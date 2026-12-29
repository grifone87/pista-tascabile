# Search Console: scarico giornaliero dei dati

Obiettivo: ogni giorno una GitHub Action scarica i dati di Search Console nel ramo
`seo-data` (CSV piu' il riepilogo `gsc/README.md`), cosi' si possono leggere a ogni
sessione di lavoro e misurare gli esperimenti di `docs/seo-log.md`. Le credenziali stanno
solo nei Secret di GitHub: mai in chat, mai nel codice, mai sul server.

E' la stessa procedura gia' fatta per duepassisestrilevante.it. Si puo' riusare lo stesso
account di servizio: in quel caso bastano i passi 3 e 4.

## 1. Aggiungi il sito a Search Console
https://search.google.com/search-console -> Aggiungi proprieta' -> **Dominio** -> `italyslotcar.com`.
Google mostra un record TXT da aggiungere al DNS del dominio. Dopo la verifica: Sitemap ->
aggiungi `sitemap.xml` e `sitemap-articoli.php`.

## 2. Account di servizio (solo se non riusi quello di Due Passi)
Google Cloud -> API e servizi -> Libreria -> abilita **Google Search Console API**.
Credenziali -> Crea credenziali -> Account di servizio -> scheda Chiavi -> Aggiungi chiave -> JSON.
Il file scaricato e' la password dell'account: tienilo privato.

## 3. Dai accesso all'account di servizio
Search Console -> proprieta' italyslotcar.com -> Impostazioni -> Utenti e autorizzazioni ->
Aggiungi utente -> email dell'account di servizio (finisce con `iam.gserviceaccount.com`) ->
autorizzazione **Limitata**.

## 4. Secret su GitHub
Repository `pista-tascabile` -> Settings -> Secrets and variables -> Actions -> New repository secret:
- `GSC_SERVICE_ACCOUNT_JSON`: tutto il contenuto del file JSON.
- (facoltativo) `GSC_SITE_URL`: `sc-domain:italyslotcar.com`. Se manca viene rilevata da sola.

## 4 bis. Strada di riserva: OAuth con il tuo utente Google (sola lettura)
Serve quando Search Console rifiuta l'account di servizio ("indirizzo email non trovato").
Il lavoro entra come il tuo utente, quindi vede tutte le tue proprieta', solo in lettura.
1. Google Cloud -> Google Auth Platform -> Pubblico: stato **In produzione** (in "Test" l'accesso scade dopo 7 giorni).
2. Google Auth Platform -> Client -> Crea client: tipo **Applicazione web**, URI di reindirizzamento autorizzato
   `https://developers.google.com/oauthplayground`. Tieni da parte ID client e segreto.
3. https://developers.google.com/oauthplayground -> ingranaggio -> "Use your own OAuth credentials" -> incolla ID e segreto.
   Nel campo degli ambiti scrivi `https://www.googleapis.com/auth/webmasters.readonly` -> Authorize APIs ->
   scegli l'utente proprietario -> "Exchange authorization code for tokens" -> copia il **Refresh token**.
4. Secret su GitHub: `GSC_OAUTH_CLIENT_ID`, `GSC_OAUTH_CLIENT_SECRET`, `GSC_OAUTH_REFRESH_TOKEN`.
   Se ci sono, hanno la precedenza sull'account di servizio. Mai in chat, mai nei file.
Per un altro sito: stessi tre secret nel suo repository, piu' la variabile `GSC_SITO` (Settings -> Variables)
con una parola del dominio, e gli stessi due file `.github/scripts/gsc_export.py` e `.github/workflows/gsc-export.yml`.
Per togliere l'accesso: https://myaccount.google.com/permissions oppure elimina il client.

## 5. Primo giro
Repository -> Actions -> "Search Console: export giornaliero" -> Run workflow.
Dopo un minuto nel ramo `seo-data` ci sono `gsc/README.md` e i CSV. Poi gira da sola ogni giorno.
Un sito nuovo impiega qualche giorno prima di avere dati.

## Cosa esporta
- `gsc/latest/queries-28d.csv`, `pages-28d.csv`: ultimi 28 giorni con confronto ai 28 precedenti
- `gsc/latest/page-query-28d.csv`: coppie pagina/ricerca
- `gsc/latest/countries-28d.csv`, `devices-28d.csv`, `daily-90d.csv`
- `gsc/history/<data>/`: copia del giorno di ricerche e pagine (baseline degli esperimenti)
- `gsc/README.md`: totali, paesi, opportunita' in posizione 4-20, pagine viste ma poco cliccate, salite e discese

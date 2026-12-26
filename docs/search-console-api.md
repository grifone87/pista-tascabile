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

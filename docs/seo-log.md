# Registro SEO: italyslotcar.com

> Una riga per ogni modifica che puo' spostare il traffico da Google.
> Regola: **un intervento = una pagina (o un problema)**, baseline da Search Console
> (ramo `seo-data` -> `gsc/history/<data>/`), verifica dopo **28 giorni**, regola di
> ripristino decisa PRIMA di pubblicare.
>
> **Metodo settimanale:**
> 1. Leggere l'export (`gsc/README.md`, CSV in `gsc/latest/`, storico in `gsc/history/`).
> 2. Per ogni esperimento aperto: numeri della settimana contro la baseline -> riga nel *Diario*.
> 3. Alla data di verifica: verdetto (tenere / ripristinare) secondo la regola scritta prima.
> 4. Pagine nuove: indicizzata? impressioni, posizione media, prime ricerche -> riga nel *Diario*.
> 5. Proporre le prossime 3 modifiche (una pagina = un intervento), con baseline e obiettivo.
> 6. Ogni modifica approvata entra qui come nuovo esperimento PRIMA di essere pubblicata.
>
> Attenzione agli effetti sovrapposti: se una pagina riceve due modifiche nello stesso
> periodo il risultato non e' attribuibile. Una modifica per pagina ogni 28 giorni.

## Baseline sito

Dominio collegato il 26/12/2026: nessun dato prima di questa data. La baseline si scrive
qui dopo i primi 28 giorni di dati in Search Console.

## Stato di partenza (26/12/2026)

- Pagine fisse in it / en / de: home, Sestri Levante, privacy. Canonical, hreflang,
  dati strutturati (VideoGame, FAQPage, Article), mappa del sito.
- Gioco nel browser su `/gioca/`, versione 46.
- Sezione articoli pronta; primo articolo "come guidare una slot car in curva" nelle tre
  lingue (online quando il database e' configurato).

## Esperimenti

_Nessuno ancora. Modello:_

### #N: titolo breve · data
- **Problema:** cosa dicono i dati.
- **Modifica:** cosa cambia, in quale pagina o file.
- **Baseline:** impressioni, clic, posizione della pagina negli ultimi 28 giorni.
- **Successo (data + 28 giorni):** il numero che deve muoversi, e di quanto.
- **Ripristino se:** la condizione che fa tornare indietro.

## Diario

- 26/12/2026: sito spostato su italyslotcar.com; indirizzi, mappa del sito e dati
  strutturati aggiornati. Aggiunta l'infrastruttura per articoli, avviso ai motori di
  ricerca e scarico di Search Console.
- 30/12/2026: tre articoli a settimana, lunedì, mercoledì e venerdì alle 8 (sì di Matteo). Si
  scrivono in anticipo con `pubblicato_il` futuro: escono da soli e il sito avvisa i motori.
  Primi tre: velocità in scala (30/12), giochi di guida ambientati in Italia (1/1), senza
  magnete (4/1). I collegamenti dagli articoli vecchi si aggiungono dopo l'uscita.
- 30/12/2026: lo scarico di Search Console arriva a ieri (dati freschi, ancora provvisori) e
  ha anche i file a 7 giorni.
- 30/12/2026: piano SEO approvato (punti 1-5). Pagine nuove in `sorgenti/ricerche.py`: il gioco
  col nome che la gente cerca (it/gioco-pista-macchinine-online, en/slot-car-racing-game,
  de/autorennbahn-spiel-online) e il disegnatore di piste (it/disegnare-pista-macchinine,
  en/slot-car-track-layouts, de/autorennbahn-streckenplaner). Marche solo nel testo, mai nei
  titoli. Negli articoli italiani nuovi "macchinine" e "pista elettrica" accanto a "slot car".
  Quelli già online non si toccano fino a 30 impressioni e due settimane di dati.

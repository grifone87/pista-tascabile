#!/usr/bin/env python3
"""Scarica i dati di Google Search Console e li salva come CSV piu' un riepilogo leggibile.

Uso: python gsc_export.py <cartella di uscita>

Variabili d'ambiente:
  Accesso, una delle due strade (se ci sono tutte e due vince OAuth):
  GSC_OAUTH_CLIENT_ID, GSC_OAUTH_CLIENT_SECRET, GSC_OAUTH_REFRESH_TOKEN
                            accesso OAuth in sola lettura con l'utente Google proprietario dei siti
  GSC_SERVICE_ACCOUNT_JSON  contenuto del file JSON dell'account di servizio
  GSC_SITO                  parola da cercare tra le proprieta' (se vuota: "italyslotcar")
  GSC_SITE_URL              proprieta', es. "sc-domain:italyslotcar.com" oppure "https://italyslotcar.com/"
                            (se vuota: la prima proprieta' visibile che contiene SITO)

File prodotti:
  latest/queries-28d.csv, pages-28d.csv   ultimi 28 giorni, con il confronto ai 28 precedenti
  latest/queries-7d.csv, pages-7d.csv     ultimi 7 giorni, con il confronto ai 7 precedenti
  latest/page-query-28d.csv               coppie pagina/ricerca
  latest/countries-28d.csv, devices-28d.csv, daily-90d.csv
  history/<data>/queries.csv, pages.csv   copia del giorno (baseline degli esperimenti di docs/seo-log.md)
  README.md                               riepilogo: totali, opportunita', pagine con pochi clic, salite e discese
"""
import csv
import datetime as dt
import json
import os
import sys
from urllib.parse import quote

SITO = os.environ.get("GSC_SITO", "").strip() or "italyslotcar"
AMBITO = ["https://www.googleapis.com/auth/webmasters.readonly"]
OAUTH = ("GSC_OAUTH_CLIENT_ID", "GSC_OAUTH_CLIENT_SECRET", "GSC_OAUTH_REFRESH_TOKEN")
API = "https://www.googleapis.com/webmasters/v3"
RITARDO = 1  # si arriva a ieri: con dataState "all" ci sono anche i dati freschi, che nei 2-3 giorni dopo possono ancora cambiare


def con_oauth():
    return all(os.environ.get(k, "").strip() for k in OAUTH)


def sessione():
    from google.auth.transport.requests import AuthorizedSession

    if con_oauth():
        from google.oauth2.credentials import Credentials
        ident, segreto, rinnovo = (os.environ[k].strip() for k in OAUTH)
        cred = Credentials(None, refresh_token=rinnovo, client_id=ident, client_secret=segreto,
                           token_uri="https://oauth2.googleapis.com/token", scopes=AMBITO)
        return AuthorizedSession(cred)
    from google.oauth2 import service_account
    info = json.loads(os.environ["GSC_SERVICE_ACCOUNT_JSON"])
    return AuthorizedSession(service_account.Credentials.from_service_account_info(info, scopes=AMBITO))


def proprieta(s):
    scelta = os.environ.get("GSC_SITE_URL", "").strip()
    if scelta:
        return scelta
    r = s.get(f"{API}/sites", timeout=60)
    r.raise_for_status()
    siti = [x["siteUrl"] for x in r.json().get("siteEntry", []) if x.get("permissionLevel") != "siteUnverifiedUser"]
    for sito in sorted(siti, key=lambda x: not x.startswith("sc-domain:")):
        if SITO in sito:
            return sito
    # Non e' un errore del lavoro: l'account non e' ancora utente della proprieta' (dal 2026 Search Console
    # rifiuta per giorni gli account di servizio nuovi). Si esce puliti e si riprova al giro di domani.
    if con_oauth():
        sys.exit(f"Nessuna proprieta' {SITO} visibile all'utente OAuth (visibili: {siti or 'nessuna'}).")
    print(f"::notice::Nessuna proprieta' {SITO} visibile all'account di servizio (visibili: {siti or 'nessuna'}). "
          "Aggiungi l'email dell'account in Search Console -> Impostazioni -> Utenti e autorizzazioni. Riprovo domani.")
    sys.exit(0)


def interroga(s, sito, inizio, fine, dimensioni, limite=5000):
    """Righe di searchAnalytics: lista di dict con le dimensioni e clicks, impressions, ctr, position."""
    righe, da = [], 0
    while True:
        r = s.post(f"{API}/sites/{quote(sito, safe='')}/searchAnalytics/query", timeout=120, json={
            "startDate": inizio.isoformat(), "endDate": fine.isoformat(), "dimensions": dimensioni,
            "rowLimit": min(limite - da, 25000), "startRow": da, "dataState": "all"})
        r.raise_for_status()
        blocco = r.json().get("rows", [])
        for x in blocco:
            riga = dict(zip(dimensioni, x["keys"]))
            riga.update(clicks=int(x["clicks"]), impressions=int(x["impressions"]),
                        ctr=round(x["ctr"] * 100, 2), position=round(x["position"], 1))
            righe.append(riga)
        da += len(blocco)
        if len(blocco) < 25000 or da >= limite:
            return righe


def con_confronto(ora, prima, chiave):
    """Aggiunge a ogni riga i valori del periodo precedente e le differenze."""
    vecchie = {r[chiave]: r for r in prima}
    for r in ora:
        v = vecchie.get(r[chiave])
        r["clicks_prev"] = v["clicks"] if v else 0
        r["impressions_prev"] = v["impressions"] if v else 0
        r["position_prev"] = v["position"] if v else ""
        r["clicks_diff"] = r["clicks"] - r["clicks_prev"]
        r["impressions_diff"] = r["impressions"] - r["impressions_prev"]
    return ora


def scrivi(percorso, righe, colonne):
    os.makedirs(os.path.dirname(percorso), exist_ok=True)
    with open(percorso, "w", newline="", encoding="utf-8") as f:
        w = csv.DictWriter(f, fieldnames=colonne, extrasaction="ignore")
        w.writeheader()
        w.writerows(righe)


def tabella(righe, colonne, intestazioni):
    if not righe:
        return "_Nessun dato._\n"
    t = "| " + " | ".join(intestazioni) + " |\n|" + "---|" * len(colonne) + "\n"
    for r in righe:
        t += "| " + " | ".join(str(r.get(c, "")).replace("|", "/") for c in colonne) + " |\n"
    return t


def totali(righe):
    c = sum(r["clicks"] for r in righe)
    i = sum(r["impressions"] for r in righe)
    return c, i, (round(c / i * 100, 2) if i else 0)


def riepilogo(sito, oggi, inizio, fine, giorni, ricerche, pagine, paesi, dispositivi):
    c, i, ctr = totali([g for g in giorni if g["date"] >= inizio.isoformat()])
    prima = [g for g in giorni if (inizio - dt.timedelta(days=28)).isoformat() <= g["date"] < inizio.isoformat()]
    cp, ip, _ = totali(prima)
    opp = sorted([r for r in ricerche if 4 <= r["position"] <= 20 and r["impressions"] >= 10],
                 key=lambda r: -r["impressions"])[:25]
    pochi = sorted([r for r in pagine if r["impressions"] >= 50 and r["ctr"] < 1.5], key=lambda r: -r["impressions"])[:15]
    su = sorted([r for r in pagine if r["clicks_diff"] > 0], key=lambda r: -r["clicks_diff"])[:10]
    giu = sorted([r for r in pagine if r["clicks_diff"] < 0], key=lambda r: r["clicks_diff"])[:10]
    m = f"# Search Console: {sito}\n\n"
    m += f"Aggiornato il {oggi.isoformat()}. Periodo: {inizio.isoformat()} / {fine.isoformat()} (28 giorni), confronto con i 28 precedenti. Gli ultimi 2-3 giorni sono dati freschi e possono ancora cambiare.\n\n"
    m += f"- Clic **{c}** (prima: {cp}) · Impressioni **{i}** (prima: {ip}) · CTR **{ctr}%**\n"
    m += f"- Ricerche diverse: {len(ricerche)} · Pagine con impressioni: {len(pagine)}\n\n"
    m += "## Paesi\n\n" + tabella(sorted(paesi, key=lambda r: -r["impressions"])[:10], ["country", "clicks", "impressions", "ctr", "position"], ["Paese", "Clic", "Impr.", "CTR %", "Pos."])
    m += "\n## Dispositivi\n\n" + tabella(dispositivi, ["device", "clicks", "impressions", "ctr", "position"], ["Dispositivo", "Clic", "Impr.", "CTR %", "Pos."])
    m += "\n## Opportunita': ricerche in posizione 4-20\n\nSono a un passo dalla prima pagina o dai primi tre posti: le prime candidate per un intervento.\n\n"
    m += tabella(opp, ["query", "impressions", "clicks", "ctr", "position"], ["Ricerca", "Impr.", "Clic", "CTR %", "Pos."])
    m += "\n## Pagine viste ma poco cliccate (CTR sotto 1,5%)\n\nDi solito si corregge con titolo e descrizione.\n\n"
    m += tabella(pochi, ["page", "impressions", "clicks", "ctr", "position"], ["Pagina", "Impr.", "Clic", "CTR %", "Pos."])
    m += "\n## Pagine in crescita\n\n" + tabella(su, ["page", "clicks", "clicks_prev", "clicks_diff", "position"], ["Pagina", "Clic", "Prima", "Diff.", "Pos."])
    m += "\n## Pagine in calo\n\n" + tabella(giu, ["page", "clicks", "clicks_prev", "clicks_diff", "position"], ["Pagina", "Clic", "Prima", "Diff.", "Pos."])
    m += "\n## Tutte le pagine\n\n" + tabella(sorted(pagine, key=lambda r: -r["impressions"])[:40], ["page", "impressions", "clicks", "ctr", "position"], ["Pagina", "Impr.", "Clic", "CTR %", "Pos."])
    return m


def esporta(s, sito, uscita, oggi):
    fine = oggi - dt.timedelta(days=RITARDO)
    inizio = fine - dt.timedelta(days=27)
    fine_p = inizio - dt.timedelta(days=1)
    inizio_p = fine_p - dt.timedelta(days=27)

    ricerche = con_confronto(interroga(s, sito, inizio, fine, ["query"]), interroga(s, sito, inizio_p, fine_p, ["query"]), "query")
    pagine = con_confronto(interroga(s, sito, inizio, fine, ["page"]), interroga(s, sito, inizio_p, fine_p, ["page"]), "page")
    settimana = {}
    for dim in ("query", "page"):
        settimana[dim] = con_confronto(
            interroga(s, sito, fine - dt.timedelta(days=6), fine, [dim]),
            interroga(s, sito, fine - dt.timedelta(days=13), fine - dt.timedelta(days=7), [dim]), dim)
        settimana[dim].sort(key=lambda r: (-r["clicks"], -r["impressions"]))
    coppie = interroga(s, sito, inizio, fine, ["page", "query"], 10000)
    paesi = interroga(s, sito, inizio, fine, ["country"])
    dispositivi = interroga(s, sito, inizio, fine, ["device"])
    giorni = sorted(interroga(s, sito, fine - dt.timedelta(days=89), fine, ["date"]), key=lambda r: r["date"])

    misure = ["clicks", "impressions", "ctr", "position"]
    confronto = misure + ["clicks_prev", "impressions_prev", "position_prev", "clicks_diff", "impressions_diff"]
    ricerche.sort(key=lambda r: (-r["clicks"], -r["impressions"]))
    pagine.sort(key=lambda r: (-r["clicks"], -r["impressions"]))
    scrivi(f"{uscita}/latest/queries-28d.csv", ricerche, ["query"] + confronto)
    scrivi(f"{uscita}/latest/pages-28d.csv", pagine, ["page"] + confronto)
    scrivi(f"{uscita}/latest/queries-7d.csv", settimana["query"], ["query"] + confronto)
    scrivi(f"{uscita}/latest/pages-7d.csv", settimana["page"], ["page"] + confronto)
    scrivi(f"{uscita}/latest/page-query-28d.csv", sorted(coppie, key=lambda r: -r["impressions"]), ["page", "query"] + misure)
    scrivi(f"{uscita}/latest/countries-28d.csv", paesi, ["country"] + misure)
    scrivi(f"{uscita}/latest/devices-28d.csv", dispositivi, ["device"] + misure)
    scrivi(f"{uscita}/latest/daily-90d.csv", giorni, ["date"] + misure)
    scrivi(f"{uscita}/history/{oggi.isoformat()}/queries.csv", ricerche, ["query"] + misure)
    scrivi(f"{uscita}/history/{oggi.isoformat()}/pages.csv", pagine, ["page"] + misure)
    with open(f"{uscita}/README.md", "w", encoding="utf-8") as f:
        f.write(riepilogo(sito, oggi, inizio, fine, giorni, ricerche, pagine, paesi, dispositivi))
    print(f"Esportato {sito}: {len(ricerche)} ricerche, {len(pagine)} pagine, {len(giorni)} giorni.")


def main():
    if len(sys.argv) != 2:
        sys.exit(__doc__)
    if not con_oauth() and not os.environ.get("GSC_SERVICE_ACCOUNT_JSON", "").strip():
        print("::notice::Accesso a Search Console non configurato: niente da scaricare. Vedi docs/search-console-api.md")
        return
    s = sessione()
    esporta(s, proprieta(s), sys.argv[1], dt.date.today())


if __name__ == "__main__":
    main()

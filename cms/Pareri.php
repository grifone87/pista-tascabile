<?php
declare(strict_types=1);

/** Pareri dei giocatori: anonimi, cancellati dopo dodici mesi (lo dice la privacy). */
final class Pareri
{
    const MESI = 12;
    const MASSIMO_AL_GIORNO = 300;
    const MASSIMO_CITTA_AL_GIORNO = 1000; // a parte, cosi' il gioco non toglie posto alla pagina del sito
    /** Cosa sistemare in una citta': chiave mandata dal gioco => nome in area riservata */
    const COSA = ['guida' => 'Guida', 'grafica' => 'Grafica', 'telecamera' => 'Telecamera', 'comandi' => 'Comandi', 'altro' => 'Altro'];

    /** Chiave senza "-nos" => nome italiano, dalle citta' del gioco (cms/piste.json) */
    public static function nomiCitta(): array
    {
        $n = [];
        foreach (json_decode((string)@file_get_contents(CMS_RADICE . '/cms/piste.json'), true)['piste'] ?? [] as $p) {
            $n[(string)preg_replace('/-nos$/', '', (string)$p['chiave'])] = (string)$p['nomi'][0];
        }
        return $n;
    }

    /** '' se non e' una citta' del gioco */
    public static function citta(string $c): string
    {
        $c = (string)preg_replace('/-nos$/D', '', $c);
        return isset(self::nomiCitta()[$c]) ? $c : '';
    }

    /** Le colonne della 0.87 le aggiunge un task: finche' non gira si va avanti senza */
    public static function perCitta(Database $db): bool
    {
        return (int)$db->valore("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pareri' AND COLUMN_NAME IN ('citta', 'cosa', 'versione')") === 3;
    }

    public static function pulisci(string $t, int $massimo = 600): string
    {
        $t = mb_scrub($t, 'UTF-8');
        $t = (string)preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/u', ' ', $t);
        return mb_substr(trim((string)preg_replace('/\s+/u', ' ', $t)), 0, $massimo);
    }

    public static function haCollegamenti(string $t): bool
    {
        return (bool)preg_match('~https?:|www\.|<a\b|\[url~i', $t);
    }

    public static function cancellaVecchi(Database $db): void
    {
        $db->esegui('DELETE FROM pareri WHERE giorno < :g', ['g' => date('Y-m-d', strtotime('-' . self::MESI . ' months'))]);
    }

    /** false = troppi pareri oggi */
    public static function salva(Database $db, int $voto, string $testo, array $x): bool
    {
        self::cancellaVecchi($db);
        if (($x['citta'] ?? '') !== '') {
            if (!self::perCitta($db)) {
                throw new RuntimeException('mancano le colonne dei pareri per citta\'');
            }
            if ((int)$db->valore("SELECT COUNT(*) FROM pareri WHERE giorno = :g AND citta <> ''", ['g' => date('Y-m-d')]) >= self::MASSIMO_CITTA_AL_GIORNO) {
                return false;
            }
            $db->esegui('INSERT INTO pareri (giorno, voto, testo, lingua, dispositivo, da, citta, cosa, versione) VALUES (:g, :v, :t, :l, :d, :p, :c, :s, :r)',
                ['g' => date('Y-m-d'), 'v' => $voto, 't' => $testo, 'l' => $x['lingua'], 'd' => $x['dispositivo'], 'p' => $x['da'], 'c' => $x['citta'], 's' => $x['cosa'], 'r' => $x['versione']]);
            return true;
        }
        $sito = self::perCitta($db) ? " AND citta = ''" : '';
        if ((int)$db->valore('SELECT COUNT(*) FROM pareri WHERE giorno = :g' . $sito, ['g' => date('Y-m-d')]) >= self::MASSIMO_AL_GIORNO) {
            return false;
        }
        $db->esegui('INSERT INTO pareri (giorno, voto, testo, lingua, dispositivo, da) VALUES (:g, :v, :t, :l, :d, :p)',
            ['g' => date('Y-m-d'), 'v' => $voto, 't' => $testo, 'l' => $x['lingua'], 'd' => $x['dispositivo'], 'p' => $x['da']]);
        return true;
    }
}

<?php
declare(strict_types=1);

/** Le città che i visitatori vorrebbero nel gioco: anonime, cancellate dopo 24 mesi (lo dice la privacy). */
final class CittaRichieste
{
    const MESI = 24;
    const MASSIMO_AL_GIORNO = 300;
    /** la stessa città scritta in inglese o in tedesco vale come quella italiana */
    const ALTRI_NOMI = ['venice' => 'venezia', 'venedig' => 'venezia', 'turin' => 'torino', 'genoa' => 'genova', 'genua' => 'genova', 'padua' => 'padova', 'mantua' => 'mantova',
        'syracuse' => 'siracusa', 'syrakus' => 'siracusa', 'leghorn' => 'livorno', 'bozen' => 'bolzano', 'trient' => 'trento', 'triest' => 'trieste', 'cortina' => 'cortina d ampezzo'];

    /** null = non sembra il nome di una città (numeri, collegamenti, email) */
    public static function pulisci(string $t): ?string
    {
        $t = trim((string)preg_replace('/\s+/u', ' ', strtr(mb_scrub($t, 'UTF-8'), ['’' => "'", '`' => "'", '´' => "'"])));
        return mb_strlen($t) <= 60 && preg_match("~^[\p{Latin}\p{Mn}' .,()/-]+$~u", $t) && !preg_match('~www\.~i', $t) && strlen(self::chiave($t)) >= 2 ? $t : null;
    }

    public static function chiave(string $t): string
    {
        $t = strtr(mb_strtolower($t, 'UTF-8'), ['à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c', 'ñ' => 'n', 'ß' => 'ss']);
        $t = trim((string)preg_replace('/[^a-z]+/', ' ', (string)preg_replace('/\p{Mn}/u', '', $t)));
        return self::ALTRI_NOMI[$t] ?? $t;
    }

    public static function cancellaVecchie(Database $db): void
    {
        $db->esegui('DELETE FROM citta_richieste WHERE giorno < :g', ['g' => date('Y-m-d', strtotime('-' . self::MESI . ' months'))]);
    }

    /** false = troppe richieste oggi */
    public static function salva(Database $db, string $citta, string $lingua): bool
    {
        self::cancellaVecchie($db);
        if ((int)$db->valore('SELECT COUNT(*) FROM citta_richieste WHERE giorno = :g', ['g' => date('Y-m-d')]) >= self::MASSIMO_AL_GIORNO) {
            return false;
        }
        $db->esegui('INSERT INTO citta_richieste (giorno, citta, chiave, lingua) VALUES (:g, :c, :k, :l)',
            ['g' => date('Y-m-d'), 'c' => $citta, 'k' => self::chiave($citta), 'l' => $lingua]);
        return true;
    }

    /** le più richieste per prime */
    public static function elenco(Database $db): array
    {
        return $db->righe("SELECT chiave, MIN(citta) AS citta, COUNT(*) AS n, MAX(giorno) AS ultima, GROUP_CONCAT(DISTINCT lingua ORDER BY lingua SEPARATOR ', ') AS lingue
            FROM citta_richieste GROUP BY chiave ORDER BY n DESC, ultima DESC, chiave LIMIT 300");
    }
}

<?php
declare(strict_types=1);

/** Pareri dei giocatori: anonimi, cancellati dopo dodici mesi (lo dice la privacy). */
final class Pareri
{
    const MESI = 12;
    const MASSIMO_AL_GIORNO = 300;

    public static function pulisci(string $t): string
    {
        $t = mb_scrub($t, 'UTF-8');
        $t = (string)preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/u', ' ', $t);
        return mb_substr(trim((string)preg_replace('/\s+/u', ' ', $t)), 0, 600);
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
        if ((int)$db->valore('SELECT COUNT(*) FROM pareri WHERE giorno = :g', ['g' => date('Y-m-d')]) >= self::MASSIMO_AL_GIORNO) {
            return false;
        }
        $db->esegui('INSERT INTO pareri (giorno, voto, testo, lingua, dispositivo, da) VALUES (:g, :v, :t, :l, :d, :p)',
            ['g' => date('Y-m-d'), 'v' => $voto, 't' => $testo, 'l' => $x['lingua'], 'd' => $x['dispositivo'], 'p' => $x['da']]);
        return true;
    }
}

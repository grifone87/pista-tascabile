<?php
declare(strict_types=1);

/** Riassunti anonimi delle gare contro il computer. Il formato è descritto in conta/gara.php. */
final class GareFatte
{
    const MESI = 12;
    const AL_GIORNO = 5000; // tetto per tutti insieme: l'indirizzo è pubblico e chiunque può scriverci
    const PIATTAFORME = ['browser', 'android', 'quest'];

    /** Solo i campi previsti, ognuno controllato: il resto si butta, così non può entrare per sbaglio un dato di chi gioca. Null = richiesta sbagliata. */
    public static function leggi(mixed $d): ?array
    {
        if (!is_array($d) || ($d['f'] ?? 0) !== 1) {
            return null;
        }
        $int = fn(mixed $v, int $min, int $max) => is_int($v) && $v >= $min && $v <= $max;
        $testo = fn(string $k, string $r) => is_string($d[$k] ?? null) && preg_match($r, $d[$k]) === 1;
        if (!$testo('v', '/^\d{1,2}\.\d{1,3}(\.\d{1,3})?$/D') || !in_array($d['p'] ?? '', self::PIATTAFORME, true)
            || !$testo('c', '/^[a-z]+(-[a-z]+){0,5}$/D') || strlen($d['c']) > 40 || !$testo('cat', '/^[a-z0-9-]{1,20}$/D')
            || !$int($d['g'] ?? null, 1, 50) || !$int($d['posto'] ?? null, 1, 8) || !$int($d['fps'] ?? null, 1, 240)) {
            return null;
        }
        $righe = $d['t'] ?? null;
        if (!is_array($righe) || !array_is_list($righe) || !$righe || count($righe) > $d['g']) {
            return null;
        }
        foreach ($righe as $r) {
            if (!is_array($r) || !array_is_list($r) || count($r) !== 3 || !$int($r[0], 0, 600000) || !$int($r[1], 0, 600000) || !$int($r[2], -600000, 600000)) {
                return null;
            }
        }
        foreach (['u' => [2, 2, 0, 200], 'k' => [1, 12, -100000, 100000]] as $k => [$da, $a, $min, $max]) {
            $l = $d[$k] ?? null;
            if (!is_array($l) || !array_is_list($l) || count($l) < $da || count($l) > $a || array_filter($l, fn($v) => !$int($v, $min, $max))) {
                return null;
            }
        }
        return ['v' => $d['v'], 'p' => $d['p'], 'c' => $d['c'],
            'dati' => ['cat' => $d['cat'], 'g' => $d['g'], 'posto' => $d['posto'], 'fps' => $d['fps'], 't' => $righe, 'u' => $d['u'], 'k' => $d['k']]];
    }

    /** false = posti del giorno finiti */
    public static function salva(Database $db, array $g): bool
    {
        $oggi = date('Y-m-d');
        $db->esegui('DELETE FROM gare_fatte WHERE giorno < :g', ['g' => date('Y-m-d', strtotime('-' . self::MESI . ' months'))]);
        if ((int)$db->valore('SELECT COUNT(*) FROM gare_fatte WHERE giorno = :g', ['g' => $oggi]) >= self::AL_GIORNO) {
            return false;
        }
        $db->esegui('INSERT INTO gare_fatte (giorno, versione, piattaforma, citta, dati) VALUES (:g, :v, :p, :c, :d)',
            ['g' => $oggi, 'v' => $g['v'], 'p' => $g['p'], 'c' => $g['c'], 'd' => json_encode($g['dati'])]);
        return true;
    }

    /** Per l'analisi. A pagine: si riparte dall'ultimo id ricevuto. In ordine di giorno, senza l'ora. */
    public static function elenco(Database $db, int $dopo, int $max = 2000): array
    {
        return array_map(fn($r) => ['id' => (int)$r['id'], 'giorno' => $r['giorno'], 'v' => $r['versione'], 'p' => $r['piattaforma'], 'c' => $r['citta']] + json_decode($r['dati'], true),
            $db->righe('SELECT * FROM gare_fatte WHERE id > :d ORDER BY id LIMIT ' . $max, ['d' => $dopo]));
    }
}

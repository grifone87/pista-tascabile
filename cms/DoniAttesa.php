<?php
declare(strict_types=1);

/** Spazzole, dono e stelle vinti nell'assaggio sul telefono: uno per email, si ritirano una volta sola nell'app (conta/dono.php). */
final class DoniAttesa
{
    const DONI = ['cerchi-pisa'];
    const MAX_SPAZZOLE = 120;

    /** Valori puliti, o null se non c'è niente da tenere. I numeri arrivano dall'indirizzo della pagina: chiunque può scriverli, quindi il tetto sta qui. */
    public static function leggi(mixed $d): ?array
    {
        if (!is_array($d)) {
            return null;
        }
        $n = fn(string $k, int $max) => is_int($d[$k] ?? null) ? max(0, min($max, $d[$k])) : 0;
        $p = ['spazzole' => $n('sp', self::MAX_SPAZZOLE), 'dono' => in_array($d['dono'] ?? '', self::DONI, true) ? $d['dono'] : '', 'stelle' => $n('stelle', 3)];
        return $p['spazzole'] || $p['dono'] !== '' ? $p : null;
    }

    /** Se torna e gioca di nuovo resta il meglio delle due volte; dopo il ritiro non si aggiunge più niente. */
    public static function salva(Database $db, string $email, array $p): void
    {
        $db->esegui("INSERT INTO doni_attesa (email, spazzole, dono, stelle, salvato_il) VALUES (:e, :s, :d, :t, :i)
            ON DUPLICATE KEY UPDATE spazzole = IF(ritirato_il IS NULL, GREATEST(spazzole, VALUES(spazzole)), spazzole),
                dono = IF(ritirato_il IS NULL AND VALUES(dono) <> '', VALUES(dono), dono),
                stelle = IF(ritirato_il IS NULL, GREATEST(stelle, VALUES(stelle)), stelle)",
            ['e' => $email, 's' => $p['spazzole'], 'd' => $p['dono'], 't' => $p['stelle'], 'i' => date('Y-m-d H:i:s')]);
    }

    public static function daRitirare(Database $db, string $email): ?array
    {
        $r = $db->righe('SELECT spazzole, dono, stelle FROM doni_attesa WHERE email = :e AND ritirato_il IS NULL', ['e' => $email])[0] ?? null;
        return $r ? ['spazzole' => (int)$r['spazzole'], 'dono' => $r['dono'], 'stelle' => (int)$r['stelle']] : null;
    }

    public static function ritirato(Database $db, string $email): void
    {
        $db->esegui('UPDATE doni_attesa SET ritirato_il = :q WHERE email = :e AND ritirato_il IS NULL', ['q' => date('Y-m-d H:i:s'), 'e' => $email]);
    }

    /** Il premio vive finché vive l'iscrizione. */
    public static function togliSenzaIscrizione(Database $db): void
    {
        if ($db->tabellaEsiste('doni_attesa')) {
            $db->esegui('DELETE FROM doni_attesa WHERE email NOT IN (SELECT email FROM avvisami)');
        }
    }
}

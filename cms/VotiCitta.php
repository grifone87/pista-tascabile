<?php
declare(strict_types=1);

/** Voto per la prossima città: solo totali per giorno, città e lingua, cancellati dopo 24 mesi (lo dice la privacy). */
final class VotiCitta
{
    const MESI = 24;
    /** Le città fra cui si vota: chiave => nome. Solo quelle che si possono fare fedeli: Taormina e Orvieto no: misurate sulle strade vere, non hanno un anello abbastanza largo. */
    const CITTA = ['torino' => 'Torino', 'cortina' => "Cortina d'Ampezzo", 'palermo' => 'Palermo'];

    /** @return array<string, int> tutte le città in elenco, anche a zero */
    public static function totali(Database $db): array
    {
        $t = array_fill_keys(array_keys(self::CITTA), 0);
        foreach ($db->righe('SELECT citta, SUM(n) AS n FROM voti_citta GROUP BY citta') as $r) {
            if (isset($t[$r['citta']])) {
                $t[$r['citta']] = (int)$r['n'];
            }
        }
        return $t;
    }

    public static function salva(Database $db, string $citta, string $lingua): void
    {
        $db->esegui('DELETE FROM voti_citta WHERE giorno < :g', ['g' => date('Y-m-d', strtotime('-' . self::MESI . ' months'))]);
        $db->esegui('INSERT INTO voti_citta (giorno, citta, lingua, n) VALUES (:g, :c, :l, 1) ON DUPLICATE KEY UPDATE n = n + 1',
            ['g' => date('Y-m-d'), 'c' => $citta, 'l' => $lingua]);
    }
}

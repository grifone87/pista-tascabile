<?php
declare(strict_types=1);

/** Valori numerati che il gioco legge all'avvio. Tabella 0 = nessuna, valgono quelli scritti nel gioco. Una tabella non si cambia mai: se ne fa una nuova, con un numero nuovo. */
final class ValoriGioco
{
    /** numero del valore => [minimo, massimo]. Gli stessi limiti stanno nel gioco, che decide da solo se fidarsi. */
    const LIMITI = [
        1 => [1.30, 1.80], 2 => [0.97, 1.03], 3 => [0, 2.0], 4 => [0.03, 0.15], 5 => [0.01, 0.06], 6 => [0.3, 1.0], 7 => [0.05, 0.5], 8 => [0.03, 0.12],
        9 => [0.04, 0.15], 10 => [0, 0.12], 11 => [0.7, 1.0], 12 => [0, 0.3], 13 => [0, 0.08], 14 => [0, 0.08], 15 => [0.02, 0.15], 16 => [0.15, 0.60],
        17 => [0, 0.005], 18 => [0, 0.05], 19 => [0, 0.5], 20 => [0, 25], 21 => [0.1, 3.0], 22 => [0, 2.5],
    ];
    /** quelli scritti nel gioco, per i controlli fra un valore e l'altro. Il 9 manca: nel gioco è spento. */
    const NEL_GIOCO = [1 => 1.62, 2 => 0.997, 3 => 1.5, 4 => 0.06, 5 => 0.03, 6 => 0.7, 7 => 0.2, 8 => 0.06, 10 => 0.10, 11 => 0.9, 12 => 0.1, 13 => 0.06, 14 => 0.05,
        15 => 0.05, 16 => 0.25, 17 => 0.0025, 18 => 0.03, 19 => 0.1, 20 => 10, 21 => 0.6, 22 => 0];

    /** @return string[] vuoto = vanno bene */
    public static function errori(array $v): array
    {
        $e = [];
        foreach ($v as $k => $x) {
            if (!isset(self::LIMITI[$k])) {
                $e[] = "il valore $k non esiste";
            } elseif (!is_int($x) && !is_float($x)) {
                $e[] = "il valore $k non è un numero";
            } elseif ($x < self::LIMITI[$k][0] || $x > self::LIMITI[$k][1]) {
                $e[] = "il valore $k deve stare fra " . self::LIMITI[$k][0] . ' e ' . self::LIMITI[$k][1];
            }
        }
        if ($e || !$v) {
            return $e ?: ['nessun valore'];
        }
        $t = $v + self::NEL_GIOCO;
        $poco = 1e-9; // i decimali del computer non sono esatti
        if ($t[16] <= $t[15] + 0.05 + $poco) {
            $e[] = 'il 16 deve superare il 15 di più di 0,05';
        }
        if ($t[6] < $t[7]) {
            $e[] = 'il 6 non può essere più piccolo del 7';
        }
        if ($t[11] - $t[12] < 0.5 - $poco) {
            $e[] = 'fra 11 e 12 devono restare almeno 0,5';
        }
        return $e;
    }

    /** Nuova proposta, non in uso. Si chiama dai task. */
    public static function proponi(Database $db, array $v, string $nota): int
    {
        if ($e = self::errori($v)) {
            throw new RuntimeException('valori non validi: ' . implode(', ', $e));
        }
        ksort($v);
        $db->esegui('INSERT INTO valori_gioco (valori, nota, creato_il) VALUES (:v, :n, :i)', ['v' => json_encode($v), 'n' => mb_substr($nota, 0, 300), 'i' => date('Y-m-d H:i:s')]);
        return $db->ultimoId();
    }

    public static function leggi(Database $db, int $n): ?array
    {
        $r = $n ? $db->riga('SELECT valori FROM valori_gioco WHERE n = :n', ['n' => $n]) : null;
        $v = $r ? json_decode($r['valori'], true) : null;
        return is_array($v) && !self::errori($v) ? $v : null;
    }

    public static function inUso(Database $db): int
    {
        return (int)$db->valore('SELECT n FROM valori_in_uso ORDER BY id DESC LIMIT 1');
    }

    /** Mette in uso una tabella; 0 = valori del gioco. Ogni scelta resta scritta, così si torna indietro. */
    public static function usa(Database $db, int $n): bool
    {
        if ($n !== 0 && self::leggi($db, $n) === null) {
            return false;
        }
        if ($n !== self::inUso($db)) {
            $db->esegui('INSERT INTO valori_in_uso (n, dal) VALUES (:n, :d)', ['n' => $n, 'd' => date('Y-m-d H:i:s')]);
        }
        return true;
    }
}

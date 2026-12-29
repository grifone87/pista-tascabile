<?php
declare(strict_types=1);

/** Avviso ai motori di ricerca (IndexNow: Bing, Yandex, Seznam, Naver...) quando una pagina cambia. */
final class Ping
{
    /** @param string[] $urls */
    public static function indexNow(array $urls): array
    {
        $chiave = (string)cfg('indexnow');
        $sito = (string)cfg('url');
        $host = parse_url($sito, PHP_URL_HOST) ?: '';
        $urls = array_values(array_unique(array_filter($urls)));
        if ($chiave === '' || $host === '' || !$urls) {
            return ['ok' => false, 'codice' => 0, 'risposta' => 'IndexNow non configurato'];
        }
        if (!function_exists('curl_init')) {
            return ['ok' => false, 'codice' => 0, 'risposta' => 'curl non disponibile'];
        }
        $ch = curl_init('https://api.indexnow.org/indexnow');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json; charset=utf-8'],
            CURLOPT_POSTFIELDS => json_encode(['host' => $host, 'key' => $chiave, 'keyLocation' => "$sito/$chiave.txt", 'urlList' => $urls], JSON_UNESCAPED_SLASHES),
        ]);
        $raw = curl_exec($ch);
        $cod = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        $esito = ['ok' => $cod === 200 || $cod === 202, 'codice' => $cod, 'risposta' => substr((string)($raw ?: $err), 0, 300)];
        if (db() !== null) {
            try {
                foreach ($urls as $u) {
                    db()->esegui('INSERT INTO indexnow_pings (url, codice, risposta, quando) VALUES (:u, :c, :r, :q)',
                        ['u' => substr($u, 0, 500), 'c' => $cod, 'r' => $esito['risposta'], 'q' => date('Y-m-d H:i:s')]);
                }
            } catch (Throwable) {
            }
        }
        return $esito;
    }

    /** Articoli programmati usciti negli ultimi giorni e non ancora segnalati: un solo avviso per tutti. */
    public static function usciti(Database $db): int
    {
        $ora = date('Y-m-d H:i:s');
        $urls = [];
        foreach ($db->righe("SELECT lingua, slug, pubblicato_il FROM articoli WHERE stato = 'pubblicato' AND pubblicato_il <= :o AND pubblicato_il > :d",
            ['o' => $ora, 'd' => date('Y-m-d H:i:s', strtotime('-7 days'))]) as $a) {
            $u = url_articolo($a['lingua'], $a['slug']);
            if ($db->valore('SELECT id FROM indexnow_pings WHERE url = :u AND quando >= :p LIMIT 1', ['u' => $u, 'p' => $a['pubblicato_il']]) === null) {
                $urls[] = $u;
                $urls[] = url_articolo($a['lingua']);
            }
        }
        if ($urls) {
            self::indexNow($urls);
        }
        return count($urls);
    }

    /** Avvisa per un articolo: la sua pagina, l'elenco della lingua e la mappa del sito degli articoli. */
    public static function articolo(array $a): array
    {
        return self::indexNow([url_articolo($a['lingua'], $a['slug']), url_articolo($a['lingua'])]);
    }
}

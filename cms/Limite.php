<?php
declare(strict_types=1);

/**
 * Limite di richieste per visitatore e per giorno, senza salvare l'indirizzo IP.
 * Dall'indirizzo e da un sale casuale, buttato via ogni giorno, si ricava un codice di quattro cifre esadecimali:
 * piu' visitatori possono avere lo stesso, quindi non identifica nessuno, e i file sono al massimo 65.536.
 * Ogni richiesta allunga di un byte il file del codice: la sua lunghezza e' il conteggio.
 */
final class Limite
{
    /** true = si puo' andare avanti. Se non si puo' contare (cartella non scrivibile, indirizzo interno) non blocca. */
    public static function passa(string $nome, int $massimo, ?string $ip = null, ?string $radice = null): bool
    {
        $ip ??= (string)($_SERVER['REMOTE_ADDR'] ?? '');
        // dietro un proxy mal configurato tutti avrebbero lo stesso indirizzo interno: in quel caso niente limite
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)
            || $ip === ($_SERVER['SERVER_ADDR'] ?? '')) {
            return true;
        }
        $bin = (string)inet_pton($ip);
        if (strlen($bin) === 16) {
            $bin = substr($bin, 0, 7); // IPv6: una casa ha a disposizione moltissimi indirizzi, si guarda la rete /56
        }
        $radice ??= sys_get_temp_dir() . '/pt_limite_' . md5(__DIR__);
        $oggi = $radice . '/' . date('Y-m-d');
        if (!is_dir($oggi)) {
            self::togliVecchi($radice);
            @mkdir($oggi, 0700, true);
        }
        $sale = self::sale($oggi . '/sale');
        if ($sale === null) {
            return true;
        }
        $f = $oggi . '/' . $nome . '_' . substr(hash_hmac('sha256', $nome . $bin, $sale), 0, 4);
        clearstatcache(true, $f);
        if ((int)@filesize($f) >= $massimo) {
            return false;
        }
        @file_put_contents($f, '.', FILE_APPEND | LOCK_EX);
        return true;
    }

    /**
     * La richiesta arriva da una pagina del sito o dalle app. Il browser manda sempre Origin con un POST e deve essere il nostro;
     * le app (Android, Quest) non lo mandano e si riconoscono da "da":"gioco". Chiunque può imitarle: a fermare gli abusi è il limite del giorno.
     */
    public static function ammessa(?array $corpo): bool
    {
        $o = $_SERVER['HTTP_ORIGIN'] ?? '';
        if ($o === '') {
            return ($corpo['da'] ?? '') === 'gioco';
        }
        return parse_url($o, PHP_URL_HOST) === parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)
            && !preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget/i', $_SERVER['HTTP_USER_AGENT'] ?? 'bot');
    }

    private static function sale(string $f): ?string
    {
        $h = @fopen($f, 'x'); // solo il primo del giorno lo crea
        if ($h !== false) {
            fwrite($h, random_bytes(32));
            fclose($h);
        }
        $s = (string)@file_get_contents($f);
        return strlen($s) === 32 ? $s : null;
    }

    private static function togliVecchi(string $radice): void
    {
        foreach (glob($radice . '/20*', GLOB_ONLYDIR) ?: [] as $d) {
            array_map(static fn(string $f) => @unlink($f), glob($d . '/*') ?: []);
            @rmdir($d);
        }
    }
}

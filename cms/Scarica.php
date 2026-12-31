<?php
declare(strict_types=1);

/** Scaricamento delle app: da dove arriva il file e quante volte al giorno, senza salvare chi lo scarica. */
final class Scarica
{
    /** @return array<string, mixed>|null voce "scarica" di sorgenti/config.json, scritta da build.py; null = pagina spenta */
    public static function dati(): ?array
    {
        $d = json_decode((string)@file_get_contents(CMS_RADICE . '/cms/scarica.json'), true);
        return is_array($d) && in_array($d['modo'] ?? '', ['iscrizione', 'aperto'], true) ? $d : null;
    }

    /** Indirizzo del file; null se il server non è ancora configurato */
    public static function indirizzo(array $dati, string $app): ?string
    {
        $file = (string)$dati[$app]['file'];
        if (($dati['base'] ?? '') !== '') {
            return $dati['base'] . rawurlencode($file);
        }
        $r2 = cfg('r2');
        if (!is_array($r2) || empty($r2['endpoint']) || empty($r2['bucket']) || empty($r2['id']) || empty($r2['segreto'])) {
            return null;
        }
        return self::firma($r2, $dati['versione'] . '/' . $file, 6 * 3600);
    }

    /** Indirizzo temporaneo firmato (AWS Signature V4 nella query), come vuole R2 per un magazzino privato */
    public static function firma(array $r2, string $chiave, int $secondi, ?int $adesso = null, string $regione = 'auto'): string
    {
        $adesso ??= time();
        $quando = gmdate('Ymd\THis\Z', $adesso);
        $giorno = substr($quando, 0, 8);
        $host = (string)parse_url($r2['endpoint'], PHP_URL_HOST);
        $via = '/' . rawurlencode($r2['bucket']) . '/' . implode('/', array_map('rawurlencode', explode('/', $chiave)));
        $ambito = "$giorno/$regione/s3/aws4_request";
        $q = ['X-Amz-Algorithm' => 'AWS4-HMAC-SHA256', 'X-Amz-Credential' => $r2['id'] . '/' . $ambito, 'X-Amz-Date' => $quando,
            'X-Amz-Expires' => (string)$secondi, 'X-Amz-SignedHeaders' => 'host'];
        $query = http_build_query($q, '', '&', PHP_QUERY_RFC3986);
        $testo = "AWS4-HMAC-SHA256\n$quando\n$ambito\n" . hash('sha256', "GET\n$via\n$query\nhost:$host\n\nhost\nUNSIGNED-PAYLOAD");
        $k = 'AWS4' . $r2['segreto'];
        foreach ([$giorno, $regione, 's3', 'aws4_request'] as $p) {
            $k = hash_hmac('sha256', $p, $k, true);
        }
        return "https://$host$via?$query&X-Amz-Signature=" . hash_hmac('sha256', $testo, $k);
    }

    /** Prova le chiavi chiedendo un file che non c'è: 404 = accettate, 403 = rifiutate. Non dice niente delle chiavi. */
    public static function stato(): string
    {
        $r2 = cfg('r2');
        if (!is_array($r2) || empty($r2['endpoint']) || empty($r2['bucket']) || empty($r2['id']) || empty($r2['segreto'])) {
            return 'manca config/r2.php';
        }
        if (str_contains($r2['id'] . $r2['segreto'], 'INCOLLA')) {
            return 'chiavi da incollare';
        }
        $ch = curl_init(self::firma($r2, 'prova-che-non-esiste', 60));
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_RANGE => '0-0']);
        curl_exec($ch);
        $cod = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $cod === 404 ? 'collegato' : "rifiutato ($cod)";
    }

    public static function conta(?Database $db, string $app, string $versione, string $lingua): void
    {
        try { // il conteggio non deve mai fermare lo scaricamento
            $db?->esegui('INSERT INTO scaricamenti (giorno, app, versione, lingua, n) VALUES (:g, :a, :v, :l, 1) ON DUPLICATE KEY UPDATE n = n + 1',
                ['g' => date('Y-m-d'), 'a' => $app, 'v' => $versione, 'l' => $lingua]);
        } catch (Throwable $ex) {
            error_log('[scarica] ' . $ex->getMessage());
        }
    }
}

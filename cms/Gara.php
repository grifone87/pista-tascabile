<?php
declare(strict_types=1);

/**
 * Tempi veri del gioco (Firestore del progetto del gioco) e sfida della settimana.
 * - I tempi stanno in record/{pista}/tempi/{profilo}: giro migliore di ogni giocatore, li scrive il gioco.
 * - Il sito li legge come un giocatore qualsiasi (accesso anonimo) e li tiene da parte per dieci minuti.
 * - Pista e auto della sfida sono scelte dal gioco dalla settimana dell'anno: qui si rifa lo stesso conto.
 * Non si inventa mai un tempo: se la lettura non riesce, la pagina dice che i tempi non sono disponibili.
 */
final class Gara
{
    private const DURATA = 600;      // secondi in cui i tempi letti restano buoni
    private const QUANTI = 50;       // tempi letti per pista (bastano per la settimana e per i primi dieci)
    public const FUSO = 'Europe/Rome';
    private const ALBO_DAL = 1797807600;   // 2026-12-20 23:00 UTC = lunedì 21 dicembre 2026, mezzanotte in Italia

    private static ?array $dati = null;

    /** Dalla 0.51 i tempi delle città stanno in record/{pista}-nos-pari (assetto uguale per tutti), come Cloud.Chiave nel gioco. */
    private const PARI = '-pari';
    /** Chiavi delle città in citta/{mese}/piloti (campo citta), come nel gioco. */
    public const CITTA = ['sestri', 'pisa', 'verona', 'roma', 'bologna', 'sirmione', 'noto', 'assisi', 'firenze', 'sanpietro', 'milano', 'napoli'];   // come MappaWeb.CHIAVI nel gioco
    public const MINIMO_PILOTI = 3;
    /** Dalla 0.56 le città con le salite vere scrivono in una chiave che finisce in "-vere"; dalla 0.60 anche Sestri. */
    private const SENZA_VERE = [];   // dalla 0.60 anche Sestri è alle quote vere

    /** Città che hanno cambiato giro: la classifica nuova ha una chiave sua, quella vecchia resta sul server e non si mostra. Napoli dalla 0.86. */
    private const GIRO_NUOVO = ['napoli-nos' => '-lucia'];

    private static function chiaveGioco(string $chiave): string
    {
        return $chiave . self::PARI . (in_array($chiave, self::SENZA_VERE, true) ? '' : '-vere') . (self::GIRO_NUOVO[$chiave] ?? '');
    }

    /** Piste e auto del gioco, scritte da sorgenti/build.py in cms/piste.json. */
    public static function dati(): array
    {
        if (self::$dati === null) {
            self::$dati = json_decode((string)@file_get_contents(__DIR__ . '/piste.json'), true) ?: ['piste' => [], 'ordine' => [], 'cartella' => [], 'auto' => []];
        }
        return self::$dati;
    }

    public static function nomeAuto(string $id): string
    {
        foreach (self::dati()['auto'] as $a) {
            if ($a['id'] === $id) {
                return $a['nome'];
            }
        }
        return $id;
    }

    private static function file(string $nome): string
    {
        return sys_get_temp_dir() . '/pt_' . $nome . '_' . md5(__DIR__) . '.json';
    }

    private static function http(string $metodo, string $url, ?string $corpo = null, array $testate = []): array
    {
        $c = curl_init($url);
        curl_setopt_array($c, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_CUSTOMREQUEST => $metodo,
            CURLOPT_HTTPHEADER => array_merge(['Referer: ' . cfg('url') . '/'], $testate),
        ]);
        if ($corpo !== null) {
            curl_setopt($c, CURLOPT_POSTFIELDS, $corpo);
        }
        $testo = curl_exec($c);
        $codice = (int)curl_getinfo($c, CURLINFO_HTTP_CODE);
        curl_close($c);
        return [$codice, is_string($testo) ? (json_decode($testo, true) ?: []) : []];
    }

    /** Gettone di accesso anonimo, rinnovato quando scade. Vuoto se Firebase non è configurato o non risponde. */
    private static function gettone(): string
    {
        $fb = cfg('firebase');
        $chiave = is_array($fb) ? (string)($fb['apiKey'] ?? '') : '';
        if ($chiave === '' || !function_exists('curl_init')) {
            return '';
        }
        $f = self::file('gettone');
        $g = json_decode((string)@file_get_contents($f), true) ?: [];
        if (($g['scade'] ?? 0) > time() + 60 && ($g['id'] ?? '') !== '') {
            return (string)$g['id'];
        }
        if (($g['rinnovo'] ?? '') !== '') {
            [$cod, $r] = self::http('POST', 'https://securetoken.googleapis.com/v1/token?key=' . rawurlencode($chiave),
                http_build_query(['grant_type' => 'refresh_token', 'refresh_token' => $g['rinnovo']]), ['Content-Type: application/x-www-form-urlencoded']);
            if ($cod === 200 && isset($r['id_token'])) {
                $g = ['id' => $r['id_token'], 'rinnovo' => $r['refresh_token'] ?? $g['rinnovo'], 'scade' => time() + (int)($r['expires_in'] ?? 3600)];
                @file_put_contents($f, json_encode($g), LOCK_EX);
                @chmod($f, 0600);
                return (string)$g['id'];
            }
        }
        [$cod, $r] = self::http('POST', 'https://identitytoolkit.googleapis.com/v1/accounts:signUp?key=' . rawurlencode($chiave),
            '{"returnSecureToken":true}', ['Content-Type: application/json']);
        if ($cod !== 200 || !isset($r['idToken'])) {
            error_log('[gara] accesso anonimo non riuscito: ' . $cod);
            return '';
        }
        $g = ['id' => $r['idToken'], 'rinnovo' => $r['refreshToken'] ?? '', 'scade' => time() + (int)($r['expiresIn'] ?? 3600)];
        @file_put_contents($f, json_encode($g), LOCK_EX);
        @chmod($f, 0600);
        return (string)$g['id'];
    }

    /**
     * Tempi di tutte le piste: chiave della pista => elenco [nome, tempo, auto, quando] dal più veloce.
     * Ritorna ['quando' => istante della lettura, 'piste' => [...]] oppure null se non si è mai riusciti a leggere.
     */
    public static function tempi(): ?array
    {
        static $memo = false;
        if ($memo !== false) {
            return $memo;
        }
        $f = self::file('tempi_086');   // nome nuovo a ogni cambio di giro: i tempi letti prima erano di un'altra strada
        $vecchi = json_decode((string)@file_get_contents($f), true) ?: null;
        if ($vecchi !== null && time() - (int)$vecchi['quando'] < self::DURATA) {
            return $memo = $vecchi;
        }
        // uno solo per volta rilegge; gli altri usano i tempi che ci sono già
        $blocco = @fopen($f . '.lock', 'c');
        if (!$blocco) {
            return $memo = $vecchi;
        }
        if (!flock($blocco, LOCK_EX | LOCK_NB)) {
            if ($vecchi !== null) {
                return $memo = $vecchi;
            }
            // prima lettura in assoluto e qualcun altro la sta facendo: si aspetta che finisca
            flock($blocco, LOCK_EX);
            flock($blocco, LOCK_UN);
            return $memo = (json_decode((string)@file_get_contents($f), true) ?: null);
        }
        $nuovi = self::leggi($vecchi);
        if ($nuovi !== null) {
            @file_put_contents($f, json_encode($nuovi), LOCK_EX);
        }
        flock($blocco, LOCK_UN);
        return $memo = ($nuovi ?? $vecchi);
    }

    private static function leggi(?array $vecchi = null): ?array
    {
        $gettone = self::gettone();
        $progetto = (string)((cfg('firebase') ?: [])['projectId'] ?? '');
        if ($gettone === '' || !preg_match('/^[a-z0-9-]+$/', $progetto)) {
            return null;
        }
        $base = 'https://firestore.googleapis.com/v1/projects/' . $progetto . '/databases/(default)/documents/record/';
        $multi = curl_multi_init();
        $maniglie = [];
        foreach (self::dati()['piste'] as $p) {
            $c = curl_init($base . rawurlencode(self::chiaveGioco($p['chiave'])) . '/tempi?orderBy=tempo&pageSize=' . self::QUANTI);
            curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $gettone]]);
            curl_multi_add_handle($multi, $c);
            $maniglie[$p['chiave']] = $c;
        }
        do {
            $stato = curl_multi_exec($multi, $attivi);
            if ($attivi) {
                curl_multi_select($multi, 1.0);
            }
        } while ($attivi && $stato === CURLM_OK);
        $piste = [];
        $buone = 0;
        foreach ($maniglie as $chiave => $c) {
            $cod = (int)curl_getinfo($c, CURLINFO_HTTP_CODE);
            $j = json_decode((string)curl_multi_getcontent($c), true) ?: [];
            curl_multi_remove_handle($multi, $c);
            curl_close($c);
            if ($cod !== 200) {
                // una pista non letta: si riprova da sola, poi si tengono i tempi di prima. Mai farla passare per vuota.
                [$cod, $j] = self::http('GET', $base . rawurlencode(self::chiaveGioco($chiave)) . '/tempi?orderBy=tempo&pageSize=' . self::QUANTI, null, ['Authorization: Bearer ' . $gettone]);
                if ($cod !== 200) {
                    if ($vecchi === null) {
                        error_log('[gara] classifica non letta: ' . $chiave . ' ' . $cod);
                        curl_multi_close($multi);
                        return null;
                    }
                    if (isset($vecchi['piste'][$chiave])) {
                        $piste[$chiave] = $vecchi['piste'][$chiave];
                    }
                    continue;
                }
            }
            $buone++;
            $righe = [];
            foreach ($j['documents'] ?? [] as $d) {
                $c2 = $d['fields'] ?? [];
                $t = (float)($c2['tempo']['doubleValue'] ?? $c2['tempo']['integerValue'] ?? 0);
                $nome = trim((string)($c2['nome']['stringValue'] ?? ''));
                if ($t <= 1.5 || $t >= 300 || $nome === '') {
                    continue;
                }
                $righe[] = ['nome' => mb_substr($nome, 0, 16), 'tempo' => $t, 'auto' => (string)($c2['auto']['stringValue'] ?? ''),
                    'quando' => (int)strtotime((string)($c2['quando']['timestampValue'] ?? ''))];
            }
            if ($righe) {
                $piste[$chiave] = $righe;
            }
        }
        curl_multi_close($multi);
        // sfida della settimana (dalla 0.51): tempo totale dei tre giri, questa settimana e la scorsa
        $sfide = [];
        $ora = self::sfida();
        foreach ([$ora['settimana'], self::sfida($ora['inizio'] - 3600)['settimana']] as $sett) {
            [$cod, $j] = self::http('GET', 'https://firestore.googleapis.com/v1/projects/' . $progetto . '/databases/(default)/documents/sfide/' . $sett . '/tempi?orderBy=tempo&pageSize=' . self::QUANTI,
                null, ['Authorization: Bearer ' . $gettone]);
            if ($cod !== 200) {
                if (isset($vecchi['sfide'][$sett])) {
                    $sfide[$sett] = $vecchi['sfide'][$sett];
                }
                continue;
            }
            $righe = [];
            foreach ($j['documents'] ?? [] as $d) {
                $c2 = $d['fields'] ?? [];
                $t = (float)($c2['tempo']['doubleValue'] ?? $c2['tempo']['integerValue'] ?? 0);
                $nome = trim((string)($c2['nome']['stringValue'] ?? ''));
                if ($t <= 4.5 || $t >= 900 || $nome === '') {
                    continue;
                }
                $righe[] = ['nome' => mb_substr($nome, 0, 16), 'tempo' => $t, 'auto' => (string)($c2['auto']['stringValue'] ?? ''),
                    'medaglia' => max(0, min(3, (int)($c2['medaglia']['integerValue'] ?? 0))), 'quando' => (int)strtotime((string)($c2['quando']['timestampValue'] ?? ''))];
            }
            $sfide[$sett] = $righe;
        }
        if ($buone === 0) {
            error_log('[gara] nessuna classifica letta');
            return null;
        }
        // città di casa (dalla 0.57): in cache restano solo i totali per città del mese (UTC), mai i singoli piloti
        $base = 'https://firestore.googleapis.com/v1/projects/' . $progetto . '/databases/(default)/documents/';
        $mese = gmdate('Ym');
        $citta = self::somme($base . 'citta/' . $mese . '/piloti', $gettone, 'citta', 'punti', 930);
        if ($citta === null && ($vecchi['citta_mese'] ?? '') === $mese) {
            $citta = $vecchi['citta'] ?? null;
        }
        // impresa comune della settimana: somma dei giri puliti di tutti, questa settimana e la scorsa
        $imprese = [];
        $w = self::settimanaImpresa();
        foreach ([$w, $w - 1] as $n) {
            $r = self::somme($base . 'imprese/' . $n . '/piloti', $gettone, null, 'giri', 100000);
            $imprese[$n] = $r === null ? ($vecchi['imprese'][$n] ?? null) : (int)($r['']['somma'] ?? 0);
        }
        return ['quando' => time(), 'piste' => $piste, 'sfide' => $sfide, 'citta_mese' => $mese, 'citta' => $citta, 'imprese' => $imprese];
    }

    /**
     * Somma un campo numerico dei documenti di una raccolta, raggruppando per un altro campo (o tutto insieme).
     * Ritorna [gruppo => ['somma' => n, 'quanti' => n]] oppure null se la lettura è rifiutata o fallisce.
     */
    private static function somme(string $url, string $gettone, ?string $gruppo, string $campo, int $massimo): ?array
    {
        $fuori = [];
        $pagina = '';
        for ($giro = 0; $giro < 20; $giro++) {
            [$cod, $j] = self::http('GET', $url . '?pageSize=300' . ($pagina !== '' ? '&pageToken=' . rawurlencode($pagina) : ''), null, ['Authorization: Bearer ' . $gettone]);
            if ($cod !== 200) {
                return null;
            }
            foreach ($j['documents'] ?? [] as $d) {
                $c = $d['fields'] ?? [];
                $v = (int)($c[$campo]['integerValue'] ?? $c[$campo]['doubleValue'] ?? 0);
                $g = $gruppo === null ? '' : (string)($c[$gruppo]['stringValue'] ?? '');
                if ($v <= 0 || $v > $massimo || ($gruppo !== null && !in_array($g, self::CITTA, true))) {
                    continue;
                }
                $fuori[$g] ??= ['somma' => 0, 'quanti' => 0];
                $fuori[$g]['somma'] += $v;
                $fuori[$g]['quanti']++;
            }
            $pagina = (string)($j['nextPageToken'] ?? '');
            if ($pagina === '') {
                break;
            }
        }
        return $fuori;
    }

    /** Settimana dell'impresa comune come nel gioco (Core/Impresa.cs): settimane da lunedì UTC. */
    public static function settimanaImpresa(?int $istante = null): int
    {
        return intdiv(($istante ?? time()) + 259200, 604800);
    }

    /** Classifica del mese tra le città: solo totali. Ordine del gioco (CittaDiCasa.Classifica): prima chi ha almeno 3 piloti, poi punti per pilota. */
    public static function cittaDelMese(): ?array
    {
        $t = self::tempi();
        if ($t === null || !isset($t['citta']) || ($t['citta_mese'] ?? '') !== gmdate('Ym')) {
            return null;
        }
        $righe = [];
        foreach ($t['citta'] as $k => $v) {
            $righe[] = ['citta' => (string)$k, 'punti' => (int)$v['somma'], 'piloti' => (int)$v['quanti'], 'media' => $v['somma'] / max(1, $v['quanti'])];
        }
        usort($righe, fn($a, $b) => [$b['piloti'] >= self::MINIMO_PILOTI, $b['media'], $b['punti']] <=> [$a['piloti'] >= self::MINIMO_PILOTI, $a['media'], $a['punti']]);
        return $righe;
    }

    /** Impresa comune: giri fatti questa settimana (null = non letti) e traguardo (settimana prima più un quinto, 500 se vuota). */
    public static function impresa(): array
    {
        $t = self::tempi();
        $w = self::settimanaImpresa();
        $prima = (int)($t['imprese'][$w - 1] ?? 0);
        return ['giri' => $t['imprese'][$w] ?? null, 'traguardo' => $prima > 0 ? (int)ceil($prima * 1.2) : 500];
    }

    // ---------- sfida della settimana: stesso conto del gioco (Stelle.cs, classe Sfida) ----------

    /** Numeri casuali come System.Random di .NET con un seme: il gioco sceglie così pista e auto. */
    private static function casuali(int $seme, int $quanti): array
    {
        $grande = 2147483647;
        $sa = array_fill(0, 56, 0);
        $mj = 161803398 - abs($seme);
        $sa[55] = $mj;
        $mk = 1;
        for ($i = 1; $i < 55; $i++) {
            $ii = (21 * $i) % 55;
            $sa[$ii] = $mk;
            $mk = $mj - $mk;
            if ($mk < 0) {
                $mk += $grande;
            }
            $mj = $sa[$ii];
        }
        for ($k = 1; $k < 5; $k++) {
            for ($i = 1; $i < 56; $i++) {
                $sa[$i] -= $sa[1 + ($i + 30) % 55];
                if ($sa[$i] < 0) {
                    $sa[$i] += $grande;
                }
            }
        }
        $a = 0;
        $b = 21;
        $fuori = [];
        for ($n = 0; $n < $quanti; $n++) {
            if (++$a >= 56) {
                $a = 1;
            }
            if (++$b >= 56) {
                $b = 1;
            }
            $v = $sa[$a] - $sa[$b];
            if ($v === $grande) {
                $v--;
            }
            if ($v < 0) {
                $v += $grande;
            }
            $sa[$a] = $v;
            $fuori[] = $v;
        }
        return $fuori;
    }

    /** Primo valore di new Random(seme).Next(): serve alle prove. */
    public static function primoCasuale(int $seme): int
    {
        return self::casuali($seme, 1)[0];
    }

    /**
     * La sfida della settimana che contiene $istante (ora italiana).
     * @return array{settimana:int,inizio:int,fine:int,pista:array,auto:string}
     */
    public static function sfida(?int $istante = null): array
    {
        $fuso = new DateTimeZone(self::FUSO);
        $d = (new DateTimeImmutable('@' . ($istante ?? time())))->setTimezone($fuso);
        $settimana = (int)$d->format('o') * 100 + (int)$d->format('W');   // come nel gioco dalla 0.51: anno ISO e settimana ISO
        $lunedi = $d->modify('monday this week')->setTime(0, 0);
        $dati = self::dati();
        $r = self::casuali($settimana * 7919, 2);
        $grande = 2147483647;
        $n = count($dati['piste']);
        $pista = $dati['piste'][(int)($r[0] * (1.0 / $grande) * $n)] ?? $dati['piste'][0];
        $adatte = array_values(array_filter($dati['auto'], fn($a) => $a['cat'] <= 2));
        $auto = $adatte ? $adatte[(int)($r[1] * (1.0 / $grande) * count($adatte))]['nome'] : '';
        return ['settimana' => $settimana, 'inizio' => $lunedi->getTimestamp(), 'fine' => $lunedi->modify('+7 days')->getTimestamp(), 'pista' => $pista, 'auto' => $auto];
    }

    /** I giri fatti in quella settimana sulla pista della sfida, dal più veloce. */
    public static function giriDellaSettimana(array $sfida): ?array
    {
        $t = self::tempi();
        if ($t === null) {
            return null;
        }
        return array_values(array_filter($t['piste'][$sfida['pista']['chiave']] ?? [], fn($r) => $r['quando'] >= $sfida['inizio'] && $r['quando'] < $sfida['fine']));
    }

    /** La classifica vera della sfida (tre giri) di quella settimana; null se non si riesce a leggerla. */
    public static function classificaSfida(array $sfida): ?array
    {
        $t = self::tempi();
        return $t['sfide'][$sfida['settimana']] ?? null;
    }

    /**
     * Albo: il migliore di ogni settimana chiusa (tempo sui tre giri della sfida; giro singolo per le settimane prima della 0.51). Si scrive da solo alla prima visita dopo la chiusura.
     * @return array<int,array<string,mixed>> dalla settimana più recente
     */
    public static function albo(): array
    {
        $db = db();
        if ($db === null) {
            return [];
        }
        try {
            $db->esegui('CREATE TABLE IF NOT EXISTS sfida_albo (
                settimana INT NOT NULL PRIMARY KEY, inizio DATETIME NOT NULL, pista VARCHAR(60) NOT NULL, auto_sfida VARCHAR(40) NOT NULL DEFAULT \'\',
                nome VARCHAR(32) NULL, tempo DECIMAL(7,3) NULL, auto VARCHAR(40) NULL, piloti INT NOT NULL DEFAULT 0,
                scritto_il DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
            if (!$db->righe("SHOW COLUMNS FROM sfida_albo LIKE 'giri'")) {
                $db->esegui('ALTER TABLE sfida_albo ADD COLUMN giri TINYINT NOT NULL DEFAULT 1');   // 3 = tempo della sfida, 1 = giro singolo
            }
            $scorsa = self::sfida(self::sfida()['inizio'] - 3600);
            // l'albo comincia dalla settimana in cui è nata questa pagina (lunedì 21 dicembre 2026)
            if ($scorsa['inizio'] >= self::ALBO_DAL && $db->riga('SELECT settimana FROM sfida_albo WHERE settimana = ?', [$scorsa['settimana']]) === null) {
                // prima la classifica vera della sfida; se quella settimana non ne ha, il giro singolo più veloce
                $veri = self::classificaSfida($scorsa);
                $giri = $veri ? $veri : self::giriDellaSettimana($scorsa);
                if ($giri !== null && self::tempi() !== null) {   // se i tempi non si leggono si riprova alla prossima visita
                    $primo = $giri[0] ?? null;
                    $db->esegui('INSERT IGNORE INTO sfida_albo (settimana, inizio, pista, auto_sfida, nome, tempo, auto, piloti, giri) VALUES (?,?,?,?,?,?,?,?,?)',
                        [$scorsa['settimana'], gmdate('Y-m-d H:i:s', $scorsa['inizio']), $scorsa['pista']['chiave'], $scorsa['auto'],
                            $primo['nome'] ?? null, $primo['tempo'] ?? null, isset($primo) ? $primo['auto'] : null, count($giri), $veri ? 3 : 1]);
                }
            }
            return $db->righe('SELECT * FROM sfida_albo ORDER BY settimana DESC LIMIT 52');
        } catch (Throwable $ex) {
            error_log('[gara] albo: ' . $ex->getMessage());
            return [];
        }
    }

    public static function pistaPerChiave(string $chiave): ?array
    {
        foreach (self::dati()['piste'] as $p) {
            if ($p['chiave'] === $chiave) {
                return $p;
            }
        }
        return null;
    }

    /** 12,345 s oppure 1:02,345 */
    public static function tempoLeggibile(float $t, string $lg): string
    {
        $s = $t >= 60 ? sprintf('%d:%06.3f', intdiv((int)$t, 60), fmod($t, 60)) : sprintf('%.3f', $t);
        return ($lg === 'en' ? $s : str_replace('.', ',', $s)) . ($t >= 60 ? '' : ' s');
    }
}

<?php
declare(strict_types=1);

/**
 * Accesso all'area riservata.
 *
 * Come su Due Passi l'identita' la verifica Firebase (accesso con Google): il browser
 * ottiene un token, il server ne controlla la firma con le chiavi pubbliche di Google
 * e apre una sessione. Entra solo chi ha l'email verificata E presente nell'elenco
 * `admin` di config/locale.php. Se l'elenco e' vuoto non entra nessuno.
 */
final class Accesso
{
    private const CERT = 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com';
    private const DURATA = 7200; // 2 ore

    public static function sessione(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/adminV1/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
        session_name('PTADM');
        ini_set('session.use_strict_mode', '1');
        session_start();
    }

    public static function configurato(): bool
    {
        $f = cfg('firebase');
        return is_array($f) && !empty($f['apiKey']) && !empty($f['projectId']) && self::ammessi() !== [];
    }

    /** @return string[] */
    public static function ammessi(): array
    {
        return array_values(array_filter(array_map(fn($x) => strtolower(trim((string)$x)), (array)cfg('admin', []))));
    }

    public static function utente(): ?array
    {
        self::sessione();
        if (empty($_SESSION['utente']) || empty($_SESSION['inizio'])) {
            return null;
        }
        if (time() - (int)$_SESSION['inizio'] > self::DURATA || !in_array($_SESSION['utente']['email'] ?? '', self::ammessi(), true)) {
            self::esci();
            return null;
        }
        return $_SESSION['utente'];
    }

    /** Ferma la pagina se non c'e' una sessione valida. */
    public static function richiedi(): array
    {
        intestazioni_sicurezza(true);
        $u = self::utente();
        if ($u === null) {
            header('Location: /adminV1/login.php');
            exit;
        }
        return $u;
    }

    public static function entra(string $idToken): array
    {
        $dati = self::verificaToken($idToken);
        $email = strtolower((string)($dati['email'] ?? ''));
        if ($email === '' || ($dati['email_verified'] ?? false) !== true) {
            throw new RuntimeException('Email non verificata.');
        }
        if (!in_array($email, self::ammessi(), true)) {
            error_log('[cms] accesso negato a un account non in elenco');
            throw new RuntimeException('Questo account non è autorizzato.');
        }
        self::sessione();
        session_regenerate_id(true);
        $_SESSION['utente'] = ['email' => $email, 'nome' => (string)($dati['name'] ?? $email)];
        $_SESSION['inizio'] = time();
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['utente'];
    }

    public static function esci(): void
    {
        self::sessione();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
        }
        session_destroy();
    }

    public static function csrf(): string
    {
        self::sessione();
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function campoCsrf(): string
    {
        return '<input type="hidden" name="csrf" value="' . e(self::csrf()) . '">';
    }

    public static function controllaCsrf(): void
    {
        self::sessione();
        $t = (string)($_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF'] ?? '');
        if ($t === '' || !hash_equals((string)($_SESSION['csrf'] ?? ''), $t)) {
            http_response_code(403);
            exit('Richiesta non valida: ricarica la pagina e riprova.');
        }
    }

    /** Verifica un ID token di Firebase (JWT RS256) e ne ritorna i dati. */
    public static function verificaToken(string $jwt, ?array $chiavi = null, ?int $adesso = null): array
    {
        $progetto = (string)(cfg('firebase')['projectId'] ?? '');
        $adesso ??= time();
        $parti = explode('.', $jwt);
        if ($progetto === '' || count($parti) !== 3) {
            throw new RuntimeException('Token non valido.');
        }
        $testa = json_decode(self::b64($parti[0]), true);
        $dati = json_decode(self::b64($parti[1]), true);
        $firma = self::b64($parti[2]);
        if (!is_array($testa) || !is_array($dati) || ($testa['alg'] ?? '') !== 'RS256' || empty($testa['kid'])) {
            throw new RuntimeException('Token non valido.');
        }
        $chiavi ??= self::chiaviGoogle();
        $cert = $chiavi[$testa['kid']] ?? null;
        if ($cert === null) {
            $chiavi = self::chiaviGoogle(true);
            $cert = $chiavi[$testa['kid']] ?? null;
        }
        $pub = $cert ? openssl_pkey_get_public($cert) : false;
        if ($pub === false || openssl_verify($parti[0] . '.' . $parti[1], $firma, $pub, OPENSSL_ALGO_SHA256) !== 1) {
            throw new RuntimeException('Firma del token non valida.');
        }
        if (($dati['aud'] ?? '') !== $progetto || ($dati['iss'] ?? '') !== 'https://securetoken.google.com/' . $progetto
            || empty($dati['sub']) || (int)($dati['exp'] ?? 0) < $adesso || (int)($dati['iat'] ?? PHP_INT_MAX) > $adesso + 300
            || (int)($dati['auth_time'] ?? 0) < $adesso - 3600) {
            throw new RuntimeException('Token scaduto o di un altro progetto.');
        }
        return $dati;
    }

    private static function chiaviGoogle(bool $forza = false): array
    {
        $file = sys_get_temp_dir() . '/pt_chiavi_firebase_' . md5(__DIR__) . '.json';
        if (!$forza && is_file($file) && filemtime($file) > time() - 3600) {
            $c = json_decode((string)file_get_contents($file), true);
            if (is_array($c) && $c) {
                return $c;
            }
        }
        $ch = curl_init(self::CERT);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8]);
        $raw = curl_exec($ch);
        $cod = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $c = $cod === 200 ? json_decode((string)$raw, true) : null;
        if (!is_array($c) || !$c) {
            throw new RuntimeException('Non riesco a leggere le chiavi di Google: riprova tra poco.');
        }
        @file_put_contents($file, json_encode($c), LOCK_EX);
        return $c;
    }

    private static function b64(string $s): string
    {
        return (string)base64_decode(strtr($s, '-_', '+/') . str_repeat('=', (4 - strlen($s) % 4) % 4), true);
    }
}

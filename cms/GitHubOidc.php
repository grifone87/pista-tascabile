<?php
declare(strict_types=1);

/**
 * Riconosce una GitHub Action dal token OIDC firmato da GitHub: nessun codice segreto da tenere sul server o nel repository.
 * Passano solo i repository in REPO (id numerico, non cambia se si rinomina), dello stesso proprietario, dal ramo main.
 * https://docs.github.com/en/actions/reference/security/oidc
 */
final class GitHubOidc
{
    private const EMITTENTE = 'https://token.actions.githubusercontent.com';
    public const DESTINATARIO = 'https://italyslotcar.com/conta/totali.php';
    private const PROPRIETARIO = '39222193'; // grifone87
    /** id numerico del repository privato dei report. Elenco vuoto = non entra nessuno. */
    private const REPO = ['1517321669']; // grifone87/italyslotcar-numeri

    /** @param array<string,string>|null $chiavi kid => PEM, solo per le prove */
    public static function verifica(string $jwt, ?array $chiavi = null, ?array $repo = null, ?int $adesso = null): array
    {
        $adesso ??= time();
        $repo ??= self::REPO;
        $p = explode('.', $jwt);
        if ($repo === [] || count($p) !== 3 || strlen($jwt) > 8000) {
            throw new RuntimeException('non ammesso');
        }
        $testa = json_decode(self::b64($p[0]), true);
        $d = json_decode(self::b64($p[1]), true);
        if (!is_array($testa) || !is_array($d) || ($testa['alg'] ?? '') !== 'RS256' || !is_string($testa['kid'] ?? null)) {
            throw new RuntimeException('token malformato');
        }
        // prima i controlli che non costano: cosi' un token qualunque non fa scaricare le chiavi
        if (($d['iss'] ?? '') !== self::EMITTENTE || ($d['aud'] ?? '') !== self::DESTINATARIO
            || (string)($d['repository_owner_id'] ?? '') !== self::PROPRIETARIO
            || !in_array((string)($d['repository_id'] ?? ''), $repo, true)
            || ($d['ref'] ?? '') !== 'refs/heads/main'
            || !in_array($d['event_name'] ?? '', ['schedule', 'workflow_dispatch'], true)) {
            throw new RuntimeException('repository, ramo o destinatario non ammesso');
        }
        if ((int)($d['exp'] ?? 0) < $adesso || (int)($d['iat'] ?? PHP_INT_MAX) > $adesso + 60 || (int)($d['nbf'] ?? 0) > $adesso + 60) {
            throw new RuntimeException('token scaduto');
        }
        $pem = ($chiavi ?? self::chiavi())[$testa['kid']] ?? null;
        $pub = $pem ? openssl_pkey_get_public($pem) : false;
        if ($pub === false || openssl_verify($p[0] . '.' . $p[1], self::b64($p[2]), $pub, OPENSSL_ALGO_SHA256) !== 1) {
            throw new RuntimeException('firma non valida');
        }
        return $d;
    }

    /** @return array<string,string> */
    private static function chiavi(): array
    {
        $ch = curl_init(self::EMITTENTE . '/.well-known/jwks');
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8]);
        $raw = curl_exec($ch);
        curl_close($ch);
        $c = [];
        foreach ((json_decode((string)$raw, true)['keys'] ?? []) as $k) {
            if (($k['kty'] ?? '') === 'RSA' && isset($k['kid'], $k['n'], $k['e'])) {
                $c[$k['kid']] = self::pem($k['n'], $k['e']);
            }
        }
        if (!$c) {
            throw new RuntimeException('chiavi di GitHub non lette');
        }
        return $c;
    }

    /** Chiave RSA da modulo ed esponente (JWK) a PEM. */
    public static function pem(string $n, string $e): string
    {
        $lung = static function (int $l): string {
            if ($l < 128) {
                return chr($l);
            }
            $b = ltrim(pack('N', $l), "\0");
            return chr(0x80 | strlen($b)) . $b;
        };
        $tlv = static fn(string $t, string $v): string => $t . $lung(strlen($v)) . $v;
        $int = static function (string $b) use ($tlv): string {
            $b = ltrim($b, "\0");
            return $tlv("\x02", (ord($b[0]) & 0x80 ? "\0" : '') . $b);
        };
        $rsa = $tlv("\x30", $int(self::b64($n)) . $int(self::b64($e)));
        $alg = hex2bin('300d06092a864886f70d0101010500');
        $der = $tlv("\x30", $alg . $tlv("\x03", "\0" . $rsa));
        return "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END PUBLIC KEY-----\n";
    }

    private static function b64(string $s): string
    {
        return (string)base64_decode(strtr($s, '-_', '+/') . str_repeat('=', (4 - strlen($s) % 4) % 4), true);
    }
}

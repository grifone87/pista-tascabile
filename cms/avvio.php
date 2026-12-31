<?php
declare(strict_types=1);
/**
 * Avvio comune delle pagine PHP del sito (articoli, area riservata, cli).
 *
 * Nessuna password o chiave sta in questo repository: i dati riservati si
 * leggono da config/locale.php, che esiste solo sul server (vedi
 * config/locale.esempio.php e docs/infrastruttura.md).
 */

const CMS_RADICE = __DIR__ . '/..';
date_default_timezone_set('Europe/Rome');

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Articoli.php';
require_once __DIR__ . '/Markdown.php';
require_once __DIR__ . '/Ping.php';

/** Impostazioni: valori pubblici qui, valori riservati da config/locale.php. */
function cfg(?string $chiave = null, mixed $predefinito = null): mixed
{
    static $c = null;
    if ($c === null) {
        $parti = json_decode((string)@file_get_contents(__DIR__ . '/parti.json'), true) ?: [];
        $c = [
            'url'       => rtrim((string)($parti['url'] ?? ''), '/'),
            'versione'  => (string)($parti['versione'] ?? ''),
            'lingue'    => $parti['lingue'] ?? ['it', 'en', 'de'],
            'sezione'   => $parti['sezione'] ?? ['it' => 'articoli', 'en' => 'articles', 'de' => 'artikel'],
            'parti'     => $parti['parti'] ?? [],
            // chiave IndexNow: e' pubblica per definizione (file <chiave>.txt nella radice)
            'indexnow'  => trim((string)@file_get_contents(__DIR__ . '/indexnow.txt')),
            'db'        => null,
            'firebase'  => null,
            'admin'     => [],
            'r2'        => null,
        ];
        $locale = CMS_RADICE . '/config/locale.php';
        if (is_file($locale)) {
            $l = require $locale;
            if (is_array($l)) {
                foreach (['db', 'firebase', 'admin'] as $k) {
                    if (isset($l[$k])) {
                        $c[$k] = $l[$k];
                    }
                }
            }
        }
        // chiavi di sola lettura del magazzino con le app: file a parte, così un errore di battitura lì non ferma il sito
        try {
            $r2 = is_file(CMS_RADICE . '/config/r2.php') ? require CMS_RADICE . '/config/r2.php' : null;
            $c['r2'] = is_array($r2) ? array_map(static fn($v): string => trim((string)$v), $r2) : null;
        } catch (Throwable $ex) {
            error_log('[r2] config/r2.php non si legge');
        }
    }
    return $chiave === null ? $c : ($c[$chiave] ?? $predefinito);
}

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Connessione al database, oppure null se non e' ancora configurato o non risponde. */
function db(): ?Database
{
    static $provato = false, $db = null;
    if (!$provato) {
        $provato = true;
        $conf = cfg('db');
        if (is_array($conf) && !empty($conf['nome'])) {
            try {
                $db = new Database($conf);
            } catch (Throwable $ex) {
                error_log('[cms] database non raggiungibile: ' . $ex->getMessage());
                $db = null;
            }
        }
    }
    return $db;
}

function articoli(): ?Articoli
{
    static $a = null;
    if ($a === null && db() !== null) {
        $a = new Articoli(db());
    }
    return $a;
}

/** Indirizzo assoluto di una pagina della sezione articoli. */
function url_articolo(string $lingua, string $slug = ''): string
{
    $sez = cfg('sezione')[$lingua] ?? 'articoli';
    return cfg('url') . '/' . $lingua . '/' . $sez . '/' . ($slug !== '' ? rawurlencode($slug) . '/' : '');
}

/** Testi dell'interfaccia pubblica nelle tre lingue. */
function tx(string $chiave, string $lingua): string
{
    static $t = [
        'sezione'      => ['it' => 'Guide e novità', 'en' => 'Guides and news', 'de' => 'Guides und Neuigkeiten'],
        'sezione_descr'=> ['it' => 'Guide per guidare meglio, i luoghi veri dietro le piste e le novità di ogni versione di Italy Slot Car.',
                           'en' => 'Guides to drive better, the real places behind the tracks and what is new in each version of Italy Slot Car.',
                           'de' => 'Guides für bessere Runden, die echten Orte hinter den Bahnen und die Neuigkeiten jeder Version von Italy Slot Car.'],
        'vuoto'        => ['it' => 'I primi articoli arrivano presto.', 'en' => 'The first articles are coming soon.', 'de' => 'Die ersten Artikel kommen bald.'],
        'home'         => ['it' => 'Inizio', 'en' => 'Home', 'de' => 'Start'],
        'leggi'        => ['it' => 'Leggi', 'en' => 'Read', 'de' => 'Lesen'],
        'pubblicato'   => ['it' => 'Pubblicato il', 'en' => 'Published', 'de' => 'Veröffentlicht am'],
        'aggiornato'   => ['it' => 'Aggiornato il', 'en' => 'Updated', 'de' => 'Aktualisiert am'],
        'minuti'       => ['it' => 'min di lettura', 'en' => 'min read', 'de' => 'Min. Lesezeit'],
        'altri'        => ['it' => 'Continua a leggere', 'en' => 'Keep reading', 'de' => 'Weiterlesen'],
        'tutti'        => ['it' => 'Tutti gli articoli', 'en' => 'All articles', 'de' => 'Alle Artikel'],
        'cta_titolo'   => ['it' => 'Provalo adesso, nel browser.', 'en' => 'Try it now, in your browser.', 'de' => 'Jetzt im Browser ausprobieren.'],
        'cta_testo'    => ['it' => 'Gratis, senza installare niente.', 'en' => 'Free, nothing to install.', 'de' => 'Kostenlos, ohne Installation.'],
        'cta_bottone'  => ['it' => 'Gioca nel browser', 'en' => 'Play in your browser', 'de' => 'Im Browser spielen'],
        'non_trovato'  => ['it' => 'Pagina non trovata', 'en' => 'Page not found', 'de' => 'Seite nicht gefunden'],
        'non_trovato_t'=> ['it' => 'Questo articolo non esiste o è stato spostato.', 'en' => 'This article does not exist or has moved.', 'de' => 'Diesen Artikel gibt es nicht oder er wurde verschoben.'],
        'bozza'        => ['it' => 'Bozza: visibile solo a chi ha fatto l’accesso.', 'en' => 'Draft: visible only when signed in.', 'de' => 'Entwurf: nur angemeldet sichtbar.'],
        'pagina'       => ['it' => 'Pagina', 'en' => 'Page', 'de' => 'Seite'],
        'precedente'   => ['it' => 'Più recenti', 'en' => 'Newer', 'de' => 'Neuere'],
        'successiva'   => ['it' => 'Meno recenti', 'en' => 'Older', 'de' => 'Ältere'],
    ];
    return $t[$chiave][$lingua] ?? $t[$chiave]['it'] ?? $chiave;
}

function data_leggibile(?string $data, string $lingua): string
{
    if (!$data) {
        return '';
    }
    $ts = strtotime($data);
    if ($ts === false) {
        return '';
    }
    $mesi = [
        'it' => ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'],
        'en' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        'de' => ['Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],
    ];
    $g = (int)date('j', $ts);
    $m = $mesi[$lingua][(int)date('n', $ts) - 1] ?? '';
    $a = date('Y', $ts);
    return match ($lingua) {
        'en' => "$g $m $a",
        'de' => "$g. $m $a",
        default => "$g $m $a",
    };
}

/** Intestazioni di sicurezza comuni alle pagine PHP. */
function intestazioni_sicurezza(bool $riservata = false): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    if ($riservata) {
        header('Cache-Control: no-store, private');
        header('X-Robots-Tag: noindex, nofollow');
    }
}

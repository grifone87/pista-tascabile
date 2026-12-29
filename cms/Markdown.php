<?php
declare(strict_types=1);

/**
 * Markdown ridotto per il corpo degli articoli.
 * Tutto il testo viene prima reso innocuo (niente HTML libero), poi formattato:
 * titoli ## e ###, paragrafi, elenchi, citazioni, tabelle (righe | a | b |), grassetto, corsivo, link e immagini.
 */
final class Markdown
{
    /** Domande e risposte della sezione "## Domande frequenti" (### domanda, poi la risposta), per i dati strutturati. */
    public static function domande(string $testo): array
    {
        if (!preg_match('/^##\s+(?:Domande frequenti|Frequently asked questions|Häufige Fragen)\s*$(.*?)(?=^##\s|\z)/msu', str_replace("\r", '', $testo), $m)) {
            return [];
        }
        $d = [];
        foreach (array_slice(preg_split('/^###\s+/m', $m[1]), 1) as $pezzo) {
            [$domanda, $risposta] = explode("\n", $pezzo, 2) + [1 => ''];
            $risposta = trim((string)preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(self::html($risposta)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($risposta !== '') {
                $d[trim($domanda)] = $risposta;
            }
        }
        return $d;
    }

    public static function html(string $testo): string
    {
        $righe = preg_split('/\R/', str_replace("\t", '    ', trim($testo)));
        $fuori = [];
        $par = [];
        $lista = null;
        $cit = [];
        $tab = [];
        $chiudi = function () use (&$fuori, &$par, &$lista, &$cit, &$tab) {
            if ($tab) {
                $h = '<div class="tabella"><table>';
                foreach ($tab as $i => $celle) {
                    $t = $i === 0 ? 'th' : 'td';
                    $h .= ($i === 0 ? '<thead>' : ($i === 1 ? '<tbody>' : '')) . '<tr>'
                        . implode('', array_map(fn($c) => "<$t>" . self::inline($c) . "</$t>", $celle)) . '</tr>'
                        . ($i === 0 ? '</thead>' : '');
                }
                $fuori[] = $h . (count($tab) > 1 ? '</tbody>' : '') . '</table></div>';
                $tab = [];
            }
            if ($par) {
                $fuori[] = '<p>' . self::inline(implode(' ', $par)) . '</p>';
                $par = [];
            }
            if ($lista) {
                $fuori[] = "<{$lista['tipo']}>" . implode('', array_map(fn($v) => '<li>' . self::inline($v) . '</li>', $lista['voci'])) . "</{$lista['tipo']}>";
                $lista = null;
            }
            if ($cit) {
                $fuori[] = '<blockquote><p>' . self::inline(implode(' ', $cit)) . '</p></blockquote>';
                $cit = [];
            }
        };
        foreach ($righe as $r) {
            $s = trim($r);
            if ($s === '') {
                $chiudi();
            } elseif (preg_match('/^\|(.+)\|$/', $s, $m)) {
                if ($par || $lista || $cit) {
                    $chiudi();
                }
                if (!preg_match('/^[\s|:-]+$/', $m[1])) { // la riga |---|---| separa solo l'intestazione
                    $tab[] = array_map('trim', explode('|', $m[1]));
                }
            } elseif (preg_match('/^(#{2,4})\s+(.+)$/', $s, $m)) {
                $chiudi();
                $liv = strlen($m[1]);
                $id = self::ancora($m[2]);
                $fuori[] = "<h$liv id=\"$id\">" . self::inline($m[2]) . "</h$liv>";
            } elseif (preg_match('/^!\[([^\]]*)\]\(([^)\s]+)\)$/', $s, $m) && ($u = self::indirizzo($m[2])) !== null) {
                $chiudi();
                $fuori[] = '<figure><img src="' . e($u) . '"' . Pagine::misure($u) . ' alt="' . e($m[1]) . '" loading="lazy" decoding="async">'
                    . ($m[1] !== '' ? '<figcaption>' . e($m[1]) . '</figcaption>' : '') . '</figure>';
            } elseif (preg_match('/^[-*]\s+(.+)$/', $s, $m)) {
                if ($par || $cit || ($lista && $lista['tipo'] !== 'ul')) {
                    $chiudi();
                }
                $lista ??= ['tipo' => 'ul', 'voci' => []];
                $lista['voci'][] = $m[1];
            } elseif (preg_match('/^\d+[.)]\s+(.+)$/', $s, $m)) {
                if ($par || $cit || ($lista && $lista['tipo'] !== 'ol')) {
                    $chiudi();
                }
                $lista ??= ['tipo' => 'ol', 'voci' => []];
                $lista['voci'][] = $m[1];
            } elseif (preg_match('/^>\s?(.*)$/', $s, $m)) {
                if ($par || $lista) {
                    $chiudi();
                }
                $cit[] = $m[1];
            } else {
                if ($lista || $cit || $tab) {
                    $chiudi();
                }
                $par[] = $s;
            }
        }
        $chiudi();
        return implode("\n", $fuori);
    }

    public static function ancora(string $titolo): string
    {
        $s = strtolower(self::senzaAccenti(strip_tags($titolo)));
        return trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-') ?: 'sezione';
    }

    public static function senzaAccenti(string $s): string
    {
        $s = strtr($s, ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss', 'Ä' => 'Ae', 'Ö' => 'Oe', 'Ü' => 'Ue',
            'à' => 'a', 'á' => 'a', 'è' => 'e', 'é' => 'e', 'ì' => 'i', 'í' => 'i', 'ò' => 'o', 'ó' => 'o', 'ù' => 'u', 'ú' => 'u',
            'À' => 'A', 'È' => 'E', 'É' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U', '’' => ' ', "'" => ' ']);
        return preg_replace('/[^\x20-\x7e]/', '', $s);
    }

    public static function slug(string $s): string
    {
        $s = strtolower(self::senzaAccenti($s));
        return substr(trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-'), 0, 80);
    }

    public static function parole(string $testo): int
    {
        return count(preg_split('/\s+/u', trim(preg_replace('/[#*>\[\]()!_-]+/', ' ', $testo)), -1, PREG_SPLIT_NO_EMPTY));
    }

    /** Solo indirizzi del sito (che iniziano con /) oppure http/https. */
    private static function indirizzo(string $u): ?string
    {
        $u = trim($u);
        if (preg_match('#^(https?://|/(?!/)|\#)#i', $u) && !preg_match('/[\s"<>]/', $u)) {
            return $u;
        }
        return null;
    }

    private static function inline(string $s): string
    {
        $s = e($s);
        $s = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) {
            $u = self::indirizzo(html_entity_decode($m[2], ENT_QUOTES, 'UTF-8'));
            if ($u === null) {
                return $m[1];
            }
            $est = preg_match('#^https?://#i', $u) && !str_starts_with($u, cfg('url') . '/');
            return '<a href="' . e($u) . '"' . ($est ? ' rel="noopener nofollow" target="_blank"' : '') . '>' . $m[1] . '</a>';
        }, $s);
        $s = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $s);
        $s = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/s', '<em>$1</em>', $s);
        return $s;
    }
}

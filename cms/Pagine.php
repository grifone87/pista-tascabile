<?php
declare(strict_types=1);

/** HTML delle pagine pubbliche degli articoli, con la stessa testata e lo stesso piede del sito. */
final class Pagine
{
    private const LOCALE = ['it' => 'it_IT', 'en' => 'en_US', 'de' => 'de_DE'];

    /**
     * @param array<string,string> $alternative lingua => indirizzo assoluto della stessa pagina
     */
    public static function testa(string $lg, string $titolo, string $descr, string $canonico, array $alternative,
                                  string $immagine, string $tipo, string $extra = '', bool $indicizza = true): string
    {
        $v = e(cfg('versione'));
        $alt = '';
        if ($indicizza) {
            foreach ($alternative as $l => $u) {
                $alt .= "\n  <link rel=\"alternate\" hreflang=\"$l\" href=\"" . e($u) . '">';
            }
            if (isset($alternative['en'])) {
                $alt .= "\n  <link rel=\"alternate\" hreflang=\"x-default\" href=\"" . e($alternative['en']) . '">';
            }
        }
        $img = e(cfg('url') . ($immagine !== '' ? $immagine : '/assets/img/og.jpg'));
        $nome = e(cfg('parti')[$lg]['nome'] ?? 'Italy Slot Car');
        return '<!DOCTYPE html>
<html lang="' . $lg . '">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>' . e($titolo) . '</title>
  <meta name="description" content="' . e($descr) . '">
  <meta name="theme-color" content="#0f1113">' . ($indicizza ? '
  <link rel="canonical" href="' . e($canonico) . '">' : '
  <meta name="robots" content="noindex, follow">') . $alt . '
  <meta property="og:type" content="' . $tipo . '">
  <meta property="og:site_name" content="' . $nome . '">
  <meta property="og:locale" content="' . self::LOCALE[$lg] . '">
  <meta property="og:url" content="' . e($canonico) . '">
  <meta property="og:title" content="' . e($titolo) . '">
  <meta property="og:description" content="' . e($descr) . '">
  <meta property="og:image" content="' . $img . '">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="' . e($titolo) . '">
  <meta name="twitter:description" content="' . e($descr) . '">
  <meta name="twitter:image" content="' . $img . '">
  <link rel="icon" href="/assets/logo.svg" type="image/svg+xml">
  <link rel="preload" href="/assets/fonts/barlow-condensed-latin-800-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/assets/css/sito.css?v=' . $v . '">
  <link rel="stylesheet" href="/assets/css/articoli.css?v=' . $v . '">
  <script>try{localStorage.setItem(\'lingua\',\'' . $lg . '\')}catch(e){}</script>' . $extra . '
</head>
<body id="top" class="pagina-testo">';
    }

    /** Testata del sito con i link delle lingue che portano alla stessa pagina tradotta. */
    public static function barra(string $lg, array $alternative): string
    {
        $h = (string)(cfg('parti')[$lg]['barra'] ?? '');
        foreach (cfg('lingue') as $l) {
            $h = str_replace('href="/' . $l . '/__PAGINA__"', 'href="' . e($alternative[$l] ?? url_articolo($l)) . '"', $h);
        }
        return $h;
    }

    public static function piede(string $lg): string
    {
        return (string)(cfg('parti')[$lg]['piede'] ?? '</body></html>');
    }

    public static function ld(array $d): string
    {
        return "\n  <script type=\"application/ld+json\">" . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';
    }

    private static function briciole(string $lg, ?string $titolo = null): array
    {
        $b = [[tx('home', $lg), cfg('url') . "/$lg/"], [tx('sezione', $lg), url_articolo($lg)]];
        if ($titolo !== null) {
            $b[] = [$titolo, null];
        }
        return $b;
    }

    private static function briciole_html(array $b): string
    {
        $h = '<nav class="briciole" aria-label="breadcrumb"><ol>';
        foreach ($b as [$nome, $u]) {
            $h .= '<li>' . ($u ? '<a href="' . e($u) . '">' . e($nome) . '</a>' : '<span aria-current="page">' . e($nome) . '</span>') . '</li>';
        }
        return $h . '</ol></nav>';
    }

    private static function briciole_ld(array $b, string $ultima): array
    {
        $el = [];
        foreach ($b as $i => [$nome, $u]) {
            $el[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $nome, 'item' => $u ?? $ultima];
        }
        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $el];
    }

    private static function invito(string $lg): string
    {
        return '<aside class="art-invito"><div><h2>' . e(tx('cta_titolo', $lg)) . '</h2><p>' . e(tx('cta_testo', $lg)) . '</p></div>'
            . '<a class="btn btn-grande" href="/gioca/">' . e(tx('cta_bottone', $lg)) . '</a></aside>';
    }

    private static function scheda(array $a): string
    {
        $lg = $a['lingua'];
        $u = e(url_articolo($lg, $a['slug']));
        $img = $a['immagine'] !== '' ? '<a class="scheda-img" href="' . $u . '" tabindex="-1" aria-hidden="true"><img src="' . e(self::piccola($a['immagine'])) . '" alt="" loading="lazy" decoding="async" width="800" height="450"></a>' : '';
        return '<article class="scheda-art">' . $img . '<div class="scheda-testo"><p class="scheda-data"><time datetime="' . e(substr((string)$a['pubblicato_il'], 0, 10)) . '">'
            . e(data_leggibile($a['pubblicato_il'], $lg)) . '</time></p><h2><a href="' . $u . '">' . e($a['titolo']) . '</a></h2><p>'
            . e($a['sommario'] !== '' ? $a['sommario'] : $a['descrizione']) . '</p></div></article>';
    }

    /** Se l'immagine e' una -1600.webp del sito, per le schede si usa la sorella -800. */
    private static function piccola(string $img): string
    {
        $p = preg_replace('/-1600\.webp$/', '-800.webp', $img);
        return is_file(CMS_RADICE . $p) ? $p : $img;
    }

    /** srcset per le immagini del sito che hanno anche le misure 800 e 1280. */
    public static function misure(string $img): string
    {
        $v = [];
        foreach ([800, 1280, 1600] as $l) {
            $p = preg_replace('/-1600\.webp$/', "-$l.webp", $img, 1, $n);
            if ($n !== 1 || !is_file(CMS_RADICE . $p)) {
                return '';
            }
            $v[] = e($p) . " {$l}w";
        }
        return ' srcset="' . implode(', ', $v) . '" sizes="(max-width: 860px) 100vw, 820px"';
    }

    public static function elenco(string $lg, ?Articoli $art, int $pagina = 1): string
    {
        $perPagina = 12;
        $tot = $art ? $art->contaPubblicati($lg) : 0;
        $pagine = max(1, (int)ceil($tot / $perPagina));
        $pagina = min($pagina, $pagine);
        $lista = $art ? $art->pubblicati($lg, $perPagina, ($pagina - 1) * $perPagina) : [];
        $alt = [];
        foreach (cfg('lingue') as $l) {
            $alt[$l] = url_articolo($l);
        }
        $canonico = url_articolo($lg) . ($pagina > 1 ? '?p=' . $pagina : '');
        $titolo = tx('sezione', $lg) . ($pagina > 1 ? ' · ' . tx('pagina', $lg) . ' ' . $pagina : '') . ' · ' . (cfg('parti')[$lg]['nome'] ?? '');
        $b = self::briciole($lg);
        $b[1][1] = null;
        $extra = self::ld(self::briciole_ld($b, url_articolo($lg)));
        if ($lista) {
            $extra .= self::ld(['@context' => 'https://schema.org', '@type' => 'Blog', 'name' => tx('sezione', $lg), 'url' => url_articolo($lg), 'inLanguage' => $lg,
                'blogPost' => array_map(fn($a) => ['@type' => 'BlogPosting', 'headline' => $a['titolo'], 'url' => url_articolo($lg, $a['slug']), 'datePublished' => date('c', strtotime($a['pubblicato_il']))], $lista)]);
        }
        // senza articoli la pagina non va nell'indice di Google
        $h = self::testa($lg, $titolo, tx('sezione_descr', $lg), $canonico, $pagina > 1 ? [] : $alt, '', 'website', $extra, $tot > 0);
        $h .= self::barra($lg, $alt);
        $h .= '<main class="contenitore testo art-elenco">' . self::briciole_html($b) . '<h1>' . e(tx('sezione', $lg)) . '</h1><p class="art-intro">' . e(tx('sezione_descr', $lg)) . '</p>';
        if (!$lista) {
            $h .= '<p class="art-vuoto">' . e(tx('vuoto', $lg)) . '</p>';
        } else {
            $h .= '<div class="griglia-art">' . implode('', array_map([self::class, 'scheda'], $lista)) . '</div>';
            if ($pagine > 1) {
                $h .= '<nav class="art-pagine">' . ($pagina > 1 ? '<a href="' . e(url_articolo($lg) . ($pagina > 2 ? '?p=' . ($pagina - 1) : '')) . '">← ' . e(tx('precedente', $lg)) . '</a>' : '<span></span>')
                    . '<span>' . e(tx('pagina', $lg)) . " $pagina / $pagine</span>"
                    . ($pagina < $pagine ? '<a href="' . e(url_articolo($lg) . '?p=' . ($pagina + 1)) . '">' . e(tx('successiva', $lg)) . ' →</a>' : '<span></span>') . '</nav>';
            }
        }
        return $h . self::invito($lg) . '</main>' . self::piede($lg);
    }

    /** @param bool $anteprima true dall'area riservata: bozza visibile, niente indice */
    public static function articolo(array $a, Articoli $art, bool $anteprima = false): string
    {
        $lg = $a['lingua'];
        $url = url_articolo($lg, $a['slug']);
        $alt = [];
        foreach ($art->traduzioni($a['gruppo']) as $l => $slug) {
            $alt[$l] = url_articolo($l, $slug);
        }
        $alt[$lg] = $url;
        $nome = cfg('parti')[$lg]['nome'] ?? 'Italy Slot Car';
        $titolo = ($a['titolo_seo'] !== '' ? $a['titolo_seo'] : $a['titolo']) . ' · ' . $nome;
        $descr = $a['descrizione'] !== '' ? $a['descrizione'] : mb_substr($a['sommario'], 0, 160);
        $pub = $a['pubblicato_il'] ?: $a['creato_il'];
        $parole = Markdown::parole($a['corpo']);
        $b = self::briciole($lg, $a['titolo']);
        $ld = ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $a['titolo'], 'description' => $descr, 'inLanguage' => $lg,
            'datePublished' => date('c', strtotime($pub)), 'dateModified' => date('c', strtotime($a['aggiornato_il'])), 'wordCount' => $parole,
            'mainEntityOfPage' => $url, 'image' => cfg('url') . ($a['immagine'] !== '' ? $a['immagine'] : '/assets/img/og.jpg'),
            'author' => ['@type' => 'Organization', 'name' => $nome, 'url' => cfg('url') . "/$lg/"],
            'publisher' => ['@type' => 'Organization', 'name' => $nome, 'logo' => ['@type' => 'ImageObject', 'url' => cfg('url') . '/assets/logo.svg']]];
        $extra = self::ld($ld) . self::ld(self::briciole_ld($b, $url));
        if ($domande = Markdown::domande($a['corpo'])) {
            $extra .= self::ld(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'inLanguage' => $lg, 'mainEntity' => array_map(
                fn($q, $r) => ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $r]], array_keys($domande), $domande)]);
        }
        $h = self::testa($lg, $titolo, $descr, $url, $alt, $a['immagine'], 'article', $extra
            . "\n  <meta property=\"article:published_time\" content=\"" . e(date('c', strtotime($pub))) . '">'
            . "\n  <meta property=\"article:modified_time\" content=\"" . e(date('c', strtotime($a['aggiornato_il']))) . '">', !$anteprima);
        $h .= self::barra($lg, $alt);
        $h .= '<main class="contenitore stretto testo art">' . ($anteprima && $a['stato'] !== 'pubblicato' ? '<p class="art-bozza">' . e(tx('bozza', $lg)) . '</p>' : '');
        $h .= self::briciole_html($b) . '<article><header><h1>' . e($a['titolo']) . '</h1>';
        $h .= '<p class="art-meta"><time datetime="' . e(substr($pub, 0, 10)) . '">' . e(tx('pubblicato', $lg) . ' ' . data_leggibile($pub, $lg)) . '</time>';
        if (substr($a['aggiornato_il'], 0, 10) > substr($pub, 0, 10)) {
            $h .= ' · <time datetime="' . e(substr($a['aggiornato_il'], 0, 10)) . '">' . e(tx('aggiornato', $lg) . ' ' . data_leggibile($a['aggiornato_il'], $lg)) . '</time>';
        }
        $h .= ' · ' . max(1, (int)round($parole / 200)) . ' ' . e(tx('minuti', $lg)) . '</p>';
        if ($a['sommario'] !== '') {
            $h .= '<p class="art-sommario">' . e($a['sommario']) . '</p>';
        }
        $h .= '</header>';
        if ($a['immagine'] !== '') {
            $h .= '<figure class="art-copertina"><img src="' . e($a['immagine']) . '"' . self::misure($a['immagine']) . ' alt="' . e($a['immagine_alt'] !== '' ? $a['immagine_alt'] : $a['titolo']) . '" width="1600" height="900" fetchpriority="high" decoding="async"></figure>';
        }
        $h .= '<div class="art-corpo">' . Markdown::html($a['corpo']) . '</div></article>' . self::invito($lg);
        $altri = $art->altri($lg, (int)$a['id']);
        if ($altri) {
            $h .= '<section class="art-altri"><h2>' . e(tx('altri', $lg)) . '</h2><div class="griglia-art">' . implode('', array_map([self::class, 'scheda'], $altri)) . '</div></section>';
        }
        $h .= '<p class="leggi"><a href="' . e(url_articolo($lg)) . '">← ' . e(tx('tutti', $lg)) . '</a></p></main>';
        if (!$anteprima) {
            // conta la lettura: una volta per visita, dopo 8 secondi con la pagina in vista, mai per chi usa l'area riservata
            $h .= '<script>(function(){var k="letto' . (int)$a['id'] . '";try{if(sessionStorage.getItem(k)||localStorage.getItem("pt_redazione"))return;}catch(e){return;}'
                . 'setTimeout(function(){if(document.visibilityState!=="visible")return;try{sessionStorage.setItem(k,"1");}catch(e){}'
                . 'fetch(location.pathname,{method:"POST",headers:{"X-Lettura":"1"},keepalive:true});},8000);})();</script>';
        }
        return $h . self::piede($lg);
    }

    public static function nonTrovato(string $lg): string
    {
        $alt = [];
        foreach (cfg('lingue') as $l) {
            $alt[$l] = url_articolo($l);
        }
        return self::testa($lg, tx('non_trovato', $lg), tx('non_trovato_t', $lg), url_articolo($lg), [], '', 'website', '', false)
            . self::barra($lg, $alt) . '<main class="contenitore stretto testo art"><h1>' . e(tx('non_trovato', $lg)) . '</h1><p>' . e(tx('non_trovato_t', $lg))
            . '</p><p class="leggi"><a href="' . e(url_articolo($lg)) . '">← ' . e(tx('tutti', $lg)) . '</a></p></main>' . self::piede($lg);
    }
}

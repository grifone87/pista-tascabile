<?php
declare(strict_types=1);
/** Mappa del sito degli articoli (quella delle pagine fisse e' sitemap.xml). */
require __DIR__ . '/cms/avvio.php';
header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
$art = articoli();
if ($art !== null && $art->pronto()) {
    $righe = $art->perSitemap();
    $gruppi = [];
    $ultimo = [];
    foreach ($righe as $r) {
        $gruppi[$r['gruppo']][$r['lingua']] = $r['slug'];
        $ultimo[$r['lingua']] = max($ultimo[$r['lingua']] ?? '', $r['aggiornato_il']);
    }
    foreach ($ultimo as $lg => $quando) {
        echo '<url><loc>' . e(url_articolo($lg)) . '</loc><lastmod>' . date('Y-m-d', strtotime($quando)) . "</lastmod></url>\n";
    }
    foreach ($righe as $r) {
        echo '<url><loc>' . e(url_articolo($r['lingua'], $r['slug'])) . '</loc><lastmod>' . date('Y-m-d', strtotime($r['aggiornato_il'])) . '</lastmod>';
        if (count($gruppi[$r['gruppo']]) > 1) {
            foreach ($gruppi[$r['gruppo']] as $l => $slug) {
                echo '<xhtml:link rel="alternate" hreflang="' . $l . '" href="' . e(url_articolo($l, $slug)) . '"/>';
            }
        }
        echo "</url>\n";
    }
}
echo "</urlset>\n";

<?php
declare(strict_types=1);

/** Lettura e scrittura degli articoli. */
final class Articoli
{
    public const CAMPI = ['gruppo', 'lingua', 'slug', 'titolo', 'titolo_seo', 'descrizione', 'sommario', 'corpo',
        'immagine', 'immagine_alt', 'parola_chiave', 'stato', 'pubblicato_il'];

    public function __construct(private Database $db)
    {
    }

    public function pronto(): bool
    {
        return $this->db->tabellaEsiste('articoli');
    }

    public function perSlug(string $lingua, string $slug, bool $ancheBozze = false): ?array
    {
        $sql = 'SELECT * FROM articoli WHERE lingua = :l AND slug = :s' . ($ancheBozze ? '' : " AND stato = 'pubblicato' AND pubblicato_il <= :ora");
        $p = ['l' => $lingua, 's' => $slug] + ($ancheBozze ? [] : ['ora' => date('Y-m-d H:i:s')]);
        $a = $this->db->riga($sql, $p);
        // articolo programmato: per lettori e motori la data di modifica non puo' venire prima dell'uscita
        if ($a !== null && $a['pubblicato_il'] !== null && $a['aggiornato_il'] < $a['pubblicato_il']) {
            $a['aggiornato_il'] = $a['pubblicato_il'];
        }
        return $a;
    }

    public function perId(int $id): ?array
    {
        return $this->db->riga('SELECT * FROM articoli WHERE id = :id', ['id' => $id]);
    }

    /** Articoli pubblicati di una lingua, dal piu' recente. */
    public function pubblicati(string $lingua, int $quanti = 12, int $da = 0): array
    {
        return $this->db->righe(
            "SELECT id, gruppo, lingua, slug, titolo, sommario, descrizione, immagine, immagine_alt, pubblicato_il, aggiornato_il
             FROM articoli WHERE lingua = :l AND stato = 'pubblicato' AND pubblicato_il <= :ora
             ORDER BY pubblicato_il DESC, id DESC LIMIT " . (int)$quanti . ' OFFSET ' . (int)$da,
            ['l' => $lingua, 'ora' => date('Y-m-d H:i:s')]
        );
    }

    public function contaPubblicati(string $lingua): int
    {
        return (int)$this->db->valore("SELECT COUNT(*) FROM articoli WHERE lingua = :l AND stato = 'pubblicato' AND pubblicato_il <= :ora",
            ['l' => $lingua, 'ora' => date('Y-m-d H:i:s')]);
    }

    /** Traduzioni pubblicate dello stesso articolo: lingua => slug. */
    public function traduzioni(string $gruppo): array
    {
        $f = [];
        foreach ($this->db->righe("SELECT lingua, slug FROM articoli WHERE gruppo = :g AND stato = 'pubblicato' AND pubblicato_il <= :ora",
            ['g' => $gruppo, 'ora' => date('Y-m-d H:i:s')]) as $r) {
            $f[$r['lingua']] = $r['slug'];
        }
        return $f;
    }

    public function altri(string $lingua, int $escluso, int $quanti = 3): array
    {
        return array_slice(array_values(array_filter($this->pubblicati($lingua, $quanti + 1), fn($a) => (int)$a['id'] !== $escluso)), 0, $quanti);
    }

    public function tutti(?string $lingua = null): array
    {
        return $this->db->righe('SELECT id, gruppo, lingua, slug, titolo, stato, pubblicato_il, aggiornato_il, viste FROM articoli'
            . ($lingua ? ' WHERE lingua = :l' : '') . ' ORDER BY aggiornato_il DESC, id DESC', $lingua ? ['l' => $lingua] : []);
    }

    public function perSitemap(): array
    {
        return $this->db->righe("SELECT gruppo, lingua, slug, GREATEST(aggiornato_il, pubblicato_il) AS aggiornato_il FROM articoli WHERE stato = 'pubblicato' AND pubblicato_il <= :ora ORDER BY pubblicato_il DESC",
            ['ora' => date('Y-m-d H:i:s')]);
    }

    /**
     * Controlla e ripulisce i dati di un articolo.
     * @return array{0: array, 1: string[]} dati puliti ed errori
     */
    public function prepara(array $d, ?int $id = null): array
    {
        $err = [];
        $p = [];
        foreach (self::CAMPI as $c) {
            $p[$c] = trim((string)($d[$c] ?? ''));
        }
        if (!in_array($p['lingua'], cfg('lingue'), true)) {
            $err[] = 'Lingua non valida.';
        }
        if ($p['titolo'] === '') {
            $err[] = 'Manca il titolo.';
        }
        $p['slug'] = Markdown::slug($p['slug'] !== '' ? $p['slug'] : $p['titolo']);
        if ($p['slug'] === '') {
            $err[] = 'Manca l’indirizzo (slug).';
        }
        $p['gruppo'] = Markdown::slug($p['gruppo'] !== '' ? $p['gruppo'] : $p['slug']);
        $p['stato'] = $p['stato'] === 'pubblicato' ? 'pubblicato' : 'bozza';
        if ($p['immagine'] !== '' && !preg_match('#^/assets/[A-Za-z0-9_./-]+\.(webp|jpg|jpeg|png|svg)$#', $p['immagine'])) {
            $err[] = 'L’immagine deve essere un file del sito, per esempio /assets/img/sestri-alto-1600.webp.';
        }
        foreach (['titolo' => 200, 'titolo_seo' => 200, 'descrizione' => 320, 'sommario' => 600, 'immagine_alt' => 255, 'parola_chiave' => 120] as $c => $max) {
            if (mb_strlen($p[$c]) > $max) {
                $err[] = "Il campo $c supera $max caratteri.";
            }
        }
        if (!$err) {
            $doppio = $this->db->valore('SELECT id FROM articoli WHERE lingua = :l AND slug = :s', ['l' => $p['lingua'], 's' => $p['slug']]);
            if ($doppio !== null && (int)$doppio !== (int)$id) {
                $err[] = 'Esiste già un articolo in questa lingua con lo stesso indirizzo.';
            }
        }
        $ts = $p['pubblicato_il'] !== '' ? strtotime($p['pubblicato_il']) : false;
        $p['pubblicato_il'] = $ts !== false ? date('Y-m-d H:i:s', $ts) : null;
        if ($p['stato'] === 'pubblicato' && $p['pubblicato_il'] === null) {
            $p['pubblicato_il'] = date('Y-m-d H:i:s');
        }
        return [$p, $err];
    }

    /** Crea o aggiorna. Ritorna l'id. I dati devono arrivare da prepara(). */
    public function salva(array $p, ?int $id = null): int
    {
        $ora = date('Y-m-d H:i:s');
        if ($id === null) {
            $col = array_merge(self::CAMPI, ['creato_il', 'aggiornato_il']);
            $p['creato_il'] = $p['aggiornato_il'] = $ora;
            $this->db->esegui('INSERT INTO articoli (' . implode(',', $col) . ') VALUES (:' . implode(',:', $col) . ')',
                array_intersect_key($p, array_flip($col)));
            return $this->db->ultimoId();
        }
        $p['aggiornato_il'] = $ora;
        $col = array_merge(self::CAMPI, ['aggiornato_il']);
        $this->db->esegui('UPDATE articoli SET ' . implode(',', array_map(fn($c) => "$c = :$c", $col)) . ' WHERE id = :id',
            array_intersect_key($p, array_flip($col)) + ['id' => $id]);
        return $id;
    }

    public function elimina(int $id): void
    {
        $this->db->esegui('DELETE FROM articoli WHERE id = :id', ['id' => $id]);
    }

    public function contaVista(int $id): void
    {
        try {
            $this->db->esegui('UPDATE articoli SET viste = viste + 1 WHERE id = :id', ['id' => $id]);
        } catch (Throwable) {
        }
    }
}

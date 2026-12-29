<?php
declare(strict_types=1);

/**
 * Porta il database allo stato del repository: applica le migration (cli/migrations/*.sql,
 * idempotenti) e i task non ancora eseguiti (cli/tasks/*.php, una volta sola ciascuno).
 * Lo usano cli/post-deploy.php (cron) e l'area riservata.
 *
 * Un task e' un file PHP che ritorna una funzione: function (Database $db, Articoli $articoli): string
 */
final class Aggiorna
{
    /** @return array{fatti: string[], errori: string[], in_attesa: string[]} */
    public static function esegui(Database $db, bool $prova = false): array
    {
        $fatti = [];
        $errori = [];
        $attesa = [];
        $radice = CMS_RADICE . '/cli';

        // 1. migration: sempre, sono idempotenti
        foreach (glob($radice . '/migrations/*.sql') ?: [] as $f) {
            $nome = 'migration/' . basename($f);
            if ($prova) {
                continue;
            }
            try {
                $sql = preg_replace('/^\s*--.*$/m', '', (string)file_get_contents($f));
                foreach (array_filter(array_map('trim', explode(";\n", $sql))) as $istr) {
                    $db->pdo()->exec(rtrim($istr, ';'));
                }
            } catch (Throwable $ex) {
                $errori[] = "$nome: " . $ex->getMessage();
            }
        }
        if (!$db->tabellaEsiste('deploy_tasks')) {
            if ($prova) {
                $attesa[] = 'tabelle da creare';
            }
            return ['fatti' => $fatti, 'errori' => $errori, 'in_attesa' => $attesa];
        }

        // 2. task: una volta sola, in ordine di nome
        $gia = array_column($db->righe("SELECT nome FROM deploy_tasks WHERE tipo = 'task'"), 'nome');
        $file = glob($radice . '/tasks/*.php') ?: [];
        sort($file);
        foreach ($file as $f) {
            $nome = basename($f, '.php');
            if (in_array($nome, $gia, true)) {
                continue;
            }
            if ($prova) {
                $attesa[] = $nome;
                continue;
            }
            try {
                $fn = require $f;
                if (!is_callable($fn)) {
                    throw new RuntimeException('il file non ritorna una funzione');
                }
                $esito = (string)$fn($db, new Articoli($db));
                $db->esegui("INSERT INTO deploy_tasks (nome, tipo, eseguito_il, esito) VALUES (:n, 'task', :q, :e)",
                    ['n' => $nome, 'q' => date('Y-m-d H:i:s'), 'e' => substr($esito, 0, 500)]);
                $fatti[] = "$nome: $esito";
            } catch (Throwable $ex) {
                // un task fallito non viene registrato: si riprova al prossimo giro
                $errori[] = "$nome: " . $ex->getMessage();
                break;
            }
        }
        if (!$prova) {
            Ping::usciti($db);
        }
        return ['fatti' => $fatti, 'errori' => $errori, 'in_attesa' => $attesa];
    }

    /**
     * Aiuto per i task che pubblicano articoli: crea l'articolo se manca, altrimenti lo aggiorna.
     * Ritorna una riga di esito. Avvisa i motori di ricerca se l'articolo e' pubblicato.
     */
    public static function articolo(Articoli $articoli, array $dati): string
    {
        $dati += ['stato' => 'pubblicato'];
        $esiste = $articoli->perSlug((string)($dati['lingua'] ?? ''), Markdown::slug((string)($dati['slug'] ?? $dati['titolo'] ?? '')), true);
        [$p, $err] = $articoli->prepara($dati, $esiste ? (int)$esiste['id'] : null);
        if ($err) {
            throw new RuntimeException(implode(' ', $err));
        }
        if ($esiste && $p['pubblicato_il'] === null) {
            $p['pubblicato_il'] = $esiste['pubblicato_il'];
        }
        $id = $articoli->salva($p, $esiste ? (int)$esiste['id'] : null);
        if ($p['stato'] === 'pubblicato' && $p['pubblicato_il'] <= date('Y-m-d H:i:s')) { // i programmati si avvisano all'uscita
            Ping::articolo($p);
        }
        return ($esiste ? 'aggiornato ' : 'creato ') . $p['lingua'] . '/' . $p['slug'] . " (#$id)";
    }
}

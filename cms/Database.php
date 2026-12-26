<?php
declare(strict_types=1);

/** Accesso al database con PDO. MySQL/MariaDB sul server, SQLite solo per le prove locali. */
final class Database
{
    private PDO $pdo;
    public readonly string $tipo;

    public function __construct(array $c)
    {
        $this->tipo = ($c['tipo'] ?? 'mysql') === 'sqlite' ? 'sqlite' : 'mysql';
        $opz = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        if ($this->tipo === 'sqlite') {
            $this->pdo = new PDO('sqlite:' . $c['nome'], null, null, $opz);
        } else {
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'] ?? 'localhost', (int)($c['porta'] ?? 3306), $c['nome']);
            $opz[PDO::ATTR_TIMEOUT] = 5;
            $this->pdo = new PDO($dsn, (string)($c['utente'] ?? ''), (string)($c['password'] ?? ''), $opz);
        }
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function esegui(string $sql, array $p = []): PDOStatement
    {
        $st = $this->pdo->prepare($sql);
        foreach ($p as $k => $v) {
            $st->bindValue(is_int($k) ? $k + 1 : ':' . ltrim((string)$k, ':'), $v, is_int($v) ? PDO::PARAM_INT : (is_null($v) ? PDO::PARAM_NULL : PDO::PARAM_STR));
        }
        $st->execute();
        return $st;
    }

    public function righe(string $sql, array $p = []): array
    {
        return $this->esegui($sql, $p)->fetchAll();
    }

    public function riga(string $sql, array $p = []): ?array
    {
        $r = $this->esegui($sql, $p)->fetch();
        return $r === false ? null : $r;
    }

    public function valore(string $sql, array $p = []): mixed
    {
        $r = $this->esegui($sql, $p)->fetchColumn();
        return $r === false ? null : $r;
    }

    public function ultimoId(): int
    {
        return (int)$this->pdo->lastInsertId();
    }

    public function tabellaEsiste(string $nome): bool
    {
        try {
            $this->pdo->query('SELECT 1 FROM `' . preg_replace('/[^a-z0-9_]/i', '', $nome) . '` LIMIT 1');
            return true;
        } catch (Throwable) {
            return false;
        }
    }
}

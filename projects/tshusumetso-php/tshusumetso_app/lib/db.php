<?php
// MySQL access through PDO. Every query uses bound parameters; table and column names never come from input.

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config('db');
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], (int) ($c['port'] ?? 3306), $c['name']);
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);
        $pdo->exec("SET time_zone = '+02:00'");
    }
    return $pdo;
}

function db_run(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function db_one(string $sql, array $params = []): ?array
{
    $row = db_run($sql, $params)->fetch();
    return $row === false ? null : $row;
}

function db_all(string $sql, array $params = []): array
{
    return db_run($sql, $params)->fetchAll();
}

function db_value(string $sql, array $params = []): mixed
{
    $value = db_run($sql, $params)->fetchColumn();
    return $value === false ? null : $value;
}

/** Insert a row. $table and the keys of $row are code constants, never user input. Returns the new id. */
function db_insert(string $table, array $row): int
{
    $cols = array_keys($row);
    $sql = sprintf(
        'INSERT INTO `%s` (%s) VALUES (%s)',
        $table,
        implode(', ', array_map(fn($c) => "`{$c}`", $cols)),
        implode(', ', array_fill(0, count($cols), '?'))
    );
    db_run($sql, array_map('db_prepare_value', array_values($row)));
    return (int) db()->lastInsertId();
}

/** Update the row with this id. $table and the keys of $changes are code constants. */
function db_update(string $table, int $id, array $changes): void
{
    if (!$changes) return;
    $sets = implode(', ', array_map(fn($c) => "`{$c}` = ?", array_keys($changes)));
    $params = array_map('db_prepare_value', array_values($changes));
    $params[] = $id;
    db_run("UPDATE `{$table}` SET {$sets} WHERE id = ?", $params);
}

/** Arrays are stored as JSON text; booleans as 0/1. */
function db_prepare_value(mixed $value): mixed
{
    if (is_array($value)) return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (is_bool($value)) return $value ? 1 : 0;
    return $value;
}

function json_list(?string $value): array
{
    if ($value === null || $value === '') return [];
    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : [];
}

function db_transaction(callable $work): mixed
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $result = $work();
        $pdo->commit();
        return $result;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

<?php
namespace Core;

class DB
{
    private static ?\PDO $conn = null;
    public static function conn(): \PDO
    {
        if (KillSwitch::active()) KillSwitch::renderLocked();
        if (self::$conn === null) {
            self::$conn = new \PDO(
    'mysql:host=' . env('DB_HOST', 'localhost') . ';dbname=' . env('DB_NAME', 'qr_menu_umkm') . ';charset=utf8mb4',
    env('DB_USER', 'root'),
    env('DB_PASS', ''),
    [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
     \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
     \PDO::ATTR_EMULATE_PREPARES => false]);
        }
        return self::$conn;
    }
    public static function select(string $sql, array $b = []): array
    { $st = self::conn()->prepare($sql); $st->execute($b); return $st->fetchAll(); }
    public static function first(string $sql, array $b = []): ?array
    { return self::select($sql, $b)[0] ?? null; }
    public static function statement(string $sql, array $b = []): void
    { $st = self::conn()->prepare($sql); $st->execute($b); }
    public static function lastId(): int { return (int)self::conn()->lastInsertId(); }
}
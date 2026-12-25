<?php
namespace Core;

abstract class Model
{
    protected static string $table = '';
    public static function find(int $id): ?array
    { return DB::first('SELECT * FROM ' . static::$table . ' WHERE id = ?', [$id]); }
    public static function firstWhere(string $col, $val): ?array
    { return DB::first('SELECT * FROM ' . static::$table . " WHERE $col = ? LIMIT 1", [$val]); }
    public static function allWhere(string $col, $val, string $order = ''): array
    { return DB::select('SELECT * FROM ' . static::$table . " WHERE $col = ?" . ($order ? " ORDER BY $order" : ''), [$val]); }
    public static function countWhere(string $col, $val): int
    { return (int)DB::first('SELECT COUNT(*) AS n FROM ' . static::$table . " WHERE $col = ?", [$val])['n']; }
    public static function create(array $d): int
    {
        DB::statement('INSERT INTO ' . static::$table . ' (' . implode(',', array_keys($d)) . ') VALUES ('
            . implode(',', array_fill(0, count($d), '?')) . ')', array_values($d));
        return DB::lastId();
    }
    public static function deleteWhere(string $col, $val): void
    { DB::statement('DELETE FROM ' . static::$table . " WHERE $col = ?", [$val]); }
}
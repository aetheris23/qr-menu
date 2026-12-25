<?php
namespace Core;

/** Penjaga kepemilikan data multi-tenant (anti-IDOR) */
class Tenant
{
    public static function id(): int { return Auth::id(); }

    public static function assertOwnsKaryawan(int $id): void
{
    if (DB::first('SELECT id FROM karyawan WHERE id = ? AND user_id = ? LIMIT 1', [$id, self::id()]) === null) {
        Security::strike('IDOR attempt: karyawan#' . $id);
        http_response_code(403); exit('🚫 Akses ditolak: data tersebut bukan milik akun ini.');
    }
}

    public static function owns(string $table, int $id): bool
    {
        if (!in_array($table, ['menu', 'kategori', 'langganan'], true)) return false;
        return DB::first("SELECT id FROM $table WHERE id = ? AND user_id = ? LIMIT 1", [$id, self::id()]) !== null;
    }

    /** Paksa: jika baris bukan milik akun ini → 403 + catat serangan */
    public static function assertOwns(string $table, int $id): void
    {
        if (!self::owns($table, $id)) {
            Security::strike('IDOR attempt: ' . $table . '#' . $id);
            http_response_code(403);
            exit('🚫 Akses ditolak: data tersebut bukan milik akun ini.');
        }
    }
}
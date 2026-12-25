<?php
namespace Core;

use App\Models\Karyawan; use App\Models\User;

class Auth
{
    private static ?array $cache = null;
    public static function check(): bool { return !empty($_SESSION['user_id']); }
    public static function id(): int { return (int)($_SESSION['user_id'] ?? 0); }   // = ID TOKO (pemilik maupun kasir)
    public static function role(): string { return $_SESSION['role'] ?? 'pemilik'; }
    public static function isKasir(): bool { return self::role() === 'kasir'; }
    public static function karyawan(): ?array
    { return self::isKasir() ? Karyawan::find((int)($_SESSION['karyawan_id'] ?? 0)) : null; }

    public static function login(int $id, string $role = 'pemilik', int $karyawanId = 0): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['role'] = $role;
        if ($karyawanId) $_SESSION['karyawan_id'] = $karyawanId;
        self::$cache = null;
    }
    public static function logout(): void { session_destroy(); }
    public static function user(): ?array
    { if (self::$cache === null) self::$cache = User::find(self::id()); return self::$cache; }
}
<?php
namespace Core;

/** Pemutus darurat: begitu aktif, SELURUH aplikasi berhenti & DB tidak bisa dihubungi */
class KillSwitch
{
    private static function dir(): string { return __DIR__ . '/../storage'; }
    private static function file(): string { return self::dir() . '/secure.lock'; }

    public static function active(): bool { return is_file(self::file()); }

    public static function engage(string $reason): void
    {
        if (!is_dir(self::dir())) mkdir(self::dir(), 0775, true);
        file_put_contents(self::file(), date('c') . ' | ' . $reason . ' | IP ' . ($_SERVER['REMOTE_ADDR'] ?? '-'));
        self::log('KILL SWITCH ENGAGED: ' . $reason);
    }

    public static function release(): void
    {
        if (is_file(self::file())) unlink(self::file());
        self::log('Kill switch RELEASED — sistem online kembali');
    }

    public static function log(string $msg): void
    {
        if (!is_dir(self::dir())) mkdir(self::dir(), 0775, true);
        file_put_contents(self::dir() . '/security.log',
            date('c') . ' | ' . $msg . ' | IP ' . ($_SERVER['REMOTE_ADDR'] ?? '-') . PHP_EOL, FILE_APPEND);
    }

    public static function renderLocked(): void
    {
        http_response_code(503);
        $v = __DIR__ . '/../resources/views/errors/locked.php';
        if (is_file($v)) include $v; else exit('SISTEM DIKUNCI DARURAT — akses database diputus.');
        exit;
    }
}
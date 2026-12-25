<?php
namespace Core;

/** Sentinel: deteksi serangan & picu kill switch otomatis */
class Security
{
    /** Scan setiap request terhadap pola serangan umum */
    public static function scan(): void
    {
        if (strtoupper((string)env('SECURITY_AUTOLOCK', 'on')) !== 'ON') return;
        $raw = array_map('strval', array_merge($_GET, $_POST));
        $input = ($_SERVER['REQUEST_URI'] ?? '') . ' ' . implode(' ', $raw);
        $patterns = [
            '/union\s+select/i', '/(\bor\b|\band\b)\s+\d+\s*=\s*\d+/i', '/;\s*drop\s+table/i',
            '/xp_cmdshell/i', '/load_file\s*\(/i', '/into\s+outfile/i',
            '/<script/i', '/javascript:/i', '/\.\.\//',
        ];
        foreach ($patterns as $p) {
            if (preg_match($p, $input)) { self::strike('Pola serangan terdeteksi: ' . $p); return; }
        }
    }

    /** Catat pelanggaran; jika mencapai batas → KUNCI SISTEM */
    public static function strike(string $reason): void
    {
        $max = (int)env('SECURITY_STRIKES', 3);
        $n = self::hit('input');
        KillSwitch::log("STRIKE input {$n}/{$max}: {$reason}");
        if ($n >= $max) KillSwitch::engage('Auto-lock setelah ' . $n . ' strike: ' . $reason);
    }

    /** Dipanggil AuthController saat login gagal */
    public static function registerFailedLogin(): void
    {
        $max = (int)env('SECURITY_BRUTE', 5);
        $n = self::hit('login');
        KillSwitch::log("Login gagal #{$n}");
        if ($n >= $max) KillSwitch::engage('Brute-force login terdeteksi (' . $n . ' percobaan)');
    }

    public static function resetFailures(): void
    {
        $f = self::store(); $ip = $_SERVER['REMOTE_ADDR'] ?? '-';
        $data = is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
        unset($data[$ip]['login']);
        file_put_contents($f, json_encode($data));
    }

    /** Penghitung per-IP dengan jendela 10 menit */
    private static function hit(string $type): int
    {
        $f = self::store(); $ip = $_SERVER['REMOTE_ADDR'] ?? '-'; $now = time();
        $data = is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [];
        $e = $data[$ip][$type] ?? ['n' => 0, 't' => $now];
        if ($now - $e['t'] > 600) $e = ['n' => 0, 't' => $now];
        $e['n']++;
        $data[$ip][$type] = $e;
        if (!is_dir(dirname($f))) mkdir(dirname($f), 0775, true);
        file_put_contents($f, json_encode($data));
        return $e['n'];
    }
    private static function store(): string { return __DIR__ . '/../storage/strikes.json'; }
}
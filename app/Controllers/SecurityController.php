<?php
namespace App\Controllers;
use Core\Controller; use Core\KillSwitch;

class SecurityController extends Controller
{
    /** URL panik pemilik: /panic?token=RAHASIA&mode=on|off — tetap bisa diakses saat terkunci */
    public function panic(): void
    {
        $secret = (string)env('KILL_SECRET', '');
        $token  = (string)($_GET['token'] ?? '');
        if ($secret === '' || !hash_equals($secret, $token)) { http_response_code(403); exit('Token salah.'); }

        if (($_GET['mode'] ?? 'on') === 'off') {
            KillSwitch::release();
            exit('✅ Kill switch OFF — aplikasi terhubung kembali ke database.');
        }
        KillSwitch::engage('Panic manual via URL oleh pemilik');
        KillSwitch::renderLocked();
    }

    /** Tombol darurat dari dashboard */
    public function lock(): void
    {
        KillSwitch::engage('Kunci manual dari dashboard');
        KillSwitch::renderLocked();
    }
}
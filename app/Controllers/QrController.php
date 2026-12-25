<?php
namespace App\Controllers;
use Core\Auth; use Core\Controller;

class QrController extends Controller
{
    public function index(): void
    {
        $user = Auth::user();
        $size = (int)($_GET['size'] ?? 600);
        if (!in_array($size, [300, 600, 1000])) $size = 600;
        $this->view('qr', ['judul' => 'QR Code Menu', 'user' => $user,
            'publikUrl' => public_url($user['slug']), 'size' => $size], 'layouts/app');
    }

    public function download(): void
    {
        $user = Auth::user();
        if (!hash_equals($_SESSION['csrf'] ?? '', $_GET['csrf'] ?? '')) { http_response_code(403); exit('Token tidak valid.'); }
        $size = max(200, min(1500, (int)($_GET['size'] ?? 600)));
        $img = @file_get_contents(qr_api_url(public_url($user['slug']), $size));
        if ($img === false) { http_response_code(502); exit('Gagal membuat QR (server butuh internet).'); }
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="qr-' . $user['slug'] . '-' . $size . '.png"');
        echo $img;
    }
}
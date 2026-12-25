<?php
namespace App\Controllers;
use App\Models\Menu; use App\Models\User; use Core\Controller;

class PublicController extends Controller
{
    public function menu(): void
    {
        $toko = User::findBySlug(trim($_GET['slug'] ?? ''));
        if (!$toko) { http_response_code(404); $this->view('errors/404', ['judul' => 'Tidak Ditemukan']); return; }
        if (!akses_aktif($toko)) { $this->view('public/inactive', ['toko' => $toko]); return; }

        $grup = [];
        foreach (Menu::tersedia((int)$toko['id']) as $r) {
            $grup[$r['kid']]['nama'] = $r['kategori'];
            $grup[$r['kid']]['items'][] = $r;
        }
        $this->view('public/menu', ['toko' => $toko, 'grup' => $grup, 'wa' => wa_link($toko['no_hp'])]);
    }
}
<?php
namespace App\Controllers;
use App\Models\Kategori; use App\Models\Menu; use Core\Auth; use Core\Controller; use Core\DB;

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = Auth::user(); $uid = (int)$user['id'];
        $perKat = DB::select('SELECT k.nama, COUNT(m.id) AS jml FROM kategori k
                              LEFT JOIN menu m ON m.kategori_id = k.id AND m.user_id = ?
                              WHERE k.user_id = ? GROUP BY k.id, k.nama ORDER BY jml DESC LIMIT 6', [$uid, $uid]);
        $langAktif = langganan_user($uid);
        $sisa = sisa_hari($user);
        $jam = (int)date('G');

        $this->view('dashboard', [
            'judul' => 'Dashboard', 'user' => $user,
            'jmlMenu' => Menu::countWhere('user_id', $uid),
            'jmlKat' => Kategori::countWhere('user_id', $uid),
            'jmlTersedia' => (int)DB::first('SELECT COUNT(*) AS n FROM menu WHERE user_id = ? AND tersedia = 1', [$uid])['n'],
            'terbaru' => DB::select('SELECT m.*, k.nama AS kategori FROM menu m JOIN kategori k ON k.id = m.kategori_id
                                     WHERE m.user_id = ? ORDER BY m.id DESC LIMIT 5', [$uid]),
            'chartLabels' => array_column($perKat, 'nama'),
            'chartData' => array_map('intval', array_column($perKat, 'jml')),
            'aktif' => akses_aktif($user), 'langAktif' => $langAktif, 'sisa' => $sisa,
            'persen' => min(100, round($sisa / ($langAktif ? 30 : TRIAL_DAYS) * 100)),
            'publikUrl' => public_url($user['slug']),
            'salam' => $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam')),
            'depan' => explode(' ', $user['nama'])[0],
        ], 'layouts/app');
    }
}
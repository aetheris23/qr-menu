<?php
namespace App\Controllers;
use App\Models\User; use Core\Auth; use Core\Controller;

class PengaturanController extends Controller
{
    public function index(): void
    { $this->view('pengaturan', ['judul' => 'Pengaturan', 'user' => Auth::user()], 'layouts/app'); }

    public function update(): void
    {
        $user = Auth::user();
        $nama = trim($_POST['nama_toko'] ?? ''); $jenis = $_POST['jenis_usaha'] ?? 'warung';
        if ($nama === '' || !in_array($jenis, ['warung', 'kafe', 'restoran'])) {
            flash('error', 'Data tidak valid.'); redirect('pengaturan');
        }
        $up = upload_image('logo', UPLOAD_PATH . '/logo', 512);
        if (isset($up['error'])) { flash('error', $up['error']); redirect('pengaturan'); }
        $logo = $up['name'] ?? $user['logo'];
        User::update ?? null; // (tidak dipakai)
        \Core\DB::statement('UPDATE users SET nama_toko=?, jenis_usaha=?, no_hp=?, alamat=?, logo=? WHERE id=?',
            [$nama, $jenis, trim($_POST['no_hp'] ?? ''), trim($_POST['alamat'] ?? ''), $logo, (int)$user['id']]);
        if (!empty($up['name']) && $user['logo'] && is_file(UPLOAD_PATH . '/logo/' . $user['logo']))
            unlink(UPLOAD_PATH . '/logo/' . $user['logo']);
        flash('success', 'Profil usaha disimpan.'); redirect('pengaturan');
    }
}
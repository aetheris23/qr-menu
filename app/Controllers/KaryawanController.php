<?php
namespace App\Controllers;
use App\Models\Karyawan; use Core\Auth; use Core\Controller; use Core\DB;

class KaryawanController extends Controller
{
    public function index(): void
    {
        $this->view('karyawan/index', ['judul' => 'Akun Kasir', 'user' => Auth::user(),
            'daftar' => Karyawan::milikToko(Auth::id())], 'layouts/app');
    }

    public function store(): void
    {
        $toko = Auth::id();
        $aksi = $_POST['aksi'] ?? '';

        if ($aksi === 'simpan') {
            $nama = trim($_POST['nama'] ?? '');
            $username = strtolower(trim($_POST['username'] ?? ''));
            $password = $_POST['password'] ?? '';
            if ($nama === '' || $username === '' || strlen($password) < 6) {
                flash('error', 'Nama & username wajib diisi, password minimal 6 karakter.'); redirect('karyawan');
            }
            if ($aksi === 'reset') {
    $id   = (int)$_POST['id'];
    $pass = $_POST['password'] ?? '';
    if (strlen($pass) < 6) { flash('error', 'Password baru minimal 6 karakter.'); redirect('karyawan'); }
    \Core\Tenant::assertOwnsKaryawan($id);
    DB::statement('UPDATE karyawan SET password = ? WHERE id = ? AND user_id = ?',
        [password_hash($pass, PASSWORD_DEFAULT), $id, $toko]);
    flash('success', 'Password kasir diperbarui.');
    redirect('karyawan');
}
            if (Karyawan::findByUsername($username)) { flash('error', 'Username sudah dipakai.'); redirect('karyawan'); }
            Karyawan::create(['user_id' => $toko, 'nama' => $nama, 'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT), 'aktif' => 1]);
            flash('success', 'Akun kasir dibuat: ' . $username); redirect('karyawan');
        }

        if ($aksi === 'toggle') {
            $id = (int)$_POST['id'];
            \Core\Tenant::assertOwnsKaryawan($id);
            DB::statement('UPDATE karyawan SET aktif = 1 - aktif WHERE id = ? AND user_id = ?', [$id, $toko]);
            flash('success', 'Status kasir diubah.'); redirect('karyawan');
        }

        if ($aksi === 'hapus') {
            $id = (int)$_POST['id'];
            \Core\Tenant::assertOwnsKaryawan($id);
            DB::statement('DELETE FROM karyawan WHERE id = ? AND user_id = ?', [$id, $toko]);
            flash('success', 'Akun kasir dihapus.'); redirect('karyawan');
        }
        redirect('karyawan');
    }
}
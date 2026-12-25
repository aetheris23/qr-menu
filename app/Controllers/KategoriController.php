<?php
namespace App\Controllers;
use App\Models\Kategori; use Core\Auth; use Core\Controller; use Core\DB;

class KategoriController extends Controller
{
    public function index(): void
    {
        $user = Auth::user(); $uid = (int)$user['id'];
        $edit = !empty($_GET['edit'])
            ? DB::first('SELECT * FROM kategori WHERE id = ? AND user_id = ?', [(int)$_GET['edit'], $uid])
            : null;
        $this->view('kategori', ['judul' => 'Kategori Menu', 'user' => $user, 'edit' => $edit,
            'daftar' => Kategori::milikUser($uid)], 'layouts/app');
    }

    public function store(): void
    {
        $user = Auth::user(); $uid = (int)$user['id'];
        $aksi = $_POST['aksi'] ?? '';

        if ($aksi === 'simpan') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) \Core\Tenant::assertOwns('kategori', $id);
            $nama = trim($_POST['nama'] ?? ''); $urut = (int)($_POST['urut'] ?? 0);
            if ($nama === '') flash('error', 'Nama kategori wajib diisi.');
            elseif ($id > 0) {
                DB::statement('UPDATE kategori SET nama=?, urut=? WHERE id=? AND user_id=?', [$nama, $urut, $id, $uid]);
                flash('success', 'Kategori diperbarui.');
            } else {
                $limit = limit_kategori($user);
                if ($limit > 0 && Kategori::countWhere('user_id', $uid) >= $limit) {
                    flash('error', "Batas kategori paket Anda ({$limit}) tercapai."); redirect('kategori');
                }
                Kategori::create(['user_id' => $uid, 'nama' => $nama, 'urut' => $urut]);
                flash('success', 'Kategori ditambahkan.');
            }
            redirect('kategori');
        }

        if ($aksi === 'hapus') {
            $id = (int)($_POST['id'] ?? 0);
            \Core\Tenant::assertOwns('kategori', $id);
            if ((int)DB::first('SELECT COUNT(*) AS n FROM menu WHERE kategori_id = ? AND user_id = ?', [$id, $uid])['n'] > 0)
                flash('error', 'Kategori masih punya menu. Pindahkan/hapus menunya dulu.');
            else {
                DB::statement('DELETE FROM kategori WHERE id = ? AND user_id = ?', [$id, $uid]);
                flash('success', 'Kategori dihapus.');
            }
            redirect('kategori');
        }
        redirect('kategori');
    }
}
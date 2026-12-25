<?php
namespace App\Controllers;
use App\Models\Kategori; use App\Models\Menu; use Core\Auth; use Core\Controller; use Core\DB;

class MenuController extends Controller
{
    public function index(): void
    {
        $user = Auth::user(); $uid = (int)$user['id'];
        $aksiGet = $_GET['aksi'] ?? 'list';
        $editItem = null;
        if ($aksiGet === 'edit' && !empty($_GET['id'])) {
            $editItem = DB::first('SELECT * FROM menu WHERE id = ? AND user_id = ?', [(int)$_GET['id'], $uid]);
            if (!$editItem) { flash('error', 'Menu tidak ditemukan.'); redirect('menu'); }
        }
        $this->view('menu', [
            'judul' => 'Manajemen Menu', 'user' => $user, 'aksiGet' => $aksiGet, 'editItem' => $editItem,
            'daftarKategori' => Kategori::allWhere('user_id', $uid, 'urut, nama'),
            'menuList' => Menu::daftarLengkap($uid), 'limit' => limit_menu($user),
        ], 'layouts/app');
    }

    public function store(): void
    {
        $user = Auth::user(); $uid = (int)$user['id'];
        $aksi = $_POST['aksi'] ?? '';

        if ($aksi === 'simpan') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) \Core\Tenant::assertOwns('menu', $id);
            $nama = trim($_POST['nama'] ?? ''); $harga = (int)($_POST['harga'] ?? 0);
            $katId = (int)($_POST['kategori_id'] ?? 0); $desk = trim($_POST['deskripsi'] ?? '');
            $tersedia = isset($_POST['tersedia']) ? 1 : 0; $favorit = isset($_POST['favorit']) ? 1 : 0;
            $kembali = $id ? 'menu?aksi=edit&id=' . $id : 'menu?aksi=tambah';

            if ($nama === '') { flash('error', 'Nama menu wajib diisi.'); redirect($kembali); }
            if ($harga <= 0) { flash('error', 'Harga harus lebih dari 0.'); redirect($kembali); }
            if (!DB::first('SELECT id FROM kategori WHERE id = ? AND user_id = ?', [$katId, $uid])) {
                flash('error', 'Kategori tidak valid.'); redirect($kembali);
            }
            $up = upload_image('foto', UPLOAD_PATH . '/menu', 1024);
            if (isset($up['error'])) { flash('error', $up['error']); redirect($kembali); }
            $fotoBaru = $up['name'] ?? null;

            if ($id > 0) {
                $lama = DB::first('SELECT foto FROM menu WHERE id = ? AND user_id = ?', [$id, $uid]);
                if (!$lama) { flash('error', 'Menu tidak ditemukan.'); redirect('menu'); }
                DB::statement('UPDATE menu SET kategori_id=?, nama=?, harga=?, deskripsi=?, foto=?, tersedia=?, favorit=?
                               WHERE id=? AND user_id=?',
                    [$katId, $nama, $harga, $desk, $fotoBaru ?: $lama['foto'], $tersedia, $favorit, $id, $uid]);
                if ($fotoBaru && $lama['foto'] && is_file(UPLOAD_PATH . '/menu/' . $lama['foto']))
                    unlink(UPLOAD_PATH . '/menu/' . $lama['foto']);
                flash('success', 'Menu berhasil diperbarui.');
            } else {
                $limit = limit_menu($user);
                if ($limit > 0 && Menu::countWhere('user_id', $uid) >= $limit) {
                    flash('error', "Batas menu paket Anda ({$limit}) tercapai. Silakan upgrade."); redirect('menu');
                }
                Menu::create(['user_id' => $uid, 'kategori_id' => $katId, 'nama' => $nama, 'harga' => $harga,
                    'deskripsi' => $desk, 'foto' => $fotoBaru, 'tersedia' => $tersedia, 'favorit' => $favorit]);
                flash('success', 'Menu berhasil ditambahkan.');
            }
            redirect('menu');
        }

        if ($aksi === 'toggle') {
            \Core\Tenant::assertOwns('menu', (int)$_POST['id']);
            DB::statement('UPDATE menu SET tersedia = 1 - tersedia WHERE id = ? AND user_id = ?', [(int)$_POST['id'], $uid]);
            flash('success', 'Status ketersediaan diperbarui.'); redirect('menu');
        }

        if ($aksi === 'hapus') {
            \Core\Tenant::assertOwns('menu', (int)$_POST['id']);
            $m = DB::first('SELECT foto FROM menu WHERE id = ? AND user_id = ?', [(int)$_POST['id'], $uid]);
            if ($m) {
                DB::statement('DELETE FROM menu WHERE id = ? AND user_id = ?', [(int)$_POST['id'], $uid]);
                if ($m['foto'] && is_file(UPLOAD_PATH . '/menu/' . $m['foto'])) unlink(UPLOAD_PATH . '/menu/' . $m['foto']);
                flash('success', 'Menu berhasil dihapus.');
            } else flash('error', 'Menu tidak ditemukan.');
            redirect('menu');
        }
        redirect('menu');
    }
}
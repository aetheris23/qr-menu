<?php
namespace App\Controllers;
use App\Models\Menu; use App\Models\Transaksi; use Core\Auth; use Core\Controller; use Core\DB;

class KasirController extends Controller
{
    /** Halaman POS — data menu SELALU milik toko sesi ini */
    public function pos(): void
    {
        $toko = Auth::id();
        $menus = Menu::tersedia($toko);
        $kat = [];
        foreach ($menus as $m) $kat[$m['kid']] = $m['kategori'];
        $json = [];
        foreach ($menus as $m) $json[$m['id']] = ['nama' => $m['nama'], 'harga' => (int)$m['harga']];

        $this->view('kasir/pos', [
            'judul' => 'Kasir (POS)', 'user' => Auth::user(),
            'posMenu' => $menus, 'posKategori' => $kat, 'menuJson' => $json,
        ], 'layouts/app');
    }

    /** Simpan transaksi — harga dihitung ULANG di server (anti manipulasi) */
    public function store(): void
    {
        $toko = Auth::id();
        $items = json_decode($_POST['items'] ?? '[]', true) ?: [];
        $metode = in_array($_POST['metode'] ?? '', ['tunai', 'qris', 'debit'], true) ? $_POST['metode'] : 'tunai';
        $bayar = (int)($_POST['bayar'] ?? 0);

        $total = 0; $rows = [];
        foreach ($items as $it) {
            $id = (int)($it['id'] ?? 0); $qty = (int)($it['qty'] ?? 0);
            if ($qty <= 0) continue;
            $m = DB::first('SELECT * FROM menu WHERE id = ? AND user_id = ? AND tersedia = 1', [$id, $toko]);
            if (!$m) { flash('error', 'Menu tidak valid / bukan milik toko ini.'); redirect('kasir'); }
            $sub = (int)$m['harga'] * $qty;
            $total += $sub;
            $rows[] = [$m['id'], $m['nama'], (int)$m['harga'], $qty, $sub];
        }
        if (!$rows) { flash('error', 'Keranjang kosong.'); redirect('kasir'); }

        if ($metode === 'tunai') {
            if ($bayar < $total) { flash('error', 'Uang bayar kurang dari total.'); redirect('kasir'); }
        } else $bayar = $total;

        $kode = 'INV-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $tid = Transaksi::create([
            'user_id' => $toko,
            'karyawan_id' => Auth::isKasir() ? (int)($_SESSION['karyawan_id'] ?? 0) : null,
            'kode' => $kode, 'total' => $total, 'bayar' => $bayar,
            'kembalian' => max(0, $bayar - $total), 'metode' => $metode,
        ]);
        foreach ($rows as $r) {
            DB::statement('INSERT INTO transaksi_detail (transaksi_id, menu_id, nama_menu, harga, qty, subtotal) VALUES (?,?,?,?,?,?)',
                [$tid, $r[0], $r[1], $r[2], $r[3], $r[4]]);
        }
        flash('success', 'Transaksi ' . $kode . ' berhasil disimpan.');
        redirect('kasir/struk?id=' . $tid);
    }

    /** Struk — hanya bisa dibuka oleh toko pemilik transaksi */
    public function struk(): void
    {
        $toko = Auth::id();
        $tr = DB::first('SELECT t.*, k.nama AS kasir, u.nama_toko, u.alamat
                         FROM transaksi t JOIN users u ON u.id = t.user_id
                         LEFT JOIN karyawan k ON k.id = t.karyawan_id
                         WHERE t.id = ? AND t.user_id = ?', [(int)($_GET['id'] ?? 0), $toko]);
        if (!$tr) { flash('error', 'Struk tidak ditemukan untuk akun ini.'); redirect('kasir/riwayat'); }
        $details = DB::select('SELECT * FROM transaksi_detail WHERE transaksi_id = ?', [$tr['id']]);
        $this->view('kasir/struk', ['tr' => $tr, 'details' => $details]);
    }

    /** Riwayat — terisolasi per toko */
    public function riwayat(): void
    {
        $toko = Auth::id();
        $today = DB::first('SELECT COALESCE(SUM(total),0) AS t, COUNT(*) AS n FROM transaksi WHERE user_id = ? AND DATE(created_at) = ?', [$toko, date('Y-m-d')]);
        $list = DB::select('SELECT t.*, k.nama AS kasir FROM transaksi t LEFT JOIN karyawan k ON k.id = t.karyawan_id
                            WHERE t.user_id = ? ORDER BY t.id DESC LIMIT 50', [$toko]);
        $this->view('kasir/riwayat', ['judul' => 'Riwayat Transaksi', 'user' => Auth::user(),
            'today' => $today, 'list' => $list], 'layouts/app');
    }
}
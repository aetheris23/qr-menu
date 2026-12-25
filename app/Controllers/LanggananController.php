<?php
namespace App\Controllers;
use App\Models\Langganan; use App\Models\Paket; use Core\Auth; use Core\Controller;

class LanggananController extends Controller
{
    public function index(): void
    {
        $user = Auth::user(); $uid = (int)$user['id'];
        $terpilih = !empty($_SESSION['paket_dipilih']) ? Paket::find((int)$_SESSION['paket_dipilih']) : null;
        $this->view('langganan', [
            'judul' => 'Langganan', 'user' => $user, 'paketList' => Paket::semua(),
            'riwayat' => Langganan::riwayat($uid), 'langAktif' => langganan_user($uid),
            'trialAktif' => strtotime($user['trial_selesai']) >= strtotime(date('Y-m-d')),
            'terpilih' => $terpilih,
        ], 'layouts/app');
    }

    public function store(): void
    {
        $user = Auth::user(); $uid = (int)$user['id'];
        $aksi = $_POST['aksi'] ?? '';
        if ($aksi === 'pilih') { $_SESSION['paket_dipilih'] = (int)($_POST['paket_id'] ?? 0); redirect('langganan'); }
        if ($aksi === 'batal') { unset($_SESSION['paket_dipilih']); redirect('langganan'); }
        if ($aksi === 'konfirmasi' && !empty($_SESSION['paket_dipilih'])) {
            $paket = Paket::find((int)$_SESSION['paket_dipilih']);
            if ($paket) {
                $base = date('Y-m-d');
                $akt = langganan_user($uid);
                if ($akt && strtotime($akt['tanggal_selesai']) > strtotime($base)) $base = $akt['tanggal_selesai'];
                Langganan::create(['user_id' => $uid, 'paket_id' => $paket['id'],
                    'tanggal_mulai' => date('Y-m-d'), 'tanggal_selesai' => date('Y-m-d', strtotime($base . ' +30 days')),
                    'status' => 'aktif', 'metode' => 'Transfer Manual (Simulasi)']);
                unset($_SESSION['paket_dipilih']);
                flash('success', 'Paket ' . $paket['nama'] . ' aktif. Terima kasih!');
            }
            redirect('langganan');
        }
        redirect('langganan');
    }
}
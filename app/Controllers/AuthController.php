<?php
namespace App\Controllers;
use App\Models\User; use Core\Auth; use Core\Controller;

class AuthController extends Controller
{
    public function showLogin(): void
    { $this->view('auth/login', ['judul' => 'Masuk', 'error' => '', 'email' => '']); }

    public function showRegister(): void
    { $this->view('auth/register', ['judul' => 'Daftar', 'errors' => [],
        'old' => ['nama' => '', 'email' => '', 'nama_toko' => '', 'jenis_usaha' => 'warung']]); }

    public function login(): void
{
    $ident = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    // 1) coba pemilik
    $u = User::findByEmail($ident);
    if ($u && password_verify($pass, $u['password'])) {
        \Core\Security::resetFailures();
        Auth::login((int)$u['id'], 'pemilik');
        flash('success', 'Selamat datang kembali, ' . $u['nama_toko'] . '!');
        redirect('dashboard');
    }

    // 2) coba kasir
    $k = \App\Models\Karyawan::findByUsername($ident);
    if ($k && (int)$k['aktif'] === 1 && password_verify($pass, $k['password'])) {
        \Core\Security::resetFailures();
        Auth::login((int)$k['user_id'], 'kasir', (int)$k['id']);
        flash('success', 'Halo kasir ' . $k['nama'] . '! Selamat bertransaksi.');
        redirect('kasir');
    }

    \Core\Security::registerFailedLogin();
    $this->view('auth/login', ['judul' => 'Masuk', 'error' => 'Email/username atau password salah.', 'email' => $ident]);
}

    public function register(): void
    {
        $old = array_map('trim', $_POST);
        $errors = [];
        if (strlen($old['nama'] ?? '') < 3) $errors[] = 'Nama minimal 3 karakter.';
        if (!filter_var($old['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
        if (strlen($_POST['password'] ?? '') < 6) $errors[] = 'Password minimal 6 karakter.';
        if (($_POST['password'] ?? '') !== ($_POST['password2'] ?? '')) $errors[] = 'Konfirmasi password tidak sama.';
        if (strlen($old['nama_toko'] ?? '') < 2) $errors[] = 'Nama usaha wajib diisi.';
        if (!in_array($old['jenis_usaha'] ?? '', ['warung', 'kafe', 'restoran'])) $errors[] = 'Jenis usaha tidak valid.';
        if (User::findByEmail($old['email'] ?? '')) $errors[] = 'Email sudah terdaftar.';
        if ($errors) { $this->view('auth/register', ['judul' => 'Daftar', 'errors' => $errors, 'old' => $old]); return; }

        $base = slugify($old['nama_toko']); $slug = $base; $i = 2;
        while (User::findBySlug($slug)) $slug = $base . '-' . $i++;

        $id = User::create([
            'nama' => $old['nama'], 'email' => $old['email'],
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'nama_toko' => $old['nama_toko'], 'slug' => $slug, 'jenis_usaha' => $old['jenis_usaha'],
            'trial_selesai' => date('Y-m-d', strtotime('+' . TRIAL_DAYS . ' days')),
        ]);
        Auth::login($id);
        flash('success', 'Akun dibuat! Nikmati uji coba gratis ' . TRIAL_DAYS . ' hari.');
        redirect('dashboard');
    }

    public function logout(): void { Auth::logout(); redirect('login'); }
}
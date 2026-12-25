<?php
use Core\Auth;
$user = $user ?? Auth::user();
$isKasir = \Core\Auth::isKasir();
$karyawanRow = $isKasir ? \Core\Auth::karyawan() : null;
$langAktif  = langganan_user((int)$user['id']);
$trialAktif = strtotime($user['trial_selesai']) >= strtotime(date('Y-m-d'));
$halaman = '/' . trim($_SERVER['REQUEST_URI'], '/');
$links = $isKasir ? [
    'kasir'         => ['bi-cart3', 'Kasir (POS)'],
    'kasir/riwayat' => ['bi-receipt', 'Riwayat Transaksi'],
] : [
    'dashboard'     => ['bi-grid-1x2-fill', 'Dashboard'],
    'menu'          => ['bi-journal-text', 'Menu'],
    'kategori'      => ['bi-tags-fill', 'Kategori'],
    'kasir'         => ['bi-cart3', 'Kasir (POS)'],
    'kasir/riwayat' => ['bi-receipt', 'Riwayat Transaksi'],
    'karyawan'      => ['bi-people', 'Akun Kasir'],
    'qr'            => ['bi-qr-code-scan', 'QR Code'],
    'langganan'     => ['bi-credit-card-2-front-fill', 'Langganan'],
    'pengaturan'    => ['bi-sliders', 'Pengaturan'],
];
$current = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (BASE_PATH !== '' && str_starts_with($current, ltrim(BASE_PATH, '/')))
    $current = substr($current, strlen(ltrim(BASE_PATH, '/')));
$current = trim(str_replace('.php', '', $current), '/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Dashboard') ?> — <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>?v=<?= date('YmdHis') ?>" rel="stylesheet">
</head>
<body class="app-body">
<div class="sidebar-backdrop" onclick="setSidebar(false)"></div>
<div class="app-layout">
  <aside class="app-sidebar" style="background:#0b1220;">
    <div class="sidebar-brand"><span class="brand-logo">🍜</span><span class="brand-name">Menu<em>QR</em></span></div>
    <nav class="flex-grow-1">
      <div class="side-label">Menu Utama</div>
      <?php foreach ($links as $path => [$icon, $label]): ?>
        <a href="<?= url($path) ?>" class="side-link <?= $current === $path ? 'active' : '' ?>">
          <i class="bi <?= $icon ?>"></i><span><?= $label ?></span></a>
      <?php endforeach; ?>
      <div class="side-label">Lainnya</div>
      <a href="<?= e(public_url($user['slug'])) ?>" target="_blank" class="side-link"><i class="bi bi-phone"></i><span>Lihat Menu Saya</span></a>
      <a href="<?= url('logout') ?>" class="side-link side-link-danger"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></a>
    </nav>
    <div class="side-status">
      <?php if ($langAktif): ?>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="dot dot-success"></span><span class="small fw-semibold" style="color:#fff">Paket Aktif</span></div>
        <div class="small" style="color:#94a3b8"><?= e($langAktif['paket_nama']) ?> • s/d <?= hari_indo($langAktif['tanggal_selesai']) ?></div>
      <?php elseif ($trialAktif): ?>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="dot dot-warning"></span><span class="small fw-semibold" style="color:#fff">Uji Coba Gratis</span></div>
        <div class="small mb-2" style="color:#94a3b8">Sisa <?= sisa_hari($user) ?> hari lagi</div>
        <a href="<?= url('langganan') ?>" class="btn btn-sm btn-warning w-100 fw-semibold">Aktifkan Paket</a>
      <?php else: ?>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="dot dot-danger"></span><span class="small fw-semibold" style="color:#fff">Nonaktif</span></div>
        <div class="small mb-2" style="color:#94a3b8">Menu tidak terlihat pelanggan</div>
        <a href="<?= url('langganan') ?>" class="btn btn-sm btn-danger w-100 fw-semibold">Perpanjang</a>
      <?php endif; ?>
    </div>
  </aside>
  <script>
  function setSidebar(s){document.body.classList.toggle('sidebar-open', s===undefined?!document.body.classList.contains('sidebar-open'):s);}
  document.addEventListener('click',e=>{if(window.innerWidth<992&&e.target.closest('.side-link'))setSidebar(false);});
  </script>
  <div class="main-wrap">
    <header class="topbar">
      <button class="btn-icon d-lg-none" onclick="setSidebar()" aria-label="Menu"><i class="bi bi-list fs-5"></i></button>
      <div class="me-auto">
        <div class="topbar-title"><?= e($judul ?? 'Dashboard') ?></div>
        <div class="topbar-sub d-none d-sm-block"><?= ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][(int)date('w')] . ', ' . date('j M Y') ?></div>
      </div>
      <a href="<?= url('qr') ?>" class="btn-icon d-none d-sm-inline-flex" title="QR Code"><i class="bi bi-qr-code-scan"></i></a>
      <a href="<?= e(public_url($user['slug'])) ?>" target="_blank" class="btn-icon d-none d-sm-inline-flex" title="Menu publik"><i class="bi bi-box-arrow-up-right"></i></a>
      <div class="topbar-user">
  <div class="avatar-toko"><?= e(strtoupper(substr($isKasir ? ($karyawanRow['nama'] ?? 'K') : $user['nama_toko'], 0, 1))) ?></div>
  <div class="d-none d-md-block">
    <div class="fw-semibold small lh-1"><?= e($isKasir ? ($karyawanRow['nama'] ?? 'Kasir') : $user['nama_toko']) ?></div>
    <small class="text-muted" style="font-size:.7rem"><?= $isKasir ? '🧾 Kasir' : e(ucfirst($user['jenis_usaha'])) ?></small>
  </div>
</div>
    </header>
    <main class="content">
      <?php flash_render(); ?>
      <?= $content ?>
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
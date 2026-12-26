<?php use Core\Auth; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>MenuQR — QR Menu Digital untuk UMKM</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>?v=<?= date('YmdHis') ?>" rel="stylesheet"></head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background:rgba(15,23,42,.85);backdrop-filter:blur(8px)">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= url() ?>">🍜 Menu<span class="text-warning">QR</span></a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nv"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nv">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link" href="#cara">Cara Kerja</a></li>
        <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
        <li class="nav-item"><a class="nav-link" href="#harga">Harga</a></li>
      </ul>
      <?php if (Auth::check()): ?><a href="<?= url('dashboard') ?>" class="btn btn-warning btn-sm fw-semibold">Buka Dashboard</a>
      <?php else: ?><a href="<?= url('login') ?>" class="btn btn-outline-putih btn-sm me-2">Masuk</a>
      <a href="<?= url('register') ?>" class="btn btn-warning btn-sm fw-semibold">Coba Gratis</a><?php endif; ?>
    </div>
  </div>
</nav>
<header class="hero"><div class="container"><div class="row align-items-center g-5">
  <div class="col-lg-6">
    <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25)">🚀 Solusi menu digital untuk UMKM Indonesia</span>
    <h1 class="display-5 fw-bold">Menu Digital + QR Code untuk <span class="text-warning">Warung, Kafe & Restoran</span></h1>
    <p class="lead opacity-75">Pelanggan cukup <strong>scan QR</strong> di meja — tanpa cetak ulang setiap ganti menu.</p>
    <div class="d-flex gap-3 flex-wrap mt-4">
      <a href="<?= url('register') ?>" class="btn btn-warning btn-lg fw-semibold px-4"><i class="bi bi-rocket-takeoff me-2"></i>Mulai Gratis 7 Hari</a>
      <a href="#cara" class="btn btn-outline-putih btn-lg px-4">Cara Kerja</a></div>
    <div class="mt-4 small opacity-75">✅ Tanpa kartu kredit ✅ Mulai Rp15.000/bulan ✅ Batal kapan saja</div>
  </div>
  <div class="col-lg-6 d-none d-md-block"><div class="phone phone-sm"><div class="phone-screen">
    <div class="phone-header"><div class="fw-bold">Warung Bu Sari 🍛</div><small class="opacity-75">Scan • Pilih • Pesan</small></div>
    <div class="phone-item"><div class="thumb">🍛</div><div><h6>Nasi Goreng Spesial</h6><small>Rp15.000</small></div></div>
    <div class="phone-item"><div class="thumb">🍗</div><div><h6>Ayam Geprek + Nasi</h6><small>Rp18.000</small></div></div>
    <div class="phone-item"><div class="thumb">🧋</div><div><h6>Es Teh Manis</h6><small>Rp5.000</small></div></div>
  </div></div></div>
</div></div></header>
<section class="py-5" id="cara"><div class="container py-4">
  <h2 class="text-center fw-bold">3 Langkah Mudah</h2>
  <p class="text-center text-muted mb-5">Jika bisa pakai WhatsApp, Anda bisa pakai MenuQR.</p>
  <div class="row g-4">
    <div class="col-md-4"><div class="card p-4 h-100"><div class="d-flex gap-3"><div class="step-num">1</div><div><h5 class="fw-bold">Daftar</h5><p class="text-muted mb-0 small">Link menu unik dibuat otomatis.</p></div></div></div></div>
    <div class="col-md-4"><div class="card p-4 h-100"><div class="d-flex gap-3"><div class="step-num">2</div><div><h5 class="fw-bold">Susun Menu</h5><p class="text-muted mb-0 small">Foto, harga, kategori — bebas diubah.</p></div></div></div></div>
    <div class="col-md-4"><div class="card p-4 h-100"><div class="d-flex gap-3"><div class="step-num">3</div><div><h5 class="fw-bold">Cetak QR</h5><p class="text-muted mb-0 small">Tempel di meja, pelanggan scan!</p></div></div></div></div>
  </div></div></section>
<section class="py-5 bg-light" id="fitur"><div class="container py-4">
  <h2 class="text-center fw-bold">Fitur Lengkap</h2>
  <p class="text-center text-muted mb-5">Semua yang dibutuhkan untuk mendigitalkan menu.</p>
  <div class="row g-4">
    <div class="col-md-6 col-lg-3"><div class="card p-4 h-100"><div class="feature-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-pencil-square"></i></div><h5 class="fw-bold">CRUD Menu</h5><p class="text-muted mb-0 small">Tambah, edit, hapus, atur ketersediaan real-time.</p></div></div>
    <div class="col-md-6 col-lg-3"><div class="card p-4 h-100"><div class="feature-icon bg-success-subtle text-success mb-3"><i class="bi bi-qr-code"></i></div><h5 class="fw-bold">QR Generator</h5><p class="text-muted mb-0 small">Unduh & cetak dalam berbagai ukuran.</p></div></div>
    <div class="col-md-6 col-lg-3"><div class="card p-4 h-100"><div class="feature-icon bg-warning-subtle text-warning mb-3"><i class="bi bi-camera"></i></div><h5 class="fw-bold">Foto Produk</h5><p class="text-muted mb-0 small">Foto menggugah selera menaikkan pesanan.</p></div></div>
    <div class="col-md-6 col-lg-3"><div class="card p-4 h-100"><div class="feature-icon bg-danger-subtle text-danger mb-3"><i class="bi bi-tags"></i></div><h5 class="fw-bold">Kategori & Cari</h5><p class="text-muted mb-0 small">Pelanggan mudah menemukan menu.</p></div></div>
  </div></div></section>
<section class="py-5" id="harga"><div class="container py-4">
  <h2 class="text-center fw-bold">Harga Terjangkau</h2>
  <p class="text-center text-muted mb-5">Semua paket termasuk uji coba 7 hari.</p>
  <div class="row g-4 justify-content-center">
    <div class="col-md-6 col-lg-4"><div class="card price-card p-4 h-100"><h5 class="fw-bold">🏪 Warung</h5>
      <div class="my-3"><span class="display-6 fw-bold">Rp15rb</span><span class="text-muted">/bulan</span></div>
      <ul class="list-unstyled small"><li class="mb-2">✅ 20 menu • 5 kategori</li><li class="mb-2">✅ QR & foto produk</li></ul>
      <a href="<?= url('register') ?>" class="btn btn-outline-primary mt-auto">Pilih Warung</a></div></div>
    <div class="col-md-6 col-lg-4"><div class="card price-card price-popular p-4 h-100"><span class="ribbon">⭐ PALING LARIS</span>
      <h5 class="fw-bold">☕ Kafe</h5><div class="my-3"><span class="display-6 fw-bold">Rp30rb</span><span class="text-muted">/bulan</span></div>
      <ul class="list-unstyled small"><li class="mb-2">✅ 100 menu • 15 kategori</li><li class="mb-2">✅ Badge rekomendasi</li></ul>
      <a href="<?= url('register') ?>" class="btn btn-primary mt-auto">Pilih Kafe</a></div></div>
    <div class="col-md-6 col-lg-4"><div class="card price-card p-4 h-100"><h5 class="fw-bold">🍽️ Restoran</h5>
      <div class="my-3"><span class="display-6 fw-bold">Rp50rb</span><span class="text-muted">/bulan</span></div>
      <ul class="list-unstyled small"><li class="mb-2">✅ Menu & kategori tanpa batas</li><li class="mb-2">✅ Prioritas dukungan</li></ul>
      <a href="<?= url('register') ?>" class="btn btn-outline-primary mt-auto">Pilih Restoran</a></div></div>
  </div></div></section>
<section class="py-5 text-white" style="background:linear-gradient(135deg,#1e1b4b,#4f46e5)"><div class="container text-center py-4">
  <h2 class="fw-bold">Siap Mendigitalkan Menu Usaha Anda?</h2>
  <p class="opacity-75 mb-4">Pelanggan lebih suka menu digital yang cepat dan berfoto.</p>
  <a href="<?= url('register') ?>" class="btn btn-warning btn-lg fw-semibold px-5">Daftar Sekarang — Gratis 7 Hari</a>
</div></section>
<footer class="py-4 bg-dark text-center text-secondary small">© <?= date('Y') ?> MenuQR — QR Menu untuk UMKM</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
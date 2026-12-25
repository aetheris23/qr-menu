<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar — <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>?v=<?= date('YmdHis') ?>" rel="stylesheet"></head>
<body class="auth-page">
<div class="card auth-card"><div class="card-body p-4 p-md-5">
  <div class="text-center mb-4">
    <a href="<?= url() ?>" class="fs-3 fw-bold text-dark">🍜 Menu<span class="text-primary">QR</span></a>
    <p class="text-muted small mb-0">Uji coba gratis <?= TRIAL_DAYS ?> hari</p>
  </div>
  <?php if ($errors): ?><div class="alert alert-danger small"><ul class="mb-0 ps-3"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form method="post" action="">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Nama Pemilik</label><input type="text" name="nama" class="form-control" required value="<?= e($old['nama']) ?>"></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="<?= e($old['email']) ?>"></div>
    <div class="row">
      <div class="col-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
      <div class="col-6 mb-3"><label class="form-label">Ulangi</label><input type="password" name="password2" class="form-control" required></div>
    </div>
    <div class="mb-3"><label class="form-label">Nama Usaha</label><input type="text" name="nama_toko" class="form-control" required placeholder="cth: Warung Bu Sari" value="<?= e($old['nama_toko']) ?>"></div>
    <div class="mb-4"><label class="form-label">Jenis Usaha</label>
      <select name="jenis_usaha" class="form-select">
        <option value="warung" <?= $old['jenis_usaha']==='warung'?'selected':'' ?>>🏪 Warung</option>
        <option value="kafe" <?= $old['jenis_usaha']==='kafe'?'selected':'' ?>>☕ Kafe / Kedai</option>
        <option value="restoran" <?= $old['jenis_usaha']==='restoran'?'selected':'' ?>>🍽️ Restoran</option>
      </select></div>
    <button class="btn btn-primary w-100 fw-semibold"><i class="bi bi-rocket-takeoff me-1"></i>Daftar Sekarang</button>
  </form>
  <p class="text-center small text-muted mt-3 mb-0">Sudah punya akun? <a href="<?= url('login') ?>">Masuk</a></p>
</div></div></body></html>
<div class="row g-4">
  <div class="col-lg-4"><div class="card"><div class="card-body p-4">
    <h5 class="fw-bold mb-3">➕ Tambah Akun Kasir</h5>
    <form method="post" action="">
      <?= csrf_field() ?><input type="hidden" name="aksi" value="simpan">
      <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Username Login</label><input type="text" name="username" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password (min 6)</label><input type="password" name="password" class="form-control" required minlength="6"></div>
      <button class="btn btn-primary w-100"><i class="bi bi-person-plus me-1"></i>Buat Akun Kasir</button>
    </form>
  </div></div></div>
  <div class="col-lg-8"><div class="card"><div class="card-body p-4">
    <h5 class="fw-bold mb-3">Kasir Toko Ini (<?= count($daftar) ?>)</h5>
    <?php if (!$daftar): ?><p class="text-muted small">Belum ada akun kasir.</p>
    <?php else: ?>
    <div class="table-responsive"><table class="table table-hover align-middle">
      <thead class="table-light"><tr><th>Nama</th><th>Username</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody><?php foreach ($daftar as $k): ?>
        <tr><td class="fw-semibold"><?= e($k['nama']) ?></td><td><code><?= e($k['username']) ?></code></td>
          <td><?= $k['aktif'] ? '<span class="badge bg-success-subtle text-success">Aktif</span>' : '<span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>' ?></td>
          <td class="text-end">
            <form method="post" class="d-inline-flex align-items-center gap-1"><?= csrf_field() ?>
  <input type="hidden" name="aksi" value="reset">
  <input type="hidden" name="id" value="<?= $k['id'] ?>">
  <input type="password" name="password" class="form-control form-control-sm" style="width:110px" placeholder="Pass baru" required minlength="6">
  <button class="btn btn-sm btn-outline-warning" title="Reset password"><i class="bi bi-key"></i></button>
</form>
            <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="toggle"><input type="hidden" name="id" value="<?= $k['id'] ?>">
              <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-repeat"></i></button></form>
            <form method="post" class="d-inline" onsubmit="return confirm('Hapus akun kasir ini?')"><?= csrf_field() ?>
              <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $k['id'] ?>">
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
          </td></tr>
      <?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
  </div></div></div>
</div>
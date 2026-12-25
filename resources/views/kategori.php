<div class="row g-4">
  <div class="col-lg-4"><div class="card"><div class="card-body p-4">
    <h5 class="fw-bold mb-3"><?= $edit ? '✏️ Edit Kategori' : '➕ Tambah Kategori' ?></h5>
    <form method="post" action="">
      <?= csrf_field() ?><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <div class="mb-3"><label class="form-label">Nama Kategori</label>
        <input type="text" name="nama" class="form-control" required maxlength="60" placeholder="cth: Makanan, Minuman" value="<?= e($edit['nama'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label">Urutan Tampil</label>
        <input type="number" name="urut" class="form-control" value="<?= (int)($edit['urut'] ?? 0) ?>"></div>
      <button class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Simpan</button>
      <?php if ($edit): ?><a href="<?= url('kategori') ?>" class="btn btn-light w-100 mt-2">Batal Edit</a><?php endif; ?>
    </form>
  </div></div></div>
  <div class="col-lg-8"><div class="card"><div class="card-body p-4">
    <h5 class="fw-bold mb-3">Daftar Kategori (<?= count($daftar) ?>)</h5>
    <?php if (!$daftar): ?><p class="text-muted">Belum ada kategori.</p>
    <?php else: ?>
    <div class="table-responsive"><table class="table table-hover align-middle">
      <thead class="table-light"><tr><th>Nama</th><th>Urutan</th><th>Jml Menu</th><th class="text-end">Aksi</th></tr></thead>
      <tbody><?php foreach ($daftar as $k): ?>
        <tr><td class="fw-semibold"><?= e($k['nama']) ?></td><td><?= (int)$k['urut'] ?></td>
          <td><span class="badge bg-primary-subtle text-primary"><?= (int)$k['jml'] ?> menu</span></td>
          <td class="text-end">
            <a href="<?= url('kategori?edit=' . $k['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
            <form method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')"><?= csrf_field() ?>
              <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $k['id'] ?>">
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
          </td></tr>
      <?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
  </div></div></div>
</div>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <div><h4 class="fw-bold mb-0">Manajemen Menu</h4>
    <small class="text-muted"><?= count($menuList) ?> menu<?= $limit>0?' dari maksimal '.$limit:'' ?></small></div>
  <?php if ($aksiGet === 'list'): ?>
    <?php if (!$daftarKategori): ?><a href="<?= url('kategori') ?>" class="btn btn-warning"><i class="bi bi-tags me-1"></i>Buat Kategori Dulu</a>
    <?php else: ?><a href="<?= url('menu?aksi=tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Menu</a><?php endif; ?>
  <?php endif; ?>
</div>

<?php if ($aksiGet === 'tambah' || $aksiGet === 'edit'): ?>
<div class="card"><div class="card-body p-4">
  <h5 class="fw-bold mb-4"><?= $editItem ? '✏️ Edit Menu' : '➕ Tambah Menu Baru' ?></h5>
  <form method="post" action="" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="aksi" value="simpan">
    <input type="hidden" name="id" value="<?= (int)($editItem['id'] ?? 0) ?>">
    <div class="row g-3">
      <div class="col-md-5"><label class="form-label">Nama Menu <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" required maxlength="100" value="<?= e($editItem['nama'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Harga (Rp) *</label>
        <input type="number" name="harga" class="form-control" required min="0" step="500" value="<?= (int)($editItem['harga'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Kategori *</label>
        <select name="kategori_id" class="form-select" required><option value="">-- Pilih --</option>
          <?php foreach ($daftarKategori as $k): ?><option value="<?= $k['id'] ?>" <?= ($editItem['kategori_id'] ?? '')==$k['id']?'selected':'' ?>><?= e($k['nama']) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-12"><label class="form-label">Deskripsi Singkat</label>
        <textarea name="deskripsi" class="form-control" rows="2" maxlength="255"><?= e($editItem['deskripsi'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Foto Produk <small class="text-muted">(JPG/PNG/WEBP, maks 1 MB)</small></label>
        <input type="file" name="foto" accept="image/*" class="form-control" onchange="prev(this,'prevFoto')">
        <div class="mt-2"><?php if (!empty($editItem['foto'])): ?><img id="prevFoto" src="<?= UPLOAD_URL ?>/menu/<?= e($editItem['foto']) ?>" width="160" class="rounded shadow-sm"><?php else: ?><img id="prevFoto" src="#" width="160" class="rounded shadow-sm d-none"><?php endif; ?></div></div>
      <div class="col-md-6 d-flex align-items-end gap-4 pb-2">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="tersedia" id="ckT" <?= !isset($editItem)||$editItem['tersedia']?'checked':'' ?>>
          <label class="form-check-label" for="ckT">Tersedia</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="favorit" id="ckF" <?= ($editItem['favorit'] ?? 0)?'checked':'' ?>>
          <label class="form-check-label" for="ckF">Rekomendasi ⭐</label></div>
      </div>
    </div>
    <hr class="my-4">
    <button class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Simpan Menu</button>
    <a href="<?= url('menu') ?>" class="btn btn-light">Batal</a>
  </form>
</div></div>
<?php else: ?>
<div class="card"><div class="card-body p-4">
  <?php if (!$menuList): ?>
    <div class="text-center text-muted py-5"><i class="bi bi-journal-x fs-1 d-block mb-2"></i>Belum ada menu. Klik <strong>Tambah Menu</strong>.</div>
  <?php else: ?>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead class="table-light"><tr><th>Foto</th><th>Menu</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($menuList as $m): ?>
      <tr>
        <td><?php if ($m['foto']): ?><img src="<?= UPLOAD_URL ?>/menu/<?= e($m['foto']) ?>" class="thumb-menu"><?php else: ?><div class="thumb-menu-ph">🍽️</div><?php endif; ?></td>
        <td><div class="fw-semibold"><?= e($m['nama']) ?> <?php if ($m['favorit']): ?><i class="bi bi-star-fill text-warning small"></i><?php endif; ?></div>
          <span class="badge bg-primary-subtle text-primary"><?= e($m['kategori']) ?></span>
          <?php if ($m['deskripsi']): ?><small class="text-muted d-block"><?= e(mb_strimwidth($m['deskripsi'],0,60,'…')) ?></small><?php endif; ?></td>
        <td class="fw-semibold text-nowrap"><?= rupiah($m['harga']) ?></td>
        <td><?= $m['tersedia'] ? '<span class="badge bg-success-subtle text-success">Tersedia</span>' : '<span class="badge bg-secondary-subtle text-secondary">Habis</span>' ?></td>
        <td class="text-end text-nowrap">
          <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="toggle"><input type="hidden" name="id" value="<?= $m['id'] ?>">
            <button class="btn btn-sm btn-outline-secondary" title="Ubah ketersediaan"><i class="bi bi-arrow-repeat"></i></button></form>
          <a href="<?= url('menu?aksi=edit&id=' . $m['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus menu ini?')"><?= csrf_field() ?>
            <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $m['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
</div></div>
<?php endif; ?>
<script>function prev(i,id){if(i.files&&i.files[0]){const r=new FileReader();r.onload=e=>{const m=document.getElementById(id);m.src=e.target.result;m.classList.remove('d-none');};r.readAsDataURL(i.files[0]);}}</script>
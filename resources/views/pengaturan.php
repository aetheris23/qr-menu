<div class="row justify-content-center"><div class="col-lg-8"><div class="card"><div class="card-body p-4">
  <h5 class="fw-bold mb-4">Profil Usaha</h5>
  <form method="post" action="" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-8"><label class="form-label">Nama Usaha</label>
        <input type="text" name="nama_toko" class="form-control" required value="<?= e($user['nama_toko']) ?>"></div>
      <div class="col-md-4"><label class="form-label">Jenis Usaha</label>
        <select name="jenis_usaha" class="form-select">
          <option value="warung" <?= $user['jenis_usaha']==='warung'?'selected':'' ?>>Warung</option>
          <option value="kafe" <?= $user['jenis_usaha']==='kafe'?'selected':'' ?>>Kafe</option>
          <option value="restoran" <?= $user['jenis_usaha']==='restoran'?'selected':'' ?>>Restoran</option>
        </select></div>
      <div class="col-md-6"><label class="form-label">No. WhatsApp</label>
        <input type="text" name="no_hp" class="form-control" placeholder="cth: 081234567890" value="<?= e($user['no_hp']) ?>">
        <small class="text-muted">Tombol kontak di menu publik.</small></div>
      <div class="col-md-6"><label class="form-label">Alamat Usaha</label>
        <input type="text" name="alamat" class="form-control" value="<?= e($user['alamat']) ?>"></div>
      <div class="col-md-6"><label class="form-label">Logo <small class="text-muted">(maks 512 KB)</small></label>
        <input type="file" name="logo" accept="image/*" class="form-control" onchange="prevLogo(this)">
        <div class="mt-2"><?php if ($user['logo']): ?><img id="imgLogo" src="<?= UPLOAD_URL ?>/logo/<?= e($user['logo']) ?>" width="80" class="rounded-circle shadow-sm"><?php else: ?><img id="imgLogo" src="#" width="80" class="rounded-circle shadow-sm d-none"><?php endif; ?></div></div>
      <div class="col-md-6"><label class="form-label">Link Menu (Slug)</label>
        <input type="text" class="form-control" value="<?= e($user['slug']) ?>" readonly>
        <small class="text-muted"><i class="bi bi-lock me-1"></i>Dikunci agar QR tercetak tetap berlaku.</small></div>
    </div>
    <hr class="my-4">
    <button class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
  </form>
  <hr class="my-4">
<h6 class="fw-bold text-danger">🚨 Zona Darurat (Kill Switch)</h6>
<p class="small text-muted mb-2">Memutuskan seluruh aplikasi dari database seketika — semua akun keluar efektif karena data tak bisa dibaca.
Buka kembali via URL <code>/panic?token=***&mode=off</code> atau hapus file <code>storage/secure.lock</code> di panel hosting.</p>
<form method="post" action="<?= url('lock') ?>" onsubmit="return confirm('KUNCI SEKARANG? Seluruh akses akan terputus.')">
  <?= csrf_field() ?>
  <button class="btn btn-danger btn-sm"><i class="bi bi-power me-1"></i>Kunci Sistem Sekarang</button>
</form>
</div></div></div></div>
<script>function prevLogo(i){if(i.files&&i.files[0]){const r=new FileReader();r.onload=e=>{const m=document.getElementById('imgLogo');m.src=e.target.result;m.classList.remove('d-none');};r.readAsDataURL(i.files[0]);}}</script>
<div class="row g-4">
  <div class="col-lg-5"><div class="card"><div class="card-body p-4 text-center">
    <h5 class="fw-bold mb-3">Preview QR</h5>
    <img src="<?= e(qr_api_url($publikUrl, 400)) ?>" class="img-fluid rounded border p-2" style="max-width:280px" alt="QR">
    <div class="small text-muted mt-3 text-break"><?= e($publikUrl) ?></div>
  </div></div></div>
  <div class="col-lg-7"><div class="card"><div class="card-body p-4">
    <h5 class="fw-bold mb-3">Unduh & Cetak</h5>
    <label class="form-label small text-muted mb-1">Link Menu Digital</label>
    <div class="input-group mb-3">
      <input type="text" class="form-control" id="linkMenu" value="<?= e($publikUrl) ?>" readonly>
      <button class="btn btn-outline-primary" onclick="navigator.clipboard.writeText(document.getElementById('linkMenu').value).then(()=>alert('Link disalin!'))"><i class="bi bi-clipboard me-1"></i>Salin</button>
    </div>
    <form method="get" action="" class="mb-3">
      <label class="form-label small text-muted mb-1">Ukuran Unduhan</label>
      <div class="d-flex gap-2">
        <select name="size" class="form-select">
          <option value="300" <?= $size===300?'selected':'' ?>>300×300 — stiker</option>
          <option value="600" <?= $size===600?'selected':'' ?>>600×600 — meja</option>
          <option value="1000" <?= $size===1000?'selected':'' ?>>1000×1000 — banner</option>
        </select><button class="btn btn-outline-secondary">Ubah</button>
      </div>
    </form>
    <div class="d-flex gap-2 flex-wrap">
      <a href="<?= url('qr_download?size=' . $size . '&csrf=' . csrf_token()) ?>" class="btn btn-primary"><i class="bi bi-download me-1"></i>Unduh PNG</a>
      <button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer me-1"></i>Cetak</button>
      <a href="<?= e($publikUrl) ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-phone me-1"></i>Buka Menu</a>
    </div>
    <hr class="my-4">
    <h6 class="fw-bold"><i class="bi bi-lightbulb text-warning me-1"></i>Tips Penempatan QR</h6>
    <ul class="small text-muted mb-0">
      <li>Tempel di setiap meja, kasir, dan pintu masuk.</li>
      <li>Cetak minimal 4×4 cm agar mudah dipindai.</li>
      <li>Tambahkan tulisan: <em>"Scan untuk lihat menu"</em>.</li>
    </ul>
  </div></div></div>
</div>
<div class="print-area">
  <img src="<?= e(qr_api_url($publikUrl, 800)) ?>" width="300"><br><br>
  <h2><?= e($user['nama_toko']) ?></h2><p style="font-size:18px">📱 Scan QR ini untuk melihat menu kami</p>
</div>
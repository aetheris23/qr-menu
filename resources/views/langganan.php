<div class="card mb-4"><div class="card-body p-4 d-flex flex-wrap align-items-center gap-3 justify-content-between">
  <div><h5 class="fw-bold mb-1">Status Akses Anda</h5>
    <?php if ($langAktif): ?><span class="badge bg-success fs-6"><?= e($langAktif['paket_nama']) ?> AKTIF</span>
      <span class="text-muted ms-2">s/d <strong><?= hari_indo($langAktif['tanggal_selesai']) ?></strong></span>
    <?php elseif ($trialAktif): ?><span class="badge bg-warning text-dark fs-6">UJI COBA GRATIS</span>
      <span class="text-muted ms-2">Sisa <strong><?= sisa_hari($user) ?> hari</strong></span>
    <?php else: ?><span class="badge bg-danger fs-6">NONAKTIF</span>
      <span class="text-muted ms-2">Perpanjang agar menu terlihat lagi.</span><?php endif; ?></div>
  <div class="small text-muted">Limit: <strong><?= limit_menu($user) ?: '∞' ?></strong> menu • <strong><?= limit_kategori($user) ?: '∞' ?></strong> kategori</div>
</div></div>

<?php if ($terpilih): ?>
<div class="card border-warning"><div class="card-body p-4">
  <h5 class="fw-bold mb-4"><i class="bi bi-wallet2 me-2 text-warning"></i>Selesaikan Pembayaran</h5>
  <div class="row g-4">
    <div class="col-md-5">
      <div class="border rounded p-3 mb-3">
        <div class="text-muted small">Paket dipilih</div>
        <div class="fs-5 fw-bold"><?= e($terpilih['nama']) ?></div>
        <div class="text-muted small">Durasi 30 hari</div><hr>
        <div class="d-flex justify-content-between"><span>Total</span><span class="fs-5 fw-bold text-primary"><?= rupiah($terpilih['harga']) ?></span></div>
      </div>
      <form method="post" class="mb-2"><?= csrf_field() ?><input type="hidden" name="aksi" value="konfirmasi">
        <button class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Saya Sudah Transfer (Simulasi)</button></form>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="batal">
        <button class="btn btn-light w-100">Batal</button></form>
    </div>
    <div class="col-md-7">
      <div class="alert alert-warning small mb-3"><i class="bi bi-info-circle me-1"></i><strong>Mode simulasi.</strong> Di produksi, integrasikan Midtrans/Xendit di titik ini.</div>
      <h6 class="fw-bold">Instruksi Transfer Manual</h6>
      <div class="border rounded p-3 small mb-2"><strong>🏦 BCA</strong> — 8830 1234 567 a.n. PT MenuQR Digital Indonesia</div>
      <div class="border rounded p-3 small mb-2"><strong>📱 GoPay/OVO/DANA</strong> — 0812-3456-7890 a.n. MenuQR</div>
      <div class="border rounded p-3 small">🔖 Berita transfer: <strong><?= e($user['email']) ?></strong></div>
    </div>
  </div>
</div></div>
<?php else: ?>
<div class="row g-4">
  <?php foreach ($paketList as $p): ?>
  <div class="col-md-4"><div class="card h-100 <?= $p['kode']==='KAFE'?'border border-primary border-2':'' ?>">
    <div class="card-body p-4 text-center">
      <?php if ($p['kode']==='KAFE'): ?><span class="badge bg-primary mb-2">⭐ Paling Laris</span><?php endif; ?>
      <h5 class="fw-bold"><?= e($p['nama']) ?></h5>
      <div class="my-3"><span class="display-6 fw-bold"><?= rupiah($p['harga']) ?></span><span class="text-muted small">/bulan</span></div>
      <ul class="list-unstyled small text-start mb-4">
        <li class="mb-2">✅ <?= $p['max_menu']>0?'Hingga '.$p['max_menu'].' menu':'Menu tanpa batas' ?></li>
        <li class="mb-2">✅ <?= $p['max_kategori']>0?$p['max_kategori'].' kategori':'Kategori tanpa batas' ?></li>
        <li class="mb-2">✅ QR Code & foto produk</li>
      </ul>
      <p class="small text-muted"><?= e($p['deskripsi']) ?></p>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="pilih"><input type="hidden" name="paket_id" value="<?= $p['id'] ?>">
        <button class="btn <?= $p['kode']==='KAFE'?'btn-primary':'btn-outline-primary' ?> w-100">Pilih Paket Ini</button></form>
    </div></div></div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($riwayat): ?>
<div class="card mt-4"><div class="card-body p-4">
  <h6 class="fw-bold mb-3">Riwayat Langganan</h6>
  <div class="table-responsive"><table class="table table-sm align-middle">
    <thead class="table-light"><tr><th>Paket</th><th>Mulai</th><th>Selesai</th><th>Metode</th><th>Status</th></tr></thead>
    <tbody><?php foreach ($riwayat as $r): ?>
      <tr><td><?= e($r['paket_nama']) ?></td><td><?= hari_indo($r['tanggal_mulai']) ?></td><td><?= hari_indo($r['tanggal_selesai']) ?></td>
        <td class="small"><?= e($r['metode']) ?></td>
        <td><?= $r['status']==='aktif' && strtotime($r['tanggal_selesai'])>=time() ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Berakhir</span>' ?></td></tr>
    <?php endforeach; ?></tbody></table></div>
</div></div>
<?php endif; ?>
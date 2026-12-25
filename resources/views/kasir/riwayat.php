<div class="row g-3 mb-3 row-cols-2">
  <div class="col"><div class="stat-card"><div class="d-flex align-items-center gap-3">
    <div class="stat-ico" style="--g1:#10b981;--g2:#34d399"><i class="bi bi-cash-coin"></i></div>
    <div><div class="stat-num"><?= rupiah($today['t']) ?></div><div class="stat-lbl">Omzet Hari Ini</div></div></div></div></div>
  <div class="col"><div class="stat-card"><div class="d-flex align-items-center gap-3">
    <div class="stat-ico" style="--g1:#6366f1;--g2:#8b5cf6"><i class="bi bi-receipt"></i></div>
    <div><div class="stat-num"><?= (int)$today['n'] ?></div><div class="stat-lbl">Transaksi Hari Ini</div></div></div></div></div>
</div>
<div class="card"><div class="card-body p-4">
  <h6 class="fw-bold mb-3">50 Transaksi Terakhir</h6>
  <?php if (!$list): ?><p class="text-muted small">Belum ada transaksi.</p>
  <?php else: ?>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead class="table-light"><tr><th>Kode</th><th>Waktu</th><th>Kasir</th><th>Metode</th><th>Total</th><th class="text-end">Struk</th></tr></thead>
    <tbody><?php foreach ($list as $t): ?>
      <tr><td class="fw-semibold"><?= e($t['kode']) ?></td>
        <td class="small"><?= date('d/m H:i', strtotime($t['created_at'])) ?></td>
        <td><?= e($t['kasir'] ?? 'Pemilik') ?></td>
        <td><span class="badge bg-secondary-subtle text-secondary"><?= e(strtoupper($t['metode'])) ?></span></td>
        <td class="fw-bold"><?= rupiah($t['total']) ?></td>
        <td class="text-end"><a href="<?= url('kasir/struk?id=' . $t['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt"></i></a></td></tr>
    <?php endforeach; ?></tbody></table></div>
  <?php endif; ?>
</div></div>
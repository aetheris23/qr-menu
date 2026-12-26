<?php
/** @var array $tr @var array $details */
$tr = $tr ?? null;
$details = $details ?? [];
$metodeLbl = ['tunai' => 'TUNAI', 'qris' => 'QRIS', 'debit' => 'DEBIT/KARTU'];
$ts = $tr ? strtotime($tr['created_at']) : time();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Struk <?= e($tr['kode'] ?? '') ?> — <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body{background:#eef2f8;font-family:"Segoe UI",system-ui,sans-serif;color:#0f172a}
.struk-wrap{max-width:460px;margin:0 auto;padding:1.2rem .9rem 3rem}
.struk-success{position:relative;text-align:center;padding:1.2rem 1rem .4rem}
.struk-success h1{font-size:1.3rem;font-weight:800;margin:.6rem 0 .2rem}
.kode-chip{font-family:ui-monospace,Consolas,monospace;background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;padding:.2rem .6rem;border-radius:.5rem;font-size:.8rem;font-weight:700}
.check-ring{stroke-dasharray:166;stroke-dashoffset:166;animation:draw .6s ease forwards}
.check-mark{stroke-dasharray:48;stroke-dashoffset:48;animation:draw .35s .5s ease forwards}
@keyframes draw{to{stroke-dashoffset:0}}
.struk-actions{display:flex;flex-wrap:wrap;gap:.5rem;justify-content:center;margin:1rem 0}
.struk{width:320px;max-width:100%;margin:0 auto;font-family:"Courier New",monospace;font-size:12.5px;background:#fff;padding:18px 16px;border:1px solid #e2e8f0;border-radius:.4rem;box-shadow:0 12px 30px rgba(15,23,42,.12);color:#111}
.struk hr{border:0;border-top:1px dashed #555;margin:7px 0;opacity:1}
.struk .rowline{display:flex;justify-content:space-between;gap:8px;line-height:1.5}
.struk .s-center{text-align:center}
.struk .s-store{font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:1px}
.struk .s-sub{color:#555;font-size:11px}
.struk .s-item{margin:3px 0}
.struk .s-total{font-weight:700;font-size:14px}
.struk .s-cut{text-align:center;color:#94a3b8;font-size:10px;letter-spacing:2px;margin-top:10px;white-space:nowrap;overflow:hidden}
.card-soft{background:#fff;border:0;border-radius:1.1rem;box-shadow:0 1px 3px rgba(15,23,42,.06)}
@media print{
  body{background:#fff}
  body *{visibility:hidden}
  .struk,.struk *{visibility:visible}
  .struk{position:absolute;left:0;top:0;width:100%;max-width:none;border:0;box-shadow:none;border-radius:0}
  .no-print{display:none!important}
}
@media (prefers-reduced-motion:reduce){*{animation-duration:.01ms!important}}
</style>
</head>
<body>
<div class="struk-wrap">
<?php if (!$tr): ?>
    <div class="card-soft"><div class="card-body p-4 text-center">
        <div style="font-size:2.6rem">🧾</div>
        <h1 class="h5 fw-bold mt-2">Struk tidak ditemukan</h1>
        <p class="text-muted small mb-3">Kode transaksi tidak valid atau bukan milik toko Anda.</p>
        <div class="struk-actions">
            <a href="<?= url('kasir') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Transaksi Baru</a>
            <a href="<?= url('kasir/riwayat') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-clock-history"></i> Riwayat</a>
        </div>
    </div></div>
<?php else: ?>
    <div class="card-soft no-print mb-3">
        <div class="struk-success">
            <svg width="72" height="72" viewBox="0 0 52 52" aria-hidden="true">
                <circle class="check-ring" cx="26" cy="26" r="24" fill="none" stroke="#22c55e" stroke-width="3"/>
                <path class="check-mark" fill="none" stroke="#22c55e" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" d="M14 27l8 8 16-17"/>
            </svg>
            <h1>Pembayaran Berhasil</h1>
            <span class="kode-chip"><?= e($tr['kode']) ?></span>
            <div class="text-muted small mt-2">Rp<?= number_format($tr['total'], 0, ',', '.') ?> • <?= $metodeLbl[$tr['metode']] ?? strtoupper($tr['metode']) ?> • <?= date('d/m/Y H:i', $ts) ?></div>
        </div>
        <div class="struk-actions px-3 pb-3">
            <a href="<?= url('kasir') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Transaksi Baru</a>
            <button type="button" id="btnPrint" class="btn btn-dark"><i class="bi bi-printer-fill"></i> Cetak Struk</button>
            <a href="<?= url('kasir/riwayat') ?>" class="btn btn-outline-secondary"><i class="bi bi-clock-history"></i> Riwayat</a>
        </div>
    </div>

    <div class="struk" id="struk">
        <div class="s-center s-store"><?= e($tr['nama_toko']) ?></div>
        <?php if (!empty($tr['alamat'])): ?><div class="s-center s-sub"><?= e($tr['alamat']) ?></div><?php endif; ?>
        <hr>
        <div class="rowline"><span>Kode</span><span><?= e($tr['kode']) ?></span></div>
        <div class="rowline"><span>Waktu</span><span><?= date('d/m/Y H:i', $ts) ?></span></div>
        <div class="rowline"><span>Kasir</span><span><?= e($tr['kasir'] ?: 'Pemilik') ?></span></div>
        <div class="rowline"><span>Metode</span><span><?= $metodeLbl[$tr['metode']] ?? strtoupper($tr['metode']) ?></span></div>
        <hr>
        <?php foreach ($details as $it): ?>
        <div class="s-item">
            <div class="rowline"><span><?= e($it['nama_menu']) ?></span><span><?= number_format($it['subtotal'], 0, ',', '.') ?></span></div>
            <div class="s-sub">&nbsp;&nbsp;<?= (int)$it['qty'] ?> x <?= number_format($it['harga'], 0, ',', '.') ?></div>
        </div>
        <?php endforeach; ?>
        <hr>
        <div class="rowline s-total"><span>TOTAL</span><span>Rp<?= number_format($tr['total'], 0, ',', '.') ?></span></div>
        <div class="rowline"><span>BAYAR</span><span>Rp<?= number_format($tr['bayar'], 0, ',', '.') ?></span></div>
        <div class="rowline"><span>KEMBALI</span><span>Rp<?= number_format($tr['kembalian'], 0, ',', '.') ?></span></div>
        <hr>
        <div class="s-center">Terima kasih atas kunjungan Anda 🙏</div>
        <div class="s-center s-sub">Simpan struk ini sebagai bukti pembayaran</div>
        <div class="s-cut">✂ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─</div>
    </div>
<?php endif; ?>
</div>
<script>
document.getElementById('btnPrint')?.addEventListener('click', () => window.print());
</script>
</body>
</html>
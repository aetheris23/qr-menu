<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Struk <?= e($tr['kode']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet"></head>
<body class="bg-light py-4">
<div class="text-center mb-3 no-print">
  <a href="<?= url('kasir') ?>" class="btn btn-primary btn-sm"><i class="bi bi-cart-plus me-1"></i>Transaksi Baru</a>
  <button onclick="window.print()" class="btn btn-dark btn-sm"><i class="bi bi-printer me-1"></i>Cetak Struk</button>
  <a href="<?= url('kasir/riwayat') ?>" class="btn btn-outline-secondary btn-sm">Riwayat</a>
</div>
<div class="struk">
  <div class="text-center">
    <strong><?= e($tr['nama_toko']) ?></strong><br>
    <?= e($tr['alamat']) ?><br>
  </div>
  <hr>
  <div><?= e($tr['kode']) ?><br><?= date('d/m/Y H:i', strtotime($tr['created_at'])) ?>
    <br>Kasir: <?= e($tr['kasir'] ?? 'Pemilik') ?></div>
  <hr>
  <?php foreach ($details as $d): ?>
  <div><?= e($d['nama_menu']) ?><br><?= $d['qty'] ?> x <?= rupiah($d['harga']) ?> = <?= rupiah($d['subtotal']) ?></div>
  <?php endforeach; ?>
  <hr>
  <div class="d-flex justify-content-between"><span>TOTAL</span><strong><?= rupiah($tr['total']) ?></strong></div>
  <div class="d-flex justify-content-between"><span><?= strtoupper(e($tr['metode'])) ?></span><span><?= rupiah($tr['bayar']) ?></span></div>
  <div class="d-flex justify-content-between"><span>KEMBALI</span><span><?= rupiah($tr['kembalian']) ?></span></div>
  <hr>
  <div class="text-center">Terima kasih atas kunjungan Anda 🙏</div>
</div>
</body></html>
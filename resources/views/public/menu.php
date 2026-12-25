<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($toko['nama_toko']) ?> — Menu Digital</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet"></head>
<body class="bg-light">
<header class="menu-hero"><div class="container">
  <?php if ($toko['logo']): ?><img src="<?= UPLOAD_URL ?>/logo/<?= e($toko['logo']) ?>" class="logo-toko mb-3"><?php else: ?><div class="logo-ph mb-3">🍽️</div><?php endif; ?>
  <h1 class="fw-bold fs-3 mb-1"><?= e($toko['nama_toko']) ?></h1>
  <div class="opacity-75 small text-capitalize"><i class="bi bi-shop me-1"></i><?= e($toko['jenis_usaha']) ?></div>
  <?php if ($toko['alamat']): ?><div class="opacity-75 small mt-1"><i class="bi bi-geo-alt me-1"></i><?= e($toko['alamat']) ?></div><?php endif; ?>
  <?php if ($wa): ?><a href="<?= e($wa) ?>" target="_blank" class="btn btn-success btn-sm mt-3"><i class="bi bi-whatsapp me-1"></i>Hubungi Kami</a><?php endif; ?>
</div></header>
<div class="container">
  <div class="menu-tools shadow">
    <input type="search" id="cari" class="form-control mb-2" placeholder="🔍 Cari menu...">
    <div class="chips-wrap">
      <button class="chip active" data-kat="semua" onclick="setKategori(this)">Semua</button>
      <?php foreach ($grup as $kid => $g): ?><button class="chip" data-kat="<?= $kid ?>" onclick="setKategori(this)"><?= e($g['nama']) ?></button><?php endforeach; ?>
    </div>
  </div>
  <?php if (!$grup): ?><div class="text-center text-muted py-5"><div style="font-size:3rem">🍳</div><p class="mt-2">Belum ada menu tersedia.</p></div><?php endif; ?>
  <?php foreach ($grup as $kid => $g): ?>
  <section class="kat-section mt-4" data-kat="<?= $kid ?>">
    <h5 class="fw-bold mb-3">🍴 <?= e($g['nama']) ?></h5>
    <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-4">
      <?php foreach ($g['items'] as $m): ?>
      <div class="col"><div class="card menu-card h-100" data-nama="<?= e(mb_strtolower($m['nama'])) ?>" data-kat="<?= $kid ?>">
        <?php if ($m['favorit']): ?><span class="badge-favorit">⭐ Rekomendasi</span><?php endif; ?>
        <?php if ($m['foto']): ?><img src="<?= UPLOAD_URL ?>/menu/<?= e($m['foto']) ?>" loading="lazy" alt="<?= e($m['nama']) ?>"><?php else: ?><div class="foto-ph">🍽️</div><?php endif; ?>
        <div class="card-body p-3">
          <h6 class="fw-bold mb-1"><?= e($m['nama']) ?></h6>
          <?php if ($m['deskripsi']): ?><p class="small text-muted mb-2"><?= e($m['deskripsi']) ?></p><?php endif; ?>
          <div class="harga"><?= rupiah($m['harga']) ?></div>
        </div></div></div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endforeach; ?>
  <div id="kosong" class="text-center text-muted py-5 d-none"><div style="font-size:3rem">😕</div><p class="mt-2">Menu tidak ditemukan.</p></div>
</div>
<footer class="text-center text-muted small py-4 mt-4">Menu digital oleh <strong><?= APP_NAME ?></strong> • <a href="<?= url() ?>">Buat milik Anda</a></footer>
<script>
let katAktif='semua';const inputCari=document.getElementById('cari');
function setKategori(el){katAktif=el.dataset.kat;document.querySelectorAll('.chip').forEach(c=>c.classList.toggle('active',c===el));terapkan();}
inputCari.addEventListener('input',terapkan);
function terapkan(){const t=inputCari.value.toLowerCase().trim();let ada=false;
document.querySelectorAll('.menu-card').forEach(c=>{const ok=c.dataset.nama.includes(t)&&(katAktif==='semua'||c.dataset.kat===katAktif);
c.closest('.col').style.display=ok?'':'none';if(ok)ada=true;});
document.querySelectorAll('.kat-section').forEach(s=>{const v=[...s.querySelectorAll('.menu-card')].some(c=>c.closest('.col').style.display!=='none');s.style.display=v?'':'none';});
document.getElementById('kosong').classList.toggle('d-none',ada);}
</script>
</body></html>
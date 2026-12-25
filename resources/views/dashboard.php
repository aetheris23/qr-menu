<section class="hero-dash reveal">
  <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
    <div>
      <span class="hero-chip mb-2"><?php if ($aktif): ?><span class="dot dot-success"></span> Menu publik AKTIF<?php else: ?><span class="dot dot-danger"></span> Menu publik NONAKTIF<?php endif; ?></span>
      <h2 class="fw-bold mb-1"><?= $salam ?>, <?= e($depan) ?> 👋</h2>
      <p class="mb-3 opacity-75"><?= e($user['nama_toko']) ?> siap melayani pelanggan hari ini.</p>
      <div class="d-flex gap-2 flex-wrap">
        <a href="<?= url('menu?aksi=tambah') ?>" class="btn btn-light fw-semibold btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Tambah Menu</a>
        <a href="<?= url('qr') ?>" class="btn btn-outline-putih btn-sm px-3"><i class="bi bi-qr-code me-1"></i>Unduh QR</a>
      </div>
    </div>
    <div class="hero-art d-none d-md-block">🍜</div>
  </div>
</section>

<div class="row g-3 mt-1 row-cols-2 row-cols-xl-4">
  <div class="col reveal"><div class="stat-card"><div class="d-flex align-items-center gap-3">
    <div class="stat-ico" style="--g1:#6366f1;--g2:#8b5cf6"><i class="bi bi-journal-text"></i></div>
    <div><div class="stat-num" data-count="<?= $jmlMenu ?>">0</div><div class="stat-lbl">Total Menu</div></div></div></div></div>
  <div class="col reveal"><div class="stat-card"><div class="d-flex align-items-center gap-3">
    <div class="stat-ico" style="--g1:#10b981;--g2:#34d399"><i class="bi bi-tags"></i></div>
    <div><div class="stat-num" data-count="<?= $jmlKat ?>">0</div><div class="stat-lbl">Kategori</div></div></div></div></div>
  <div class="col reveal"><div class="stat-card"><div class="d-flex align-items-center gap-3">
    <div class="stat-ico" style="--g1:#f59e0b;--g2:#fbbf24"><i class="bi bi-check2-circle"></i></div>
    <div><div class="stat-num" data-count="<?= $jmlTersedia ?>">0</div><div class="stat-lbl">Menu Tersedia</div></div></div></div></div>
  <div class="col reveal"><div class="stat-card"><div class="d-flex align-items-center gap-3">
    <div class="stat-ico" style="--g1:<?= $aktif?'#0ea5e9':'#ef4444' ?>;--g2:<?= $aktif?'#38bdf8':'#f87171' ?>"><i class="bi bi-hourglass-split"></i></div>
    <div><div class="stat-num" data-count="<?= $sisa ?>">0</div><div class="stat-lbl">Sisa Hari Akses</div></div></div></div></div>
</div>

<div class="row g-3 mt-1 row-cols-2 row-cols-md-4">
  <div class="col reveal"><a href="<?= url('menu') ?>" class="tile" style="--t1:#eef2ff;--t2:#e0e7ff;--tc:#4f46e5"><i class="bi bi-journal-plus"></i><span>Kelola Menu</span></a></div>
  <div class="col reveal"><a href="<?= url('kategori') ?>" class="tile" style="--t1:#ecfdf5;--t2:#d1fae5;--tc:#059669"><i class="bi bi-tags"></i><span>Kategori</span></a></div>
  <div class="col reveal"><a href="<?= url('qr') ?>" class="tile" style="--t1:#fff7ed;--t2:#ffedd5;--tc:#ea580c"><i class="bi bi-qr-code-scan"></i><span>QR Code</span></a></div>
  <div class="col reveal"><a href="<?= e($publikUrl) ?>" target="_blank" class="tile" style="--t1:#fdf2f8;--t2:#fce7f3;--tc:#db2777"><i class="bi bi-phone"></i><span>Menu Publik</span></a></div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-7 reveal"><div class="modern-card h-100"><div class="card-body p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="fw-bold mb-0">📊 Sebaran Menu per Kategori</h6>
      <a href="<?= url('menu') ?>" class="small text-decoration-none">Lihat semua →</a></div>
    <?php if (!$chartData || array_sum($chartData) === 0): ?>
      <div class="text-center text-muted py-5"><i class="bi bi-pie-chart fs-1 d-block mb-2 opacity-50"></i>
        <p class="small mb-2">Belum ada data menu.</p>
        <a href="<?= url('menu?aksi=tambah') ?>" class="btn btn-sm btn-primary">Tambah Menu Pertama</a></div>
    <?php else: ?><div style="height:260px"><canvas id="chartKategori"></canvas></div><?php endif; ?>
  </div></div></div>
  <div class="col-lg-5 reveal"><div class="modern-card h-100"><div class="card-body p-4 text-center">
    <h6 class="fw-bold mb-3">🎯 QR Code Menu Anda</h6>
    <div class="qr-frame d-inline-block"><img src="<?= e(qr_api_url($publikUrl, 220)) ?>" width="190" class="img-fluid rounded" alt="QR"></div>
    <div class="input-group input-group-sm mt-3">
      <input type="text" id="linkPublik" class="form-control" value="<?= e($publikUrl) ?>" readonly>
      <button class="btn btn-outline-primary" onclick="navigator.clipboard.writeText(document.getElementById('linkPublik').value).then(()=>alert('Link disalin!'))"><i class="bi bi-clipboard"></i></button>
    </div>
    <a href="<?= url('qr') ?>" class="btn btn-primary btn-sm w-100 mt-2"><i class="bi bi-download me-1"></i>Unduh & Cetak QR</a>
  </div></div></div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-7 reveal"><div class="modern-card h-100"><div class="card-body p-4">
    <h6 class="fw-bold mb-3">🕒 Menu Terbaru</h6>
    <?php if (!$terbaru): ?>
      <div class="text-center text-muted py-4"><i class="bi bi-journal-x fs-2 d-block mb-2 opacity-50"></i><p class="small mb-0">Belum ada menu.</p></div>
    <?php else: foreach ($terbaru as $m): ?>
      <div class="list-menu-item">
        <?php if ($m['foto']): ?><img src="<?= UPLOAD_URL ?>/menu/<?= e($m['foto']) ?>" class="thumb-menu" alt=""><?php else: ?><div class="thumb-menu-ph">🍽️</div><?php endif; ?>
        <div class="flex-grow-1 min-w-0"><div class="fw-semibold text-truncate"><?= e($m['nama']) ?></div><small class="text-muted"><?= e($m['kategori']) ?></small></div>
        <div class="text-end"><div class="fw-bold small"><?= rupiah($m['harga']) ?></div>
          <?= $m['tersedia'] ? '<span class="badge bg-success-subtle text-success">Tersedia</span>' : '<span class="badge bg-secondary-subtle text-secondary">Habis</span>' ?></div>
      </div>
    <?php endforeach; endif; ?>
  </div></div></div>
  <div class="col-lg-5 reveal"><div class="modern-card h-100"><div class="card-body p-4">
    <h6 class="fw-bold mb-3">💳 Status Langganan</h6>
    <div class="d-flex justify-content-between small mb-1">
      <span class="fw-semibold"><?= $langAktif ? e($langAktif['paket_nama']) : 'Uji Coba Gratis' ?></span>
      <span class="text-muted"><?= $sisa ?> hari tersisa</span></div>
    <div class="progress-thin mb-3"><div class="progress-fill-bar <?= $aktif?'':'bg-danger' ?>" style="width:<?= $persen ?>%"></div></div>
    <p class="small text-muted mb-3"><?= $aktif ? 'Akses menu publik aman.' : 'Masa akses habis — perpanjang sekarang.' ?></p>
    <a href="<?= url('langganan') ?>" class="btn btn-<?= $aktif?'outline-primary':'danger' ?> btn-sm w-100"><i class="bi bi-arrow-repeat me-1"></i><?= $aktif?'Perpanjang / Upgrade':'Perpanjang Sekarang' ?></a>
    <hr><div class="small text-muted"><div class="fw-semibold text-dark mb-1">💡 Tips cuan:</div>
      Tandai 2–3 menu terbaik sebagai <strong>Rekomendasi ⭐</strong> agar lebih sering dipesan.</div>
  </div></div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.querySelectorAll('[data-count]').forEach(el=>{const t=parseInt(el.dataset.count||0,10),d=900,t0=performance.now();
(function tick(n){const p=Math.min((n-t0)/d,1);el.textContent=Math.round(t*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(tick);})(t0);});
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('show');io.unobserve(e.target);}}),{threshold:.1});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
const cv=document.getElementById('chartKategori');
if(cv)new Chart(cv,{type:'doughnut',data:{labels:<?= json_encode($chartLabels) ?>,datasets:[{data:<?= json_encode($chartData) ?>,
backgroundColor:['#6366f1','#f59e0b','#10b981','#ef4444','#3b82f6','#ec4899'],borderWidth:0,borderRadius:8,hoverOffset:10}]},
options:{responsive:true,maintainAspectRatio:false,cutout:'68%',plugins:{legend:{position:'bottom',labels:{usePointStyle:true,pointStyle:'circle',padding:16,font:{size:11}}}}}});
</script>
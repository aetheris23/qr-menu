<?php
use Core\Auth;
$user = $user ?? Auth::user();
$isKasir = Auth::isKasir();
$karyawanRow = $isKasir ? Auth::karyawan() : null;
$langAktif  = langganan_user((int)$user['id']);
$trialAktif = strtotime($user['trial_selesai']) >= strtotime(date('Y-m-d'));
$links = $isKasir ? [
    'kasir'         => ['bi-cart3', 'Kasir (POS)'],
    'kasir/riwayat' => ['bi-receipt', 'Riwayat Transaksi'],
] : [
    'dashboard'     => ['bi-grid-1x2-fill', 'Dashboard'],
    'menu'          => ['bi-journal-text', 'Menu'],
    'kategori'      => ['bi-tags-fill', 'Kategori'],
    'kasir'         => ['bi-cart3', 'Kasir (POS)'],
    'kasir/riwayat' => ['bi-receipt', 'Riwayat Transaksi'],
    'karyawan'      => ['bi-people', 'Akun Kasir'],
    'qr'            => ['bi-qr-code-scan', 'QR Code'],
    'langganan'     => ['bi-credit-card-2-front-fill', 'Langganan'],
    'pengaturan'    => ['bi-sliders', 'Pengaturan'],
];
$current = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (BASE_PATH !== '' && str_starts_with($current, ltrim(BASE_PATH, '/')))
    $current = substr($current, strlen(ltrim(BASE_PATH, '/')));
$current = trim(str_replace('.php', '', $current), '/');
if (str_starts_with($current, 'kasir/struk')) $current = 'kasir/riwayat';
$hari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$tglIndo = $hari[(int)date('w')] . ', ' . date('j') . ' ' . $bulan[(int)date('n') - 1] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0b1220">
<title><?= e($judul ?? 'Dashboard') ?> — <?= APP_NAME ?></title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🍜</text></svg>">
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>?v=<?= defined('APP_VER') ? APP_VER : '2.1.0' ?>" rel="stylesheet">
</head>
<body class="app-body <?= e($bodyClass ?? '') ?>">
<div class="sidebar-backdrop" onclick="setSidebar(false)"></div>
<div class="app-layout">
<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <span class="brand-logo">🍜</span><span class="brand-name">Menu<em>QR</em></span>
        <button class="sidebar-close d-lg-none" onclick="setSidebar(false)" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
    </div>
    <nav class="flex-grow-1" aria-label="Navigasi utama">
        <div class="side-label">Menu Utama</div>
        <?php foreach ($links as $path => [$icon, $label]): ?>
        <a href="<?= url($path) ?>" class="side-link <?= $current === $path ? 'active' : '' ?>" <?= $current === $path ? 'aria-current="page"' : '' ?>>
            <i class="bi <?= $icon ?>"></i><span><?= $label ?></span></a>
        <?php endforeach; ?>
        <div class="side-label">Lainnya</div>
        <a href="<?= e(public_url($user['slug'])) ?>" target="_blank" rel="noopener" class="side-link"><i class="bi bi-phone"></i><span>Lihat Menu Saya</span></a>
        <a href="<?= url('logout') ?>" class="side-link side-link-danger"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></a>
    </nav>
    <div class="side-status">
        <?php if ($langAktif): ?>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="dot dot-success"></span><span class="small fw-semibold" style="color:#fff">Paket Aktif</span></div>
        <div class="small" style="color:#94a3b8"><?= e($langAktif['paket_nama']) ?> • s/d <?= hari_indo($langAktif['tanggal_selesai']) ?></div>
        <?php elseif ($trialAktif): ?>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="dot dot-warning"></span><span class="small fw-semibold" style="color:#fff">Uji Coba Gratis</span></div>
        <div class="small mb-2" style="color:#94a3b8">Sisa <?= sisa_hari($user) ?> hari lagi</div>
        <a href="<?= url('langganan') ?>" class="btn btn-sm btn-warning w-100 fw-semibold">Aktifkan Paket</a>
        <?php else: ?>
        <div class="d-flex align-items-center gap-2 mb-1"><span class="dot dot-danger"></span><span class="small fw-semibold" style="color:#fff">Nonaktif</span></div>
        <div class="small mb-2" style="color:#94a3b8">Menu tidak terlihat pelanggan</div>
        <a href="<?= url('langganan') ?>" class="btn btn-sm btn-danger w-100 fw-semibold">Perpanjang</a>
        <?php endif; ?>
    </div>
</aside>
<script>
function setSidebar(s){document.body.classList.toggle('sidebar-open', s===undefined?!document.body.classList.contains('sidebar-open'):s);}
document.addEventListener('click',e=>{if(window.innerWidth<992&&e.target.closest('.side-link'))setSidebar(false);});
</script>
<div class="main-wrap">
    <header class="topbar">
        <button class="btn-icon d-lg-none" onclick="setSidebar()" aria-label="Buka menu navigasi"><i class="bi bi-list fs-5"></i></button>
        <div class="me-auto min-w-0">
            <div class="topbar-title text-truncate"><?= e($judul ?? 'Dashboard') ?></div>
            <div class="topbar-sub d-none d-sm-block"><?= $tglIndo ?></div>
        </div>
        <button class="btn-icon" id="mqSound" aria-pressed="true" title="Suara"><i class="bi bi-volume-up-fill"></i></button>
        <a href="<?= url('qr') ?>" class="btn-icon d-none d-sm-inline-flex" title="QR Code" aria-label="QR Code"><i class="bi bi-qr-code-scan"></i></a>
        <a href="<?= e(public_url($user['slug'])) ?>" target="_blank" rel="noopener" class="btn-icon d-none d-sm-inline-flex" title="Menu publik" aria-label="Menu publik"><i class="bi bi-box-arrow-up-right"></i></a>
        <div class="topbar-user">
            <div class="avatar-toko"><?= e(strtoupper(substr($isKasir ? ($karyawanRow['nama'] ?? 'K') : $user['nama_toko'], 0, 1))) ?></div>
            <div class="d-none d-md-block">
                <div class="fw-semibold small lh-1"><?= e($isKasir ? ($karyawanRow['nama'] ?? 'Kasir') : $user['nama_toko']) ?></div>
                <small class="text-muted" style="font-size:.7rem"><?= $isKasir ? '🧾 Kasir' : e(ucfirst($user['jenis_usaha'])) ?></small>
            </div>
        </div>
    </header>
    <main class="content" id="mainContent">
        <?php flash_render(); ?>
        <?= $content ?>
    </main>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ===== MenuQR runtime: toast, suara, reveal, count-up, gestur ===== */
(function(){
  const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fmt = new Intl.NumberFormat('id-ID');
  const MQ = window.MQ = {
    rm: RM,
    rupiah: n => 'Rp' + fmt.format(Math.round(+n || 0)),
    angka:  n => fmt.format(Math.round(+n || 0))
  };

  /* Toast + undo */
  const wrap = document.createElement('div');
  wrap.className = 'mq-toasts'; wrap.setAttribute('aria-live','polite');
  document.body.appendChild(wrap);
  MQ.toast = (msg, type='info', opt={}) => {
    const icons = {success:'bi-check-circle-fill',danger:'bi-x-circle-fill',warning:'bi-exclamation-triangle-fill',info:'bi-info-circle-fill'};
    const t = document.createElement('div'); t.className = 'mq-toast ' + type;
    const kill = () => { t.classList.remove('in'); t.classList.add('out'); setTimeout(()=>t.remove(), 260); };
    t.innerHTML = `<i class="bi ${icons[type]||icons.info}"></i><span class="mq-msg"></span>`;
    t.querySelector('.mq-msg').textContent = msg;
    if (opt.label) {
      const b = document.createElement('button'); b.className='mq-act'; b.type='button'; b.textContent=opt.label;
      b.addEventListener('click', ()=>{ opt.fn && opt.fn(); kill(); });
      t.appendChild(b);
    }
    wrap.appendChild(t);
    while (wrap.children.length > 3) wrap.firstChild.remove();
    requestAnimationFrame(()=>t.classList.add('in'));
    setTimeout(kill, opt.ms || 3400);
  };

  /* Suara — semua efek terikat aksi yang terlihat; satu tombol bisukan di topbar */
  const S = MQ.sound = {
    on: localStorage.getItem('mq_sound') !== '0', ctx: null,
    set(v){ this.on = v; try{localStorage.setItem('mq_sound', v?'1':'0');}catch(e){} sync(); },
    ac(){ if(!this.ctx){ try{ this.ctx = new (window.AudioContext||window.webkitAudioContext)(); }catch(e){} }
          if(this.ctx && this.ctx.state==='suspended') this.ctx.resume(); return this.ctx; },
    tone(f, at, d, type, g){ const c=this.ac(); if(!c) return;
      const o=c.createOscillator(), v=c.createGain(); o.type=type||'sine'; o.frequency.value=f;
      const t=c.currentTime+at;
      v.gain.setValueAtTime(.0001,t); v.gain.exponentialRampToValueAtTime(g||.07,t+.012);
      v.gain.exponentialRampToValueAtTime(.0001,t+d);
      o.connect(v).connect(c.destination); o.start(t); o.stop(t+d+.03); },
    play(n){ if(!this.on) return;
      if(n==='add'){ this.tone(740,0,.09,'triangle',.07); this.tone(988,.055,.1,'triangle',.06); }
      else if(n==='del'){ this.tone(392,0,.08,'sine',.06); this.tone(262,.06,.12,'sine',.05); }
      else if(n==='open'){ this.tone(523,0,.06,'sine',.045); }
      else if(n==='ok'){ this.tone(523,0,.12,'triangle',.07); this.tone(659,.1,.12,'triangle',.07); this.tone(784,.2,.24,'triangle',.08); }
      else if(n==='err'){ this.tone(196,0,.16,'sawtooth',.05); this.tone(147,.12,.2,'sawtooth',.05); }
    }
  };
  const sBtn = document.getElementById('mqSound');
  function sync(){ if(!sBtn) return;
    sBtn.innerHTML = `<i class="bi ${S.on?'bi-volume-up-fill':'bi-volume-x-fill'}"></i>`;
    sBtn.setAttribute('aria-pressed', S.on);
    sBtn.title = S.on ? 'Suara: aktif — klik untuk bisukan' : 'Suara: nonaktif — klik untuk aktifkan';
    sBtn.classList.toggle('muted', !S.on);
  }
  if (sBtn) sBtn.addEventListener('click', ()=>{ S.set(!S.on); if(S.on) S.play('open'); MQ.toast(S.on?'Suara diaktifkan':'Suara dibisukan','info',{ms:1600}); });
  sync();

  /* Reveal bertahap */
  const io = new IntersectionObserver(es=>es.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('show'); io.unobserve(e.target);} }),{threshold:.12});
  document.querySelectorAll('.reveal').forEach((el,i)=>{ el.style.transitionDelay=(Math.min(i,8)*60)+'ms'; io.observe(el); });

  /* Count-up statistik */
  document.querySelectorAll('[data-count]').forEach(el=>{
    const target=+el.dataset.count||0, rp=el.dataset.rp==='1';
    const ob=new IntersectionObserver(es=>{ if(!es[0].isIntersecting) return; ob.disconnect();
      if(RM){ el.textContent = rp?MQ.rupiah(target):fmt.format(target); return; }
      const t0=performance.now(), D=900;
      const step=t=>{ const p=Math.min(1,(t-t0)/D), e=1-Math.pow(1-p,3), v=Math.round(target*e);
        el.textContent = rp?MQ.rupiah(v):fmt.format(v); if(p<1) requestAnimationFrame(step); };
      requestAnimationFrame(step);
    },{threshold:.4}); ob.observe(el);
  });

  /* Sidebar: Esc, swipe, reset saat resize */
  addEventListener('keydown', e=>{ if(e.key==='Escape') setSidebar(false); });
  let sx=null, sy=null;
  addEventListener('touchstart', e=>{ if(innerWidth>=992) return; const t=e.touches[0]; sx=t.clientX; sy=t.clientY; }, {passive:true});
  addEventListener('touchend', e=>{ if(sx===null) return; const t=e.changedTouches[0], dx=t.clientX-sx, dy=t.clientY-sy;
    if(Math.abs(dx)>60 && Math.abs(dx)>Math.abs(dy)*1.4){
      if(dx<0 && document.body.classList.contains('sidebar-open')) setSidebar(false);
      else if(dx>0 && sx<28 && !document.body.classList.contains('sidebar-open') && !document.body.classList.contains('cart-open')) setSidebar(true);
    } sx=null; }, {passive:true});
  matchMedia('(min-width:992px)').addEventListener('change', e=>{ if(e.matches) setSidebar(false); });
})();
</script>
</body>
</html>
<div class="pos-grid">
  <div>
    <div class="card p-2 mb-2">
      <input type="search" id="cariPos" class="form-control form-control-sm" placeholder="🔍 Cari menu...">
      <div class="chips-wrap mt-2">
        <button class="chip active" data-kat="semua" onclick="setKatPos(this)">Semua</button>
        <?php foreach ($posKategori as $kid => $nm): ?><button class="chip" data-kat="<?= $kid ?>" onclick="setKatPos(this)"><?= e($nm) ?></button><?php endforeach; ?>
      </div>
    </div>
    <div class="row g-2 row-cols-2 row-cols-sm-3 row-cols-md-4" id="posGrid">
      <?php foreach ($posMenu as $m): ?>
      <div class="col pos-col" data-nama="<?= e(mb_strtolower($m['nama'])) ?>" data-kat="<?= $m['kid'] ?>">
        <div class="pos-item" onclick="add(<?= $m['id'] ?>)">
          <?php if ($m['foto']): ?><img src="<?= UPLOAD_URL ?>/menu/<?= e($m['foto']) ?>" loading="lazy"><?php else: ?><div class="pos-ph">🍽️</div><?php endif; ?>
          <div class="nm"><?= e($m['nama']) ?></div><div class="hg"><?= rupiah($m['harga']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$posMenu): ?><div class="col-12 text-center text-muted py-5">Belum ada menu tersedia. Minta pemilik menambahkan menu.</div><?php endif; ?>
    </div>
  </div>

  <div>
    <form id="formBayar" method="post" action="<?= url('kasir/simpan') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="items" id="hItems" value="">
      <div class="card cart-panel">
        <div class="card-body p-3">
          <div class="cart-head d-flex align-items-center justify-content-between" onclick="toggleCart()">
            <span class="fw-bold">🛒 Keranjang <span class="badge bg-primary" id="cartCount">0</span></span>
            <i class="bi bi-chevron-up d-lg-none"></i>
          </div>
          <div class="cart-body mt-2">
            <div id="cartItems" class="mb-2"><div class="text-muted small text-center py-3">Keranjang kosong</div></div>
            <div class="d-flex justify-content-between fw-bold mb-2"><span>Total</span><span id="totalTxt">Rp0</span></div>
            <label class="form-label small mb-1">Metode Bayar</label>
            <select name="metode" id="metode" class="form-select form-select-sm mb-2">
              <option value="tunai">💵 Tunai</option><option value="qris">📱 QRIS</option><option value="debit">💳 Debit/Kartu</option>
            </select>
            <label class="form-label small mb-1">Uang Diterima (Rp)</label>
            <input type="number" name="bayar" id="bayar" class="form-control form-control-sm mb-2" min="0" placeholder="0">
            <div class="d-flex justify-content-between small mb-3"><span>Kembalian</span><span class="fw-bold" id="kembalianTxt">Rp0</span></div>
            <button type="button" class="btn btn-success w-100 fw-semibold" onclick="checkout()"><i class="bi bi-check2-circle me-1"></i>Proses Pembayaran</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
const menuData = <?= json_encode($menuJson) ?>;
const cart = {};
let katPos = 'semua';
function setKatPos(el){ katPos = el.dataset.kat; document.querySelectorAll('.chip').forEach(c=>c.classList.toggle('active',c===el)); filterPos(); }
document.getElementById('cariPos').addEventListener('input', filterPos);
function filterPos(){
  const t = document.getElementById('cariPos').value.toLowerCase();
  document.querySelectorAll('.pos-col').forEach(c=>{
    c.style.display = (c.dataset.nama.includes(t) && (katPos==='semua'||c.dataset.kat===katPos)) ? '' : 'none';
  });
}
function toggleCart(){ document.querySelector('.cart-panel').classList.toggle('open'); }
function add(id){ cart[id]=(cart[id]||0)+1; render(); document.querySelector('.cart-panel').classList.add('open'); }
function ch(id,d){ cart[id]=(cart[id]||0)+d; if(cart[id]<=0) delete cart[id]; render(); }
function rp(n){ return 'Rp'+Number(n).toLocaleString('id-ID'); }
function totalNow(){ let t=0; for(const id in cart) t+=menuData[id].harga*cart[id]; return t; }
function render(){
  let html='', n=0;
  for(const id in cart){ const m=menuData[id], q=cart[id], sub=m.harga*q; n+=q;
    html += `<div class="cart-line"><div class="flex-grow-1">${m.nama}<br><small class="text-muted">${rp(m.harga)} × ${q}</small></div>
      <div class="d-flex align-items-center gap-1">
        <button type="button" class="qty-btn" onclick="ch(${id},-1)">−</button>
        <span style="min-width:20px;text-align:center">${q}</span>
        <button type="button" class="qty-btn" onclick="ch(${id},1)">+</button></div>
      <div style="min-width:72px;text-align:right" class="fw-semibold">${rp(sub)}</div></div>`; }
  document.getElementById('cartItems').innerHTML = html || '<div class="text-muted small text-center py-3">Keranjang kosong</div>';
  document.getElementById('cartCount').textContent = n;
  const t = totalNow();
  document.getElementById('totalTxt').textContent = rp(t);
  hitungKembalian();
}
function hitungKembalian(){
  const bayar = parseInt(document.getElementById('bayar').value || 0, 10);
  document.getElementById('kembalianTxt').textContent = rp(Math.max(0, bayar - totalNow()));
}
document.getElementById('bayar').addEventListener('input', hitungKembalian);
function checkout(){
  if (!Object.keys(cart).length) { alert('Keranjang masih kosong'); return; }
  const total = totalNow();
  const metode = document.getElementById('metode').value;
  let bayar = parseInt(document.getElementById('bayar').value || 0, 10);
  if (metode !== 'tunai') bayar = total;
  if (metode === 'tunai' && bayar < total) { alert('Uang bayar kurang!'); return; }
  document.getElementById('bayar').value = bayar;
  document.getElementById('hItems').value = JSON.stringify(Object.keys(cart).map(id=>({id:parseInt(id,10), qty:cart[id]})));
  document.getElementById('formBayar').submit();
}
</script>
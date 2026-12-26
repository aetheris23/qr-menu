<?php
/** @var array $posMenu @var array $posKategori @var array $user */
$posMenu = $posMenu ?? [];
$posKategori = $posKategori ?? [];
$judul = $judul ?? 'Kasir (POS)';
$ownerId = (int)($user['id'] ?? 0);
$isKasir = class_exists('\Core\Auth') && \Core\Auth::isKasir();
// Sesuaikan dengan route POST di routes/web.php (mis. kasir/store / kasir/simpan).
$storeUrl = url('kasir/store');

$csrfToken = '';
if (function_exists('csrf_token')) {
    $csrfToken = (string)csrf_token();
} elseif (method_exists('\Core\Csrf', 'token')) {
    $csrfToken = (string)\Core\Csrf::token();
} elseif (method_exists('\Core\Csrf', 'get')) {
    $csrfToken = (string)\Core\Csrf::get();
} else {
    foreach (['csrf_token', 'csrf', '_token', 'token'] as $k) {
        if (!empty($_SESSION[$k])) { $csrfToken = (string)$_SESSION[$k]; break; }
    }
}

if (!function_exists('pos_emoji')) {
    function pos_emoji(string $n): string {
        $n = mb_strtolower($n);
        foreach (['geprek'=>'🌶️','ayam'=>'🍗','sate'=>'🍢','bakso'=>'🍜','mie'=>'🍜','nasi'=>'🍚','burger'=>'🍔','pizza'=>'🍕','roti'=>'🍞','pisang'=>'🍌','kentang'=>'🍟','kopi'=>'☕','teh'=>'🧋','jeruk'=>'🍊','alpukat'=>'🥑','jus'=>'🥤','es'=>'🧊'] as $k => $e) {
            if (str_contains($n, $k)) return $e;
        }
        return '🍽️';
    }
}
?>
<div class="page-kasir" id="posRoot">
<style>
.page-kasir{padding-bottom:96px}
.page-kasir .pos-layout{display:grid;grid-template-columns:minmax(0,1fr);gap:1rem;align-items:start}
.page-kasir .pos-toolbar{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;padding:.8rem;margin-bottom:.9rem;background:#fff;border-radius:1.1rem;box-shadow:0 1px 3px rgba(15,23,42,.06)}
.page-kasir .pos-search{flex:1 1 220px}
.page-kasir .pos-sort{width:auto;min-width:150px;font-size:.85rem}
.page-kasir .chips-wrap{display:flex;gap:.4rem;overflow-x:auto;flex:1 1 100%}
.page-kasir .chip{border:1.5px solid #c7d2fe;background:#fff;color:#4338ca;border-radius:50rem;padding:.3rem .8rem;font-size:.8rem;font-weight:700;white-space:nowrap;cursor:pointer}
.page-kasir .chip.active{background:linear-gradient(135deg,#4f46e5,#7c3aed);border-color:#4f46e5;color:#fff}
.page-kasir .pos-items{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.7rem}
.page-kasir .pos-item{border:1px solid #e2e8f0;border-radius:.9rem;background:#fff;padding:.5rem;display:flex;flex-direction:column;gap:.28rem;text-align:left;cursor:pointer;transition:.2s;font:inherit;color:inherit;width:100%}
.page-kasir .pos-item:hover{border-color:#4f46e5;transform:translateY(-3px);box-shadow:0 8px 18px rgba(15,23,42,.12)}
.page-kasir .pos-item:active{transform:scale(.97)}
.page-kasir .pos-ph{width:100%;height:76px;border-radius:.6rem;background:linear-gradient(135deg,#fde68a,#fdba74);display:flex;align-items:center;justify-content:center;font-size:1.7rem}
.page-kasir .pos-item .nm{font-size:.82rem;font-weight:600;line-height:1.25;height:2.5em;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.page-kasir .pos-item .hg{font-size:.82rem;color:#c2410c;font-weight:800}
.page-kasir .pos-item .kat{font-size:.66rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.07em}
.page-kasir .pos-item:disabled{filter:grayscale(1);opacity:.55;cursor:not-allowed}
.page-kasir .pos-empty{grid-column:1/-1;text-align:center;padding:2.4rem 1rem;border:2px dashed #e2e8f0;border-radius:1rem;background:#fff;color:#64748b}
.page-kasir .pos-empty span{font-size:2.4rem;display:block;margin-bottom:.4rem}
/* Tombol mengambang + scrim: hanya HP */
.page-kasir .pos-fab{position:fixed;right:1rem;bottom:calc(1rem + env(safe-area-inset-bottom));z-index:1035;border:0;border-radius:50rem;background:linear-gradient(135deg,#ea580c,#f59e0b);color:#fff;font-weight:800;padding:.7rem 1.2rem;box-shadow:0 12px 30px rgba(234,88,12,.4);display:flex;align-items:center;gap:.6rem;cursor:pointer}
.page-kasir .pos-fab .badge{background:#fff;color:#c2410c;border-radius:50rem;font-size:.75rem}
.page-kasir .cart-scrim{position:fixed;inset:0;background:rgba(15,23,42,.5);backdrop-filter:blur(2px);z-index:1040;opacity:0;pointer-events:none;transition:.25s}
.page-kasir.cart-open .cart-scrim{opacity:1;pointer-events:auto}
/* Keranjang: popup bawah di HP */
.page-kasir .cart-pop{position:fixed;z-index:1045;left:50%;bottom:0;transform:translate(-50%,105%);width:min(430px,100%);max-height:82vh;background:#fff;border-radius:1.2rem 1.2rem 0 0;box-shadow:0 -12px 40px rgba(15,23,42,.3);display:flex;flex-direction:column;overflow:hidden;transition:transform .3s cubic-bezier(.2,.7,.3,1)}
.page-kasir.cart-open .cart-pop{transform:translate(-50%,0)}
.page-kasir .cart-head{display:flex;align-items:center;gap:.6rem;padding:.9rem 1rem;border-bottom:1px solid #e2e8f0;flex-shrink:0}
.page-kasir .cart-head .t{font-weight:800}
.page-kasir .cart-head .close{margin-left:auto;border:0;background:#f1f5f9;border-radius:.6rem;width:32px;height:32px;cursor:pointer}
.page-kasir .cart-lines{overflow-y:auto;padding:.4rem 1rem;flex:1 1 auto;min-height:40px}
.page-kasir .cart-line{display:grid;grid-template-columns:38px minmax(0,1fr) auto 22px;gap:.55rem;align-items:center;padding:.5rem 0;border-bottom:1px dashed #e2e8f0;font-size:.85rem}
.page-kasir .cl-thumb{width:38px;height:38px;border-radius:.6rem;background:linear-gradient(135deg,#fde68a,#fdba74);display:flex;align-items:center;justify-content:center;font-size:1.15rem}
.page-kasir .cl-nm{font-weight:600;font-size:.82rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.page-kasir .cl-hg{color:#64748b;font-size:.72rem}
.page-kasir .qty-box{display:inline-flex;align-items:center;gap:.3rem}
.page-kasir .qty-btn{width:26px;height:26px;border-radius:.5rem;border:1px solid #e2e8f0;background:#fff;cursor:pointer;font-weight:800}
.page-kasir .qty-btn:hover{background:#4f46e5;color:#fff}
.page-kasir .cl-total{font-weight:800;font-size:.8rem}
.page-kasir .cart-x{border:0;background:none;color:#94a3b8;cursor:pointer}
.page-kasir .cart-x:hover{color:#b91c1c}
.page-kasir .cart-empty{text-align:center;padding:1.1rem .8rem;color:#64748b;flex:0 1 auto;min-height:0;overflow:auto}
.page-kasir .cart-empty span{font-size:1.9rem;display:block}
.page-kasir .cart-foot{border-top:1px solid #e2e8f0;padding:.8rem 1rem 1rem;flex:0 1 auto;min-height:0;overflow:auto}
.page-kasir .sum-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem}
.page-kasir .sum-total strong{font-size:1.2rem;font-weight:800}
.page-kasir .pay-seg{display:grid;grid-template-columns:repeat(3,1fr);gap:.4rem;margin:.4rem 0}
.page-kasir .pay-opt{border:1.5px solid #e2e8f0;background:#fff;border-radius:.7rem;padding:.45rem .2rem;font-size:.72rem;font-weight:700;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:.15rem}
.page-kasir .pay-opt.active{border-color:#4f46e5;background:#eef2ff;color:#4338ca}
.page-kasir .cash-chips{display:flex;gap:.35rem;flex-wrap:wrap;margin:.45rem 0}
.page-kasir .cash-chip{border:1px solid #c7d2fe;background:#eef2ff;color:#4338ca;border-radius:50rem;font-size:.72rem;font-weight:700;padding:.22rem .65rem;cursor:pointer}
.page-kasir .btn-bayar{width:100%;border:0;border-radius:.8rem;padding:.78rem;color:#fff;font-weight:800;background:linear-gradient(135deg,#ea580c,#f59e0b);box-shadow:0 10px 24px rgba(234,88,12,.35)}
.page-kasir .btn-bayar:disabled{background:#cbd5e1;box-shadow:none;cursor:not-allowed}
.page-kasir .kembali-ok{color:#15803d}.page-kasir .kembali-short{color:#b91c1c}
/* Laptop / PC: keranjang jadi panel samping, tanpa scrim & tanpa popup */
@media (min-width:768px){
  .page-kasir{padding-bottom:0}
  .page-kasir .pos-layout{grid-template-columns:minmax(0,1fr) 340px}
  .page-kasir .pos-fab,.page-kasir .cart-scrim{display:none}
  .page-kasir .cart-pop{position:sticky;top:84px;left:auto;right:auto;bottom:auto;transform:none;width:auto;max-height:calc(100vh - 110px);border-radius:1.1rem;box-shadow:0 1px 3px rgba(15,23,42,.08),0 12px 32px rgba(15,23,42,.08);opacity:1;pointer-events:auto;transition:none}
  .page-kasir .cart-head .close{display:none}
}
@media (min-width:1200px){ .page-kasir .pos-layout{grid-template-columns:minmax(0,1fr) 370px} }
@media (max-width:420px){ .page-kasir .pos-items{grid-template-columns:repeat(2,minmax(0,1fr));gap:.55rem} }
</style>

<div class="pos-layout">
  <div class="min-w-0">
    <div class="pos-toolbar">
      <div class="input-group pos-search">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" id="posSearch" class="form-control" placeholder="Cari menu…  ( / )" autocomplete="off">
      </div>
      <select id="posSort" class="form-select pos-sort">
        <option value="default">Urutan asli</option>
        <option value="nama">Nama A–Z</option>
        <option value="murah">Harga termurah</option>
        <option value="mahal">Harga termahal</option>
      </select>
      <div class="chips-wrap" id="posCats">
        <button type="button" class="chip active" data-id="0">Semua</button>
        <?php foreach ($posKategori as $kid => $kn): ?>
        <button type="button" class="chip" data-id="<?= (int)$kid ?>"><?= e($kn) ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <div id="posGrid" class="pos-items">
      <?php if ($posMenu): ?>
        <?php foreach ($posMenu as $m): ?>
        <button type="button" class="pos-item" data-id="<?= (int)$m['id'] ?>" data-k="<?= (int)$m['kid'] ?>" data-nama="<?= e($m['nama']) ?>" data-harga="<?= (int)$m['harga'] ?>">
          <span class="pos-ph"><?= pos_emoji($m['nama']) ?></span>
          <span class="nm"><?= e($m['nama']) ?></span>
          <span class="hg">Rp<?= number_format($m['harga'], 0, ',', '.') ?></span>
          <span class="kat"><?= e($m['kategori']) ?></span>
        </button>
        <?php endforeach; ?>
      <?php else: ?>
      <div class="pos-empty">
        <span>🍽️</span>
        <p class="fw-bold mb-1">Belum ada menu tersedia.</p>
        <?php if (!$isKasir): ?>
          <a href="<?= url('menu') ?>" class="btn btn-primary btn-sm mt-2"><i class="bi bi-plus-lg"></i> Tambah Menu</a>
        <?php else: ?>
          <small>Minta pemilik menambahkan menu.</small>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <form method="post" action="<?= e($storeUrl) ?>" id="posForm" class="cart-pop" role="dialog" aria-label="Keranjang">
    <?php if (function_exists('csrf_field')): ?>
      <?= csrf_field() ?>
    <?php endif; ?>
    <?php if ($csrfToken !== ''): ?>
    <input type="hidden" name="_token" value="<?= e($csrfToken) ?>">
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
    <?php endif; ?>
    <input type="hidden" name="items" id="fItems" value="[]">
    <input type="hidden" name="metode" id="fMetode" value="tunai">
    <input type="hidden" name="bayar" id="fBayar" value="0">

    <div class="cart-head">
      <span class="t"><i class="bi bi-cart3 text-primary"></i> Keranjang <span class="badge bg-primary" id="cartBadge">0</span></span>
      <button type="button" class="close" id="cartClose" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="cart-lines" id="cartLines" hidden></div>
    <div class="cart-empty" id="cartEmpty"><span>🧺</span><p class="fw-bold mb-0">Keranjang kosong</p><small>Ketuk menu untuk menambahkan.</small></div>
    <div class="cart-foot">
      <div class="sum-row sum-total"><span class="text-muted fw-semibold">Total</span><strong id="cartTotal">Rp0</strong></div>
      <div class="pay-seg">
        <button type="button" class="pay-opt active" data-metode="tunai"><span>💵</span>Tunai</button>
        <button type="button" class="pay-opt" data-metode="qris"><span>📱</span>QRIS</button>
        <button type="button" class="pay-opt" data-metode="debit"><span>💳</span>Debit</button>
      </div>
      <div id="cashBlock">
        <div class="input-group">
          <span class="input-group-text">Rp</span>
          <input type="text" id="cashInput" class="form-control" inputmode="numeric" placeholder="Uang diterima" autocomplete="off">
        </div>
        <div class="cash-chips">
          <button type="button" class="cash-chip" data-val="pas">Uang Pas</button>
          <button type="button" class="cash-chip" data-val="20000">20rb</button>
          <button type="button" class="cash-chip" data-val="50000">50rb</button>
          <button type="button" class="cash-chip" data-val="100000">100rb</button>
        </div>
        <div class="sum-row"><span class="text-muted small fw-semibold" id="kembaliLbl">Kembalian</span><strong id="kembaliVal" class="kembali-ok">Rp0</strong></div>
      </div>
      <button type="submit" id="btnBayar" class="btn-bayar" disabled><i class="bi bi-lightning-charge-fill"></i> Proses Pembayaran</button>
    </div>
  </form>
</div>

<button type="button" class="pos-fab" id="cartFab" aria-haspopup="dialog">
  <i class="bi bi-cart3 fs-5"></i>
  <span id="fabTotal">Rp0</span>
  <span class="badge" id="fabCount">0</span>
</button>
<div class="cart-scrim" id="cartScrim"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const MQL = window.MQ || {
    rupiah: n => 'Rp' + new Intl.NumberFormat('id-ID').format(Math.round(+n || 0)),
    angka:  n => new Intl.NumberFormat('id-ID').format(Math.round(+n || 0)),
    toast: m => console.info(m), sound: { play(){} }
  };
  const $ = id => document.getElementById(id);
  const root = $('posRoot'), grid = $('posGrid'), fab = $('cartFab'), scrim = $('cartScrim');
  const lines = $('cartLines'), empty = $('cartEmpty'), badge = $('cartBadge');
  const STORE = 'mq_cart_<?= $ownerId ?>';
  const isMobile = () => matchMedia('(max-width:767.98px)').matches;
  let cart = new Map(), metode = 'tunai', bayar = 0, q = '', cat = 0, sort = 'default';
  const total = () => [...cart.values()].reduce((s,l) => s + l.harga*l.qty, 0);
  const count = () => [...cart.values()].reduce((s,l) => s + l.qty, 0);
  const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  function save(){ try{ localStorage.setItem(STORE, JSON.stringify({m:metode,b:bayar,i:[...cart.values()].map(l=>[l.id,l.qty,l.nama,l.harga])})); }catch(e){} }
  function load(){ try{ const d = JSON.parse(localStorage.getItem(STORE)||'null'); if(!d) return;
    metode = ['tunai','qris','debit'].includes(d.m)?d.m:'tunai'; bayar = Math.max(0, parseInt(d.b)||0);
    (d.i||[]).forEach(([id,qty,nama,harga]) => cart.set(id,{id,qty:Math.min(99,Math.max(1,qty|0)),nama,harga}));
  }catch(e){} }

  function renderGrid(){
    const items = [...grid.querySelectorAll('.pos-item')];
    items.forEach(el => {
      const ok = (cat===0 || +el.dataset.k===cat) && (!q || el.dataset.nama.toLowerCase().includes(q));
      el.style.display = ok ? '' : 'none';
    });
    if (sort!=='default'){
      const vis = items.filter(el => el.style.display!=='none');
      vis.sort((a,b) => sort==='nama' ? a.dataset.nama.localeCompare(b.dataset.nama,'id')
        : sort==='murah' ? a.dataset.harga-b.dataset.harga : b.dataset.harga-a.dataset.harga);
      vis.forEach(el => grid.appendChild(el));
    }
  }
  function renderCart(){
    const t = total(), n = count();
    badge.textContent = n; $('fabCount').textContent = n; $('fabTotal').textContent = MQL.rupiah(t); $('cartTotal').textContent = MQL.rupiah(t);
    empty.hidden = n>0; lines.hidden = n===0;
    lines.innerHTML = [...cart.values()].map(l => `<div class="cart-line" data-id="${l.id}">
      <span class="cl-thumb">🍽️</span>
      <span><span class="cl-nm">${esc(l.nama)}</span><br><span class="cl-hg">${MQL.rupiah(l.harga)}</span></span>
      <span><span class="qty-box"><button type="button" class="qty-btn" data-act="dec">−</button><span>${l.qty}</span><button type="button" class="qty-btn" data-act="inc">+</button></span><br><span class="cl-total">${MQL.rupiah(l.harga*l.qty)}</span></span>
      <button type="button" class="cart-x" data-act="rm"><i class="bi bi-x"></i></button></div>`).join('');
    document.querySelectorAll('.pay-opt').forEach(b => b.classList.toggle('active', b.dataset.metode===metode));
    $('cashBlock').hidden = metode!=='tunai';
    const kurang = metode==='tunai' && bayar < t;
    if (metode==='tunai'){ $('kembaliLbl').textContent = kurang?'Kurang':'Kembalian';
      $('kembaliVal').textContent = MQL.rupiah(Math.abs(t-bayar));
      $('kembaliVal').className = kurang?'kembali-short':'kembali-ok'; }
    $('btnBayar').disabled = n===0 || kurang;
    $('fItems').value = JSON.stringify([...cart.values()].map(l => ({id:l.id, qty:l.qty})));
    $('fMetode').value = metode;
    $('fBayar').value = metode==='tunai' ? bayar : t;
    save();
  }
  function setCart(open){ if (isMobile()) root.classList.toggle('cart-open', open); }
  fab.addEventListener('click', () => setCart(true));
  scrim.addEventListener('click', () => setCart(false));
  $('cartClose').addEventListener('click', () => setCart(false));
  addEventListener('keydown', e => { if (e.key==='Escape') setCart(false); });
  matchMedia('(min-width:768px)').addEventListener('change', e => { if (e.matches) root.classList.remove('cart-open'); });

  grid.addEventListener('click', e => {
    const b = e.target.closest('.pos-item'); if (!b || b.disabled) return;
    const id = +b.dataset.id;
    const l = cart.get(id) || {id, qty:0, nama:b.dataset.nama, harga:+b.dataset.harga};
    if (l.qty>=99){ MQL.toast('Maksimal 99 per item.','warning'); return; }
    l.qty++; cart.set(id,l); renderCart(); MQL.sound.play('add');
  });
  lines.addEventListener('click', e => {
    const b = e.target.closest('[data-act]'); if (!b) return;
    const id = +b.closest('.cart-line').dataset.id, l = cart.get(id); if (!l) return;
    if (b.dataset.act==='inc'){ if(l.qty>=99) return; l.qty++; }
    else if (b.dataset.act==='dec'){ l.qty--; if (l.qty<=0){ cart.delete(id); renderCart(); return; } }
    else cart.delete(id);
    renderCart();
  });
  document.querySelectorAll('.pay-opt').forEach(b => b.addEventListener('click', () => { metode=b.dataset.metode; renderCart(); }));
  $('cashInput').addEventListener('input', e => { bayar = Math.min(999999999, parseInt(e.target.value.replace(/\D/g,''))||0); e.target.value = bayar?MQL.angka(bayar):''; renderCart(); });
  document.querySelectorAll('.cash-chip').forEach(c => c.addEventListener('click', () => { bayar = c.dataset.val==='pas'?total():+c.dataset.val; $('cashInput').value = bayar?MQL.angka(bayar):''; renderCart(); }));
  let deb;
  $('posSearch').addEventListener('input', e => { clearTimeout(deb); deb=setTimeout(()=>{ q=e.target.value.trim().toLowerCase(); renderGrid(); },120); });
  $('posSort').addEventListener('change', e => { sort=e.target.value; renderGrid(); });
  $('posCats').addEventListener('click', e => { const c=e.target.closest('.chip'); if(!c) return; cat=+c.dataset.id;
    document.querySelectorAll('#posCats .chip').forEach(x=>x.classList.toggle('active',x===c)); renderGrid(); });
  addEventListener('keydown', e => { if (e.key==='/' && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)){ e.preventDefault(); $('posSearch').focus(); } });

  load();
  $('cashInput').value = bayar?MQL.angka(bayar):'';
  renderGrid(); renderCart();
});
</script>
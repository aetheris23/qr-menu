<?php
/** @var array $today @var array $list @var array $user */
$today = $today ?? ['t' => 0, 'n' => 0];
$list  = $list ?? [];
$judul = $judul ?? 'Riwayat Transaksi';
$bodyClass = 'page-riwayat';
$isKasir = class_exists('\Core\Auth') && \Core\Auth::isKasir();

$omzet = (int)($today['t'] ?? 0);
$jml   = (int)($today['n'] ?? 0);
$rata  = $jml ? (int)round($omzet / $jml) : 0;

$rows = [];
foreach ($list as $r) {
    $ts = strtotime($r['created_at'] ?? 'now');
    $rows[] = [
        'id'      => (int)$r['id'],
        'kode'    => (string)$r['kode'],
        'metode'  => $r['metode'] ?: 'tunai',
        'total'   => (int)$r['total'],
        'kasir'   => $r['kasir'] ?: 'Pemilik',
        'ts'      => date('c', $ts),
        'tanggal' => date('d/m/Y', $ts),
        'jam'     => date('H:i', $ts),
        'url'     => url('kasir/struk') . '?id=' . (int)$r['id'],
    ];
}
$metodeLbl = ['tunai' => '💵 Tunai', 'qris' => '📱 QRIS', 'debit' => '💳 Debit/Kartu'];

function rw_row_html(array $r, array $metodeLbl): string {
    $met = $r['metode'] ?: 'tunai';
    return '<tr>'
        . '<td data-th="Kode"><span class="kode-chip">' . e($r['kode']) . '</span></td>'
        . '<td data-th="Waktu"><div class="text-nowrap">' . e($r['tanggal']) . ' <small class="text-muted">' . e($r['jam']) . '</small></div></td>'
        . '<td data-th="Kasir">' . e($r['kasir']) . '</td>'
        . '<td data-th="Metode"><span class="m-badge ' . e($met) . '">' . ($metodeLbl[$met] ?? $met) . '</span></td>'
        . '<td data-th="Total"><strong class="text-nowrap">Rp' . number_format($r['total'], 0, ',', '.') . '</strong></td>'
        . '<td data-th="Struk"><a class="btn btn-sm btn-outline-primary" href="' . e($r['url']) . '"><i class="bi bi-receipt"></i> Lihat</a></td>'
        . '</tr>';
}
?>
<style>
.page-riwayat .stat-card{border:0;border-radius:1.1rem;background:#fff;padding:1.05rem;box-shadow:0 1px 3px rgba(15,23,42,.06);transition:.25s;height:100%}
.page-riwayat .stat-card:hover{transform:translateY(-4px);box-shadow:0 16px 32px rgba(15,23,42,.12)}
.page-riwayat .stat-ico{width:46px;height:46px;border-radius:.9rem;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.25rem;background:linear-gradient(135deg,var(--g1),var(--g2));flex-shrink:0}
.page-riwayat .stat-num{font-size:1.5rem;font-weight:800;line-height:1.15;font-variant-numeric:tabular-nums}
.page-riwayat .stat-lbl{color:#64748b;font-size:.78rem;font-weight:600}
.page-riwayat .riwayat-tools{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;padding:.8rem;margin-bottom:.9rem;background:#fff;border-radius:1.1rem;box-shadow:0 1px 3px rgba(15,23,42,.06)}
.page-riwayat .rt-search{flex:1 1 200px}
.page-riwayat .rt-select{width:auto;min-width:130px;font-size:.85rem}
.page-riwayat .chips-wrap{display:flex;gap:.4rem;overflow-x:auto}
.page-riwayat .chip{border:1.5px solid #c7d2fe;background:#fff;color:#4338ca;border-radius:50rem;padding:.3rem .8rem;font-size:.8rem;font-weight:700;white-space:nowrap;cursor:pointer}
.page-riwayat .chip.active{background:linear-gradient(135deg,#4f46e5,#7c3aed);border-color:#4f46e5;color:#fff}
.page-riwayat .kode-chip{font-family:ui-monospace,Consolas,monospace;background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;padding:.15rem .5rem;border-radius:.5rem;font-size:.76rem;font-weight:700;white-space:nowrap}
.page-riwayat .m-badge{display:inline-flex;align-items:center;gap:.3rem;font-size:.72rem;font-weight:700;padding:.22rem .6rem;border-radius:50rem;border:1px solid;white-space:nowrap}
.page-riwayat .m-badge.tunai{background:#f0fdf4;color:#15803d;border-color:#bbf7d0}
.page-riwayat .m-badge.qris{background:#eef2ff;color:#4338ca;border-color:#c7d2fe}
.page-riwayat .m-badge.debit{background:#f0f9ff;color:#0369a1;border-color:#bae6fd}
.page-riwayat .empty-box{text-align:center;padding:2.4rem 1rem;border:2px dashed #e2e8f0;border-radius:1rem;color:#64748b}
.page-riwayat .empty-box .em{font-size:2.4rem;display:block;margin-bottom:.5rem}
.page-riwayat .modern-card{background:#fff;border-radius:1.1rem;box-shadow:0 1px 3px rgba(15,23,42,.06)}
@media (max-width:575.98px){
  .page-riwayat .tbl-riwayat thead{display:none}
  .page-riwayat .tbl-riwayat,.page-riwayat .tbl-riwayat tbody,.page-riwayat .tbl-riwayat tr,.page-riwayat .tbl-riwayat td{display:block;width:100%}
  .page-riwayat .tbl-riwayat tr{background:#fff;border:1px solid #e2e8f0;border-radius:.9rem;margin-bottom:.6rem;padding:.55rem .85rem;box-shadow:0 1px 3px rgba(15,23,42,.06)}
  .page-riwayat .tbl-riwayat td{display:flex;justify-content:space-between;align-items:center;gap:.8rem;padding:.3rem 0;border:0;font-size:.86rem;text-align:right}
  .page-riwayat .tbl-riwayat td::before{content:attr(data-th);color:#64748b;font-weight:700;font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;text-align:left}
  .page-riwayat .tbl-riwayat td[data-th="Struk"]{justify-content:flex-end}
  .page-riwayat .tbl-riwayat td[data-th="Struk"]::before{content:none}
  .page-riwayat .tbl-riwayat tr.tr-empty{border:0;box-shadow:none;background:transparent}
  .page-riwayat .tbl-riwayat tr.tr-empty td{display:block;text-align:center}
  .page-riwayat .tbl-riwayat tr.tr-empty td::before{content:none}
}
</style>

<div class="row g-3 mb-3">
    <?php
    $statCards = [
        ['bi-cash-coin', '#f59e0b', '#ea580c', 'Omzet Hari Ini', $omzet, true],
        ['bi-receipt-cutoff', '#6366f1', '#a855f7', 'Transaksi Hari Ini', $jml, false],
        ['bi-graph-up-arrow', '#0ea5e9', '#6366f1', 'Rata-rata / Transaksi', $rata, true],
    ];
    foreach ($statCards as [$ico, $g1, $g2, $lbl, $val, $rp]): ?>
    <div class="col-6 col-xl-4">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-ico" style="--g1:<?= $g1 ?>;--g2:<?= $g2 ?>"><i class="bi <?= $ico ?>"></i></div>
            <div class="min-w-0">
                <div class="stat-num text-truncate" data-count="<?= (int)$val ?>" data-rp="<?= $rp ? '1' : '0' ?>"><?= $rp ? 'Rp' . number_format($val, 0, ',', '.') : number_format($val, 0, ',', '.') ?></div>
                <div class="stat-lbl"><?= $lbl ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="riwayat-tools">
    <div class="input-group rt-search">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="search" id="rSearch" class="form-control" placeholder="Cari kode / kasir…" autocomplete="off" aria-label="Cari transaksi">
    </div>
    <div class="chips-wrap" id="rMetode">
        <button type="button" class="chip active" data-m="all">Semua</button>
        <button type="button" class="chip" data-m="tunai">💵 Tunai</button>
        <button type="button" class="chip" data-m="qris">📱 QRIS</button>
        <button type="button" class="chip" data-m="debit">💳 Debit</button>
    </div>
    <select id="rRange" class="form-select rt-select" aria-label="Rentang waktu">
        <option value="all">Semua waktu</option>
        <option value="today">Hari ini</option>
        <option value="7">7 hari terakhir</option>
        <option value="30">30 hari terakhir</option>
    </select>
    <select id="rSort" class="form-select rt-select" aria-label="Urutkan">
        <option value="new">Terbaru</option>
        <option value="old">Terlama</option>
        <option value="big">Total terbesar</option>
    </select>
    <button type="button" id="rExport" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download"></i> CSV</button>
</div>

<div class="modern-card">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history text-primary"></i> 50 Transaksi Terakhir</h2>
            <span class="text-muted small" id="rCount"><?= count($rows) ?> transaksi</span>
        </div>
        <?php if ($isKasir): ?><span class="m-badge qris mb-2"><i class="bi bi-person-badge"></i> Menampilkan transaksi toko Anda</span><?php endif; ?>
        <?php if ($rows): ?>
        <div class="table-responsive">
            <table class="table tbl-riwayat align-middle mb-0">
                <thead><tr><th>Kode</th><th>Waktu</th><th>Kasir</th><th>Metode</th><th>Total</th><th>Struk</th></tr></thead>
                <tbody id="rBody"><?php foreach ($rows as $r) echo rw_row_html($r, $metodeLbl); ?></tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-box">
            <span class="em">🧾</span>
            <p class="fw-bold mb-1">Belum ada transaksi.</p>
            <small class="text-muted d-block mb-3">Transaksi yang diproses di kasir akan muncul di sini.</small>
            <a href="<?= url('kasir') ?>" class="btn btn-primary btn-sm"><i class="bi bi-cart3"></i> Buka Kasir</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ROWS = <?= json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const MQL = window.MQ || {
        rupiah: n => 'Rp' + new Intl.NumberFormat('id-ID').format(Math.round(+n || 0)),
        toast: (m) => console.info(m),
        sound: { play(){} }
    };
    const fmt = new Intl.NumberFormat('id-ID');
    // count-up statistik
    document.querySelectorAll('.page-riwayat [data-count]').forEach(el => {
        const target = +el.dataset.count || 0, rp = el.dataset.rp === '1';
        const render = v => el.textContent = rp ? 'Rp' + fmt.format(v) : fmt.format(v);
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) { render(target); return; }
        const t0 = performance.now(), D = 800;
        (function step(t){ const p = Math.min(1, (t - t0) / D), e = 1 - Math.pow(1 - p, 3);
            render(Math.round(target * e)); if (p < 1) requestAnimationFrame(step); })(t0);
    });
    if (!ROWS.length) return;

    const LBL = {tunai:'💵 Tunai', qris:'📱 QRIS', debit:'💳 Debit/Kartu'};
    const $ = id => document.getElementById(id);
    const body = $('rBody'), search = $('rSearch'), range = $('rRange'), sortSel = $('rSort'),
          chips = $('rMetode'), countEl = $('rCount'), exportBtn = $('rExport');
    const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    let q = '', met = 'all', rg = 'all', sort = 'new';

    function filtered(){
        const now = Date.now();
        let list = ROWS.filter(r => {
            if (met !== 'all' && r.metode !== met) return false;
            if (q && !(r.kode.toLowerCase().includes(q) || r.kasir.toLowerCase().includes(q) || (LBL[r.metode]||'').toLowerCase().includes(q))) return false;
            if (rg !== 'all'){
                const t = new Date(r.ts).getTime(), d = new Date();
                if (rg === 'today'){ if (new Date(t).toDateString() !== d.toDateString()) return false; }
                else if (now - t > (+rg) * 86400000) return false;
            }
            return true;
        });
        if (sort === 'new') list.sort((a,b) => new Date(b.ts) - new Date(a.ts));
        else if (sort === 'old') list.sort((a,b) => new Date(a.ts) - new Date(a.ts));
        else list.sort((a,b) => b.total - a.total);
        return list;
    }
    function render(){
        const list = filtered();
        countEl.textContent = list.length + ' transaksi';
        body.innerHTML = list.length ? list.map(r => `<tr>
            <td data-th="Kode"><span class="kode-chip">${esc(r.kode)}</span></td>
            <td data-th="Waktu"><div class="text-nowrap">${esc(r.tanggal)} <small class="text-muted">${esc(r.jam)}</small></div></td>
            <td data-th="Kasir">${esc(r.kasir)}</td>
            <td data-th="Metode"><span class="m-badge ${esc(r.metode)}">${LBL[r.metode] || esc(r.metode)}</span></td>
            <td data-th="Total"><strong class="text-nowrap">${MQL.rupiah(r.total)}</strong></td>
            <td data-th="Struk"><a class="btn btn-sm btn-outline-primary" href="${esc(r.url)}"><i class="bi bi-receipt"></i> Lihat</a></td></tr>`).join('')
            : `<tr class="tr-empty"><td colspan="6"><div class="empty-box border-0"><span class="em">🔍</span>Tidak ada transaksi yang cocok dengan filter.<br><button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="rReset">Reset filter</button></div></td></tr>`;
    }
    let deb;
    search.addEventListener('input', () => { clearTimeout(deb); deb = setTimeout(() => { q = search.value.trim().toLowerCase(); render(); }, 120); });
    range.addEventListener('change', () => { rg = range.value; render(); });
    sortSel.addEventListener('change', () => { sort = sortSel.value; render(); });
    chips.addEventListener('click', e => {
        const c = e.target.closest('.chip'); if (!c) return;
        met = c.dataset.m;
        chips.querySelectorAll('.chip').forEach(x => x.classList.toggle('active', x === c));
        render();
    });
    body.addEventListener('click', e => {
        if (e.target.closest('#rReset')){
            q=''; met='all'; rg='all'; sort='new';
            search.value=''; range.value='all'; sortSel.value='new';
            chips.querySelectorAll('.chip').forEach(x => x.classList.toggle('active', x.dataset.m === 'all'));
            render();
        }
    });
    exportBtn.addEventListener('click', () => {
        const list = filtered();
        if (!list.length){ MQL.toast('Tidak ada data untuk diekspor.', 'warning'); return; }
        const csv = '\uFEFF' + ['Kode;Waktu;Kasir;Metode;Total']
            .concat(list.map(r => [r.kode, r.tanggal + ' ' + r.jam, r.kasir, (LBL[r.metode]||r.metode).replace(/[^\w\/ ]/g,'').trim(), r.total].join(';'))).join('\r\n');
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([csv], {type:'text/csv;charset=utf-8'}));
        a.download = 'riwayat-transaksi-<?= date("Ymd") ?>.csv';
        document.body.appendChild(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(a.href), 2000);
        MQL.toast(list.length + ' transaksi diekspor ke CSV.', 'success');
    });
});
</script>
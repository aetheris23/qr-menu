<?php
declare(strict_types=1);
/**
 * MenuQR — lapisan data Kasir/POS (maintenance v2).
 * Dipakai pos.php, riwayat.php, struk.php.
 * - Menggunakan helper db() PDO bawaan aplikasi; bila belum ada,
 *   dibuat dari konstanta DB_HOST/DB_NAME/DB_USER/DB_PASS.
 * - Tabel transaksi dibuat otomatis bila belum ada (non-destruktif).
 * - Menu contoh HANYA di-seed bila tabel `menu` benar-benar belum ada
 *   (instalasi baru). Data aplikasi yang sudah berjalan tidak disentuh.
 * - Nama kolom lama dipetakan otomatis (alias) agar tetap kompatibel.
 */

if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }

if (!function_exists('db')) {
    function db(): PDO {
        static $pdo = null;
        if ($pdo instanceof PDO) return $pdo;
        if (!defined('DB_HOST')) throw new RuntimeException('Konfigurasi database belum dimuat.');
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    }
}

function pos_rp(int|float $n): string { return 'Rp' . number_format((float)$n, 0, ',', '.'); }

function pos_cols(string $table): array {
    static $cache = [];
    if (!isset($cache[$table])) {
        try { $c = array_column(db()->query("SHOW COLUMNS FROM `$table`")->fetchAll(PDO::FETCH_ASSOC), 'Field'); }
        catch (Throwable) { $c = []; }
        if ($c) $cache[$table] = $c; else return [];
    }
    return $cache[$table];
}
function pos_col(string $table, array $candidates, ?string $default = null): ?string {
    $cols = pos_cols($table);
    foreach ($candidates as $c) if (in_array($c, $cols, true)) return $c;
    return $default;
}
function pos_val(array $row, array $keys, $default = null) {
    foreach ($keys as $k) if (isset($row[$k]) && $row[$k] !== '') return $row[$k];
    return $default;
}
function pos_flag($v, int $default = 1): int {
    if ($v === null) return $default;
    if (is_numeric($v)) return (int)$v === 1 ? 1 : 0;
    return in_array(strtolower((string)$v), ['aktif','tersedia','ya','yes','on','true','1'], true) ? 1 : 0;
}

function pos_schema(int $ownerId): void {
    static $done = false; if ($done) return; $done = true;
    $pdo = db();
    $menuFresh = !pos_cols('menu');
    $pdo->exec("CREATE TABLE IF NOT EXISTS kategori (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, nama VARCHAR(60) NOT NULL, INDEX(user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS menu (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, kategori_id INT NULL, nama VARCHAR(120) NOT NULL, harga INT NOT NULL DEFAULT 0, foto VARCHAR(255) NULL, favorit TINYINT(1) NOT NULL DEFAULT 0, tersedia TINYINT(1) NOT NULL DEFAULT 1, urutan INT NOT NULL DEFAULT 0, INDEX(user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS transaksi (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, karyawan_id INT NULL, kasir_nama VARCHAR(60) NULL, kode VARCHAR(24) NOT NULL UNIQUE, metode VARCHAR(10) NOT NULL DEFAULT 'tunai', total INT NOT NULL DEFAULT 0, bayar INT NOT NULL DEFAULT 0, kembali INT NOT NULL DEFAULT 0, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, INDEX(user_id, created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS transaksi_item (id INT AUTO_INCREMENT PRIMARY KEY, transaksi_id INT NOT NULL, menu_id INT NULL, nama VARCHAR(120) NOT NULL, harga INT NOT NULL DEFAULT 0, qty INT NOT NULL DEFAULT 1, subtotal INT NOT NULL DEFAULT 0, INDEX(transaksi_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    if ($menuFresh) pos_seed($ownerId);
}

function pos_seed(int $ownerId): void {
    $pdo = db(); $catIds = [];
    $st = $pdo->prepare("INSERT INTO kategori (user_id, nama) VALUES (?,?)");
    foreach (['Makanan','Minuman','Cemilan'] as $c) { $st->execute([$ownerId, $c]); $catIds[$c] = (int)$pdo->lastInsertId(); }
    $items = [
        ['Nasi Goreng Spesial','Makanan',25000,1,1], ['Ayam Geprek Sambal Bawang','Makanan',22000,1,1],
        ['Mie Ayam Bakso','Makanan',20000,0,1], ['Sate Ayam (10 Tusuk)','Makanan',28000,0,1],
        ['Nasi Ayam Bakar','Makanan',27000,0,1], ['Bakso Urat Jumbo','Makanan',23000,0,1],
        ['Es Teh Manis','Minuman',6000,1,1], ['Es Jeruk Segar','Minuman',9000,0,1],
        ['Kopi Susu Gula Aren','Minuman',18000,1,1], ['Air Mineral','Minuman',5000,0,1],
        ['Jus Alpukat','Minuman',15000,0,0],
        ['Pisang Goreng Keju','Cemilan',12000,0,1], ['Kentang Goreng','Cemilan',13000,0,1],
        ['Roti Bakar Cokelat','Cemilan',14000,0,1],
    ];
    $st = $pdo->prepare("INSERT INTO menu (user_id, kategori_id, nama, harga, favorit, tersedia, urutan) VALUES (?,?,?,?,?,?,?)");
    foreach ($items as $i => $it) $st->execute([$ownerId, $catIds[$it[1]], $it[0], $it[2], $it[3], $it[4], $i]);
}

function pos_kategori(int $ownerId): array {
    try {
        $q = db()->prepare("SELECT * FROM kategori WHERE user_id=? ORDER BY nama");
        $q->execute([$ownerId]);
        return array_map(fn($r) => ['id'=>(int)$r['id'], 'nama'=>(string)pos_val($r, ['nama','nama_kategori','kategori'], 'Kategori')], $q->fetchAll(PDO::FETCH_ASSOC));
    } catch (Throwable) { return []; }
}

function pos_foto_url($foto): string {
    $f = trim((string)$foto);
    if ($f === '') return '';
    return preg_match('#^https?://#i', $f) ? $f : url(ltrim($f, '/'));
}

function pos_menu(int $ownerId): array {
    try { $q = db()->prepare("SELECT * FROM menu WHERE user_id=?"); $q->execute([$ownerId]); $rows = $q->fetchAll(PDO::FETCH_ASSOC); }
    catch (Throwable) { return []; }
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'id'          => (int)$r['id'],
            'nama'        => (string)pos_val($r, ['nama','nama_menu','name'], 'Menu'),
            'harga'       => (int)pos_val($r, ['harga','harga_jual','price'], 0),
            'kategori_id' => (int)pos_val($r, ['kategori_id','id_kategori'], 0),
            'foto'        => pos_foto_url(pos_val($r, ['foto','gambar','foto_menu','image'], '')),
            'favorit'     => pos_flag(pos_val($r, ['favorit','is_favorit','unggulan'], 0), 0) === 1,
            'tersedia'    => pos_flag(pos_val($r, ['tersedia','aktif','status','is_active'], 1), 1) === 1,
            'urutan'      => (int)pos_val($r, ['urutan','sort','order'], 0),
        ];
    }
    usort($out, fn($a,$b) => [$a['urutan'],$a['nama']] <=> [$b['urutan'],$b['nama']]);
    return $out;
}

function pos_emoji(string $nama, string $kat = ''): string {
    $n = mb_strtolower($nama);
    foreach (['geprek'=>'🌶️','ayam'=>'🍗','sate'=>'🍢','bakso'=>'🍜','mie'=>'🍜','nasi'=>'🍚','burger'=>'🍔','pizza'=>'🍕','roti'=>'🍞','pisang'=>'🍌','kentang'=>'🍟','kopi'=>'☕','teh'=>'🧋','jeruk'=>'🍊','alpukat'=>'🥑','jus'=>'🥤','air'=>'💧','es krim'=>'🍨'] as $k=>$e)
        if (str_contains($n, $k)) return $e;
    return match (mb_strtolower($kat)) { 'minuman'=>'🥤', 'cemilan'=>'🍟', 'makanan'=>'🍛', default=>'🍽️' };
}

function pos_trx_map(): array {
    return [
        'user_id'     => pos_col('transaksi', ['user_id','pemilik_id'], 'user_id'),
        'karyawan_id' => pos_col('transaksi', ['karyawan_id','kasir_id']),
        'kasir_nama'  => pos_col('transaksi', ['kasir_nama','nama_kasir']),
        'kode'        => pos_col('transaksi', ['kode','kode_transaksi','no_transaksi'], 'kode'),
        'metode'      => pos_col('transaksi', ['metode','metode_bayar','payment_method'], 'metode'),
        'total'       => pos_col('transaksi', ['total','grand_total','jumlah_total'], 'total'),
        'bayar'       => pos_col('transaksi', ['bayar','dibayar','uang_diterima'], 'bayar'),
        'kembali'     => pos_col('transaksi', ['kembali','kembalian'], 'kembali'),
        'created_at'  => pos_col('transaksi', ['created_at','tanggal','waktu','tgl_transaksi'], 'created_at'),
    ];
}

/** Proses pembayaran: harga selalu dihitung ulang dari database. */
function pos_bayar(int $ownerId, ?int $karyawanId, string $kasirNama, array $in): array {
    if (!hash_equals($_SESSION['pos_csrf'] ?? '', (string)($in['csrf'] ?? '')))
        throw new RuntimeException('Sesi berakhir. Muat ulang halaman lalu coba lagi.');
    $raw = $in['items'] ?? [];
    if (!is_array($raw) || !$raw) throw new RuntimeException('Keranjang masih kosong.');
    $qty = [];
    foreach ($raw as $it) {
        $id = (int)($it['id'] ?? 0); $q = (int)($it['qty'] ?? 0);
        if ($id > 0 && $q > 0) $qty[$id] = min(99, ($qty[$id] ?? 0) + $q);
    }
    if (!$qty) throw new RuntimeException('Keranjang masih kosong.');
    $ids = array_keys($qty);
    $ph = implode(',', array_fill(0, count($ids), '?'));
    $q = db()->prepare("SELECT * FROM menu WHERE user_id=? AND id IN ($ph)");
    $q->execute(array_merge([$ownerId], $ids));
    $rows = [];
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
        if (pos_flag(pos_val($r, ['tersedia','aktif','status','is_active'], 1), 1) !== 1)
            throw new RuntimeException('Menu "' . pos_val($r, ['nama','nama_menu'], '?') . '" sedang habis.');
        $rows[(int)$r['id']] = $r;
    }
    $total = 0; $lines = [];
    foreach ($qty as $id => $n) {
        if (!isset($rows[$id])) throw new RuntimeException('Beberapa menu sudah tidak tersedia. Muat ulang halaman.');
        $r = $rows[$id];
        $nama = (string)pos_val($r, ['nama','nama_menu','name'], 'Menu');
        $harga = (int)pos_val($r, ['harga','harga_jual','price'], 0);
        $sub = $harga * $n; $total += $sub;
        $lines[] = ['menu_id'=>$id, 'nama'=>$nama, 'harga'=>$harga, 'qty'=>$n, 'subtotal'=>$sub];
    }
    $metode = (string)($in['metode'] ?? 'tunai');
    if (!in_array($metode, ['tunai','qris','debit'], true)) throw new RuntimeException('Metode pembayaran tidak dikenal.');
    $bayar = $metode === 'tunai' ? (int)($in['bayar'] ?? 0) : $total;
    if ($metode === 'tunai' && $bayar < $total) throw new RuntimeException('Uang diterima kurang dari total.');
    $kembali = $bayar - $total;

    $m = pos_trx_map();
    $pdo = db();
    $kode = '';
    for ($i = 0; $i < 6; $i++) {
        $cand = 'TRX-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $ck = $pdo->prepare("SELECT 1 FROM transaksi WHERE {$m['kode']}=?");
        $ck->execute([$cand]);
        if (!$ck->fetchColumn()) { $kode = $cand; break; }
    }
    if ($kode === '') throw new RuntimeException('Gagal membuat kode transaksi. Coba lagi.');

    $data = ['user_id'=>$ownerId, 'karyawan_id'=>$karyawanId, 'kasir_nama'=>$kasirNama, 'kode'=>$kode,
             'metode'=>$metode, 'total'=>$total, 'bayar'=>$bayar, 'kembali'=>$kembali, 'created_at'=>date('Y-m-d H:i:s')];
    $cols = []; $vals = []; $par = [];
    foreach ($data as $k => $v) { $col = $m[$k] ?? null; if ($col !== null && $v !== null) { $cols[] = $col; $vals[] = '?'; $par[] = $v; } }
    $ti = [
        'transaksi_id' => pos_col('transaksi_item', ['transaksi_id','trx_id'], 'transaksi_id'),
        'menu_id'      => pos_col('transaksi_item', ['menu_id']),
        'nama'         => pos_col('transaksi_item', ['nama','nama_menu'], 'nama'),
        'harga'        => pos_col('transaksi_item', ['harga'], 'harga'),
        'qty'          => pos_col('transaksi_item', ['qty','jumlah'], 'qty'),
        'subtotal'     => pos_col('transaksi_item', ['subtotal','total'], 'subtotal'),
    ];
    $pdo->beginTransaction();
    try {
        $pdo->prepare("INSERT INTO transaksi (".implode(',', $cols).") VALUES (".implode(',', $vals).")")->execute($par);
        $trxId = (int)$pdo->lastInsertId();
        $ic = []; $iv = [];
        foreach ($ti as $k => $col) if ($col !== null) { $ic[] = $col; $iv[] = '?'; }
        $stI = $pdo->prepare("INSERT INTO transaksi_item (".implode(',', $ic).") VALUES (".implode(',', $iv).")");
        foreach ($lines as $l) {
            $l['transaksi_id'] = $trxId; $p = [];
            foreach ($ti as $k => $col) if ($col !== null) $p[] = $l[$k];
            $stI->execute($p);
        }
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); error_log('[MenuQR POS] ' . $e->getMessage()); throw new RuntimeException('Gagal menyimpan transaksi. Coba lagi.'); }
    return ['kode'=>$kode, 'total'=>$total];
}

function pos_trx(int $ownerId, string $kode, ?int $onlyKasir = null): ?array {
    $m = pos_trx_map();
    $sql = "SELECT * FROM transaksi WHERE {$m['user_id']}=? AND {$m['kode']}=?"; $p = [$ownerId, $kode];
    if ($onlyKasir !== null && $m['karyawan_id']) { $sql .= " AND {$m['karyawan_id']}=?"; $p[] = $onlyKasir; }
    try { $q = db()->prepare($sql); $q->execute($p); $r = $q->fetch(PDO::FETCH_ASSOC); } catch (Throwable) { return null; }
    if (!$r) return null;
    return [
        'id'=>(int)$r['id'], 'kode'=>(string)$r[$m['kode']], 'metode'=>(string)($r[$m['metode']] ?? 'tunai'),
        'total'=>(int)($r[$m['total']] ?? 0), 'bayar'=>(int)($r[$m['bayar']] ?? 0), 'kembali'=>(int)($r[$m['kembali']] ?? 0),
        'kasir'=>$m['kasir_nama'] ? (string)($r[$m['kasir_nama']] ?: 'Pemilik') : (($m['karyawan_id'] && !empty($r[$m['karyawan_id']])) ? 'Kasir' : 'Pemilik'),
        'waktu'=>(string)($r[$m['created_at']] ?? date('Y-m-d H:i:s')),
    ];
}

function pos_trx_items(int $trxId): array {
    $cId = pos_col('transaksi_item', ['transaksi_id','trx_id'], 'transaksi_id');
    try { $q = db()->prepare("SELECT * FROM transaksi_item WHERE $cId=? ORDER BY id"); $q->execute([$trxId]); $rows = $q->fetchAll(PDO::FETCH_ASSOC); }
    catch (Throwable) { return []; }
    return array_map(fn($r) => [
        'nama'=>(string)pos_val($r, ['nama','nama_menu'], 'Menu'),
        'harga'=>(int)pos_val($r, ['harga'], 0),
        'qty'=>(int)pos_val($r, ['qty','jumlah'], 1),
        'subtotal'=>(int)pos_val($r, ['subtotal','total'], 0),
    ], $rows);
}

function pos_riwayat(int $ownerId, ?int $onlyKasir, int $limit = 50): array {
    $m = pos_trx_map();
    $sql = "SELECT * FROM transaksi WHERE {$m['user_id']}=?"; $p = [$ownerId];
    if ($onlyKasir !== null && $m['karyawan_id']) { $sql .= " AND {$m['karyawan_id']}=?"; $p[] = $onlyKasir; }
    $sql .= " ORDER BY {$m['created_at']} DESC, id DESC LIMIT " . (int)$limit;
    try { $q = db()->prepare($sql); $q->execute($p); $rows = $q->fetchAll(PDO::FETCH_ASSOC); } catch (Throwable) { return []; }
    return array_map(function ($r) use ($m) {
        $w = (string)($r[$m['created_at']] ?? '');
        $ts = $w ? strtotime($w) : time();
        return [
            'kode'=>(string)$r[$m['kode']], 'metode'=>(string)($r[$m['metode']] ?? 'tunai'),
            'total'=>(int)($r[$m['total']] ?? 0),
            'kasir'=>$m['kasir_nama'] ? (string)($r[$m['kasir_nama']] ?: 'Pemilik') : (($m['karyawan_id'] && !empty($r[$m['karyawan_id']])) ? 'Kasir' : 'Pemilik'),
            'ts'=>date('c', $ts), 'tanggal'=>date('d/m/Y', $ts), 'jam'=>date('H:i', $ts),
        ];
    }, $rows);
}

function pos_stats(int $ownerId, ?int $onlyKasir): array {
    $m = pos_trx_map();
    $w = "{$m['user_id']}=? AND DATE({$m['created_at']})=CURDATE()"; $p = [$ownerId];
    if ($onlyKasir !== null && $m['karyawan_id']) { $w .= " AND {$m['karyawan_id']}=?"; $p[] = $onlyKasir; }
    $omzet = 0; $jml = 0; $item = 0;
    try { $q = db()->prepare("SELECT COALESCE(SUM({$m['total']}),0) o, COUNT(*) c FROM transaksi WHERE $w"); $q->execute($p);
          $r = $q->fetch(PDO::FETCH_ASSOC); $omzet = (int)$r['o']; $jml = (int)$r['c']; } catch (Throwable) {}
    try {
        $ti = pos_col('transaksi_item', ['transaksi_id','trx_id'], 'transaksi_id');
        $tq = pos_col('transaksi_item', ['qty','jumlah'], 'qty');
        $q = db()->prepare("SELECT COALESCE(SUM(i.`$tq`),0) s FROM transaksi t JOIN transaksi_item i ON i.`$ti`=t.id WHERE $w");
        $q->execute($p); $item = (int)$q->fetchColumn();
    } catch (Throwable) {}
    return ['omzet'=>$omzet, 'jml'=>$jml, 'item'=>$item, 'rata'=>$jml ? (int)round($omzet / $jml) : 0];
}
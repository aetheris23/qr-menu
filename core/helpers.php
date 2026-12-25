<?php
use Core\Csrf; use Core\DB; use Core\Uploader;

function db(): PDO { return DB::conn(); }
function e($s): string { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8'); }
function url(string $p = ''): string { return BASE_URL . '/' . ltrim($p, '/'); }
function redirect(string $to): void { header('Location: ' . url($to)); exit; }

function flash(string $t, string $m): void { $_SESSION['flash'] = ['type' => $t, 'msg' => $m]; }
function flash_render(): void
{
    if (empty($_SESSION['flash'])) return;
    $map = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
    $f = $_SESSION['flash']; unset($_SESSION['flash']);
    echo '<div class="alert alert-' . ($map[$f['type']] ?? 'info') . ' alert-dismissible fade show shadow-sm">'
       . '<i class="bi bi-info-circle me-2"></i>' . e($f['msg'])
       . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

function csrf_token(): string { return Csrf::token(); }
function csrf_field(): string { return Csrf::field(); }

function rupiah($n): string { return 'Rp' . number_format((int)$n, 0, ',', '.'); }
function hari_indo($date): string
{
    if (!$date) return '-';
    $b = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $t = strtotime($date);
    return date('d', $t) . ' ' . $b[(int)date('m', $t) - 1] . ' ' . date('Y', $t);
}
function slugify(string $t): string
{ $t = preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($t))); return trim($t, '-') ?: 'toko'; }
function upload_image(string $f, string $d, int $max = 2048): array { return Uploader::image($f, $d, $max); }

function langganan_user(int $uid): ?array
{
    return DB::first("SELECT l.*, p.nama AS paket_nama, p.harga, p.max_menu, p.max_kategori
                      FROM langganan l JOIN paket p ON p.id = l.paket_id
                      WHERE l.user_id = ? AND l.status = 'aktif' AND l.tanggal_selesai >= ?
                      ORDER BY l.tanggal_selesai DESC LIMIT 1", [$uid, date('Y-m-d')]);
}
function akses_aktif(array $u): bool
{ return langganan_user((int)$u['id']) !== null || strtotime($u['trial_selesai']) >= strtotime(date('Y-m-d')); }
function sisa_hari(array $u): int
{
    $l = langganan_user((int)$u['id']);
    $t = $l ? $l['tanggal_selesai'] : $u['trial_selesai'];
    return max(0, (int)ceil((strtotime($t) - strtotime(date('Y-m-d'))) / 86400));
}
function limit_menu(array $u): int { $l = langganan_user((int)$u['id']); return $l ? (int)$l['max_menu'] : 20; }
function limit_kategori(array $u): int { $l = langganan_user((int)$u['id']); return $l ? (int)$l['max_kategori'] : 5; }

function public_url(string $slug): string { return url('m?slug=' . $slug); }
function qr_api_url(string $text, int $size = 500): string
{ return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size . '&margin=10&data=' . urlencode($text); }
function wa_link(?string $hp): ?string
{
    $hp = preg_replace('/[^0-9]/', '', (string)$hp);
    if ($hp === '') return null;
    if (substr($hp, 0, 1) === '0') $hp = '62' . substr($hp, 1);
    return 'https://wa.me/' . $hp;
}
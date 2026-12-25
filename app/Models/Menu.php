<?php
namespace App\Models;
use Core\DB; use Core\Model;

class Menu extends Model
{
    protected static string $table = 'menu';
    public static function daftarLengkap(int $uid): array
    { return DB::select('SELECT m.*, k.nama AS kategori FROM menu m JOIN kategori k ON k.id = m.kategori_id
                         WHERE m.user_id = ? ORDER BY k.urut, k.nama, m.favorit DESC, m.nama', [$uid]); }
    public static function tersedia(int $uid): array
    { return DB::select('SELECT m.*, k.id AS kid, k.nama AS kategori FROM menu m JOIN kategori k ON k.id = m.kategori_id
                         WHERE m.user_id = ? AND m.tersedia = 1 ORDER BY k.urut, k.nama, m.favorit DESC, m.nama', [$uid]); }
}
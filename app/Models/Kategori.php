<?php
namespace App\Models;
use Core\DB; use Core\Model;

class Kategori extends Model
{
    protected static string $table = 'kategori';
    public static function milikUser(int $uid): array
    { return DB::select('SELECT k.*, (SELECT COUNT(*) FROM menu m WHERE m.kategori_id = k.id) AS jml
                         FROM kategori k WHERE k.user_id = ? ORDER BY k.urut, k.nama', [$uid]); }
}
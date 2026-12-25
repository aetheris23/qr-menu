<?php
namespace App\Models;
use Core\DB; use Core\Model;

class Langganan extends Model
{
    protected static string $table = 'langganan';
    public static function riwayat(int $uid): array
    { return DB::select('SELECT l.*, p.nama AS paket_nama FROM langganan l JOIN paket p ON p.id = l.paket_id
                         WHERE l.user_id = ? ORDER BY l.id DESC LIMIT 5', [$uid]); }
}
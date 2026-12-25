<?php
namespace App\Models;
use Core\Model;

class Karyawan extends Model
{
    protected static string $table = 'karyawan';
    public static function findByUsername(string $u): ?array { return self::firstWhere('username', $u); }
    public static function milikToko(int $toko): array { return self::allWhere('user_id', $toko, 'id DESC'); }
}
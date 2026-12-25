<?php
namespace App\Models;
use Core\DB; use Core\Model;

class Paket extends Model
{
    protected static string $table = 'paket';
    public static function semua(): array { return DB::select('SELECT * FROM paket ORDER BY harga'); }
}
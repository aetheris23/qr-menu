<?php
namespace App\Models;
use Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    public static function findByEmail(string $email): ?array { return self::firstWhere('email', $email); }
    public static function findBySlug(string $slug): ?array { return self::firstWhere('slug', $slug); }
}
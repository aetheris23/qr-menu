<?php
namespace Core;

class Uploader
{
    public static function image(string $field, string $dir, int $maxKB = 2048): array
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return ['name' => null];
        $f = $_FILES[$field];
        if ($f['error'] !== UPLOAD_ERR_OK) return ['error' => 'Gagal mengunggah file.'];
        if ($f['size'] > $maxKB * 1024) return ['error' => "Ukuran gambar maksimal {$maxKB} KB."];
        $info = @getimagesize($f['tmp_name']);
        if (!$info) return ['error' => 'File harus berupa gambar.'];
        $map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($map[$info['mime']])) return ['error' => 'Format harus JPG, PNG, atau WEBP.'];
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $name = bin2hex(random_bytes(8)) . '.' . $map[$info['mime']];
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) return ['error' => 'Gagal menyimpan file.'];
        return ['name' => $name];
    }
}
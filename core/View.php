<?php
namespace Core;

class View
{
    public static function make(string $view, array $data = [], ?string $layout = null): void
    {
        $file = __DIR__ . '/../resources/views/' . $view . '.php';
        if (!is_file($file)) { http_response_code(500); exit('View tidak ditemukan: ' . $view); }
        extract($data, EXTR_SKIP);
        ob_start(); include $file; $content = ob_get_clean();
        if ($layout) {
            extract($data, EXTR_SKIP);
            include __DIR__ . '/../resources/views/' . $layout . '.php';
        } else echo $content;
    }
}
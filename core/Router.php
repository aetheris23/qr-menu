<?php
namespace Core;

class Router
{
    private array $routes = [];
    public function get(string $uri, $handler, array $opt = []): void  { $this->add('GET', $uri, $handler, $opt); }
    public function post(string $uri, $handler, array $opt = []): void { $this->add('POST', $uri, $handler, $opt); }
    private function add(string $m, string $uri, $h, array $o): void
    { $this->routes[] = ['m' => $m, 'uri' => rtrim($uri, '/') ?: '/', 'h' => $h, 'o' => $o]; }

    private function currentUri(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        if (BASE_PATH !== '' && str_starts_with($path, BASE_PATH)) $path = substr($path, strlen(BASE_PATH));
        $path = '/' . ltrim($path, '/');
        if ($path !== '/' && str_ends_with($path, '.php')) $path = substr($path, 0, -4);
        $path = rtrim($path, '/') ?: '/';
        return $path === '/index' ? '/' : $path;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->currentUri();
        foreach ($this->routes as $r) {
            if ($r['m'] !== $method || $r['uri'] !== $uri) continue;
            if (!empty($r['o']['auth']) && !Auth::check()) { flash('warning', 'Silakan masuk terlebih dahulu.'); redirect('login'); }
            if (!empty($r['o']['role']) && Auth::role() !== $r['o']['role']) {
    flash('error', 'Halaman tersebut khusus pemilik usaha.');
    redirect(Auth::isKasir() ? 'kasir' : 'dashboard');
}   
            if ($method === 'POST') Csrf::verify();
            [$class, $action] = explode('@', $r['h']);
            (new ('App\\Controllers\\' . $class))->$action();
            return;
        }
        http_response_code(404);
        View::make('errors/404', ['judul' => '404']);
    }
}
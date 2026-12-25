<?php
/** @var Core\Router $router */
$router->get('/', 'HomeController@index');
$router->get('/login',     'AuthController@showLogin',    ['guest' => true]);
$router->post('/login',    'AuthController@login');
$router->get('/register',  'AuthController@showRegister', ['guest' => true]);
$router->post('/register', 'AuthController@register');
$router->get('/logout',    'AuthController@logout');
$router->get('/panic',     'SecurityController@panic');

// Khusus pemilik
$router->get('/dashboard', 'DashboardController@index', ['auth' => true, 'role' => 'pemilik']);
$router->get('/menu',  'MenuController@index', ['auth' => true, 'role' => 'pemilik']);
$router->post('/menu', 'MenuController@store', ['auth' => true, 'role' => 'pemilik']);
$router->get('/kategori',  'KategoriController@index', ['auth' => true, 'role' => 'pemilik']);
$router->post('/kategori', 'KategoriController@store', ['auth' => true, 'role' => 'pemilik']);
$router->get('/qr',          'QrController@index',    ['auth' => true, 'role' => 'pemilik']);
$router->get('/qr_download', 'QrController@download', ['auth' => true, 'role' => 'pemilik']);
$router->get('/langganan',  'LanggananController@index', ['auth' => true, 'role' => 'pemilik']);
$router->post('/langganan', 'LanggananController@store', ['auth' => true, 'role' => 'pemilik']);
$router->get('/pengaturan',  'PengaturanController@index',  ['auth' => true, 'role' => 'pemilik']);
$router->post('/pengaturan', 'PengaturanController@update', ['auth' => true, 'role' => 'pemilik']);
$router->get('/karyawan', 'KaryawanController@index', ['auth' => true, 'role' => 'pemilik']);
$router->post('/karyawan', 'KaryawanController@store', ['auth' => true, 'role' => 'pemilik']);
$router->post('/lock',    'SecurityController@lock',  ['auth' => true, 'role' => 'pemilik']);

// Kasir (POS) — pemilik juga boleh pakai
$router->get('/kasir',          'KasirController@pos',     ['auth' => true]);
$router->post('/kasir/simpan',  'KasirController@store',   ['auth' => true]);
$router->get('/kasir/struk',    'KasirController@struk',   ['auth' => true]);
$router->get('/kasir/riwayat',  'KasirController@riwayat', ['auth' => true]);

$router->get('/m',           'PublicController@menu');
$router->get('/public_menu', 'PublicController@menu');
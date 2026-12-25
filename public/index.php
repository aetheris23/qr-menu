<?php
require_once __DIR__ . '/../core/bootstrap.php';
$router = new Core\Router();
require __DIR__ . '/../routes/web.php';
$router->dispatch();
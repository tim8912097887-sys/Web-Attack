<?php
declare(strict_types=1);
require_once __DIR__ . '/migrations/initialization.php';


$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
// 若專案放在子資料夾（例如 /my-app），可先裁掉前綴

$routes = [
    '/index' => __DIR__ . '/views/login.php',
    '/' => __DIR__ . '/views/login.php',
    '/views/login' => __DIR__ . '/views/login.php',
    '/views/register' => __DIR__ . '/views/register.php',
    '/views/register' => __DIR__ . '/views/register.php',
];

if (isset($routes[$uri])) {
    require $routes[$uri];
    exit;
}

// 路徑不存在：回傳 404 狀態碼並渲染自訂頁面
http_response_code(404);
require __DIR__ . '/views/notfound.php';
exit;
?>
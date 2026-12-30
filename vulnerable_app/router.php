<?php

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// 只有靜態資源交給內建伺服器處理
$file = __DIR__ . $path;

if (
    $path !== '/' &&
    is_file($file) &&
    !str_ends_with($path, '.php')
) {
    return false;
}

require __DIR__ . '/index.php';
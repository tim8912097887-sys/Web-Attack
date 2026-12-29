<?php

declare(strict_types=1);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

// 若是實際存在的檔案，交由內建伺服器直接輸出
if ($path !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
?>
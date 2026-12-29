<?php

declare(strict_types=1);

function getPdo(?string $dbName = 'vulnerabledb'): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $user = getenv('DB_USER') ?: 'username';
    $pass = getenv('DB_PASS') ?: 'password';
    $dsn  = $dbName
        ? "mysql:host={$host};dbname={$dbName};charset=utf8mb4"
        : "mysql:host={$host};charset=utf8mb4";

    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

?>
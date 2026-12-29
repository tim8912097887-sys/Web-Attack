<?php

require_once __DIR__ . '/../infrastructure/db.php';

try {
    // Connect to MySQL server.
    $conn = getPdo(null);

    // Create database.
    $conn->exec("
        CREATE DATABASE IF NOT EXISTS vulnerabledb
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_0900_ai_ci
    ");

    // Connect to target database.
    $conn = getPdo('vulnerabledb');

    // Create users table.
    $conn->exec("
        CREATE TABLE IF NOT EXISTS users (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            password VARCHAR(255) NOT NULL,

            PRIMARY KEY (id),
            UNIQUE KEY uq_users_email (email)
        ) ENGINE=InnoDB
          DEFAULT CHARACTER SET=utf8mb4
          COLLATE=utf8mb4_0900_ai_ci
    ");

} catch (PDOException $e) {
    error_log($e->getMessage());

    exit(1);
}
?>
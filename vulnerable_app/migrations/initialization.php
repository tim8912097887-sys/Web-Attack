<?php

declare(strict_types=1);

require_once __DIR__ . '/../infrastructure/db.php';

try {
    // 連接 MySQL Server
    $conn = getPdo(null);

    // 建立資料庫
    $conn->exec("
        CREATE DATABASE IF NOT EXISTS vulnerabledb
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_0900_ai_ci
    ");

    // 連接目標資料庫
    $conn = getPdo('vulnerabledb');

    // 建立 users 資料表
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

    // 建立 comments 資料表
    $conn->exec("
        CREATE TABLE IF NOT EXISTS comments (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT UNSIGNED NOT NULL,
            title VARCHAR(100) NOT NULL,
            content VARCHAR(500) NOT NULL,

            PRIMARY KEY (id),

            KEY idx_comments_user_id (user_id),

            CONSTRAINT fk_comments_user_id
                FOREIGN KEY (user_id)
                REFERENCES users(id)
                ON DELETE CASCADE
                ON UPDATE CASCADE

        ) ENGINE=InnoDB
          DEFAULT CHARACTER SET=utf8mb4
          COLLATE=utf8mb4_0900_ai_ci
    ");

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit(1);
}

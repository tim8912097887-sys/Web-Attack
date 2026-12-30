<?php

declare(strict_types=1);

// Session 設定
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => false,
        'secure' => !empty($_SERVER['HTTPS']),
        'samesite' => 'Lax',
    ]);

    session_start();
}

// 驗證登入狀態
if (empty($_SESSION['user_id'])) {
    header('Location: /views/login.php', true, 303);
    exit;
}

// 載入資料庫連線
require_once __DIR__ . '/../infrastructure/db.php';

try {
    $pdo = getPdo('vulnerabledb');

    // 分頁設定
    $perPage = 10;

    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

    $page = ($page !== false && $page !== null && $page > 0)
        ? $page
        : 1;

    // 查詢留言總筆數
    $countStmt = $pdo->query("
        SELECT COUNT(*)
        FROM comments
    ");

    $totalComments = (int) $countStmt->fetchColumn();

    // 計算總頁數
    $totalPages = (int) ceil($totalComments / $perPage);

    // 防止頁碼超出範圍
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $perPage;

    // 查詢留言及留言者姓名
    $stmt = $pdo->prepare("
        SELECT
            c.id,
            c.title,
            c.content,
            u.name
        FROM comments AS c
        INNER JOIN users AS u
            ON c.user_id = u.id
        ORDER BY c.id DESC
        LIMIT :limit OFFSET :offset
    ");

    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    exit('系統發生錯誤，請稍後再試。');
}

// HTML 輸出跳脫
// function escape(string $value): string
// {
//     return htmlspecialchars(
//         $value,
//         ENT_QUOTES | ENT_SUBSTITUTE,
//         'UTF-8'
//     );
// }

// 產生留言內容摘要
function getContentPreview(string $content): string
{
    if (mb_strlen($content, 'UTF-8') > 10) {
        return mb_substr($content, 0, 10, 'UTF-8') . '...';
    }

    return $content;
}

// 分頁顯示範圍
$startPage = max(1, $page - 2);
$endPage = min($totalPages, $page + 2);

?>

<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>留言管理 | 留言板</title>
    <link rel="stylesheet" href="../css/comment.css">
</head>

<body>

    <main class="container">

        <header class="page-header">
            <div>
                <h1 class="page-title">留言板</h1>
                <p class="page-description">
                    瀏覽所有使用者發表的留言
                </p>
            </div>

            <div class="header-actions">
                <div class="comment-count">
                    共 <?= number_format($totalComments) ?> 則留言
                </div>

                <a href="/views/create-comment.php" class="create-comment-btn">
                    + 建立留言
                </a>
            </div>
        </header>

        <section class="comment-list">

            <?php if (empty($comments)): ?>

                <div class="empty-state">
                    <h3>目前沒有留言</h3>
                    <p>還沒有任何人發表留言，歡迎成為第一位留言者。</p>
                </div>

            <?php else: ?>

                <?php foreach ($comments as $comment): ?>

                    <article class="comment-card">

                        <h2 class="comment-title">
                            <?= $comment['title'] ?>
                        </h2>

                        <p class="comment-content">
                            <?= $comment['content'] ?>
                        </p>

                        <div class="comment-footer">

                            <div class="author">
                                <div class="author-avatar">
                                    <?= mb_substr($comment['name'], 0, 1, 'UTF-8') ?>
                                </div>

                                <span>
                                    <?= $comment['name'] ?>
                                </span>
                            </div>

                            <span class="comment-id">
                                #<?= (int) $comment['id'] ?>
                            </span>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

        <?php if ($totalPages > 1): ?>

            <nav class="pagination" aria-label="留言分頁">

                <a
                    class="page-link <?= $page <= 1 ? 'disabled' : '' ?>"
                    href="?page=<?= $page - 1 ?>"
                >
                    上一頁
                </a>

                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>

                    <a
                        class="page-link <?= $i === $page ? 'active' : '' ?>"
                        href="?page=<?= $i ?>"
                        <?= $i === $page ? 'aria-current="page"' : '' ?>
                    >
                        <?= $i ?>
                    </a>

                <?php endfor; ?>

                <a
                    class="page-link <?= $page >= $totalPages ? 'disabled' : '' ?>"
                    href="?page=<?= $page + 1 ?>"
                >
                    下一頁
                </a>

            </nav>

        <?php endif; ?>

    </main>

</body>
</html>

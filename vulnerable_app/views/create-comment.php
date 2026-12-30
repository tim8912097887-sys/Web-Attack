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

require_once __DIR__ . '/../infrastructure/db.php';

$title = '';
$content = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {
        $error = '標題與留言內容皆不可為空。';

    } elseif (mb_strlen($title, 'UTF-8') > 100) {
        $error = '標題不可超過 100 個字元。';

    } elseif (mb_strlen($content, 'UTF-8') > 5000) {
        $error = '留言內容不可超過 5000 個字元。';

    } else {

        try {
            $pdo = getPdo('vulnerabledb');

            $userId = (int) $_SESSION['user_id'];

            // 使用 PDO quote() 處理字串，不使用 Prepared Statement。
            $quotedTitle = $pdo->quote($title);
            $quotedContent = $pdo->quote($content);

            $sql = "
                INSERT INTO comments (
                    user_id,
                    title,
                    content
                ) VALUES (
                    {$userId},
                    {$quotedTitle},
                    {$quotedContent}
                )
            ";

            $pdo->exec($sql);

            header('Location: /views/comment.php', true, 303);
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());

            http_response_code(500);
            $error = '留言建立失敗，請稍後再試。';
        }
    }
}

// HTML 輸出跳脫
function escape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>建立留言 | 留言板</title>

    <link rel="stylesheet" href="../css/create-comment.css">
</head>

<body>

    <main class="container">

        <header class="page-header">

            <a href="/views/comment.php" class="back-link">
                ← 返回留言板
            </a>

            <div class="page-heading">
                <span class="eyebrow">COMMUNITY</span>

                <h1>建立新留言</h1>

                <p>
                    分享你的想法，讓其他使用者也能參與討論。
                </p>
            </div>

        </header>

        <section class="form-card">

            <div class="form-card-header">
                <h2>留言資訊</h2>
                <p>請填寫以下內容以建立新的留言。</p>
            </div>

            <?php if ($error !== ''): ?>

                <div class="error-message" role="alert">
                    <?= escape($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">

                    <label for="title">
                        留言標題
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        maxlength="100"
                        placeholder="請輸入留言標題"
                        value="<?= escape($title) ?>"
                        required
                    >

                    <small>最多 100 個字元。</small>

                </div>

                <div class="form-group">

                    <label for="content">
                        留言內容
                        <span class="required">*</span>
                    </label>

                    <textarea
                        id="content"
                        name="content"
                        rows="12"
                        maxlength="5000"
                        placeholder="在這裡輸入你想分享的內容..."
                        required
                    ><?= escape($content) ?></textarea>

                    <small>最多 5000 個字元。</small>

                </div>

                <div class="form-actions">

                    <a href="/views/comment.php" class="cancel-btn">
                        取消
                    </a>

                    <button type="submit" class="submit-btn">
                        發布留言
                    </button>

                </div>

            </form>

        </section>

    </main>

</body>
</html>

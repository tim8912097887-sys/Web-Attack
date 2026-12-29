<?php

require_once __DIR__ . "/../controllers/register.php";
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>註冊</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <main class="login-card">
        <div class="login-header">
            <h1>建立帳號</h1>
            <p>請填寫以下資訊以完成註冊</p>
        </div>

        <?php if (!empty($registerErr)): ?>
            <div class="alert-error" role="alert">
                <?= htmlspecialchars($registerErr, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/views/register" method="POST" novalidate>
            <!-- 姓名欄位 -->
            <div class="form-group">
                <label for="name">姓名</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="王小明"
                    autocomplete="name"
                    class="<?= !empty($nameErr) ? 'is-invalid' : '' ?>"
                    aria-invalid="<?= !empty($nameErr) ? 'true' : 'false' ?>"
                    <?= !empty($nameErr) ? 'aria-describedby="name-error"' : '' ?>
                    required
                >
                <?php if (!empty($nameErr)): ?>
                    <span class="error-text" id="name-error" role="alert">
                        <?= htmlspecialchars($nameErr, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- 電子郵件欄位 -->
            <div class="form-group">
                <label for="email">電子郵件</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="you@example.com"
                    autocomplete="email"
                    class="<?= !empty($emailErr) ? 'is-invalid' : '' ?>"
                    aria-invalid="<?= !empty($emailErr) ? 'true' : 'false' ?>"
                    <?= !empty($emailErr) ? 'aria-describedby="email-error"' : '' ?>
                    required
                >
                <?php if (!empty($emailErr)): ?>
                    <span class="error-text" id="email-error" role="alert">
                        <?= htmlspecialchars($emailErr, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- 密碼欄位 -->
            <div class="form-group">
                <label for="password">密碼</label>
                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="至少 8 個字元"
                        value="<?= htmlspecialchars($password, ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="new-password"
                        class="<?= !empty($passwordErr) ? 'is-invalid' : '' ?>"
                        aria-invalid="<?= !empty($passwordErr) ? 'true' : 'false' ?>"
                        <?= !empty($passwordErr) ? 'aria-describedby="password-error"' : '' ?>
                        required
                    >
                    <button type="button" class="password-toggle" id="togglePassword" aria-label="顯示密碼">
                        顯示
                    </button>
                </div>
                <?php if (!empty($passwordErr)): ?>
                    <span class="error-text" id="password-error" role="alert">
                        <?= htmlspecialchars($passwordErr, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">註冊</button>
        </form>

        <p class="signup-prompt">
            已經有帳號了？<a href="/views/login.php">立即登入</a>
        </p>
    </main>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        toggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleBtn.textContent = isPassword ? '隱藏' : '顯示';
            toggleBtn.setAttribute('aria-label', isPassword ? '隱藏密碼' : '顯示密碼');
        });
    </script>
</body>
</html>
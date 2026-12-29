<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => false,
        'samesite' => 'Lax',
    ]);

    session_start();
}

if (!empty($_SESSION['user_id'])) {
    header('Location: /views/comment.php', true, 303);
    exit;
}

$nameErr = $emailErr = $passwordErr = $registerErr = "";

$name = $email = "";
$password = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 驗證姓名
    $name = trim($_POST["name"] ?? "");

    if ($name === "") {
        $nameErr = "請輸入姓名。";
    } elseif (mb_strlen($name, 'UTF-8') < 2 || mb_strlen($name, 'UTF-8') > 100) {
        $nameErr = "姓名長度需要在2個到100個字元之間。";
    }

    // 驗證 Email
    $email = trim($_POST["email"] ?? "");

    if ($email === "") {
        $emailErr = "請輸入電子郵件地址。";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "請輸入有效的電子郵件格式。";
    }

    // 驗證密碼
    $password = $_POST["password"] ?? "";

    if (trim($password) === "") {
        $passwordErr = "請輸入密碼。";
    } elseif (strlen($password) < 8) {
        $passwordErr = "密碼長度至少需要 8 個字元。";
    }

    // 通過驗證後進行註冊
    if (
        empty($nameErr) &&
        empty($emailErr) &&
        empty($passwordErr)
    ) {
        try {

            // 檢查 Email 是否已註冊
            $sql = "SELECT id FROM users WHERE email = :email";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':email' => $email
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user !== false) {

                $registerErr = "電子郵件已被人註冊!";

            } else {

                // 密碼雜湊
                $hash = password_hash($password, PASSWORD_DEFAULT);

                if ($hash === false) {
                    throw new RuntimeException(
                        'Password hashing failed.'
                    );
                }

                // 新增使用者
                $sql = "
                    INSERT INTO users (name, email, password)
                    VALUES (:name, :email, :password)
                ";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':password' => $hash
                ]);

                // 註冊成功，導向登入頁面
                header('Location: /views/login.php', true, 303);
                exit;
            }

        } catch (PDOException $e) {

            // 正式環境應使用伺服器端 Logger 記錄錯誤
            error_log($e->getMessage());

            $registerErr = "伺服器錯誤，請稍後再試。";

        } catch (RuntimeException $e) {

            error_log($e->getMessage());

            $registerErr = "伺服器錯誤，請稍後再試。";
        }
    }
}
?>

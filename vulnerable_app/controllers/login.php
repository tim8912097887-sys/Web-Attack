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

$emailErr = $passwordErr = $loginErr = "";

$email = "";
$password = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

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

    // 通過驗證後進行登入
    if (
        empty($emailErr) &&
        empty($passwordErr)
    ) {

        try {

            // 根據 Email 查詢使用者
            $sql = "
                SELECT id, email, password
                FROM users
                WHERE email = :email
                LIMIT 1
            ";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':email' => $email
            ]);

            // 取得使用者資料
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // 驗證使用者與密碼
            if (
                $user !== false &&
                password_verify($password, $user['password'])
            ) {

                // 更新 Session ID，避免 Session Fixation
                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['id'];

                // 登入成功
                header('Location: /views/comment.php', true, 303);
                exit;

            } else {

                $loginErr = "帳號或密碼有錯!";
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $loginErr = "伺服器錯誤，請稍後再試。";
        }
    }
}
?>

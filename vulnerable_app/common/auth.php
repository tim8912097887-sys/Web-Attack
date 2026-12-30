<?php
function requireAuth(PDO $pdo): array
{
    $userId = $_SESSION['user_id'] ?? null;
    if (!is_int($userId) && !ctype_digit((string) $userId)) {
        header('Location: /views/login.php', true, 303);
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int) $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user === false) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header('Location: /views/login.php', true, 303);
        exit;
    }

    return $user;
}
?>
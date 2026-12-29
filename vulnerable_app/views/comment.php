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

if (empty($_SESSION['user_id'])) {
    header('Location: /views/login.php', true, 303);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>Comment</div>
</body>
</html>
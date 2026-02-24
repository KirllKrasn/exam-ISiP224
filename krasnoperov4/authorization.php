<?php
session_start();
require "config.php";

$message = '';
$max_attempts = 3;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $user_password = $_POST['password'] ?? '';

    if (empty($login) || empty($user_password)) {
        $message = 'Заполните все поля!';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password, role, attempts FROM users WHERE username = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user) {
            if ($user['attempts'] >= $max_attempts) {
                $message = 'Учётная запись заблокирована. Обратитесь к администратору!';
            } 
            elseif (password_verify($user_password, $user['password'])) {
                // Успешный вход — сбрасываем счётчик ошибок
                $resetStmt = $pdo->prepare("UPDATE users SET attempts = 0 WHERE id = ?");
                $resetStmt->execute([$user['id']]);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: user/user_profile.php");
                }
                exit;
            } else {
                $new_attempts = $user['attempts'] + 1;
                
                if ($new_attempts >= $max_attempts) {
                    // Блокировка аккаунта
                    $updateStmt = $pdo->prepare("UPDATE users SET attempts = ? WHERE id = ?");
                    $updateStmt->execute([$new_attempts, $user['id']]);
                    $message = 'Учётная запись заблокирована. Обратитесь к администратору!';
                } else {
                    $updateStmt = $pdo->prepare("UPDATE users SET attempts = ? WHERE id = ?");
                    $updateStmt->execute([$new_attempts, $user['id']]);
                    $remaining = $max_attempts - $new_attempts;
                    $message = "Неверное имя пользователя или пароль! Осталось попыток: $remaining";
                }
            }
        } else {
            $message = 'Неверное имя пользователя или пароль!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Авторизация</title>
</head>
<body>
    <div class="container">
        <div class="form_container">
            <?php if ($message): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="POST" action="authorization.php" class="auth_form">
                <input name="login" type="text" placeholder="Введите логин" required value="<?= htmlspecialchars($login ?? '') ?>">
                <input name="password" type="password" placeholder="Введите пароль" required>
                <button type="submit">Войти</button>
            </form>
        </div>
    </div>
</body>
</html>
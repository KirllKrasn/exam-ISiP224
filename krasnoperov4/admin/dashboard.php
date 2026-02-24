<?php
    session_start();

    require "../config.php";
    $message = $_SESSION['username'];


    if($_SESSION['role'] = 'admin'){

    } else{
        session_abort();
        die();
        header("Location: ../authorization.php");
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Панель администратора!</title>
</head>
<body>
    <div class="container">
        <p>Добро пожаловать! <?php echo $message = $_SESSION['username'];?></p>
            <div class="dashboard_forms">
                <div class="dashboard_form">
                    <p>Добавление пользователя в систему</p>
                    <form method="POST" action="functions/add_user.php">
                        <input type="text" name="username" placeholder="Введите имя" required>
                        <input type="password" name="password" placeholder="Введите пароль" required>
                        <input type="radio" name="c1" value="admin" required>админ
                        <input type="radio" name="c1" value="user" required>юзер
                        <button type="submit">Добавить пользователя</button>
                    </form>
                </div>
                <div class="dashboard_form">
                    <p>Смена учётных данных</p>
                    <form method="POST" action="functions/update_user.php">
                        <input type="text" name="username" placeholder="Введите имя" required>
                        <input type="password" name="newpassword" placeholder="Введите пароль" required>
                        <input type="checkbox" name="unban" value="1">разбанить юзера
                        <button type="submit">Обновить данные</button>
                    </form>
                </div>
            </div>
    </div>
</body>
</html>
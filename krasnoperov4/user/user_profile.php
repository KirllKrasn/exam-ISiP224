<?php
    session_start();

    require "../config.php";

    if($_SESSION['role'] = 'admin'){
        header('Location: ../admin/dashboard.php');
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
    <p>Добро пожаловать, <?php echo $_SESSION['username']?> !</p>
</body>
</html>
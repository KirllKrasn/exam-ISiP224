<?php
    session_start();

    require "config.php";

    if($_SESSION['role'] = 'admin'){
        header('Location: /admin/dashboard.php');
    } else{
        header('Location: /user/user_profile.php');
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
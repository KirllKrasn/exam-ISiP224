<?php
    session_start();

    require "../../config.php";
    $message = "";


    if($_SESSION['role'] = 'admin'){
    
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            if(empty($_POST['username']) || empty($_POST['password']) || empty($_POST['c1'])){
                $message = "Введены не все данные!";
                header("Location: ../dashboard.php");
            }else{
                $login = $_POST['username'];
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $role = $_POST['c1'];
                $user = getUserByName($login, $pdo);

                if($user){
                    $message = "Такой пользователь уже существует";
                } else{
                    $stmt = $pdo->prepare("INSERT INTO `users` (username, `password`, `role`) VALUES (?, ?, ?)");
                    $stmt->execute([$login, $password, $role]);
                }
            }
        }
        header("Location: ../dashboard.php");
    } else{
        session_abort();
        die();
        header("Location: ../authorization.php");
    }
            
    function getUserByName($login, $pdo){
        $stmt = $pdo->prepare("SELECT username FROM `users` WHERE username = ?");
        $stmt->execute([$login]);
        return $stmt->fetch();
    }
?>
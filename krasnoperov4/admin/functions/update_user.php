<?php
    session_start();

    require "../../config.php";
    $message = "";


    if($_SESSION['role'] = 'admin'){
    
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            if(empty($_POST['username']) || empty($_POST['newpassword'])){
                header("Location: ../dashboard.php");
            }else{
                $login = $_POST['username'];
                $newpassword = password_hash($_POST['newpassword'], PASSWORD_DEFAULT);
                
                if(isset($_POST['unban'])){
                    $stmt = $pdo->prepare("UPDATE users SET attempts = 0 WHERE username = ?");
                    $stmt->execute([$login]);
                }

                $stmt = $pdo->prepare("UPDATE users SET `password` = ? WHERE username = ?");
                $stmt->execute([$newpassword, $login]);

                header("Location: ../dashboard.php");
            }
        }
    } else{
        session_abort();
        die();
        header("Location: ../authorization.php");
    }
?>
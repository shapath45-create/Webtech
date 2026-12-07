<?php

require "../models/User.php";

session_start();
$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $rawUsername = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $username = htmlspecialchars($rawUsername, ENT_QUOTES, 'UTF-8');

    $_SESSION['old_username'] = $username;
    setcookie("saved_username", $username, [
        'expires'  => time() + (86400 * 30),
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    if ($rawUsername === '' && $password === '') {
        $_SESSION['globalErrMsg'] = "Please fill up the username and password properly";
        header("Location: LoginIndexController.php");
        exit();
    } elseif ($rawUsername === '') {
        $_SESSION['globalErrMsg'] = "Please fill up the username properly";
        header("Location: LoginIndexController.php");
        exit();
    } elseif ($password === '') {
        $_SESSION['globalErrMsg'] = "Please fill up the password properly";
        header("Location: LoginIndexController.php");
        exit();
    } else {
        $isValidUser = credentialsMatch($rawUsername, $password);
        if ($isValidUser) {
            session_regenerate_id(true);
            $_SESSION['username'] = $rawUsername;
            header("Location: ../views/dashboard.php");
            exit();
        } else {
            $_SESSION['globalErrMsg'] = "Username or password does not match";
            header("Location: LoginIndexController.php");
            exit();
        }
    }
} else {
    $_SESSION['globalErrMsg'] = "Something went wrong";
    header("Location: LoginIndexController.php");
    exit();
}
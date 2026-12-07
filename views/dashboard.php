<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['username'] === '') {
    header('Location: ../controllers/LoginIndexController.php');
    exit;
}

$username = htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
</head>
<body>

    <h1>Hi, <?php echo $username; ?></h1>

    <a href="../controllers/LogoutController.php">Logout</a>

</body>
</html>
<?php
session_start();
$oldUsername = $_SESSION['old_username'] ?? ($_COOKIE['saved_username'] ?? '');
$globalErrMsg = $_SESSION['globalErrMsg'] ?? '';
unset($_SESSION['globalErrMsg']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Form</title>
</head>
<body>

    <form action="../controllers/LoginController.php" method="post" novalidate>
        <label>
            Username:
            <input type="text" name="username" value="<?php echo htmlspecialchars($oldUsername, ENT_QUOTES, 'UTF-8'); ?>">
        </label>
        <label>
            Password:
            <input type="password" name="password">
        </label>
        <input type="submit" value="Login">
        <?php if ($globalErrMsg !== ''): ?>
            <p><?php echo htmlspecialchars($globalErrMsg, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </form>

</body>
</html>
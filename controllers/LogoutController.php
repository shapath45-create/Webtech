<?php
session_start();
unset($_SESSION['username']);
header("Location: LoginIndexController.php");
exit();
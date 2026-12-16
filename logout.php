<?php
session_start();
$_SESSION = [];
session_destroy();

setcookie("user_email", "", time() - 3600, "/");
unset($_COOKIE['user_email']);

header("Location: login.php");
exit();
?>

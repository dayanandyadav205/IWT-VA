<?php
include 'connection.php';
session_start();

// 1. Remove the remember_token from the database
if (isset($_SESSION['email'])) {
    mysqli_execute_query($conn, "UPDATE signup SET remember_token = NULL WHERE email = ?", [$_SESSION['email']]);
}

// 2. Delete the browser cookie
if (isset($_COOKIE['remember_token'])) {
    setcookie("remember_token", "", ['expires' => time() - 3600, 'path' => '/']);
}

// 3. Destroy the session
$_SESSION = [];

session_destroy();

// 4. Prevent back-button caching and redirect
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

header("Location: login.php");
exit();

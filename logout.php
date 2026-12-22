<?php
include 'connection.php';
session_start();

// 1. Remove remember_token from the database (via active session OR cookie fallback)
if (isset($_SESSION['email'])) {
    mysqli_execute_query($conn, "UPDATE signup SET remember_token = NULL WHERE email = ?", [$_SESSION['email']]);
} elseif (isset($_COOKIE['remember_token'])) {
    mysqli_execute_query($conn, "UPDATE signup SET remember_token = NULL WHERE remember_token = ?", [$_COOKIE['remember_token']]);
}

// 2. Delete the remember_token browser cookie
if (isset($_COOKIE['remember_token'])) {
    setcookie("remember_token", "", [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

// 3. Clear session variables and expire the PHPSESSID cookie
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $params["path"],
        'domain'   => $params["domain"],
        'secure'   => $params["secure"],
        'httponly' => $params["httponly"],
        'samesite' => $params["samesite"] ?? 'Lax'
    ]);
}

// 4. Destroy the server-side session
session_destroy();

// 5. Prevent back-button caching and redirect to login
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache"); //Pragma is an old HTTP/1.0 header field used to pass special instructions to browsers and intermediate proxy servers
header("Location: login.php");
exit();

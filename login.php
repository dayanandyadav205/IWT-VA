<?php
include 'connection.php';
session_start();

// 1. Auto-login if a valid remember_token cookie exists
if (!isset($_SESSION['email']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $result = mysqli_execute_query($conn, "SELECT email FROM signup WHERE remember_token = ?", [$token]);

    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['email'] = $row['email'];
        header("Location: dashboard.php");
        exit();
    }
}

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_execute_query($conn, "SELECT password FROM signup WHERE email = ?", [$email]);

    if ($row = mysqli_fetch_assoc($result)) {
        // Note: Use password_verify($password, $row['password']) if passwords are hashed on signup
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true); // Prevents session fixation attacks
            $_SESSION['email'] = $email;

            if (isset($_POST['remember'])) {
                $token = bin2hex(random_bytes(32));
                mysqli_execute_query($conn, "UPDATE signup SET remember_token = ? WHERE email = ?", [$token, $email]);

                setcookie("remember_token", $token, [
                    'expires'  => time() + (86400 * 30), // 30 days
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            } else {
                mysqli_execute_query($conn, "UPDATE signup SET remember_token = NULL WHERE email = ?", [$email]);
                setcookie("remember_token", "", ['expires' => time() - 3600, 'path' => '/']);
            }

            header("Location: dashboard.php");
            exit();
        }
    }

    $error = "Login Failed: Incorrect Email or Password";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/style.css">
    <style>
        fieldset {
            width: 40%;
            padding: 20px;
        }

        input {
            font-size: 25px;
        }
    </style>
</head>

<body>
    <?php include './include/header.php'; ?>
    <main>
        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form action="" method="post" autocomplete="on">
            <fieldset>
                <legend>Login</legend>
                <input type="email" name="email" placeholder="Email" autocomplete="username" required>
                <br><br>
                <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
                <br><br>
                Remember Me: <input type="checkbox" name="remember" <?php echo isset($_COOKIE['remember_token']) ? 'checked' : ''; ?>>
                <br><br>
                <input type="submit" name="login" value="Login">
                <br><br>
                <p>Not regitered yet?</p><a href="/signup.php">Sign up here</a>

            </fieldset>
        </form>
    </main>
    <?php include './include/footer.php'; ?>
</body>

</html>
<?php
include 'connection.php';
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM signup WHERE email='$email' AND password='$password'";
    $data = mysqli_query($conn, $query);


    if (mysqli_num_rows($data) == 1) {
        $_SESSION['email'] = $email; // Store email in session

        // Check if "Remember Me" is checked
        if (isset($_POST['remember'])) {
            // Set cookie for 01 days (86400 seconds = 01 day)
            setcookie("user_email", $email, time() + 86400, "/");
        } else {
            // Clear the cookie if unchecked (- 3600 = 1 hour past from the current time)
            setcookie("user_email", "", time() - 3600, "/");
        }

        header("Location: dashboard.php");  // Redirect to index.php after successful login
        exit();
    } else {
        echo "Login Failed";
    }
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
        main {
            padding: 20px;
        }

        fieldset {
            padding: 20px;
            width: 40%;
        }

        input {
            width: 250px;
            height: 30px;
        }
    </style>
</head>

<body>
    <?php include './include/header.php'; ?>

    <form action="" method="post" autocomplete="on">
        <fieldset>
            <legend>Login</legend>
            <input type="email" name="email" placeholder="Email" required>
            <br><br>
            <input type="password" name="password" placeholder="Password" required>

            <!-- Remember Me Checkbox -->
            <br /><br />
            Remember Me: <input type="checkbox" name="remember" <?php echo isset($_COOKIE['user_email']) ? 'checked' : ''; ?>>
            <br><br>

            <input type="submit" name="login" value="Login">
        </fieldset>
    </form>

    <?php include './include/footer.php'; ?>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Access Denied Bug (1045)</title>
    </head>

    <body>
        <?php include '../include/header.php'; ?>

        <h1>17.1 The Bug: Wrong Password in new mysqli()</h1>
        <h2>When the password is wrong, PHP fails to connect before even reaching your SQL queries:</h2>
        <?php
        mysqli_report(MYSQLI_REPORT_OFF);

        // Passing a wrong password triggers Error 1045
        $conn = new mysqli("localhost", "root", "wrong_password", "my_db");

        if ($conn->connect_errno == 1045) {
            // Outputs: Access Denied (1045): Check your MySQL username or password!
            echo "Access Denied (1045): Check your MySQL username or password!";
        } elseif ($conn->connect_error) {
            echo "Connection failed: " . $conn->connect_error;
        } else {
            echo "Connected successfully!";
        }
        ?>
    </body>

    </html>

</body>

</html>
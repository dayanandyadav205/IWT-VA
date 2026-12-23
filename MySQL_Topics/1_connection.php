<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>1. Connect to MySQL (new mysqli)</h1>
    <h2>Before running any SQL command, PHP must establish a connection to your MySQL server.</h2>

    <?php
    $host = "localhost";
    $user = "root";
    $password = "Abc@12345678";

    // Create connection
    $conn = mysqli_connect($host, $user, $password);

    // Check connection
    if ($conn) {
        echo "Connected successfully!";
    } else {
        echo "Connection failed";
    }

    ?>

</body>

</html>
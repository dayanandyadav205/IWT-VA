<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>2. Create a Database (CREATE DATABASE)</h1>
    <h2>If you haven't created a database yet, connect 
        without specifying a $dbname and run the 
        CREATE DATABASE command.</h2>

    <?php
    // include '1_connection.php';
    $conn = new mysqli("localhost", "root", "Abc@12345678");

    $query = "CREATE DATABASE IF NOT EXISTS test_db";
    $data = mysqli_query($conn, $query);
    if ($data) {
        echo "Database created successfully";
    } else {
        echo "Connection failed";
    }
    ?>


</body>

</html>
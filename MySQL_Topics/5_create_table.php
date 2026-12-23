<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>3. Create a Table (CREATE TABLE)</h1>
    <h2>Defines the columns and data types for storing records.</h2>

    <?php
    $conn = new mysqli("localhost", "root", "Abc@12345678", "test_db");
    $query = "CREATE TABLE IF NOT EXISTS users_new
    (id INT AUTO_INCREMENT PRIMARY KEY, 
    name VARCHAR(100) NOT NULL, 
    email VARCHAR(100) UNIQUE NOT NULL)";

    $data = mysqli_query($conn, $query);
    if ($data) {
        echo "Table created successfully";
    } else {
        echo "Connection failed";
    }
    ?>



</body>

</html>
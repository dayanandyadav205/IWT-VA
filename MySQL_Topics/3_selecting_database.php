<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Database</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Select a Database (USE / mysqli_select_db)</h1>
        <h2>Selects or switches to a specific database after connecting to the MySQL server.</h2>

        <?php
        // 1. Connect to the MySQL server without specifying a database
    $conn = new mysqli("localhost", "root", "Abc@12345678");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // 2. Select the database using mysqli_select_db()
        if (mysqli_select_db($conn, "test_db")) {
            echo "Database 'test_db' selected successfully.";
        } else {
            echo "Error selecting database: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listing Table Names</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Listing Table Names (SHOW TABLES)</h1>
        <h2>Retrieves and displays all table names inside the selected database.</h2>

        <?php
        $conn = new mysqli("localhost", "root", "Abc@12345678", "test_db");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $query = "SHOW TABLES";
        $result = mysqli_query($conn, $query);

        if ($result->num_rows > 0) {
            echo "<ul>";
            while ($row = $result->fetch_array()) {
                echo "<li>" . $row[0] . "</li>";
            }
            echo "</ul>";
        } else {
            echo "0 tables found in 'my_db'.";
        }

        $conn->close();
        ?>
    </main>
</body>

</html>
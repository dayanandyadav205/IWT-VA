<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listing Databases</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Listing User Databases</h1>
        <h2>Retrieves and displays a clean list of custom databases, excluding MySQL system databases.</h2>

        <?php
           $conn = new mysqli("localhost", "root", "Abc@12345678");


        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Lists only custom databases by excluding built-in system schemas
        $query = "SHOW DATABASES WHERE `Database` NOT IN ('information_schema', 'mysql', 'performance_schema', 'sys')";
        $result = mysqli_query($conn, $query);

        if ($result->num_rows > 0) {
            echo "<ul>";
            while ($row = $result->fetch_assoc()) {
                echo "<li>" . $row["Database"] . "</li>";
            }
            echo "</ul>";
        } else {
            echo "0 custom databases found.";
        }

        $conn->close();
        ?>
    </main>
</body>

</html>
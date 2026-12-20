<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Database</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Delete Database (DROP DATABASE)</h1>
        <h2>Permanently removes a database and all tables inside it.</h2>

        <?php
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli("localhost", "root", "12345");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // 'IF EXISTS' prevents an error if the database is already deleted
        $query = "DROP DATABASE IF EXISTS my_db";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "Database 'my_db' deleted (or did not exist).";
        } else {
            echo "Error deleting database: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>

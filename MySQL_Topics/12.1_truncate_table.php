<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Truncate Table</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Clear All Table Data (TRUNCATE TABLE)</h1>
        <h2>Deletes all rows from a table and resets the auto-increment ID, while keeping the table structure.</h2>

        <?php
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli("localhost", "root", "12345", "my_db");

        $query = "TRUNCATE TABLE users";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "All records in 'users' cleared successfully.";
        } else {
            echo "Error truncating table: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>
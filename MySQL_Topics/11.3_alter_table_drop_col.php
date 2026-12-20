<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drop Column</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Drop Column (ALTER TABLE ... DROP COLUMN)</h1>
        <h2>Deletes an existing column and all its data from a table.</h2>

        <?php
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli("localhost", "root", "12345", "my_db");

        $query = "ALTER TABLE users DROP COLUMN phone";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "Column 'phone' dropped successfully from 'users'.";
        } elseif (mysqli_errno($conn) == 1091) {
            echo "Notice: Column 'phone' does not exist or was already dropped.";
        } else {
            echo "Error dropping column: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify Column</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Modify Column (ALTER TABLE ... MODIFY COLUMN)</h1>
        <h2>Changes the data type, size, or constraints of an existing column.</h2>

        <?php
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli("localhost", "root", "12345", "my_db");

        // Example: Changing 'name' from VARCHAR(100) to VARCHAR(200) NOT NULL
        $query = "ALTER TABLE users MODIFY COLUMN name VARCHAR(200) NOT NULL";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "Column 'name' modified successfully in 'users'.";
        } elseif (mysqli_errno($conn) == 1054) {
            echo "Error: Column 'name' does not exist in the table.";
        } else {
            echo "Error modifying column: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>
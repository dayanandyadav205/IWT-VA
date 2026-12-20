<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drop Table</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Drop Table (DROP TABLE)</h1>
        <h2>Permanently deletes a table and all of its data from the database.</h2>

        <?php
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli("localhost", "root", "12345", "my_db");

        $query = "DROP TABLE users";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "Table 'users' dropped successfully.";
        } elseif (mysqli_errno($conn) == 1051) {
            echo "Notice: Table 'users' does not exist or was already dropped.";
        } else {
            echo "Error dropping table: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>

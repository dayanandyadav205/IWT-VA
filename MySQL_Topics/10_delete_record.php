<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Data</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>7. Delete Data (DELETE)</h1>
        <h2>Removes existing records from a table based on a condition.</h2>

        <?php
        $conn = new mysqli("localhost", "root", "12345678", "test_db");

        $query = "DELETE FROM users WHERE id = 7";

        if (mysqli_query($conn, $query)) {
            if ($conn->affected_rows > 0) {
                echo "Record deleted successfully.";
            } else {
                echo "No matching record found to delete.";
            }
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>
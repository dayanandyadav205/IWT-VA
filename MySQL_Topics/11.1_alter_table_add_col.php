<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alter Table</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>Alter Table (ALTER TABLE)</h1>
        <h2>Adds, modifies, or deletes columns in an existing table.</h2>

        <?php
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = new mysqli("localhost", "root", "12345678", "test_db");

        // Example: Adding a new 'phone' column to the 'users' table
        $query = "ALTER TABLE users ADD COLUMN phone VARCHAR(15) AFTER email";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "Table 'users' altered successfully (column 'phone' added).";
        } elseif (mysqli_errno($conn) == 1060) {
            echo "Notice: Column 'phone' already exists in the table.";
        } else {
            echo "Error altering table: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>
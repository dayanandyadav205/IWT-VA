<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>6. Update Data (UPDATE)</h1>
        <h2>Modifies existing records in a table based on a condition.</h2>

        <?php
        mysqli_report(MYSQLI_REPORT_OFF); // Prevents fatal crash on duplicate entry
        $conn = new mysqli("localhost", "root", "12345678", "test_db");

        $query = "UPDATE users SET email = 'chanchal1@example.com' WHERE id = 6";
        $data = mysqli_query($conn, $query);

        if ($data) {
            if ($conn->affected_rows > 0) {
                echo "Record updated successfully.";
            } else {
                echo "No matching record found or data was already up to date.";
            }
        } elseif (mysqli_errno($conn) == 1062) {
            echo "Error: Duplicate entry! This email already belongs to another user.";
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }

        $conn->close();
        ?>
    </main>
</body>

</html>

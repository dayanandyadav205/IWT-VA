<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <main>
        <h1>14.2 The Fix: Adding mysqli_report(MYSQLI_REPORT_OFF);</h1>
        <h2>Output on screen: Query failed: Table 'my_db.wrong_table' doesn't exist</h2>
    </main>
    <?php
    mysqli_report(MYSQLI_REPORT_OFF); // <-- FIX: Prevents fatal crash

    $conn = new mysqli("localhost", "root", "12345", "my_db");

    $query = "SELECT * FROM wrong_table";
    $result = mysqli_query($conn, $query); // <-- Returns false instead of crashing

    if ($result) {
        echo "Data fetched successfully.";
    } else {
        // Now this runs and displays the exact reason!
        echo "Query failed: " . mysqli_error($conn);
    }
    ?>

</body>

</html>
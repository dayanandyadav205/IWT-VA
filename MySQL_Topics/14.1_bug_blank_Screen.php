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
        <h1>14.1 The Bug: Blank Screen (Without MYSQLI_REPORT_OFF)</h1>
        <h2>Output on screen: (Completely blank white page)</h2>
    </main>
    <?php
    $conn = new mysqli("localhost", "root", "12345", "my_db");

    // Query fails because 'wrong_table' does not exist
    $query = "SELECT * FROM wrong_table";
    $result = mysqli_query($conn, $query); // <-- CRASHES HERE! Script stops completely.

    if ($result) {
        echo "Data fetched successfully.";
    } else {
        // This message NEVER prints on screen
        echo "Query failed: " . mysqli_error($conn);
    }
    ?>
</body>

</html>
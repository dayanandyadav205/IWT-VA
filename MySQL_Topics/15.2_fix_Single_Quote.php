<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>SQL Quote Bug</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>15.2 The Fix: Using Prepared Statements </h1>
    <h2>Prepared statements separate the SQL command from the data completely (? placeholders), making apostrophes and SQL injection attacks impossible:</h2>
    <?php
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = new mysqli("localhost", "root", "12345", "my_db");

    $name = "O'Connor";
    $email = "oconnor@example.com";

    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email); // "ss" = two strings

    if ($stmt->execute()) {
        echo "Inserted 'O'Connor' safely using a prepared statement!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    ?>

</body>

</html>
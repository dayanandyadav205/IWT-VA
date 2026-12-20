<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>SQL Quote Bug</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>15.1 The Bug: Single Quote Breaks SQL</h1>
    <h2>Because single quotes mark the start and end of text in SQL, putting O'Connor directly into the query creates three single quotes and breaks the syntax:</h2>
    <?php
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = new mysqli("localhost", "root", "12345", "my_db");

    $name = "O'Connor";
    $email = "oconnor@example.com";

    // BROKEN SQL generated: INSERT INTO users (name, email) VALUES ('O'Connor', 'oconnor@example.com')
    $query = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
    $data = mysqli_query($conn, $query);

    if ($data) {
        echo "Inserted successfully.";
    } else {
        // Outputs: You have an error in your SQL syntax... near 'Connor', 'oconnor@example.com')'
        echo "Error: " . mysqli_error($conn);
    }
    ?>
</body>

</html>
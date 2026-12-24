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
        <h1>8. Read / Fetch Data (SELECT)</h1>
        <h2>Retrieves data from a table and loops through the results to display them.</h2>

        <?php
        $conn = new mysqli("localhost", "root", "12345678", "test_db");

        $query = "SELECT id, name, email FROM users";

        $result = mysqli_query($conn, $query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "ID: " . $row["id"] . " " . "Name: " . " " . $row["name"] . " " . "Email: " . $row["email"] . "<br>";
            }
        } else {
            echo "0 results found.";
        }
        ?>

    </main>

</body>

</html>
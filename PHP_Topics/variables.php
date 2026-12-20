<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Variables</title>
</head>

<body>
<?php include '../include/header.php'; ?>

    <main>
        <h1>PHP Variables</h1>
 
    <?php
    $name = "Alex";          // String
    $age = 25;               // Integer
    $price = 19.99;          // Float
    $colors = ["Red", "Blue", "Green"]; // Array

    // Concatenating (joining) strings and variables using a dot (.)
    echo "Name: " . $name . ", Age: " . $age;
    echo "<br>";
    echo "Price:" . $price;
    echo "<br>";
    echo "Color: " . $colors[1];
    ?>
   </main>
</body>

</html>
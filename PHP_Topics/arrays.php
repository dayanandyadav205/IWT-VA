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
        <h2>Indexed Array</h2>
        <?php
        $fruits = array("apple", "banana", "cherry");
        echo $fruits[0]; // Outputs: apple
        ?>

        <br /><br />

        <h2>Associative Array</h2>
        <?php
        $person = array("name" => "Dayanand Yadav", "city" => "Barwaha");
        echo $person["name"];
        ?>

        <br /><br />

        <h2>Multidimensional Array</h2>
        <?php
        $cars = array(
            array("Maruti", 22, 18),
            array("TATA", 15, 13)
        );
        echo $cars[0][0] . ": In stock: " . $cars[0][1] . ", sold: " . $cars[0][2] . ".<br>";
        echo $cars[1][0] . ": In stock: " . $cars[1][1] . ", sold: " . $cars[1][2] . ".<br>";
        ?>

    </main>
    <?php include '../include/footer.php'; ?>

</body>

</html>
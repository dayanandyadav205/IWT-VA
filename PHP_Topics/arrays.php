<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrays</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h2>Indexed Array</h2>
    <?php
    $car = array("Maruti", "TATA", "HONDA");
    echo $car[0] . " " . $car[1] . " " . $car[2];
    ?>

    <h2>Associative Array</h2>
    <?php
    $car = array("Name" => "Maruti", "Model" => "800");
    echo $car["Name"] . " " . $car["Model"];
    ?>

    <h2>Multidimensional Array</h2>
    <?php
    $car = array(
        array("Maruti", "800", 5000000),
        array("TATA", "T5000", 5000000)
    );

    echo $car[0][0] . " " . $car[0][1] . " " . $car[0][2];
    echo "<br/>";
    echo $car[1][0] . " " . $car[1][1] . " " . $car[1][2];

    ?>
    </main>

        <?php include '../include/footer.php'; ?>

</body>

</html>
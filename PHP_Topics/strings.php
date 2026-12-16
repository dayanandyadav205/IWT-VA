<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strings</title>
</head>
    <h1>PHP Strigs</h1>
    <h2>Double quoted string output </h2>
    <?php
    $x = "Dayanand";
    echo "Hello $x"; // Returns Hello Dayanand
    ?>

    <h2>Single quoted string output </h2>
    <?php
    $x = "Dayanand";
    echo 'Hello $x'; // Returns Hello Dayanand
    ?>

    <h2>PHP strlen() function returns the length of a string</h2>
    <?php
    echo strlen("Hello world!");
    ?>

    <h2>The PHP str_word_count() function counts the number of words in a string.</h2>
    <?php
    echo str_word_count("Hello world!");
    ?>

    <h2>The PHP strtoupper() function returns a string in upper case</h2>
    <?php
    $x = "Hello World!";
    echo strtoupper($x);
    ?>

    <h2>The PHP strtolower() function returns a string in lower case</h2>
    <?php
    $x = "DAYANAND";
    echo strtolower($x);
    ?>

    <h2>String Concatenation</h2>
    <h3>To concatenate, or combine, two strings you can use the .operator</h3>
    <?php
    $x = "Hello";
    $y = "World";
    echo $x . " " . $y;
    ?>
    </body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>PHP Functions Example 1</h1>

    <?php
    function separator(int $count) //FUNCTION DECLARE
    {
        for ($i = 0; $i < $count; $i++) {
            echo "A";
        }
    }
    separator(5) //FUNCTION CALLING
    ?>

    <h1>PHP Functions Example 2</h1>

    <form action="" method="post">
        <input type="number" name="user_number" placeholder="Enter a number">
        <input type="submit" name="submit">
    </form>

    <?php
    function oddEven(int $number)
    {
        if ($number % 2 == 0) {
            echo "Number is Even";
        } else {
            echo "Number is odd";
        }
    }

    if (isset($_POST['submit'])) {
        $user_input = $_POST['user_number'];
        oddEven($user_input);
    }
    ?>







    </main>

    <?php include '../include/footer.php'; ?>

</body>

</html>
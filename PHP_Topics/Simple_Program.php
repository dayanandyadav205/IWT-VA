<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Simple Program</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>PHP Simple Program 1</h1>

        <?php
        echo "Hello World!";
        ?>

        <h1>PHP Simple Program 2</h1>
        <form action="" method="post">
            <input type="text" name="fname" id="">
            <input type="submit" name="submit">
        </form>
        <?php
        if (isset($_POST['submit'])) {
            $fname = $_POST['fname'];
            echo "Hello:" . $fname;
        }
        ?>
    </main>
    <?php include '../include/footer.php'; ?>
</body>

</html>
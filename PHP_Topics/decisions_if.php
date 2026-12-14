<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decisions & Looping</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>Decisions & Looping</h1>

    <h1>PHP Decision</h1>
    <h2>If conditions</h2>
    <form action="" method="POST">
        <input type="number" name="myMarks" placeholder="Input your marks out of 100" required>
        <input type="submit" name="submit" value="Calculate Your Grade">
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $myMarks = $_POST['myMarks'];
        if ($myMarks <= 40) {
            echo "You are passed with C Grade";
        }
    }
    ?>
    <?php include '../include/footer.php'; ?>

</body>

</html>
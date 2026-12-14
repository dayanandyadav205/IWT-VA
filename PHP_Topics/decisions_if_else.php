<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PHP Decision</title>
</head>

<body>
        <?php include '../include/header.php'; ?>

    <h1>PHP Decision</h1>
    <h2>If else conditions</h2>
    <form action="" method="POST">
        <input type="number" name="myMarks" placeholder="Input your marks out of 100" min="0" max="100" required>
        <input type="submit" name="submit" value="Calculate Your Grade">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $myMarks = $_POST['myMarks'];

        if ($myMarks < 33) {
            echo "You failed.";
        } else {
            echo "You passed ";
        }
    }
    ?>

        <?php include '../include/footer.php'; ?>

</body>

</html>
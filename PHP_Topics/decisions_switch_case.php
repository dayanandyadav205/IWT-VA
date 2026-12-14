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

    <h2>Switch case</h2>
    <form action="#" method="post">
        <input type="number" name="percentage">
        <input type="submit" name="submit">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $percentage = $_POST['percentage'];

        switch (true) {
            case ($percentage >= 80): {
                    echo "You are passed with first division & distinction";
                }
            case ($percentage >= 60 && $percentage < 80): {
                    echo "You are passed with first division";
                }
        }
    }
    ?>

    <?php include '../include/footer.php'; ?>

</body>

</html>
<!DOCTYPE html>
<html>

<head>
    <style>
        input {
            width: 70%;
        }
    </style>
</head>
<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>PHP Foreach Loop</h1>
        <form method="POST" action="">
            <input type="number" name="marks[]" placeholder="Subject 1 marsk out of 100" required><br>
            <input type="number" name="marks[]" placeholder="Subject 2 marsk out of 100" required><br>
            <input type="number" name="marks[]" placeholder="Subject 3 marsk out of 100" required><br>
            <input type="number" name="marks[]" placeholder="Subject 4 marsk out of 100" required><br>
            <input type="submit" name="submit" value="Calculate Percentage">
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $marks = $_POST['marks'];
            $obtainedMarks = 0;
            $grandTotal = 400;

            foreach ($marks as $mark) {
                $obtainedMarks += (float)$mark;
            }
            $percentage = ($obtainedMarks / $grandTotal) * 100;
            echo "Percentageee: " . $percentage . "%";
        }
        ?>

    </main>
    <?php include '../include/footer.php'; ?>

</body>

</html>
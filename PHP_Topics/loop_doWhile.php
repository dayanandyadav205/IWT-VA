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
        <h1>PHP Do...While Loop</h1>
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
            $totalSubjects = count($marks);
            $i = 0;

            do {
                $mark = (float)$marks[$i];
                $obtainedMarks += $mark;
                $i++;
            } while ($i < $totalSubjects);

            $percentage = ($obtainedMarks / $grandTotal) * 100;
            echo "Percentage: " . $percentage . "%";
        }
        ?>
    </main>
    <?php include '../include/footer.php'; ?>

</body>

</html>
<!DOCTYPE html>
<html>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>PHP For Loop</h1>
        <form method="POST" action="">
            <input type="text" name="marks[]" placeholder="Subject 1" required><br>
            <input type="text" name="marks[]" placeholder="Subject 2" required><br>
            <input type="text" name="marks[]" placeholder="Subject 3" required><br>
            <input type="text" name="marks[]" placeholder="Subject 4" required><br>
            <input type="submit" name="submit" value="Calculate Percentage">
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $marks = $_POST['marks'];
            $obtainedMarks = 0;
            $grandTotal = 400;
            $totalSubjects = count($marks);

            for ($i = 0; $i < $totalSubjects; $i++) {
                $mark = (float)$marks[$i];
                $obtainedMarks += $mark;
            }

            $percentage = ($obtainedMarks / $grandTotal) * 100;
            echo "Percentageee: " . $percentage . "%";
        }
        ?>
    </main>
    <?php include '../include/footer.php'; ?>

</body>

</html>
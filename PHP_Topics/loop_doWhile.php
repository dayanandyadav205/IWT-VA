<?php
$resultMessage = "";

if (isset($_POST['submit'])) {
    $marks = $_POST['marks'];
    $obtainedMarks = 0;
    $grandTotal = 400;
    $isValid = true;
    $totalSubjects = count($marks);
    $i = 0;

    // Ensure the array is not empty before starting a do...while loop
    if ($totalSubjects > 0) {
        do {
            $mark = (float)$marks[$i];

            // Check if input is numeric and between 0 and 100
            if (!is_numeric($mark) || $mark < 0 || $mark > 100) {
                $resultMessage = "Please enter marks between 0 & 100.";
                $isValid = false;
                break; // Exits the do...while loop immediately
            }
            $obtainedMarks += $mark;
            $i++;
        } while ($i < $totalSubjects);
    }

    if ($isValid && $totalSubjects > 0) {
        $percentage = ($obtainedMarks / $grandTotal) * 100;
        $resultMessage = "Percentage: " . number_format($percentage, 2) . "%";
    }
}
?>

<!DOCTYPE html>
<html>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>PHP Do...While Loop</h1>
        <form method="POST" action="">
            <input type="text" name="marks[]" placeholder="Subject 1" required><br>
            <input type="text" name="marks[]" placeholder="Subject 2" required><br>
            <input type="text" name="marks[]" placeholder="Subject 3" required><br>
            <input type="text" name="marks[]" placeholder="Subject 4" required><br>
            <input type="submit" name="submit" value="Calculate Percentage">
        </form>

        <div id="result">
            <?php echo htmlspecialchars($resultMessage); ?>
        </div>
    </main>
    <?php include '../include/footer.php'; ?>

</body>

</html>
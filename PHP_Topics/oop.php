<?php

class GradeCalculator
{
    public function percentage(array $marks, float $total = 400): float
    {
        $obtained = 0;

        for ($i = 0; $i < count($marks); $i++) {
            $obtained += (float)$marks[$i];
        }

        return round(($obtained / $total) * 100, 2);
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        fieldset {
            margin: 20px;
            padding: 20px;
        }

        input {
            width: 350px;
            font-size: 20px;
        }
    </style>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>PHP OOP </h1>
        <h2>Percentage Calculator</h2>
        <form method="POST">
            <fieldset>
                <input type="number" name="marks[]" placeholder="TOC marks out of 100" required><br><br>
                <input type="number" name="marks[]" placeholder="DBMS marks out of 100" required><br><br>
                <input type="number" name="marks[]" placeholder="Cyber Security 3 marks out of 100" required><br><br>
                <input type="number" name="marks[]" placeholder="IWT marks out of 100" required><br><br>
                <input type="submit" name="submit" value="Calculate Percentage">
                <br><br>

                <?php
                if (isset($_POST['submit'])) {
                    // 1. Create the object with empty parentheses
                    $calc = new GradeCalculator();

                    // 2. Pass the form data directly into the method
                    echo  "<h2>Percentage: " . $calc->percentage($_POST['marks']) . "%"."</h2>";
                }
                ?>
            </fieldset>
        </form>



    </main>
    <?php include '../include/footer.php'; ?>
</body>

</html>
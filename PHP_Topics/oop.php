<?php

class GradeCalculator
{
    private array $marks;
    private float $total;

    public function __construct(array $marks, float $total = 400)
    {
        $this->marks = $marks;
        $this->total = $total;
    }

    public function percentage(): float
    {
        $obtained = 0;

        for ($i = 0; $i < count($this->marks); $i++) {
            $obtained += (float)$this->marks[$i];
        }

        return round(($obtained / $this->total) * 100, 2);
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <style>
        input {
            width: 300px;
            /* height: 30px; */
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
            <input type="number" name="marks[]" placeholder="Subject 1 marsk out of 100" required><br>
            <input type="number" name="marks[]" placeholder="Subject 2 marsk out of 100" required><br>
            <input type="number" name="marks[]" placeholder="Subject 3 marsk out of 100" required><br>
            <input type="number" name="marks[]" placeholder="Subject 4 marsk out of 100" required><br>
            <input type="submit" name="submit" value="Calculate Percentage">
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $calc = new GradeCalculator($_POST['marks']);
            echo "Percentage: " . $calc->percentage() . "%";
        }
        ?>

    </main>
    <?php include '../include/footer.php'; ?>
</body>

</html>
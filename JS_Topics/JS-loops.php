<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <bookname>JS Loops</bookname>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <main>
        <h1>JS loops</h1>
        <h2 id="loopName"></h2>
        <h3>To calculate the percentage of student</h3>
        <label>TOC Marks</label>
        <input type="number" class="Marks" placeholder="Out of 100">
        <br />
        <label>DBMS Marks</label>
        <input type="number" class="Marks" placeholder="Out of 100">
        <br />
        <label>Cyber Sec Marks</label>
        <input type="number" class="Marks" placeholder="Out of 100">
        <br />
        <label>IWT Marks</label>
        <input type="number" class="Marks" placeholder="Out of 100">
        <p id="result">Percentage1: </p>
        <button onclick="calculatePercentageForEach()">Calculate Percentage</button>
    </main>

    <script>
        function calculatePercentageFor() {
            let inputs = document.getElementsByClassName('Marks');
            let obtainedMarks = 0;
            const grandTotal = 400;

            for (let i = 0; i < inputs.length; i++) {
                let mark = parseFloat(inputs[i].value);

                if (isNaN(mark) || mark < 0 || mark > 100) {
                    alert("Please Enter the marks between 0 & 100");
                    return;
                }
                obtainedMarks += mark;
            }
            let percentage = obtainedMarks / grandTotal * 100;
            document.getElementById('result').innerHTML = "Percentage: " + percentage;
            document.getElementById("loopName").innerHTML = "JS For Loop Example";
        }
    </script>

    <script>
        function calculatePercentageForEach() {
            // querySelectorAll returns a NodeList, which supports .forEach() natively
            let inputs = document.querySelectorAll('.Marks');
            let obtainedMarks = 0;
            let isValid = true;
            const grandTotal = 400;

            inputs.forEach(function(input) {
                // Skip remaining checks if an invalid mark was already found
                if (!isValid) return;

                let mark = parseFloat(input.value);

                if (isNaN(mark) || mark < 0 || mark > 100) {
                    alert("Please Enter the marks between 0 & 100");
                    isValid = false;
                    return;
                }
                obtainedMarks += mark;
            });

            // Stop function execution if validation failed
            if (!isValid) return;

            let percentage = (obtainedMarks / grandTotal) * 100;
            document.getElementById('result').innerHTML = "Percentage: " + percentage.toFixed(2) + "%";
            document.getElementById("loopName").innerHTML = "JS Foreach Loop Example";
        }
    </script>

    <script>
        function calculatePercentageWhileLoop() {
            let inputs = document.getElementsByClassName('Marks');
            let obtainedMarks = 0;
            const grandTotal = 400;
            let i = 0;

            while (i < inputs.length) {
                let mark = parseFloat(inputs[i].value);

                if (isNaN(mark) || mark < 0 || mark > 100) {
                    alert("Please Enter the marks between 0 & 100");
                    return;
                }

                obtainedMarks = obtainedMarks + mark;
                i++;
            }

            let percentage = obtainedMarks / grandTotal * 100;
            document.getElementById('result').innerHTML = +percentage + "%";
            document.getElementById("loopName").innerHTML = "JS While Loop Example";

        }
    </script>


    <script>
        function calculatePercentageDoWhileLoop() {
            let inputs = document.getElementsByClassName('Marks');
            let obtainedMarks = 0;
            const grandTotal = 400;

            let i = 0;
            do {
                let mark = Number(inputs[i].value);

                if (isNaN(mark) || mark < 0 || mark > 100) {
                    alert("Please Enter the marks between 0 & 100");
                    return;
                }

                obtainedMarks += mark;
                i++;
            } while (i < inputs.length);

            let percentage = obtainedMarks / grandTotal * 100;
            document.getElementById('result').innerHTML = "Percentage using Do While loop: " + percentage.toFixed(2) + "%";
            document.getElementById("loopName").innerHTML = "JS Do While Loop Example";

        }
    </script>

    <?php include '../include/footer.php'; ?>

</body>

</html>
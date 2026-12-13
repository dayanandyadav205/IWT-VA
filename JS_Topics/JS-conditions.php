<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <bookname>JavaScript Conditions</bookname>
    <style>
        ul {
            list-style-type: none;
        }
    </style>
    <script src="/js/script.js">

    </script>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>JavaScript Conditions</h1>
    <main>


        <h2>A Simple Quiz Application using if, if...else, nested if...else Condition</h2>

        <div class="question">
            <h4>Q.1 What is 7+2?</h4>
            <ul>
                <li><input type="radio" name="q1" id="">a. 7</li>
                <li><input type="radio" name="q1" id="">b. 5</li>
                <li><input type="radio" name="q1" id="correctAnsQ1">c. 9</li>
                <li><input type="radio" name="q1" id="">d. 10</li>
            </ul>
        </div>

        <div class="question">
            <h4>Q.2 What is 7-2?</h4>
            <ul>
                <li><input type="radio" name="q2" id="">a. 7</li>
                <li><input type="radio" name="q2" id="correctAnsQ2">b. 5</li>
                <li><input type="radio" name="q2" id="">c. 9</li>
                <li><input type="radio" name="q2" id="">d. 10</li>
            </ul>
        </div>

        <div class="question">
            <h4>Q.3 What is 7*2?</h4>
            <ul>
                <li><input type="radio" name="q3" id="">a. 7</li>
                <li><input type="radio" name="q3" id="">b. 5</li>
                <li><input type="radio" name="q3" id="">c. 9</li>
                <li><input type="radio" name="q3" id="correctAnsQ3">d. 14</li>
            </ul>
        </div>

        <div class="question">
            <h4>Q.4 What is 7/2?</h4>
            <ul>
                <li><input type="radio" name="q4" id="">a. 3.7</li>
                <li><input type="radio" name="q4" id="correctAnsQ4">b. 3.5</li>
                <li><input type="radio" name="q4" id="">c. 3.9</li>
                <li><input type="radio" name="q4" id="">d. 3.1</li>
            </ul>
        </div>

        <p id="CorrectAnswers">Correct answers: </p>
        <p id="wrongAnswers">Wrong Answers: </p>
        <p id="unAnswered">unAnswered: </p>
        <p id="percentage">Percentage: </p>
        <button onclick="showQuizScore()">Score</button>
    </main>
    
    <main>
        <h2>Switch Case</h2>
        <h3>A Simple Calculator</h3>
        <input type="number" id="num1" placeholder="Enter the first No.">
    <br/>
    <input type="number" id="num2" placeholder="Enter Second No.">
    <br/>
    <select id="operator">
        <option value="+">(+) Addition</option>
        <option value="-">(-) Substraction</option>
        <option value="*">(*) Multiplication</option>
        <option value="/">(/) Division</option>
    </select>
    <br/>
    <p id="result">Result: </p>
    <button onclick="calculate()">Calculate</button>
</main>

<script>
    
</script>
    <?php include '../include/footer.php'; ?>

</body>

</html>


<script>

</script>

<script>
    function showQuizScore() {
        let score = 0;
        let percentage = 0;
        let wrongAnswers = 0;
        let unAnswered = 0;

        // Question1
        if (document.querySelector('input[name = "q1"]:checked')) {
            if (document.getElementById('correctAnsQ1').checked) {
                score++;
            } else {
                wrongAnswers++;
            }

        } else {
            unAnswered++;
        }

        // Question2
        if (document.querySelector('input[name="q2"]:checked')) {
            if (document.getElementById('correctAnsQ2').checked) {
                score++;
            } else {
                wrongAnswers++;
            }
        } else {
            unAnswered++;
        }

        // Question3
        if (document.querySelector('input[name="q3"]:checked')) {
            if (document.getElementById('correctAnsQ3').checked) {
                score++;
            } else {
                wrongAnswers++;
            }
        } else {
            unAnswered++;
        }

        // Question4
        if (document.querySelector('input[name="q4"]:checked')) {
            if (document.getElementById('correctAnsQ4').checked) {
                score++;
            } else {
                wrongAnswers++;
            }
        } else {
            unAnswered++;
        }

        document.getElementById('CorrectAnswers').innerHTML = "Correct answers::" + score;
        document.getElementById('wrongAnswers').innerHTML = "Wrong answers::" + wrongAnswers;
        document.getElementById('unAnswered').innerHTML = "unAnswered::" + unAnswered;
        percentage = score / 4 * 100;
        document.getElementById('percentage').innerHTML = "Percentage:" + percentage;
    }
</script>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JS Introduction</title>

</head>

<body>
        <?php include '../include/header.php'; ?>

    <script>
        function changeText(){
            document.getElementById('myPara').innerHTML = "Hello I am JavaScript";
            document.getElementById('myPara').style.color = "#00FF00";
        }
    </script>
    <main>
        <h1>JavaScriot Introduction</h1>
        <p id="myPara">Hello I am HTML Content</p>
        <button onclick="changeText()">Click here</button>
    </main>

    

</body>

</html>
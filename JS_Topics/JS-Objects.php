<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JS-Objects</title>
</head>

<body>
    <main>
        <h1>JS-Objects</h1>

        <img src="" alt="" id="carImg">
        <p id="carInfo"></p>

        <button onclick="getCarInfo()">Get Fiat Car info</button>

        <script>
            // let a = 10;
            let car = {
                Image: "/images/fiat.jpg",
                Brand: "Fiat",
                Model: "5000",
                Color: "Red"
            };

          
            function getCarInfo() {
                document.getElementById('carImg').src = car.Image;
                document.getElementById('carImg').style.width = "200px";

                document.getElementById('carInfo').innerHTML = "<b>Brand: </b>" + car.Brand + "<br/>" + "<b>Model: </b>" + car.Model + "<br/>" + "<b>Color: </b>" + car.Color;

            }

        
        </script>
    </main>
</body>

</html>
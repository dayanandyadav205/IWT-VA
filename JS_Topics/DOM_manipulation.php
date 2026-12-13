<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- <meta http-equiv="refresh" content="1"> -->
  <bookname>DOM_manipulation</bookname>
</head>

<body>
   <?php include '../include/header.php'; ?>
  <main>
    <h1>DOM_manipulation</h1>
    <h4>User Defind Object</h4>
    <img src="" alt="" id="carImg">
    <p id="carInfo"></p>
    <button onclick="getCarInfo()">Get Car Info</button>
    <button onclick="removeCarInfo()">Remove Car info</button>

    <script>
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

      function removeCarInfo() {
        document.getElementById('carImg').src = "";
        document.getElementById('carImg').style.width = "";
        document.getElementById('carInfo').innerHTML = "";
      }
    </script>

    <script>
      
    </script>
  </main>
</body>

</html>
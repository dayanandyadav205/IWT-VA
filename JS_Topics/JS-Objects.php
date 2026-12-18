<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <meta http-equiv="refresh" content="1"> -->
    <title>JS-Objects</title>
</head>

<body>
    <main>
          <?php include '../include/header.php'; ?>

        <h1>JS-Objects</h1>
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

            function removeCarInfo(){
                document.getElementById('carImg').src = "";
                document.getElementById('carImg').style.width = "";
                document.getElementById('carInfo').innerHTML = "";
        
            }
        </script>

        <h4>Inbuilt (predefined) Object</h4>
<h5>To Display Date & Time </h5>

<p id="todayDate"></p>

<p id="day"></p>
<!-- <button onclick="getDate()">Get Today's Date</button> -->

<p id="todayTime"></p>
<!-- <button onclick="showTime()">Show me the Time</button> -->

<script>
   
        let months = ["jan", "Feb", "Mar", "Apr", "May", "Jun","Jul","Aug","Sept", "oct", "Nov", "Dec"];
        let days = ["sun", "mon"];
        let todayDate = new Date();

        let day = days[todayDate.getDay()];
        let dd = todayDate.getDate();
        let mm =months[todayDate.getMonth()];
        // let mm = todayDate.getMonth()+1;
        let yyyy = todayDate.getFullYear();

        document.getElementById('day').innerHTML = day;
        document.getElementById('todayDate').innerHTML = dd +"-"+mm +"-"+yyyy;
    


    let todayTime = new Date();

    let hrs = todayTime.getHours();
    let mins = todayTime.getMinutes();
    let sec = todayTime.getSeconds();
    let ms = todayTime.getMilliseconds();

    document.getElementById('todayTime').innerHTML ="Time: " +hrs+":"+mins+":"+sec+":"+ms;

</script>
        
    </main>


    <!DOCTYPE html>
<html>

<head>
  <script>
    function validateFname() {
      let x = document.getElementById("fname").value;
      if (x == "") {
        document.getElementById('alert').innerHTML = "* Name must be filled out";
        return false;
      }
    }
  </script>
</head>

<body>
  <h2>JavaScript Validation</h2>
  <form action="#" onsubmit="return validateFname()">

    Name: <input type="text" id="fname"><br><br>
    <input type="submit" value="Submit"><br>
    <span id="alert" style="color: red;"></span>
  </form>
</body>

</html>

</body>

</html>
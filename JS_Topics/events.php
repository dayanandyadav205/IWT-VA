<!DOCTYPE html>
<html>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>JavaScript Events</h1>
        <br>
        <h2>The Mouse Events</h2>
        <button onclick="showDate()">Show Date on Click</button>

        <br><br>

        <div id="box" onmouseover="handleMouseOver()" onmouseout="handleMouseOut()" onmousedown="handleMousedown()" onmouseup="handleMouseup()" style="width:200px;height:100px;padding:16px;border:1px solid #000;">
            Move mouse over this box!
        </div>
        <br><br>

        <h2>The Keyboard & Form Events</h2>
        <form action="" name="f1" onsubmit="return chkpwd();">
            <fieldset style="width:50%;margin:auto;padding:20px;">
                <legend>Personal Information</legend>
                <input type="text" name="fname" id="fname"
                    oninput="upperCaseFname()"
                    onfocus="highlightField(this)"
                    onblur="resetField(this)"
                    placeholder="First Name">

                <br><br><input type="text" name="lname" id="lname"
                    onchange="upperCaseLname()"
                    onfocus="highlightField(this)"
                    onblur="resetField(this)" placeholder="Last Name">

                <br> <br><input type="email" name="email" placeholder="Email"
                    onfocus="highlightField(this)"
                    onblur="resetField(this)">

                <br> <br><input type="password" name="password" placeholder="Password"
                    onfocus="highlightField(this)"
                    onblur="resetField(this)">

                <br><br><input type="password" name="cpassword" placeholder="Confirm Password"
                    onfocus="highlightField(this)"
                    onblur="resetField(this)">

                <br><br><input type="submit" name="register" value="Signup">
            </fieldset>
        </form>
    </main>

    <!-- Mouse Events  -->
    <script>
        function showDate() {
            document.getElementById("box").innerHTML = Date();
        }

        function handleMouseOver() {
            document.getElementById("box").innerHTML = "Mouseover";
            document.getElementById("box").style.backgroundColor = "red";
            document.getElementById("box").style.color = "white";
        }

        function handleMouseOut() {
            document.getElementById("box").innerHTML = "Mouseout";
            document.getElementById("box").style.backgroundColor = "mediumseagreen";
            document.getElementById("box").style.color = "white";
        }

        function handleMousedown() {
            document.getElementById("box").innerHTML = "Mousedown!";
            document.getElementById("box").style.backgroundColor = "blue";
            document.getElementById("box").style.color = "white";
        }

        function handleMouseup() {
            document.getElementById("box").innerHTML = "Mouseup!";
            document.getElementById("box").style.backgroundColor = "yellow";
            document.getElementById("box").style.color = "blue";
        }
    </script>


    <!-- KeyBoard Events -->
    <script>
        function upperCaseFname() {
            const x = document.getElementById("fname");
            x.value = x.value.toUpperCase();
        }

        function upperCaseLname() {
            const x = document.getElementById("lname");
            x.value = x.value.toUpperCase();
        }
    </script>

    <!-- Form Events -->
    <script>
        // Focus event to highlight the field when it gains focus
        function highlightField(element) {
            element.style.backgroundColor = "orange";
            element.style.borderColor = "black";
            element.style.color = "#ffffff"
        }

        // blur event to reset the styling when leaving the field
        function resetField(element) {
            element.style.backgroundColor = "";
            // element.style.borderColor = "#ccc";
        }

        function chkpwd() {
            let p1 = document.f1.password.value;
            let p2 = document.f1.cpassword.value;

            if (p1 == p2) {
                return true;
            } else {
                alert("Password Mismatch");
                return false;
            }
        }
    </script>
</body>

</html>
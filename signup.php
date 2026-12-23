<?php
// error_reporting(E_ALL);
include 'connection.php';

if (isset($_POST['signup'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $filename = $_FILES["uploadimage"]["name"];
    $tempname = $_FILES["uploadimage"]["tmp_name"];
    $folder = "uploads/" . $filename;

    if (move_uploaded_file($tempname, $folder)) {

        $query = "INSERT INTO signup (fname, lname, email, password, image) VALUES ('$fname', '$lname', '$email', '$password', '$folder')";
        $data = mysqli_query($conn, $query);

        if ($data) {
            echo "Data and Image Inserted into Database";
        } else {
            echo "Failed to Insert into Database";
        }
    } else {
        echo "Failed to Upload Image";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        fieldset {
            width: 70%;
            padding: 20px;
        }

        input {
            font-size: 25px;
        }
    </style>
</head>

<body>
    <?php include './include/header.php'; ?>
    <main>
        <fieldset>
            <legend>Sign Up Form</legend>

            <form action="#" method="post" name="f1" onsubmit="return chkpwd()" enctype="multipart/form-data">
                <input type="text" name="fname" placeholder="First Name" required>

                <br><br><input type="text" name="lname" placeholder="Last Name" required>

                <br><br><input type="email" name="email" placeholder="Email" required>

                <br><br><input type="password" name="password" id="pwd" placeholder="Password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}"
                    title="Must contain at least 8 characters, including one uppercase letter, one lowercase letter, one number, and one special character." required>
                <button type="button" onclick="showpwd()">&#128065;</button>

                <br><br><input type="password" name="cpassword" placeholder="Confirm Password" required>

                <br><br><label for="uploadimage" style="font-size: 20px;">Upload Profile Image:</label>
                <input type="file" name="uploadimage" accept="image/*" required>

                <br><br><input type="submit" name="signup" value="Signup">
                <br><br>
                <p>Already registered?</p><a href="/login.php">Login here</a>

            </form>
        </fieldset>
    </main>
    <?php include './include/footer.php'; ?>

</body>

</html>

<script>
    function chkpwd() {
        let p1 = document.f1.password.value;
        let p2 = document.f1.cpassword.value;

        if (p1 == p2) {
            return true;
        }
        alert("Password Mismatch");
        return false;
    }

    function showpwd() {
        let x = document.getElementById('pwd');

        if (x.type == "password")
            x.type = "text";
        else {
            x.type = "password";
        }
    }
</script>
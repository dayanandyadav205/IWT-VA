<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>7. Insert Data (INSERT INTO)</h1>
        <fieldset>
            <legend>User Registration</legend>

            <form action="#" method="post">
                <input type="text" name="name" placeholder="Name" required>

                <br><br><input type="email" name="email" placeholder="Email" required>

                <br><br><input type="password" name="password" placeholder="password" required>

                <br><br><input type="submit" name="register" value="Register">
            </form>
        </fieldset>

        <?php
        mysqli_report(MYSQLI_REPORT_OFF); // Prevents fatal crash on duplicate entry
        $conn = new mysqli("localhost", "root", "Abc@12345678", "test_db");

        if (isset($_POST['register'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
            $data = mysqli_query($conn, $query);

            if ($data) {
                echo "Data Inserted into Database";
            } elseif (mysqli_errno($conn) == 1062) {
                echo "Error: Duplicate entry! This email already exists.";
            } else {
                echo "Failed to Insert into Database";
            }
        }
        ?>
    </main>

</body>

</html>
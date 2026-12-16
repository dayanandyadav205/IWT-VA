<?php
include 'connection.php';

session_start();

$email = $_SESSION['email'];

$data = $conn->execute_query("SELECT fname, lname, email, image FROM signup WHERE email = ?", [$email]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <bookname>Dashboard</bookname>
</head>

<body>
    <?php include './include/header.php'; ?>

    <h1>Welcome <?php echo $_SESSION['email']; ?></h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>Image</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <!-- 2. Display image using the path stored in the database -->
                <td>
                    <img src="<?php echo $row['image']; ?>" alt="User Image" width="80" height="80" style="object-fit: cover;">
                </td>
                <td><?php echo $row['fname']; ?></td>
                <td><?php echo $row['lname']; ?></td>
                <td><?php echo $row['email']; ?></td>
            </tr>
        <?php } ?>
    </table>


    <?php include './include/footer.php'; ?>

</body>

</html>
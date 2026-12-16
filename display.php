<?php
include 'connection.php';

if (isset($_GET['search'])) {
    $search = $_GET['search'];
} else {
    $search = '';
}

if ($search != '') {
    $query = "SELECT fname, lname, email, image FROM signup WHERE fname LIKE '%$search%'";
} else {
    $query = "SELECT fname, lname, email, image FROM signup";
}

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<body>
    <?php include './include/header.php'; ?>

    <h2>Registered Users</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
        <a href="display.php">Reset</a>
    </form>
    <br>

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
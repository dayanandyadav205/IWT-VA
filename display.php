<?php
include 'connection.php';

if (isset($_GET['search'])) {
    $search = $_GET['search'];
} else {
    $search = '';
}

if ($search != '') {
    $query = "SELECT fname, lname, email FROM signup 
 WHERE fname LIKE '%$search%' OR lname LIKE '%$search%' OR email LIKE '%$search%'";
} else {
    $query = "SELECT fname, lname, email FROM signup";
}

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<body>

    <h2>Registered Users</h2>
    <form method="GET">
        <input type="text" name="search" placeholder="Search...">
        <button type="submit">Search</button>
        <a href="display.php">Reset</a>
    </form>
    <br>

    <table border="1">
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?php echo $row['fname']; ?></td>
                <td><?php echo $row['lname']; ?></td>
                <td><?php echo $row['email']; ?></td>
            </tr>
        <?php } ?>
    </table>

</body>

</html>
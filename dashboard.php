<?php
include 'connection.php';
session_start();

// 1. Auto-login via cookie if session is missing
if (!isset($_SESSION['email']) && isset($_COOKIE['remember_token'])) {
    $result = mysqli_execute_query($conn, "SELECT email FROM signup WHERE remember_token = ?", [$_COOKIE['remember_token']]);
    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['email'] = $row['email'];
    }
}

// 2. Kick out unauthenticated users
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// 3. Fetch the logged-in user's profile data (fixes the missing $data variable)
$data = mysqli_execute_query($conn, "SELECT email, fname, lname, image FROM signup WHERE email = ?", [$_SESSION['email']]);
$user = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>

<body>
    <?php include './include/header.php'; ?>

    <h1>Welcome, <?php echo $user['fname']; ?>!</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>Image</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
        </tr>
        <?php if ($user): ?>
            <tr>
                <td>
                    <img src="<?php echo htmlspecialchars($user['image']); ?>" alt="User Image" width="80" height="80" style="object-fit: cover;">
                </td>
                <td><?php echo htmlspecialchars($user['fname']); ?></td>
                <td><?php echo htmlspecialchars($user['lname']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <br>
    <a href="logout.php">Logout</a>
    <?php include './include/footer.php'; ?>
</body>

</html>

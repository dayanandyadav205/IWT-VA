<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browser Detection</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>PHP Browser Detection</h1>
    <?php
    $userAgent = $_SERVER['HTTP_USER_AGENT'];

    if (strpos($userAgent, 'Edg') !== false) {
        echo "You are using Microsoft Edge.";
    } elseif (strpos($userAgent, 'Chrome') !== false) {
        echo "You are using Google Chrome.";
    } elseif (strpos($userAgent, 'Firefox') !== false) {
        echo "You are using Mozilla Firefox.";
    } else {
        echo "Other browser detected.";
    }
    ?>

    <?php
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

    if (preg_match('/Mobile|Android|iPhone|iPad/i', $userAgent)) {
        echo "You are browsing on a Mobile or Tablet device.";
    } else {
        echo "You are browsing on a Desktop computer.";
    }
    ?>

    <?php include '../include/footer.php'; ?>

</body>

</html>
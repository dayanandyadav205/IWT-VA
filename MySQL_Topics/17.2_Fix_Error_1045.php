<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>17.2 How to Fix Error 1045 in XAMPP</h1>
    <pre>
        1. Check Your Current Password in config.inc.php:
          • Open C:\xampp\phpMyAdmin\config.inc.php in VS Code or Notepad.
          • Look for these lines:php
             $cfg['Servers'][$i]['user'] = 'root';
             $cfg['Servers'][$i]['password'] = ''; // Whatever is inside these quotes is your real password
    </pre>
</body>

</html>
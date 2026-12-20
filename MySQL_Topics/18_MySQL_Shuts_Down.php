<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <main>
        <h1>18. MySQL Shuts Down Unexpectedly (Corrupted aria_log / ibdata1)</h1>
        <h3>Why it happens: Shutting down Windows without clicking Stop on MySQL in XAMPP corrupts internal InnoDB/Aria log files, blocking phpMyAdmin from opening.</h3>
        <br>
        <h3>How to fix:</h3>
        <pre>
        1. Stop MySQL in XAMPP and open 
           C:\xampp\mysql\data.

        2. Rename or delete any files starting with 
           aria_log. (e.g., aria_log.00000001 and aria_log_control).

        3. Restart MySQL in XAMPP 
        (if it still fails, copy the contents of C:\xampp\mysql\backup into 
        C:\xampp\mysql\data—excluding the mysql folder and 
        your own database folders).
    </pre>
    </main>
</body>

</html>
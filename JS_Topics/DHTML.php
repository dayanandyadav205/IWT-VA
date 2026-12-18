<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Dark Mode Toggle with Icon</title>
    <style>
        .dark-mode {
            background-color: #000000;
            color: white;
        }
    </style>
</head>

<body>

        <?php include '../include/header.php'; ?>

        <h1>DHTML Example</h1>
        <h2>Theme Switcher</h2>
        <p>Click the button below to switch the page theme.</p>
        <button id="themeBtn" onclick="toggleTheme()">Dark Mode</button>

    <script>
        function toggleTheme() {
            document.body.classList.toggle("dark-mode");

            if (document.body.classList.contains("dark-mode")) {
                document.getElementById("themeBtn").innerHTML = "Light Mode";
            } else {
                document.getElementById("themeBtn").innerHTML = "Dark Mode";
            }
        }
    </script>

</body>

</html>
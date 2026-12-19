<?php
error_reporting(0);

session_start();

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Roboto+Flex:opsz,wght,XOPQ,XTRA,YOPQ,YTDE,YTFI,YTLC,YTUC@8..144,100..1000,96,468,79,-203,738,514,712&display=swap" rel="stylesheet">
</head>

</head>

<body>
    <!-- This is header section -->
    <div style="width: 100%; text-align: right;">
        <h1><?php echo $_SESSION['email']; ?></h1>
    </div>
    <header>
        <div>
            <img src="/images/logo.png" alt="IWT Logo">
        </div>

        <div>
            <h1>Internet & Web Technology</h1>
            <h2>B Tech CSE</h2>
            <h3>Semester V</h3>
            <h4>Section A</h4>
        </div>

        <div></div>
    </header>

    <input type="checkbox" id="menu">
    <label for="menu" style="font-size: 30px;">&#9776; Menu</label>
    <!-- Desktop view navigation -->
    <nav>
        <ul>
            <li><a href="/index.php">HOME</a></li>
            <li class="dropdown"><a href="#">HTML Topics &#9660;</a>
                <ul class="dropdown-menu">
                    <li><a href="/HTML_Topics\HTML_text_formatting.php" target="_top">HTML Text Formatting</a></li>
                    <li><a href="/HTML_Topics\HTML_fonts.php">Fonts</a></li>
                    <li><a href="/HTML_Topics\colors.php">Colors</a></li>
                    <li><a href="/HTML_Topics\hyperlinks.php">Hyperlinks</a></li>
                    <li><a href="/HTML_Topics\lists.php">Lists</a></li>
                    <li><a href="/HTML_Topics/table.php">Tables</a></li>
                    <li><a href="/HTML_Topics/images.php">Images</a></li>
                    <li><a href="/HTML_Topics/forms.php">Forms</a></li>
                    <li><a href="/HTML_Topics/XHTML.php">XHTML</a></li>
                    <li><a href="/HTML_Topics/meta.php">Meta tags</a></li>
                    <li><a href="/HTML_Topics/character-entities.php">Character Entities</a></li>
                    <li><a href="/HTML_Topics/iframe.php">Iframe/Frameset</a></li>
                    <li><a href="/HTML_Topics/website-structure.php">Website Structure</a></li>
                    <li><a href="/HTML_Topics/browser-architecture.php">Web Browser Architecture</a></li>
                </ul>
            </li>

            <li class="dropdown"><a href="#">CSS Topics &#9660;</a>
                <ul class="dropdown-menu">
                    <li><a href="/CSS_topics/selectors.php">CSS Selectors</a></li>
                    <li><a href="/CSS_topics/bgimages.php">Background images</a></li>
                    <li><a href="/CSS_topics/colors.php">Colours and properties</a></li>
                    <li><a href="/CSS_topics/fonts.php">Font properties and text formatting</a></li>
                    <li><a href="/CSS_topics/borderbox.php">Borders and Boxes</a></li>
                    <li><a href="/CSS_topics/positions.php">CSS The position Property</a></li>
                </ul>
            </li>

            <li class="dropdown"><a href="#">JS Topics &#9660;</a>
                <ul class="dropdown-menu">
                    <li><a href="/JS_Topics/JS-Intro.php">JS Introduction</a></li>
                    <li><a href="/JS_Topics/JS-variables.php">JS Variables</a></li>
                    <li><a href="/JS_Topics/JS-conditions.php">JS Conditions</a></li>
                    <li><a href="/JS_Topics/JS-loops.php">JS Loops</a></li>
                    <li><a href="/JS_Topics/JS-Objects.php">JS-Objects</a></li>
                    <li><a href="/JS_Topics/DOM_manipulation.php">DOM Manipulation</a></li>
                    <li><a href="/JS_Topics/form-validation.php">Form Validation</a></li>
                    <li><a href="/JS_Topics/DHTML.php">DHTML</a></li>
                    <li><a href="/JS_Topics/events.php">JS Events</a></li>
                </ul>
            </li>

            <li class="dropdown"><a href="#">XML &#9660;</a>
                <ul class="dropdown-menu">
                    <li><a href="/IWT_XML_Code/index.php">XML application</a></li>
                </ul>
            </li>

            <li class="dropdown"><a href="#">PHP Topics &#9660;</a>
                <ul class="dropdown-menu">
                    <li><a href="/PHP_Topics/Simple_Program.php">Simple Program</a></li>
                    <li><a href="/PHP_Topics/decisions_if.php">if Conditions</a></li>
                    <li><a href="/PHP_Topics/decisions_if_else.php">if...else Conditions</a></li>
                    <li><a href="/PHP_Topics/decisions_if_else_if.php">if...else...if Conditions</a></li>
                    <li><a href="/PHP_Topics/decisions_switch_case.php">switch case Conditions</a></li>
                    <li><a href="/PHP_Topics/loops_for.php">For Loop</a></li>
                    <li><a href="/PHP_Topics/loops_foreach.php">Foreach Loop</a></li>
                    <li><a href="/PHP_Topics/loops_while.php">While Loop</a></li>
                    <li><a href="/PHP_Topics/loop_doWhile.php">Do While Loop</a></li>
                    <li><a href="/PHP_Topics/arrays.php">Arrays</a></li>
                    <li><a href="/PHP_Topics/functions.php">Functions</a></li>
                    <li><a href="/PHP_Topics/browser_control.php">Browser Control</a></li>
                    <li><a href="/PHP_Topics/browser_detection.php">Browser Detection</a></li>
                    <li><a href="/PHP_Topics/strings.php">Strings</a></li>
                    <li><a href="/PHP_Topics/form-handling.php">Form Handling</a></li>
                    <li><a href="/PHP_Topics/file-handling.php">File Handling</a></li>
                    <li><a href="/PHP_Topics/cookies_session.php">Cookies & Session</a></li>
                    <li><a href="/PHP_Topics/oop.php">OOP with PHP</a></li>
            </li>
        </ul>
        </li>

        <!-- Dynamic Auth Links -->
        <?php if (isset($_SESSION['email'])): ?>
            <li><a href="/logout.php">Logout</a></li>
            <li><a href="/dashboard.php">Dashboard</a></li>
        <?php else: ?>
            <li><a href="/signup.php">Sign Up</a></li>
            <li><a href="/login.php">Login</a></li>
        <?php endif; ?>

        <li>
            <a href="/contact.php">Contact Us</a>
        </li>
        </ul>

    </nav>
</body>

</html>
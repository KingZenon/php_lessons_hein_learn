<?php
// cookie
// storage - 4kb
// theme - light mode and dark mode
// remember me
// language
// tracking analytics

// setcookie("key","value",expire, domain, path)

// super global variable
// $_COOKIE, $_SESSION, $_GET, $_POST, $_FILES

setcookie("age", 18, time()+3600, "");
if($_COOKIE["age"] >= 18) {
    echo "<h1>You can buy.</h1>";
}else {
    echo "<h1>You can't buy.</h1>";
}
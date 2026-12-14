<?php
    session_start();

    if(isset($_SESSION["email"])) {
        echo "<h1>".$_SESSION["name"]."</h1>";
        echo "<a href='logout.php'>Logout</a>";
    }else {
        header("location: login.php");
    }
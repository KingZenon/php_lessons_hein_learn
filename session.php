<?php

// session
// browser -> PHPSESSID cookie -> file storage at server
// login
// shopping cart
// user preference
// flash message
// Multi-setup form

    session_start();

    $_SESSION["name"] = "Htoo Myat Htin Lynn";
    $_SESSION["email"] = "htoomyathtinlynn2001@gmail.com";

    if($_SESSION["name"] && $_SESSION["email"]) {
        echo "<h1> My name is ".$_SESSION["name"]."</h1>";
        echo "<h1> My email is ".$_SESSION["email"]."</h1>";
    }else {
        echo "<h1>Empty data.</h1>";
    }
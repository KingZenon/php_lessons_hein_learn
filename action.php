<?php

var_dump($_POST);

$name = $_POST["name"];
$email = $_POST["email"];
$password = $_POST["password"];

$hashPassword = password_hash($password, PASSWORD_DEFAULT);
// password_hash($password, PASSWORD_ARGON2ID)

$photo = $_FILES["photo"];

echo "<h1> $name and $email and $hashPassword </h1>";
print_r($photo);
<?php
// function
function myName() {
    echo "<h1> My name is Htoo Myat Htin Lynn.</h1>";
}

myName();

$brother = "Aung Aung";

function myBro($bro_name) {
    echo "<h1> My brother name is $bro_name.</h1>";
}

myBro($brother);

function sum($num1, $num2) {
    $result = $num1 + $num2;
    return $result;
}

echo sum(23,33);

function sub($n1 = 50, $n2 = 30) {
    $result = $n1 - $n2;
    return $result;
}

$sub = sub();
echo "<h3>The result is $sub</h3>";

$sub = sub(100, 20);
echo "<h3>The result is $sub</h3>";
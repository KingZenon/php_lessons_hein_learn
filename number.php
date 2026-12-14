<?php

$number = 100;
echo gettype($number);
echo "<br>";
$number1 = 10.5;
echo gettype($number1);
echo "<br>";

var_dump($number1);
echo "<br>";

var_dump(is_int($number));
echo "<br>";

var_dump(is_int($number1));
echo "<br>";
var_dump(is_float($number));
echo "<br>";
var_dump(is_float($number1));
echo "<br>";

$num = "1000";
echo gettype($num);
echo "<br>";

$num1 = (int)$num;
echo gettype($num1);
echo "<br>";

$num2 = "100.109";
$num3 = (float)$num2;
echo gettype($num3);
echo "<br>";


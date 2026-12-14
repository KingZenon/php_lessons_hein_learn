<?php

// Variable
// Naming Rule - No space, No Special characters(#$%^&^), can't start with a number , case sensitive

$name = "Htoo Myat Htin Lynn";
$address = "Bangkok";
$age = 25;

echo "My name is $name.";
echo "<br>";
echo 'My name is $name';
echo "<br>";
echo "My age is $age.";
echo "<br>";
echo 'I live in '.$address;
echo "<br>";

$firstName = 'Alan';
echo "<p>$firstName</p>";
$lastName = 'Walker';
echo "<p>$lastName</p>";

$firstName .= 'Walker';
echo "<p>$firstName</p>";

$singer = ' Taylor Swift ';
echo "<p>My favourite singer is$singer.</p>";
// trim is for cutting spaces.
echo "<p>My favourite singer is".trim($singer)."</p>"; 

echo strlen($singer);
echo "<br>";
$singerLength = trim($singer);
echo strlen($singerLength);
echo "<br>";

echo strtolower($singer);
echo "<br>";
echo strtoupper($singer);
echo "<br>";

// substr
$heinlearn = "Hello Heinlearner, Welcome to HeinLearn.";
echo gettype($heinlearn);
echo gettype($age);
echo "<br>";
// substr(string,start(0), number)
$learner = substr($heinlearn, 6, 11);
echo $learner;



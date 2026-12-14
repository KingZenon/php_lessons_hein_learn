<?php

// One Condition
$x = 10;
$y = 10;

if($x == $y) {
    echo "<h3>X and Y are equal</h3>";
}

// Two Condition
date_default_timezone_set("Asia/Bangkok");

$t = date("H");
echo $t;

if($t >= 10 && $t <= 12) {
    echo "<h3>This time is Web Development Class<h3>";
} else {
    echo "<h3>This is me time.</h3>";
}

// Many Condition
$d = date("D");
echo $d;

if($d == "Mon") {
    echo "<h3>Today is Monday.</h3>";
} elseif ($d == "Tue") {
    echo "<h3>Today is Tuesday.</h3>";
} elseif ($d == "Wed") {
    echo "<h3>Today is Wednesday.</h3>";
} elseif ($d == "Thu") {
    echo "<h3>Today is Thursday.</h3>";
} elseif ($d == "Fri") {
    echo "<h3>Today is super Friday.</h3>";
} else {
    echo "<h3>Today is holiday</h3>";
}
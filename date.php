<?php

echo "<h1>Data</h1>";

$today = date("Y-m-d");
echo "<h3>Today is $today.</h3>";

echo "<h3>Today is ".date("d.m.Y")."</h3>";
echo "<h3>Today is ".date("Y/m/d")."</h3>";
echo "<h3>Today is ".date("M d, Y")."</h3>";
echo "<h3>Today is ".date("l")."</h3>";

echo "<h1>Time</h1>";

$time = date("h:i:sa");
echo "<h3>Time is $time.</h3>";

echo date_default_timezone_get();

date_default_timezone_set("Asia/Yangon");
echo "<h3>Time is ".date("h:i:sa")."</h3>";

echo "<h1>String to Time</h1>";
$todayStr = strtotime("today");
echo "<h3>Today is $todayStr.</h3>";

$tomorrow = strtotime("tomorrow");
echo "<h3>Tomorrow is $tomorrow.</h3>";
<?php
// sorting

// sort
$programmings = ["PHP", "JavaScript", "Java", "Rust", "C", "C++", "C#", "R", "Python"];
echo "<h1>Sort</h1>";
sort($programmings);
foreach($programmings as $key=>$programming){
    echo "<h3>$key => $programming</h3>";
};

// r-sort -> reverse sort z-a
echo "<h1>R-sort</h1>";
rsort($programmings);
foreach($programmings as $key=>$programming){
    echo "<h3>$key => $programming</h3>";
};

$foods = [
    "breakfast" => "Mohingar",
    "lunch" => "Burmese Rice and Curry",
    "dinner" => "Mala Xianguo"
];

// ksort key_sort
echo "<h1>K-sort</h1>";
ksort($foods);
foreach($foods as $key=>$food){
    echo "<h3>$key => $food</h3>";
}

// krsort
echo "<h1>KR-sort</h1>";
krsort($foods);
foreach($foods as $key=>$food){
    echo "<h3>$key => $food</h3>";
}

// asort  value_sort
echo "<h1>A-sort</h1>";
asort($foods);
foreach($foods as $key=>$food){
    echo "<h3>$key => $food</h3>";
}

// arsort
echo "<h1>AR-sort</h1>";
arsort($foods);
foreach($foods as $key=>$food){
    echo "<h3>$key => $food</h3>";
}

// push
$colors = ["Green","Red","Blue","Yellow","Brown"];
print_r($colors);
echo "<br>";
array_push($colors, "Pink","Purple");
print_r($colors);
echo "<br>";

array_pop($colors);
print_r($colors);
echo "<br>";

unset($colors[2]);
print_r($colors);
echo "<br>";

// Array to string
$actors = ["Daung", "Pyay Ti Oo", "Lu Min", "Thet Mon Myint", "Paing Phto Thu", "Eaindra Kyaw Zin", "Chit Thu Wai"];
print_r($actors);
echo "<br>";
echo gettype($actors);
echo "<br>";
$actorsString = implode("/", $actors);
echo $actorsString;
echo "<br>";

// String to Array
$actors = explode("/", $actorsString);
print_r($actors);
echo "<br>";    


<?php
// Index Array
$laptops = array("MacBook", "Dell", "Lenovo", "Asus", "Acer");
print_r($laptops);
echo "<br>";
echo $laptops[3];
echo "<br>";
var_dump($laptops);
echo "<br>";
var_dump($laptops[4]);
echo "<br>";

$fruits = [];
$fruits[0] = "Apple";
$fruits[1] = "Orange";
$fruits[2] = "Banana";

// Associative Array

$students = [
    "name" => "Mg Mg", 
    "age" => 32, 
    "year" => "Third Year", 
    "email" => "mgmg@gmal.com"
];
print_r($students);
echo "<br>";
echo $students["name"];
echo "<br>";

foreach($students as $key=>$value) {
    echo "<h1>$key => $value </h1>";
}

// Multidimensional Array
$foods = [
    "breakfast" => ["Mohingar", "Nan Gyi Thoke", "Kaung Nyin Paung"],
    "lunch" => ["Shan style rice", "Rice and Burmese Curry"],
    "dinner" => ["Chapatis and curry", "Kausuetho"]
];
echo $foods["breakfast"][0];

// HTML codes in PHP codes
foreach($foods as $key=>$items) {
    echo "<h1>$key</h1>";
    echo "<ul>";
        foreach($items as $item) {
            echo "<li> $item </li>";
        }
    echo "</ul>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    foreach($foods as $key=>$value){
    ?>
        <h1><?php echo $key; ?></h1>
        <ul>
            <?php 
                foreach($value as $v) {
            ?> 
            <li><?php echo $v; ?></li>
            <?php       
                }
            ?>
        </ul>
    <?php    
    }
    ?>
</body>
</html>
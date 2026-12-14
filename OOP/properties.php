<?php

// Properties
// Enscopsulation

class Dog {
    // Properties
    public $name;
    public $age;
    public $color;
}

$kout_ya = new Dog();
$kout_ya->name = "Kout Ya";
$kout_ya->age = 9;
$kout_ya->color = "White";

var_dump($kout_ya);
echo $kout_ya->color;

echo "<br>";

$aung_net = new Dog();
$aung_net->name = 'Aung Net';
$aung_net->age = 11;
$aung_net->color = 'Brown';
var_dump($aung_net);
<?php
// Method

class Car {
    public $brand;
    
    public function drive() {
        return "The ".$this->brand." is driving";
    }

    public function add($num, $num2) {
        return $num + $num2;
    }
}

$my_car = new Car();
$my_car->brand = 'Toyota';
$drive = $my_car->drive();
echo $drive;

echo "<br>";

$bro_car = new Car();
$bro_car->brand = "BMW";
echo $bro_car->drive();

echo "<br>";

$add = new Car();
echo $add->add(23,32);
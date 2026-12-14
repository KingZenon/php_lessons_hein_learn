<?php
// Inheritance 
// Composition
// public - call from everything
// protected - can call from own class and inheritance class
// private -> only in own class

class Animal {
    public $name;

    public function eat() {
        return $this->name." is eating";
    }

    public function sleep() {
        return $this->name." is sleeping";
    }
}

class Dog extends Animal {
    public function bark() {
        return $this->name."say Woof Woof!";
    }
}

class cat extends Animal {
    public function bark() {
        return $this->name."say meow meow";
    }
}

$dog = new Dog();
$dog->name = "Buddy";
echo $dog->bark();
echo "<br>";
echo $dog->eat();
echo "<br>";
echo $dog->sleep();
echo "<br>";

$cat = new Cat();
$cat->name = "Pu Si";
echo $cat->bark();
echo "<br>";
echo $cat->eat();
echo "<br>";
echo $cat->sleep();
echo "<br>";


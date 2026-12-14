<?php

// interface
// Polimorphism
// Subtyping

interface Animal {
    public function run();
    public function makeSound();
}

class Cat implements Animal {
    public function run() {
        return "The cat is running";
    }

    public function makeSound() {
        return "Meow!";
    }
}

class Dog implements Animal {
    public function run() {
        return "The dog is running";
    }

    public function makeSound() {
        return "Woof!";
    }
}

function running(Animal $animal) {
    echo $animal->run();
}

function sound(Animal $animal) {
    echo $animal->makeSound();
}

$cat = new Cat();
$dog = new Dog();

running($cat);
echo "<br>";
running($dog);
echo "<br>";
sound($cat);
echo "<br>";
sound($dog);
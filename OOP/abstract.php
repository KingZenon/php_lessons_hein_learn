<?php

// Abstract
// Can build property and Method in class
// Can't build obj

abstract class Shape {
    public $name;

    public function getName() {
        return $this->name;
    }

    abstract public function getArea();
}

class Circle extends Shape {
    private $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

    public function getArea() {
        $result = 3.14 * $this->radius * $this->radius;
        return $result;
    }
}

class Rectangle extends Shape {
    private $width;
    private $height;

    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getArea() {
        $result = $this->width * $this->height;
        return $result;
    }
}

function printArea(Shape $shape) {
    echo $shape->getArea();
}

$circle = new Circle(5);
printArea($circle);

echo "<br>";

$rectangle = new Rectangle(14,13);
printArea($rectangle);
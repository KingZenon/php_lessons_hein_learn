<?php

// Static Property
// Static method

// :: = Scope Resolution Operator

class Product {
    // Instance Property
    public $name = "Acer";
    public $price = 120000;

    // Static Property
    public static $totalProduct = 100;

    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }
    
    public function getName() {
        return $this->name;
    }

    public static function getTotalProduct() {
        return self::$totalProduct;
    }
}

$total_product = Product::getTotalProduct();
echo $total_product;
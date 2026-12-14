<?php

trait CanFly {
    public function fly() {
        return "I can Fly";
    }
}

trait CanSwim {
    public function swim() {
        return "I can Swim";
    }
}

class Duck {
    use CanFly, CanSwim;
}

class Bird {
    use CanFly;
}

$duck = new Duck();
echo $duck->fly();
echo "<br>";
echo $duck->swim();
echo "<br>";

$bird = new Bird();
echo $bird->fly();
echo "<br>";
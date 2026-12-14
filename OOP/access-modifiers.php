<?php
// public - can call from everywhere
// private - can call in own class
// protected = can call in own class and entends class

class Person {
    public $name;

    protected $age;
    
    private $socialSecurityNumber;

    public function __construct($name, $age, $ssn) {
        $this->name = $name;
        $this->age = $age;
        $this->socialSecurityNumber = $ssn;
    }

    public function getName() {
        return $this->name;
    }

    protected function getAge() {
        return $this->age;
    }

    private function getSSN() {
        return $this->socialSecurityNumber;
    }

    public function displaySSN() {
        return $this->getSSN();
    }
}

class Employee extends Person {
    public function getEmployeeDetails() {
        return $this->name." is ".$this->getAge()." year old and SSN is ".$this->displaySSN();
    }
}

$person = new Person("Mg Mg", 25, "234-56-475");
echo $person->getName();
echo "<br>";
// echo $person->getAge();
// echo $person->getSSN();
echo $person->displaySSN();
echo "<br>";

$employee = new Employee("Aung Aung", 26, "567-86-425");
echo $employee->getEmployeeDetails();
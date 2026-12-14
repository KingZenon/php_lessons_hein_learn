<?php

namespace Library\Member;

class Member {
    private $name;
    private $memberID;

    public function __construct($name, $memberID) {
        $this->name = $name;
        $this->memberID = $memberID;
    }

    public function memberDetail() {
        return "Name: ".$this->name.", Member ID: ".$this->memberID;
    }
}
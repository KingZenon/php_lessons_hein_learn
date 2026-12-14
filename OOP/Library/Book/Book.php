<?php

namespace Library\Book;

class Book {
    private $title;
    private $author;

    public function __construct($title, $author) {
        $this->title = $title;
        $this->author = $author;
    }

    public function getDetail() {
        return "Book title: ".$this->title.", Author: ".$this->author;
    }
}
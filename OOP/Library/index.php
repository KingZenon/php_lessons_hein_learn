<?php
// namespace - class, function tway mhr name ma tu ya
// namespace pay ml so yin file folder route a tine pay ya
// Book/Book.php
// PSR-4

include "Book/Book.php";
include "Member/Member.php";

use Library\Book\Book;
use Library\Member\Member;

$book = new Book("One Click - Jeff Benzos", "Richard L. Brandi");
echo $book->getDetail();
echo "<br>";

$member = new Member("Mg Mg", "M1234");
echo $member->memberDetail();
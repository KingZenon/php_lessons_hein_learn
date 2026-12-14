<?php

    // for loop
    $a = 0;
    $b = 0;

    for ($i =0; $i < 15; $i++) {
        $a += 10;
        $b += 5;
    }
    echo "<h3>The looping end is a = $a and b = $b";

    // While loop
    $j = 10;
    $num = 50;

    while ($j < 10) {
        $num--;
        $j++;
    }
    echo "<h3>The looping end is num = $num and j = $j";

    // Do while loop
    $k = 10;
    $n = 50;

    do {
        $k++;
        $n++;
    }while ($k < 10);
    echo "<h3>The looping end is k = $k and n = $n";

    // For each loop
    $laptops = ["Macbook","Dell","Lenovo","Asus","Acer"];
    foreach ($laptops as $key=>$value) {
        echo "<h3> Key is $key and Value is $value </h3>";
    }
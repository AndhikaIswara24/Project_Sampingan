<?php

/*
 While loop adalah versi perulangan yang lebih sederhana dibanding for loop
Di while loop, hanya terdapat kondisi perulangan, tanpa ada init statement dan post statement
 */

$counter = 1;

while ($counter <= 100) {
    echo "ini while looping ke-$counter" . PHP_EOL;
    $counter++;
}

// syntax alternatife while loop

$counter = 1;

while ($counter <= 100) :
    echo "ini while looping ke-$counter" . PHP_EOL;
    $counter++;
endwhile;

// DO WHILE LOOP
$counter = 100;

do {
    echo "ini DO while looping ke-$counter" . PHP_EOL;
    $counter++;
} while ($counter <= 10);
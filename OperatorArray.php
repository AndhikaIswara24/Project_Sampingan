<?php

/*
 * Di PHP, Array memiliki operator khusus
Mungkin terlihat mirip dengan operator-operator sebelumnya, tapi cara kerjanya sedikit berbeda
$a + $b  Union  Menggabungkan array $a dan $b
$a == $b Equality true jika $a dan $b memiliki key-value sama
$a === $b identity true jika $a dan $b memiliki key-value sama dan posisi sama
$a != $b inequality true jika $a dan $b tidak sama
$a <> $b inequality true jika $a dan $b tidak sama
$a !== $b Nonidentity  true jika $a dan $b tidak identik
 */

$first = [
    "first_name" => "andhika"
];

$last = [
    "full_name" => "Andhika putra iswara"
];

$full = $first + $last;
var_dump($full);

$a = [
    "first_name" => "udin",
    "last_name" => "penyok"
];

$b = [
    "first_name" => "udin",
    "last_name" => "penyok"
];
 var_dump($a == $b);
 var_dump($a === $b);
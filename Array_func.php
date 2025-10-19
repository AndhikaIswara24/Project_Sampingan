<?php
/*
 array_keys() = Mengambil semua keys milik array
array_values() = Mengambil semua values milik array
array_map() = Mengubah semua data array dengan callback
sort() = Mengurutkan array
rsort() = Mengurutkan array terbalik
shuffle() = Mengubah posisi data di array secara random

 */

$data = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
// cara mengganti index array menjadi baru dengan array_map
$dataResult = array_map(fn(int $value) => $value * 10, $data);
var_dump($dataResult);

// manipulation array di php
rsort($data); // balik
var_dump($data);

var_dump(array_keys($data));
var_dump(array_values($data));

$person = [
    "first_name" => "Adi",
    "last_name" => "Maulana",
    "age" => 25,
];

var_dump(array_keys($person));
var_dump(array_values($person));


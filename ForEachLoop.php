<?php

/*
Kadang kita biasa mengakses data array menggunakann perulangan
Mengakses data array menggunakan perulangan sangat bertele-tele, kita harus membuat counter, lalu mengakses array menggunakan counter yang kita buat
Namun untungnya, di PHP terdapat perulangan for each, yang bisa digunakan untuk mengakses seluruh data di Array secara otomatis

 */

// tanpa for each loop
$name = ["andhika", "putra", "iswara"];

for ($i = 0; $i < count($name); $i++) {
    echo "data ke $i = $name[$i]" . PHP_EOL;
}

foreach ($name as $index => $nama) {
    echo "data ke $index = $nama" . PHP_EOL;
}

foreach ($name as $nama) {
    echo "data $nama" . PHP_EOL;
}

// for each dengan key
$person = [
    "first_name" => "Andri",
    "middle_name" => "Putra",
    "last_name" => "Isa",
];

foreach ($person as $key => $value) {
    echo "$key: $value" . PHP_EOL;
}
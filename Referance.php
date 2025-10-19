<?php

/*
Reference adalah mengakses variable yang sama dengan nama variable yang berbeda
Reference di PHP tidak sama dengan reference di bahasa pemrograman seperti C / C++ yang memiliki fitur pointer
Analogi Reference itu seperti file, jika variable adalah file, dan value nya adalah isi file nya, maka reference adalah
membuat shortcut (di Windows) atau alias (di Linux / Mac) terhadap file yang sama
Saat kita mengubah isi value dari reference, maka secara otomatis value variable aslinya pun berubah
Untuk membuat reference terhadap variable, kita bisa menggunakan karakter &

Assign By Reference :
Pertama, PHP Reference bisa memungkinkan kita bisa membuat beberapa variable menuju ke value yang sama

Pass By Reference
selanjutnya yang bisa dilakukan dio pgpg adalah , mengirim data ke funtion dengan reference

Returning References
PHP juga bisa mengembalikan reference pada function
namun hati-hati , gunakan fitur ini jika memang ada alasannya karena fitur ini bisa membingungkan 

 */
//
//$name = "andhika"; // tanpa REFERENCE
//
//$otherName = $name;
//$otherName = "yudi";
//
//echo "Hello $name" . PHP_EOL;


$name = "andhika"; // dengan REFERENCE

$otherName = &$name;
$otherName = "yudi";

echo "Hello $name" . PHP_EOL;
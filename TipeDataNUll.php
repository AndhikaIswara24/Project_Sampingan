<?php

/*
 * Nilai NULL merepresentasikan sebuah variable tanpa nilai.
Saat kita membuat variable, lalu ingin menghapus data yang terdapat di variable tersebut, kita bisa menggunakan NULL
untuk mengosongkan variable tersebut
Untuk membuat data NULL, kita bisa menggunakan kata kunci NULL (case insensitive)

MENGHAPUS VARIABLE
selain mengubah menjadi NULL , di PHP juga kita bisa menghapus sebuah variable , caranya dengan menggunakan function
unset($variable)
namun, hati-hati ketika kita hapus variabel , kita tidak bisa lagi mengakses variable tersebut
bahkan function is_null($variable) pun akan menjadi error jika mengakses variable tersebut
agar lebih aman , kita bisa menggunakan function isset($variable) untuk mengecek apakah sebuah variabl ada dan nilainya tidak NULL
 */
$name = null;
$age = null;

echo "Name : ";
echo $name;
echo "\n";

echo "Age : ";
echo $age;
echo "\n";

echo "Is Name Null? : ";
var_dump(is_null($name));
echo "\n";

$contoh = "andhika";
unset($contoh); // menghapus

$contoh = "putra";
$contoh = null;

var_dump(isset($contoh)) ; // mengecek
<?php

/*
Kita bisa mengirim informasi ke function yang ingin kita panggil
Untuk melakukan hal tersebut, kita perlu menambahkan argument atau parameter di function yang sudah kita buat
Cara membuat argument sama seperti cara membuat variabel
Argument ditempatkan di dalam kurung () di deklarasi function
Argument bisa lebih dari satu, jika lebih dari satu, harus dipisah menggunakan tanda koma

Default Argument Value :
PHP mendukung default argument value
Fitur ini memungkinkan jika ketika kita memanggil function tidak memasukkan parameter, kita bisa menentukan data default nya apa

Kesalahan Default Argument Value :
Default argument value bisa disimpan argument manapun
Namun jika argument lebih dari satu, dan kita menyimpan default argument value di parameter awal, maka itu kurang berguna

Type Declaration:
Sama seperti variable, argument di PHP bisa kita masukkan data yang dinamis
Kadang terlalu dinamis juga menyulitkan jika ternyata kita hanya ingin membuat function yang menggunakan argument dengan tipe data
tertentu
Untungnya di PHP, kita bisa menambahkan type data di argument, sehingga PHP akan melakukan pengecekan ketika kita mengirim value ke function tersebut
Jika tipe data value tidak sesuai, maka akan terjadi error
Secara default PHP akan melakukan percobaan konversi tipe data secara otomatis, misal jika kita menggunakan tipe int, tapi kita mengirim string, maka PHP akan otomatis mengkonversi string tersebut menjadi int

Variable-length Argument List :
Variable-length argument list merupakan kemampuan dimana kita bisa membuat sebuah parameter yang menerima banyak value
Variable-length argument list secara otomatis akan membuat argument tersebut menjadi array, namun kita tidak perlu manual mengirim array ke functionnya
Variable-length argument list hanya bisa dilakukan di argument posisi terakhir
Untuk membuat variable-length argument list, kita bisa menggunakan tanda … (titik tiga kali) sebelum nama argument


 */

function sayHello($name, $last_name) {
    echo "Hello $name $last_name" . PHP_EOL;
}

sayHello("andhika", "putra");
sayHello("udin", "penyok");

// default argument value
function sayHello2($firtst_name, $last_name = "") {
    echo "Hello $firtst_name $last_name" . PHP_EOL;
}
 // default
sayHello2("ipul");
sayHello2("ahmad");

// type declaration
function sum(int $first, int $last) {
    $total = $first + $last;
    echo "Total $first + $last = $total" . PHP_EOL;
}

sum("100", "100");
sum(100, 100);
sum(true, false);

// variable lenght argument list variable argument lis
 function sumAll(...$values) {
     $total = 0;
     foreach ($values as $value) {
         $total += $value;
     }
     echo "Total " . implode(", ", $values) . " =$total" . PHP_EOL;
 }

 $values = [1, 2, 3, 4, 5];
 sumAll(1, 2, 3, 4, 5);
 sumAll(...$values);

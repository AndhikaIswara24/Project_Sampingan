<?php

/*
 * Array adalah tipe data uang berisikan kosong atau bnayak data
 * array di PHP bisa berisikan data dengan jenis berbeda-beda
 * array di PHP memiliki panjang dinamis , artinya kita bisa menambahy data ke array sebanyak-banyaknya, tidak dibatasi kapasitasnya
 * $array[index] = Mengakses data di array pada nomor index
 * $array[index] = value = Mengubah data di array pada nomor index dengan value baru
 * $array[] = value = Menambah data di array pada posisi paling belakang
 * unset($array[index]) = Menghapus data di array, index otomatis hilang dari array
 * count($array) = Mengambil total data di array
 */

$value = array(10, 9, 8, 7.5);
var_dump($value);

$name = ["andhika", "putra", "iswara"];
var_dump($name);

var_dump($name[0]); // mengubah index pada array

$name[0] = "yudi";
var_dump($name);

unset($name[1]); //menghapus index
var_dump($name);

$name[] = "budi"; // menambahkan index pada array
var_dump($name);

var_dump(count($name));

/*
 * Biasanya di kebanyakan bahasa pemrograman, terdapat tipe data bernama Map, yaitu asosiasi antara key dan value
Namun di PHP, Map bisa dibuat menggunakan Array
Secara default Array akan menggunakan index (number) sebagai key dan value nya kita bisa bebas memasukkan data ke dalam Array
Namun jika kita ingin, kita juga bisa mengubah index nya tidak harus menggunakan number, bisa gunakan tipe data lain,
seperti string misal nya
Hal tersebut terlihat seperti Map di bahasa pemrograman lain

 */

$andhika = array(
    "id" => 1234,
    "nama" => "andhika",
    "alamat" => "Jakarta",
);
var_dump($andhika);

var_dump($andhika["id"]); // mengambil data di array MAP

$yudi = [
    "id" => 12345,
    "nama" => "YUDI",
    "alamat" => "Jakarta Timur",
];

var_dump($yudi);
var_dump($yudi["alamat"]);

/*
 * ARAY DALAM ARRAY
 * seperti dijelaskan di awal, array di PHP bisa berisikan data apapun
 * sehingga kita juga bisa membuat array di dalam arraui jika memang dibutuhkan
 */

$customers = array(
    "id" => 123456,
    "nama" => "ipul",
    "alamat" => "Jalan Braga",
    "agen" => 20,
    "address" =>[
        "city" => "Bandung",
        "country" => "Indonesia",
    ]
);
var_dump($customers);
var_dump($customers["address"]["city"]);
var_dump($customers["address"]["country"]);
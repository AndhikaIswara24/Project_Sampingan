<?php

/*
Secara default, function itu tidak menghasilkan value apapun, namun jika kita ingin, kita bisa membuat sebuah
function mengembalikan nilai
Dan di dalam block function, untuk menghasilkan nilai tersebut, kita harus menggunakan kata kunci return,
lalu diikuti dengan data yang ingin dihasilkan
Kita hanya bisa menghasilkan 1 data di sebuah function, tidak bisa lebih dari satu

Return Type Declarations :
Sama seperti pada argument, pada return value pun kita bisa mendeklarasikan tipe datanya
Hal ini selain mempermudah kita ketika membaca tipe data kembalian function, bisa juga digunakan untuk menjaga
jangan sampai kita mengembalikan tipe data yang salah di function
Untuk mendeklarasikan tipe data kembalian function, setelah kurung () kita bisa tambahkan : diikuti tipe data kembaliannya


 */
function sum(int $first, int $second) : int // untuk menjada biar tidak keliru
{
    $total =  $first + $second;
    return $total;
}

$total = sum(20, 30);
var_dump($total);

$total = sum(10, 20);
var_dump($total);

// bisa juga degan if percabangan
function getFinalValue(int $value) : string // untuk menjaga biar tidak keliru
{
    if ($value >= 80) {
        return "A";
    } else if ($value >= 70) {
        return "B";
    } else if ($value >= 60) {
        return "C";
    }  else if ($value >= 50) {
        return "D";
    } else {
        return "E";
    }

    echo "lu goblok" . PHP_EOL;
}

$score = getFinalValue(40);
var_dump($score);
<?php

/*
 *Operator perbandingan, seperti namanya, digunakan untuk membandingan dua buat value
Hasil dari operator perbandingan adalah boolean, true jika perbandingannya benar, false jika perbandingannya salah
$a == $b -> true jika $a sama dengan $b setelah dilakukan konversi tipe data
$a === $b -> true jika $a sama dengan $b dan memiliki tipe data yang sama
$a != $b -> true jika $a tidak sama dengan $b setelah dilakukan konversi tipe data
$a <> $b -> true jika $a tidak sama dengan $b setelah dilakukan konversi tipe data
$a !== $b -> true jika $a tidak sama dengan $b atau tidak sama tipe data
$a < $b ->  true jika $a kurang dari $b
$a <= $b -> true jika $a kurang dari atau sama dengan $b
$a > $b -> true jika $a lebih dari $b
$a >= $b ->  true jika $a lebih dari atau sama dengan $b
 *
 */

var_dump("10" == 10);
var_dump("10" ===  10);

var_dump(10 < 9);
var_dump(9 >= 9);
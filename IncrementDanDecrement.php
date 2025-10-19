<?php

/*
 * PHP mendukung gaya bahasa pemrograman C untuk menaikkan dan menurunkan data number sejumlah 1 angka
Ini bisa mempersingkat kita ketika ingin menaikkan data
$a++  -> Post increment -> Kembalikan $a lalu naikkan 1 angka
++$a  -> Pre increment  -> Naikkan $a satu angka, lalu kembalikan $a
$a--  -> Post decrement -> Kembalikan $a lalu turunkan 1 angka
--$a  -> Pre decrement  -> Turunkan $a satu angka, lalu kembalikan $a
 */

$a = 10;
$b = ++$a;

var_dump($a);
var_dump($b);
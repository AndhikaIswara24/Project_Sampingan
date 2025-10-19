<?php

echo "Decimal : ";
var_dump(1234);

echo "Octal : ";
var_dump(0123);

echo "Hexadecimal : ";
var_dump(0x1A);

echo "Binary : ";
var_dump(0b11111111);

# tipe data floating point
echo "floating point : ";
var_dump(1.234);

echo "floating point dengan E notation plus (1.2 x 1000) : ";
var_dump(1.2e3);

echo "floating point dengan E notation minus (7 x 0.001) : ";
var_dump(7e-3);

echo "underscore di floating point : ";
var_dump(1234567);

# tipe data INTEGER OVERFLOW
echo "integer overflow 32 bit : ";
var_dump(2147483648);

echo "Integer overflow 64 bit : ";
var_dump(9223372036854775807);

# tipe data BOOLEAN
echo "Benar : ";
var_dump(true);

echo "Salah : ";
var_dump(false);

# tipe data String
echo 'Name : ';
echo 'andhika putra iswara';

# DOUBLE QOUTE
echo 'Nama : ';
echo 'Andhika putra iswara';
echo "\n";

echo "Nama : ";
echo "andhika\tputra\tiswara\n";

# HERDOC adalh fitur untuk membuat string yang panjang , sehingga kita tidak perlub manual melakukan enter , tab dan yang lain-lain secara manual
echo <<<Andhika
ini adalah contoh string yang sangat panjang dan juga gak perlu ngetik ENTER
secara nabyak , "bisa quote" juga 
Andhika;

# NOWDOC adalah mirip seperti HEREDOC yang memebedakan adalah pada nowdoc
# tidak memiliki kemampuan parsing seperti di heredoc atau double qoute
# Masalah parsinbg akan kita bahas di manipulasi string

echo <<<'andhika'
ini adalah contoh string yang sangat panjang dan juga sama kaya herdoc
andhika;



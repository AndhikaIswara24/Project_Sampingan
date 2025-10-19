<?php

/*
Anonymous function adalah function tanpa nama, di PHP disebut juga dengan Closure
Anonymous function biasanya digunakan sebagai argument atau sebagai value di variable
Anonymous function membuat kita bisa mengirim function sebagai argument di function lainnya

Mengakses Variable di Luar Closure :
Secara default, anonymous function tidak bisa mengakses variabel yang terdapat diluar function
Jika kita ingin menggunakan variable yang terdapat diluar anonymous function, kita perlu secara explicit
menyebutkannya menggunakan kata kunci use lalu diikuti variable-variable yang ingin kita gunakan

 */

$sayHai = function (string $name) {
    echo "hai $name" .  PHP_EOL;
};

$sayHai("andhika");
$sayHai("dika");
$sayHai("udin");

// anonymous function sebagai argument
function sayGoodBye(string $name, $filter) {
    $finalName = $filter($name);
    echo "Good Bye $finalName" . PHP_EOL;
}

sayGoodBye("andhika putra iswara", function(string $name) : string {
    return strtoupper($name);
});

$filterFunction  = function(string $name) : string {
    return strtoupper($name);
};

sayGoodBye("andhika", $filterFunction);

// mengakses variabel di luar anonymous function

$firstName = "andhika";
$lastName = "iswara";

$sayHelloAndhika = function() use ($firstName, $lastName) {
    echo "hello $firstName $lastName" . PHP_EOL;
};

$sayHelloAndhika();
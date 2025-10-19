<?php

/*
 Callback adalah sebuah mekanisme sebuah function memanggil function lainnya sesuai dengan yang diberikan di argument
Hal ini sebenarnya sudah kita lakukan di materi Variable Function dan Anonymous Function
Namun di PHP ada cara lain untuk implementasi callback, yaitu menggunakan tipe data callable
Dan untuk memanggil callback function tersebut, kita bisa menggunakan function call_user_func(callable, arguments)

 */

function sayHello(string $name, callable $filter) {
    $finalName = call_user_func($filter, $name); // bisa juga $filter($name)
    echo "Hello $name $finalName" . PHP_EOL;
}
sayHello("budiono", "strtoupper");
sayHello("budiono siregar", "strtolower");
sayHello("andika", function(String $name) : String { // anonymous function
    return strtoupper($name);

});
sayHello("andika", fn($name) => strtoupper($name)); // arrow function


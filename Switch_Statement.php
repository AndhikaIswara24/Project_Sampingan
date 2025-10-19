<?php

/*
 * Kadang kita hanya butuh menggunakan kondisi sederhana di if statement, seperti hanya menggunakan perbandingan ==
Switch adalah statement percabangan yang sama dengan if, namun  lebih sederhana cara pembuatannya
Kondisi di switch statement hanya untuk perbandingan ==


 */

$nilai = "A";

if($nilai == "A") {
    echo "anda lulus dengan baik" . PHP_EOL;
}else if($nilai == "B" || $nilai == "C"){
    echo "anda lulus" . PHP_EOL;
}else if ($nilai == "D") {
    echo "anda tidak lulus" . PHP_EOL;
}else{
    echo "anda goblok" . PHP_EOL;

}

switch ($nilai) {
    case "A":
        echo "anda lulus dengan baik" . PHP_EOL;
       break;
    case "B":
        echo "anda lulus" . PHP_EOL;
        break;
    case "C":
        echo "anda tidak lulus" . PHP_EOL;
        break;
    case "D":
        echo "anda goblok" . PHP_EOL;
}

// bisa juga begini
switch ($nilai) :
    case "A":
        echo "anda lulus dengan baik" . PHP_EOL;
        break;
    case "B":
        echo "anda lulus" . PHP_EOL;
        break;
    case "C":
        echo "anda tidak lulus" . PHP_EOL;
        break;
    case "D":
        echo "anda goblok" . PHP_EOL;
endswitch;

// TERNARY OPERATOR
$gender = "PRIA";
$hi = null;
//
//if ($gender == "PRIA") {
//    $hi = "HI bro";
//} else {
//    $hi = "HI cewek";
//}

$hi = $gender == "pria" ? "hi bro" : "hi cewek";
echo $hi . PHP_EOL;
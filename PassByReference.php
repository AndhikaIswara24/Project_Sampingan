<?php
//
//function increment(int $value) {
//    $value++; // tanpa pass by reference
//}
//
//$counter = 1;
//increment($counter);
//echo "counter =  $counter" . PHP_EOL;


function increment(int &$value) {
    $value++; //  pass by reference
}

$counter = 1;
increment($counter);
increment($counter);
increment($counter);
increment($counter);
increment($counter);
echo "counter =  $counter" . PHP_EOL;
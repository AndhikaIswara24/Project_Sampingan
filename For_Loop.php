<?php

/*
 * For adalah salah satu kata kunci yang bisa digunakan untuk melakukan perulangan
Blok kode yang terdapat di dalam for akan selalu diulangi selama kondisi for terpenuhi

Sintak Perulangan For:
for(init statement; kondisi; post statement){
   // block perulangan
}
Init statement akan dieksekusi hanya sekali di awal sebelum perulangan
Kondisi akan dilakukan pengecekan dalam setiap perulangan, jika true perulangan akan dilakukan, jika false perulangan akan berhenti
Post statement akan dieksekusi setiap kali diakhir perulangan
Init statement, Kondisi dan Post Statement tidak wajib diisi, jika Kondisi tidak diisi, berarti kondisi selalu bernilai true


 */

//for (; ;) {
//    echo "tidak pernah berhenti" . PHP_EOL;
//}

$counter = 1;
while($counter <= 100) {
    echo "ini looping ke-$counter" . PHP_EOL;
    $counter++;
}

// perulangan dengan init statement
for ($counter = 1; $counter <= 100;) {
    echo "ini looping ke-$counter" . PHP_EOL;
    $counter++;
}

// perulangan dengan POST STATEMENT
for ($counter = 1; $counter <= 100; $counter++) {
    echo "ini looping ke-$counter" . PHP_EOL;
}

// syntax alternatife for loop
for ($counter = 1; $counter <= 100; $counter++) :
    echo "ini looping ke-$counter" . PHP_EOL;
endfor;
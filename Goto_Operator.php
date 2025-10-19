<?php

/*
Salah satu fitur yang sebenarnya jarang sekali digunakan di PHP adalah goto operator
Kenapa jarang digunakan karena jika terlalu banyak menggunakan goto operator, kode program aplikasinya akan mudah membingungkan
yang membaca kode nya
goto adalah fitur dimana kita bisa loncat ke kode program sesuai dengan keinginan kita
Agar goto bisa loncat ke kode program, kita harus membuat label di php dengan menggunakan nama label lalu diakhiri : (colon)

 */
goto a;

echo "gw andhika ganteng" . PHP_EOL;

a:
echo "tapi boong" . PHP_EOL;

// goto operator di loop
$counter = 1;

while (true) {
    echo "while loop $counter" . PHP_EOL;
    $counter++;

    if ($counter > 10) {
        goto end;
    }
}
end :
echo "end loop";
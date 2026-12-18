<?php

//percabangan.php

$a = 10;
$b = 5;

if($a > $b){
    echo "a lebih besar dari b";
} else {
    echo "a lebih kecil dari b";
}

$nilai = 80;

if($nilai >= 90) {
    echo "\nNilai A";
} elseif ($nilai >= 80) {
    echo "\nNilai B";
} elseif ($nilai >= 70) {
    echo "\nNilai C";
} elseif ($nilai >= 60) {
    echo "\nNilai D";
} else {
    echo "\nNilai E";
}
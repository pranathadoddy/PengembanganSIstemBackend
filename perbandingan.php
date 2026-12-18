<?php

$a = 10;
$b = 5;

$equal = $a == $b;
echo "Apakah a sama dengan b? ";
var_dump($equal);

$equal = $a === $b;
echo "Apakah a sama dengan b? ";
var_dump($equal);

$notequal = $a != $b;
echo "Apakah a tidak sama dengan b? ";
var_dump($notequal);

$notequal = $a !== $b;
echo "Apakah a tidak sama dengan b? ";
var_dump($notequal);

$greater = $a > $b;
echo "Apakah a lebih besar dari b? ";
var_dump($greater);

$less = $a < $b;
echo "Apakah a lebih kecil dari b? ";
var_dump($less);

$greaterorequal = $a >= $b;
echo "Apakah a lebih besar atau sama dengan b? ";
var_dump($greaterorequal);

$lessorequal = $a <= $b;
echo "Apakah a lebih kecil atau sama dengan b? ";
var_dump($lessorequal);
<?php

$a = true; 
$b = false;

$and = $a && $b; // jika salah satu false maka hasilnya false
echo "Apakah a dan b benar? "; 
var_dump($and);

$or = $a || $b; // jika salah satu true maka hasilnya true
echo "Apakah a atau b benar? "; 
var_dump($or);

$not = !$a; // kebalikan dari nilai a, jika a true maka hasilnya false
echo "Apakah a salah? ";
var_dump($not);
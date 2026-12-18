<?php
ini_set('serialize_precision', -1);

echo "Bilangan Positf:";
var_dump(123);

echo "Bilangan Negatif:";
var_dump(-123);

echo "Bilangan:";
var_dump(1_234_567);

echo "Bilangan Desimal:";
var_dump(1.23);

echo "Bilangan Desimal dengan E notation:";
var_dump(1.2e4); // 1.2 X 10000

echo "Bilangan Desimal dengan negatif E notation:";
var_dump(1.2e-3); // 1.2 X 0.001

<?php
// jika tidak kita set headernya, maka defaultnya adalah text/html
header('Content-type: application/json; charset=utf-8');

echo json_encode([
    'status' => 'success',
    'message' => 'Halo, selamat datang di pertemuan 9!'
]);
<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();
echo "Koneksi berhasil dibuat.".PHP_EOL;
$conn = null; // This will close the connection
echo "Koneksi ditutup.";
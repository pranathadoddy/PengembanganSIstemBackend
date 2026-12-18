<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

$jumlah = $conn->exec("DELETE FROM users WHERE id = 2");

echo "Jumlah baris yang terpengaruh: " . $jumlah . PHP_EOL;

$conn = null; // This will close the connection
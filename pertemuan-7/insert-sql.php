<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

$jumlah = $conn->exec("INSERT INTO users (username, email) VALUES ('john_doe', 'john@example.com')");

echo "Jumlah baris yang terpengaruh: " . $jumlah . PHP_EOL;

$jumlah2 = $conn->exec("INSERT INTO users (username, email) VALUES ('jane_doe', 'jane@example.com')");

echo "Jumlah baris yang terpengaruh: " . $jumlah2 . PHP_EOL;


$conn = null; // This will close the connection
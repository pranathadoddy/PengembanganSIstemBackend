<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

$jumlah = $conn->exec("UPDATE users SET email = 'john.doe@example.com', username = 'john_doe_updated' WHERE id = 1");

echo "Jumlah baris yang terpengaruh: " . $jumlah . PHP_EOL;

$conn = null; // This will close the connection
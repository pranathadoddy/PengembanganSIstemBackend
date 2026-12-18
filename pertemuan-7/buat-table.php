<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

$sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
SQL;


try {
    $conn->exec($sql); // Execute the SQL statement to create the table
    echo "Tabel 'users' berhasil dibuat.".PHP_EOL;
} catch (PDOException $e) {
    echo "Terjadi kesalahan saat membuat tabel: " . $e->getMessage();
}

$conn = null; // Close the connection

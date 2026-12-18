<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

$statement = $conn->query("SELECT * FROM users"); // PDOStatement object, Iterable


foreach ($statement as $row) {
    echo "ID: " . $row['id'] . ", Username: " . $row['username'] . ", Email: " . $row['email'] . PHP_EOL;
}

$conn = null; // This will close the connection
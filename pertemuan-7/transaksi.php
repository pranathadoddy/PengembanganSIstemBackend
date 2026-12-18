<?php

require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

try {
    $conn->beginTransaction();

    $conn->exec("INSERT INTO users (username, email) VALUES ('alice', 'alice@example.com')");
    $conn->exec("INSERT INTO users (username, email) VALUES ('bob', 'bob@example.com')");
    
    $conn->commit();
} catch (Exception $e) {
    $conn->rollback();
    throw $e;
}

$conn = null; // This will close the connection
<?php
require_once __DIR__ . "/koneksi.php";

$conn = getConnection();

$conn->exec("CREATE TABLE IF NOT EXISTS admins (    
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->exec("INSERT INTO admins (username, password) VALUES ('admin1', 'password1')");

$conn = null; // This will close the connection
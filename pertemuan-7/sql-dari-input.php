<?php

require_once  __DIR__ . "/koneksi.php";

$conn = getConnection();

//Anggap user yang login adalah admin1 dengan password password1
$username = "admin1"; 
$password = "password1";

$sql = "SELECT * FROM admins WHERE username = :username AND password = :password";

// SELECT * FROM admins WHERE username = 'admin1/'#' AND password = 'password1'

$statement = $conn->prepare($sql);
$statement->bindParam(':username', $username);
$statement->bindParam(':password', $password);
$statement->execute();


if ($row = $statement->fetch()) {
    echo "Login berhasil";
} else {
    echo "Login gagal";
}

$conn = null; // This will close the connection
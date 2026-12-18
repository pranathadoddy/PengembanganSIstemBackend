<?php
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validasi sederhana
    if($username === 'admin' && $password === 'password') {
        echo "<h1>Login Berhasil</h1>";
    } else {
        echo "<h1>Login Gagal</h1>";
    }
}
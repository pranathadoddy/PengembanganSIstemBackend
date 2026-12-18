<?php

$nama = $_POST['nama'] ?? '';
$gender = $_POST['gender'] ?? '';
$hobbies = $_POST['hobby'] ?? [];
$jurusan = $_POST['jurusan'] ?? '';


echo "<h1>Data yang Dikirim:</h1>";
echo "<p>Nama: $nama</p>";
echo "<p>Gender: $gender</p>";
if (!empty($hobbies)) {
    echo "<p>Hobi: " . implode(", ", $hobbies) . "</p>";
} else {
    echo "<p>Hobi: Tidak ada</p>";
}
echo "<p>Jurusan: $jurusan</p>";
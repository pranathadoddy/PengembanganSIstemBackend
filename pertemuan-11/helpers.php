<?php

function view($nama, $data = []) {
    extract($data); // Mengubah array menjadi variabel ["daftar_mahasiswa" => $mahasiswa] menjadi $daftar_mahasiswa = $mahasiswa
    ob_start(); // Menampung output sementara
    
    require_once __DIR__ . "/Resources/Views/$nama.php";
    $content = ob_get_clean(); // Mengambil output sementara
    require_once __DIR__ . "/Resources/Views/layout.php";
}

function redirect($url) {
    header("Location: $url");
    exit;
}
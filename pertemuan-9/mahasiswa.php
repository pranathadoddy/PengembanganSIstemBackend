<?php

header('Content-type: application/json; charset=utf-8');

require_once 'koneksi.php';

$conn = getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

$data = json_decode(file_get_contents('php://input'), true);

if($method === 'GET') {
    if($id) {
      $st = $conn->prepare("SELECT * FROM mahasiswa WHERE id = :id");
      $st->bindParam(':id', $id);
      $st->execute();
      $mahasiswa = $st->fetch(PDO::FETCH_ASSOC);

      if(!$mahasiswa) {
          http_response_code(404);
          echo json_encode([
              "status" => "error",
              "message" => "Mahasiswa dengan id $id tidak ditemukan"
          ]);
          exit;
      }

      echo json_encode([
          "status" => "success",
          "data" => $mahasiswa
      ]);
    } else {
        $semuaMahasiswa = $conn->query("SELECT * FROM mahasiswa")->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => "success",
            "data" => $semuaMahasiswa
        ]);
    }
} 
elseif($method === 'POST'){
    /*
    json body:
    {
        "nama": "Nama Mahasiswa",
        "nim": "123456789",
        "prodi": "Teknik Informatika"
    }
    */

    $st = $conn->prepare("INSERT INTO mahasiswa (nama, nim, prodi) VALUES (:nama, :nim, :prodi)");
    $st->bindParam(':nama', $data['nama']);
    $st->bindParam(':nim', $data['nim']);
    $st->bindParam(':prodi', $data['prodi']);
    $st->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Mahasiswa berhasil ditambahkan"
    ]);
}
else if($method === 'PUT') {
    /*
    json body:
    {
        "nama": "Nama Mahasiswa",
        "nim": "123456789",
        "prodi": "Teknik Informatika"
    }
    */

    if(!$id) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "ID mahasiswa harus disertakan untuk update"
        ]);
        exit;
    }

    $st = $conn->prepare("UPDATE mahasiswa SET nama = :nama, nim = :nim, prodi = :prodi WHERE id = :id");
    $st->bindParam(':nama', $data['nama']);
    $st->bindParam(':nim', $data['nim']);
    $st->bindParam(':prodi', $data['prodi']);
    $st->bindParam(':id', $id);
    $st->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Mahasiswa berhasil diupdate"
    ]);
}
else if($method === 'DELETE') {
    if(!$id) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "ID mahasiswa harus disertakan untuk delete"
        ]);
        exit;
    }

    $st = $conn->prepare("DELETE FROM mahasiswa WHERE id = :id");
    $st->bindParam(':id', $id);
    $st->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Mahasiswa berhasil dihapus"
    ]);
}
else {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Method not allowed"
    ]);
}

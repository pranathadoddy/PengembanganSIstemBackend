<?php

class MahasiswaController {
   
    private $mahasiswa;

    public function __construct($pdo) {
        $this->mahasiswa = new Mahasiswa($pdo);
    }

    public function index() {
        $mahasiswa = $this->mahasiswa->getAll();

        view('Mahasiswa/index', ['daftar_mahasiswa' => $mahasiswa]);
    }
}

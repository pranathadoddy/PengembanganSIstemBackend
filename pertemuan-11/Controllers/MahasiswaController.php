<?php

class MahasiswaController {
   
    private $mahasiswa;

    public function __construct($pdo) {
        $this->mahasiswa = new Mahasiswa($pdo);
    }

    public function index() {
        $mahasiswaModel = $this->mahasiswa->getAll();

        view('Mahasiswa/index', ['daftar_mahasiswa' => $mahasiswaModel]);
    }

    public function create() {
        view('Mahasiswa/create');
    }

    public function store() {
       $mahasiswaData = $this->inputForm();
       $this->mahasiswa->create($mahasiswaData);

       redirect('/mahasiswa');
    }

    private function inputForm() {
       return [
            'nama' => $_POST['nama'] ?? '',
            'nim' => $_POST['nim'] ?? '',
            'prodi' => $_POST['prodi'] ?? ''
        ];
    }
}

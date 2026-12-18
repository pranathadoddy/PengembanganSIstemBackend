<h1>Daftar Mahasiswa</h1>

<a href="/mahasiswa/create" class="btn btn-primary">Tambah Mahasiswa</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($daftar_mahasiswa as $mhs): ?>
            <tr>
                <td><?= $mhs['id'] ?></td>
                <td><?= $mhs['nama'] ?></td>
                <td><?= $mhs['nim'] ?></td>
                <td><?= $mhs['prodi'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>UAS - Daftar Lomba</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow border-0 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">Daftar Lomba Mahasiswa</h2>
                <a href="<?= site_url('lomba/tambah') ?>" class="btn btn-primary">Tambah Lomba</a>
            </div>
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Lomba</th>
                        <th>Penyelenggara</th>
                        <th>Deadline</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($lomba as $l): ?>
                    <tr>
                        <td><?= $l['nama_lomba'] ?></td>
                        <td><?= $l['penyelenggara'] ?></td>
                        <td><?= $l['deadline'] ?></td>
                        <td>
                            <a href="<?= site_url('lomba/hapus/'.$l['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
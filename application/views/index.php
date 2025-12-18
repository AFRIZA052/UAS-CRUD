<h2>Daftar Lomba</h2>
<a href="<?= site_url('lomba/tambah') ?>">Tambah Lomba</a>
<table border="1" cellpadding="10">
    <tr>
        <th>Nama Lomba</th>
        <th>Penyelenggara</th>
        <th>Aksi</th>
    </tr>
    <?php foreach($lomba as $l): ?>
    <tr>
        <td><?= $l['nama_lomba'] ?></td>
        <td><?= $l['penyelenggara'] ?></td>
        <td>
            <a href="<?= site_url('lomba/edit/'.$l['id']) ?>">Edit</a> |
            <a href="<?= site_url('lomba/hapus/'.$l['id']) ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
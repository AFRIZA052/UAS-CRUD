<h2>Tambah Lomba</h2>
<form action="<?= site_url('lomba/simpan') ?>" method="post">
    Nama: <input type="text" name="nama_lomba" required><br>
    Penyelenggara: <input type="text" name="penyelenggara" required><br>
    Kategori: <input type="text" name="kategori"><br>
    Deadline: <input type="date" name="deadline"><br>
    <button type="submit">Simpan</button>
</form>
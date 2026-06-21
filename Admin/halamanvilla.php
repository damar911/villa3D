<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username_admin'])) {
    echo "<script>alert('Silakan login terlebih dahulu')</script>";
    echo "<script>location='login_admin.php'</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Villa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="container mt-4">
    <h3 class="mb-3 text-center">Data Villa</h3>
    <a href="tambah_villa.php" class="btn btn-primary mb-3">+ Tambah Villa</a>  <a href="welcome.php" class="btn btn-primary mb-3">
        Kembali ke Kontrol Panel</a>

    <table class="col-md-12 blur-card p-5 shadow rounded">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Villa</th>
                <th>Harga</th>
                <th>Kapasitas</th>
                <th>Kamar</th>
                <th>Kolam Renang</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            $hasil = mysqli_query($koneksi, "SELECT * FROM villa ORDER BY id_villa ");
            while ($row = mysqli_fetch_assoc($hasil)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><img src="<?=$row['images'] ?>" width="80"></td>
                <td><?= $row['nama_villa'] ?></td>
                <td>IDR <?= number_format($row['harga_villa'], 0, ',', '.') ?></td>
                <td><?= $row['kapasitas_villa'] ?> Orang</td>
                <td><?= $row['kamar_villa'] ?> Kamar</td>
                <td><?= $row['kolam_renang_villa'] ?></td>
                <td>
                    <a href="edit_villa.php?id=<?= $row['id_villa'] ?>" class="btn btn-warning btn-sm" name="edit">Edit</a>
                    <a href="hapus_villa.php?id=<?= $row['id_villa'] ?>" class="btn btn-danger btn-sm" 
                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
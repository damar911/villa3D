<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['username_admin'])) {
    echo "<script>alert('Silakan login terlebih dahulu')</script>";
    echo "<script>location='login_admin.php'</script>";
    exit;
}
if (!isset($_GET['id'])) {
    die("ID Villa tidak ditemukan.");
}
$id_villa = $_GET['id'];
$query = "SELECT * FROM villa WHERE id_villa='$id_villa'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($hasil);

$username_admin = $_SESSION['username_admin'];
$queryAdmin = "SELECT id_admin FROM adminnn WHERE username_admin='$username_admin'";
$hasilAdmin = mysqli_query($koneksi, $queryAdmin);
$Admin = mysqli_fetch_assoc($hasilAdmin);
$id_admin = $Admin['id_admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Villa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<div class="container mt-3">
    <a href="halamanvilla.php" class="btn btn-primary mb-3">Kembali ke Halaman Villa</a>
<section class="py-5">
<div class="container">
    <div class="col-md-4 offset-md-4 blur-card p-3 shadow rounded">
        <div class="card-body">
            <h6 class="text-center">Edit Villa</h6>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_villa" value="<?php echo $data['id_villa']; ?>">
                <div class="mb-3">
                    <label>Nama Villa</label>
                    <input type="text" name="nama_villa" class="form-control" value="<?php echo $data['nama_villa']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Harga Villa</label>
                    <input type="number" name="harga_villa" class="form-control" value="<?php echo $data['harga_villa']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Kapasitas Villa</label>
                    <input type="number" name="kapasitas_villa" class="form-control" value="<?php echo $data['kapasitas_villa']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Kamar Villa</label>
                    <input type="number" name="kamar_villa" class="form-control" value="<?php echo $data['kamar_villa']; ?>" required>
                </div>
                
                <div class="mb-3">
                        <label>Kolam Renang</label>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="kolam_renang_villa" id="kolamYes" value="Yes" <?php if ($data['kolam_renang_villa'] == 'Yes') echo 'checked'; ?>>
                            <label class="form-check-label" for="kolamYes">Yes</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="kolam_renang_villa" id="kolamNo" value="No" <?php if ($data['kolam_renang_villa'] == 'No') echo 'checked'; ?>>
                            <label class="form-check-label" for="kolamNo">No</label>
                        </div>
                    </div>
                <div class="mb-3">
                    <label>Gambar Baru (Opsional)</label>
                    <input type="file" name="images" class="form-control">
                    <small>Gambar saat ini: <?php echo basename($data['images']); ?></small>
                </div>
                <div class="mb-3">
                    <label>Admin</label>
                    <input type="text" name="username_admin" class="form-control" value="<?php echo $username_admin; ?>" readonly>
                </div>
                <button class="btn btn-primary" name="submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
</section>
</div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama_villa'];
    $harga = $_POST['harga_villa'];
    $kapasitas = $_POST['kapasitas_villa'];
    $kamar = $_POST['kamar_villa'];
    $kolam = $_POST['kolam_renang_villa'];

    $lokasifile = $_FILES['images']['tmp_name'];
    $namafile = $_FILES['images']['name'];
    $uploadfile = "uploads/" . $namafile;

    if (!empty($lokasifile)) {
        move_uploaded_file($lokasifile, $uploadfile);
        $sql = "UPDATE villa SET 
            nama_villa='$nama',
            harga_villa='$harga',
            kapasitas_villa='$kapasitas',
            kamar_villa='$kamar',
            kolam_renang_villa='$kolam',
            images='$uploadfile',
            id_admin='$id_admin'
            WHERE id_villa='$id_villa'";
    } else {
        $sql = "UPDATE villa SET 
            nama_villa='$nama',
            harga_villa='$harga',
            kapasitas_villa='$kapasitas',
            kamar_villa='$kamar',
            kolam_renang_villa='$kolam',
            id_admin='$id_admin'
            WHERE id_villa='$id_villa'";
    }

    $hasil = mysqli_query($koneksi, $sql);
    if ($hasil) {
        echo "<script>alert('Data villa berhasil diperbarui')</script>";
        header("location:halamanvilla.php");
    } else {
        echo "Gagal memperbarui data.";
    }
}
?>
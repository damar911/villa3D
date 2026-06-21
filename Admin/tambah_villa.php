<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Villa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="container mt-3">
        <a href="halamanvilla.php" class="btn btn-primary mb-3">Kembali ke Halaman Villa</a>
    <section class="py-5">
    <div class="container">
        <div class="col-md-4 offset-md-4 blur-card p-5 shadow rounded">
            <div class="card-body">
                <h6 class="text text-center">Tambah Villa</h6>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="text">Nama Villa</label>
                        <input type="text" name="nama_villa" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="text">harga villa</label>
                        <input type="number" name="harga_villa" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="text">Kapasitas Villa</label>
                        <input type="number" name="kapasitas_villa" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="text">Kamar Villa</label>
                        <input type="number" name="kamar_villa" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Kolam Renang</label>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="kolam_renang_villa" id="kolamYes" value="Yes">
                            <label class="form-check-label" for="kolamYes">Yes</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="kolam_renang_villa" id="kolamNo" value="No">
                            <label class="form-check-label" for="kolamNo">No</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text">Gambar</label>
                        <input type="file" name="images" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="text">Admin</label>
                        <input type="text" name="username_admin" class="form-control"
                        VALUE="<?php echo $_SESSION['username_admin'];?>" readonly>
                    </div>
                    <button class="btn btn-primary" name="submit" >Kirim</button>
                </form>
            </div>
        </div>
    </div>
</section>
</div>
</body>
</html>

<?php
if (isset($_POST['submit'])){
    $nama = $_POST['nama_villa'];
    $harga = $_POST['harga_villa'];
    $kapasitas= $_POST['kapasitas_villa'];
    $kamar = $_POST['kamar_villa'];
    $kolam = $_POST['kolam_renang_villa'];
    $username_admin = $_POST['username_admin'];

    $queryAdmin = "SELECT id_admin FROM adminnn WHERE username_admin = '$username_admin'";
    $hasilAdmin = mysqli_query($koneksi, $queryAdmin);
    $admin = mysqli_fetch_assoc($hasilAdmin);
    $id_admin = $admin['id_admin'];

    $lokasifile  = $_FILES['images']['tmp_name'];
    $namafile = $_FILES['images']['name'];

    $uploaddir = "uploads/";
    $uploadfile = $uploaddir.$namafile;

    if(move_uploaded_file($lokasifile, $uploadfile)){
        echo "Nama File : <b>$namafile</b> sukses di upload";
        $sql="INSERT INTO villa (nama_villa, harga_villa, kapasitas_villa, kamar_villa, kolam_renang_villa, images, id_admin)
        VALUES ('$nama', '$harga','$kapasitas','$kamar','$kolam','$uploadfile','$id_admin')";
        $hasil = mysqli_query($koneksi, $sql);
        header('location:halamanvilla.php');
        exit();
    }else{
        echo "file gagal disimpan";
    }

}
?>
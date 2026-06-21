<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID Booking tidak ditemukan.");
}

$id_booking = $_GET['id'];
$query = "SELECT * FROM booking WHERE id_booking='$id_booking'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($hasil);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-3">
    <a href="riwayat_booking.php" class="btn btn-secondary mb-3">Kembali</a>
    <div class="col-md-6 offset-md-3 p-4 shadow rounded">
        <h4 class="text-center mb-4">Konfirmasi Pembayaran</h4>
        <p>Total yang harus dibayar: <strong>Rp <?php echo number_format($data['total_harga'], 0, ',', '.'); ?></strong></p>
        <p>Silakan transfer ke rekening berikut:</p>
        <ul>
            <li>Bank BCA - 24123310  dimasdalu</li>
            <li>Bank Mandiri - 33101224 dimasdaludamara</li>
        </ul>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id_booking" value="<?php echo $id_booking; ?>">
            <div class="mb-3">
                <label>Upload Bukti Transfer</label>
                <input type="file" name="bukti_transfer" class="form-control" required>
            </div>
            <button class="btn btn-success" name="submit">Konfirmasi Pembayaran</button>
        </form>
    </div>
</div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $id_booking = $_POST['id_booking'];
    $target_dir = "uploads_pembayaran/";
    $bukti_transfer = $target_dir . basename($_FILES["bukti_transfer"]["name"]);
    move_uploaded_file($_FILES["bukti_transfer"]["tmp_name"], $bukti_transfer);

    $sql = "UPDATE booking SET bukti_transfer='$bukti_transfer', status_booking='Success' WHERE id_booking='$id_booking'";
    $hasil = mysqli_query($koneksi, $sql);

    if ($hasil) {
        echo "<script>alert('Pembayaran berhasil dikonfirmasi!')</script>";
        echo "<script>location='riwayat_booking.php'</script>";
    } else {
        echo "Gagal konfirmasi: " . mysqli_error($koneksi);
    }
}
?>
<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID Villa tidak ditemukan.");
}

$id_villa = $_GET['id'];
$query = "SELECT * FROM villa WHERE id_villa='$id_villa'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($hasil);

$id_user = $_SESSION['id_user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Villa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-3">
    <a href="halamanuser.php" class="btn btn-secondary mb-3">Kembali</a>
    <div class="col-md-6 offset-md-3 p-4 shadow rounded">
        <h4 class="text-center mb-4">Form Booking Villa</h4>
        <form method="post">
            <input type="hidden" name="id_villa" value="<?php echo $data['id_villa']; ?>">
            <input type="hidden" name="id_user" value="<?php echo $id_user; ?>">

            <div class="mb-3">
                <label>Nama Villa</label>
                <input type="text" class="form-control" value="<?php echo $data['nama_villa']; ?>" readonly>
            </div>
            <div class="mb-3">
                <label>Harga per Malam</label>
                <input type="text" class="form-control" value="Rp <?php echo number_format($data['harga_villa'], 0, ',', '.'); ?>" readonly>
            </div>
            <div class="mb-3">
                <label>Check-in</label>
                <input type="date" name="check_in" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Check-out</label>
                <input type="date" name="check_out" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Metode Pembayaran</label>
                <select name="metode_pembayaran" class="form-control" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="Bayar di Tempat">Bayar di Tempat</option>
                </select>
            </div>
            <button class="btn btn-primary" name="submit">Booking Sekarang</button>
        </form>
    </div>
</div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $id_villa = $_POST['id_villa'];
    $id_user = $_POST['id_user'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $metode_pembayaran = $_POST['metode_pembayaran'];

    $start = new DateTime($check_in);
    $end = new DateTime($check_out);
    $jumlah_malam = $start->diff($end)->days;

    if ($jumlah_malam <= 0) {
        echo "<script>alert('Tanggal check-out harus lebih dari check-in')</script>";
        exit;
    }

    $harga_per_malam = $data['harga_villa'];
    $total_harga = $jumlah_malam * $harga_per_malam;
    $status_booking = 'Pending';
    $created_at = date('Y-m-d H:i:s');

    $sql = "INSERT INTO booking (id_villa, id_user, check_in, check_out, jumlah_malam, total_harga, status_booking, created_at, metode_pembayaran)
            VALUES ('$id_villa', '$id_user', '$check_in', '$check_out', '$jumlah_malam', '$total_harga', '$status_booking', '$created_at', '$metode_pembayaran')";

    $hasil = mysqli_query($koneksi, $sql);
    if ($hasil) {
        $id_booking = mysqli_insert_id($koneksi);
        echo "<script>alert('Booking berhasil! Total: Rp " . number_format($total_harga, 0, ',', '.') . "')</script>";

        // 🔑 Logika redirect berdasarkan metode pembayaran
        if ($metode_pembayaran == "Transfer Bank") {
            echo "<script>location='pembayaran.php?id=$id_booking'</script>";
        } else {
            echo "<script>location='riwayat_booking.php'</script>";
        }

    } else {
        echo "Gagal booking: " . mysqli_error($koneksi);
    }
}
?>
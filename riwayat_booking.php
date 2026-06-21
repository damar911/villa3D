<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil semua booking milik user
$query = "SELECT b.*, v.nama_villa 
        FROM booking b 
        JOIN villa v ON b.id_villa = v.id_villa 
        WHERE b.id_user='$id_user' 
        ORDER BY b.created_at DESC";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Booking & Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3 class="mb-4">Riwayat Booking & Pembayaran</h3>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nama Villa</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Jumlah Malam</th>
                <th>Total Harga</th>
                <th>Metode Pembayaran</th>
                <th>Status</th>
                <th>Bukti Transfer</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
                <tr>
                    <td><?php echo $row['nama_villa']; ?></td>
                    <td><?php echo $row['check_in']; ?></td>
                    <td><?php echo $row['check_out']; ?></td>
                    <td><?php echo $row['jumlah_malam']; ?> malam</td>
                    <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $row['metode_pembayaran']; ?></td>
                    <td>
                        <?php if ($row['status_booking'] == 'Pending') { ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php } else { ?>
                            <span class="badge bg-success">Berhasil</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if (!empty($row['bukti_transfer'])) { ?>
                            <a href="<?php echo $row['bukti_transfer']; ?>" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                        <?php } else { ?>
                            -
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
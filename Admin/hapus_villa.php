<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username_admin'])) {
    echo "<script>alert('Silakan login terlebih dahulu')</script>";
    echo "<script>location='login_admin.php'</script>";
    exit;
}

if (!isset($_GET['id'])) {
    die("ID villa tidak ditemukan.");
}

$id_villa = $_GET['id'];

$query = "SELECT images FROM villa WHERE id_villa='$id_villa'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($hasil);

if ($data && !empty($data['images']) && file_exists($data['images'])) {
    unlink($data['images']);
}

$sql = "DELETE FROM villa WHERE id_villa='$id_villa'";
$hapus = mysqli_query($koneksi, $sql);

if ($hapus) {
    echo "<script>alert('Data berhasil dihapus')</script>";
    header("location:halamanvilla.php");
} else {
    echo "Gagal menghapus data.";
}
?>
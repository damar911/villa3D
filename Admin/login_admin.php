<?php
session_start();
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="bg-light"> 
    <section class="py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4 offset-md-4 blur-card p-5 shadow rounded">
                    <div class="text-center">
                        <h6 class="text">Login Admin</h6>
                    </div>
                    <form method="post">
                        <div class="mb-3">
                            <label class="text">Username</label>
                            <input type="text" name="username" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="text">Password</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <button class="btn btn-primary w-100 mt-4" name="login">Login</button>
                    </form>
            </div>
        </div>
    </section>
</body>
</html>

<?php
if (isset($_POST["login"])){
$username = $_POST['username'];
$password = $_POST['password'];

$sql ="SELECT * FROM adminnn WHERE username_admin = '$username' AND password_admin = '$password'";
$hasil = mysqli_query($koneksi, $sql) or exit("Error query : <b>".$sql."</b>.");

if (mysqli_num_rows($hasil) == 1) {
    $data = mysqli_fetch_assoc($hasil);
    $_SESSION['id_admin'] = $data['id_admin'];
    $_SESSION['username_admin'] = $data['username_admin'];
    header("Location: welcome.php");
} else {
    echo "<script>alert ('Login Gagal, Akun Tidak Valid!')</script>";
    header("location:login_admin.php"); 
}

}
?>